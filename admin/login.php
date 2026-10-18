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
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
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
        .bg-mesh-glow {
            background-image: 
                radial-gradient(circle at 20% 15%, rgba(249, 115, 22, 0.12) 0%, transparent 45%),
                radial-gradient(circle at 80% 85%, rgba(16, 185, 129, 0.08) 0%, transparent 50%),
                radial-gradient(circle at 50% 50%, rgba(99, 102, 241, 0.05) 0%, transparent 60%);
        }
        .testimonial-slide {
            transition: opacity 0.5s cubic-bezier(0.16, 1, 0.3, 1), transform 0.5s cubic-bezier(0.16, 1, 0.3, 1);
        }
    </style>
</head>
<body class="min-h-full flex items-center justify-center p-0 lg:p-6 font-sans antialiased selection:bg-brand-500 selection:text-white bg-[#090A0F] bg-mesh-glow">

    <!-- SPLIT-SCREEN AUTHENTICATION CONTAINER -->
    <main class="w-full max-w-6xl min-h-screen lg:min-h-[720px] grid grid-cols-1 lg:grid-cols-12 bg-[#0D0F17]/95 lg:border lg:border-white/10 lg:rounded-3xl shadow-2xl overflow-hidden backdrop-blur-2xl">
        
        <!-- LEFT COLUMN: BRAND VISUAL & OPERATIONS HIGHLIGHTS (DESKTOP) -->
        <section class="hidden lg:flex lg:col-span-6 relative flex-col justify-between p-12 overflow-hidden border-r border-white/5 bg-gradient-to-b from-[#131622] via-[#0D0F17] to-[#090A0F]">
            
            <!-- Ambience Photography Backdrop with Blur & Dark Mask -->
            <div class="absolute inset-0 bg-cover bg-center opacity-30 mix-blend-luminosity scale-105 transform hover:scale-100 transition-transform duration-1000 ease-out" style="background-image: url('../assets/images/landing/restaurant-ambience.png');"></div>
            <div class="absolute inset-0 bg-gradient-to-t from-[#090A0F] via-[#090A0F]/80 to-transparent"></div>
            <div class="absolute inset-0 bg-gradient-to-r from-transparent via-[#090A0F]/50 to-[#090A0F]"></div>

            <!-- Top Header & Brand Identity -->
            <div class="relative z-10 space-y-4">
                <div class="inline-flex items-center gap-2.5 px-3.5 py-1.5 rounded-full bg-white/5 border border-white/10 backdrop-blur-md">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                    <span class="text-[11px] font-mono tracking-wider uppercase text-zinc-300 font-semibold">Hospitality Cloud OS v4.2</span>
                </div>

                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-brand-500 via-amber-500 to-amber-600 flex items-center justify-center text-white text-2xl font-black shadow-xl shadow-brand-500/25 border border-white/20">
                        ⚡
                    </div>
                    <div>
                        <h2 class="text-2xl font-black tracking-tight text-white">RMS <span class="text-brand-500">SaaS</span></h2>
                        <p class="text-xs text-zinc-400 font-medium">Enterprise Restaurant Operating Platform</p>
                    </div>
                </div>
            </div>

            <!-- Middle Feature Badges & Realtime Metrics -->
            <div class="relative z-10 my-8 space-y-4">
                <div class="grid grid-cols-2 gap-3">
                    <div class="p-4 rounded-2xl bg-white/[0.03] border border-white/10 backdrop-blur-md space-y-1 hover:border-brand-500/30 transition-colors">
                        <div class="text-[11px] font-mono uppercase text-zinc-400 font-medium">POS Terminal Speed</div>
                        <div class="text-xl font-black text-white tracking-tight flex items-center gap-1.5">
                            <span>⚡ &lt; 0.2s</span>
                        </div>
                        <p class="text-[10px] text-emerald-400 font-medium">Offline-tolerant local sync</p>
                    </div>
                    
                    <div class="p-4 rounded-2xl bg-white/[0.03] border border-white/10 backdrop-blur-md space-y-1 hover:border-brand-500/30 transition-colors">
                        <div class="text-[11px] font-mono uppercase text-zinc-400 font-medium">Kitchen Live Stream</div>
                        <div class="text-xl font-black text-white tracking-tight flex items-center gap-1.5">
                            <span>👨‍🍳 2s KDS</span>
                        </div>
                        <p class="text-[10px] text-brand-400 font-medium">Zero kitchen order loss</p>
                    </div>
                </div>

                <!-- Testimonial Slider / Live Metric Card -->
                <div class="p-5 rounded-2xl bg-gradient-to-br from-white/[0.05] to-transparent border border-white/10 backdrop-blur-lg space-y-3">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-1 text-amber-400 text-xs">
                            ★★★★★
                        </div>
                        <span class="text-[10px] font-mono text-zinc-400 font-semibold uppercase">Verified Operator</span>
                    </div>
                    <blockquote class="text-sm font-medium text-zinc-200 leading-relaxed italic">
                        "The instant KDS order dispatch and QR floor billing reduced our weekend table turnaround time by 34 minutes per party. Flawless execution."
                    </blockquote>
                    <div class="flex items-center gap-3 pt-1 border-t border-white/5">
                        <div class="w-8 h-8 rounded-full bg-brand-500/20 border border-brand-500/40 flex items-center justify-center text-xs font-black text-brand-400">
                            MK
                        </div>
                        <div>
                            <div class="text-xs font-bold text-white">Chef Marco Rossi</div>
                            <div class="text-[10px] text-zinc-400">Executive Director • The Copper Grille</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bottom Footnote -->
            <div class="relative z-10 flex items-center justify-between text-xs text-zinc-500 pt-4 border-t border-white/5">
                <span class="font-mono text-[11px]">SOC2 Type II • ISO 27001 Compliant</span>
                <span class="flex items-center gap-1.5 text-zinc-400">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span> 99.98% Service Uptime
                </span>
            </div>
        </section>

        <!-- RIGHT COLUMN: HIGH-CONTRAST TACTILE LOGIN FORM -->
        <section class="col-span-1 lg:col-span-6 flex flex-col justify-between p-6 sm:p-10 lg:p-12 bg-[#090A0F]">
            
            <!-- Top Mobile Brand Header -->
            <div class="flex items-center justify-between mb-6 lg:mb-2">
                <div class="flex lg:hidden items-center gap-2.5">
                    <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-brand-500 to-amber-500 flex items-center justify-center text-white text-base font-black">⚡</div>
                    <span class="font-black text-lg text-white">RMS <span class="text-brand-500">SaaS</span></span>
                </div>
                <div class="ml-auto">
                    <a href="../index.php" class="text-xs text-zinc-400 hover:text-white transition-colors flex items-center gap-1 font-medium">
                        <span>← Back to Website</span>
                    </a>
                </div>
            </div>

            <!-- Center Form Content -->
            <div class="max-w-md w-full mx-auto my-auto space-y-6">
                
                <div class="space-y-1.5">
                    <h1 class="text-2xl sm:text-3xl font-black tracking-tight text-white">Staff & Manager Login</h1>
                    <p class="text-xs sm:text-sm text-zinc-400 font-medium">Access your restaurant dashboard, POS billing, and floor management.</p>
                </div>

                <!-- Error Flash Alert -->
                <?php if (isset($_SESSION['error'])): ?>
                    <div class="p-3.5 rounded-2xl bg-rose-500/10 border border-rose-500/30 text-rose-400 text-xs font-semibold flex items-center gap-2.5 shadow-lg shadow-rose-950/20">
                        <span class="text-base shrink-0">⚠️</span>
                        <span><?php echo htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?></span>
                    </div>
                <?php endif; ?>

                <?php if (isset($_SESSION['success'])): ?>
                    <div class="p-3.5 rounded-2xl bg-emerald-500/10 border border-emerald-500/30 text-emerald-400 text-xs font-semibold flex items-center gap-2.5 shadow-lg shadow-emerald-950/20">
                        <span class="text-base shrink-0">✓</span>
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
                                class="w-full h-12 bg-[#121520] border border-white/10 rounded-2xl px-4 text-sm text-white placeholder-zinc-500 outline-none transition-all duration-200 focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20 font-medium"
                            >
                            <span class="absolute right-4 top-3.5 text-zinc-500 text-sm">✉️</span>
                        </div>
                    </div>

                    <div class="space-y-1.5">
                        <div class="flex items-center justify-between">
                            <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-zinc-300">Password</label>
                            <span class="text-[11px] text-zinc-500 font-mono">Encrypted • Bcrypt</span>
                        </div>
                        <div class="relative">
                            <input 
                                type="password" 
                                id="password" 
                                name="password" 
                                placeholder="••••••••••••" 
                                required 
                                autocomplete="current-password"
                                class="w-full h-12 bg-[#121520] border border-white/10 rounded-2xl pl-4 pr-11 text-sm text-white placeholder-zinc-500 outline-none transition-all duration-200 focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20 font-medium"
                            >
                            <button 
                                type="button" 
                                onclick="togglePasswordVisibility()" 
                                id="togglePasswordBtn"
                                aria-label="Toggle password visibility" 
                                class="absolute right-3.5 top-3 text-zinc-400 hover:text-white transition-colors p-1 text-sm focus:outline-none"
                            >
                                👁️
                            </button>
                        </div>
                    </div>

                    <!-- Tactical Submit Button with Spring Hover & Tactile Active State -->
                    <button 
                        type="submit" 
                        class="w-full h-12 rounded-2xl bg-gradient-to-r from-brand-500 to-amber-500 hover:from-brand-600 hover:to-amber-600 text-zinc-950 font-black text-sm tracking-tight flex items-center justify-center gap-2 shadow-xl shadow-brand-500/20 transition-all duration-150 transform hover:-translate-y-0.5 active:scale-[0.98]"
                    >
                        <span>Sign In to Restaurant Portal</span>
                        <span class="font-bold text-base">→</span>
                    </button>
                </form>

                <!-- Quick Terminal Switchers -->
                <div class="pt-4 border-t border-white/5 space-y-2.5">
                    <div class="text-[10px] font-mono uppercase tracking-wider text-zinc-500 text-center">Fast Terminal Switch</div>
                    <div class="grid grid-cols-2 gap-2">
                        <a href="../kitchen-dashboard.php" class="h-11 rounded-2xl bg-white/[0.03] border border-white/10 hover:border-brand-500/40 text-amber-400 text-xs font-bold flex items-center justify-center gap-1.5 transition-all active:scale-[0.98]">
                            <span>👨‍🍳</span>
                            <span>Kitchen (KDS)</span>
                        </a>
                        <a href="../super-admin/login.php" class="h-11 rounded-2xl bg-white/[0.03] border border-white/10 hover:border-purple-500/40 text-purple-300 text-xs font-bold flex items-center justify-center gap-1.5 transition-all active:scale-[0.98]">
                            <span>⚡</span>
                            <span>Super Admin</span>
                        </a>
                    </div>
                </div>

                <!-- Credential Hints Helper Pill for Testing -->
                <div class="p-3 rounded-2xl bg-white/[0.02] border border-white/5 text-[11px] text-zinc-400 flex items-center justify-between">
                    <span class="font-mono text-zinc-500">Seed Demo:</span>
                    <span class="font-mono text-amber-400 font-semibold">owner@example.com / password123</span>
                </div>
            </div>

            <!-- Bottom Copyright / Security -->
            <div class="text-center pt-6 text-[11px] text-zinc-500 font-medium">
                RMS SaaS • All database sessions cryptographically secured & audited
            </div>
        </section>
    </main>

    <script>
        function togglePasswordVisibility() {
            const pwdInput = document.getElementById('password');
            const toggleBtn = document.getElementById('togglePasswordBtn');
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
