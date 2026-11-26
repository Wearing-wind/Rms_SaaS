<?php
// admin/includes/sidebar.php - Master Shared Sidebar Navigation Component
$currentPage = $currentPage ?? '';

// Check User Role
$userRole = strtolower($_SESSION['user_role'] ?? $_SESSION['role'] ?? 'admin');
$userName = $_SESSION['admin_full_name'] ?? $_SESSION['full_name'] ?? 'Operations Manager';
$userEmail = $_SESSION['admin_email'] ?? $_SESSION['email'] ?? 'staff@restaurant.com';
$isAdminOrManager = in_array($userRole, ['admin', 'manager', 'owner', 'super_admin']);

function sidebarLink($href, $iconName, $label, $currentPage, $pageKey) {
    $isActive = ($currentPage === $pageKey);
    $baseClass = "group relative flex items-center gap-3 px-3 py-2 rounded-xl text-xs font-semibold transition-all duration-150 w-full select-none ";
    if ($isActive) {
        return '<a href="' . $href . '" class="' . $baseClass . 'bg-amber-500/12 text-white font-bold border border-amber-500/30 shadow-sm">
            <span class="w-1.5 h-1.5 rounded-full bg-amber-400 shrink-0"></span>
            <span class="shrink-0 text-amber-400">' . Icon::svg($iconName, 'w-4 h-4') . '</span>
            <span class="truncate flex-1 tracking-tight">' . htmlspecialchars($label) . '</span>
            <span class="text-[9px] font-mono text-amber-400 bg-amber-500/15 px-1.5 py-0.5 rounded-md">active</span>
        </a>';
    }
    return '<a href="' . $href . '" class="' . $baseClass . 'text-zinc-400 hover:text-zinc-100 hover:bg-white/[0.04]">
        <span class="w-1.5 h-1.5 rounded-full bg-transparent group-hover:bg-zinc-600 transition-colors shrink-0"></span>
        <span class="shrink-0 opacity-75 group-hover:opacity-100 transition-opacity">' . Icon::svg($iconName, 'w-4 h-4') . '</span>
        <span class="truncate flex-1 tracking-tight">' . htmlspecialchars($label) . '</span>
    </a>';
}

function sidebarSubLink($href, $iconName, $label, $currentPage, $pageKey) {
    $isActive = ($currentPage === $pageKey);
    $baseClass = "group flex items-center gap-2.5 px-3 py-1.5 rounded-lg text-[11px] font-medium transition-all duration-150 w-full select-none ";
    if ($isActive) {
        return '<a href="' . $href . '" class="' . $baseClass . 'bg-amber-500/14 text-amber-300 font-semibold border border-amber-500/25">
            <span class="shrink-0 text-amber-400">' . Icon::svg($iconName, 'w-3.5 h-3.5') . '</span>
            <span class="truncate tracking-tight">' . htmlspecialchars($label) . '</span>
        </a>';
    }
    return '<a href="' . $href . '" class="' . $baseClass . 'text-zinc-400 hover:text-zinc-200 hover:bg-white/[0.03]">
        <span class="shrink-0 opacity-65 group-hover:opacity-100 transition-opacity">' . Icon::svg($iconName, 'w-3.5 h-3.5') . '</span>
        <span class="truncate tracking-tight">' . htmlspecialchars($label) . '</span>
    </a>';
}

$invPages = ['inventory','inventory-items','inventory-categories','suppliers','purchase-orders','goods-receiving','stock-movements','recipes','waste','stock-audit','inventory-reports'];
$assetPages = ['asset-dashboard','assets','asset-categories','asset-maintenance','asset-warranty','asset-transfers','asset-qr','asset-depreciation','asset-reports'];
$isInvSection = in_array($currentPage, $invPages);
$isAssetSection = in_array($currentPage, $assetPages);
?>

