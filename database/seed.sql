-- =====================================================================
-- RMS SaaS — Production Realistic Seed & Demonstration Data
-- Password for all seed accounts: password123
-- Bcrypt Hash: $2y$10$6YMzMrxKTNf26oX9EHIBX.ImaUrWwyNIbM3IhpK3mOhMaImGrlGLe
-- =====================================================================

SET FOREIGN_KEY_CHECKS = 0;

-- ---------------------------------------------------------------------
-- 1. SaaS Platform Subscription Plans
-- ---------------------------------------------------------------------

INSERT INTO `subscription_plans` (`id`, `name`, `slug`, `code`, `price_monthly`, `price_yearly`, `max_tables`, `max_staff`, `max_menu_items`, `features`, `features_json`, `status`) VALUES
(1, 'Starter Plan', 'starter', 'STARTER', 1500.00, 15000.00, 5, 5, 50, 'QR Ordering, POS Billing, Table Management, Daily Reports', '["qr_ordering","pos_billing","table_management","daily_reports"]', 'active'),
(2, 'Business Plan', 'business', 'BUSINESS', 3500.00, 35000.00, 20, 15, 200, 'All Starter Features, Kitchen Display System (KDS), Inventory & Stock Alerts, Customer Loyalty CRM, Shift Reconciliation', '["starter_features","kds","inventory","loyalty_crm","shifts"]', 'active'),
(3, 'Pro Plan', 'pro', 'PRO', 6500.00, 65000.00, 50, 40, 500, 'All Business Features, Recipe Costing & BOM, Staff Attendance & Payroll, Asset Management, Expense & P&L Analytics', '["business_features","recipe_costing","hr_payroll","asset_management","pnl_analytics"]', 'active'),
(4, 'Enterprise Plan', 'enterprise', 'ENTERPRISE', 12000.00, 120000.00, 999, 999, 9999, 'All Pro Features, Unlimited Multi-Branch, Priority SLA Support, Dedicated Account Manager, Custom API Access', '["pro_features","unlimited_tables","unlimited_staff","sla_support","custom_api"]', 'active')
ON DUPLICATE KEY UPDATE `name`=VALUES(`name`), `price_monthly`=VALUES(`price_monthly`), `price_yearly`=VALUES(`price_yearly`), `max_tables`=VALUES(`max_tables`);

-- ---------------------------------------------------------------------
-- 2. Master Tenant: Himalayan Gourmet & Cafe
-- ---------------------------------------------------------------------

INSERT INTO `restaurants` (`id`, `uuid`, `restaurant_code`, `restaurant_name`, `owner_name`, `email`, `phone`, `pan_number`, `address`, `restaurant_type`, `status`, `subscription_plan_id`, `subscription_status`, `subscription_start`, `subscription_end`) VALUES
(1, 'rest_tenant_001_default', 'RMS-0001', 'Himalayan Gourmet & Cafe', 'Ramesh Sharma', 'owner@example.com', '+977 9841234567', '109283746', 'Durbar Marg, Kathmandu, Nepal', 'Casual Dining', 'ACTIVE', 2, 'ACTIVE', CURRENT_DATE(), DATE_ADD(CURRENT_DATE(), INTERVAL 1 YEAR))
ON DUPLICATE KEY UPDATE `restaurant_name`=VALUES(`restaurant_name`), `status`=VALUES(`status`);

INSERT INTO `subscriptions` (`id`, `restaurant_id`, `plan_id`, `status`, `billing_cycle`, `start_date`, `end_date`, `amount`, `payment_method`) VALUES
(1, 1, 2, 'ACTIVE', 'yearly', CURRENT_DATE(), DATE_ADD(CURRENT_DATE(), INTERVAL 1 YEAR), 35000.00, 'bank_transfer')
ON DUPLICATE KEY UPDATE `status`=VALUES(`status`);

-- ---------------------------------------------------------------------
-- 3. Core Pre-Configured Test Accounts (password: password123)
-- ---------------------------------------------------------------------

