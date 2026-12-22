<?php
// Order Tracker & Settlement Page
require_once 'config.php';
$conn = getDBConnection();

// Validate session & table ownership (Fixes RMS-004 & RMS-005)
if (!isset($_SESSION['customer_table_id']) || empty($_SESSION['customer_table_id'])) {
    http_response_code(403);
    $lockIcon = class_exists('Icon') ? Icon::svg('lock', 'w-6 h-6') : '';
    die('<!DOCTYPE html><html lang="en" class="h-full bg-zinc-950 text-white"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>403 Session Required</title><script src="https://cdn.tailwindcss.com"></script><link rel="stylesheet" href="css/elevation.css"></head><body class="h-full flex items-center justify-center p-4 text-center antialiased" style="font-family: -apple-system, BlinkMacSystemFont, \'SF Pro Text\', system-ui, sans-serif;"><div class="max-w-md bg-zinc-900 border border-zinc-800/80 p-8 rounded-3xl space-y-4 shadow-2xl"><div class="w-12 h-12 mx-auto rounded-2xl bg-rose-500/10 border border-rose-500/20 text-rose-400 flex items-center justify-center">' . $lockIcon . '</div><h1 class="text-xl font-bold text-white">Table Session Required</h1><p class="text-sm text-zinc-400 leading-relaxed">Please scan your table QR code to view order details.</p></div></body></html>');
}

$table_num = strval($_SESSION['customer_table_id']);
$tenant_id = (int)($_SESSION['customer_restaurant_id'] ?? 0);
$order_id = isset($_GET['order_id']) ? intval($_GET['order_id']) : 0;

$order = null;
$order_items = [];
$calculated_total = 0;

if ($conn && $order_id > 0) {
    // Require order table_number + restaurant to match active session (Fixes RMS-004 / tenant isolation)
    $stmt = $conn->prepare("SELECT id, table_number, status, total_amount, notes, batch_number, created_at FROM orders WHERE id = ? AND table_number = ? AND restaurant_id = ? LIMIT 1");
    $stmt->bind_param("isi", $order_id, $table_num, $tenant_id);
    $stmt->execute();
    $order = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if ($order) {
        $items_stmt = $conn->prepare("SELECT oi.quantity, oi.price, m.name as item_name FROM order_items oi JOIN menu_items m ON oi.menu_item_id = m.id WHERE oi.order_id = ?");
        $items_stmt->bind_param("i", $order_id);
        $items_stmt->execute();
        $res = $items_stmt->get_result();
        while ($row = $res->fetch_assoc()) {
            $order_items[] = $row;
            $calculated_total += ($row['quantity'] * $row['price']);
        }
        $items_stmt->close();
    }
}

// Fetch Payment QR Settings
$setting = null;
if ($conn) {
    $sStmt = $conn->prepare("SELECT payment_note, qr_code_image FROM payment_settings WHERE is_active = 1 AND restaurant_id = ? LIMIT 1");
    $sStmt->bind_param("i", $tenant_id);
    $sStmt->execute();
    $res = $sStmt->get_result();
    if ($res && $res->num_rows > 0) {
        $setting = $res->fetch_assoc();
    }
    $sStmt->close();
}

// Fetch all active order batches for this dining session / table
$all_batches = [];
$session_grand_total = 0.0;

if ($conn && !empty($table_num)) {
    $bStmt = $conn->prepare("SELECT id, table_number, status, total_amount, batch_number, created_at FROM orders WHERE table_number = ? AND restaurant_id = ? AND payment_status = 'pending' AND status != 'cancelled' ORDER BY id ASC");
    $bStmt->bind_param("si", $table_num, $tenant_id);
    $bStmt->execute();
    $b_res = $bStmt->get_result();
    if ($b_res) {
        $biStmt = $conn->prepare("SELECT oi.quantity, oi.price, m.name as item_name FROM order_items oi JOIN menu_items m ON oi.menu_item_id = m.id WHERE oi.order_id = ?");
        while ($b_row = $b_res->fetch_assoc()) {
            $b_id = (int)$b_row['id'];
            $b_items = [];
            $biStmt->bind_param("i", $b_id);
            $biStmt->execute();
            $bi_res = $biStmt->get_result();
            if ($bi_res) {
                while ($bi = $bi_res->fetch_assoc()) {
                    $b_items[] = $bi;
                }
            }
            $b_row['items'] = $b_items;
            $all_batches[] = $b_row;
            $session_grand_total += (float)$b_row['total_amount'];
        }
        $biStmt->close();
    }
    $bStmt->close();
}

