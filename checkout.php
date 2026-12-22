<?php
// Checkout Page - Order Review & Confirmation
require_once 'config.php';

$conn = getDBConnection();
$sessionCheck = CustomerSessionService::validateSession($conn);

if (!$sessionCheck['valid']) {
    http_response_code($sessionCheck['code']);
    $lockIcon = class_exists('Icon') ? Icon::svg('lock', 'w-6 h-6') : '';
    $homeIcon = class_exists('Icon') ? Icon::svg('home', 'w-4 h-4') : '';
    die('<!DOCTYPE html><html lang="en" class="h-full bg-zinc-950 text-white"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>' . htmlspecialchars($sessionCheck['title']) . '</title><script src="https://cdn.tailwindcss.com"></script><link rel="stylesheet" href="css/elevation.css"></head><body class="h-full flex items-center justify-center p-4 text-center antialiased selection:bg-amber-500 selection:text-zinc-950" style="font-family: -apple-system, BlinkMacSystemFont, \'SF Pro Text\', system-ui, sans-serif;"><div class="max-w-md w-full bg-zinc-900 border border-zinc-800/80 p-8 rounded-3xl space-y-4 shadow-2xl"><div class="w-12 h-12 mx-auto rounded-2xl bg-rose-500/10 border border-rose-500/20 text-rose-400 flex items-center justify-center">' . $lockIcon . '</div><h1 class="text-xl font-bold tracking-tight text-white">' . htmlspecialchars($sessionCheck['title']) . '</h1><p class="text-sm text-zinc-400 leading-relaxed">' . htmlspecialchars($sessionCheck['message']) . '</p><div class="pt-4"><a href="index.php" class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-2xl bg-amber-500 hover:bg-amber-400 text-zinc-950 font-semibold text-xs transition-colors active:scale-95 shadow-lg shadow-amber-500/20">' . $homeIcon . ' Return to Home</a></div></div></body></html>');
}