INSERT INTO `admin_users` (`id`, `restaurant_id`, `email`, `username`, `password`, `full_name`, `role`, `is_super_admin`, `force_password_change`) VALUES
(1, NULL, 'sovryxrms29@gmail.com', 'superadmin', '$2y$10$6YMzMrxKTNf26oX9EHIBX.ImaUrWwyNIbM3IhpK3mOhMaImGrlGLe', 'Platform Super Admin', 'SUPER_ADMIN', 1, 0),
(2, 1, 'admin@example.com', 'admin', '$2y$10$6YMzMrxKTNf26oX9EHIBX.ImaUrWwyNIbM3IhpK3mOhMaImGrlGLe', 'System Administrator', 'admin', 0, 0),
(3, 1, 'owner@example.com', 'owner', '$2y$10$6YMzMrxKTNf26oX9EHIBX.ImaUrWwyNIbM3IhpK3mOhMaImGrlGLe', 'Ramesh Sharma', 'owner', 0, 0),
(4, 1, 'manager@example.com', 'manager', '$2y$10$6YMzMrxKTNf26oX9EHIBX.ImaUrWwyNIbM3IhpK3mOhMaImGrlGLe', 'Aakash Thapa', 'manager', 0, 0),
(5, 1, 'cashier@example.com', 'cashier', '$2y$10$6YMzMrxKTNf26oX9EHIBX.ImaUrWwyNIbM3IhpK3mOhMaImGrlGLe', 'Sunita Shrestha', 'cashier', 0, 0),
(6, 1, 'kitchen@example.com', 'kitchen', '$2y$10$6YMzMrxKTNf26oX9EHIBX.ImaUrWwyNIbM3IhpK3mOhMaImGrlGLe', 'Chef Bikram Gurung', 'kitchen', 0, 0),
(7, 1, 'waiter@example.com', 'waiter', '$2y$10$6YMzMrxKTNf26oX9EHIBX.ImaUrWwyNIbM3IhpK3mOhMaImGrlGLe', 'Pooja Karki', 'waiter', 0, 0)
ON DUPLICATE KEY UPDATE `password`=VALUES(`password`), `role`=VALUES(`role`), `full_name`=VALUES(`full_name`);

-- ---------------------------------------------------------------------
-- 4. Menu Categories
-- ---------------------------------------------------------------------

INSERT INTO `categories` (`id`, `restaurant_id`, `name`, `description`, `icon`, `image`, `display_order`, `status`) VALUES
(1, 1, 'Main Dishes', 'Hearty chef-crafted entrees and specialty meals', '🍛', 'assets/images/dishes/biryani.png', 1, 'active'),
(2, 1, 'Appetizers & Starters', 'Crispy bites, steamed momo, and savoury appetizers', '🥟', 'assets/images/dishes/momo.png', 2, 'active'),
(3, 1, 'Beverages & Coffee', 'Specialty espresso, artisanal roasts, and fresh smoothies', '☕', 'assets/images/dishes/cappuccino.png', 3, 'active'),
(4, 1, 'Desserts & Sweets', 'Decadent artisanal cakes, pastries, and sweet endings', '🍰', 'assets/images/dishes/lava-cake.png', 4, 'active'),
(5, 1, 'Woodfired Pizzas', 'Handcrafted stone-baked pizzas with organic mozzarella', '🍕', 'assets/images/dishes/pizza.png', 5, 'active')
ON DUPLICATE KEY UPDATE `description`=VALUES(`description`), `icon`=VALUES(`icon`), `image`=VALUES(`image`);

-- ---------------------------------------------------------------------
-- 5. Menu Items
-- ---------------------------------------------------------------------

