<?php
require_once 'config.php';
$conn = getDBConnection();
$sessionCheck = CustomerSessionService::validateSession($conn);

if (!$sessionCheck['valid']) {
    http_response_code($sessionCheck['code']);
    $lockIcon = class_exists('Icon') ? Icon::svg('lock', 'w-6 h-6') : '';
    $homeIcon = class_exists('Icon') ? Icon::svg('home', 'w-4 h-4') : '';
    die('<!DOCTYPE html><html lang="en" class="h-full bg-zinc-950 text-white"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>' . htmlspecialchars($sessionCheck['title']) . '</title><script src="https://cdn.tailwindcss.com"></script><link rel="stylesheet" href="css/elevation.css"></head><body class="h-full flex items-center justify-center p-4 text-center antialiased selection:bg-amber-500 selection:text-zinc-950" style="font-family: -apple-system, BlinkMacSystemFont, \'SF Pro Text\', system-ui, sans-serif;"><div class="max-w-md w-full bg-zinc-900 border border-zinc-800/80 p-8 rounded-3xl space-y-4 shadow-2xl"><div class="w-12 h-12 mx-auto rounded-2xl bg-rose-500/10 border border-rose-500/20 text-rose-400 flex items-center justify-center">' . $lockIcon . '</div><h1 class="text-xl font-bold tracking-tight text-white">' . htmlspecialchars($sessionCheck['title']) . '</h1><p class="text-sm text-zinc-400 leading-relaxed">' . htmlspecialchars($sessionCheck['message']) . '</p><div class="pt-4"><a href="index.php" class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-2xl bg-amber-500 hover:bg-amber-400 text-zinc-950 font-semibold text-xs transition-colors active:scale-95 shadow-lg shadow-amber-500/20">' . $homeIcon . ' Return to Home</a></div></div></body></html>');
}