$table_num = strval($_SESSION['customer_table_id']);
$csrfToken = CSRF::generateToken();
?>
<!DOCTYPE html>
<html lang="en" class="h-full bg-zinc-950 text-zinc-100">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover">
    <meta name="theme-color" content="#FF5700">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="RMS SaaS Checkout">
    <title>Review &amp; Place Order - RMS SaaS</title>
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
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
</head>
<body class="min-h-full bg-zinc-950 text-zinc-100 pb-24 lg:pb-12 font-sans antialiased selection:bg-amber-500 selection:text-zinc-950">

    <!-- Top Header -->
    <header class="sticky top-0 z-40 bg-zinc-950/85 backdrop-blur-xl border-b border-zinc-800/80 px-4 py-3.5">
        <div class="max-w-4xl mx-auto flex items-center justify-between gap-3">
            <a href="menu.php" class="inline-flex items-center gap-1.5 font-semibold text-xs text-amber-400 hover:text-amber-300 transition-colors">
                <?= Icon::svg('arrow-left', 'w-4 h-4') ?>
                <span>Back to Menu</span>
            </a>
            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-amber-500/10 border border-amber-500/20 text-amber-400 font-semibold text-xs">
                <?= Icon::svg('map-pin', 'w-3.5 h-3.5') ?>
                <span>Table <?php echo htmlspecialchars($table_num); ?></span>
            </span>
        </div>
    </header>

    <!-- Main Adaptive Container -->
    <main class="max-w-4xl mx-auto px-4 pt-4 space-y-6">

        <div class="text-center md:text-left pt-2">
            <h1 class="text-xl md:text-2xl font-bold tracking-tight text-white">Review Your Order</h1>
            <p class="text-xs text-zinc-400 mt-1">Verify items before sending to the kitchen for Table <?php echo htmlspecialchars($table_num); ?></p>
        </div>

        <!-- 2-Column Responsive Grid on Desktop -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-start">

            <!-- Left Side: Order Items Breakdown -->
            <section class="bg-zinc-900/90 border border-zinc-800/80 rounded-3xl p-5 shadow-2xl space-y-4">
                <h2 class="text-sm font-bold text-white flex items-center gap-2 border-b border-zinc-800 pb-3">
                    <span class="text-amber-400 inline-flex items-center"><?= Icon::svg('shopping-cart', 'w-4 h-4') ?></span>
                    <span>Selected Order Items</span>
                </h2>

                <div id="checkoutItemsList" class="cart-items space-y-3 max-h-[350px] overflow-y-auto pr-1">
                    <!-- Rendered dynamically by JS -->
                </div>

                <div class="pt-3 border-t border-zinc-800 space-y-2">
                    <div class="flex justify-between items-center text-sm font-semibold text-zinc-400">
                        <span>Subtotal</span>
                        <span id="checkoutSubtotal" class="text-white font-mono tabular-nums">Rs. 0.00</span>
                    </div>
                    <div class="flex justify-between items-center text-sm font-semibold text-zinc-400">
                        <span>Taxes &amp; Service Charge</span>
                        <span class="text-emerald-400 font-bold text-xs uppercase tracking-wider">Included</span>
                    </div>
                    <div class="flex justify-between items-center text-base font-bold pt-2 border-t border-zinc-800/60">
                        <span class="text-zinc-200">Total Amount</span>
                        <span id="cartTotal" class="text-amber-400 text-xl font-mono tabular-nums">Rs. 0.00</span>
                    </div>
                </div>
            </section>

            <!-- Right Side: Special Requests & Send Order -->
            <section class="bg-zinc-900/90 border border-zinc-800/80 rounded-3xl p-5 shadow-2xl space-y-5">
                <h2 class="text-sm font-bold text-white flex items-center gap-2 border-b border-zinc-800 pb-3">
                    <span class="text-amber-400 inline-flex items-center"><?= Icon::svg('file-text', 'w-4 h-4') ?></span>
                    <span>Special Cooking Instructions</span>
                </h2>

                <div>
                    <label class="block text-xs font-semibold text-zinc-300 mb-1.5">Cooking Notes / Allergy Requests (Optional)</label>
                    <textarea id="orderNotes" rows="3" placeholder="e.g. Less sugar in coffee, extra crispy fries, no onion..." class="w-full bg-zinc-950 border border-zinc-800 rounded-2xl p-3.5 text-xs text-white placeholder-zinc-400 outline-none focus:border-amber-500 resize-none"></textarea>
                </div>

                <div class="bg-amber-500/10 border border-amber-500/20 p-3.5 rounded-2xl text-xs text-amber-300 space-y-1">
                    <div class="font-bold flex items-center gap-1.5">
                        <?= Icon::svg('bolt', 'w-4 h-4') ?>
                        <span>Fast Order Delivery</span>
                    </div>
                    <p class="text-xs text-zinc-300 leading-relaxed">Once confirmed, your order tickets go straight to the kitchen display. Payment options are available anytime after placing your order.</p>
                </div>

                <!-- Confirm Order Button -->
                <button id="confirmOrderBtn" onclick="submitOrder()" class="h-14 w-full rounded-2xl bg-amber-500 hover:bg-amber-400 text-zinc-950 font-bold text-sm active:scale-95 flex items-center justify-center gap-2 transition-colors">
                    <?= Icon::svg('rocket', 'w-4 h-4') ?>
                    <span>Place Order &amp; Send to Kitchen</span>
                </button>
            </section>

        </div>

    </main>

    <script src="js/modern.js"></script>
    <script>
        const CHECKOUT_CSRF = <?= json_encode($csrfToken) ?>;
        const BTN_IDLE_HTML = `${RMSIcon.svg('rocket', 'w-4 h-4')} <span>Place Order &amp; Send to Kitchen</span>`;

        function submitOrder() {
            const currentCart = JSON.parse(localStorage.getItem('cart')) || (typeof cart !== 'undefined' ? cart : []);
            if (!currentCart || currentCart.length === 0) {
                showToast('Your cart is empty', 'warning');
                return;
            }

            const btn = document.getElementById('confirmOrderBtn');
            if (btn) {
                btn.disabled = true;
                btn.classList.add('opacity-50', 'pointer-events-none');
                btn.innerHTML = `${RMSIcon.svg('clock', 'w-4 h-4')} <span>Sending Order...</span>`;
            }

            const notes = document.getElementById('orderNotes')?.value.trim() || '';

            fetch('place-order.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-Token': CHECKOUT_CSRF
                },
                body: JSON.stringify({
                    csrf_token: CHECKOUT_CSRF,
                    payment_method: 'pending',
                    notes: notes,
                    cart: currentCart,
                    items: currentCart
                })
            })
            .then(r => r.json())
            .then(data => {
                if (data.success) {
                    showOrderPlacedTickModal(data.order, `order-success.php?order_id=${data.order.id}`);
                } else {
                    showToast(data.message || 'Failed to place order', 'error');
                    if (btn) {
                        btn.disabled = false;
                        btn.classList.remove('opacity-50', 'pointer-events-none');
                        btn.innerHTML = BTN_IDLE_HTML;
                    }
                }
            })
            .catch(err => {
                console.error(err);
                showToast('Network error while placing order', 'error');
                if (btn) {
                    btn.disabled = false;
                    btn.classList.remove('opacity-50', 'pointer-events-none');
                    btn.innerHTML = BTN_IDLE_HTML;
                }
            });
        }

        document.addEventListener('DOMContentLoaded', () => {
            updateCartPanel();
            const subtotalEl = document.getElementById('checkoutSubtotal');
            if (subtotalEl) subtotalEl.textContent = formatPrice(getCartTotal());
        });
    </script>
</body>
</html>
