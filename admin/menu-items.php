<?php
// admin/menu-items.php - Enterprise POS Menu & Inventory Management System
require_once '../config.php';
requireAdminLogin();

$conn = getDBConnection();
if (!$conn) {
    die("Database connection error");
}

$tenantId = (int)($_SESSION['restaurant_id'] ?? 0);

// Fetch Categories for Dropdowns
$categories_res = $conn->query("SELECT * FROM categories WHERE restaurant_id = $tenantId ORDER BY name ASC");
$categories = [];
if ($categories_res) {
    while ($cat = $categories_res->fetch_assoc()) {
        $categories[] = $cat;
    }
}

// Handle Form Submissions (Create, Edit, Delete, Toggle Stock)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    CSRF::requireValidToken();

    $action = $_POST['action'];

    if ($action === 'create' || $action === 'edit') {
        $id = intval($_POST['id'] ?? 0);
        $name = Security::sanitize($_POST['name'] ?? '');
        $sku = Security::sanitize($_POST['sku'] ?? 'SKU-' . rand(1000, 9999));
        $category_id = intval($_POST['category_id'] ?? 0);
        $description = Security::sanitize($_POST['description'] ?? '');
        $price = floatval($_POST['price'] ?? 0);
        $cost_price = floatval($_POST['cost_price'] ?? 0);
        $stock_quantity = intval($_POST['stock_quantity'] ?? 50);
        $min_stock_level = intval($_POST['min_stock_level'] ?? 10);
        $preparation_time = intval($_POST['preparation_time'] ?? 15);
        $dietary_type = Security::sanitize($_POST['dietary_type'] ?? 'veg');
        if (!in_array($dietary_type, ['veg', 'non-veg'], true)) {
            $dietary_type = 'veg';
        }
        $status = Security::sanitize($_POST['status'] ?? 'active');
        if (!in_array($status, ['active', 'sold_out', 'inactive'], true)) {
            $status = 'active';
        }
        $is_popular = isset($_POST['is_popular']) ? 1 : 0;
        $allergens = Security::sanitize($_POST['allergens'] ?? '');

        // Handle Image Upload
        $image_path = Security::sanitize($_POST['existing_image'] ?? '');
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            try {
                $uploaded_filename = Security::uploadFile($_FILES['image'], '../uploads');
                if ($uploaded_filename) {
                    $image_path = 'uploads/' . $uploaded_filename;
                }
            } catch (Exception $e) {
                $_SESSION['error'] = $e->getMessage();
            }
        }

        if ($action === 'create') {
            $stmt = $conn->prepare("INSERT INTO menu_items (restaurant_id, name, sku, category_id, description, price, cost_price, stock_quantity, min_stock_level, preparation_time, dietary_type, status, is_popular, allergens, image) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            if ($stmt) {
                $stmt->bind_param("issisddiiississ", $tenantId, $name, $sku, $category_id, $description, $price, $cost_price, $stock_quantity, $min_stock_level, $preparation_time, $dietary_type, $status, $is_popular, $allergens, $image_path);
                $stmt->execute();
                $stmt->close();
            }
            $_SESSION['success'] = "Menu item '$name' created successfully!";
        } elseif ($action === 'edit' && $id > 0) {
            $stmt = $conn->prepare("UPDATE menu_items SET name = ?, sku = ?, category_id = ?, description = ?, price = ?, cost_price = ?, stock_quantity = ?, min_stock_level = ?, preparation_time = ?, dietary_type = ?, status = ?, is_popular = ?, allergens = ?, image = ? WHERE id = ? AND restaurant_id = ?");
            if ($stmt) {
                $stmt->bind_param("ssisddiiississii", $name, $sku, $category_id, $description, $price, $cost_price, $stock_quantity, $min_stock_level, $preparation_time, $dietary_type, $status, $is_popular, $allergens, $image_path, $id, $tenantId);
                $stmt->execute();
                $stmt->close();
            }
            $_SESSION['success'] = "Menu item '$name' updated successfully!";
        }
    } elseif ($action === 'toggle_status') {
        $id = intval($_POST['id'] ?? 0);
        $new_status = Security::sanitize($_POST['status'] ?? 'active');
        if ($id > 0) {
            $stmt = $conn->prepare("UPDATE menu_items SET status = ? WHERE id = ? AND restaurant_id = ?");
            if ($stmt) {
                $stmt->bind_param("sii", $new_status, $id, $tenantId);
                $stmt->execute();
                $stmt->close();
            }
            $_SESSION['success'] = "Item status updated to " . strtoupper($new_status);
        }
    } elseif ($action === 'delete') {
        $id = intval($_POST['id'] ?? 0);
        if ($id > 0) {
            $stmt = $conn->prepare("DELETE FROM menu_items WHERE id = ? AND restaurant_id = ?");
            if ($stmt) {
                $stmt->bind_param("ii", $id, $tenantId);
                $stmt->execute();
                $stmt->close();
            }
            $_SESSION['success'] = "Menu item deleted successfully";
        }
    }

    header('Location: menu-items.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en" class="h-full bg-zinc-950 text-zinc-100">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover">
    <meta name="theme-color" content="#09090b">
    <title>POS Menu & Inventory Management - QR Cafe</title>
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
    </style>
</head>
<body class="min-h-full pb-20 md:pb-8 font-sans antialiased selection:bg-amber-500 selection:text-zinc-950">

    <!-- DESKTOP SIDEBAR NAVIGATION -->
    <?php $currentPage = 'menu-items'; include 'includes/sidebar.php'; ?>

    <!-- MAIN CONTENT AREA -->
    <div class="md:pl-64 min-h-screen">

        <!-- HEADER BAR -->
        <header class="sticky top-0 z-40 bg-zinc-950/85 backdrop-blur-xl border-b border-zinc-800/80 px-4 md:px-8 py-3.5">
            <div class="max-w-7xl mx-auto flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3">
                <div>
                    <div class="flex items-center gap-2">
                        <h1 class="text-lg md:text-xl font-bold tracking-tight text-white">Menu &amp; Inventory Management System</h1>
                        <span class="flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-emerald-500/10 border border-emerald-500/30 text-emerald-400 text-[10px] font-bold uppercase tracking-wider">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span> Live POS Catalog
                        </span>
                    </div>
                    <p class="text-xs text-zinc-400 hidden sm:block">Manage Menu Items, Pricing, Cost Margins, Stock Control &amp; Allergens</p>
                </div>

                <!-- Action Controls -->
                <div class="flex items-center gap-2 shrink-0">
                    <button onclick="openCreateItemModal()" class="h-10 px-4 rounded-2xl bg-amber-500 hover:bg-amber-400 text-zinc-950 font-bold text-xs flex items-center gap-1.5 transition-colors active:scale-95 shadow-lg shadow-amber-500/20">
                        <?= Icon::svg('plus', 'w-4 h-4') ?> Create Menu Item
                    </button>
                    <button onclick="refreshMenuStream()" class="h-10 px-3 rounded-2xl bg-zinc-900 border border-zinc-800 text-zinc-300 font-semibold text-xs hover:border-amber-500/40 inline-flex items-center gap-1.5 transition-colors">
                        <?= Icon::svg('refresh', 'w-3.5 h-3.5') ?> Refresh
                    </button>
                </div>
            </div>
        </header>

        <main class="max-w-7xl mx-auto px-4 md:px-8 pt-4 space-y-6">

            <!-- NOTIFICATION ALERTS -->
            <?php if (isset($_SESSION['success'])): ?>
                <div class="p-3.5 rounded-2xl bg-emerald-500/10 border border-emerald-500/30 text-emerald-400 text-xs font-semibold flex items-center justify-between">
                    <span class="inline-flex items-center gap-2"><?= Icon::svg('check-circle', 'w-4 h-4 shrink-0') ?> <?php echo htmlspecialchars($_SESSION['success']); unset($_SESSION['success']); ?></span>
                    <button onclick="this.parentElement.remove()" class="text-zinc-400 hover:text-white" aria-label="Dismiss"><?= Icon::svg('x', 'w-4 h-4') ?></button>
                </div>
            <?php endif; ?>

            <?php if (isset($_SESSION['error'])): ?>
                <div class="p-3.5 rounded-2xl bg-rose-500/10 border border-rose-500/30 text-rose-400 text-xs font-semibold flex items-center justify-between">
                    <span class="inline-flex items-center gap-2"><?= Icon::svg('alert-triangle', 'w-4 h-4 shrink-0') ?> <?php echo htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?></span>
                    <button onclick="this.parentElement.remove()" class="text-zinc-400 hover:text-white" aria-label="Dismiss"><?= Icon::svg('x', 'w-4 h-4') ?></button>
                </div>
            <?php endif; ?>

            <!-- 1. TOP KPI METRICS SECTION (9 METRICS) -->
            <section class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 lg:grid-cols-9 gap-3">
                <div class="bg-zinc-900/90 border border-zinc-800/80 rounded-2xl p-3 text-center space-y-1">
                    <span class="text-xs text-zinc-400 font-semibold inline-flex items-center gap-1"><?= Icon::svg('utensils', 'w-3.5 h-3.5 text-zinc-400') ?> Total Items</span>
                    <div id="kpiTotalItems" class="text-lg font-bold text-white font-mono tabular-nums">0</div>
                </div>
                <div class="bg-zinc-900/90 border border-zinc-800/80 rounded-2xl p-3 text-center space-y-1">
                    <span class="text-xs text-zinc-400 font-semibold inline-flex items-center gap-1"><?= Icon::svg('folder', 'w-3.5 h-3.5 text-amber-400') ?> Categories</span>
                    <div id="kpiCategories" class="text-lg font-bold text-amber-400 font-mono tabular-nums">0</div>
                </div>
                <div class="bg-zinc-900/90 border border-zinc-800/80 rounded-2xl p-3 text-center space-y-1">
                    <span class="text-xs text-zinc-400 font-semibold inline-flex items-center justify-center gap-1.5"><span class="w-2 h-2 rounded-full bg-emerald-400"></span> Available</span>
                    <div id="kpiAvailable" class="text-lg font-bold text-emerald-400 font-mono tabular-nums">0</div>
                </div>
                <div class="bg-zinc-900/90 border border-zinc-800/80 rounded-2xl p-3 text-center space-y-1">
                    <span class="text-xs text-zinc-400 font-semibold inline-flex items-center justify-center gap-1.5"><span class="w-2 h-2 rounded-full bg-rose-400"></span> Sold Out</span>
                    <div id="kpiSoldOut" class="text-lg font-bold text-rose-400 font-mono tabular-nums">0</div>
                </div>
                <div class="bg-zinc-900/90 border border-zinc-800/80 rounded-2xl p-3 text-center space-y-1">
                    <span class="text-xs text-zinc-400 font-semibold inline-flex items-center gap-1"><?= Icon::svg('alert-triangle', 'w-3.5 h-3.5 text-amber-400') ?> Low Stock</span>
                    <div id="kpiLowStock" class="text-lg font-bold text-amber-400 font-mono tabular-nums">0</div>
                </div>
                <div class="bg-zinc-900/90 border border-zinc-800/80 rounded-2xl p-3 text-center space-y-1">
                    <span class="text-xs text-zinc-400 font-semibold inline-flex items-center gap-1"><?= Icon::svg('star', 'w-3.5 h-3.5 text-amber-400') ?> Top Seller</span>
                    <div id="kpiBestSelling" class="text-xs font-bold text-amber-400 truncate">N/A</div>
                </div>
                <div class="bg-zinc-900/90 border border-zinc-800/80 rounded-2xl p-3 text-center space-y-1">
                    <span class="text-xs text-zinc-400 font-semibold inline-flex items-center gap-1"><?= Icon::svg('banknote', 'w-3.5 h-3.5 text-emerald-400') ?> Avg Price</span>
                    <div id="kpiAvgPrice" class="text-sm font-bold text-emerald-400 font-mono tabular-nums truncate">Rs.0</div>
                </div>
                <div class="bg-zinc-900/90 border border-zinc-800/80 rounded-2xl p-3 text-center space-y-1">
                    <span class="text-xs text-zinc-400 font-semibold inline-flex items-center gap-1"><?= Icon::svg('camera', 'w-3.5 h-3.5 text-zinc-400') ?> No Image</span>
                    <div id="kpiMissingImages" class="text-lg font-bold text-zinc-400 font-mono tabular-nums">0</div>
                </div>
                <div class="bg-zinc-900/90 border border-zinc-800/80 rounded-2xl p-3 text-center space-y-1">
                    <span class="text-xs text-zinc-400 font-semibold inline-flex items-center gap-1"><?= Icon::svg('flame', 'w-3.5 h-3.5 text-orange-400') ?> Today Sold</span>
                    <div id="kpiTodaySold" class="text-lg font-bold text-white font-mono tabular-nums">0</div>
                </div>
            </section>

            <!-- 2. SEARCH & CATEGORY FILTERS BAR -->
            <section class="bg-zinc-900/90 border border-zinc-800/80 rounded-3xl p-4 shadow-xl space-y-3">
                <div class="flex flex-col md:flex-row gap-3 items-stretch md:items-center justify-between">
                    
                    <!-- Search Field -->
                    <div class="relative flex-1">
                        <span class="absolute left-3.5 top-3.5 text-zinc-500 pointer-events-none"><?= Icon::svg('search', 'w-4 h-4') ?></span>
                        <input type="text" id="searchInput" oninput="filterMenuCatalog()" placeholder="Search Item Name, SKU, Category, Ingredients..." class="w-full h-11 bg-zinc-950 border border-zinc-800 rounded-2xl pl-10 pr-4 text-xs text-white placeholder-zinc-500 outline-none focus:border-amber-500 font-medium">
                    </div>

                    <!-- Category Filter Tabs -->
                    <div class="flex items-center gap-1.5 overflow-x-auto no-scrollbar py-1">
                        <button onclick="setCategoryFilter(0)" id="catTabAll" class="cat-btn px-3.5 py-2 rounded-xl text-xs font-bold bg-amber-500 text-zinc-950 shadow-md">All Categories</button>
                        <?php foreach ($categories as $c): ?>
                            <button onclick="setCategoryFilter(<?php echo $c['id']; ?>)" class="cat-btn px-3.5 py-2 rounded-xl text-xs font-semibold bg-zinc-950 border border-zinc-800 text-zinc-400 hover:text-white" data-catid="<?php echo $c['id']; ?>">
                                <?php echo htmlspecialchars($c['name']); ?>
                            </button>
                        <?php endforeach; ?>
                    </div>
                </div>
            </section>

            <!-- 3. RICH MENU CATALOG DATA TABLE / CARDS -->
            <section class="space-y-4">
                <div id="menuCatalogContainer" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                    <div class="col-span-full py-12 text-center text-zinc-500 space-y-2">
                        <div class="w-10 h-10 mx-auto rounded-xl bg-amber-500/10 text-amber-400 flex items-center justify-center"><?= Icon::svg('clock', 'w-5 h-5') ?></div>
                        <p class="font-semibold text-xs">Loading Menu Items Catalog...</p>
                    </div>
                </div>
            </section>

        </main>
    </div>

    <!-- 4. MULTI-TAB ITEM CREATION & EDIT MODAL -->
    <div id="itemModal" class="fixed inset-0 z-50 flex items-center justify-center bg-zinc-950/90 backdrop-blur-md p-4 hidden">
        <div class="bg-zinc-900 border border-zinc-800 rounded-3xl p-6 max-w-2xl w-full shadow-2xl space-y-4 max-h-[90vh] flex flex-col">
            
            <div class="flex items-center justify-between border-b border-zinc-800 pb-3">
                <h3 id="modalFormTitle" class="font-bold text-white text-base">Create New Menu Item</h3>
                <button onclick="closeItemModal()" class="text-zinc-400 hover:text-white" aria-label="Close modal"><?= Icon::svg('x', 'w-4 h-4') ?></button>
            </div>

            <!-- Tab Navigation Bar -->
            <div class="flex border-b border-zinc-800 gap-2">
                <button type="button" onclick="switchFormTab('general')" id="tabBtnGeneral" class="px-4 py-2 border-b-2 border-amber-500 text-amber-400 font-bold text-xs">General</button>
                <button type="button" onclick="switchFormTab('pricing')" id="tabBtnPricing" class="px-4 py-2 border-b-2 border-transparent text-zinc-400 hover:text-white font-semibold text-xs">Pricing &amp; Cost</button>
                <button type="button" onclick="switchFormTab('inventory')" id="tabBtnInventory" class="px-4 py-2 border-b-2 border-transparent text-zinc-400 hover:text-white font-semibold text-xs">Inventory &amp; Stock</button>
                <button type="button" onclick="switchFormTab('media')" id="tabBtnMedia" class="px-4 py-2 border-b-2 border-transparent text-zinc-400 hover:text-white font-semibold text-xs">Image &amp; Media</button>
            </div>

            <form id="itemForm" method="POST" action="menu-items.php" enctype="multipart/form-data" class="flex-1 overflow-y-auto space-y-4 pr-1">
                <?php echo CSRF::getField(); ?>
                <input type="hidden" name="action" id="formAction" value="create">
                <input type="hidden" name="id" id="formId" value="0">
                <input type="hidden" name="existing_image" id="formExistingImage" value="">

                <!-- TAB 1: GENERAL -->
                <div id="tabContentGeneral" class="space-y-4">
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-zinc-300 mb-1">Item Name *</label>
                            <input type="text" name="name" id="inputName" required placeholder="e.g. Cappuccino" class="w-full h-11 bg-zinc-950 border border-zinc-800 rounded-2xl px-4 text-xs text-white font-semibold outline-none focus:border-amber-500">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-zinc-300 mb-1">SKU / Code</label>
                            <input type="text" name="sku" id="inputSKU" placeholder="Auto-generated if empty" class="w-full h-11 bg-zinc-950 border border-zinc-800 rounded-2xl px-4 text-xs text-white outline-none focus:border-amber-500 font-medium">
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-zinc-300 mb-1">Category *</label>
                            <select name="category_id" id="inputCategory" required class="w-full h-11 bg-zinc-950 border border-zinc-800 rounded-2xl px-4 text-xs text-white outline-none focus:border-amber-500 font-semibold">
                                <?php foreach ($categories as $c): ?>
                                    <option value="<?php echo $c['id']; ?>"><?php echo htmlspecialchars($c['name']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-zinc-300 mb-1">Dietary Type</label>
                            <select name="dietary_type" id="inputDietary" class="w-full h-11 bg-zinc-950 border border-zinc-800 rounded-2xl px-4 text-xs text-white outline-none focus:border-amber-500 font-semibold">
                                <option value="veg">Vegetarian</option>
                                <option value="non-veg">Non-Vegetarian</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-zinc-300 mb-1">Description</label>
                        <textarea name="description" id="inputDescription" rows="3" placeholder="Rich espresso with steamed milk foam..." class="w-full bg-zinc-950 border border-zinc-800 rounded-2xl p-3 text-xs text-white outline-none focus:border-amber-500 font-medium"></textarea>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-zinc-300 mb-1">Prep Time (mins)</label>
                            <input type="number" name="preparation_time" id="inputPrepTime" value="15" min="1" class="w-full h-11 bg-zinc-950 border border-zinc-800 rounded-2xl px-4 text-xs text-white outline-none focus:border-amber-500 font-bold font-mono tabular-nums">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-zinc-300 mb-1">Initial Status</label>
                            <select name="status" id="inputStatus" class="w-full h-11 bg-zinc-950 border border-zinc-800 rounded-2xl px-4 text-xs text-white outline-none focus:border-amber-500 font-semibold">
                                <option value="active">Active / Available</option>
                                <option value="sold_out">Out of Stock</option>
                                <option value="inactive">Inactive / Hidden</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- TAB 2: PRICING & COST -->
                <div id="tabContentPricing" class="space-y-4 hidden">
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-zinc-300 mb-1">Selling Price (Rs.) *</label>
                            <input type="number" step="0.01" name="price" id="inputPrice" required placeholder="250.00" class="w-full h-11 bg-zinc-950 border border-zinc-800 rounded-2xl px-4 text-xs text-amber-400 font-bold font-mono tabular-nums outline-none focus:border-amber-500">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-zinc-300 mb-1">Cost Price (Rs.)</label>
                            <input type="number" step="0.01" name="cost_price" id="inputCostPrice" placeholder="120.00" class="w-full h-11 bg-zinc-950 border border-zinc-800 rounded-2xl px-4 text-xs text-white font-bold font-mono tabular-nums outline-none focus:border-amber-500">
                        </div>
                    </div>
                </div>

                <!-- TAB 3: INVENTORY & STOCK -->
                <div id="tabContentInventory" class="space-y-4 hidden">
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-semibold text-zinc-300 mb-1">Current Stock Quantity</label>
                            <input type="number" name="stock_quantity" id="inputStockQuantity" value="50" min="0" class="w-full h-11 bg-zinc-950 border border-zinc-800 rounded-2xl px-4 text-xs text-white font-bold font-mono tabular-nums outline-none focus:border-amber-500">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-zinc-300 mb-1">Low Stock Alert Threshold</label>
                            <input type="number" name="min_stock_level" id="inputMinStockLevel" value="10" min="1" class="w-full h-11 bg-zinc-950 border border-zinc-800 rounded-2xl px-4 text-xs text-white font-bold font-mono tabular-nums outline-none focus:border-amber-500">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-zinc-300 mb-1">Allergens List</label>
                        <input type="text" name="allergens" id="inputAllergens" placeholder="e.g. Milk, Peanuts, Gluten" class="w-full h-11 bg-zinc-950 border border-zinc-800 rounded-2xl px-4 text-xs text-white font-medium outline-none focus:border-amber-500">
                    </div>
                </div>

                <!-- TAB 4: IMAGE & MEDIA -->
                <div id="tabContentMedia" class="space-y-4 hidden">
                    <div>
                        <label class="block text-xs font-semibold text-zinc-300 mb-1">Item Thumbnail Image</label>
                        <input type="file" name="image" accept="image/*" class="w-full h-11 bg-zinc-950 border border-zinc-800 rounded-2xl px-4 py-2 text-xs text-zinc-200 file:mr-4 file:py-1 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-zinc-800 file:text-amber-400">
                    </div>
                    <div id="imagePreviewBox" class="p-3 bg-zinc-950 rounded-2xl border border-zinc-800 hidden text-center">
                        <img id="imagePreviewImg" src="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7" alt="Preview" class="w-32 h-32 object-cover rounded-xl mx-auto">
                    </div>
                </div>

                <div class="flex gap-2 pt-4 border-t border-zinc-800">
                    <button type="button" onclick="closeItemModal()" class="w-1/3 h-11 rounded-2xl bg-zinc-800 font-semibold text-xs text-zinc-300">Cancel</button>
                    <button type="submit" class="w-2/3 h-11 rounded-2xl bg-amber-500 text-zinc-950 font-bold text-xs active:scale-95 shadow-lg shadow-amber-500/20">Save Menu Item</button>
                </div>
            </form>

        </div>
    </div>

    <!-- MOBILE BOTTOM NAVIGATION -->
    <nav class="md:hidden fixed bottom-0 left-0 right-0 z-40 max-w-md mx-auto bg-zinc-950/90 backdrop-blur-xl border-t border-zinc-800/80 flex justify-around items-center h-16 rounded-t-2xl px-2">
        <a href="index.php" class="flex flex-col items-center gap-1 text-zinc-400 font-semibold text-[10px]">
            <?= Icon::svg('chart', 'w-5 h-5') ?>
            <span>Dashboard</span>
        </a>
        <a href="menu-items.php" class="flex flex-col items-center gap-1 text-amber-500 font-bold text-[10px]">
            <?= Icon::svg('utensils', 'w-5 h-5') ?>
            <span>Menu</span>
        </a>
        <a href="orders.php" class="flex flex-col items-center gap-1 text-zinc-400 font-semibold text-[10px]">
            <?= Icon::svg('clipboard-list', 'w-5 h-5') ?>
            <span>Orders</span>
        </a>
        <a href="tables.php" class="flex flex-col items-center gap-1 text-zinc-400 font-semibold text-[10px]">
            <?= Icon::svg('map-pin', 'w-5 h-5') ?>
            <span>Tables</span>
        </a>
    </nav>

    <!-- REALTIME MENU MANAGEMENT CONTROLLER -->
    <script src="../js/modern.js"></script>
    <script>
        let allMenuItems = [];
        let selectedCategoryFilter = 0;

        function escMenu(s) {
            return String(s ?? '').replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
        }

        function setCategoryFilter(catId) {
            selectedCategoryFilter = catId;
            document.querySelectorAll('.cat-btn').forEach(btn => {
                if (btn.id === 'catTabAll' && catId === 0) {
                    btn.className = 'cat-btn px-3.5 py-2 rounded-xl text-xs font-bold bg-amber-500 text-zinc-950 shadow-md';
                } else if (btn.dataset.catid == catId) {
                    btn.className = 'cat-btn px-3.5 py-2 rounded-xl text-xs font-bold bg-amber-500 text-zinc-950 shadow-md';
                } else {
                    btn.className = 'cat-btn px-3.5 py-2 rounded-xl text-xs font-semibold bg-zinc-950 border border-zinc-800 text-zinc-400 hover:text-white';
                }
            });
            refreshMenuStream();
        }

        function refreshMenuStream() {
            fetch('../api/menu-stream.php?category_id=' + selectedCategoryFilter)
                .then(r => r.json())
                .then(data => {
                    if (data.success) {
                        updateKPICards(data.kpi);
                        allMenuItems = data.items || [];
                        renderMenuCatalog();
                    }
                })
                .catch(err => console.error('Menu stream error:', err));
        }

        function updateKPICards(kpi) {
            if (!kpi) return;
            document.getElementById('kpiTotalItems').textContent = kpi.total_items || 0;
            document.getElementById('kpiCategories').textContent = kpi.categories || 0;
            document.getElementById('kpiAvailable').textContent = kpi.available_items || 0;
            document.getElementById('kpiSoldOut').textContent = kpi.sold_out_items || 0;
            document.getElementById('kpiLowStock').textContent = kpi.low_stock_items || 0;
            document.getElementById('kpiBestSelling').textContent = kpi.best_selling || 'N/A';
            document.getElementById('kpiAvgPrice').textContent = formatPrice(kpi.avg_price || 0);
            document.getElementById('kpiMissingImages').textContent = kpi.missing_images || 0;
            document.getElementById('kpiTodaySold').textContent = kpi.today_sold_qty || 0;
        }

        function filterMenuCatalog() {
            renderMenuCatalog();
        }

        function renderMenuCatalog() {
            const container = document.getElementById('menuCatalogContainer');
            const search = document.getElementById('searchInput').value.trim().toLowerCase();

            let filtered = allMenuItems.filter(i => {
                const matchSearch = (!search || 
                    i.name.toLowerCase().includes(search) ||
                    (i.sku && i.sku.toLowerCase().includes(search)) ||
                    i.category_name.toLowerCase().includes(search)
                );
                return matchSearch;
            });

            if (filtered.length === 0) {
                container.innerHTML = `
                    <div class="col-span-full bg-zinc-900/80 border border-zinc-800 rounded-3xl p-12 text-center text-zinc-500 space-y-2">
                        <div class="w-12 h-12 mx-auto rounded-2xl bg-zinc-800/80 text-zinc-400 flex items-center justify-center">${RMSIcon.svg('utensils', 'w-6 h-6')}</div>
                        <h4 class="font-bold text-sm text-zinc-300">No menu items match active filters</h4>
                        <p class="text-xs text-zinc-500">Try searching or clearing active filters</p>
                    </div>
                `;
                return;
            }

            container.innerHTML = filtered.map(i => {
                const isSoldOut = (i.status === 'sold_out');
                let rawImg = i.image || '';
                let imgUrl = '../assets/images/dishes/default-dish.svg';
                if (rawImg) {
                    if (rawImg.startsWith('http')) imgUrl = rawImg;
                    else if (rawImg.startsWith('assets/') || rawImg.startsWith('images/') || rawImg.startsWith('uploads/')) imgUrl = '../' + rawImg;
                    else imgUrl = '../' + rawImg;
                }
                const isVeg = (i.dietary_type === 'veg');
                const margin = i.profit_margin || 0;

                return `
                    <div class="bg-[#0D0F17] border border-white/10 rounded-2xl p-4 space-y-3.5 shadow-xl hover:border-amber-500/40 transition-all duration-150 flex flex-col justify-between group transform hover:-translate-y-1">
                        
                        <div>
                            <!-- Bento Image Container with Zoom Effect -->
                            <div class="relative aspect-[16/10] rounded-xl overflow-hidden mb-3 bg-[#121520] border border-white/5">
                                <img src="${escMenu(imgUrl)}" alt="${escMenu(i.name)}" class="w-full h-full object-cover transform group-hover:scale-105 transition-transform duration-300" onerror="this.onerror=null;this.src='../assets/images/dishes/default-dish.svg';">
                                <div class="absolute top-2 left-2 flex gap-1">
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full ${isVeg ? 'bg-emerald-500/90 text-zinc-950 font-bold' : 'bg-rose-500/90 text-white font-bold'} text-[10px] font-mono shadow-md">
                                        ${isVeg ? RMSIcon.svg('leaf', 'w-3 h-3') + ' VEG' : RMSIcon.svg('flame', 'w-3 h-3') + ' NON-VEG'}
                                    </span>
                                </div>
                                <div class="absolute top-2 right-2">
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full ${isSoldOut ? 'bg-rose-500/90 text-white' : 'bg-white/95 text-zinc-950'} font-bold font-mono text-[10px] shadow-md">
                                        <span class="w-1.5 h-1.5 rounded-full ${isSoldOut ? 'bg-white' : 'bg-emerald-500'}"></span> ${isSoldOut ? 'SOLD OUT' : 'ACTIVE'}
                                    </span>
                                </div>
                            </div>

                            <!-- Name & Category -->
                            <div class="space-y-1">
                                <div class="flex items-center justify-between gap-2">
                                    <h4 class="font-bold text-white text-sm tracking-tight truncate">${escMenu(i.name)}</h4>
                                    <span class="text-[10px] text-zinc-400 font-mono shrink-0">${escMenu(i.sku || 'SKU-NONE')}</span>
                                </div>
                                <div class="text-[11px] text-amber-400 font-semibold font-mono">${escMenu(i.category_name)}</div>
                            </div>
                        </div>

                        <!-- Price & Margin Grid -->
                        <div class="space-y-3 pt-2.5 border-t border-white/[0.06]">
                            <div class="flex items-center justify-between text-xs">
                                <div>
                                    <span class="text-[10px] font-mono text-zinc-400 block">Selling Price</span>
                                    <span class="font-bold text-white font-mono tabular-nums text-sm">${formatPrice(i.price)}</span>
                                </div>
                                <div class="text-right">
                                    <span class="text-[10px] font-mono text-zinc-400 block">Gross Margin</span>
                                    <span class="font-bold text-emerald-400 font-mono tabular-nums">${margin}%</span>
                                </div>
                            </div>

                            <!-- Action Buttons -->
                            <div class="grid grid-cols-3 gap-1.5 pt-1">
                                <button onclick="editMenuItem(${Number(i.id)})" class="h-9 rounded-xl bg-white/[0.05] border border-white/10 text-zinc-200 font-semibold text-xs hover:bg-amber-500 hover:text-zinc-950 hover:border-amber-500 transition-colors">Edit</button>
                                <button onclick="toggleItemStatus(${Number(i.id)}, '${isSoldOut ? 'active' : 'sold_out'}')" class="h-9 rounded-xl ${isSoldOut ? 'bg-emerald-500/15 text-emerald-400 border border-emerald-500/30' : 'bg-amber-500/15 text-amber-400 border border-amber-500/30'} font-semibold text-xs hover:brightness-125 transition-all">
                                    ${isSoldOut ? 'Restock' : 'Sold Out'}
                                </button>
                                <button onclick="deleteMenuItem(${Number(i.id)})" class="h-9 rounded-xl bg-rose-500/10 border border-rose-500/20 text-rose-400 font-semibold text-xs hover:bg-rose-500 hover:text-white transition-colors">Delete</button>
                            </div>
                        </div>
                    </div>
                `;
            }).join('');
        }

        function openCreateItemModal() {
            document.getElementById('modalFormTitle').textContent = 'Create New Menu Item';
            document.getElementById('formAction').value = 'create';
            document.getElementById('formId').value = '0';
            document.getElementById('itemForm').reset();
            document.getElementById('imagePreviewBox').classList.add('hidden');
            switchFormTab('general');
            document.getElementById('itemModal').classList.remove('hidden');
        }

        function editMenuItem(id) {
            const item = allMenuItems.find(x => x.id == id);
            if (!item) return;

            document.getElementById('modalFormTitle').textContent = 'Edit Menu Item #' + item.id;
            document.getElementById('formAction').value = 'edit';
            document.getElementById('formId').value = item.id;
            document.getElementById('inputName').value = item.name;
            document.getElementById('inputSKU').value = item.sku || '';
            document.getElementById('inputCategory').value = item.category_id;
            document.getElementById('inputDietary').value = item.dietary_type || 'veg';
            document.getElementById('inputDescription').value = item.description || '';
            document.getElementById('inputPrice').value = item.price;
            document.getElementById('inputCostPrice').value = item.cost_price || 0;
            document.getElementById('inputStockQuantity').value = item.stock_quantity || 50;
            document.getElementById('inputMinStockLevel').value = item.min_stock_level || 10;
            document.getElementById('inputPrepTime').value = item.preparation_time || 15;
            document.getElementById('inputStatus').value = item.status;
            document.getElementById('inputAllergens').value = item.allergens || '';
            document.getElementById('formExistingImage').value = item.image || '';

            if (item.image) {
                document.getElementById('imagePreviewImg').src = '../' + item.image;
                document.getElementById('imagePreviewBox').classList.remove('hidden');
            }

            switchFormTab('general');
            document.getElementById('itemModal').classList.remove('hidden');
        }

        function switchFormTab(tabName) {
            ['general', 'pricing', 'inventory', 'media'].forEach(t => {
                const btn = document.getElementById('tabBtn' + t.charAt(0).toUpperCase() + t.slice(1));
                const content = document.getElementById('tabContent' + t.charAt(0).toUpperCase() + t.slice(1));
                if (t === tabName) {
                    btn.className = 'px-4 py-2 border-b-2 border-amber-500 text-amber-400 font-bold text-xs';
                    content.classList.remove('hidden');
                } else {
                    btn.className = 'px-4 py-2 border-b-2 border-transparent text-zinc-400 hover:text-white font-bold text-xs';
                    content.classList.add('hidden');
                }
            });
        }

        function closeItemModal() {
            document.getElementById('itemModal').classList.add('hidden');
        }

        function toggleItemStatus(id, newStatus) {
            const form = document.createElement('form');
            form.method = 'POST';
            form.innerHTML = `
                <?php echo CSRF::getField(); ?>
                <input type="hidden" name="action" value="toggle_status">
                <input type="hidden" name="id" value="${id}">
                <input type="hidden" name="status" value="${newStatus}">
            `;
            document.body.appendChild(form);
            form.submit();
        }

        function deleteMenuItem(id) {
            if (!confirm('Are you sure you want to delete this menu item?')) return;
            const form = document.createElement('form');
            form.method = 'POST';
            form.innerHTML = `
                <?php echo CSRF::getField(); ?>
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="id" value="${id}">
            `;
            document.body.appendChild(form);
            form.submit();
        }

        // Initialize Realtime Polling Stream (Every 4 seconds)
        document.addEventListener('DOMContentLoaded', () => {
            refreshMenuStream();
            setInterval(refreshMenuStream, 4000);
        });
    </script>
</body>
</html>