INSERT INTO `menu_items` (`id`, `restaurant_id`, `category_id`, `name`, `description`, `price`, `cost_price`, `sku`, `stock_quantity`, `min_stock_level`, `allergens`, `calories`, `image`, `status`, `is_popular`, `preparation_time`, `dietary_type`, `addons`) VALUES
(1, 1, 1, 'Royal Chicken Biryani', 'Slow-cooked aromatic basmati rice layered with tender spiced chicken, saffron, and fried onions. Served with cucumber raita.', 450.00, 180.00, 'MAIN-BIRY-01', 40, 10, 'Dairy', 680, 'assets/images/dishes/biryani.png', 'active', 1, 20, 'non-veg', 'Extra Raita (+Rs. 30), Boiled Egg (+Rs. 25)'),
(2, 1, 3, 'Artisanal Cappuccino', 'Double shot of freshly ground high-altitude espresso beans topped with silky micro-foam steamed milk.', 220.00, 45.00, 'BEV-CAPP-01', 100, 20, 'Dairy', 120, 'assets/images/dishes/cappuccino.png', 'active', 1, 5, 'veg', 'Caramel Syrup (+Rs. 40), Oat Milk Substitute (+Rs. 60)'),
(3, 1, 2, 'Himalayan Steamed Momo', 'Traditional hand-pinced dumplings stuffed with minced organic chicken, ginger, and spring onions. Served with sesame chili achar.', 280.00, 95.00, 'APP-MOMO-01', 50, 15, 'Gluten', 380, 'assets/images/dishes/momo.png', 'active', 1, 15, 'non-veg', 'Spicy Fire Dip (+Rs. 30), Extra Tomato Chutney (+Rs. 20)'),
(4, 1, 5, 'Margherita Woodfired Pizza', 'Thin-crust Neapolitan style pizza with San Marzano tomato sauce, fresh buffalo mozzarella, virgin olive oil, and fresh basil.', 580.00, 210.00, 'PIZ-MARG-01', 30, 8, 'Gluten, Dairy', 720, 'assets/images/dishes/pizza.png', 'active', 1, 18, 'veg', 'Extra Mozzarella (+Rs. 90), Jalapeno Pickles (+Rs. 40)'),
(5, 1, 1, 'Classic Butter Chicken', 'Tender tandoori chicken cooked in a rich, buttery tomato-cashew velvet gravy with fenugreek leaves. Served with butter naan.', 520.00, 205.00, 'MAIN-BTTR-01', 35, 10, 'Dairy, Tree Nuts', 740, 'assets/images/dishes/butter-chicken.png', 'active', 0, 22, 'non-veg', 'Garlic Naan Upgrade (+Rs. 50), Extra Gravy (+Rs. 80)'),
(6, 1, 3, 'Chilled Mango Lassi', 'Refreshing probiotic yogurt drink blended with sweet Alphonso mango pulp and cardamom.', 180.00, 50.00, 'BEV-LASS-01', 45, 12, 'Dairy', 210, 'assets/images/dishes/mango-lassi.png', 'active', 0, 5, 'veg', 'Pistachio Flakes (+Rs. 30)'),
(7, 1, 4, 'Chocolate Lava Cake', 'Warm molten Belgian dark chocolate cake with a gooey oozing center, served with a scoop of Madagascar vanilla gelato.', 320.00, 110.00, 'DES-LAVA-01', 25, 8, 'Dairy, Eggs, Gluten', 480, 'assets/images/dishes/lava-cake.png', 'active', 1, 12, 'veg', 'Extra Vanilla Gelato Scoop (+Rs. 70)'),
(8, 1, 1, 'Herb Grilled Salmon', 'Pan-seared Atlantic salmon fillet glazed with lemon-dill butter, accompanied by roasted asparagus and creamy mashed potatoes.', 890.00, 420.00, 'MAIN-SALM-01', 20, 5, 'Fish, Dairy', 560, 'assets/images/dishes/salmon.png', 'active', 0, 25, 'non-veg', 'Garlic Butter Asparagus (+Rs. 120)'),
(9, 1, 3, 'Cold Brew Iced Coffee', 'Single-origin Arabica coffee steeped for 18 hours in cold filtered mountain water for low acidity and sweet chocolate notes.', 240.00, 40.00, 'BEV-COLD-01', 50, 15, 'None', 15, 'assets/images/dishes/cold-brew.png', 'active', 0, 4, 'veg', 'Vanilla Sweet Cream (+Rs. 40)'),
(10, 1, 2, 'Crispy Spring Rolls', 'Golden fried pastry rolls filled with shredded cabbage, carrots, bell peppers, and glass noodles. Served with sweet chili dipping sauce.', 260.00, 80.00, 'APP-SPRG-01', 40, 10, 'Gluten, Sesame', 310, 'assets/images/dishes/spring-rolls.png', 'active', 0, 12, 'veg', 'Sweet & Sour Dip (+Rs. 25)')
ON DUPLICATE KEY UPDATE `price`=VALUES(`price`), `description`=VALUES(`description`), `image`=VALUES(`image`);

