<?php
// kitchen-dashboard.php - Enterprise Kitchen Operations Center & KDS Command Center
require_once 'config.php';

// Lock / Logout Handler (must unset kitchen_logged_in before requireKitchenLogin)
if (isset($_GET['kds_logout'])) {
    Auth::startSession();
    unset($_SESSION['kitchen_logged_in'], $_SESSION['kitchen_restaurant_id'], $_SESSION['kitchen_user']);
    header('Location: kitchen-dashboard.php');
    exit;
}

requireKitchenLogin();
$csrfToken = CSRF::generateToken();
?>
<!DOCTYPE html>
<html lang="en" class="h-full bg-[#090A0F] text-zinc-100">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover">
    <meta name="theme-color" content="#F97316">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="RMS KDS">
    <meta name="csrf-token" content="<?= htmlspecialchars($csrfToken) ?>">
    <title>Kitchen Display System (KDS) • RMS SaaS</title>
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
              brand: {
                500: '#f97316',
                600: '#ea580c'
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
            overscroll-behavior-y: contain;
            -webkit-tap-highlight-color: transparent;
            font-family: -apple-system, BlinkMacSystemFont, 'SF Pro Text', system-ui, sans-serif;
            background-color: #090A0F;
        }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }

        @keyframes kdsRedPulse {
            0% { box-shadow: 0 0 0 0 rgba(244, 63, 94, 0.35); border-color: rgba(244, 63, 94, 0.75); }
            50% { box-shadow: 0 0 18px 2px rgba(244, 63, 94, 0.25); border-color: rgba(244, 63, 94, 1); }
            100% { box-shadow: 0 0 0 0 rgba(244, 63, 94, 0.35); border-color: rgba(244, 63, 94, 0.75); }
        }
        .red-flash-ticket {
            animation: kdsRedPulse 2s ease-in-out infinite;
        }

        .kds-item-row.is-done {
            opacity: 0.45;
            text-decoration: line-through;
        }
        .kds-item-row.is-done span.qty-pill {
            background-color: #27272a;
            color: #71717a;
        }
    </style>
