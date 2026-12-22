<?php
// admin/index.php - Enterprise Restaurant Operations Center Dashboard
require_once '../config.php';
requireAdminLogin();

$conn = getDBConnection();
if (!$conn) {
    die("Database connection error");
}
$csrfToken = CSRF::generateToken();

// Resolve authenticated tenant context for header badge
$tenantId = TenantContext::getTenantId();
$tenantName = 'Restaurant Workspace';
$tStmt = $conn->prepare("SELECT restaurant_name FROM restaurants WHERE id = ? LIMIT 1");
if ($tStmt) {
    $tStmt->bind_param("i", $tenantId);
    $tStmt->execute();
    $tRes = $tStmt->get_result();
    if ($tRow = $tRes->fetch_assoc()) {
        $tenantName = $tRow['restaurant_name'];
    }
    $tStmt->close();
}
?>
<!DOCTYPE html>
<html lang="en" class="h-full bg-[#090A0F] text-zinc-100">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover">
    <meta name="theme-color" content="#090A0F">
    <title>Operations Center • <?= htmlspecialchars($tenantName) ?> • RMS SaaS</title>
    <link rel="manifest" href="../manifest.json">
    <link rel="stylesheet" href="../css/elevation.css">
    <script src="../js/icons.js"></script>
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
              amber: { 500: '#f59e0b', 600: '#d97706' },
              surface: {
                0: '#090A0F',
                1: '#0D0F17',
                2: '#131622',
                3: '#1A1E2E'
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
            overscroll-behavior-y: contain;
            -webkit-tap-highlight-color: transparent;
            font-family: -apple-system, BlinkMacSystemFont, 'SF Pro Text', system-ui, sans-serif;
            background-color: #090A0F;
        }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
        
        .kpi-card-glow {
            position: relative;
            background: linear-gradient(180deg, rgba(255,255,255,0.03) 0%, rgba(255,255,255,0.01) 100%), #0D0F17;
            border: 1px solid rgba(255,255,255,0.08);
            transition: border-color 0.2s cubic-bezier(0.22, 1, 0.36, 1), transform 0.2s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.2s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .kpi-card-glow:hover {
            border-color: rgba(249, 115, 22, 0.35);
            transform: translateY(-2px);
            box-shadow: 0 12px 24px -10px rgba(0, 0, 0, 0.5);
        }
        .kpi-card-glow::before {
            content: '';
            position: absolute;
            top: 0; left: 15%; right: 15%;
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.15), transparent);
        }
    </style>