<!-- DESKTOP SIDEBAR NAVIGATION -->
<aside class="hidden md:flex flex-col fixed top-0 left-0 bottom-0 w-64 bg-[#0B0D14]/95 border-r border-white/[0.07] z-50 select-none backdrop-blur-2xl">
    <?php if (isset($_SESSION['restaurant_id']) && $_SESSION['restaurant_id'] == 1 && (Auth::isSuperAdmin() || isset($_SESSION['impersonating_superadmin']))): ?>
        <div class="bg-amber-500/12 border-b border-amber-500/25 px-3 py-2 text-[10px] font-mono font-bold text-amber-300 flex items-center justify-between">
            <span class="flex items-center gap-1.5"><span class="w-1.5 h-1.5 rounded-full bg-amber-400 animate-pulse"></span> TEST TENANT #1</span>
            <a href="../super-admin/index.php" class="text-white hover:underline inline-flex items-center gap-1">Exit <?php echo Icon::svg('arrow-right', 'w-3 h-3'); ?></a>
        </div>
    <?php elseif (isset($_SESSION['impersonating_superadmin'])): ?>
        <div class="bg-zinc-800/80 border-b border-amber-500/30 px-3 py-2 text-[10px] font-mono font-bold text-amber-300 flex items-center justify-between">
            <span class="inline-flex items-center gap-1.5"><?php echo Icon::svg('user-check', 'w-3.5 h-3.5'); ?> Support Session</span>
            <a href="../super-admin/restaurants.php?action=exit_impersonation" class="text-white hover:underline inline-flex items-center gap-1">Exit <?php echo Icon::svg('arrow-right', 'w-3 h-3'); ?></a>
        </div>
    <?php endif; ?>

    <!-- Brand Header -->
    <div class="p-4 border-b border-white/[0.06] flex items-center gap-3 shrink-0">
        <div class="w-9 h-9 rounded-xl bg-amber-500 flex items-center justify-center text-zinc-950 font-black shadow-md shadow-amber-500/20 shrink-0">
            <?php echo Icon::svg('bolt', 'w-4.5 h-4.5', '2.2'); ?>
        </div>
        <div class="overflow-hidden min-w-0 flex-1">
            <div class="flex items-center justify-between">
                <h2 class="font-bold text-xs text-white leading-tight truncate tracking-tight">RMS OS</h2>
                <span class="w-2 h-2 rounded-full bg-emerald-400 shadow-[0_0_6px_rgba(16,185,129,0.8)]" title="System Online"></span>
            </div>
            <p class="text-[10px] font-mono text-zinc-400 truncate mt-0.5 tabular-nums">Tenant #<?= TenantContext::getTenantId() ?></p>
        </div>
    </div>

    <!-- Scrollable Navigation Menu -->
    <div class="flex-1 overflow-y-auto no-scrollbar px-2.5 py-3 space-y-4">

        <!-- MAIN SECTION -->
        <div class="space-y-0.5">
            <div class="px-3 py-1 text-[10px] font-mono font-semibold text-zinc-500 uppercase tracking-wider">Main Operations</div>
            <?php echo sidebarLink('index.php', 'chart', 'Operations Center', $currentPage, 'dashboard'); ?>
            <?php echo sidebarLink('tables.php', 'map-pin', 'Floor & POS Tables', $currentPage, 'tables'); ?>
            <?php echo sidebarLink('orders.php', 'clipboard-list', 'Orders Queue', $currentPage, 'orders'); ?>
            <?php echo sidebarLink('billing-dashboard.php', 'card', 'Billing Dashboard', $currentPage, 'billing-dashboard'); ?>
            <?php echo sidebarLink('reservations.php', 'calendar', 'Reservations', $currentPage, 'reservations'); ?>
            <?php echo sidebarLink('customers.php', 'users', 'Customer Loyalty', $currentPage, 'customers'); ?>
            <?php echo sidebarLink('shifts.php', 'key', 'Shift Register', $currentPage, 'shifts'); ?>
            <?php echo sidebarLink('expenses.php', 'banknote', 'Expenses & P&L', $currentPage, 'expenses'); ?>
        </div>

        <!-- CATALOG SECTION -->
        <div class="space-y-0.5 pt-2 border-t border-white/[0.06]">
            <div class="px-3 py-1 text-[10px] font-mono font-semibold text-zinc-500 uppercase tracking-wider">Catalog &amp; Menu</div>
            <?php echo sidebarLink('menu-items.php', 'utensils', 'Menu Catalog', $currentPage, 'menu-items'); ?>
            <?php echo sidebarLink('categories.php', 'tag', 'Categories', $currentPage, 'categories'); ?>
        </div>

        <!-- INVENTORY SYSTEM ACCORDION -->
        <div class="pt-2 border-t border-white/[0.06]">
            <details id="invDetails" class="group" <?php echo $isInvSection ? 'open' : ''; ?>>
                <summary class="flex items-center justify-between px-3 py-1.5 text-[10px] font-mono font-semibold text-zinc-400 uppercase tracking-wider cursor-pointer hover:text-white transition-all list-none rounded-lg hover:bg-white/[0.03]">
                    <span class="flex items-center gap-2"><?php echo Icon::svg('box', 'w-3.5 h-3.5 text-zinc-400'); ?> INVENTORY SYSTEM</span>
                    <span class="transition-transform group-open:rotate-180 opacity-60"><?php echo Icon::svg('chevron-down', 'w-3.5 h-3.5'); ?></span>
                </summary>
                <nav class="mt-1 space-y-0.5 pl-2.5 border-l border-white/[0.08] ml-3.5 py-1">
                    <?php echo sidebarSubLink('inventory.php', 'chart', 'Inventory Dashboard', $currentPage, 'inventory'); ?>
                    <?php echo sidebarSubLink('inventory-items.php', 'box', 'Stock Items', $currentPage, 'inventory-items'); ?>
                    <?php echo sidebarSubLink('inventory-categories.php', 'tag', 'Categories', $currentPage, 'inventory-categories'); ?>
                    <?php echo sidebarSubLink('suppliers.php', 'truck', 'Suppliers', $currentPage, 'suppliers'); ?>
                    <?php echo sidebarSubLink('purchase-orders.php', 'inbox', 'Purchase Orders', $currentPage, 'purchase-orders'); ?>
                    <?php echo sidebarSubLink('goods-receiving.php', 'download', 'Stock Receiving', $currentPage, 'goods-receiving'); ?>
                    <?php echo sidebarSubLink('stock-audit.php', 'receipt', 'Stock Adjustments', $currentPage, 'stock-audit'); ?>
                    <?php echo sidebarSubLink('waste.php', 'trash', 'Waste Logs', $currentPage, 'waste'); ?>
                </nav>
            </details>
        </div>

        <!-- ASSET MANAGEMENT ACCORDION -->
        <div class="pt-1">
            <details id="assetDetails" class="group" <?php echo $isAssetSection ? 'open' : ''; ?>>
                <summary class="flex items-center justify-between px-3 py-1.5 text-[10px] font-mono font-semibold text-zinc-400 uppercase tracking-wider cursor-pointer hover:text-white transition-all list-none rounded-lg hover:bg-white/[0.03]">
                    <span class="flex items-center gap-2"><?php echo Icon::svg('building', 'w-3.5 h-3.5 text-zinc-400'); ?> ASSET MANAGEMENT</span>
                    <span class="transition-transform group-open:rotate-180 opacity-60"><?php echo Icon::svg('chevron-down', 'w-3.5 h-3.5'); ?></span>
                </summary>
                <nav class="mt-1 space-y-0.5 pl-2.5 border-l border-white/[0.08] ml-3.5 py-1">
                    <?php echo sidebarSubLink('asset-dashboard.php', 'chart', 'Asset Dashboard', $currentPage, 'asset-dashboard'); ?>
                    <?php echo sidebarSubLink('assets.php', 'receipt', 'Asset Register', $currentPage, 'assets'); ?>
                    <?php echo sidebarSubLink('asset-maintenance.php', 'wrench', 'Maintenance', $currentPage, 'asset-maintenance'); ?>
                    <?php echo sidebarSubLink('asset-transfers.php', 'calendar', 'Assignments', $currentPage, 'asset-transfers'); ?>
                    <?php echo sidebarSubLink('asset-reports.php', 'trending-up', 'Asset Reports', $currentPage, 'asset-reports'); ?>
                </nav>
            </details>
        </div>

        <!-- SYSTEM ADMINISTRATION -->
        <?php if ($isAdminOrManager): ?>
        <div class="space-y-0.5 pt-2 border-t border-white/[0.06]">
            <div class="px-3 py-1 text-[10px] font-mono font-semibold text-zinc-500 uppercase tracking-wider">Administration</div>
            <?php echo sidebarLink('staff.php', 'users', 'Staff & Permissions', $currentPage, 'staff'); ?>
            <?php echo sidebarLink('settings.php', 'settings', 'Restaurant Profile', $currentPage, 'settings'); ?>
            <?php echo sidebarLink('payment-settings.php', 'card', 'Payment Gateway', $currentPage, 'payment-settings'); ?>
            <?php echo sidebarLink('change-password.php', 'lock', 'Security & IAM', $currentPage, 'security'); ?>
        </div>
        <?php endif; ?>
    </div>

    <!-- User Profile & Exit Console Tray -->
    <div class="p-3 border-t border-white/[0.06] bg-[#090A0F] shrink-0 space-y-2">
        <div class="flex items-center justify-between px-2 py-1.5 rounded-xl bg-white/[0.02] border border-white/[0.05]">
            <div class="overflow-hidden min-w-0 pr-2">
                <div class="text-xs font-bold text-white truncate"><?= htmlspecialchars($userName) ?></div>
                <div class="text-[10px] font-mono text-zinc-400 capitalize truncate"><?= htmlspecialchars($userRole) ?></div>
            </div>
            <a href="logout.php" title="Sign Out" aria-label="Sign Out" class="p-1.5 text-zinc-400 hover:text-rose-400 hover:bg-rose-500/10 rounded-lg transition-colors shrink-0">
                <?php echo Icon::svg('log-out', 'w-4 h-4'); ?>
            </a>
        </div>
    </div>
