<?php
// helpers/Auth.php - Authentication, Secure Session Management & Role Authorization Guard

class Auth {

    /**
     * Initialize secure PHP session with cookie flags
     */
    public static function startSession() {
        if (session_status() === PHP_SESSION_NONE) {
            if (!headers_sent()) {
                $isHttps = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';

                // Session fixation hardening: PHP must reject externally-supplied session IDs.
                @ini_set('session.use_strict_mode', '1');
                @ini_set('session.use_only_cookies', '1');
                @ini_set('session.cookie_samesite', 'Lax');

                session_set_cookie_params([
                    'lifetime' => 0,
                    'path' => '/',
                    'domain' => '',
                    'secure' => $isHttps,
                    'httponly' => true,
                    'samesite' => 'Lax'
                ]);

                session_start();
            }
        }

        // Automatic session timeout (default 2 hours for idle session)
        $maxIdleTime = 7200;
        if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > $maxIdleTime)) {
            self::logout();
            // The session was destroyed; start a fresh one for this request only.
            if (session_status() === PHP_SESSION_NONE && !headers_sent()) {
                session_start();
            }
        }
        $_SESSION['last_activity'] = time();
    }

    /**
     * Regenerate session ID to prevent Session Fixation
     */
    public static function regenerateSession() {
        if (session_status() === PHP_SESSION_NONE) {
            self::startSession();
        }
        session_regenerate_id(true);
    }

    /**
     * Check if Admin is logged in
     */
    public static function isAdminLoggedIn() {
        self::startSession();
        return (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) || isset($_SESSION['admin_id']);
    }

    /**
     * Check if Kitchen is logged in
     */
    public static function isKitchenLoggedIn() {
        self::startSession();
        // KDS is a separate authorization boundary. Staff logins do NOT implicitly grant kitchen access.
        return (isset($_SESSION['kitchen_logged_in']) && $_SESSION['kitchen_logged_in'] === true);
    }

    /**
     * Require Admin Login or return 404 / 401
     */
    public static function requireAdmin() {
        if (!self::isAdminLoggedIn()) {
            $isJson = (isset($_SERVER['HTTP_ACCEPT']) && strpos($_SERVER['HTTP_ACCEPT'], 'application/json') !== false) ||
                      (isset($_SERVER['CONTENT_TYPE']) && strpos($_SERVER['CONTENT_TYPE'], 'application/json') !== false);
            if ($isJson) {
                http_response_code(401);
                header('Content-Type: application/json');
                echo json_encode(['success' => false, 'message' => 'Unauthorized admin access required.']);
                exit;
            }
            http_response_code(404);
            $warnIcon = class_exists('Icon') ? Icon::svg('alert-triangle', 'w-7 h-7 text-amber-400') : '';
            die('<!DOCTYPE html><html lang="en" class="h-full bg-zinc-950 text-white"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>404 Page Not Found</title><script src="https://cdn.tailwindcss.com"></script></head><body class="h-full flex items-center justify-center p-4 text-center font-sans antialiased"><div class="max-w-md w-full bg-zinc-900 border border-zinc-800 p-8 rounded-2xl space-y-4"><div class="w-14 h-14 rounded-2xl bg-amber-500/10 border border-amber-500/20 flex items-center justify-center mx-auto">' . $warnIcon . '</div><h1 class="text-2xl font-bold tracking-tight text-white">404 - Page Not Found</h1><p class="text-xs text-zinc-400 leading-relaxed">The requested URL was not found on this server.</p><div class="pt-2"><a href="../index.php" class="inline-flex items-center justify-center px-5 py-2.5 rounded-xl bg-amber-500 text-zinc-950 font-bold text-xs active:scale-[0.97] transition-transform">Go to Home Portal</a></div></div></body></html>');
        }
    }

    /**
     * Require Kitchen Login or return lock screen
     * KDS authentication is tenant-scoped: the KDS password is read from the
     * active restaurant's landing_page_settings row and must be a bcrypt hash.
     * There is NO hardcoded default password and NO implicit admin grant.
     */
    public static function requireKitchen() {
        self::startSession();

        if (isset($_GET['kds_logout'])) {
            unset($_SESSION['kitchen_logged_in']);
            header('Location: kitchen-dashboard.php');
            exit;
        }

        $tenantId = TenantContext::getTenantId();

        if (isset($_POST['kds_action']) && $_POST['kds_action'] === 'kds_login') {
            if (!CSRF::verifyToken()) {
                http_response_code(403);
                die('Security check failed. Invalid or missing CSRF token.');
            }

            $pass = trim($_POST['kds_password'] ?? '');
            $restCode = strtoupper(trim($_POST['restaurant_code'] ?? ''));

            if ($tenantId <= 0 && $restCode !== '') {
                $conn = getDBConnection();
                if ($conn) {
                    $rStmt = $conn->prepare("SELECT id FROM restaurants WHERE UPPER(restaurant_code) = ? AND status = 'ACTIVE' LIMIT 1");
                    if ($rStmt) {
                        $rStmt->bind_param("s", $restCode);
                        $rStmt->execute();
                        if ($rRow = $rStmt->get_result()->fetch_assoc()) {
                            $tenantId = (int)$rRow['id'];
                        }
                        $rStmt->close();
                    }
                }
            }

            if (class_exists('RateLimiter')) {
                $rlKey = 'kds_login_' . $tenantId . '_' . ($_SERVER['REMOTE_ADDR'] ?? 'unknown');
                if (!RateLimiter::check($rlKey, 5, 300)) {
                    http_response_code(429);
                    die('Too many login attempts. Please wait a few minutes and try again.');
                }
            }

            // Fetch the tenant-scoped KDS password hash.
            $stored = '';
            if ($tenantId > 0) {
                $conn = getDBConnection();
                if ($conn) {
                    $stmt = $conn->prepare("SELECT kds_password FROM landing_page_settings WHERE restaurant_id = ? LIMIT 1");
                    if ($stmt) {
                        $stmt->bind_param("i", $tenantId);
                        $stmt->execute();
                        $res = $stmt->get_result();
                        if ($row = $res->fetch_assoc()) {
                            $stored = (string)($row['kds_password'] ?? '');
                        }
                        $stmt->close();
                    }
                }
            }

            // Fail closed: no stored password, or password mismatch => deny.
            $valid = false;
            if ($stored !== '') {
                if (strpos($stored, '$2y$') === 0 || strpos($stored, '$2a$') === 0 || strpos($stored, '$2b$') === 0) {
                    $valid = password_verify($pass, $stored);
                } else {
                    // Legacy plaintext storage is not allowed for new systems, but
                    // keep migration compatibility for existing tenants via a constant-time compare.
                    $valid = hash_equals($stored, $pass);
                }
            }

            if ($valid) {
                self::regenerateSession();
                $_SESSION['kitchen_logged_in'] = true;
                if ($tenantId > 0) {
                    $_SESSION['kitchen_restaurant_id'] = $tenantId;
                }
                header('Location: ' . $_SERVER['PHP_SELF']);
                exit;
            } else {
                if (class_exists('RateLimiter')) {
                    RateLimiter::hit($rlKey, 300);
                }
                $_SESSION['kds_error'] = ($tenantId <= 0)
                    ? 'Enter a valid active Restaurant Code (e.g. RMS-0001) and Kitchen Password.'
                    : 'Invalid Kitchen Password!';
            }
        }

        // Admin logins do NOT automatically unlock the KDS.
        if (!isset($_SESSION['kitchen_logged_in']) || $_SESSION['kitchen_logged_in'] !== true) {
            $error = $_SESSION['kds_error'] ?? null;
            unset($_SESSION['kds_error']);
            $csrfField = CSRF::getField();
            $chefIcon = class_exists('Icon') ? Icon::svg('chef', 'w-7 h-7 text-amber-400') : '';
            $warnIcon = class_exists('Icon') ? Icon::svg('alert-triangle', 'w-4 h-4 text-rose-400 shrink-0') : '';
            $unlockIcon = class_exists('Icon') ? Icon::svg('unlock', 'w-4 h-4') : '';
            $arrowLeftIcon = class_exists('Icon') ? Icon::svg('arrow-left', 'w-3.5 h-3.5') : '';
            $codeField = ($tenantId <= 0)
                ? '<div><label class="block text-[11px] font-semibold uppercase tracking-wider text-zinc-400 text-left mb-1.5">Restaurant Code</label><input type="text" name="restaurant_code" required placeholder="RMS-0001" autocomplete="off" class="w-full h-11 bg-zinc-950 border border-zinc-800 rounded-xl px-4 text-sm text-white placeholder-zinc-500 outline-none focus:border-amber-500 text-center font-mono font-semibold uppercase"></div>'
                : '';
            echo '<!DOCTYPE html>
<html lang="en" class="h-full bg-[#090A0F] text-zinc-100">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kitchen Access Lock - RMS SaaS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: -apple-system, BlinkMacSystemFont, "SF Pro Text", "SF Pro Display", system-ui, sans-serif; }
    </style>
</head>
<body class="h-full flex items-center justify-center p-4 antialiased">
    <div class="max-w-md w-full bg-[#11131A] border border-white/10 rounded-2xl p-8 shadow-2xl space-y-6 text-center">
        <div class="w-14 h-14 rounded-2xl bg-amber-500/10 border border-amber-500/25 flex items-center justify-center mx-auto">' . $chefIcon . '</div>
        <div>
            <h1 class="text-xl font-bold tracking-tight text-white">Kitchen Display System (KDS)</h1>
            <p class="text-xs text-zinc-400 mt-1">Protected Terminal &mdash; Enter Kitchen Password to Continue</p>
        </div>' .
        ($error ? '<div class="p-3 rounded-xl bg-rose-500/10 border border-rose-500/30 text-rose-300 text-xs font-semibold flex items-center justify-center gap-2">' . $warnIcon . '<span>' . htmlspecialchars($error) . '</span></div>' : '') .
        '<form method="POST" class="space-y-4">' . $csrfField . '
            <input type="hidden" name="kds_action" value="kds_login">' . $codeField . '
            <div>
                <label class="block text-[11px] font-semibold uppercase tracking-wider text-zinc-400 text-left mb-1.5">Kitchen PIN / Password</label>
                <input type="password" name="kds_password" required placeholder="Enter Kitchen Password" class="w-full h-12 bg-zinc-950 border border-zinc-800 rounded-xl px-4 text-sm text-white placeholder-zinc-500 outline-none focus:border-amber-500 text-center font-semibold">
            </div>
            <button type="submit" class="h-12 w-full rounded-xl bg-amber-500 hover:bg-amber-400 text-zinc-950 font-bold text-sm active:scale-[0.97] transition-all flex items-center justify-center gap-2 shadow-lg shadow-amber-500/20">
                ' . $unlockIcon . '<span>Unlock Kitchen Display</span>
            </button>
        </form>
        <div class="pt-1 flex justify-center">
            <a href="admin/login.php" class="inline-flex items-center gap-1.5 text-xs text-zinc-400 font-semibold hover:text-amber-400 transition-colors">' . $arrowLeftIcon . '<span>Back to Staff &amp; Manager Portal</span></a>
        </div>
    </div>
</body>
</html>';
            exit;
        }
    }

    /**
     * Check if active session is Super Admin
     */
    public static function isSuperAdmin(): bool {
        self::startSession();
        return (isset($_SESSION['is_super_admin']) && $_SESSION['is_super_admin'] === true) ||
               (isset($_SESSION['role']) && strtoupper($_SESSION['role']) === 'SUPER_ADMIN');
    }

    /**
     * Require Super Admin authorization guard
     */
    public static function requireSuperAdmin() {
        if (!self::isSuperAdmin()) {
            $isJson = (isset($_SERVER['HTTP_ACCEPT']) && strpos($_SERVER['HTTP_ACCEPT'], 'application/json') !== false);
            if ($isJson) {
                http_response_code(403);
                header('Content-Type: application/json');
                echo json_encode(['success' => false, 'message' => 'Super Admin access required.']);
                exit;
            }
            header('Location: login.php');
            exit;
        }
    }

    /**
     * Require Restaurant Tenant Login
     */
    public static function requireRestaurant() {
        self::requireAdmin();
        if (class_exists('TenantContext')) {
            TenantContext::requireTenant();
        }
    }

    /**
     * Check if user has specific permission based on role
     */
    public static function checkPermission(string $permission): bool {
        self::startSession();
        if (self::isSuperAdmin()) return true;

        // Fail closed: an unset/unknown role is granted nothing.
        $role = strtoupper((string)($_SESSION['role'] ?? ''));
        if ($role === '') return false;

        if (class_exists('PermissionService')) {
            return PermissionService::hasPermission($role, $permission);
        }

        // Legacy fallback (only when PermissionService is not loaded).
        $rolePermissions = [
            'OWNER' => ['*'],
            'MANAGER' => ['orders.*', 'payments.*', 'inventory.*', 'tables.*', 'menu.*', 'reports.view'],
            'CASHIER' => ['orders.view', 'orders.create', 'payments.view', 'payments.settle', 'tables.view'],
            'KITCHEN' => ['orders.view', 'orders.update'],
            'WAITER' => ['orders.view', 'orders.create', 'tables.view', 'waiter_calls.manage'],
            'INVENTORY_MANAGER' => ['inventory.*', 'suppliers.*', 'purchase_orders.*', 'recipes.*']
        ];

        if (isset($rolePermissions[$role])) {
            $perms = $rolePermissions[$role];
            if (in_array('*', $perms)) return true;
            if (in_array($permission, $perms)) return true;

            list($group) = explode('.', $permission);
            if (in_array($group . '.*', $perms)) return true;
        }

        return false;
    }

    /**
     * Return canonical authenticated user ID, or null if unauthenticated.
     * Never silently fall back to user ID 1 for financial/audit operations.
     */
    public static function userId(): ?int {
        self::startSession();
        if (isset($_SESSION['admin_id']) && (int)$_SESSION['admin_id'] > 0) {
            return (int)$_SESSION['admin_id'];
        }
        if (isset($_SESSION['user_id']) && (int)$_SESSION['user_id'] > 0) {
            return (int)$_SESSION['user_id'];
        }
        return null;
    }

    /**
     * Clear and destroy active session cleanly (Secure Logout)
     */
    public static function logout() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $_SESSION = [];
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }
        session_destroy();
    }
}

