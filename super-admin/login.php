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
    <meta name="theme-color" content="#A855F7">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="RMS Super Admin">
    <title>Super Admin Platform Console • RMS SaaS</title>
    <link rel="manifest" href="../manifest.json">
    <link rel="apple-touch-icon" href="../images/icon-180.png">
    <link rel="icon" type="image/png" href="../images/favicon.png">
    <link rel="stylesheet" href="../css/modern.css">
    <link rel="stylesheet" href="../css/elevation.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
      tailwind.config = {
        theme: {
          extend: {
            colors: {
              sa: {
                400: '#c084fc',
                500: '#a855f7',
                600: '#9333ea',
                700: '#7e22ce'
              },
              brand: {
                500: '#f97316'
              }
            },
            fontFamily: {
              sans: ['"Plus Jakarta Sans"', 'system-ui', 'sans-serif'],
              mono: ['"JetBrains Mono"', 'monospace']
            }
          }
        }
      }
    </script>
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #090A0F;
            overscroll-behavior-y: contain;
            -webkit-tap-highlight-color: transparent;
        }
        .bg-sa-glow {
            background-image: 
                radial-gradient(circle at 15% 15%, rgba(168, 85, 247, 0.14) 0%, transparent 45%),
                radial-gradient(circle at 85% 85%, rgba(59, 130, 246, 0.10) 0%, transparent 50%),
                radial-gradient(circle at 50% 50%, rgba(249, 115, 22, 0.05) 0%, transparent 60%);
        }
    </style>