-- ---------------------------------------------------------------------
-- 6. Menu Addons
-- ---------------------------------------------------------------------

INSERT INTO `menu_addons` (`id`, `restaurant_id`, `name`, `price`, `status`) VALUES
(1, 1, 'Extra Melted Cheese', 90.00, 'active'),
(2, 1, 'Garlic Herb Butter Naan', 60.00, 'active'),
(3, 1, 'Steamed Basmati Rice', 80.00, 'active'),
(4, 1, 'Spicy Fire Chili Sauce', 30.00, 'active'),
(5, 1, 'Madagascar Vanilla Gelato Scoop', 70.00, 'active')
ON DUPLICATE KEY UPDATE `price`=VALUES(`price`);

-- ---------------------------------------------------------------------
-- 7. Floor Layout & Tables
-- ---------------------------------------------------------------------

INSERT INTO `tables` (`id`, `restaurant_id`, `table_number`, `qr_code`, `qr_token`, `zone`, `capacity`, `status`, `assigned_waiter`, `guest_count`) VALUES
(1, 1, 'T-01', 'QR-RMS-0001-1', 'tbl_token_t01_himalayan', 'Ground Floor', 4, 'occupied', 'Pooja Karki', 3),
(2, 1, 'T-02', 'QR-RMS-0001-2', 'tbl_token_t02_himalayan', 'Ground Floor', 4, 'vacant', 'Unassigned', 0),
(3, 1, 'T-03', 'QR-RMS-0001-3', 'tbl_token_t03_himalayan', 'Ground Floor', 2, 'occupied', 'Pooja Karki', 2),
(4, 1, 'T-04', 'QR-RMS-0001-4', 'tbl_token_t04_himalayan', 'Ground Floor', 4, 'waiting_bill', 'Pooja Karki', 4),
(5, 1, 'T-05', 'QR-RMS-0001-5', 'tbl_token_t05_himalayan', 'Terrace Garden', 6, 'vacant', 'Unassigned', 0),
(6, 1, 'T-06', 'QR-RMS-0001-6', 'tbl_token_t06_himalayan', 'Terrace Garden', 6, 'occupied', 'Pooja Karki', 5),
(7, 1, 'T-07', 'QR-RMS-0001-7', 'tbl_token_t07_himalayan', 'VIP Lounge', 8, 'vacant', 'Unassigned', 0),
(8, 1, 'T-08', 'QR-RMS-0001-8', 'tbl_token_t08_himalayan', 'Bar Counter', 2, 'vacant', 'Unassigned', 0)
ON DUPLICATE KEY UPDATE `table_number`=VALUES(`table_number`), `qr_token`=VALUES(`qr_token`), `qr_code`=VALUES(`qr_code`), `zone`=VALUES(`zone`), `capacity`=VALUES(`capacity`), `status`=VALUES(`status`);

-- ---------------------------------------------------------------------
-- 8. Customers & Loyalty CRM
-- ---------------------------------------------------------------------

INSERT INTO `customers` (`id`, `restaurant_id`, `name`, `phone`, `email`, `address`, `total_visits`, `total_spent`, `loyalty_points`, `lifetime_points_earned`, `lifetime_points_redeemed`, `tier`, `last_visit_at`) VALUES
(1, 1, 'Pradeep Adhikari', '9851022334', 'pradeep@gmail.com', 'Lazimpat, Kathmandu', 14, 18500.00, 320, 420, 100, 'Gold', NOW()),
(2, 1, 'Ananya Pandey', '9841987654', 'ananya.p@outlook.com', 'Jhamsikhel, Lalitpur', 6, 7400.00, 140, 140, 0, 'Silver', NOW()),
(3, 1, 'Bibek Bhattarai', '9860112233', 'bibek.b@yahoo.com', 'Baneshwor, Kathmandu', 2, 1800.00, 35, 35, 0, 'Bronze', NOW())
ON DUPLICATE KEY UPDATE `total_visits`=VALUES(`total_visits`), `total_spent`=VALUES(`total_spent`), `loyalty_points`=VALUES(`loyalty_points`);

-- ---------------------------------------------------------------------
-- 9. Active Dining Sessions & Mock Orders
-- ---------------------------------------------------------------------