$table_num = htmlspecialchars($_SESSION['customer_table_id']);
?>
<!DOCTYPE html>
<html lang="en" class="h-full bg-zinc-950 text-zinc-100">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover">
    <meta name="theme-color" content="#FF5700">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="RMS SaaS Cart">
    <title>Your Cart - RMS SaaS</title>
    <link rel="manifest" href="manifest.json">
    <link rel="apple-touch-icon" href="images/icon-180.png">
    <link rel="icon" type="image/png" href="images/favicon.png">
    <link rel="stylesheet" href="css/modern.css">
    <link rel="stylesheet" href="css/elevation.css">
    <script src="js/icons.js"></script>
    <script src="js/pwa-app.js" defer></script>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
      tailwind.config = {
        theme: {
          extend: {
            colors: {
              amber: {
                500: '#f59e0b',
                600: '#d97706',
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
        body { overscroll-behavior-y: contain; -webkit-tap-highlight-color: transparent; font-family: -apple-system, BlinkMacSystemFont, 'SF Pro Text', system-ui, sans-serif; background-color: #09090b !important; color: #f4f4f5; }
    </style>
</head>
<body class="min-h-full bg-zinc-950 text-zinc-100 pb-24 font-sans antialiased selection:bg-amber-500 selection:text-zinc-950">

    <!-- Sticky Mobile Header -->
    <header class="sticky top-0 z-40 bg-zinc-950/85 backdrop-blur-xl border-b border-zinc-800/80 px-4 py-3.5">
        <div class="max-w-md mx-auto flex items-center justify-between gap-3">
            <a href="menu.php?table=<?php echo urlencode($table_num); ?>" class="flex items-center gap-2 text-base font-bold tracking-tight text-white">
                <span class="w-8 h-8 rounded-lg bg-amber-500/10 border border-amber-500/20 text-amber-400 flex items-center justify-center shrink-0"><?= Icon::svg('coffee', 'w-4 h-4') ?></span>
                <span>QR Cafe &amp; Dining</span>
            </a>
            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-amber-500/10 border border-amber-500/20 text-amber-400 font-semibold text-xs">
                <?= Icon::svg('map-pin', 'w-3.5 h-3.5') ?>
                <span>Table <?php echo $table_num; ?></span>
            </span>
        </div>
    </header>

    <main class="max-w-md mx-auto px-4 pt-4">
        <div class="bg-zinc-900/90 border border-zinc-800 rounded-3xl p-5 shadow-2xl">
            <h1 class="text-xl font-bold tracking-tight text-white mb-4 flex items-center gap-2">
                <span class="text-amber-400 inline-flex items-center"><?= Icon::svg('shopping-cart', 'w-5 h-5') ?></span>
                <span>Your Cart Summary</span>
            </h1>

            <div id="cartItemsContainer" class="space-y-3 mb-4">
                <!-- Rendered dynamically by JS -->
            </div>

            <div id="emptyCartView" style="display: none;" class="text-center py-10 space-y-3">
                <div class="w-12 h-12 mx-auto rounded-2xl bg-zinc-800/80 text-zinc-400 flex items-center justify-center">
                    <?= Icon::svg('shopping-cart', 'w-6 h-6') ?>
                </div>
                <h3 class="text-base font-bold text-white">Your cart is empty</h3>
                <p class="text-xs text-zinc-400">Add some dishes from our menu to get started.</p>
                <a href="menu.php?table=<?php echo urlencode($table_num); ?>" class="h-11 w-full rounded-2xl bg-amber-500 hover:bg-amber-400 text-zinc-950 font-semibold text-sm flex items-center justify-center transition-colors active:scale-95 shadow-lg shadow-amber-500/20">
                    Browse Menu
                </a>
            </div>

            <div id="cartSummaryView" class="pt-4 border-t border-zinc-800">
                <div class="flex justify-between items-center mb-4 font-bold text-base">
                    <span class="text-zinc-400">Total Amount</span>
                    <span id="pageCartTotal" class="text-amber-400 text-2xl font-mono tabular-nums">Rs. 0.00</span>
                </div>

                <a href="checkout.php?table=<?php echo urlencode($table_num); ?>" id="pageCheckoutBtn" class="h-12 w-full rounded-2xl bg-gradient-to-r from-amber-500 to-amber-600 text-zinc-950 font-bold text-sm flex items-center justify-center gap-2 active:scale-95 shadow-lg shadow-amber-500/20">
                    <span>Proceed to Checkout</span>
                    <?= Icon::svg('arrow-right', 'w-4 h-4') ?>
                </a>
            </div>
        </div>
    </main>

    <!-- Fixed Bottom Tab Bar -->
    <nav class="fixed bottom-0 left-0 right-0 z-40 max-w-md mx-auto bg-zinc-950/90 backdrop-blur-xl border-t border-zinc-800/80 flex justify-around items-center h-16 rounded-t-2xl px-2">
        <a href="menu.php?table=<?php echo urlencode($table_num); ?>" class="flex flex-col items-center gap-1 text-zinc-400 hover:text-zinc-200 font-semibold text-[11px] transition-colors">
            <?= Icon::svg('utensils', 'w-5 h-5') ?>
            <span>Menu</span>
        </a>
        <a href="cart.php?table=<?php echo urlencode($table_num); ?>" class="relative flex flex-col items-center gap-1 text-amber-500 font-semibold text-[11px]">
            <?= Icon::svg('shopping-cart', 'w-5 h-5') ?>
            <span>Cart</span>
            <span class="cart-badge absolute -top-1 -right-2 bg-amber-500 text-zinc-950 font-bold tabular-nums text-[9px] w-4 h-4 rounded-full flex items-center justify-center" style="display: none;">0</span>
        </a>
        <button onclick="callWaiter()" class="flex flex-col items-center gap-1 text-zinc-400 hover:text-zinc-200 font-semibold text-[11px] transition-colors">
            <?= Icon::svg('bell', 'w-5 h-5') ?>
            <span>Waiter</span>
        </button>
        <a href="order-success.php?table=<?php echo urlencode($table_num); ?>" class="flex flex-col items-center gap-1 text-zinc-400 hover:text-zinc-200 font-semibold text-[11px] transition-colors">
            <?= Icon::svg('clipboard-list', 'w-5 h-5') ?>
            <span>Tracker</span>
        </a>
    </nav>

    <script src="js/modern.js"></script>
    <script>
        function escHtmlCart(str) {
            return String(str ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        }

        function renderCartPage() {
            const container = document.getElementById('cartItemsContainer');
            const emptyView = document.getElementById('emptyCartView');
            const summaryView = document.getElementById('cartSummaryView');
            const totalEl = document.getElementById('pageCartTotal');

            if (!container) return;

            if (cart.length === 0) {
                container.innerHTML = '';
                if (emptyView) emptyView.style.display = 'block';
                if (summaryView) summaryView.style.display = 'none';
                return;
            }

            if (emptyView) emptyView.style.display = 'none';
            if (summaryView) summaryView.style.display = 'block';

            container.innerHTML = cart.map(item => {
                let customText = '';
                if (item.customizations) {
                    if (item.customizations.spice_level) customText += `${escHtmlCart(item.customizations.spice_level)}`;
                    if (item.customizations.extras && item.customizations.extras.length > 0) {
                        const extraNames = item.customizations.extras.map(e => escHtmlCart(e.name)).join(', ');
                        customText += (customText ? ' | ' : '') + `+ ${extraNames}`;
                    }
                }

                return `
                    <div class="bg-zinc-950/80 border border-zinc-800/60 rounded-2xl p-3 flex items-center justify-between gap-3">
                        <div class="flex items-center gap-3 min-w-0">
                            <div class="w-10 h-10 rounded-xl bg-zinc-900 border border-zinc-800 text-amber-400 flex items-center justify-center shrink-0">${RMSIcon.svg('utensils', 'w-5 h-5')}</div>
                            <div class="min-w-0">
                                <div class="font-semibold text-xs text-white truncate">${escHtmlCart(item.name)}</div>
                                ${customText ? `<div class="text-[11px] text-zinc-400 inline-flex items-center gap-1 mt-0.5">${RMSIcon.svg('flame', 'w-3 h-3 text-amber-400')} ${customText}</div>` : ''}
                                <div class="text-xs font-bold text-amber-400 font-mono tabular-nums mt-0.5">${formatPrice(item.price * item.quantity)}</div>
                            </div>
                        </div>
                        <div class="flex items-center gap-2 shrink-0">
                            <div class="flex items-center gap-1.5 bg-zinc-900 border border-zinc-800 rounded-xl p-1">
                                <button class="w-6 h-6 rounded-lg bg-zinc-800 text-white font-bold text-xs flex items-center justify-center active:bg-amber-500 active:text-zinc-950" onclick="updateQuantity(${Number(item.id)}, -1, ${JSON.stringify(item.customizations || {}).replace(/"/g, '&quot;')})" aria-label="Decrease quantity">${RMSIcon.svg('minus', 'w-3 h-3')}</button>
                                <span class="text-xs font-bold text-white w-5 text-center tabular-nums">${Number(item.quantity)}</span>
                                <button class="w-6 h-6 rounded-lg bg-zinc-800 text-white font-bold text-xs flex items-center justify-center active:bg-amber-500 active:text-zinc-950" onclick="updateQuantity(${Number(item.id)}, 1, ${JSON.stringify(item.customizations || {}).replace(/"/g, '&quot;')})" aria-label="Increase quantity">${RMSIcon.svg('plus', 'w-3 h-3')}</button>
                            </div>
                            <button class="text-rose-400 hover:text-rose-300 p-1.5 rounded-lg" onclick="removeFromCart(${Number(item.id)}, ${JSON.stringify(item.customizations || {}).replace(/"/g, '&quot;')})" aria-label="Remove item">${RMSIcon.svg('x', 'w-3.5 h-3.5')}</button>
                        </div>
                    </div>
                `;
            }).join('');

            if (totalEl) totalEl.textContent = formatPrice(getCartTotal());
        }

        document.addEventListener('DOMContentLoaded', renderCartPage);
    </script>
</body>
</html>