</head>
<body class="min-h-full pb-20 md:pb-8 font-sans antialiased selection:bg-brand-500 selection:text-white bg-[#090A0F] text-zinc-100">

    <!-- DESKTOP SIDEBAR NAVIGATION -->
    <?php $currentPage = 'dashboard'; include 'includes/sidebar.php'; ?>

    <!-- MAIN CONTENT AREA -->
    <div class="md:pl-64 min-h-screen">

        <!-- LIVE RESTAURANT STATUS HEADER BAR (RAYCAST / LINEAR TOPBAR) -->
        <header class="relative z-40 bg-[#090A0F] border-b border-white/[0.08] px-4 md:px-8 py-3.5">
            <div class="max-w-7xl mx-auto flex flex-col md:flex-row items-stretch md:items-center justify-between gap-3">
                <div class="flex items-center justify-between">
                    <div>
                        <div class="flex items-center gap-2.5 flex-wrap">
                            <h1 class="text-lg md:text-xl font-black text-white tracking-tight text-balance">Restaurant Operations Center</h1>
                            <span class="px-2.5 py-0.5 rounded-full bg-white/[0.04] border border-white/10 text-brand-400 text-[11px] font-mono font-bold">
                                #<?= $tenantId ?> • <?= htmlspecialchars($tenantName) ?>
                            </span>
                            <span id="connStatusBadge" class="flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-emerald-500/10 border border-emerald-500/30 text-emerald-400 text-[11px] font-black uppercase tracking-wider">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span> Live Stream
                            </span>
                        </div>
                        <p class="text-xs text-zinc-400 hidden sm:block mt-0.5 font-medium">Real-time point-of-sale telemetry, kitchen queues, table billing & inventory ledger</p>
                    </div>
                </div>

                <!-- Global Search & Control Bar -->
                <div class="flex items-center gap-2 flex-wrap sm:flex-nowrap">
                    <!-- Global Search Bar -->
                    <div class="relative flex-1 sm:w-64">
                        <input 
                            type="text" 
                            id="globalSearchInput" 
                            placeholder="Search orders, tables, items (⌘K)..." 
                            oninput="handleGlobalSearch(this.value)" 
                            class="w-full h-9 px-3.5 rounded-xl bg-[#121520] border border-white/10 text-xs text-white placeholder:text-zinc-400 outline-none transition-all duration-150 focus:border-brand-500 focus:ring-1 focus:ring-brand-500/30 font-medium"
                        >
                        <div id="searchResultsDropdown" class="absolute top-11 left-0 right-0 z-50 hidden bg-[#121520] border border-white/10 rounded-2xl p-2 shadow-2xl space-y-1 max-h-72 overflow-y-auto no-scrollbar">
                        </div>
                    </div>

                    <!-- Shift Status Indicator -->
                    <div class="hidden lg:flex items-center gap-2 px-3 py-1.5 rounded-xl bg-white/[0.03] border border-white/10 text-xs font-semibold text-zinc-300 shrink-0">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                        <span>Day Shift</span>
                        <span class="text-zinc-600">•</span>
                        <span id="shiftStaffCount" class="font-mono text-zinc-400">6 Active</span>
                    </div>

                    <button onclick="refreshDashboardStream()" title="Refresh Telemetry" class="h-9 px-3 rounded-xl bg-white/[0.04] border border-white/10 text-zinc-300 font-semibold text-xs hover:text-white hover:border-amber-500/40 active:scale-95 transition-colors inline-flex items-center gap-1.5 shrink-0">
                        <?= Icon::svg('refresh', 'w-3.5 h-3.5') ?>
                        <span>Sync</span>
                    </button>
                    
                    <a href="../kitchen-dashboard.php" class="h-9 px-3.5 rounded-xl bg-gradient-to-r from-brand-500 to-amber-500 hover:from-brand-600 hover:to-amber-600 text-zinc-950 font-bold text-xs flex items-center gap-1.5 active:scale-95 transition-all shrink-0">
                        <?= Icon::svg('chef', 'w-4 h-4') ?>
                        <span>KDS Terminal</span>
                    </a>
                </div>
            </div>
        </header>

        <main class="max-w-7xl mx-auto px-4 md:px-8 pt-5 space-y-6">

            <!-- QUICK ACTIONS TOOLBAR -->
            <section class="flex items-center gap-2 overflow-x-auto pb-1 no-scrollbar text-xs font-semibold">
                <a href="tables.php" class="h-9 px-3.5 rounded-xl bg-amber-500 hover:bg-amber-400 text-zinc-950 font-bold flex items-center gap-1.5 active:scale-95 transition-colors shrink-0">
                    <?= Icon::svg('plus', 'w-3.5 h-3.5') ?> New POS Order
                </a>
                <a href="tables.php" class="h-9 px-3.5 rounded-xl bg-[#0D0F17] border border-white/10 text-zinc-300 hover:text-white hover:border-amber-500/40 flex items-center gap-1.5 active:scale-95 transition-colors shrink-0">
                    <?= Icon::svg('map-pin', 'w-3.5 h-3.5 text-amber-400') ?> Table Floor Map
                </a>
                <a href="purchase-orders.php" class="h-9 px-3.5 rounded-xl bg-[#0D0F17] border border-white/10 text-zinc-300 hover:text-white hover:border-amber-500/40 flex items-center gap-1.5 active:scale-95 transition-colors shrink-0">
                    <?= Icon::svg('shopping-cart', 'w-3.5 h-3.5 text-amber-400') ?> + Purchase Order
                </a>
                <a href="goods-receiving.php" class="h-9 px-3.5 rounded-xl bg-[#0D0F17] border border-white/10 text-zinc-300 hover:text-white hover:border-amber-500/40 flex items-center gap-1.5 active:scale-95 transition-colors shrink-0">
                    <?= Icon::svg('truck', 'w-3.5 h-3.5 text-emerald-400') ?> Receive Stock
                </a>
                <a href="inventory-items.php" class="h-9 px-3.5 rounded-xl bg-[#0D0F17] border border-white/10 text-zinc-300 hover:text-white hover:border-amber-500/40 flex items-center gap-1.5 active:scale-95 transition-colors shrink-0">
                    <?= Icon::svg('box', 'w-3.5 h-3.5 text-zinc-400') ?> Stock Items
                </a>
                <a href="assets.php" class="h-9 px-3.5 rounded-xl bg-[#0D0F17] border border-white/10 text-zinc-300 hover:text-white hover:border-amber-500/40 flex items-center gap-1.5 active:scale-95 transition-colors shrink-0">
                    <?= Icon::svg('building', 'w-3.5 h-3.5 text-zinc-400') ?> Asset Register
                </a>
                <a href="waste.php" class="h-9 px-3.5 rounded-xl bg-[#0D0F17] border border-white/10 text-zinc-300 hover:text-white hover:border-rose-500/40 flex items-center gap-1.5 active:scale-95 transition-colors shrink-0">
                    <?= Icon::svg('trash', 'w-3.5 h-3.5 text-rose-400') ?> Log Waste
                </a>
            </section>

            <!-- 1. TOP REALTIME KPI CARDS GRID (15 METRICS WITH MODERN ELEVATION) -->
            <section class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-3.5">
                
                <!-- Revenue Card (Settled Payments Only) -->
                <div class="kpi-card-glow rounded-2xl p-5 space-y-2.5 col-span-2 sm:col-span-1 md:col-span-2 border-brand-500/30">
                    <div class="flex items-center justify-between text-xs font-semibold">
                        <span class="text-zinc-400 flex items-center gap-1.5">
                            <span class="w-2 h-2 rounded-full bg-brand-500"></span> Today's Settled Revenue
                        </span>
                        <span id="revTrendBadge" class="px-2 py-0.5 rounded-full bg-emerald-500/10 border border-emerald-500/30 text-emerald-400 text-[11px] font-mono font-bold">+0% vs Yesterday</span>
                    </div>
                    <div id="kpiRevenue" class="text-2xl md:text-3xl font-black text-white font-mono tracking-tight">Rs.0.00</div>
                    <div class="flex items-center justify-between text-[11px] text-zinc-400 pt-1 border-t border-white/[0.06] font-mono">
                        <span>Week: <strong id="kpiWeekRev" class="text-zinc-200">Rs.0</strong></span>
                        <span>Month: <strong id="kpiMonthRev" class="text-zinc-200">Rs.0</strong></span>
                    </div>
                </div>

                <!-- Total Orders -->
                <div class="kpi-card-glow rounded-2xl p-4 space-y-1">
                    <span class="text-xs text-zinc-400 font-semibold block">Today's Tickets</span>
                    <div id="kpiTotalOrders" class="text-xl font-black text-white font-mono">0</div>
                    <span class="text-[11px] text-zinc-400">All customer tickets</span>
                </div>

                <!-- Active Orders -->
                <div class="kpi-card-glow rounded-2xl p-4 space-y-1 border-brand-500/30">
                    <span class="text-xs text-brand-400 font-semibold block flex items-center gap-1">
                        <span class="w-1.5 h-1.5 rounded-full bg-brand-500"></span> Active Stream
                    </span>
                    <div id="kpiActiveOrders" class="text-xl font-black text-brand-400 font-mono">0</div>
                    <span class="text-[11px] text-zinc-400">In prep / ready queue</span>
                </div>

                <!-- Completed / Served Orders -->
                <div class="kpi-card-glow rounded-2xl p-4 space-y-1">
                    <span class="text-xs text-zinc-400 font-semibold block">Served Dishes</span>
                    <div id="kpiServedOrders" class="text-xl font-black text-emerald-400 font-mono">0</div>
                    <span class="text-[11px] text-zinc-400">Fulfilled & done</span>
                </div>

                <!-- Cancelled Orders -->
                <div class="kpi-card-glow rounded-2xl p-4 space-y-1">
                    <span class="text-xs text-zinc-400 font-semibold block">Void / Cancelled</span>
                    <div id="kpiCancelledOrders" class="text-xl font-black text-rose-400 font-mono">0</div>
                    <span class="text-[11px] text-zinc-400">Order exceptions</span>
                </div>

                <!-- Occupied Tables (Filterable) -->
                <a href="tables.php?status=occupied" class="kpi-card-glow rounded-2xl p-4 space-y-1 hover:border-rose-500/40 block">
                    <span class="text-xs text-rose-400 font-semibold block">Occupied Tables</span>
                    <div id="kpiOccupiedTables" class="text-xl font-black text-rose-400 font-mono">0</div>
                    <span class="text-[11px] text-zinc-400">Inspect occupied →</span>
                </a>

                <!-- Vacant Tables (Filterable) -->
                <a href="tables.php?status=vacant" class="kpi-card-glow rounded-2xl p-4 space-y-1 hover:border-emerald-500/40 block">
                    <span class="text-xs text-emerald-400 font-semibold block">Vacant Tables</span>
                    <div id="kpiVacantTables" class="text-xl font-black text-emerald-400 font-mono">0</div>
                    <span class="text-[11px] text-zinc-400">Seat new party →</span>
                </a>

                <!-- Reserved Tables (Filterable) -->
                <a href="tables.php?status=reserved" class="kpi-card-glow rounded-2xl p-4 space-y-1 hover:border-amber-500/40 block">
                    <span class="text-xs text-amber-400 font-semibold block">Reserved</span>
                    <div id="kpiReservedTables" class="text-xl font-black text-amber-400 font-mono">0</div>
                    <span class="text-[11px] text-zinc-400">Bookings schedule →</span>
                </a>

                <!-- Active Dining Guests -->
                <div class="kpi-card-glow rounded-2xl p-4 space-y-1">
                    <span class="text-xs text-zinc-400 font-semibold block">Dining Headcount</span>
                    <div id="kpiActiveGuests" class="text-xl font-black text-white font-mono">0</div>
                    <span class="text-[11px] text-zinc-400">Currently seated</span>
                </div>

                <!-- Payment Pending / Due -->
                <div class="kpi-card-glow rounded-2xl p-4 space-y-1 border-amber-500/30">
                    <span class="text-xs text-amber-400 font-semibold block">Payment Due</span>
                    <div id="kpiPaymentPending" class="text-xl font-bold text-amber-400 font-mono tabular-nums">Rs.0</div>
                    <span class="text-[11px] text-zinc-400">Unsettled checks</span>
                </div>

                <!-- Avg Prep Time -->
                <div class="kpi-card-glow rounded-2xl p-4 space-y-1">
                    <span class="text-xs text-zinc-400 font-semibold block">Kitchen Cook Speed</span>
                    <div id="kpiAvgPrepTime" class="text-xl font-black text-blue-400 font-mono">14m</div>
                    <span class="text-[11px] text-zinc-400">Ticket to pickup</span>
                </div>

                <!-- Total Inventory Value -->
                <a href="inventory-reports.php" class="kpi-card-glow rounded-2xl p-4 space-y-1 hover:border-brand-500/40 block">
                    <span class="text-xs text-zinc-400 font-semibold block">Inventory Valuation</span>
                    <div id="kpiInventoryValue" class="text-xl font-black text-amber-400 font-mono">Rs.0</div>
                    <span class="text-[11px] text-zinc-400">Cost valuation →</span>
                </a>

                <!-- Low & Out Stock Items -->
                <a href="inventory-items.php" class="kpi-card-glow rounded-2xl p-4 space-y-1 hover:border-rose-500/50 block">
                    <span class="text-xs text-rose-400 font-semibold block">Critical Inventory</span>
                    <div id="kpiLowStockCount" class="text-xl font-black text-rose-400 font-mono">0 Items</div>
                    <span class="text-[11px] text-zinc-400">Low or Out of stock</span>
                </a>

                <!-- Today's Purchases -->
                <a href="purchase-orders.php" class="kpi-card-glow rounded-2xl p-4 space-y-1 hover:border-brand-500/40 block">
                    <span class="text-xs text-zinc-400 font-semibold block">Purchases Today</span>
                    <div id="kpiPurchases" class="text-xl font-black text-emerald-400 font-mono">Rs.0</div>
                    <span class="text-[11px] text-zinc-400">POs & Receipts →</span>
                </a>

                <!-- Today's Waste -->
                <a href="waste.php" class="kpi-card-glow rounded-2xl p-4 space-y-1 hover:border-rose-500/40 block">
                    <span class="text-xs text-zinc-400 font-semibold block">Waste & Spoilage</span>
                    <div id="kpiWaste" class="text-xl font-black text-rose-400 font-mono">Rs.0</div>
                    <span class="text-[11px] text-zinc-400">Loss log →</span>
                </a>

            </section>

            <!-- 2. MAIN OPERATIONS GRID -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">

                <!-- LEFT COLUMN: LIVE ORDERS + FINANCIALS & ASSETS (2 COLS) -->
                <div class="lg:col-span-2 space-y-6">
                    <section class="space-y-4">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-2.5">
                                <h2 class="text-sm font-bold text-white uppercase tracking-wider font-mono">Live Kitchen & Table Orders</h2>
                                <span id="streamCountBadge" class="px-2.5 py-0.5 rounded-full bg-brand-500/10 border border-brand-500/30 text-brand-400 font-mono font-bold text-[11px]">0 Active</span>
                            </div>
                            <a href="orders.php" class="text-xs text-brand-400 font-semibold hover:underline flex items-center gap-1">
                                <span>View All Queue</span> <span>→</span>
                            </a>
                        </div>

                        <!-- Stream Cards Container -->
                        <div id="liveOrderCardsContainer" class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="col-span-full bg-[#0D0F17] border border-white/10 rounded-2xl p-12 text-center text-zinc-400 space-y-2">
                                <div class="w-10 h-10 mx-auto rounded-xl bg-amber-500/10 text-amber-400 flex items-center justify-center"><?= Icon::svg('bolt', 'w-5 h-5') ?></div>
                                <p class="font-semibold text-xs">Connecting to Operations Stream...</p>
                            </div>
                        </div>
                    </section>

                    <!-- FINANCIALS & ASSET HEALTH (SIDE BY SIDE) -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- B. PAYMENT METHODS & CASH FLOW MONITOR -->
                        <div class="bg-[#0D0F17] border border-white/10 rounded-2xl p-5 shadow-xl space-y-4">
                            <h2 class="text-xs font-bold text-white flex items-center gap-2 border-b border-white/[0.06] pb-3 uppercase tracking-wider font-mono">
                                <span class="text-amber-400 inline-flex items-center"><?= Icon::svg('card', 'w-4 h-4') ?></span> Settlements &amp; Payment Split
                            </h2>

                            <div class="grid grid-cols-2 gap-2.5 text-xs">
                                <div class="bg-[#121520] p-3 rounded-xl border border-white/5">
                                    <span class="text-[11px] font-mono text-zinc-400 flex items-center gap-1.5 mb-1"><?= Icon::svg('banknote', 'w-3 h-3 text-emerald-400') ?> Cash Drawer</span>
                                    <span id="payCash" class="font-mono font-bold text-white tabular-nums">Rs.0</span>
                                </div>
                                <div class="bg-[#121520] p-3 rounded-xl border border-white/5">
                                    <span class="text-[11px] font-mono text-zinc-400 flex items-center gap-1.5 mb-1"><?= Icon::svg('smartphone', 'w-3 h-3 text-emerald-400') ?> eSewa / QR</span>
                                    <span id="payEsewa" class="font-mono font-bold text-emerald-400 tabular-nums">Rs.0</span>
                                </div>
                                <div class="bg-[#121520] p-3 rounded-xl border border-white/5">
                                    <span class="text-[11px] font-mono text-zinc-400 flex items-center gap-1.5 mb-1"><?= Icon::svg('scan', 'w-3 h-3 text-amber-400') ?> Khalti / Fonepay</span>
                                    <span id="payKhalti" class="font-mono font-bold text-amber-400 tabular-nums">Rs.0</span>
                                </div>
                                <div class="bg-[#121520] p-3 rounded-xl border border-white/5">
                                    <span class="text-[11px] font-mono text-zinc-400 flex items-center gap-1.5 mb-1"><?= Icon::svg('card', 'w-3 h-3 text-sky-400') ?> Credit / Debit Card</span>
                                    <span id="payCard" class="font-mono font-bold text-sky-400 tabular-nums">Rs.0</span>
                                </div>
                            </div>
                        </div>

                        <!-- D. ASSET REGISTER HEALTH WIDGET -->
                        <div class="bg-[#0D0F17] border border-white/10 rounded-2xl p-5 shadow-xl space-y-4">
                            <div class="flex items-center justify-between border-b border-white/[0.06] pb-3">
                                <h2 class="text-xs font-bold text-white flex items-center gap-2 uppercase tracking-wider font-mono">
                                    <span class="text-amber-400 inline-flex items-center"><?= Icon::svg('building', 'w-4 h-4') ?></span> Capital Asset Health
                                </h2>
                                <a href="assets.php" class="text-[11px] text-amber-400 font-semibold hover:underline">Assets →</a>
                            </div>

                            <div class="grid grid-cols-2 gap-2.5 text-xs">
                                <div class="bg-[#121520] p-3 rounded-xl border border-white/5">
                                    <span class="text-[11px] font-mono text-zinc-400 block mb-1">Total Assets</span>
                                    <span id="assetTotalCnt" class="font-mono font-bold text-white tabular-nums">0</span>
                                </div>
                                <div class="bg-[#121520] p-3 rounded-xl border border-white/5">
                                    <span class="text-[11px] font-mono text-zinc-400 block mb-1">In Maintenance</span>
                                    <span id="assetMaintCnt" class="font-mono font-bold text-amber-400 tabular-nums">0</span>
                                </div>
                                <div class="bg-[#121520] p-3 rounded-xl border border-white/5">
                                    <span class="text-[11px] font-mono text-zinc-400 block mb-1">Expiring Warranty</span>
                                    <span id="assetWarrCnt" class="font-mono font-bold text-rose-400 tabular-nums">0</span>
                                </div>
                                <div class="bg-[#121520] p-3 rounded-xl border border-white/5">
                                    <span class="text-[11px] font-mono text-zinc-400 block mb-1">Net Book Value</span>
                                    <span id="assetBookVal" class="font-mono font-bold text-emerald-400 tabular-nums">Rs.0</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- RIGHT COLUMN: KITCHEN WORKLOAD, ALERTS & ACTIVITY FEED (1 COL) -->
                <section class="space-y-6">

                    <!-- A. KITCHEN WORKLOAD MONITOR -->
                    <div class="bg-[#0D0F17] border border-white/10 rounded-2xl p-5 shadow-xl space-y-4">
                        <div class="flex items-center justify-between border-b border-white/[0.06] pb-3">
                            <h2 class="text-xs font-bold text-white flex items-center gap-2 uppercase tracking-wider font-mono">
                                <span class="text-amber-400 inline-flex items-center"><?= Icon::svg('chef', 'w-4 h-4') ?></span> Kitchen Station Capacity
                            </h2>
                            <span id="kitchenCapacityMeter" class="px-2.5 py-0.5 rounded-full bg-emerald-500/10 border border-emerald-500/30 text-emerald-400 font-mono font-bold text-[11px]">0% Capacity</span>
                        </div>

                        <div class="space-y-3.5 text-xs">
                            <div>
                                <div class="flex justify-between font-semibold text-zinc-300 mb-1.5">
                                    <span>New Orders in Pass</span>
                                    <span id="kitchNewCount" class="text-brand-400 font-mono font-bold">0</span>
                                </div>
                                <div class="w-full bg-[#121520] rounded-full h-2 overflow-hidden border border-white/5">
                                    <div id="kitchNewBar" class="bg-brand-500 h-full w-0 transition-all duration-300"></div>
                                </div>
                            </div>
                            <div>
                                <div class="flex justify-between font-semibold text-zinc-300 mb-1.5">
                                    <span>On Flame / Prep</span>
                                    <span id="kitchPrepCount" class="text-blue-400 font-mono font-bold">0</span>
                                </div>
                                <div class="w-full bg-[#121520] rounded-full h-2 overflow-hidden border border-white/5">
                                    <div id="kitchPrepBar" class="bg-blue-500 h-full w-0 transition-all duration-300"></div>
                                </div>
                            </div>
                            <div>
                                <div class="flex justify-between font-semibold text-zinc-300 mb-1.5">
                                    <span>Plated / Ready for Service</span>
                                    <span id="kitchReadyCount" class="text-emerald-400 font-mono font-bold">0</span>
                                </div>
                                <div class="w-full bg-[#121520] rounded-full h-2 overflow-hidden border border-white/5">
                                    <div id="kitchReadyBar" class="bg-emerald-500 h-full w-0 transition-all duration-300"></div>
                                </div>
                            </div>
                            <div class="pt-2 border-t border-white/[0.06] flex justify-between text-[11px] text-zinc-400">
                                <span>Longest Queue Ticket:</span>
                                <strong id="kitchLongestWait" class="text-rose-400 font-mono font-bold">0m</strong>
                            </div>
                        </div>
                    </div>

                    <!-- C. INVENTORY ALERTS & COMMAND CENTER -->
                    <div class="bg-[#0D0F17] border border-white/10 rounded-2xl p-5 shadow-xl space-y-4">
                        <div class="flex items-center justify-between border-b border-white/[0.06] pb-3">
                            <h2 class="text-xs font-bold text-white flex items-center gap-2 uppercase tracking-wider font-mono">
                                <span class="text-rose-400 inline-flex items-center"><?= Icon::svg('alert-triangle', 'w-4 h-4') ?></span> Critical Stock Triggers
                            </h2>
                            <a href="inventory-items.php" class="text-[11px] text-amber-400 font-semibold hover:underline">Stock Ledger →</a>
                        </div>

                        <div id="lowStockContainer" class="space-y-2">
                            <div class="text-center py-4 text-xs text-zinc-400 bg-[#121520] rounded-xl border border-white/5">
                                All inventory levels within par
                            </div>
                        </div>
                    </div>

                    <!-- E. LIVE RECENT ACTIVITY FEED -->
                    <div class="bg-[#0D0F17] border border-white/10 rounded-2xl p-5 shadow-xl space-y-4">
                        <h2 class="text-xs font-bold text-white flex items-center gap-2 border-b border-white/[0.06] pb-3 uppercase tracking-wider font-mono">
                            <span class="text-amber-400 inline-flex items-center"><?= Icon::svg('bolt', 'w-4 h-4') ?></span> Realtime Operations Stream
                        </h2>

                        <div id="activityFeedContainer" class="space-y-2">
                            <div class="text-center py-4 text-xs text-zinc-400 bg-[#121520] rounded-xl border border-white/5">
                                Listening for events...
                            </div>
                        </div>
                    </div>

                </section>
            </div>

        </main>
    </div>

    <!-- REALTIME OPERATIONS STREAM CONTROLLER -->
    <script src="../js/modern.js"></script>
    <script>
        function fmt(n) { return 'Rs.' + parseFloat(n||0).toLocaleString('en-IN', {minimumFractionDigits:0, maximumFractionDigits:0}); }

        // =================================================================
        // REALTIME CONNECTION ENGINE
        // Transport: AJAX polling (the project-native realtime channel).
        // One async loop only — never duplicated. Exponential backoff on
        // failures, 5s per-request timeout, heartbeat via last success.
        // =================================================================
        const STREAM_API = '../api/dashboard-stream.php';
        const POLL_INTERVAL_MS = 3000;
        const API_TIMEOUT_MS = 5000;
        const BACKOFF_MS = [1000, 2000, 5000, 10000, 30000];
        const UNAVAILABLE = '--';

        let schedulerTimer = null;
        let isPolling = false;
        let connState = 'connecting';
        let consecutiveFailures = 0;
        let firstLoadDone = false;

        function esc(s) {
            return String(s == null ? '' : s).replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'})[c]);
        }

        function setText(id, value) {
            const el = document.getElementById(id);
            if (el) el.textContent = value;
        }

        function updateConnectionStatus(state) {
            connState = state;
            const badge = document.getElementById('connStatusBadge');
            if (!badge) return;
            const map = {
                live:         { cls: 'bg-emerald-500/10 border-emerald-500/30 text-emerald-400', dot: 'bg-emerald-400', ping: true,  label: 'LIVE' },
                connecting:   { cls: 'bg-amber-500/10 border-amber-500/30 text-amber-400',       dot: 'bg-amber-400', ping: true,  label: 'CONNECTING' },
                reconnecting: { cls: 'bg-orange-500/10 border-orange-500/30 text-orange-400',    dot: 'bg-orange-400', ping: true,  label: 'RECONNECTING' },
                offline:      { cls: 'bg-rose-500/10 border-rose-500/30 text-rose-400',          dot: 'bg-rose-400', ping: false, label: 'OFFLINE' }
            };
            const m = map[state] || map.offline;
            badge.className = 'flex items-center gap-1.5 px-2.5 py-0.5 rounded-full ' + m.cls + ' text-[11px] font-mono font-bold uppercase tracking-wider';
            badge.innerHTML = '<span class="w-1.5 h-1.5 rounded-full ' + m.dot + '"></span> ' + m.label;
        }

        function backoffDelay() {
            const idx = Math.min(consecutiveFailures, BACKOFF_MS.length - 1);
            return BACKOFF_MS[idx] || 30000;
        }

        function scheduleNextPoll() {
            if (schedulerTimer) clearTimeout(schedulerTimer);
            const delay = (connState === 'live') ? POLL_INTERVAL_MS : backoffDelay();
            schedulerTimer = setTimeout(pollDashboard, delay);
        }

        async function pollDashboard() {
            if (isPolling) return;
            isPolling = true;

            const controller = new AbortController();
            const timeoutHandle = setTimeout(() => controller.abort(), API_TIMEOUT_MS);

            try {
                const res = await fetch(STREAM_API, {
                    credentials: 'same-origin',
                    cache: 'no-store',
                    signal: controller.signal
                });

                let data = null;
                try { data = await res.json(); }
                catch (e) { throw new Error('Invalid response from live service'); }

                if (!res.ok || !data || data.success !== true) {
                    const errInfo = (data && data.error) ? data.error : {};
                    if (res.status === 401 || errInfo.code === 'UNAUTHORIZED') {
                        updateConnectionStatus('offline');
                        renderStreamError('Your session has expired. Please refresh the page to log in again.');
                        return;
                    }
                    throw new Error(errInfo.message || (data && data.message) || 'Live order service is temporarily unavailable.');
                }

                onStreamSuccess(data);
            } catch (err) {
                onStreamFailure(err);
            } finally {
                clearTimeout(timeoutHandle);
                isPolling = false;
            }
        }

        function onStreamSuccess(data) {
            consecutiveFailures = 0;
            firstLoadDone = true;
            updateConnectionStatus('live');

            const d = (data && data.data) ? data.data : data;
            applyMetrics(d.metrics || {});
            updateKitchenQueue(d.kitchen_queue || {});
            updatePaymentBreakdown(d.payment_breakdown || {});
            renderLiveOrdersStream(d.live_orders || []);
            renderLowStockAlerts(d.inventory_alerts || []);
            renderActivityFeed(d.activity_feed || []);

            scheduleNextPoll();
        }

        function onStreamFailure(err) {
            consecutiveFailures++;
            if (firstLoadDone) {
                updateConnectionStatus('reconnecting');
                markStreamStale();
            } else {
                if (consecutiveFailures >= 3) updateConnectionStatus('offline');
                else updateConnectionStatus('reconnecting');
                renderStreamError((err && err.message) ? err.message : 'Unable to connect to live order service.');
            }
            scheduleNextPoll();
        }

        async function refreshDashboardStream() {
            if (isPolling) return;
            if (schedulerTimer) clearTimeout(schedulerTimer);
            consecutiveFailures = 0;
            if (!firstLoadDone) updateConnectionStatus('connecting');
            await pollDashboard();
        }

        function loadingHtml() {
            return `<div class="col-span-full bg-[#0D0F17] border border-white/10 rounded-2xl p-12 text-center text-zinc-400 space-y-2">
                        <div class="w-10 h-10 mx-auto rounded-xl bg-amber-500/10 text-amber-400 flex items-center justify-center">${RMSIcon.svg('bolt', 'w-5 h-5')}</div>
                        <p class="font-semibold text-xs">Loading Live Orders Stream...</p>
                    </div>`;
        }

        function errorHtml(message) {
            return `<div class="col-span-full bg-[#0D0F17] border border-rose-500/30 rounded-2xl p-12 text-center space-y-2">
                        <div class="w-10 h-10 mx-auto rounded-xl bg-rose-500/10 text-rose-400 flex items-center justify-center">${RMSIcon.svg('activity', 'w-5 h-5')}</div>
                        <h4 class="font-bold text-sm text-zinc-200">Unable to connect to live order service.</h4>
                        <p class="text-xs text-zinc-400">${esc(message || 'The live service is temporarily unavailable.')}</p>
                        <button onclick="refreshDashboardStream()" class="mt-2 inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-amber-500 text-zinc-950 font-bold text-xs active:scale-95 transition-colors">${RMSIcon.svg('refresh', 'w-3.5 h-3.5')} Retry Live Stream</button>
                    </div>`;
        }

        function renderStreamError(message) {
            setText('streamCountBadge', 'Unavailable');
            const container = document.getElementById('liveOrderCardsContainer');
            if (container) container.innerHTML = errorHtml(message);
        }

        function markStreamStale() {
            const container = document.getElementById('liveOrderCardsContainer');
            if (!container) return;
            if (container.querySelector('.stream-stale-banner')) return;
            const banner = document.createElement('div');
            banner.className = 'stream-stale-banner col-span-full flex items-center justify-between px-4 py-2 rounded-xl bg-orange-500/10 border border-orange-500/30 text-orange-400 text-[11px] font-semibold';
            banner.innerHTML = '<span class="inline-flex items-center gap-2"><span class="w-2 h-2 rounded-full bg-orange-400"></span> Reconnecting to live order service &mdash; showing latest cached data...</span><button onclick="refreshDashboardStream()" class="px-2.5 py-1 rounded-lg bg-zinc-800 text-amber-400 font-bold text-[11px]">Retry</button>';
            container.prepend(banner);
        }

        function applyMetrics(m) {
            if (!m) { markMetricsUnavailable(); return; }
            setText('kpiRevenue', fmt(m.today_revenue));
            setText('kpiWeekRev', fmt(m.this_week_revenue));
            setText('kpiMonthRev', fmt(m.this_month_revenue));

            const badge = document.getElementById('revTrendBadge');
            if (badge) {
                const pct = parseFloat(m.rev_change_pct) || 0;
                badge.textContent = (pct >= 0 ? '↑ ' : '↓ ') + Math.abs(pct) + '% vs Yesterday';
                badge.className = pct >= 0
                    ? 'px-2 py-0.5 rounded-full bg-emerald-500/10 border border-emerald-500/30 text-emerald-400 text-[11px] font-mono font-bold'
                    : 'px-2 py-0.5 rounded-full bg-rose-500/10 border border-rose-500/30 text-rose-400 text-[11px] font-mono font-bold';
            }

            setText('kpiTotalOrders', m.today_total_orders || 0);
            setText('kpiActiveOrders', m.active_orders || 0);
            setText('kpiServedOrders', m.served_orders || 0);
            setText('kpiCancelledOrders', m.cancelled_orders || 0);
            setText('kpiOccupiedTables', m.occupied_tables || 0);
            setText('kpiVacantTables', m.vacant_tables || 0);
            setText('kpiReservedTables', m.reserved_tables || 0);
            setText('kpiActiveGuests', m.active_guests || 0);
            setText('kpiPaymentPending', fmt(m.payment_pending));
            setText('kpiAvgPrepTime', m.avg_prep_time || '0m');
            setText('kpiInventoryValue', fmt(m.inventory_value));
            setText('kpiLowStockCount', ((m.low_stock_count||0) + (m.out_of_stock_count||0)) + ' Items');
            setText('kpiPurchases', fmt(m.today_purchases));
            setText('kpiWaste', fmt(m.today_waste_val));

            // Asset Widget
            setText('assetTotalCnt', m.total_assets || 0);
            setText('assetMaintCnt', m.in_maint_assets || 0);
            setText('assetWarrCnt', m.expiring_warranties || 0);
            setText('assetBookVal', fmt(m.asset_book_value));
        }

        function markMetricsUnavailable() {
            ['kpiRevenue','kpiWeekRev','kpiMonthRev','kpiTotalOrders','kpiActiveOrders','kpiServedOrders','kpiCancelledOrders',
             'kpiOccupiedTables','kpiVacantTables','kpiReservedTables','kpiActiveGuests','kpiPaymentPending','kpiAvgPrepTime',
             'kpiInventoryValue','kpiLowStockCount','kpiPurchases','kpiWaste',
             'assetTotalCnt','assetMaintCnt','assetWarrCnt','assetBookVal',
             'payCash','payEsewa','payKhalti','payCard',
             'kitchNewCount','kitchPrepCount','kitchReadyCount','kitchLongestWait','kitchenCapacityMeter'
            ].forEach(id => setText(id, UNAVAILABLE));
            setText('revTrendBadge', 'Data unavailable');
        }

        function updateKitchenQueue(kq) {
            if (!kq) return;
            setText('kitchNewCount', kq.new_waiting || 0);
            setText('kitchPrepCount', kq.preparing || 0);
            setText('kitchReadyCount', kq.ready_to_serve || 0);
            setText('kitchLongestWait', kq.longest_wait || '0m');

            const capMeter = document.getElementById('kitchenCapacityMeter');
            if (capMeter) capMeter.textContent = (kq.capacity_pct || '0%') + ' Capacity';

            const maxVal = Math.max((kq.new_waiting||0) + (kq.preparing||0) + (kq.ready_to_serve||0), 1);
            const bar = v => Math.min((v / maxVal) * 100, 100) + '%';
            document.getElementById('kitchNewBar').style.width = bar(kq.new_waiting || 0);
            document.getElementById('kitchPrepBar').style.width = bar(kq.preparing || 0);
            document.getElementById('kitchReadyBar').style.width = bar(kq.ready_to_serve || 0);
        }

        function updatePaymentBreakdown(pm) {
            if (!pm) return;
            setText('payCash', fmt(pm.cash));
            setText('payEsewa', fmt(pm.esewa));
            setText('payKhalti', fmt((pm.khalti || 0) + (pm.fonepay || 0)));
            setText('payCard', fmt(pm.card));
        }

        function renderLiveOrdersStream(orders) {
            const container = document.getElementById('liveOrderCardsContainer');
            if (!container) return;
            container.querySelectorAll('.stream-stale-banner').forEach(b => b.remove());

            const list = Array.isArray(orders) ? orders : [];

            if (list.length === 0) {
                setText('streamCountBadge', '0 Active');
                container.innerHTML = `
                    <div class="col-span-full bg-[#0D0F17] border border-white/10 rounded-2xl p-12 text-center text-zinc-400 space-y-2">
                        <div class="font-bold text-sm text-zinc-200 inline-flex items-center justify-center gap-2">${RMSIcon.svg('utensils', 'w-4 h-4 text-zinc-400')}<span>No Active Kitchen Orders</span></div>
                        <p class="text-xs text-zinc-400">All table tickets fulfilled and settled</p>
                    </div>
                `;
                return;
            }

            setText('streamCountBadge', list.length + ' Active');

            container.innerHTML = list.map(o => {
                const items = o.items || [];
                const mins = o.elapsed_mins || 0;
                const table = esc(o.table_number);
                const customer = esc(o.customer_name || '');
                const status = o.status || 'new';

                let statusBadge = '<span class="px-2.5 py-0.5 rounded-full bg-amber-500/10 border border-amber-500/30 text-amber-400 font-mono font-semibold text-[11px]">NEW</span>';
                if (status === 'preparing') statusBadge = '<span class="px-2.5 py-0.5 rounded-full bg-sky-500/10 border border-sky-500/30 text-sky-400 font-mono font-semibold text-[11px]">COOKING</span>';
                if (status === 'ready') statusBadge = '<span class="px-2.5 py-0.5 rounded-full bg-emerald-500/10 border border-emerald-500/30 text-emerald-400 font-mono font-semibold text-[11px]">READY</span>';

                return `
                    <div class="bg-[#0D0F17] border border-white/10 rounded-2xl p-4 space-y-3 shadow-lg hover:border-amber-500/40 transition-colors duration-150">
                        <div class="flex items-center justify-between border-b border-white/[0.06] pb-2.5">
                            <div>
                                <div class="font-bold text-sm text-white tracking-tight">Order #${esc(o.id)} • Table ${table}</div>
                                <div class="text-[11px] text-zinc-400 mt-0.5 font-mono inline-flex items-center gap-1 tabular-nums">${RMSIcon.svg('clock', 'w-3 h-3')} ${mins}m in queue${customer ? ' • ' + customer : ''}</div>
                            </div>
                            ${statusBadge}
                        </div>

                        <div class="space-y-1.5 text-xs">
                            ${items.slice(0, 3).map(i => `
                                <div class="flex justify-between items-center text-zinc-300 font-medium">
                                    <span><strong class="text-brand-400 font-mono">${esc(i.quantity)}x</strong> ${esc(i.item_name)}</span>
                                    <span class="font-mono text-zinc-400">${fmt(i.price * i.quantity)}</span>
                                </div>
                            `).join('')}
                            ${items.length > 3 ? `<div class="text-[11px] text-zinc-400 italic">+${items.length - 3} more items...</div>` : ''}
                        </div>

                        <div class="flex items-center justify-between pt-2.5 border-t border-white/[0.06]">
                            <span class="font-bold text-sm text-brand-400 font-mono">${fmt(o.total_amount)}</span>
                            <div class="flex gap-1.5">
                                <a href="orders.php?order_id=${esc(o.id)}" class="px-2.5 py-1 rounded-lg bg-white/[0.04] border border-white/10 text-zinc-200 font-bold text-xs hover:bg-brand-500 hover:text-zinc-950 transition-colors">Details</a>
                                <a href="../kitchen-dashboard.php" class="px-2.5 py-1 rounded-lg bg-brand-500 text-zinc-950 font-black text-xs hover:bg-brand-600 transition-colors">KDS</a>
                            </div>
                        </div>
                    </div>
                `;
            }).join('');
        }

        function renderLowStockAlerts(alerts) {
            const container = document.getElementById('lowStockContainer');
            if (!container) return;
            const list = Array.isArray(alerts) ? alerts : [];
            if (list.length === 0) {
                container.innerHTML = `<div class="text-center py-4 text-xs text-zinc-400 bg-[#121520] rounded-xl border border-white/5">All inventory levels within par</div>`;
                return;
            }

            container.innerHTML = list.map(a => `
                <div class="flex items-center justify-between bg-[#121520] p-2.5 rounded-xl border border-rose-500/20 text-xs">
                    <div class="flex items-center gap-2">
                        <span class="w-7 h-7 rounded-lg bg-rose-500/15 text-rose-400 flex items-center justify-center shrink-0">${RMSIcon.svg(a.alert_type === 'out_of_stock' ? 'slash' : 'alert-triangle', 'w-3.5 h-3.5')}</span>
                        <div>
                            <span class="font-bold text-white">${esc(a.name)}</span>
                            <div class="text-[11px] text-rose-400 font-mono font-semibold">${String(a.alert_type || 'low').replace(/_/g, ' ').toUpperCase()} (${parseFloat(a.current_stock).toFixed(1)} left)</div>
                        </div>
                    </div>
                    <a href="inventory-items.php" class="px-2.5 py-1 rounded-lg bg-white/[0.05] border border-white/10 text-amber-400 font-semibold text-[11px] hover:bg-amber-500 hover:text-zinc-950 transition-colors">Order →</a>
                </div>
            `).join('');
        }

        function renderActivityFeed(feed) {
            const container = document.getElementById('activityFeedContainer');
            if (!container) return;
            const list = Array.isArray(feed) ? feed : [];
            if (list.length === 0) {
                container.innerHTML = `<div class="text-center py-4 text-xs text-zinc-400 bg-[#121520] rounded-xl border border-white/5">No recent activity</div>`;
                return;
            }

            container.innerHTML = list.map(a => `
                <div class="bg-[#121520] p-2.5 rounded-xl border border-white/5 text-xs space-y-0.5">
                    <div class="font-medium text-zinc-200">${esc(a.event_text)}</div>
                    <div class="text-[11px] text-zinc-400 flex items-center justify-between font-mono">
                        <span>${a.actor ? esc(a.actor) : 'System'}</span>
                        <span>${new Date(a.created_at).toLocaleTimeString()}</span>
                    </div>
                </div>
            `).join('');
        }

        // Global Search Handler
        let searchTimer;
        function handleGlobalSearch(q) {
            clearTimeout(searchTimer);
            const drop = document.getElementById('searchResultsDropdown');
            if (q.length < 2) { if (drop) drop.classList.add('hidden'); return; }

            searchTimer = setTimeout(async () => {
                const controller = new AbortController();
                const timeoutHandle = setTimeout(() => controller.abort(), API_TIMEOUT_MS);
                try {
                    const r = await fetch(`../api/dashboard-stream.php?action=search&q=${encodeURIComponent(q)}`, {
                        credentials: 'same-origin',
                        cache: 'no-store',
                        signal: controller.signal
                    });
                    const j = await r.json();
                    const res = (j && j.results) || [];

                    if (drop) {
                        if (res.length === 0) {
                            drop.innerHTML = '<div class="p-3 text-xs text-zinc-400 text-center font-mono">No results found</div>';
                        } else {
                            drop.innerHTML = res.map(item => `
                                <a href="${esc(item.link)}" class="block p-2 rounded-xl hover:bg-white/[0.05] text-xs transition-colors">
                                    <div class="font-bold text-white">${esc(item.title)}</div>
                                    <div class="text-[11px] text-zinc-400 font-mono">${esc(item.subtitle)}</div>
                                </a>
                            `).join('');
                        }
                        drop.classList.remove('hidden');
                    }
                } catch (err) {
                    if (drop) {
                        drop.innerHTML = '<div class="p-3 text-xs text-rose-400 text-center font-mono">Search service unavailable. Please retry.</div>';
                        drop.classList.remove('hidden');
                    }
                } finally {
                    clearTimeout(timeoutHandle);
                }
            }, 300);
        }

        // Close dropdown on outside click
        document.addEventListener('click', (e) => {
            if (!e.target.closest('#globalSearchInput') && !e.target.closest('#searchResultsDropdown')) {
                const drop = document.getElementById('searchResultsDropdown');
                if (drop) drop.classList.add('hidden');
            }
        });

        // Initialize Realtime Stream Engine
        document.addEventListener('DOMContentLoaded', () => {
            markMetricsUnavailable();
            setText('streamCountBadge', '...');
            const container = document.getElementById('liveOrderCardsContainer');
            if (container) container.innerHTML = loadingHtml();
            updateConnectionStatus('connecting');
            scheduleNextPoll();
        });
    </script>
</body>
</html>