INSERT INTO `dining_sessions` (`id`, `restaurant_id`, `session_token`, `table_number`, `customer_name`, `status`, `running_total`) VALUES
(1, 1, 'sess_t04_sample_token', 'T-04', 'Pradeep Adhikari', 'payment_pending', 1441.60),
(2, 1, 'sess_t01_sample_token', 'T-01', 'Ananya Pandey', 'active', 1850.00),
(3, 1, 'sess_t03_sample_token', 'T-03', 'Guest Table 03', 'active', 920.00)
ON DUPLICATE KEY UPDATE `running_total`=VALUES(`running_total`);

-- Order 1: Table 04 Waiting Bill
INSERT INTO `orders` (`id`, `restaurant_id`, `table_number`, `customer_name`, `customer_id`, `notes`, `status`, `total_amount`, `subtotal`, `tax_amount`, `service_charge_amount`, `discount_amount`, `loyalty_discount`, `ncr_amount`, `payment_status`, `payment_method`, `dining_session_id`, `batch_number`, `created_at`) VALUES
(1, 1, 'T-04', 'Pradeep Adhikari', 1, 'Please make biryani medium spicy', 'ready', 1441.60, 1200.00, 171.60, 120.00, 0.00, 50.00, 0.00, 'pending', 'pending', 1, 1, DATE_SUB(NOW(), INTERVAL 35 MINUTE)),
(2, 1, 'T-01', 'Ananya Pandey', 2, 'Extra ice in lassi', 'preparing', 1850.00, 1500.00, 214.50, 150.00, 0.00, 0.00, 0.00, 'pending', 'pending', 2, 1, DATE_SUB(NOW(), INTERVAL 20 MINUTE)),
(3, 1, 'T-03', 'Guest Table 03', NULL, 'Quick service please', 'new', 920.00, 740.00, 105.82, 74.00, 0.00, 0.00, 0.00, 'pending', 'pending', 3, 1, DATE_SUB(NOW(), INTERVAL 8 MINUTE)),
(4, 1, 'T-06', 'Corporate Group', NULL, 'Split bill request', 'completed', 3400.00, 2740.00, 391.82, 274.00, 0.00, 0.00, 0.00, 'paid', 'card', NULL, 1, DATE_SUB(NOW(), INTERVAL 2 HOUR))
ON DUPLICATE KEY UPDATE `status`=VALUES(`status`), `payment_status`=VALUES(`payment_status`);

INSERT INTO `order_items` (`id`, `restaurant_id`, `order_id`, `menu_item_id`, `item_name`, `quantity`, `price`, `notes`, `status`) VALUES
(1, 1, 1, 1, 'Royal Chicken Biryani', 2, 450.00, 'Medium spicy', 'ready'),
(2, 1, 1, 2, 'Artisanal Cappuccino', 2, 150.00, 'Regular sugar', 'ready'),
(3, 1, 2, 4, 'Margherita Woodfired Pizza', 2, 580.00, 'Extra oregano', 'cooking'),
(4, 1, 2, 6, 'Chilled Mango Lassi', 2, 170.00, 'Extra chilled', 'ready'),
(5, 1, 3, 3, 'Himalayan Steamed Momo', 2, 280.00, 'Fresh batch', 'pending'),
(6, 1, 3, 2, 'Artisanal Cappuccino', 1, 180.00, 'No sugar', 'pending'),
(7, 1, 4, 8, 'Herb Grilled Salmon', 2, 890.00, 'Well done', 'served'),
(8, 1, 4, 1, 'Royal Chicken Biryani', 2, 480.00, 'Spicy', 'served')
ON DUPLICATE KEY UPDATE `quantity`=VALUES(`quantity`);

-- Settled Transaction for Order #4
INSERT INTO `payment_transactions` (`id`, `restaurant_id`, `shift_id`, `transaction_id`, `order_id`, `gateway_name`, `amount`, `status`, `reference_id`, `created_at`) VALUES
(1, 1, 1, 'PAY-SAMPLE-CARD-001', 4, 'card', 3400.00, 'paid', 'POS-CARD-TXN-98214', DATE_SUB(NOW(), INTERVAL 95 MINUTE))
ON DUPLICATE KEY UPDATE `status`=VALUES(`status`);

-- ---------------------------------------------------------------------
-- 10. Registers & Shift Management
-- ---------------------------------------------------------------------

