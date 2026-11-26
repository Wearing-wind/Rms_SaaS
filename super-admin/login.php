<?php
// super-admin/login.php - Platform Super Admin Authentication Portal
require_once __DIR__ . '/../config.php';

Auth::startSession();

// If already logged in as Super Admin, redirect to index
if (Auth::isSuperAdmin()) {
    header('Location: index.php');
    exit;
}

$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate CSRF Token
    if (!CSRF::verifyToken($_POST['csrf_token'] ?? '')) {
        $error = "CSRF security verification failed. Please refresh and try again.";
    } else {
        $email = strtolower(trim($_POST['email'] ?? ''));
        $password = $_POST['password'] ?? '';

        // Rate Limit check
        $ip = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
        if (!RateLimiter::check("superadmin_login_" . $ip, 5, 300)) {
            $error = "Too many failed login attempts. Please wait 5 minutes.";
        } elseif (empty($email) || empty($password) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            RateLimiter::hit("superadmin_login_" . $ip, 5, 300);
            Security::logAudit("SUPER_ADMIN_FAILED_LOGIN", "Invalid email format or empty fields for input: " . Security::sanitize($email));
            $error = "Invalid email or password.";
        } else {
            $conn = getDBConnection();
            if (!$conn) {
                $error = "Database connection error.";
            } else {
                $stmt = $conn->prepare("SELECT id, email, password, full_name, role, is_super_admin, restaurant_id, force_password_change FROM admin_users WHERE LOWER(email) = ? AND (is_super_admin = 1 OR LOWER(role) = 'super_admin') LIMIT 1");
                if ($stmt) {
                    $stmt->bind_param("s", $email);
                    $stmt->execute();
                    $user = $stmt->get_result()->fetch_assoc();
                    $stmt->close();

                    if ($user && password_verify($password, $user['password'])) {
                        // Successful login
                        RateLimiter::clear("superadmin_login_" . $ip);
                        Auth::regenerateSession();
                        $_SESSION['admin_id'] = $user['id'];
                        $_SESSION['user_id'] = $user['id'];
                        $_SESSION['admin_logged_in'] = true;
                        $_SESSION['is_super_admin'] = true;
                        $_SESSION['role'] = 'SUPER_ADMIN';
                        $_SESSION['email'] = $user['email'];
                        $_SESSION['admin_email'] = $user['email'];
                        $_SESSION['full_name'] = $user['full_name'];
                        $_SESSION['restaurant_id'] = (int)($user['restaurant_id'] ?? 0);
                        $_SESSION['sa_restaurant_id'] = (int)($user['restaurant_id'] ?? 0);
                        $_SESSION['force_password_change'] = (int)($user['force_password_change'] ?? 0);

                        Security::logAudit("SUPER_ADMIN_LOGIN", "Super Admin logged in successfully: " . $user['email']);

                        // Enforce mandatory password change if required
                        if (!empty($user['force_password_change'])) {
                            header('Location: ../admin/change-password.php');
                            exit;
                        }
                        header('Location: index.php');
                        exit;
                    } else {
                        RateLimiter::hit("superadmin_login_" . $ip, 5, 300);
                        Security::logAudit("SUPER_ADMIN_FAILED_LOGIN", "Failed login attempt for email: " . Security::sanitize($email));
                        $error = "Invalid email or password.";
                    }
                } else {
                    $error = "Database query preparation error.";
                }
            }
        }
    }
}

