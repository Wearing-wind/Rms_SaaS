<?php
// super-admin/includes/header.php - Super Admin Dashboard Header & Navigation Bar
require_once __DIR__ . '/../../config.php';
Auth::requireSuperAdmin();

$conn = getDBConnection();
$actionableRequests = 0;
if ($conn) {
    $nRes = $conn->query("SELECT COUNT(*) as cnt FROM restaurant_requests WHERE status IN ('PENDING', 'CONTACTED')");
    if ($nRes && $row = $nRes->fetch_assoc()) {
        $actionableRequests = (int)$row['cnt'];
    }
}
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en" class="h-full bg-[#090A0F] text-zinc-100">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover">
    <meta name="theme-color" content="#090A0F">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="RMS SaaS Super Admin">
    <meta name="csrf-token" content="<?php echo htmlspecialchars(CSRF::generateToken(), ENT_QUOTES, 'UTF-8'); ?>">
    <title><?= htmlspecialchars($pageTitle ?? 'Super Admin Dashboard') ?> - RMS SaaS Platform</title>
    <link rel="manifest" href="../manifest.json">
    <link rel="apple-touch-icon" href="../images/icon-180.png">
    <link rel="icon" type="image/png" href="../images/favicon.png">
    <link rel="stylesheet" href="../css/modern.css">
    <link rel="stylesheet" href="../css/elevation.css">
    <script src="../js/icons.js"></script>
    <script src="../js/pwa-app.js" defer></script>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
      window.RMS_CSRF_TOKEN = '<?php echo htmlspecialchars(CSRF::generateToken(), ENT_QUOTES, 'UTF-8'); ?>';
      tailwind.config = {
        theme: {
          extend: {
            fontFamily: {
              sans: ['-apple-system', 'BlinkMacSystemFont', '"SF Pro Text"', '"SF Pro Display"', '"Segoe UI"', 'system-ui', 'sans-serif'],
              mono: ['ui-monospace', '"SF Mono"', 'Menlo', 'Consolas', 'monospace']
            }
          }
        }
      }
    </script>
    <style>
        body { font-family: -apple-system, BlinkMacSystemFont, 'SF Pro Text', 'SF Pro Display', 'Segoe UI', system-ui, sans-serif; }
    </style>
</head>
<body class="h-full flex flex-col bg-[#090A0F] font-sans antialiased selection:bg-amber-500/30 selection:text-white">
    <!-- Top Navigation Bar -->
    <header class="frosted-header sticky top-0 z-40">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <div class="flex items-center space-x-6">
                <a href="index.php" class="flex items-center space-x-3">
                    <div class="w-10 h-10 rounded-xl bg-amber-500 flex items-center justify-center text-zinc-950 font-black shadow-lg shadow-amber-500/20">
                        <?php echo Icon::svg('bolt', 'w-5 h-5', '2.2'); ?>
                    </div>
                    <div>
                        <span class="text-base font-bold tracking-tight text-white block">RMS SaaS</span>
                        <span class="text-[10px] text-amber-400 font-semibold uppercase tracking-wider block">Super Admin Portal</span>
                    </div>
                </a>

                <nav class="hidden md:flex items-center space-x-1 pl-6 border-l border-white/10">
                    <a href="index.php" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-semibold transition-all <?= $currentPage === 'index.php' ? 'bg-amber-500/12 text-amber-400 border border-amber-500/25' : 'text-zinc-400 hover:text-white hover:bg-white/[0.04]' ?>">
                        <?php echo Icon::svg('chart', 'w-3.5 h-3.5'); ?>
                        <span>Overview</span>
                    </a>
                    <a href="restaurants.php" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-semibold transition-all <?= $currentPage === 'restaurants.php' || $currentPage === 'create-restaurant.php' ? 'bg-amber-500/12 text-amber-400 border border-amber-500/25' : 'text-zinc-400 hover:text-white hover:bg-white/[0.04]' ?>">
                        <?php echo Icon::svg('store', 'w-3.5 h-3.5'); ?>
                        <span>Restaurants</span>
                    </a>
                    <a href="requests.php" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-semibold relative transition-all <?= $currentPage === 'requests.php' ? 'bg-amber-500/12 text-amber-400 border border-amber-500/25' : 'text-zinc-400 hover:text-white hover:bg-white/[0.04]' ?>">
                        <?php echo Icon::svg('inbox', 'w-3.5 h-3.5'); ?>
                        <span>Requests</span>
                        <?php if ($actionableRequests > 0): ?>
                            <span class="ml-1 inline-flex items-center justify-center px-1.5 py-0.5 text-[10px] font-bold leading-none text-zinc-950 bg-amber-400 rounded-full tabular-nums">
                                <?= $actionableRequests ?>
                            </span>
                        <?php endif; ?>
                    </a>
                    <a href="subscriptions.php" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-semibold transition-all <?= $currentPage === 'subscriptions.php' ? 'bg-amber-500/12 text-amber-400 border border-amber-500/25' : 'text-zinc-400 hover:text-white hover:bg-white/[0.04]' ?>">
                        <?php echo Icon::svg('card', 'w-3.5 h-3.5'); ?>
                        <span>Subscriptions</span>
                    </a>
                </nav>
            </div>

            <div class="flex items-center space-x-3">
                <a href="../index.php" target="_blank" class="hidden sm:inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl border border-white/10 bg-white/[0.03] text-xs font-semibold text-zinc-300 hover:bg-white/[0.07] transition-colors">
                    <?php echo Icon::svg('globe', 'w-3.5 h-3.5'); ?>
                    <span>Public Site</span>
                    <?php echo Icon::svg('arrow-up-right', 'w-3 h-3 text-zinc-400'); ?>
                </a>
                <div class="flex items-center space-x-3 pl-3 border-l border-white/10">
                    <div class="text-right hidden sm:block">
                        <span class="text-xs font-bold text-white block"><?= htmlspecialchars($_SESSION['full_name'] ?? 'Super Admin') ?></span>
                        <span class="text-[10px] text-zinc-400 font-medium block">Platform Administrator</span>
                    </div>
                    <a href="logout.php" class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl border border-rose-500/25 bg-rose-500/10 text-rose-400 hover:bg-rose-500/20 text-xs font-semibold transition-all">
                        <span>Logout</span>
                        <?php echo Icon::svg('log-out', 'w-3.5 h-3.5'); ?>
                    </a>
                </div>

                <!-- Mobile Navigation Toggle -->
                <button type="button" aria-label="Toggle Menu" onclick="document.getElementById('sa-mobile-nav').classList.toggle('hidden');" class="md:hidden p-2 rounded-xl border border-white/10 bg-white/[0.04] text-zinc-300">
                    <?php echo Icon::svg('menu', 'w-5 h-5'); ?>
                </button>
            </div>
        </div>

        <!-- Mobile Responsive Dropdown Navigation -->
        <div id="sa-mobile-nav" class="hidden md:hidden border-t border-white/10 bg-[#0D0F17] p-4 space-y-1.5">
            <a href="index.php" class="flex items-center gap-2 px-3 py-2 rounded-xl text-xs font-semibold text-zinc-300 hover:bg-white/[0.05]"><?php echo Icon::svg('chart', 'w-4 h-4'); ?> Overview</a>
            <a href="restaurants.php" class="flex items-center gap-2 px-3 py-2 rounded-xl text-xs font-semibold text-zinc-300 hover:bg-white/[0.05]"><?php echo Icon::svg('store', 'w-4 h-4'); ?> Restaurants</a>
            <a href="requests.php" class="flex items-center gap-2 px-3 py-2 rounded-xl text-xs font-semibold text-zinc-300 hover:bg-white/[0.05]"><?php echo Icon::svg('inbox', 'w-4 h-4'); ?> Requests (<?= $actionableRequests ?>)</a>
            <a href="subscriptions.php" class="flex items-center gap-2 px-3 py-2 rounded-xl text-xs font-semibold text-zinc-300 hover:bg-white/[0.05]"><?php echo Icon::svg('card', 'w-4 h-4'); ?> Subscriptions</a>
            <a href="../index.php" target="_blank" class="flex items-center gap-2 px-3 py-2 rounded-xl text-xs font-semibold text-amber-400 hover:bg-white/[0.05]"><?php echo Icon::svg('globe', 'w-4 h-4'); ?> Public Landing Site</a>
        </div>
    </header>
    <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8">