// Check if table status is vacant or all orders settled
$is_session_settled = false;
if ($conn && !empty($table_num)) {
    $tStmt = $conn->prepare("SELECT status FROM tables WHERE table_number = ? AND restaurant_id = ? LIMIT 1");
    $tStmt->bind_param("si", $table_num, $tenant_id);
    $tStmt->execute();
    $t_check = $tStmt->get_result();
    if ($t_check && $t_row = $t_check->fetch_assoc()) {
        if ($t_row['status'] === 'vacant') {
            $is_session_settled = true;
        }
    }
    $tStmt->close();
    if (empty($all_batches)) {
        $is_session_settled = true;
    }
}

$table_qr_token = getOrCreateTableToken($table_num);
$menu_url = 'menu.php?token=' . $table_qr_token;
?>
<!DOCTYPE html>
<html lang="en" class="h-full bg-zinc-950 text-zinc-100">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover">
    <meta name="theme-color" content="#FF5700">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="RMS Order Status">
    <title>Order #<?php echo $order_id; ?> Status - RMS SaaS</title>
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

    <!-- Header -->
    <header class="sticky top-0 z-40 bg-zinc-950/85 backdrop-blur-xl border-b border-zinc-800/80 px-4 py-3.5">
        <div class="max-w-4xl mx-auto flex items-center justify-between gap-3">
            <a href="<?php echo htmlspecialchars($menu_url); ?>" class="inline-flex items-center gap-1.5 font-semibold text-xs text-amber-400 hover:text-amber-300 transition-colors">
                <?= Icon::svg('arrow-left', 'w-4 h-4') ?>
                <span>Back to Menu</span>
            </a>
            <div class="flex items-center gap-2">
                <button onclick="callWaiterToTable('<?php echo htmlspecialchars($table_num); ?>')" class="px-3 py-1.5 rounded-full bg-amber-500/10 border border-amber-500/30 text-amber-400 font-semibold text-xs flex items-center gap-1.5 hover:bg-amber-500 hover:text-zinc-950 transition-colors active:scale-95">
                    <?= Icon::svg('bell', 'w-3.5 h-3.5') ?> <span class="hidden sm:inline">Call</span> Waiter
                </button>
                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-amber-500/10 border border-amber-500/20 text-amber-400 font-semibold text-xs">
                    <?= Icon::svg('map-pin', 'w-3.5 h-3.5') ?> Table <?php echo htmlspecialchars($table_num); ?>
                </span>
            </div>
        </div>
    </header>

    <main class="max-w-4xl mx-auto px-4 pt-4 space-y-6">

        <?php if (!$order): ?>
            <div class="bg-zinc-900 border border-zinc-800 rounded-3xl p-8 text-center space-y-3">
                <div class="w-12 h-12 mx-auto rounded-2xl bg-zinc-800/80 text-zinc-400 flex items-center justify-center"><?= Icon::svg('help-circle', 'w-6 h-6') ?></div>
                <h2 class="font-bold text-white text-lg">No Active Order Found</h2>
                <a href="<?php echo htmlspecialchars($menu_url); ?>" class="inline-flex items-center gap-1.5 px-6 py-2.5 rounded-2xl bg-amber-500 hover:bg-amber-400 text-zinc-950 font-semibold text-xs transition-colors">Browse Menu</a>
            </div>
        <?php else: ?>

            <?php
            $status = strtolower($order['status']);
            $is_cancelled = ($status === 'cancelled' || $status === 'rejected');
            
            // Extract rejection reason if available
            $reject_reason = '';
            if ($is_cancelled && !empty($order['notes'])) {
                if (preg_match('/\[REJECTED:\s*(.*?)\]/i', $order['notes'], $matches)) {
                    $reject_reason = trim($matches[1]);
                } else {
                    $reject_reason = $order['notes'];
                }
            }
            ?>

            <?php if ($is_cancelled): ?>
                <!-- CANCELLED ORDER DISPLAY CARD -->
                <section class="bg-zinc-900/90 border border-rose-500/40 rounded-3xl p-6 shadow-2xl space-y-5 text-center md:text-left">
                    <div class="flex flex-col md:flex-row md:items-center justify-between gap-3 border-b border-rose-500/20 pb-4">
                        <div>
                            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-rose-500/10 border border-rose-500/30 text-rose-400 font-bold text-xs mb-2">
                                <?= Icon::svg('alert-circle', 'w-3.5 h-3.5') ?> Order Cancelled by Kitchen
                            </div>
                            <h1 class="text-xl md:text-2xl font-bold text-white font-mono tabular-nums">Order #<?php echo $order_id; ?></h1>
                            <p class="text-xs text-zinc-400">Placed at <?php echo htmlspecialchars($order['created_at']); ?></p>
                        </div>
                        <div class="text-center md:text-right">
                            <span class="px-4 py-2 rounded-2xl bg-rose-500/20 border border-rose-500/40 text-rose-400 font-bold text-xs">CANCELLED</span>
                        </div>
                    </div>

                    <div class="bg-rose-500/10 border border-rose-500/20 rounded-2xl p-4 space-y-2 text-rose-300">
                        <div class="font-bold text-sm flex items-center gap-2">
                            <?= Icon::svg('alert-triangle', 'w-4 h-4') ?> Order Status Update
                        </div>
                        <p class="text-xs text-zinc-300">This order was cancelled by kitchen staff. No charges have been processed for Table <?php echo htmlspecialchars($table_num); ?>.</p>
                        <?php if (!empty($reject_reason)): ?>
                            <div class="pt-2 border-t border-rose-500/20 text-xs font-semibold text-rose-400">
                                Reason: <?php echo htmlspecialchars($reject_reason); ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <a href="<?php echo htmlspecialchars($menu_url); ?>" class="h-14 w-full rounded-2xl bg-gradient-to-r from-amber-500 to-amber-600 text-zinc-950 font-bold text-sm flex items-center justify-center gap-2 active:scale-95 shadow-xl shadow-amber-500/20">
                        <?= Icon::svg('shopping-cart', 'w-4 h-4') ?> Back to Menu &amp; Order Again
                    </a>
                </section>
            <?php else: ?>
                <!-- ACTIVE ORDER TRACKER CARD -->
                <section class="bg-zinc-900/90 border border-zinc-800 rounded-3xl p-6 shadow-2xl space-y-5 text-center md:text-left">
                    <div class="flex flex-col md:flex-row md:items-center justify-between gap-3 border-b border-zinc-800 pb-4">
                        <div>
                            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-500/10 border border-emerald-500/30 text-emerald-400 font-bold text-xs mb-2">
                                <?= Icon::svg('check-circle', 'w-3.5 h-3.5') ?> Order Received by Kitchen
                            </div>
                            <h1 class="text-xl md:text-2xl font-bold text-white font-mono tabular-nums">Order #<?php echo $order_id; ?></h1>
                            <p class="text-xs text-zinc-400">Placed at <?php echo htmlspecialchars($order['created_at']); ?></p>
                        </div>

                        <div class="text-center md:text-right">
                            <div class="text-xs text-zinc-400 font-semibold">Total Bill</div>
                            <div class="text-2xl font-bold text-amber-400 font-mono tabular-nums">Rs. <?php echo number_format($calculated_total ?: $order['total_amount'], 2); ?></div>
                        </div>
                    </div>

                    <!-- Status Progress Pipeline -->
                    <?php
                    $step1 = true;
                    $step2 = ($status === 'preparing' || $status === 'ready' || $status === 'completed');
                    $step3 = ($status === 'ready' || $status === 'completed');
                    $step4 = ($status === 'completed');
                    ?>

                    <div>
                        <h3 class="text-xs font-bold text-zinc-400 uppercase tracking-wider mb-3">Live Kitchen Status Tracker</h3>
                        <div class="grid grid-cols-4 gap-2 mb-4">
                            <div class="p-3 rounded-2xl border text-center transition-colors <?php echo $step1 ? 'bg-amber-500/10 border-amber-500 text-amber-400' : 'bg-zinc-950 border-zinc-800 text-zinc-500'; ?>">
                                <div class="flex justify-center"><?= Icon::svg('spark', 'w-5 h-5') ?></div>
                                <div class="text-[11px] font-bold mt-1.5">Received</div>
                            </div>
                            <div class="p-3 rounded-2xl border text-center transition-colors <?php echo $step2 ? 'bg-amber-500/10 border-amber-500 text-amber-400' : 'bg-zinc-950 border-zinc-800 text-zinc-500'; ?>">
                                <div class="flex justify-center"><?= Icon::svg('flame', 'w-5 h-5') ?></div>
                                <div class="text-[11px] font-bold mt-1.5">In Prep</div>
                            </div>
                            <div class="p-3 rounded-2xl border text-center transition-colors <?php echo $step3 ? 'bg-emerald-500/10 border-emerald-500 text-emerald-400' : 'bg-zinc-950 border-zinc-800 text-zinc-500'; ?>">
                                <div class="flex justify-center"><?= Icon::svg('check-circle', 'w-5 h-5') ?></div>
                                <div class="text-[11px] font-bold mt-1.5">Ready</div>
                            </div>
                            <div class="p-3 rounded-2xl border text-center transition-colors <?php echo $step4 ? 'bg-gradient-to-r from-amber-500 to-amber-600 border-amber-400 text-zinc-950' : 'bg-zinc-950 border-zinc-800 text-zinc-500'; ?>">
                                <div class="flex justify-center"><?= Icon::svg('check', 'w-5 h-5') ?></div>
                                <div class="text-[11px] font-bold mt-1.5">Served</div>
                            </div>
                        </div>

                        <div class="pt-3 border-t border-zinc-800 flex flex-col sm:flex-row items-center justify-between gap-3">
                            <div class="text-xs text-zinc-400">
                                Need assistance with your order at Table <?php echo htmlspecialchars($table_num); ?>?
                            </div>
                            <button onclick="callWaiterToTable('<?php echo htmlspecialchars($table_num); ?>')" class="w-full sm:w-auto px-5 py-2.5 rounded-2xl bg-amber-500/10 border border-amber-500/30 text-amber-400 font-semibold text-xs flex items-center justify-center gap-2 hover:bg-amber-500 hover:text-zinc-950 transition-colors active:scale-95">
                                <?= Icon::svg('bell', 'w-4 h-4') ?> <span>Call Waiter to Table <?php echo htmlspecialchars($table_num); ?></span>
                            </button>
                        </div>
                    </div>
                </section>
            <?php endif; ?>

            <!-- 2-Column Responsive Layout (Ordered Items Breakdown & Payment Options) -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-start">

                <!-- Left Column: Ordered Items List -->
                <section class="bg-zinc-900/90 border border-zinc-800 rounded-3xl p-5 shadow-2xl space-y-3">
                    <h3 class="text-sm font-bold text-white border-b border-zinc-800 pb-3 flex items-center gap-2">
                        <span class="text-amber-400 inline-flex items-center"><?= Icon::svg('clipboard-list', 'w-4 h-4') ?></span> Ordered Items
                    </h3>
                    <div class="space-y-2">
                        <?php foreach ($order_items as $item): ?>
                            <div class="bg-zinc-950/70 border border-zinc-800/60 rounded-2xl p-3 flex justify-between items-center text-xs">
                                <div>
                                    <div class="font-bold text-white"><?php echo htmlspecialchars($item['item_name']); ?></div>
                                    <div class="text-zinc-400 tabular-nums">Rs. <?php echo number_format($item['price'], 0); ?> x <?php echo $item['quantity']; ?></div>
                                </div>
                                <div class="font-bold text-amber-400 font-mono tabular-nums">Rs. <?php echo number_format($item['price'] * $item['quantity'], 0); ?></div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </section>

                <!-- Right Column: Settlement & Payment Options -->
                <section class="bg-zinc-900/90 border border-zinc-800 rounded-3xl p-5 shadow-2xl space-y-4">
                    <h3 class="text-sm font-bold text-white border-b border-zinc-800 pb-3 flex items-center gap-2">
                        <span class="text-amber-400 inline-flex items-center"><?= Icon::svg('card', 'w-4 h-4') ?></span> Settlement &amp; Payment Options
                    </h3>

                    <?php if (!$step4): ?>
                        <div class="p-4 rounded-2xl bg-zinc-950 border border-amber-500/30 text-center space-y-3">
                            <div class="w-10 h-10 mx-auto rounded-xl bg-amber-500/10 text-amber-400 flex items-center justify-center"><?= Icon::svg('clock', 'w-5 h-5') ?></div>
                            <div class="font-bold text-xs text-amber-400">Payment Unlocks Upon Food Delivery</div>
                            <p class="text-[11px] text-zinc-400 leading-relaxed">
                                Your order is currently being prepared in the kitchen. Payment options (Cash or Digital Scan &amp; Pay) unlock once your order is served to Table <?php echo htmlspecialchars($table_num); ?>.
                            </p>
                        </div>
                    <?php else: ?>
                        <div class="space-y-3">
                            <div class="bg-zinc-950 border border-zinc-800 rounded-2xl p-4 space-y-2">
                                <div class="font-bold text-xs text-white flex items-center gap-2">
                                    <span class="text-emerald-400 inline-flex items-center"><?= Icon::svg('banknote', 'w-4 h-4') ?></span> Option 1: Cash at Table
                                </div>
                                <p class="text-[11px] text-zinc-400">Pay cash or card to your server for Table <?php echo htmlspecialchars($table_num); ?>.</p>
                            </div>

                            <div class="bg-zinc-950 border border-amber-500/30 rounded-2xl p-4 space-y-3">
                                <div class="font-bold text-xs text-amber-400 flex items-center gap-2">
                                    <?= Icon::svg('smartphone', 'w-4 h-4') ?> Option 2: Digital Scan &amp; Pay (eSewa / Khalti)
                                </div>
                                <p class="text-[11px] text-zinc-400">
                                    <?php echo htmlspecialchars($setting['payment_note'] ?? 'Scan QR code below to make online payment'); ?>
                                </p>

                                <?php 
                                    $qrPath = !empty($setting['qr_code_image']) ? (file_exists(__DIR__ . '/' . $setting['qr_code_image']) ? $setting['qr_code_image'] : 'images/' . $setting['qr_code_image']) : 'assets/images/branding/qr-payment.svg';
                                ?>
                                <div class="p-4 bg-zinc-900/90 rounded-2xl shadow-lg border border-amber-500/40 text-center w-full space-y-3">
                                    <img src="<?php echo htmlspecialchars($qrPath); ?>" alt="Merchant Payment QR" class="w-52 h-52 mx-auto object-contain rounded-xl">
                                    <div>
                                        <a href="<?php echo htmlspecialchars($qrPath); ?>" download="Merchant_Payment_QR.svg" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-amber-500 text-zinc-950 font-bold text-xs hover:bg-amber-400 transition-colors active:scale-[0.98]">
                                            <?= Icon::svg('download', 'w-3.5 h-3.5') ?> Download Payment QR
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>

                    <?php if (count($all_batches) > 1): ?>
                        <div class="p-4 rounded-2xl bg-zinc-950 border border-zinc-800 space-y-3">
                            <div class="flex items-center justify-between text-xs border-b border-zinc-800 pb-2">
                                <span class="font-bold text-white flex items-center gap-1.5"><?= Icon::svg('chart', 'w-3.5 h-3.5 text-amber-400') ?> Running Dining Session Bill</span>
                                <span class="px-2 py-0.5 rounded-full bg-amber-500/10 text-amber-400 font-semibold text-[10px] tabular-nums"><?php echo count($all_batches); ?> Batches</span>
                            </div>
                            <div class="space-y-1.5 text-xs">
                                <?php foreach ($all_batches as $idx => $b): ?>
                                    <div class="flex justify-between items-center text-zinc-400">
                                        <span>Batch #<?php echo $b['batch_number'] ?: ($idx + 1); ?> (Order #<?php echo $b['id']; ?>)</span>
                                        <span class="font-bold text-white font-mono tabular-nums">Rs. <?php echo number_format($b['total_amount'], 2); ?></span>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                            <div class="pt-2 border-t border-zinc-800 flex justify-between items-center text-sm font-bold text-amber-400">
                                <span>Grand Running Total</span>
                                <span class="font-mono tabular-nums">Rs. <?php echo number_format($session_grand_total, 2); ?></span>
                            </div>
                        </div>
                    <?php endif; ?>

                    <?php if (!$is_session_settled): ?>
                        <a href="<?php echo htmlspecialchars($menu_url); ?>" onclick="localStorage.removeItem('cart')" class="h-14 w-full rounded-2xl bg-gradient-to-r from-amber-500 to-amber-600 text-zinc-950 font-bold text-sm flex items-center justify-center gap-2 active:scale-95 shadow-xl shadow-amber-500/20 hover:brightness-110 transition-all">
                            <?= Icon::svg('shopping-cart', 'w-4 h-4') ?> Order More Food / Add Items
                        </a>
                    <?php else: ?>
                        <div class="p-4 rounded-2xl bg-emerald-500/10 border border-emerald-500/30 text-center space-y-2">
                            <div class="w-10 h-10 mx-auto rounded-xl bg-emerald-500/20 text-emerald-400 flex items-center justify-center"><?= Icon::svg('check-circle', 'w-5 h-5') ?></div>
                            <h4 class="font-bold text-sm text-emerald-400">Bill Settled &amp; Dining Session Complete</h4>
                            <p class="text-xs text-zinc-400">
                                Thank you for dining with us! Table <?php echo htmlspecialchars($table_num); ?> is now vacant.
                            </p>
                        </div>
                    <?php endif; ?>
                </section>

            </div>

        <?php endif; ?>

    </main>

    <script src="js/modern.js"></script>
    <script>
        const currentOrderId = <?php echo $order_id; ?>;
        let currentOrderStatus = '<?php echo strtolower($order['status'] ?? 'new'); ?>';

        // Continuous Live Status Polling every 3.5 seconds
        function checkLiveOrderStatus() {
            if (!currentOrderId) return;
            fetch('api/get-order-status.php?order_id=' + currentOrderId)
                .then(r => r.json())
                .then(data => {
                    if (data.success && data.order) {
                        const newStatus = data.order.status.toLowerCase();
                        if (newStatus !== currentOrderStatus) {
                            currentOrderStatus = newStatus;
                            window.location.reload();
                        }
                    }
                })
                .catch(err => console.error(err));
        }

        document.addEventListener('DOMContentLoaded', () => {
            setInterval(checkLiveOrderStatus, 3500);
        });
    </script>
</body>
</html>