INSERT INTO `registers` (`id`, `restaurant_id`, `register_name`, `status`) VALUES
(1, 1, 'Counter 01', 'active'),
(2, 1, 'Counter 02', 'active'),
(3, 1, 'Bar Counter', 'active')
ON DUPLICATE KEY UPDATE `status`=VALUES(`status`);

INSERT INTO `shifts` (`id`, `restaurant_id`, `user_id`, `register_name`, `shift_name`, `staff_id`, `staff_name`, `open_time`, `opening_cash`, `closing_cash`, `expected_cash`, `cash_sales`, `card_sales`, `digital_sales`, `cash_in`, `cash_out`, `variance`, `status`, `notes`) VALUES
(1, 1, 5, 'Counter 01', 'Morning Shift', 5, 'Sunita Shrestha', DATE_SUB(NOW(), INTERVAL 4 HOUR), 2000.00, 0.00, 2000.00, 0.00, 3400.00, 0.00, 500.00, 200.00, 0.00, 'open', 'Cash float verified balanced')
ON DUPLICATE KEY UPDATE `status`=VALUES(`status`);

INSERT INTO `register_cash_movements` (`id`, `restaurant_id`, `shift_id`, `type`, `amount`, `reason`, `user_id`, `user_name`) VALUES
(1, 1, 1, 'cash_in', 500.00, 'Additional 100/50 notes change float deposit', 5, 'Sunita Shrestha'),
(2, 1, 1, 'cash_out', 200.00, 'Emergency fresh mint & lemon purchase', 5, 'Sunita Shrestha')
ON DUPLICATE KEY UPDATE `amount`=VALUES(`amount`);

-- ---------------------------------------------------------------------
-- 11. Inventory, Ingredients & BOM Recipes
-- ---------------------------------------------------------------------

INSERT INTO `inventory_categories` (`id`, `restaurant_id`, `name`, `icon`, `display_order`, `status`) VALUES
(1, 1, 'Poultry & Meat', '🥩', 1, 'active'),
(2, 1, 'Fresh Vegetables', '🥬', 2, 'active'),
(3, 1, 'Dairy & Cheese', '🧀', 3, 'active'),
(4, 1, 'Dry Goods & Grains', '🌾', 4, 'active'),
(5, 1, 'Coffee Beans & Beverages', '☕', 5, 'active'),
(6, 1, 'Spices & Condiments', '🌶️', 6, 'active')
ON DUPLICATE KEY UPDATE `icon`=VALUES(`icon`);

INSERT INTO `inventory_units` (`id`, `restaurant_id`, `name`, `abbreviation`) VALUES
(1, 1, 'Kilogram', 'kg'),
(2, 1, 'Gram', 'g'),
(3, 1, 'Liter', 'L'),
(4, 1, 'Milliliter', 'mL'),
(5, 1, 'Piece', 'pcs'),
(6, 1, 'Packet', 'pkt'),
(7, 1, 'Carton', 'ctn')
ON DUPLICATE KEY UPDATE `abbreviation`=VALUES(`abbreviation`);

INSERT INTO `suppliers` (`id`, `restaurant_id`, `company_name`, `contact_person`, `phone`, `email`, `vat_pan`, `status`) VALUES
(1, 1, 'Himalayan Fresh Poultry Suppliers', 'Manoj Dangol', '+977 9801234567', 'poultry@himalayanfresh.com', '601234567', 'active'),
(2, 1, 'Valley Organic Vegetables Co.', 'Rita Maharjan', '+977 9807654321', 'sales@valleyveg.np', '602345678', 'active'),
(3, 1, 'Highland Dairy Products Pvt. Ltd.', 'Deepak Shrestha', '+977 9851098765', 'orders@highlanddairy.com', '603456789', 'active')
ON DUPLICATE KEY UPDATE `company_name`=VALUES(`company_name`);