$csrfField = CSRF::getField();
?>
<!DOCTYPE html>
<html lang="en" class="h-full bg-[#090A0F] text-zinc-100">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover">
    <meta name="theme-color" content="#f59e0b">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="RMS Super Admin">
    <title>Super Admin Platform Console • RMS SaaS</title>
    <link rel="manifest" href="../manifest.json">
    <link rel="apple-touch-icon" href="../images/icon-180.png">
    <link rel="icon" type="image/png" href="../images/favicon.png">
    <link rel="stylesheet" href="../css/modern.css">
    <link rel="stylesheet" href="../css/elevation.css">
    <script src="../js/icons.js"></script>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
      tailwind.config = {
        theme: {
          extend: {
            colors: {
              sa: {
                400: '#fbbf24',
                500: '#f59e0b',
                600: '#d97706',
                700: '#b45309'
              },
              brand: {
                500: '#f59e0b'
              }
            },
            fontFamily: {
              sans: ['-apple-system', 'BlinkMacSystemFont', '"SF Pro Text"', 'system-ui', 'sans-serif'],
              mono: ['ui-monospace', 'SFMono-Regular', 'Menlo', 'monospace']
            }
          }
        }
      }
    </script>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'SF Pro Text', system-ui, sans-serif;
            background-color: #090A0F;
            overscroll-behavior-y: contain;
            -webkit-tap-highlight-color: transparent;
        }
        .bg-sa-glow {
            background-image:
                radial-gradient(circle at 15% 15%, rgba(245, 158, 11, 0.11) 0%, transparent 45%),
                radial-gradient(circle at 85% 85%, rgba(16, 185, 129, 0.06) 0%, transparent 50%);
        }
    </style>