</head>
<body class="min-h-full flex items-center justify-center p-0 lg:p-6 font-sans antialiased selection:bg-sa-500 selection:text-white bg-[#090A0F] bg-sa-glow">

    <!-- SPLIT-SCREEN SUPER ADMIN AUTHENTICATION CONTAINER -->
    <main class="w-full max-w-6xl min-h-screen lg:min-h-[720px] grid grid-cols-1 lg:grid-cols-12 bg-[#0D0F17]/95 lg:border lg:border-white/10 lg:rounded-3xl shadow-2xl overflow-hidden backdrop-blur-2xl">
        
        <!-- LEFT COLUMN: PLATFORM GOVERNANCE & TELEMETRY PREVIEW -->
        <section class="hidden lg:flex lg:col-span-6 relative flex-col justify-between p-12 overflow-hidden border-r border-white/5 bg-gradient-to-b from-[#141024] via-[#0E0C18] to-[#090A0F]">
            
            <div class="absolute inset-0 bg-cover bg-center opacity-25 mix-blend-luminosity scale-105" style="background-image: url('../assets/images/landing/restaurant-ambience.png');"></div>
            <div class="absolute inset-0 bg-gradient-to-t from-[#090A0F] via-[#090A0F]/85 to-transparent"></div>
            <div class="absolute inset-0 bg-gradient-to-r from-transparent via-[#090A0F]/60 to-[#090A0F]"></div>

            <!-- Top Header & Platform Identity -->
            <div class="relative z-10 space-y-4">
                <div class="inline-flex items-center gap-2.5 px-3.5 py-1.5 rounded-full bg-purple-500/10 border border-purple-500/30 backdrop-blur-md">
                    <span class="w-2 h-2 rounded-full bg-purple-400 animate-pulse"></span>
                    <span class="text-[11px] font-mono tracking-wider uppercase text-purple-300 font-semibold">Multi-Tenant Governance Nexus</span>
                </div>

                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-purple-500 via-indigo-600 to-purple-700 flex items-center justify-center text-white text-2xl font-black shadow-xl shadow-purple-500/25 border border-white/20">
                        ⚡
                    </div>
                    <div>
                        <h2 class="text-2xl font-black tracking-tight text-white">RMS <span class="text-purple-400">Master Console</span></h2>
                        <p class="text-xs text-zinc-400 font-medium">Multi-Tenant Fleet Governance & Billing Infrastructure</p>
                    </div>
                </div>
            </div>

            <!-- Middle Telemetry Cards -->
            <div class="relative z-10 my-8 space-y-4">
                <div class="grid grid-cols-2 gap-3">
                    <div class="p-4 rounded-2xl bg-white/[0.03] border border-white/10 backdrop-blur-md space-y-1">
                        <div class="text-[11px] font-mono uppercase text-zinc-400 font-medium">Global Tenancy</div>
                        <div class="text-xl font-black text-white tracking-tight">Active Fleets</div>
                        <p class="text-[10px] text-purple-400 font-medium">Multi-tenant schema isolated</p>
                    </div>
                    
                    <div class="p-4 rounded-2xl bg-white/[0.03] border border-white/10 backdrop-blur-md space-y-1">
                        <div class="text-[11px] font-mono uppercase text-zinc-400 font-medium">Security Mesh</div>
                        <div class="text-xl font-black text-white tracking-tight">Zero-Trust RBAC</div>
                        <p class="text-[10px] text-emerald-400 font-medium">Rate-limited & audited</p>
                    </div>
                </div>

                <div class="p-5 rounded-2xl bg-gradient-to-br from-purple-950/30 to-transparent border border-purple-500/20 backdrop-blur-lg space-y-3">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold text-purple-300 flex items-center gap-2">
                            <span>🛡️</span> Hardened Platform Boundary
                        </span>
                        <span class="text-[10px] font-mono text-zinc-400 font-semibold uppercase">Restricted Tier</span>
                    </div>
                    <p class="text-xs font-medium text-zinc-300 leading-relaxed">
                        Authorized personnel only. All access, impersonation tokens, tenant migrations, and master database snapshots are cryptographically signed and immutable.
                    </p>
                </div>
            </div>

            <!-- Bottom System Status -->
            <div class="relative z-10 flex items-center justify-between text-xs text-zinc-500 pt-4 border-t border-white/5">
                <span class="font-mono text-[11px]">Audit Engine Active</span>
                <span class="flex items-center gap-1.5 text-zinc-400 font-mono text-[11px]">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span> TLS 1.3 / Strict Isolation
                </span>
            </div>
        </section>

        <!-- RIGHT COLUMN: SUPER ADMIN AUTH FORM -->
        <section class="col-span-1 lg:col-span-6 flex flex-col justify-between p-6 sm:p-10 lg:p-12 bg-[#090A0F]">
            
            <div class="flex items-center justify-between mb-6 lg:mb-2">
                <div class="flex lg:hidden items-center gap-2.5">
                    <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-purple-500 to-indigo-600 flex items-center justify-center text-white text-base font-black">⚡</div>
                    <span class="font-black text-lg text-white">RMS <span class="text-purple-400">Super Admin</span></span>
                </div>
                <div class="ml-auto">
                    <a href="../admin/login.php" class="text-xs text-zinc-400 hover:text-white transition-colors flex items-center gap-1 font-medium">
                        <span>← Restaurant Portal</span>
                    </a>
                </div>
            </div>

            <!-- Center Form -->
            <div class="max-w-md w-full mx-auto my-auto space-y-6">
                
                <div class="space-y-1.5">
                    <h1 class="text-2xl sm:text-3xl font-black tracking-tight text-white">Super Admin Access</h1>
                    <p class="text-xs sm:text-sm text-zinc-400 font-medium">Authenticate to manage multi-tenant restaurants, subscriptions, and system backups.</p>
                </div>

                <?php if ($error): ?>
                    <div class="p-3.5 rounded-2xl bg-rose-500/10 border border-rose-500/30 text-rose-400 text-xs font-semibold flex items-center gap-2.5 shadow-lg shadow-rose-950/20">
                        <span class="text-base shrink-0">⚠️</span>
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
                                class="w-full h-12 bg-[#121520] border border-white/10 rounded-2xl px-4 text-sm text-white placeholder-zinc-500 outline-none transition-all duration-200 focus:border-purple-500 focus:ring-2 focus:ring-purple-500/20 font-medium"
                            >
                            <span class="absolute right-4 top-3.5 text-zinc-500 text-sm">👑</span>
                        </div>
                    </div>

                    <div class="space-y-1.5">
                        <div class="flex items-center justify-between">
                            <label class="block text-xs font-semibold uppercase tracking-wider text-zinc-300">Master Password</label>
                            <span class="text-[11px] text-zinc-500 font-mono">Bcrypt Argon2 Verified</span>
                        </div>
                        <div class="relative">
                            <input 
                                type="password" 
                                id="sa_password" 
                                name="password" 
                                required 
                                placeholder="••••••••••••" 
                                autocomplete="current-password"
                                class="w-full h-12 bg-[#121520] border border-white/10 rounded-2xl pl-4 pr-11 text-sm text-white placeholder-zinc-500 outline-none transition-all duration-200 focus:border-purple-500 focus:ring-2 focus:ring-purple-500/20 font-medium"
                            >
                            <button 
                                type="button" 
                                onclick="toggleSaPassword()" 
                                id="toggleSaPasswordBtn"
                                aria-label="Toggle password visibility" 
                                class="absolute right-3.5 top-3 text-zinc-400 hover:text-white transition-colors p-1 text-sm focus:outline-none"
                            >
                                👁️
                            </button>
                        </div>
                    </div>

                    <button 
                        type="submit" 
                        class="w-full h-12 rounded-2xl bg-gradient-to-r from-purple-600 via-purple-500 to-indigo-600 hover:from-purple-500 hover:to-indigo-500 text-white font-black text-sm tracking-tight flex items-center justify-center gap-2 shadow-xl shadow-purple-600/25 transition-all duration-150 transform hover:-translate-y-0.5 active:scale-[0.98]"
                    >
                        <span>Authenticate Platform Console</span>
                        <span class="font-bold text-base">→</span>
                    </button>
                </form>

                <div class="p-3 rounded-2xl bg-white/[0.02] border border-white/5 text-[11px] text-zinc-400 flex items-center justify-between">
                    <span class="font-mono text-zinc-500">Super Admin Demo:</span>
                    <span class="font-mono text-purple-400 font-semibold">sovryxrms29@gmail.com / password123</span>
                </div>
            </div>

            <div class="text-center pt-6 text-[11px] text-zinc-500 font-medium">
                RMS Platform Governance Nexus • Session telemetry monitored & logged
            </div>
        </section>
    </main>

    <script>
        function toggleSaPassword() {
            const pwdInput = document.getElementById('sa_password');
            const toggleBtn = document.getElementById('toggleSaPasswordBtn');
            if (pwdInput.type === 'password') {
                pwdInput.type = 'text';
                toggleBtn.textContent = '🔒';
            } else {
                pwdInput.type = 'password';
                toggleBtn.textContent = '👁️';
            }
        }
    </script>
</body>
</html>