</head>
<body class="min-h-full pb-20 md:pb-8 font-sans antialiased selection:bg-brand-500 selection:text-white bg-[#090A0F] text-zinc-100">

    <!-- HEADER BAR -->
    <header class="sticky top-0 z-40 bg-[#090A0F]/85 backdrop-blur-xl border-b border-white/[0.08] px-4 md:px-8 py-3.5">
        <div class="max-w-7xl mx-auto flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-brand-500/10 border border-brand-500/30 text-brand-400 flex items-center justify-center shrink-0">
                    <?= Icon::svg('chef', 'w-5 h-5') ?>
                </div>
                <div>
                    <div class="flex items-center gap-2.5">
                        <h1 class="text-base md:text-lg font-bold text-white leading-tight tracking-tight">Kitchen Display System</h1>
                        <span class="flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-emerald-500/10 border border-emerald-500/30 text-emerald-400 font-mono text-[10px] font-semibold uppercase tracking-wider">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span> 2s Live
                        </span>
                    </div>
                    <p class="text-xs text-zinc-400 hidden sm:block font-medium">Station order expediter with line checklist and timer alerts</p>
                </div>
            </div>

            <!-- Action Controls -->
            <div class="flex items-center gap-2 shrink-0 flex-wrap">
                <button id="soundToggleBtn" onclick="toggleSoundAlerts()" class="h-9 px-3 rounded-xl bg-white/[0.04] border border-white/10 text-zinc-300 font-semibold text-xs inline-flex items-center gap-1.5 hover:text-white hover:border-brand-500/40 active:scale-95 transition-colors">
                    <span id="soundIcon" class="inline-flex items-center"><?= Icon::svg('bell', 'w-3.5 h-3.5') ?></span>
                    <span id="soundLabel">Sound On</span>
                </button>
                <a href="kitchen-menu.php" class="hidden md:inline-flex items-center gap-1.5 h-9 px-3 rounded-xl bg-white/[0.04] border border-white/10 text-xs font-semibold text-brand-400 hover:text-white hover:border-brand-500/40 active:scale-95 transition-colors">
                    <?= Icon::svg('clipboard-list', 'w-3.5 h-3.5') ?>
                    <span>Menu Catalog</span>
                </a>
                <a href="admin/index.php" class="inline-flex items-center gap-1.5 h-9 px-3 rounded-xl bg-white/[0.04] border border-white/10 text-zinc-300 font-semibold text-xs hover:text-white hover:border-brand-500/40 active:scale-95 transition-colors">
                    <?= Icon::svg('chart', 'w-3.5 h-3.5') ?>
                    <span>Manager Portal</span>
                </a>
                <a href="kitchen-dashboard.php?kds_logout=1" class="inline-flex items-center gap-1.5 h-9 px-3 rounded-xl bg-rose-500/10 border border-rose-500/30 text-rose-400 font-semibold text-xs hover:bg-rose-500 hover:text-white active:scale-95 transition-colors">
                    <?= Icon::svg('lock', 'w-3.5 h-3.5') ?>
                    <span>Lock KDS</span>
                </a>
            </div>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-4 md:px-8 pt-5 space-y-5">

        <!-- 1. TOP KITCHEN COMMAND KPI METRICS (8 METRICS) -->
        <section class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-8 gap-2.5">
            <div class="bg-[#0D0F17] border border-rose-500/25 rounded-2xl p-3 text-center space-y-1">
                <span class="text-[11px] text-rose-400 font-semibold inline-flex items-center justify-center gap-1"><?= Icon::svg('spark', 'w-3.5 h-3.5') ?> New Orders</span>
                <div id="kpiNewOrders" class="text-xl font-bold text-rose-400 font-mono tabular-nums">0</div>
            </div>
            <div class="bg-[#0D0F17] border border-brand-500/25 rounded-2xl p-3 text-center space-y-1">
                <span class="text-[11px] text-brand-400 font-semibold inline-flex items-center justify-center gap-1"><?= Icon::svg('flame', 'w-3.5 h-3.5') ?> Preparing</span>
                <div id="kpiPreparing" class="text-xl font-bold text-brand-400 font-mono tabular-nums">0</div>
            </div>
            <div class="bg-[#0D0F17] border border-emerald-500/25 rounded-2xl p-3 text-center space-y-1">
                <span class="text-[11px] text-emerald-400 font-semibold inline-flex items-center justify-center gap-1"><?= Icon::svg('check-circle', 'w-3.5 h-3.5') ?> Ready Pickup</span>
                <div id="kpiReady" class="text-xl font-bold text-emerald-400 font-mono tabular-nums">0</div>
            </div>
            <div class="bg-[#0D0F17] border border-rose-500/25 rounded-2xl p-3 text-center space-y-1">
                <span class="text-[11px] text-rose-400 font-semibold inline-flex items-center justify-center gap-1"><?= Icon::svg('alert-triangle', 'w-3.5 h-3.5') ?> Delayed (&gt;15m)</span>
                <div id="kpiDelayed" class="text-xl font-bold text-rose-400 font-mono tabular-nums">0</div>
            </div>
            <div class="bg-[#0D0F17] border border-white/10 rounded-2xl p-3 text-center space-y-1">
                <span class="text-[11px] text-zinc-400 font-semibold inline-flex items-center justify-center gap-1"><?= Icon::svg('clock', 'w-3.5 h-3.5') ?> Cook Speed</span>
                <div id="kpiAvgPrep" class="text-sm font-bold text-amber-400 font-mono tabular-nums truncate">12m</div>
            </div>
            <div class="bg-[#0D0F17] border border-white/10 rounded-2xl p-3 text-center space-y-1">
                <span class="text-[11px] text-zinc-400 font-semibold inline-flex items-center justify-center gap-1"><?= Icon::svg('utensils', 'w-3.5 h-3.5') ?> Done Today</span>
                <div id="kpiCompletedToday" class="text-lg font-bold text-white font-mono tabular-nums">0</div>
            </div>
            <div class="bg-[#0D0F17] border border-white/10 rounded-2xl p-3 text-center space-y-1">
                <span class="text-[11px] text-zinc-400 font-semibold inline-flex items-center justify-center gap-1"><?= Icon::svg('chef', 'w-3.5 h-3.5') ?> Active Chefs</span>
                <div id="kpiActiveChefs" class="text-lg font-bold text-blue-400 font-mono tabular-nums">3</div>
            </div>
            <div class="bg-[#0D0F17] border border-white/10 rounded-2xl p-3 text-center space-y-1">
                <span class="text-[11px] text-zinc-400 font-semibold inline-flex items-center justify-center gap-1"><?= Icon::svg('bolt', 'w-3.5 h-3.5') ?> Station Load</span>
                <div id="kpiKitchenLoad" class="text-sm font-bold text-emerald-400 font-mono tabular-nums truncate">35%</div>
            </div>
        </section>

        <!-- 2. SEARCH & KITCHEN LINE FILTERS -->
        <section class="flex flex-col sm:flex-row items-center justify-between gap-3 bg-[#0D0F17] border border-white/10 p-3.5 rounded-2xl shadow-xl">
            <div class="relative w-full sm:w-80">
                <input
                    type="text"
                    id="kdsSearchInput"
                    onkeyup="filterKdsTickets()"
                    placeholder="Search Order #, Table, Guest..."
                    class="w-full h-10 bg-[#121520] border border-white/10 rounded-xl pl-9 pr-3 text-xs text-white placeholder-zinc-500 font-medium outline-none focus:border-brand-500 transition-colors"
                >
                <span class="absolute left-3 top-3 text-zinc-500 pointer-events-none"><?= Icon::svg('search', 'w-4 h-4') ?></span>
            </div>

            <!-- Filter Status Pills -->
            <div class="flex items-center gap-1.5 overflow-x-auto w-full sm:w-auto no-scrollbar">
                <button onclick="setKdsFilter('all')" id="filterBtnAll" class="px-3.5 py-1.5 rounded-xl font-semibold text-xs bg-brand-500 text-zinc-950 shadow-md inline-flex items-center gap-1.5">All Tickets</button>
                <button onclick="setKdsFilter('new')" id="filterBtnNew" class="px-3.5 py-1.5 rounded-xl font-semibold text-xs bg-[#121520] border border-white/10 text-zinc-400 hover:text-white inline-flex items-center gap-1.5"><?= Icon::svg('spark', 'w-3.5 h-3.5') ?> New</button>
                <button onclick="setKdsFilter('preparing')" id="filterBtnPrep" class="px-3.5 py-1.5 rounded-xl font-semibold text-xs bg-[#121520] border border-white/10 text-zinc-400 hover:text-white inline-flex items-center gap-1.5"><?= Icon::svg('flame', 'w-3.5 h-3.5') ?> Cooking</button>
                <button onclick="setKdsFilter('ready')" id="filterBtnReady" class="px-3.5 py-1.5 rounded-xl font-semibold text-xs bg-[#121520] border border-white/10 text-zinc-400 hover:text-white inline-flex items-center gap-1.5"><?= Icon::svg('check-circle', 'w-3.5 h-3.5') ?> Ready</button>
                <button onclick="setKdsFilter('delayed')" id="filterBtnDelayed" class="px-3.5 py-1.5 rounded-xl font-semibold text-xs bg-[#121520] border border-white/10 text-rose-400 hover:text-rose-300 inline-flex items-center gap-1.5"><?= Icon::svg('alert-triangle', 'w-3.5 h-3.5') ?> Overdue</button>
            </div>
        </section>

        <!-- 3. WAITER CALL ALERTS CAROUSEL -->
        <section class="space-y-2">
            <h4 class="text-xs font-mono font-semibold text-zinc-400 uppercase tracking-wider flex items-center gap-2">
                <?= Icon::svg('bell', 'w-3.5 h-3.5 text-amber-400') ?>
                <span>Live Waiter Call Requests</span>
            </h4>
            <div id="waiterCallsGrid" class="flex gap-3 overflow-x-auto no-scrollbar py-1">
                <div class="text-xs text-zinc-500 italic py-2">No pending waiter calls</div>
            </div>
        </section>

        <!-- 4. KITCHEN TICKETS GRID BOARD -->
        <section id="kdsTicketsGrid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
            <div class="col-span-full text-center py-16 text-zinc-400 font-semibold text-sm bg-[#0D0F17] border border-white/10 rounded-2xl inline-flex items-center justify-center gap-2">
                <?= Icon::svg('clock', 'w-4 h-4 text-amber-400') ?>
                <span>Synchronizing with Kitchen Line...</span>
            </div>
        </section>

    </main>

    <!-- REALTIME KITCHEN CONTROLLER SCRIPT -->
    <script src="js/modern.js"></script>
    <script>
        const KDS_CSRF_TOKEN = <?= json_encode($csrfToken) ?>;
        let currentFilter = 'all';
        let soundEnabled = true;

        function escHtml(str) {
            return String(str ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        }

        function toggleSoundAlerts() {
            soundEnabled = !soundEnabled;
            document.getElementById('soundIcon').innerHTML = RMSIcon.svg(soundEnabled ? 'bell' : 'bell-off', 'w-3.5 h-3.5');
            document.getElementById('soundLabel').textContent = soundEnabled ? 'Sound On' : 'Muted';
            showToast(soundEnabled ? 'Kitchen Sound Notifications Enabled' : 'Kitchen Sounds Muted', 'info');
        }

        function setKdsFilter(filter) {
            currentFilter = filter;
            ['All', 'New', 'Prep', 'Ready', 'Delayed'].forEach(f => {
                const btn = document.getElementById('filterBtn' + f);
                const key = (f === 'Prep' ? 'preparing' : f.toLowerCase());
                if (key === filter) {
                    btn.className = 'px-3.5 py-1.5 rounded-xl font-semibold text-xs bg-brand-500 text-zinc-950 shadow-md inline-flex items-center gap-1.5';
                } else {
                    btn.className = 'px-3.5 py-1.5 rounded-xl font-semibold text-xs bg-[#121520] border border-white/10 text-zinc-400 hover:text-white inline-flex items-center gap-1.5';
                }
            });
            refreshKitchenStream();
        }

        function refreshKitchenStream() {
            fetch('api/kitchen-stream.php')
                .then(r => r.json())
                .then(data => {
                    if (data.success) {
                        updateKPICards(data.kpi);
                        renderWaiterCalls(data.waiter_calls || []);
                        renderKitchenTickets(data.orders || []);
                    }
                })
                .catch(err => console.error('Kitchen stream error:', err));
        }

        function updateKPICards(kpi) {
            if (!kpi) return;
            document.getElementById('kpiNewOrders').textContent = kpi.new_orders || 0;
            document.getElementById('kpiPreparing').textContent = kpi.preparing || 0;
            document.getElementById('kpiReady').textContent = kpi.ready || 0;
            document.getElementById('kpiDelayed').textContent = kpi.delayed || 0;
            document.getElementById('kpiAvgPrep').textContent = kpi.avg_prep_time || '12m';
            document.getElementById('kpiCompletedToday').textContent = kpi.completed_today || 0;
            document.getElementById('kpiActiveChefs').textContent = kpi.active_chefs || 3;
            document.getElementById('kpiKitchenLoad').textContent = kpi.kitchen_load || '35%';
        }

        function renderWaiterCalls(calls) {
            const grid = document.getElementById('waiterCallsGrid');
            if (calls.length === 0) {
                grid.innerHTML = `<div class="text-xs text-zinc-500 italic py-2">No pending waiter calls</div>`;
                return;
            }

            grid.innerHTML = calls.map(c => `
                <div onclick="resolveWaiterCall(${Number(c.id)}, this)" class="px-4 py-2.5 rounded-xl bg-brand-500/10 border border-brand-500/30 text-brand-400 shrink-0 flex items-center justify-between gap-3 cursor-pointer hover:bg-brand-500/20 active:scale-95 transition-colors group">
                    <div class="flex items-center gap-3">
                        <span class="w-8 h-8 rounded-lg bg-brand-500/20 text-brand-400 flex items-center justify-center shrink-0">${RMSIcon.svg('bell', 'w-4 h-4')}</span>
                        <div>
                            <span class="font-bold text-xs text-white">Table ${escHtml(c.table_number)} Call</span>
                            <p class="text-[10px] text-zinc-400 font-mono">${escHtml(c.request_type || 'Waiter Requested')}</p>
                        </div>
                    </div>
                    <button type="button" class="px-2.5 py-1 rounded-lg bg-brand-500 text-zinc-950 font-bold text-[10px] hover:brightness-110 shadow-md inline-flex items-center gap-1">
                        <span>Attend</span>
                        ${RMSIcon.svg('check', 'w-3 h-3')}
                    </button>
                </div>
            `).join('');
        }

        function resolveWaiterCall(callId, el) {
            if (el) {
                el.style.opacity = '0.5';
                el.style.pointerEvents = 'none';
            }
            const form = new FormData();
            form.append('action', 'serve');
            form.append('id', callId);
            form.append('csrf_token', KDS_CSRF_TOKEN);

            fetch('api/call-waiter.php', {
                method: 'POST',
                headers: { 'X-CSRF-Token': KDS_CSRF_TOKEN },
                body: form
            })
                .then(r => r.json())
                .then(data => {
                    if (data.success) {
                        showToast('Waiter call attended and cleared.', 'success');
                        refreshKitchenStream();
                    } else {
                        if (el) {
                            el.style.opacity = '';
                            el.style.pointerEvents = '';
                        }
                        showToast(data.message || 'Failed to resolve waiter call', 'error');
                    }
                })
                .catch(err => {
                    console.error('Waiter call error:', err);
                    if (el) {
                        el.style.opacity = '';
                        el.style.pointerEvents = '';
                    }
                    showToast('Network error resolving waiter call', 'error');
                });
        }

        // Toggle item strike-through checklist for kitchen staff
        function toggleItemDone(el) {
            el.classList.toggle('is-done');
        }

        function renderKitchenTickets(orders) {
            const grid = document.getElementById('kdsTicketsGrid');
            const searchVal = document.getElementById('kdsSearchInput').value.toLowerCase();

            let filtered = orders.filter(o => {
                if (currentFilter === 'new' && o.status !== 'new') return false;
                if (currentFilter === 'preparing' && o.status !== 'preparing') return false;
                if (currentFilter === 'ready' && o.status !== 'ready') return false;
                if (currentFilter === 'delayed' && !o.is_delayed) return false;

                if (searchVal) {
                    const matchId = String(o.id).includes(searchVal);
                    const matchTable = String(o.table_number).includes(searchVal);
                    const matchCust = (o.customer_name || '').toLowerCase().includes(searchVal);
                    return matchId || matchTable || matchCust;
                }
                return true;
            });

            if (filtered.length === 0) {
                grid.innerHTML = `<div class="col-span-full text-center py-16 text-zinc-500 font-semibold text-sm bg-[#0D0F17] border border-white/10 rounded-2xl">No active kitchen tickets for this filter</div>`;
                return;
            }

            grid.innerHTML = filtered.map(o => {
                const elapsed = Number(o.elapsed_mins || 0);
                let timerBorderClass = 'border-white/10';
                let timerBadge = 'text-emerald-400 bg-emerald-500/10 border-emerald-500/30';

                if (elapsed > 10 && elapsed <= 20) {
                    timerBorderClass = 'border-amber-500/40';
                    timerBadge = 'text-amber-400 bg-amber-500/10 border-amber-500/30';
                } else if (elapsed > 20 || o.is_delayed) {
                    timerBorderClass = 'red-flash-ticket';
                    timerBadge = 'text-rose-400 bg-rose-500/10 border-rose-500/40';
                }

                let statusBadge = '<span class="px-2.5 py-0.5 rounded-full bg-rose-500/10 border border-rose-500/30 text-rose-400 font-mono font-semibold text-[10px]">NEW TICKET</span>';
                if (o.status === 'preparing') statusBadge = '<span class="px-2.5 py-0.5 rounded-full bg-brand-500/10 border border-brand-500/30 text-brand-400 font-mono font-semibold text-[10px]">COOKING</span>';
                if (o.status === 'ready') statusBadge = '<span class="px-2.5 py-0.5 rounded-full bg-emerald-500/10 border border-emerald-500/30 text-emerald-400 font-mono font-semibold text-[10px]">READY PICKUP</span>';

                const itemsHtml = (o.items || []).map(i => `
                    <div onclick="toggleItemDone(this)" title="Click to strike-off item" class="kds-item-row flex items-start justify-between gap-2 border-b border-white/[0.05] pb-2 cursor-pointer select-none transition-colors hover:bg-white/[0.02] p-1 rounded-lg">
                        <div class="flex items-center gap-2.5">
                            <span class="qty-pill w-6 h-6 rounded-lg bg-brand-500 text-zinc-950 font-bold text-xs font-mono tabular-nums flex items-center justify-center shrink-0">${Number(i.quantity)}x</span>
                            <div>
                                <span class="font-semibold text-sm text-white tracking-tight">${escHtml(i.item_name)}</span>
                                ${i.allergens ? `<span class="inline-flex items-center gap-1 text-[10px] text-rose-400 font-mono font-semibold mt-0.5">${RMSIcon.svg('alert-triangle', 'w-3 h-3')} ${escHtml(i.allergens)}</span>` : ''}
                            </div>
                        </div>
                        <span class="text-zinc-500 inline-flex items-center">${RMSIcon.svg('check', 'w-3.5 h-3.5')}</span>
                    </div>
                `).join('');

                let actionButtons = '';
                if (o.status === 'new') {
                    actionButtons = `
                        <button onclick="updateOrderStatus(this, ${Number(o.id)}, 'preparing')" class="w-full h-11 rounded-xl bg-gradient-to-r from-brand-500 to-amber-500 text-zinc-950 font-bold text-xs active:scale-95 shadow-lg shadow-brand-500/20 hover:brightness-110 transition-all flex items-center justify-center gap-1.5">
                            ${RMSIcon.svg('flame', 'w-4 h-4')} <span>Start Cooking (Station Prep)</span>
                        </button>
                    `;
                } else if (o.status === 'preparing') {
                    actionButtons = `
                        <button onclick="updateOrderStatus(this, ${Number(o.id)}, 'ready')" class="w-full h-11 rounded-xl bg-gradient-to-r from-emerald-500 to-teal-500 text-zinc-950 font-bold text-xs active:scale-95 shadow-lg shadow-emerald-500/20 hover:brightness-110 transition-all flex items-center justify-center gap-1.5">
                            ${RMSIcon.svg('check-circle', 'w-4 h-4')} <span>Mark Ready for Pickup</span>
                        </button>
                    `;
                } else if (o.status === 'ready') {
                    actionButtons = `
                        <button onclick="updateOrderStatus(this, ${Number(o.id)}, 'completed')" class="w-full h-11 rounded-xl bg-[#121520] border border-white/20 text-zinc-200 font-semibold text-xs hover:border-emerald-500 hover:text-white active:scale-95 transition-all flex items-center justify-center gap-1.5">
                            ${RMSIcon.svg('flag', 'w-4 h-4')} <span>Complete Order / Close Ticket</span>
                        </button>
                    `;
                }

                return `
                    <div class="bg-[#0D0F17] border ${timerBorderClass} rounded-2xl p-4 shadow-2xl space-y-4 flex flex-col justify-between transition-colors duration-200">
                        <div class="space-y-3">
                            <div class="flex items-center justify-between border-b border-white/[0.08] pb-3">
                                <div>
                                    <div class="flex items-center gap-2">
                                        <span class="font-bold text-white text-base font-mono tabular-nums">#${Number(o.id)}</span>
                                        <span class="px-2.5 py-0.5 rounded-lg bg-white/[0.05] border border-white/10 text-white font-mono font-bold text-xs">Table ${escHtml(o.table_number)}</span>
                                        <span class="px-2 py-0.5 rounded-md bg-brand-500/10 text-brand-400 font-mono text-[10px]">Batch #${Number(o.batch_number || 1)}</span>
                                    </div>
                                    <p class="text-[11px] text-zinc-400 mt-0.5 font-medium">${escHtml(o.customer_name || 'Dine-In Guest')}</p>
                                </div>
                                <div class="text-right">
                                    <div data-mins="${elapsed}" class="elapsed-timer-badge px-3 py-1 rounded-xl border text-xs font-mono font-bold tabular-nums inline-flex items-center gap-1 ${timerBadge}">${RMSIcon.svg('clock', 'w-3.5 h-3.5')} ${elapsed}m</div>
                                </div>
                            </div>

                            <div class="flex items-center justify-between">
                                ${statusBadge}
                                <span class="text-[10px] text-zinc-400 font-mono tabular-nums">Station #${(Number(o.id) % 4) + 1}</span>
                            </div>

                            ${o.notes ? `
                                <div class="p-2.5 rounded-xl bg-rose-500/10 border border-rose-500/30 text-rose-300 text-xs font-semibold flex items-start gap-1.5">
                                    <span class="shrink-0 mt-0.5">${RMSIcon.svg('file-text', 'w-3.5 h-3.5')}</span>
                                    <span>Special: ${escHtml(o.notes)}</span>
                                </div>
                            ` : ''}

                            <div class="space-y-1.5 pt-1">
                                ${itemsHtml}
                            </div>
                        </div>

                        <div class="pt-3 border-t border-white/[0.06]">
                            ${actionButtons}
                        </div>
                    </div>
                `;
            }).join('');
        }

        function filterKdsTickets() {
            refreshKitchenStream();
        }

        function updateOrderStatus(btn, orderId, status) {
            if (!btn || btn.disabled) return;

            const originalHtml = btn.innerHTML;
            btn.disabled = true;
            btn.innerHTML = `${RMSIcon.svg('clock', 'w-4 h-4')} <span>Saving...</span>`;

            const form = new FormData();
            form.append('action', 'update_status');
            form.append('order_id', orderId);
            form.append('status', status);
            form.append('csrf_token', KDS_CSRF_TOKEN);

            fetch('api/orders-stream.php', {
                method: 'POST',
                headers: { 'X-CSRF-Token': KDS_CSRF_TOKEN },
                body: form
            })
                .then(r => r.json())
                .then(data => {
                    if (data.success) {
                        showToast(`Order #${orderId} set to ${status.toUpperCase()}`, 'success');
                        refreshKitchenStream();
                    } else {
                        btn.disabled = false;
                        btn.innerHTML = originalHtml;
                        showToast(data.message || data.error || 'Failed to update status', 'error');
                    }
                })
                .catch(err => {
                    btn.disabled = false;
                    btn.innerHTML = originalHtml;
                    console.error('Status update error:', err);
                    showToast('Network error updating order status', 'error');
                });
        }

        // Initialize Realtime Polling Stream (Every 2 seconds)
        document.addEventListener('DOMContentLoaded', () => {
            refreshKitchenStream();
            setInterval(refreshKitchenStream, 2000);
        });
    </script>
</body>
</html>
