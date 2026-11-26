<?php
require_once '../config.php';
?>
<!DOCTYPE html>
<html lang="en" class="h-full bg-[#090A0F] text-zinc-100">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover">
    <meta name="theme-color" content="#F97316">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="RMS Login">
    <title>Manager & Staff Portal • RMS SaaS</title>
    <link rel="manifest" href="../manifest.json">
    <link rel="apple-touch-icon" href="../images/icon-180.png">
    <link rel="icon" type="image/png" href="../images/favicon.png">
    <link rel="stylesheet" href="../css/modern.css">
    <link rel="stylesheet" href="../css/elevation.css">
    <script src="../js/icons.js"></script>
    <script src="../js/pwa-app.js" defer></script>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
      tailwind.config = {
        theme: {
          extend: {
            colors: {
              brand: {
                50: '#fff7ed',
                100: '#ffedd5',
                400: '#fb923c',
                500: '#f97316',
                600: '#ea580c',
                700: '#c2410c'
              },
              amber: { 500: '#f59e0b', 600: '#d97706' }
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
        .bg-mesh-glow {
            background-image:
                radial-gradient(circle at 20% 15%, rgba(245, 158, 11, 0.11) 0%, transparent 45%),
                radial-gradient(circle at 80% 85%, rgba(16, 185, 129, 0.06) 0%, transparent 50%);
        }
    </style>
</head>
<body class="min-h-full flex items-center justify-center p-0 lg:p-6 font-sans antialiased selection:bg-brand-500 selection:text-white bg-[#090A0F] bg-mesh-glow">

    <!-- SPLIT-SCREEN AUTHENTICATION CONTAINER -->
    <main class="w-full max-w-6xl min-h-screen lg:min-h-[700px] grid grid-cols-1 lg:grid-cols-12 bg-[#0D0F17]/95 lg:border lg:border-white/10 lg:rounded-3xl shadow-2xl overflow-hidden backdrop-blur-2xl">
        
        <!-- LEFT COLUMN: BRAND VISUAL & OPERATIONS OVERVIEW (DESKTOP) -->
        <section class="hidden lg:flex lg:col-span-6 relative flex-col justify-between p-12 overflow-hidden border-r border-white/5 bg-gradient-to-b from-[#131622] via-[#0D0F17] to-[#090A0F]">
            
            <!-- Ambience Photography Backdrop -->
            <div class="absolute inset-0 bg-cover bg-center opacity-25 mix-blend-luminosity scale-105" style="background-image: url('../assets/images/landing/restaurant-ambience.png');"></div>
            <div class="absolute inset-0 bg-gradient-to-t from-[#090A0F] via-[#090A0F]/80 to-transparent"></div>
            <div class="absolute inset-0 bg-gradient-to-r from-transparent via-[#090A0F]/50 to-[#090A0F]"></div>

            <!-- Top Header & Brand Identity -->
            <div class="relative z-10 space-y-4">
                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/5 border border-white/10 backdrop-blur-md">
                    <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                    <span class="text-[11px] font-mono tracking-wider uppercase text-zinc-300 font-semibold">Tenant Operations Console</span>
                </div>

                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-brand-500 via-amber-500 to-amber-600 flex items-center justify-center text-zinc-950 shadow-xl shadow-brand-500/20 border border-white/20">
                        <?= Icon::svg('bolt', 'w-6 h-6') ?>
                    </div>
                    <div>
                        <h2 class="text-2xl font-bold tracking-tight text-white">RMS <span class="text-amber-400">SaaS</span></h2>
                        <p class="text-xs text-zinc-400 font-medium">Multi-Tenant Restaurant Operating Platform</p>
                    </div>
                </div>
            </div>

            <!-- Middle Operations Architecture Highlights -->
            <div class="relative z-10 my-8 space-y-4">
                <div class="grid grid-cols-2 gap-3">
                    <div class="p-4 rounded-2xl bg-white/[0.03] border border-white/10 backdrop-blur-md space-y-1 hover:border-amber-500/30 transition-colors">
                        <div class="text-[11px] font-mono uppercase text-zinc-400 font-medium">Kitchen Stream</div>
                        <div class="text-lg font-bold text-white tracking-tight flex items-center gap-2">
                            <span class="text-amber-400"><?= Icon::svg('chef', 'w-5 h-5') ?></span>
                            <span class="tabular-nums">2s Live KDS</span>
                        </div>
                        <p class="text-[11px] text-zinc-400">Station order dispatch &amp; timers</p>
                    </div>
                    
                    <div class="p-4 rounded-2xl bg-white/[0.03] border border-white/10 backdrop-blur-md space-y-1 hover:border-amber-500/30 transition-colors">
                        <div class="text-[11px] font-mono uppercase text-zinc-400 font-medium">Table Security</div>
                        <div class="text-lg font-bold text-white tracking-tight flex items-center gap-2">
                            <span class="text-emerald-400"><?= Icon::svg('scan', 'w-5 h-5') ?></span>
                            <span>HMAC QR</span>
                        </div>
                        <p class="text-[11px] text-zinc-400">Scoped table session tokens</p>
                    </div>
                </div>

                <div class="p-5 rounded-2xl bg-white/[0.03] border border-white/10 backdrop-blur-lg space-y-3">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-semibold text-white inline-flex items-center gap-2">
                            <span class="text-amber-400"><?= Icon::svg('shield', 'w-4 h-4') ?></span>
                            <span>Role-Scoped Workspace</span>
                        </span>
                        <span class="text-[10px] font-mono text-zinc-400 font-semibold uppercase">Tenant Isolated</span>
                    </div>
                    <p class="text-xs text-zinc-300 leading-relaxed">
                        Sign in with your assigned staff or manager credentials. Access is scoped by role across Floor POS, Kitchen Display, Inventory, and Billing Settings.
                    </p>
                </div>
            </div>

            <!-- Bottom Footnote -->
            <div class="relative z-10 flex items-center justify-between text-xs text-zinc-400 pt-4 border-t border-white/5">
                <span class="font-mono text-[11px]">Bcrypt + CSRF Protected</span>
                <span class="flex items-center gap-1.5 text-zinc-400">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span> Audit Log Active
                </span>
            </div>
        </section>

        <!-- RIGHT COLUMN: HIGH-CONTRAST TACTILE LOGIN FORM -->
        <section class="col-span-1 lg:col-span-6 flex flex-col justify-between p-6 sm:p-10 lg:p-12 bg-[#090A0F]">
            
            <!-- Top Mobile Brand Header -->
            <div class="flex items-center justify-between mb-6 lg:mb-2">
                <div class="flex lg:hidden items-center gap-2.5">
                    <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-brand-500 to-amber-500 flex items-center justify-center text-zinc-950"><?= Icon::svg('bolt', 'w-5 h-5') ?></div>
                    <span class="font-bold text-lg text-white">RMS <span class="text-amber-400">SaaS</span></span>
                </div>
                <div class="ml-auto">
                    <a href="../index.php" class="text-xs text-zinc-400 hover:text-white transition-colors inline-flex items-center gap-1.5 font-medium">
                        <?= Icon::svg('arrow-left', 'w-3.5 h-3.5') ?>
                        <span>Back to Website</span>
                    </a>
                </div>
            </div>

            <!-- Center Form Content -->
            <div class="max-w-md w-full mx-auto my-auto space-y-6">
                
                <div class="space-y-1.5">
                    <h1 class="text-2xl sm:text-3xl font-bold tracking-tight text-white">Staff &amp; Manager Login</h1>
                    <p class="text-xs sm:text-sm text-zinc-400 font-medium">Access your restaurant dashboard, POS billing, and floor management.</p>
                </div>

                <!-- Error Flash Alert -->
                <?php if (isset($_SESSION['error'])): ?>
                    <div class="p-3.5 rounded-2xl bg-rose-500/10 border border-rose-500/30 text-rose-400 text-xs font-semibold flex items-center gap-2.5 shadow-lg shadow-rose-950/20">
                        <span class="shrink-0 inline-flex items-center"><?= Icon::svg('alert-triangle', 'w-4 h-4') ?></span>
                        <span><?php echo htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?></span>
                    </div>
                <?php endif; ?>

                <?php if (isset($_SESSION['success'])): ?>
                    <div class="p-3.5 rounded-2xl bg-emerald-500/10 border border-emerald-500/30 text-emerald-400 text-xs font-semibold flex items-center gap-2.5 shadow-lg shadow-emerald-950/20">
                        <span class="shrink-0 inline-flex items-center"><?= Icon::svg('check-circle', 'w-4 h-4') ?></span>
                        <span><?php echo htmlspecialchars($_SESSION['success']); unset($_SESSION['success']); ?></span>
                    </div>
                <?php endif; ?>

                <!-- Form -->
                <form method="POST" action="login-process.php" class="space-y-4" novalidate>
                    <?php echo CSRF::getField(); ?>
                    
                    <div class="space-y-1.5">
                        <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-zinc-300">Work Email</label>
                        <div class="relative">
                            <input 
                                type="email" 
                                id="email" 
                                name="email" 
                                placeholder="owner@example.com" 
                                required 
                                autocomplete="email"
                                value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>"
                                class="w-full h-12 bg-[#121520] border border-white/10 rounded-2xl pl-4 pr-10 text-sm text-white placeholder-zinc-500 outline-none transition-colors focus:border-amber-500 focus:ring-2 focus:ring-amber-500/20 font-medium"
                            >
                            <span class="absolute right-3.5 top-3.5 text-zinc-500 pointer-events-none"><?= Icon::svg('mail', 'w-4 h-4') ?></span>
                        </div>
                    </div>

                    <div class="space-y-1.5">
                        <div class="flex items-center justify-between">
                            <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-zinc-300">Password</label>
                            <span class="text-[11px] text-zinc-500 font-mono">Bcrypt Protected</span>
                        </div>
                        <div class="relative">
                            <input 
                                type="password" 
                                id="password" 
                                name="password" 
                                placeholder="••••••••••••" 
                                required 
                                autocomplete="current-password"
                                class="w-full h-12 bg-[#121520] border border-white/10 rounded-2xl pl-4 pr-11 text-sm text-white placeholder-zinc-500 outline-none transition-colors focus:border-amber-500 focus:ring-2 focus:ring-amber-500/20 font-medium"
                            >
                            <button 
                                type="button" 
                                onclick="togglePasswordVisibility()" 
                                id="togglePasswordBtn"
                                aria-label="Toggle password visibility" 
                                class="absolute right-3 top-2.5 text-zinc-400 hover:text-white transition-colors p-1.5 focus:outline-none"
                            >
                                <?= Icon::svg('eye', 'w-4 h-4') ?>
                            </button>
                        </div>
                    </div>

                    <!-- Tactical Submit Button -->
                    <button 
                        type="submit" 
                        class="w-full h-12 rounded-2xl bg-gradient-to-r from-brand-500 to-amber-500 hover:from-brand-600 hover:to-amber-600 text-zinc-950 font-bold text-sm tracking-tight flex items-center justify-center gap-2 shadow-xl shadow-brand-500/20 transition-all duration-150 transform hover:-translate-y-0.5 active:scale-[0.98]"
                    >
                        <span>Sign In to Restaurant Portal</span>
                        <?= Icon::svg('arrow-right', 'w-4 h-4') ?>
                    </button>
                </form>

                <!-- Quick Terminal Switchers -->
                <div class="pt-4 border-t border-white/5 space-y-2.5">
                    <div class="text-[10px] font-mono uppercase tracking-wider text-zinc-500 text-center">Fast Terminal Switch</div>
                    <div class="grid grid-cols-2 gap-2">
                        <a href="../kitchen-dashboard.php" class="h-11 rounded-2xl bg-white/[0.03] border border-white/10 hover:border-amber-500/40 text-amber-400 text-xs font-semibold flex items-center justify-center gap-1.5 transition-colors active:scale-[0.98]">
                            <?= Icon::svg('chef', 'w-4 h-4') ?>
                            <span>Kitchen (KDS)</span>
                        </a>
                        <a href="../super-admin/login.php" class="h-11 rounded-2xl bg-white/[0.03] border border-white/10 hover:border-zinc-500 text-zinc-200 text-xs font-semibold flex items-center justify-center gap-1.5 transition-colors active:scale-[0.98]">
                            <?= Icon::svg('shield', 'w-4 h-4 text-amber-400') ?>
                            <span>Super Admin</span>
                        </a>
                    </div>
                </div>

                <!-- Credential Hints Helper Pill for Local Testing -->
                <div class="p-3 rounded-2xl bg-white/[0.02] border border-white/5 text-[11px] text-zinc-400 flex items-center justify-between">
                    <span class="font-mono text-zinc-500">Seed Demo:</span>
                    <span class="font-mono text-amber-400 font-semibold">owner@example.com / password123</span>
                </div>
            </div>

            <!-- Bottom Copyright / Security -->
            <div class="text-center pt-6 text-[11px] text-zinc-500 font-medium">
                RMS SaaS • Session authentication and audit logging enabled
            </div>
        </section>
    </main>

    <script>
        function togglePasswordVisibility() {
            const pwdInput = document.getElementById('password');
            const toggleBtn = document.getElementById('togglePasswordBtn');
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