</aside>

<!-- MOBILE OFF-CANVAS SIDEBAR DRAWER -->
<div id="mobileSidebarDrawer" class="fixed inset-0 z-50 hidden md:hidden bg-black/80 backdrop-blur-md transition-opacity">
    <div class="w-72 h-full bg-[#0B0D14] border-r border-white/10 flex flex-col p-4 space-y-4">
        <div class="flex items-center justify-between pb-3 border-b border-white/10">
            <div class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-xl bg-amber-500 flex items-center justify-center text-zinc-950 font-black">
                    <?php echo Icon::svg('bolt', 'w-4 h-4', '2.2'); ?>
                </div>
                <span class="font-bold text-sm text-white">RMS OS Mobile</span>
            </div>
            <button onclick="toggleMobileSidebar()" aria-label="Close navigation menu" class="text-zinc-400 hover:text-white p-1.5 rounded-lg hover:bg-white/5">
                <?php echo Icon::svg('x', 'w-4 h-4'); ?>
            </button>
        </div>
        <div class="flex-1 overflow-y-auto space-y-1 no-scrollbar">
            <?php echo sidebarLink('index.php', 'chart', 'Operations Center', $currentPage, 'dashboard'); ?>
            <?php echo sidebarLink('tables.php', 'map-pin', 'Floor & POS Tables', $currentPage, 'tables'); ?>
            <?php echo sidebarLink('orders.php', 'clipboard-list', 'Orders Queue', $currentPage, 'orders'); ?>
            <?php echo sidebarLink('menu-items.php', 'utensils', 'Menu Catalog', $currentPage, 'menu-items'); ?>
            <?php echo sidebarLink('inventory.php', 'box', 'Inventory Dashboard', $currentPage, 'inventory'); ?>
            <?php echo sidebarLink('asset-dashboard.php', 'building', 'Asset Management', $currentPage, 'asset-dashboard'); ?>
            <?php echo sidebarLink('staff.php', 'users', 'Staff & Roles', $currentPage, 'staff'); ?>
            <?php echo sidebarLink('settings.php', 'settings', 'Settings', $currentPage, 'settings'); ?>
        </div>
        <div class="pt-3 border-t border-white/10">
            <a href="logout.php" class="flex items-center gap-2 text-xs font-bold text-rose-400 hover:bg-rose-500/10 p-2 rounded-xl transition-colors">
                <?php echo Icon::svg('log-out', 'w-4 h-4'); ?>
                <span>Sign Out of Terminal</span>
            </a>
        </div>
    </div>
</div>

<script>
    function toggleMobileSidebar() {
        const el = document.getElementById('mobileSidebarDrawer');
        if (el) {
            el.classList.toggle('hidden');
        }
    }

    document.addEventListener('DOMContentLoaded', () => {
        const inv = document.getElementById('invDetails');
        const asset = document.getElementById('assetDetails');
        if (inv) {
            if (localStorage.getItem('sb_inv_open') === 'true') inv.open = true;
            inv.addEventListener('toggle', () => localStorage.setItem('sb_inv_open', inv.open));
        }
        if (asset) {
            if (localStorage.getItem('sb_asset_open') === 'true') asset.open = true;
            asset.addEventListener('toggle', () => localStorage.setItem('sb_asset_open', asset.open));
        }
    });
</script>