INSERT INTO `inventory_items` (`id`, `restaurant_id`, `barcode`, `name`, `category_id`, `supplier_id`, `unit_id`, `current_stock`, `minimum_stock`, `purchase_cost`, `storage_location`, `status`) VALUES
(1, 1, 'INV-CKN-001', 'Fresh Boneless Chicken Breast', 1, 1, 1, 24.500, 8.000, 360.00, 'Walk-in Freezer A', 'active'),
(2, 1, 'INV-RCE-001', 'Premium Aged Basmati Rice', 4, 2, 1, 65.000, 20.000, 140.00, 'Dry Pantry Shelf 2', 'active'),
(3, 1, 'INV-COF-001', 'Arabica Dark Roast Coffee Beans', 5, 3, 1, 14.200, 5.000, 1200.00, 'Barista Station', 'active'),
(4, 1, 'INV-MLK-001', 'Fresh Pasteurized Full Cream Milk', 3, 3, 3, 32.000, 10.000, 95.00, 'Kitchen Chiller 1', 'active'),
(5, 1, 'INV-MOZ-001', 'Artisanal Mozzarella Cheese Block', 3, 3, 1, 12.800, 4.000, 920.00, 'Pizza Prep Chiller', 'active'),
(6, 1, 'INV-FLR-001', 'Italian Type 00 Pizza Flour', 4, 2, 1, 48.000, 15.000, 110.00, 'Pantry Bay 1', 'active')
ON DUPLICATE KEY UPDATE `current_stock`=VALUES(`current_stock`);

-- Recipe for Royal Chicken Biryani
INSERT INTO `recipes` (`id`, `restaurant_id`, `menu_item_id`, `name`, `yield_qty`, `status`) VALUES
(1, 1, 1, 'Standard Royal Chicken Biryani Portion', 1.00, 'active'),
(2, 1, 2, 'Double Shot Cappuccino Standard Serving', 1.00, 'active')
ON DUPLICATE KEY UPDATE `name`=VALUES(`name`);

INSERT INTO `recipe_items` (`id`, `restaurant_id`, `recipe_id`, `inventory_item_id`, `quantity`, `unit_id`) VALUES
(1, 1, 1, 1, 0.220, 1), -- 220g Chicken
(2, 1, 1, 2, 0.180, 1), -- 180g Basmati Rice
(3, 1, 2, 3, 0.018, 1), -- 18g Coffee Beans
(4, 1, 2, 4, 0.220, 3)  -- 220mL Milk
ON DUPLICATE KEY UPDATE `quantity`=VALUES(`quantity`);

-- ---------------------------------------------------------------------
-- 12. HR, Employees & Shift Rosters
-- ---------------------------------------------------------------------

INSERT INTO `employees` (`id`, `restaurant_id`, `user_id`, `emp_code`, `employee_code`, `full_name`, `email`, `phone`, `department`, `designation`, `base_salary`, `is_active`) VALUES
(1, 1, 6, 'EMP-001', 'EMP-001', 'Chef Bikram Gurung', 'kitchen@example.com', '+977 9841001122', 'Kitchen', 'Head Chef', 45000.00, 1),
(2, 1, 5, 'EMP-002', 'EMP-002', 'Sunita Shrestha', 'cashier@example.com', '+977 9841003344', 'Front of House', 'Head Cashier', 28000.00, 1),
(3, 1, 7, 'EMP-003', 'EMP-003', 'Pooja Karki', 'waiter@example.com', '+977 9841005566', 'Service', 'Lead Waiter', 22000.00, 1),
(4, 1, 4, 'EMP-004', 'EMP-004', 'Aakash Thapa', 'manager@example.com', '+977 9841007788', 'Management', 'Floor Manager', 38000.00, 1)
ON DUPLICATE KEY UPDATE `base_salary`=VALUES(`base_salary`);

INSERT INTO `shift_templates` (`id`, `restaurant_id`, `shift_name`, `start_time`, `end_time`, `break_duration_mins`, `grace_period_mins`, `overtime_threshold_mins`) VALUES
(1, 1, 'Morning Shift', '08:00:00', '16:00:00', 60, 15, 480),
(2, 1, 'Evening Shift', '16:00:00', '23:00:00', 60, 15, 420),
(3, 1, 'All Day Operations', '09:00:00', '21:00:00', 90, 15, 600)
ON DUPLICATE KEY UPDATE `shift_name`=VALUES(`shift_name`);

