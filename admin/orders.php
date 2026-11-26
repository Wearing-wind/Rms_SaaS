<?php
// admin/orders.php - Enterprise POS Restaurant Order Management Center
require_once '../config.php';
requireAdminLogin();

$conn = getDBConnection();
if (!$conn) {
    die("Database connection error");
}
?>
<!DOCTYPE html>
<html lang="en" class="h-full bg-zinc-950 text-zinc-100">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover">
    <meta name="theme-color" content="#09090b">
    <title>POS Order Management Center - QR Cafe</title>
    <link rel="manifest" href="../manifest.json">
    <link rel="stylesheet" href="../css/elevation.css">
    <script src="../js/icons.js"></script>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
      tailwind.config = {
        theme: {
          extend: {
            colors: {
              brand: { 500: '#f59e0b', 600: '#d97706' },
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
        body { overscroll-behavior-y: contain; -webkit-tap-highlight-color: transparent; font-family: -apple-system, BlinkMacSystemFont, 'SF Pro Text', system-ui, sans-serif; }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
        @keyframes pulseAlert {
            0% { box-shadow: 0 0 0 0 rgba(244, 63, 94, 0.4); }
            70% { box-shadow: 0 0 0 10px rgba(244, 63, 94, 0); }
            100% { box-shadow: 0 0 0 0 rgba(244, 63, 94, 0); }
        }
        .overdue-flash { animation: pulseAlert 1.5s infinite; }
    </style>
</head>
<body class="min-h-full pb-20 md:pb-8 font-sans antialiased selection:bg-amber-500 selection:text-zinc-950">

    <!-- DESKTOP SIDEBAR NAVIGATION -->
    <?php $currentPage = 'orders'; include 'includes/sidebar.php'; ?>

    <!-- MAIN CONTENT AREA -->
    <div class="md:pl-64 min-h-screen">

        <!-- HEADER BAR -->
        <header class="sticky top-0 z-40 bg-zinc-950/85 backdrop-blur-xl border-b border-zinc-800/80 px-4 md:px-8 py-3.5">
            <div class="max-w-7xl mx-auto flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3">
                <div>
                    <div class="flex items-center gap-2">
                        <h1 class="text-lg md:text-xl font-bold tracking-tight text-white">Restaurant Order Management Center</h1>
                        <span class="flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-sky-500/10 border border-sky-500/30 text-sky-400 text-[10px] font-bold uppercase tracking-wider">
                            <span class="w-1.5 h-1.5 rounded-full bg-sky-400"></span> Live Stream
                        </span>
                    </div>
                    <p class="text-xs text-zinc-400 hidden sm:block">Full Lifecycle Order Tracking, Kitchen Status Updates &amp; Ticket Processing</p>
                </div>

                <!-- Action Controls -->
                <div class="flex items-center gap-2 shrink-0">
                    <button onclick="refreshOrdersStream()" class="h-10 px-3 rounded-2xl bg-zinc-900 border border-zinc-800 text-zinc-300 font-semibold text-xs hover:border-amber-500/40 inline-flex items-center gap-1.5 transition-colors">
                        <?= Icon::svg('refresh', 'w-3.5 h-3.5') ?> Refresh
                    </button>
                    <a href="../kitchen-dashboard.php" class="h-10 px-4 rounded-2xl bg-amber-500 hover:bg-amber-400 text-zinc-950 font-bold text-xs flex items-center gap-1.5 shadow-lg shadow-amber-500/20 transition-colors">
                        <?= Icon::svg('chef', 'w-4 h-4') ?> Kitchen Display (KDS)
                    </a>
                </div>
            </div>
        </header>

        <main class="max-w-7xl mx-auto px-4 md:px-8 pt-4 space-y-6">

            <!-- 1. TOP STICKY KPI CARDS (10 METRICS) -->
            <section class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 lg:grid-cols-10 gap-3">
                <div class="bg-zinc-900/90 border border-zinc-800/80 rounded-2xl p-3 text-center space-y-1">
                    <span class="text-xs text-zinc-400 font-semibold inline-flex items-center justify-center gap-1.5"><span class="w-2 h-2 rounded-full bg-sky-400"></span> New</span>
                    <div id="kpiNew" class="text-lg font-bold text-sky-400 font-mono tabular-nums">0</div>
                </div>
                <div class="bg-zinc-900/90 border border-zinc-800/80 rounded-2xl p-3 text-center space-y-1">
                    <span class="text-xs text-zinc-400 font-semibold inline-flex items-center justify-center gap-1.5"><span class="w-2 h-2 rounded-full bg-amber-400"></span> Preparing</span>
                    <div id="kpiPrep" class="text-lg font-bold text-amber-400 font-mono tabular-nums">0</div>
                </div>
                <div class="bg-zinc-900/90 border border-zinc-800/80 rounded-2xl p-3 text-center space-y-1">
                    <span class="text-xs text-zinc-400 font-semibold inline-flex items-center justify-center gap-1.5"><span class="w-2 h-2 rounded-full bg-emerald-400"></span> Ready</span>
                    <div id="kpiReady" class="text-lg font-bold text-emerald-400 font-mono tabular-nums">0</div>
                </div>
                <div class="bg-zinc-900/90 border border-zinc-800/80 rounded-2xl p-3 text-center space-y-1">
                    <span class="text-xs text-zinc-400 font-semibold inline-flex items-center justify-center gap-1"><?= Icon::svg('check-circle', 'w-3.5 h-3.5 text-zinc-400') ?> Served</span>
                    <div id="kpiServed" class="text-lg font-bold text-white font-mono tabular-nums">0</div>
                </div>
                <div class="bg-zinc-900/90 border border-zinc-800/80 rounded-2xl p-3 text-center space-y-1">
                    <span class="text-xs text-zinc-400 font-semibold inline-flex items-center justify-center gap-1"><?= Icon::svg('x', 'w-3.5 h-3.5 text-rose-400') ?> Cancelled</span>
                    <div id="kpiCancelled" class="text-lg font-bold text-rose-400 font-mono tabular-nums">0</div>
                </div>
                <div class="bg-zinc-900/90 border border-zinc-800/80 rounded-2xl p-3 text-center space-y-1">
                    <span class="text-xs text-zinc-400 font-semibold inline-flex items-center justify-center gap-1.5"><span class="w-2 h-2 rounded-full bg-orange-400"></span> Pending Pay</span>
                    <div id="kpiPendingPay" class="text-lg font-bold text-orange-400 font-mono tabular-nums">0</div>
                </div>
                <div class="bg-zinc-900/90 border border-zinc-800/80 rounded-2xl p-3 text-center space-y-1">
                    <span class="text-xs text-zinc-400 font-semibold inline-flex items-center justify-center gap-1"><?= Icon::svg('grid', 'w-3.5 h-3.5 text-zinc-400') ?> Active Tables</span>
                    <div id="kpiActiveTables" class="text-lg font-bold text-white font-mono tabular-nums">0</div>
                </div>
                <div class="bg-zinc-900/90 border border-zinc-800/80 rounded-2xl p-3 text-center space-y-1">
                    <span class="text-xs text-zinc-400 font-semibold inline-flex items-center justify-center gap-1"><?= Icon::svg('banknote', 'w-3.5 h-3.5 text-emerald-400') ?> Revenue</span>
                    <div id="kpiRevenue" class="text-sm font-bold text-emerald-400 font-mono tabular-nums truncate">Rs.0</div>
                </div>
                <div class="bg-zinc-900/90 border border-zinc-800/80 rounded-2xl p-3 text-center space-y-1">
                    <span class="text-xs text-zinc-400 font-semibold inline-flex items-center justify-center gap-1"><?= Icon::svg('clock', 'w-3.5 h-3.5 text-sky-400') ?> Avg Cook</span>
                    <div id="kpiAvgPrep" class="text-xs font-bold text-sky-400 font-mono tabular-nums">14m</div>
                </div>
                <div class="bg-zinc-900/90 border border-zinc-800/80 rounded-2xl p-3 text-center space-y-1">
                    <span class="text-xs text-zinc-400 font-semibold inline-flex items-center justify-center gap-1"><?= Icon::svg('alert-triangle', 'w-3.5 h-3.5 text-rose-400') ?> Delayed</span>
                    <div id="kpiDelayed" class="text-lg font-bold text-rose-400 font-mono tabular-nums">0</div>
                </div>
            </section>

            <!-- 2. SEARCH & FILTER CONTROLS BAR -->
            <section class="bg-zinc-900/90 border border-zinc-800/80 rounded-3xl p-4 shadow-xl space-y-3">
                <div class="flex flex-col md:flex-row gap-3 items-stretch md:items-center justify-between">
                    
                    <!-- Search Input -->
                    <div class="relative flex-1">
                        <span class="absolute left-3.5 top-3.5 text-zinc-500 pointer-events-none"><?= Icon::svg('search', 'w-4 h-4') ?></span>
                        <input type="text" id="searchInput" oninput="filterOrdersStream()" placeholder="Search Order ID, Customer Name, Table #..." class="w-full h-11 bg-zinc-950 border border-zinc-800 rounded-2xl pl-10 pr-4 text-xs text-white placeholder-zinc-500 outline-none focus:border-amber-500 font-medium">
                    </div>

                    <!-- Status Filter Pills -->
                    <div class="flex items-center gap-1.5 overflow-x-auto no-scrollbar py-1">
                        <button onclick="setStatusFilter('all')" class="status-btn px-3.5 py-2 rounded-xl text-xs font-bold bg-amber-500 text-zinc-950 shadow-md" data-status="all">All Orders</button>
                        <button onclick="setStatusFilter('new')" class="status-btn inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-semibold bg-zinc-950 border border-zinc-800 text-sky-400 hover:text-white" data-status="new"><span class="w-1.5 h-1.5 rounded-full bg-sky-400"></span> New</button>
                        <button onclick="setStatusFilter('preparing')" class="status-btn inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-semibold bg-zinc-950 border border-zinc-800 text-amber-400 hover:text-white" data-status="preparing"><span class="w-1.5 h-1.5 rounded-full bg-amber-400"></span> Preparing</button>
                        <button onclick="setStatusFilter('ready')" class="status-btn inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-semibold bg-zinc-950 border border-zinc-800 text-emerald-400 hover:text-white" data-status="ready"><span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span> Ready</button>
                        <button onclick="setStatusFilter('completed')" class="status-btn inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-semibold bg-zinc-950 border border-zinc-800 text-zinc-300 hover:text-white" data-status="completed"><?= Icon::svg('check', 'w-3.5 h-3.5') ?> Served</button>
                        <button onclick="setStatusFilter('cancelled')" class="status-btn inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-semibold bg-zinc-950 border border-zinc-800 text-rose-400 hover:text-white" data-status="cancelled"><?= Icon::svg('x', 'w-3.5 h-3.5') ?> Cancelled</button>
                        <button onclick="setStatusFilter('delayed')" class="status-btn inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-semibold bg-zinc-950 border border-zinc-800 text-rose-400 hover:text-white" data-status="delayed"><?= Icon::svg('alert-triangle', 'w-3.5 h-3.5') ?> Delayed</button>
                    </div>
                </div>
            </section>

            <!-- 3. LIVE ORDER CARDS GRID -->
            <section class="space-y-4">
                <div id="ordersGridContainer" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    <div class="col-span-full py-12 text-center text-zinc-500 space-y-2">
                        <div class="w-10 h-10 mx-auto rounded-xl bg-amber-500/10 text-amber-400 flex items-center justify-center"><?= Icon::svg('clock', 'w-5 h-5') ?></div>
                        <p class="font-semibold text-xs">Loading Live Orders Queue...</p>
                    </div>
                </div>
            </section>

        </main>
    </div>

    <!-- 4. RIGHT SLIDE-OVER DRAWER (ORDER DETAILS & PROGRESSION TIMELINE) -->
    <div id="orderDrawer" class="fixed inset-y-0 right-0 z-50 w-full max-w-md bg-zinc-900 border-l border-zinc-800 shadow-2xl transform translate-x-full transition-transform duration-300 flex flex-col">
        
        <!-- Drawer Header -->
        <div class="p-5 border-b border-zinc-800 flex items-center justify-between bg-zinc-950/80">
            <div class="flex items-center gap-3">
                <div id="drawerOrderBadge" class="w-12 h-12 rounded-2xl bg-amber-500/10 border border-amber-500/30 flex items-center justify-center font-bold font-mono tabular-nums text-amber-400 text-base">#101</div>
                <div>
                    <h3 id="drawerOrderTitle" class="font-bold text-white text-base">Order #101</h3>
                    <p id="drawerOrderSubtitle" class="text-xs text-zinc-400">Table 1 • Guest: John Doe</p>
                </div>
            </div>
            <button onclick="closeOrderDrawer()" class="w-9 h-9 rounded-xl bg-zinc-800 text-zinc-400 hover:text-white flex items-center justify-center" aria-label="Close drawer"><?= Icon::svg('x', 'w-4 h-4') ?></button>
        </div>

        <!-- Drawer Scrollable Body -->
        <div class="flex-1 overflow-y-auto p-5 space-y-6">
            
            <!-- Order Status & Time Details -->
            <div class="flex items-center justify-between bg-zinc-950 p-3.5 rounded-2xl border border-zinc-800/80 text-xs">
                <div>
                    <span class="text-[10px] font-bold text-zinc-500 uppercase block">Ticket Status</span>
                    <div id="drawerStatusText" class="font-bold text-amber-400 mt-0.5">NEW</div>
                </div>
                <div>
                    <span class="text-[10px] font-bold text-zinc-500 uppercase block">Elapsed Time</span>
                    <div id="drawerElapsedText" class="font-bold text-white mt-0.5 font-mono tabular-nums inline-flex items-center gap-1"><?= Icon::svg('clock', 'w-3.5 h-3.5 text-amber-400') ?> 8m ago</div>
                </div>
                <div>
                    <span class="text-[10px] font-bold text-zinc-500 uppercase block">Payment Status</span>
                    <div id="drawerPaymentStatusText" class="font-bold text-orange-400 mt-0.5">Pending</div>
                </div>
            </div>

            <!-- ORDER PROGRESSION TIMELINE -->
            <div class="space-y-2">
                <h4 class="text-xs font-bold text-zinc-400 uppercase tracking-wider">Order Lifecycle Timeline</h4>
                <div class="bg-zinc-950 border border-zinc-800 rounded-2xl p-4 space-y-2 text-xs">
                    <div class="flex items-center gap-3">
                        <span class="w-5 h-5 rounded-full bg-emerald-500/20 text-emerald-400 flex items-center justify-center"><?= Icon::svg('check', 'w-3 h-3') ?></span>
                        <span class="font-bold text-white">Order Placed</span>
                        <span id="drawerTimePlaced" class="text-[10px] text-zinc-500 ml-auto font-mono">12:30 PM</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <span id="timelineStepPrepIcon" class="w-5 h-5 rounded-full bg-zinc-800 text-zinc-500 font-bold flex items-center justify-center text-[10px] tabular-nums">2</span>
                        <span id="timelineStepPrepText" class="font-medium text-zinc-400">Kitchen Preparing</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <span id="timelineStepReadyIcon" class="w-5 h-5 rounded-full bg-zinc-800 text-zinc-500 font-bold flex items-center justify-center text-[10px] tabular-nums">3</span>
                        <span id="timelineStepReadyText" class="font-medium text-zinc-400">Ready to Serve</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <span id="timelineStepCompletedIcon" class="w-5 h-5 rounded-full bg-zinc-800 text-zinc-500 font-bold flex items-center justify-center text-[10px] tabular-nums">4</span>
                        <span id="timelineStepCompletedText" class="font-medium text-zinc-400">Served &amp; Completed</span>
                    </div>
                </div>
            </div>

            <!-- ITEMIZED DISHES BREAKDOWN -->
            <div class="space-y-2">
                <h4 class="text-xs font-bold text-zinc-400 uppercase tracking-wider">Itemized Line Items</h4>
                <div id="drawerLinesList" class="space-y-2">
                    <div class="text-center py-6 text-xs text-zinc-500 bg-zinc-950 rounded-2xl border border-zinc-800">
                        No order items loaded
                    </div>
                </div>
            </div>

            <!-- SPECIAL COOKING INSTRUCTIONS -->
            <div id="drawerNotesBox" class="bg-amber-500/10 border border-amber-500/20 p-3.5 rounded-2xl text-xs text-amber-300 hidden space-y-1">
                <span class="font-bold flex items-center gap-1.5"><?= Icon::svg('file-text', 'w-3.5 h-3.5') ?> Special Instructions:</span>
                <p id="drawerNotesText" class="text-zinc-300"></p>
            </div>

            <!-- SETTLEMENT SUMMARY -->
            <div class="bg-zinc-950 border border-zinc-800 rounded-2xl p-4 space-y-2 text-xs">
                <div class="flex justify-between text-zinc-400">
                    <span>Subtotal</span>
                    <span id="drawerSubtotalAmount" class="font-mono tabular-nums">Rs.0</span>
                </div>
                <div class="flex justify-between text-zinc-400">
                    <span>Tax &amp; Service Charge</span>
                    <span class="font-mono tabular-nums">Rs.0</span>
                </div>
                <div class="flex justify-between text-sm font-bold text-white pt-2 border-t border-zinc-800">
                    <span>Total Settle Bill</span>
                    <span id="drawerTotalAmount" class="text-amber-400 font-mono tabular-nums">Rs.0</span>
                </div>
            </div>

            <!-- QUICK STATUS TRANSITION BUTTONS -->
            <div class="space-y-2">
                <h4 class="text-xs font-bold text-zinc-400 uppercase tracking-wider">Update Status Action</h4>
                <div class="grid grid-cols-2 gap-2">
                    <button onclick="updateOrderStatusFromDrawer('preparing')" class="h-11 rounded-2xl bg-amber-500 text-zinc-950 font-bold text-xs shadow-lg shadow-amber-500/20 active:scale-95 inline-flex items-center justify-center gap-1.5">
                        <?= Icon::svg('flame', 'w-4 h-4') ?> Mark Preparing
                    </button>
                    <button onclick="updateOrderStatusFromDrawer('ready')" class="h-11 rounded-2xl bg-emerald-500 text-zinc-950 font-bold text-xs shadow-lg shadow-emerald-500/20 active:scale-95 inline-flex items-center justify-center gap-1.5">
                        <?= Icon::svg('check-circle', 'w-4 h-4') ?> Mark Ready
                    </button>
                    <button onclick="updateOrderStatusFromDrawer('completed')" class="h-11 rounded-2xl bg-zinc-800 text-white font-semibold text-xs hover:border-amber-500/40 inline-flex items-center justify-center gap-1.5">
                        <?= Icon::svg('check', 'w-4 h-4 text-emerald-400') ?> Mark Completed
                    </button>
                    <button onclick="updateOrderStatusFromDrawer('cancelled')" class="h-11 rounded-2xl bg-rose-500/10 border border-rose-500/30 text-rose-400 font-semibold text-xs hover:bg-rose-500 hover:text-white inline-flex items-center justify-center gap-1.5">
                        <?= Icon::svg('x', 'w-4 h-4') ?> Reject Order
                    </button>
                </div>
            </div>

        </div>

        <!-- Drawer Footer -->
        <div class="p-4 border-t border-zinc-800 bg-zinc-950">
            <button onclick="closeOrderDrawer()" class="w-full h-11 rounded-2xl bg-zinc-800 font-semibold text-xs text-zinc-300">Close Drawer</button>
        </div>
    </div>

    <!-- MOBILE BOTTOM NAVIGATION -->
    <nav class="md:hidden fixed bottom-0 left-0 right-0 z-40 max-w-md mx-auto bg-zinc-950/90 backdrop-blur-xl border-t border-zinc-800/80 flex justify-around items-center h-16 rounded-t-2xl px-2">
        <a href="index.php" class="flex flex-col items-center gap-1 text-zinc-400 font-semibold text-[10px]">
            <?= Icon::svg('chart', 'w-5 h-5') ?>
            <span>Dashboard</span>
        </a>
        <a href="orders.php" class="flex flex-col items-center gap-1 text-amber-500 font-bold text-[10px]">
            <?= Icon::svg('clipboard-list', 'w-5 h-5') ?>
            <span>Orders</span>
        </a>
        <a href="tables.php" class="flex flex-col items-center gap-1 text-zinc-400 font-semibold text-[10px]">
            <?= Icon::svg('map-pin', 'w-5 h-5') ?>
            <span>Tables</span>
        </a>
        <a href="menu-items.php" class="flex flex-col items-center gap-1 text-zinc-400 font-semibold text-[10px]">
            <?= Icon::svg('utensils', 'w-5 h-5') ?>
            <span>Menu</span>
        </a>
    </nav>

    <!-- REALTIME ORDER MANAGEMENT CONTROLLER -->
    <script src="../js/modern.js"></script>
    <script>
        let allOrdersData = [];
        let selectedStatusFilter = 'all';
        let activeSelectedOrderId = null;

        function escOrder(s) {
            return String(s ?? '').replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
        }

        function setStatusFilter(status) {
            selectedStatusFilter = status;
            document.querySelectorAll('.status-btn').forEach(btn => {
                if (btn.dataset.status === status) {
                    btn.className = 'status-btn inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-bold bg-amber-500 text-zinc-950 shadow-md';
                } else {
                    btn.className = 'status-btn inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-semibold bg-zinc-950 border border-zinc-800 text-zinc-400 hover:text-white';
                }
            });
            refreshOrdersStream();
        }

        function refreshOrdersStream() {
            fetch('../api/orders-stream.php?status=' + encodeURIComponent(selectedStatusFilter))
                .then(r => r.json())
                .then(data => {
                    if (data.success) {
                        updateKPICards(data.kpi);
                        allOrdersData = data.orders || [];
                        renderOrdersGrid();
                    }
                })
                .catch(err => console.error('Orders stream error:', err));
        }

        function updateKPICards(kpi) {
            if (!kpi) return;
            document.getElementById('kpiNew').textContent = kpi.new_orders || 0;
            document.getElementById('kpiPrep').textContent = kpi.preparing || 0;
            document.getElementById('kpiReady').textContent = kpi.ready || 0;
            document.getElementById('kpiServed').textContent = kpi.served || 0;
            document.getElementById('kpiCancelled').textContent = kpi.cancelled || 0;
            document.getElementById('kpiPendingPay').textContent = kpi.payment_pending || 0;
            document.getElementById('kpiActiveTables').textContent = kpi.active_tables || 0;
            document.getElementById('kpiRevenue').textContent = formatPrice(kpi.today_revenue || 0);
            document.getElementById('kpiAvgPrep').textContent = kpi.avg_prep_time || '14m';
            document.getElementById('kpiDelayed').textContent = kpi.delayed_orders || 0;
        }

        function filterOrdersStream() {
            renderOrdersGrid();
        }

        function renderOrdersGrid() {
            const container = document.getElementById('ordersGridContainer');
            const search = document.getElementById('searchInput').value.trim().toLowerCase();

            let filtered = allOrdersData.filter(o => {
                const matchSearch = (!search || 
                    o.id.toString().includes(search) ||
                    o.table_number.toString().toLowerCase().includes(search) ||
                    (o.customer_name && o.customer_name.toLowerCase().includes(search))
                );
                return matchSearch;
            });

            if (filtered.length === 0) {
                container.innerHTML = `
                    <div class="col-span-full bg-zinc-900/80 border border-zinc-800 rounded-3xl p-12 text-center text-zinc-500 space-y-2">
                        <div class="w-12 h-12 mx-auto rounded-2xl bg-zinc-800/80 text-zinc-400 flex items-center justify-center">${RMSIcon.svg('clipboard-list', 'w-6 h-6')}</div>
                        <h4 class="font-bold text-sm text-zinc-300">No orders match filter status</h4>
                        <p class="text-xs text-zinc-500">Waiting for incoming customer tickets</p>
                    </div>
                `;
                return;
            }

            container.innerHTML = filtered.map(o => {
                const items = o.items || [];
                const mins = o.elapsed_mins || 5;
                const isOverdue = (o.is_delayed == 1);

                let cardBorder = 'border-white/10 bg-[#0D0F17]';
                let statusBadge = '<span class="px-2.5 py-0.5 rounded-full bg-sky-500/10 border border-sky-500/30 text-sky-400 font-mono font-semibold text-[10px]">NEW</span>';

                if (o.status === 'preparing') {
                    cardBorder = 'border-amber-500/40 bg-gradient-to-b from-[#19140E] to-[#0D0F17]';
                    statusBadge = '<span class="px-2.5 py-0.5 rounded-full bg-amber-500/10 border border-amber-500/30 text-amber-400 font-mono font-semibold text-[10px]">COOKING</span>';
                } else if (o.status === 'ready') {
                    cardBorder = 'border-emerald-500/40 bg-gradient-to-b from-[#0F1D1A] to-[#0D0F17]';
                    statusBadge = '<span class="px-2.5 py-0.5 rounded-full bg-emerald-500/10 border border-emerald-500/30 text-emerald-400 font-mono font-semibold text-[10px]">READY</span>';
                } else if (o.status === 'completed') {
                    cardBorder = 'border-white/5 bg-[#0D0F17] opacity-80';
                    statusBadge = '<span class="px-2.5 py-0.5 rounded-full bg-white/[0.05] border border-white/10 text-zinc-400 font-mono font-semibold text-[10px]">SERVED</span>';
                } else if (o.status === 'cancelled') {
                    cardBorder = 'border-rose-500/20 bg-[#140E12] opacity-70';
                    statusBadge = '<span class="px-2.5 py-0.5 rounded-full bg-rose-500/10 text-rose-400 font-mono font-semibold text-[10px]">CANCELLED</span>';
                }

                if (isOverdue) {
                    cardBorder = 'border-rose-500/80 bg-gradient-to-b from-[#220E15] to-[#0D0F17] overdue-flash';
                }

                return `
                    <div onclick="openOrderDrawer(${Number(o.id)})" class="border ${cardBorder} rounded-2xl p-5 space-y-3.5 cursor-pointer hover:border-amber-500/80 transition-all duration-150 shadow-xl relative group transform hover:-translate-y-1">
                        
                        ${isOverdue ? `<div class="absolute -top-2.5 right-4 bg-rose-600 text-white font-mono font-bold text-[10px] px-2.5 py-0.5 rounded-full shadow-lg inline-flex items-center gap-1">${RMSIcon.svg('alert-triangle', 'w-3 h-3')} OVERDUE: Est 15m / Act ${mins}m</div>` : ''}

                        <!-- Ticket Header -->
                        <div class="flex items-center justify-between border-b border-white/[0.06] pb-3">
                            <div>
                                <div class="font-bold text-base text-white tracking-tight font-mono tabular-nums">Order #${Number(o.id)} • Table ${escOrder(o.table_number)}</div>
                                <div class="text-[11px] text-zinc-400 font-medium font-mono mt-0.5 inline-flex items-center gap-1 tabular-nums">${RMSIcon.svg('clock', 'w-3 h-3')} ${mins}m ago ${o.customer_name ? '• ' + escOrder(o.customer_name) : ''}</div>
                            </div>
                            ${statusBadge}
                        </div>

                        <!-- Item Lines Preview -->
                        <div class="space-y-1.5 text-xs font-medium">
                            ${items.slice(0, 3).map(i => `
                                <div class="flex justify-between items-center text-zinc-200">
                                    <span><strong class="text-amber-400 font-mono tabular-nums">${Number(i.quantity)}x</strong> ${escOrder(i.item_name)}</span>
                                    <span class="font-mono text-zinc-400 tabular-nums">${formatPrice(i.price * i.quantity)}</span>
                                </div>
                            `).join('')}
                            ${items.length > 3 ? `<div class="text-[10px] text-zinc-500 italic">+${items.length - 3} more items...</div>` : ''}
                        </div>

                        ${o.notes ? `<div class="bg-amber-500/10 border border-amber-500/20 p-2.5 rounded-xl text-xs text-amber-300 truncate flex items-center gap-1.5">${RMSIcon.svg('file-text', 'w-3.5 h-3.5 shrink-0')} <span><strong>Notes:</strong> ${escOrder(o.notes)}</span></div>` : ''}

                        <!-- Action Bar Footer -->
                        <div class="flex items-center justify-between pt-2 border-t border-white/[0.06]">
                            <span class="font-bold text-base text-amber-400 font-mono tabular-nums">${formatPrice(o.total_amount)}</span>
                            <div class="flex items-center gap-1.5">
                                <button onclick="event.stopPropagation(); updateOrderStatus(${Number(o.id)}, 'preparing')" class="px-2.5 py-1.5 rounded-lg bg-amber-500/10 border border-amber-500/30 text-amber-400 font-semibold text-xs hover:bg-amber-500 hover:text-zinc-950 transition-colors">Prep</button>
                                <button onclick="event.stopPropagation(); updateOrderStatus(${Number(o.id)}, 'ready')" class="px-2.5 py-1.5 rounded-lg bg-emerald-500/10 border border-emerald-500/30 text-emerald-400 font-semibold text-xs hover:bg-emerald-500 hover:text-zinc-950 transition-colors">Ready</button>
                            </div>
                        </div>
                    </div>
                `;
            }).join('');
        }

        function openOrderDrawer(orderId) {
            activeSelectedOrderId = orderId;
            const o = allOrdersData.find(x => x.id == orderId);
            if (!o) return;

            document.getElementById('drawerOrderBadge').textContent = '#' + o.id;
            document.getElementById('drawerOrderTitle').textContent = 'Order #' + o.id;
            document.getElementById('drawerOrderSubtitle').textContent = 'Table ' + o.table_number + (o.customer_name ? ' • Guest: ' + o.customer_name : '');
            document.getElementById('drawerStatusText').textContent = o.status.toUpperCase();
            document.getElementById('drawerElapsedText').innerHTML = `${RMSIcon.svg('clock', 'w-3.5 h-3.5 text-amber-400')} ${o.elapsed_mins || 5}m ago`;
            document.getElementById('drawerPaymentStatusText').textContent = o.payment_status ? o.payment_status.toUpperCase() : 'PENDING';

            const itemsContainer = document.getElementById('drawerLinesList');
            if (o.items && o.items.length > 0) {
                itemsContainer.innerHTML = o.items.map(i => `
                    <div class="flex justify-between items-center bg-zinc-950 p-2.5 rounded-xl border border-zinc-800 text-xs">
                        <div>
                            <span class="font-bold text-white">${i.quantity}x ${i.item_name}</span>
                            <div class="text-[10px] text-zinc-500">Unit: ${formatPrice(i.price)}</div>
                        </div>
                        <span class="font-black text-amber-400">${formatPrice(i.price * i.quantity)}</span>
                    </div>
                `).join('');
            } else {
                itemsContainer.innerHTML = `<div class="text-center py-6 text-xs text-zinc-500 bg-zinc-950 rounded-2xl border border-zinc-800">No items loaded</div>`;
            }

            const notesBox = document.getElementById('drawerNotesBox');
            if (o.notes) {
                document.getElementById('drawerNotesText').textContent = o.notes;
                notesBox.classList.remove('hidden');
            } else {
                notesBox.classList.add('hidden');
            }

            const total = floatval(o.total_amount || 0);
            document.getElementById('drawerSubtotalAmount').textContent = formatPrice(total);
            document.getElementById('drawerTotalAmount').textContent = formatPrice(total);

            document.getElementById('orderDrawer').classList.remove('translate-x-full');
        }

        function closeOrderDrawer() {
            document.getElementById('orderDrawer').classList.add('translate-x-full');
        }

        function updateOrderStatus(orderId, status) {
            fetch('../api/update-order.php', {
                method: 'POST',
                headers: { 
                    'Content-Type': 'application/json',
                    'X-CSRF-Token': '<?php echo CSRF::generateToken(); ?>'
                },
                body: JSON.stringify({ 
                    csrf_token: '<?php echo CSRF::generateToken(); ?>',
                    order_id: orderId, 
                    status: status 
                })
            })
            .then(r => r.json())
            .then(data => {
                if (data.success) {
                    showToast(`Order #${orderId} updated to ${status}`, 'success');
                    refreshOrdersStream();
                } else {
                    showToast(data.message || 'Error updating order status', 'warning');
                }
            });
        }

        function updateOrderStatusFromDrawer(status) {
            if (activeSelectedOrderId) {
                updateOrderStatus(activeSelectedOrderId, status);
                closeOrderDrawer();
            }
        }

        function floatval(val) {
            return parseFloat(val) || 0;
        }

        // Initialize Realtime Polling Stream (Every 3 seconds)
        document.addEventListener('DOMContentLoaded', () => {
            refreshOrdersStream();
            setInterval(refreshOrdersStream, 3000);
        });
    </script>
</body>
</html>