</head>
<body class="min-h-full flex items-center justify-center p-0 lg:p-6 font-sans antialiased selection:bg-amber-500 selection:text-zinc-950 bg-[#090A0F] bg-sa-glow">

    <!-- SPLIT-SCREEN SUPER ADMIN AUTHENTICATION CONTAINER -->
    <main class="w-full max-w-6xl min-h-screen lg:min-h-[700px] grid grid-cols-1 lg:grid-cols-12 bg-[#0D0F17]/95 lg:border lg:border-white/10 lg:rounded-3xl shadow-2xl overflow-hidden backdrop-blur-2xl">
        
        <!-- LEFT COLUMN: PLATFORM GOVERNANCE & TELEMETRY PREVIEW -->
        <section class="hidden lg:flex lg:col-span-6 relative flex-col justify-between p-12 overflow-hidden border-r border-white/5 bg-gradient-to-b from-[#15130E] via-[#0E0D11] to-[#090A0F]">
            
            <div class="absolute inset-0 bg-cover bg-center opacity-20 mix-blend-luminosity scale-105" style="background-image: url('../assets/images/landing/restaurant-ambience.png');"></div>
            <div class="absolute inset-0 bg-gradient-to-t from-[#090A0F] via-[#090A0F]/85 to-transparent"></div>
            <div class="absolute inset-0 bg-gradient-to-r from-transparent via-[#090A0F]/60 to-[#090A0F]"></div>

            <!-- Top Header & Platform Identity -->
            <div class="relative z-10 space-y-4">
                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-amber-500/10 border border-amber-500/30 backdrop-blur-md">
                    <span class="w-2 h-2 rounded-full bg-amber-400"></span>
                    <span class="text-[11px] font-mono tracking-wider uppercase text-amber-300 font-semibold">Platform Control Plane</span>
                </div>

                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-amber-400 via-amber-500 to-amber-600 flex items-center justify-center text-zinc-950 shadow-xl shadow-amber-500/20 border border-white/20">
                        <?= Icon::svg('crown', 'w-6 h-6') ?>
                    </div>
                    <div>
                        <h2 class="text-2xl font-bold tracking-tight text-white">RMS <span class="text-amber-400">Master Console</span></h2>
                        <p class="text-xs text-zinc-400 font-medium">Multi-Tenant Fleet Governance &amp; Subscriptions</p>
                    </div>
                </div>
            </div>

            <!-- Middle Telemetry Cards -->
            <div class="relative z-10 my-8 space-y-4">
                <div class="grid grid-cols-2 gap-3">
                    <div class="p-4 rounded-2xl bg-white/[0.03] border border-white/10 backdrop-blur-md space-y-1">
                        <div class="text-[11px] font-mono uppercase text-zinc-400 font-medium">Multi-Tenancy</div>
                        <div class="text-lg font-bold text-white tracking-tight flex items-center gap-2">
                            <?= Icon::svg('building', 'w-5 h-5 text-amber-400') ?>
                            <span>Active Fleets</span>
                        </div>
                        <p class="text-[11px] text-zinc-400">Restaurant workspaces isolated</p>
                    </div>
                    
                    <div class="p-4 rounded-2xl bg-white/[0.03] border border-white/10 backdrop-blur-md space-y-1">
                        <div class="text-[11px] font-mono uppercase text-zinc-400 font-medium">Security Controls</div>
                        <div class="text-lg font-bold text-white tracking-tight flex items-center gap-2">
                            <?= Icon::svg('lock', 'w-5 h-5 text-emerald-400') ?>
                            <span>Scoped RBAC</span>
                        </div>
                        <p class="text-[11px] text-zinc-400">Rate-limited &amp; audited</p>
                    </div>
                </div>

                <div class="p-5 rounded-2xl bg-white/[0.03] border border-amber-500/20 backdrop-blur-lg space-y-3">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-semibold text-amber-300 flex items-center gap-2">
                            <?= Icon::svg('shield', 'w-4 h-4') ?>
                            <span>Restricted Administrative Tier</span>
                        </span>
                        <span class="text-[10px] font-mono text-zinc-400 font-semibold uppercase">Platform Only</span>
                    </div>
                    <p class="text-xs text-zinc-300 leading-relaxed">
                        Authorized platform operators only. Impersonation events, onboarding approvals, subscription updates, and database backups are recorded to the platform audit log.
                    </p>
                </div>
            </div>

            <!-- Bottom System Status -->
            <div class="relative z-10 flex items-center justify-between text-xs text-zinc-400 pt-4 border-t border-white/5">
                <span class="font-mono text-[11px]">Audit Engine Active</span>
                <span class="flex items-center gap-1.5 text-zinc-400 font-mono text-[11px]">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span> CSRF &amp; Session Guarded
                </span>
            </div>
        </section>

        <!-- RIGHT COLUMN: SUPER ADMIN AUTH FORM -->
        <section class="col-span-1 lg:col-span-6 flex flex-col justify-between p-6 sm:p-10 lg:p-12 bg-[#090A0F]">
            
            <div class="flex items-center justify-between mb-6 lg:mb-2">
                <div class="flex lg:hidden items-center gap-2.5">
                    <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-amber-400 to-amber-600 flex items-center justify-center text-zinc-950"><?= Icon::svg('crown', 'w-5 h-5') ?></div>
                    <span class="font-bold text-lg text-white">RMS <span class="text-amber-400">Super Admin</span></span>
                </div>
                <div class="ml-auto">
                    <a href="../admin/login.php" class="text-xs text-zinc-400 hover:text-white transition-colors inline-flex items-center gap-1.5 font-medium">
                        <?= Icon::svg('arrow-left', 'w-3.5 h-3.5') ?>
                        <span>Restaurant Portal</span>
                    </a>
                </div>
            </div>

            <!-- Center Form -->
            <div class="max-w-md w-full mx-auto my-auto space-y-6">
                
                <div class="space-y-1.5">
                    <h1 class="text-2xl sm:text-3xl font-bold tracking-tight text-white">Super Admin Access</h1>
                    <p class="text-xs sm:text-sm text-zinc-400 font-medium">Authenticate to manage multi-tenant restaurants, subscriptions, and system backups.</p>
                </div>

                <?php if ($error): ?>
                    <div class="p-3.5 rounded-2xl bg-rose-500/10 border border-rose-500/30 text-rose-400 text-xs font-semibold flex items-center gap-2.5 shadow-lg shadow-rose-950/20">
                        <span class="shrink-0 inline-flex items-center"><?= Icon::svg('alert-triangle', 'w-4 h-4') ?></span>
                        <span><?= htmlspecialchars($error) ?></span>
                    </div>
                <?php endif; ?>

                <form method="POST" class="space-y-4" novalidate>
                    <?= $csrfField ?>
                    
                    <div class="space-y-1.5">
                        <label class="block text-xs font-semibold uppercase tracking-wider text-zinc-300">Super Admin Email</label>
                        <div class="relative">
                            <input 
                                type="email" 
                                name="email" 
                                required 
                                placeholder="sovryxrms29@gmail.com" 
                                autocomplete="email"
                                value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                                class="w-full h-12 bg-[#121520] border border-white/10 rounded-2xl pl-4 pr-10 text-sm text-white placeholder-zinc-500 outline-none transition-colors focus:border-amber-500 focus:ring-2 focus:ring-amber-500/20 font-medium"
                            >
                            <span class="absolute right-3.5 top-3.5 text-zinc-500 pointer-events-none"><?= Icon::svg('crown', 'w-4 h-4 text-amber-400') ?></span>
                        </div>
                    </div>

                    <div class="space-y-1.5">
                        <div class="flex items-center justify-between">
                            <label class="block text-xs font-semibold uppercase tracking-wider text-zinc-300">Master Password</label>
                            <span class="text-[11px] text-zinc-500 font-mono">Bcrypt Protected</span>
                        </div>
                        <div class="relative">
                            <input 
                                type="password" 
                                id="sa_password" 
                                name="password" 
                                required 
                                placeholder="••••••••••••" 
                                autocomplete="current-password"
                                class="w-full h-12 bg-[#121520] border border-white/10 rounded-2xl pl-4 pr-11 text-sm text-white placeholder-zinc-500 outline-none transition-colors focus:border-amber-500 focus:ring-2 focus:ring-amber-500/20 font-medium"
                            >
                            <button 
                                type="button" 
                                onclick="toggleSaPassword()" 
                                id="toggleSaPasswordBtn"
                                aria-label="Toggle password visibility" 
                                class="absolute right-3 top-2.5 text-zinc-400 hover:text-white transition-colors p-1.5 focus:outline-none"
                            >
                                <?= Icon::svg('eye', 'w-4 h-4') ?>
                            </button>
                        </div>
                    </div>

                    <button 
                        type="submit" 
                        class="w-full h-12 rounded-2xl bg-gradient-to-r from-amber-500 to-amber-600 hover:from-amber-400 hover:to-amber-500 text-zinc-950 font-bold text-sm tracking-tight flex items-center justify-center gap-2 shadow-xl shadow-amber-500/20 transition-all duration-150 transform hover:-translate-y-0.5 active:scale-[0.98]"
                    >
                        <span>Authenticate Platform Console</span>
                        <?= Icon::svg('arrow-right', 'w-4 h-4') ?>
                    </button>
                </form>

                <div class="p-3 rounded-2xl bg-white/[0.02] border border-white/5 text-[11px] text-zinc-400 flex items-center justify-between">
                    <span class="font-mono text-zinc-500">Super Admin Demo:</span>
                    <span class="font-mono text-amber-400 font-semibold">sovryxrms29@gmail.com / password123</span>
                </div>
            </div>

            <div class="text-center pt-6 text-[11px] text-zinc-500 font-medium">
                RMS Platform Governance Console • Session telemetry logged
            </div>
        </section>
    </main>

    <script>
        function toggleSaPassword() {
            const pwdInput = document.getElementById('sa_password');
            const toggleBtn = document.getElementById('toggleSaPasswordBtn');
            if (pwdInput.type === 'password') {
                pwdInput.type = 'text';
                toggleBtn.innerHTML = RMSIcon.svg('eye-off', 'w-4 h-4');
            } else {
                pwdInput.type = 'password';
                toggleBtn.innerHTML = RMSIcon.svg('eye', 'w-4 h-4');
            }
        }
    </script>
</body>
</html>