INSERT INTO `restaurant_hr_settings` (`id`, `restaurant_id`, `standard_hours_per_day`, `break_duration_mins`, `grace_period_mins`, `overtime_threshold_mins`, `overtime_hourly_rate_multiplier`, `payroll_currency`) VALUES
(1, 1, 8.00, 60, 15, 480, 1.50, 'NPR')
ON DUPLICATE KEY UPDATE `standard_hours_per_day`=VALUES(`standard_hours_per_day`);

-- ---------------------------------------------------------------------
-- 13. Tenant Settings & Configurations
-- ---------------------------------------------------------------------

INSERT INTO `restaurant_settings` (`id`, `restaurant_id`, `logo_url`, `currency`, `timezone`, `tax_enabled`, `tax_name`, `tax_percentage`, `service_charge_enabled`, `service_charge_type`, `service_charge_amount`, `discount_max_percent`, `receipt_paper_size`, `order_prefix`, `kds_enabled`, `qr_ordering_enabled`, `loyalty_enabled`) VALUES
(1, 1, 'assets/images/branding/restaurant-logo.svg', 'NPR', 'Asia/Kathmandu', 1, 'VAT', 13.00, 1, 'percent', 10.00, 20.00, '80mm', 'ORD-', 1, 1, 1)
ON DUPLICATE KEY UPDATE `currency`=VALUES(`currency`), `tax_percentage`=VALUES(`tax_percentage`);

INSERT INTO `payment_settings` (`id`, `restaurant_id`, `restaurant_name`, `payment_note`, `tax_enabled`, `tax_percentage`, `vat_mode`, `service_charge_enabled`, `service_charge_type`, `service_charge_amount`, `address`, `phone`, `email`, `pan_vat`, `currency`, `currency_symbol`, `currency_position`) VALUES
(1, 1, 'Himalayan Gourmet & Cafe', 'Scan QR on table or present cash/card at the counter', 1, 13.00, 'exclusive', 1, 'percent', 10.00, 'Durbar Marg, Kathmandu, Nepal', '+977 1 4234567', 'contact@himalayangourmet.com', '109283746', 'NPR', 'Rs.', 'left')
ON DUPLICATE KEY UPDATE `restaurant_name`=VALUES(`restaurant_name`);

INSERT INTO `payment_gateways` (`id`, `restaurant_id`, `name`, `merchant_code`, `public_key`, `secret_key`, `environment`, `status`) VALUES
(1, 1, 'esewa', 'EPAYTEST', 'test_public_esewa', '8gBmUzWo2x0=', 'sandbox', 'enabled'),
(2, 1, 'khalti', 'test_merchant_khalti', 'test_public_key_khalti', 'test_secret_key_khalti', 'sandbox', 'enabled'),
(3, 1, 'fonepay', 'TEST_FONEPAY', 'test_public_fonepay', 'test_secret_fonepay', 'sandbox', 'enabled')
ON DUPLICATE KEY UPDATE `status`=VALUES(`status`);

INSERT INTO `restaurant_loyalty_settings` (`id`, `restaurant_id`, `is_enabled`, `earning_points`, `earn_spend_amount`, `point_value`, `min_redemption_points`, `max_redemption_points`, `max_discount_percent`) VALUES
(1, 1, 1, 1, 100.00, 1.00, 10, 500, 20.00)
ON DUPLICATE KEY UPDATE `is_enabled`=VALUES(`is_enabled`);

INSERT INTO `landing_page_settings` (`id`, `restaurant_id`, `brand_name`, `brand_logo`, `hero_title`, `hero_subtitle`, `about_title`, `about_text`, `contact_phone`, `contact_email`, `location_address`, `opening_hours`, `kds_password`) VALUES
(1, 1, 'Himalayan Gourmet & Cafe', '☕', 'Artisanal Flavors & Modern Himalayan Dining', 'Experience handcrafted culinary perfection, freshly brewed organic espresso, and seamless digital table ordering.', 'Our Culinary Journey', 'Rooted in authentic Himalayan spices and modern gastronomy, our passionate chefs craft unforgettable dining moments.', '+977 1 4234567', 'info@himalayangourmet.com', 'Durbar Marg, Kathmandu, Nepal', 'Mon - Sun: 7:30 AM - 10:30 PM', 'kitchen123')
ON DUPLICATE KEY UPDATE `brand_name`=VALUES(`brand_name`);

SET FOREIGN_KEY_CHECKS = 1;
