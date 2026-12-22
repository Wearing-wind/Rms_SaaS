-- =====================================================================
-- RMS SaaS — Complete Production Database Schema Specification
-- Target Database: MySQL 8.0+ / MariaDB 10.3+ / phpMyAdmin Compatible
-- Collation: utf8mb4_unicode_ci
-- =====================================================================

SET FOREIGN_KEY_CHECKS = 0;
SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+05:45";

-- ---------------------------------------------------------------------
-- 1. SaaS Platform & Multi-Tenancy Core Tables
-- ---------------------------------------------------------------------

CREATE TABLE IF NOT EXISTS `restaurants` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `uuid` VARCHAR(64) NOT NULL UNIQUE,
    `restaurant_code` VARCHAR(50) NOT NULL UNIQUE,
    `restaurant_name` VARCHAR(150) NOT NULL,
    `owner_name` VARCHAR(100) NOT NULL,
    `email` VARCHAR(100) NOT NULL UNIQUE,
    `phone` VARCHAR(50) NOT NULL,
    `pan_number` VARCHAR(50) DEFAULT '',
    `address` TEXT DEFAULT NULL,
    `restaurant_type` VARCHAR(100) DEFAULT 'Casual Dining',
    `logo` VARCHAR(255) DEFAULT '',
    `status` ENUM('ACTIVE', 'SUSPENDED', 'CANCELLED', 'PENDING') DEFAULT 'ACTIVE',
    `subscription_plan_id` INT DEFAULT 1,
    `subscription_status` ENUM('ACTIVE', 'TRIAL', 'EXPIRED', 'SUSPENDED', 'CANCELLED') DEFAULT 'ACTIVE',
    `subscription_start` DATE DEFAULT NULL,
    `subscription_end` DATE DEFAULT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_rest_status` (`status`),
    INDEX `idx_rest_plan` (`subscription_plan_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `subscription_plans` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(100) NOT NULL,
    `slug` VARCHAR(100) DEFAULT NULL,
    `code` VARCHAR(50) NOT NULL UNIQUE,
    `price_monthly` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    `price_yearly` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    `max_tables` INT NOT NULL DEFAULT 10,
    `max_staff` INT NOT NULL DEFAULT 5,
    `max_menu_items` INT NOT NULL DEFAULT 100,
    `features` TEXT DEFAULT NULL,
    `features_json` TEXT DEFAULT NULL,
    `status` ENUM('active', 'inactive') DEFAULT 'active',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `subscriptions` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `restaurant_id` INT NOT NULL,
    `plan_id` INT NOT NULL,
    `status` ENUM('ACTIVE', 'TRIAL', 'EXPIRED', 'CANCELLED') DEFAULT 'ACTIVE',
    `billing_cycle` ENUM('monthly', 'yearly') DEFAULT 'monthly',
    `start_date` DATE NOT NULL,
    `end_date` DATE NOT NULL,
    `amount` DECIMAL(10,2) DEFAULT 0.00,
    `payment_method` VARCHAR(50) DEFAULT 'cash',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX `idx_sub_tenant` (`restaurant_id`),
    INDEX `idx_sub_plan` (`plan_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `restaurant_requests` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `request_code` VARCHAR(32) DEFAULT NULL,
    `restaurant_name` VARCHAR(150) NOT NULL,
    `owner_name` VARCHAR(100) NOT NULL,
    `email` VARCHAR(100) NOT NULL,
    `phone` VARCHAR(50) NOT NULL,
    `pan_number` VARCHAR(50) DEFAULT '',
    `address` TEXT DEFAULT NULL,
    `restaurant_type` VARCHAR(100) DEFAULT 'Casual Dining',
    `table_count` INT DEFAULT 10,
    `preferred_plan` VARCHAR(50) DEFAULT 'BUSINESS',
    `plan_id` INT DEFAULT 2,
    `current_system` VARCHAR(100) DEFAULT '',
    `message` TEXT DEFAULT NULL,
    `status` ENUM('PENDING', 'CONTACTED', 'CONVERTED', 'REJECTED') DEFAULT 'PENDING',
    `tenant_id` INT DEFAULT NULL,
    `rejection_reason` VARCHAR(255) DEFAULT NULL,
    `internal_notes` TEXT DEFAULT NULL,
    `ip_address` VARCHAR(45) DEFAULT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_req_status` (`status`),
    INDEX `idx_req_code` (`request_code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 2. Identity, Authentication & Sessions
-- ---------------------------------------------------------------------

CREATE TABLE IF NOT EXISTS `admin_users` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `restaurant_id` INT NULL DEFAULT NULL,
    `email` VARCHAR(255) NOT NULL UNIQUE,
    `username` VARCHAR(100) NULL DEFAULT NULL,
    `password` VARCHAR(255) NOT NULL,
    `full_name` VARCHAR(100) DEFAULT NULL,
    `role` VARCHAR(50) DEFAULT 'admin',
    `is_super_admin` TINYINT(1) DEFAULT 0,
    `force_password_change` TINYINT(1) DEFAULT 0,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_admin_tenant` (`restaurant_id`),
    INDEX `idx_admin_role` (`role`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `user_sessions` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `session_id` VARCHAR(100) NOT NULL UNIQUE,
    `user_role` VARCHAR(50) NOT NULL,
    `ip_address` VARCHAR(50) NOT NULL,
    `user_agent` VARCHAR(255) NOT NULL,
    `last_activity` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `roles` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `restaurant_id` INT NOT NULL,
    `name` VARCHAR(50) NOT NULL,
    `description` VARCHAR(255) DEFAULT NULL,
    `is_system` TINYINT(1) DEFAULT 0,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY `uq_tenant_role` (`restaurant_id`, `name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `role_permissions` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `restaurant_id` INT NOT NULL,
    `role_name` VARCHAR(50) NOT NULL,
    `permission_code` VARCHAR(100) NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY `uq_tenant_role_perm` (`restaurant_id`, `role_name`, `permission_code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 3. Menu, Catalog & Modifiers
-- ---------------------------------------------------------------------

CREATE TABLE IF NOT EXISTS `categories` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `restaurant_id` INT NOT NULL DEFAULT 1,
    `name` VARCHAR(100) NOT NULL,
    `description` VARCHAR(255) DEFAULT '',
    `parent_id` INT DEFAULT NULL,
    `icon` VARCHAR(50) DEFAULT '🍽️',
    `image` VARCHAR(255) DEFAULT '',
    `display_order` INT DEFAULT 0,
    `status` ENUM('active', 'hidden') DEFAULT 'active',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY `uq_tenant_cat` (`restaurant_id`, `name`),
    INDEX `idx_cat_tenant_status` (`restaurant_id`, `status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `kitchen_stations` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `restaurant_id` INT NOT NULL DEFAULT 1,
    `name` VARCHAR(100) NOT NULL,
    `status` ENUM('active','inactive') DEFAULT 'active',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX `idx_ks_tenant` (`restaurant_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `menu_items` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `restaurant_id` INT NOT NULL DEFAULT 1,
    `category_id` INT NOT NULL,
    `kitchen_station_id` INT DEFAULT NULL,
    `name` VARCHAR(200) NOT NULL,
    `description` TEXT DEFAULT NULL,
    `price` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    `cost_price` DECIMAL(10,2) DEFAULT 0.00,
    `sku` VARCHAR(50) DEFAULT '',
    `stock_quantity` INT DEFAULT 50,
    `min_stock_level` INT DEFAULT 10,
    `allergens` VARCHAR(255) DEFAULT '',
    `calories` INT DEFAULT 0,
    `image` VARCHAR(255) DEFAULT '',
    `status` ENUM('active', 'inactive', 'sold_out') DEFAULT 'active',
    `is_popular` TINYINT(1) DEFAULT 0,
    `preparation_time` INT DEFAULT 15,
    `dietary_type` ENUM('veg', 'non-veg') DEFAULT 'veg',
    `addons` TEXT DEFAULT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_item_tenant` (`restaurant_id`, `status`),
    INDEX `idx_cat_status` (`category_id`, `status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `menu_addons` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `restaurant_id` INT NOT NULL DEFAULT 1,
    `name` VARCHAR(150) NOT NULL,
    `price` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    `status` ENUM('active', 'inactive') DEFAULT 'active',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY `uq_tenant_addon` (`restaurant_id`, `name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `modifier_groups` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `restaurant_id` INT NOT NULL DEFAULT 1,
    `name` VARCHAR(100) NOT NULL,
    `selection_type` ENUM('single','multiple') DEFAULT 'single',
    `is_required` TINYINT(1) DEFAULT 0,
    `min_selections` INT DEFAULT 0,
    `max_selections` INT DEFAULT 1,
    `status` ENUM('active','inactive') DEFAULT 'active',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX `idx_mg_tenant` (`restaurant_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `modifiers` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `restaurant_id` INT NOT NULL DEFAULT 1,
    `group_id` INT NOT NULL,
    `name` VARCHAR(100) NOT NULL,
    `price` DECIMAL(10,2) DEFAULT 0.00,
    `inventory_item_id` INT DEFAULT NULL,
    `status` ENUM('active','inactive') DEFAULT 'active',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX `idx_mod_tenant` (`restaurant_id`),
    INDEX `idx_mod_group` (`group_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 4. Floor Layout, Tables & Dining Sessions
-- ---------------------------------------------------------------------

CREATE TABLE IF NOT EXISTS `tables` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `restaurant_id` INT NOT NULL DEFAULT 1,
    `table_number` VARCHAR(50) NOT NULL,
    `qr_code` VARCHAR(255) DEFAULT '',
    `qr_token` VARCHAR(64) DEFAULT NULL,
    `zone` VARCHAR(50) DEFAULT 'Ground Floor',
    `capacity` INT DEFAULT 4,
    `status` ENUM('vacant', 'occupied', 'reserved', 'cleaning', 'disabled', 'waiting_bill', 'AVAILABLE') DEFAULT 'vacant',
    `assigned_waiter` VARCHAR(100) DEFAULT 'Unassigned',
    `reserved_by` VARCHAR(100) DEFAULT '',
    `guest_count` INT DEFAULT 0,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY `uq_tenant_table` (`restaurant_id`, `table_number`),
    INDEX `idx_table_qr` (`qr_token`),
    INDEX `idx_table_status` (`restaurant_id`, `status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `dining_sessions` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `restaurant_id` INT NOT NULL DEFAULT 1,
    `session_token` VARCHAR(64) NOT NULL UNIQUE,
    `table_number` VARCHAR(50) NOT NULL,
    `customer_name` VARCHAR(100) DEFAULT 'Guest',
    `status` ENUM('active', 'payment_pending', 'closed') DEFAULT 'active',
    `running_total` DECIMAL(10,2) DEFAULT 0.00,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_session_table_status` (`restaurant_id`, `table_number`, `status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `waiter_calls` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `restaurant_id` INT NOT NULL DEFAULT 1,
    `table_number` VARCHAR(50) NOT NULL,
    `status` ENUM('pending', 'served') DEFAULT 'pending',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX `idx_waiter_pending` (`restaurant_id`, `status`, `table_number`, `created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 5. Orders, Lifecycle & Bill Operations
-- ---------------------------------------------------------------------

CREATE TABLE IF NOT EXISTS `orders` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `restaurant_id` INT NOT NULL DEFAULT 1,
    `table_number` VARCHAR(50) NOT NULL,
    `customer_name` VARCHAR(100) DEFAULT NULL,
    `customer_id` INT DEFAULT NULL,
    `notes` TEXT DEFAULT NULL,
    `status` ENUM('new', 'confirmed', 'preparing', 'ready', 'served', 'completed', 'cancelled', 'refund_requested', 'refunded', 'paid') DEFAULT 'new',
    `total_amount` DECIMAL(10,2) DEFAULT 0.00,
    `subtotal` DECIMAL(10,2) DEFAULT 0.00,
    `tax_amount` DECIMAL(10,2) DEFAULT 0.00,
    `service_charge_amount` DECIMAL(10,2) DEFAULT 0.00,
    `discount_amount` DECIMAL(10,2) DEFAULT 0.00,
    `loyalty_discount` DECIMAL(10,2) DEFAULT 0.00,
    `ncr_amount` DECIMAL(10,2) DEFAULT 0.00,
    `payment_status` ENUM('pending', 'paid') DEFAULT 'pending',
    `payment_method` VARCHAR(50) DEFAULT 'pending',
    `dining_session_id` INT DEFAULT NULL,
    `batch_number` INT DEFAULT 1,
    `idempotency_key` VARCHAR(64) UNIQUE DEFAULT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_order_tenant` (`restaurant_id`, `status`),
    INDEX `idx_order_table` (`restaurant_id`, `table_number`),
    INDEX `idx_order_created` (`created_at`),
    INDEX `idx_orders_status_pay` (`restaurant_id`, `status`, `payment_status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `order_items` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `restaurant_id` INT NOT NULL DEFAULT 1,
    `order_id` INT NOT NULL,
    `menu_item_id` INT NOT NULL,
    `item_name` VARCHAR(200) DEFAULT '',
    `quantity` INT NOT NULL DEFAULT 1,
    `price` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    `notes` TEXT DEFAULT NULL,
    `status` ENUM('pending', 'cooking', 'ready', 'served', 'cancelled') DEFAULT 'pending',
    `is_ncr` TINYINT(1) DEFAULT 0,
    `ncr_amount` DECIMAL(10,2) DEFAULT 0.00,
    `ncr_reason` VARCHAR(255) DEFAULT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX `idx_order_item_link` (`order_id`, `menu_item_id`),
    INDEX `idx_oi_tenant` (`restaurant_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `order_item_modifiers` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `restaurant_id` INT NOT NULL DEFAULT 1,
    `order_item_id` INT NOT NULL,
    `modifier_id` INT NOT NULL,
    `modifier_name` VARCHAR(100) NOT NULL,
    `unit_price` DECIMAL(10,2) DEFAULT 0.00,
    `quantity` INT DEFAULT 1,
    INDEX `idx_oim_tenant` (`restaurant_id`),
    INDEX `idx_oim_item` (`order_item_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `order_splits` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `restaurant_id` INT NOT NULL DEFAULT 1,
    `order_id` INT NOT NULL,
    `split_type` ENUM('equal','item','percent') NOT NULL,
    `customer_label` VARCHAR(100) DEFAULT 'Customer 1',
    `amount` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    `payment_method` VARCHAR(50) DEFAULT 'cash',
    `payment_status` ENUM('pending','paid') DEFAULT 'pending',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX `idx_os_tenant` (`restaurant_id`),
    INDEX `idx_os_order` (`order_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `order_merges` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `restaurant_id` INT NOT NULL DEFAULT 1,
    `source_order_id` INT NOT NULL,
    `target_order_id` INT NOT NULL,
    `merged_by` VARCHAR(100) NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX `idx_om_tenant` (`restaurant_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `table_transfers` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `restaurant_id` INT NOT NULL DEFAULT 1,
    `order_id` INT NOT NULL,
    `from_table_number` VARCHAR(50) NOT NULL,
    `to_table_number` VARCHAR(50) NOT NULL,
    `transferred_by` VARCHAR(100) NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX `idx_tt_tenant` (`restaurant_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `order_voids` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `restaurant_id` INT NOT NULL DEFAULT 1,
    `order_id` INT NOT NULL,
    `order_item_id` INT DEFAULT NULL,
    `reason` VARCHAR(255) NOT NULL,
    `amount` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    `voided_by` VARCHAR(100) NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX `idx_ov_tenant` (`restaurant_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `order_refunds` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `restaurant_id` INT NOT NULL DEFAULT 1,
    `order_id` INT NOT NULL,
    `refund_type` ENUM('full','partial') NOT NULL,
    `amount` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    `payment_method` VARCHAR(50) DEFAULT 'cash',
    `reason` VARCHAR(255) NOT NULL,
    `refunded_by` VARCHAR(100) NOT NULL,
    `reference_id` VARCHAR(100) DEFAULT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX `idx_orf_tenant` (`restaurant_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 6. Customers, CRM & Loyalty Program
-- ---------------------------------------------------------------------

CREATE TABLE IF NOT EXISTS `customers` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `restaurant_id` INT NOT NULL DEFAULT 1,
    `name` VARCHAR(100) NOT NULL,
    `phone` VARCHAR(50) NOT NULL,
    `email` VARCHAR(100) DEFAULT NULL,
    `address` TEXT DEFAULT NULL,
    `notes` TEXT DEFAULT NULL,
    `total_visits` INT DEFAULT 0,
    `total_spent` DECIMAL(10,2) DEFAULT 0.00,
    `loyalty_points` INT DEFAULT 0,
    `lifetime_points_earned` INT DEFAULT 0,
    `lifetime_points_redeemed` INT DEFAULT 0,
    `tier` ENUM('Bronze','Silver','Gold','Platinum') DEFAULT 'Bronze',
    `last_visit_at` DATETIME DEFAULT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY `uq_tenant_customer_phone` (`restaurant_id`, `phone`),
    INDEX `idx_cust_tenant` (`restaurant_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `loyalty_transactions` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `restaurant_id` INT NOT NULL DEFAULT 1,
    `customer_id` INT NOT NULL,
    `order_id` INT DEFAULT NULL,
    `type` ENUM('earn','redeem','expire','adjustment') NOT NULL,
    `points` INT NOT NULL,
    `amount_equivalent` DECIMAL(10,2) DEFAULT 0.00,
    `notes` VARCHAR(255) DEFAULT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX `idx_loy_tenant` (`restaurant_id`, `customer_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `restaurant_loyalty_settings` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `restaurant_id` INT NOT NULL UNIQUE,
    `is_enabled` TINYINT(1) DEFAULT 1,
    `earning_points` INT DEFAULT 1,
    `earn_spend_amount` DECIMAL(10,2) DEFAULT 100.00,
    `point_value` DECIMAL(10,2) DEFAULT 1.00,
    `min_redemption_points` INT DEFAULT 10,
    `max_redemption_points` INT DEFAULT 500,
    `max_discount_percent` DECIMAL(5,2) DEFAULT 20.00,
    `min_bill_amount` DECIMAL(10,2) DEFAULT 0.00,
    `expiration_enabled` TINYINT(1) DEFAULT 0,
    `expiration_days` INT DEFAULT 365,
    `earning_basis` VARCHAR(50) DEFAULT 'subtotal_after_discounts',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 7. Payments, Gateways & Settings
-- ---------------------------------------------------------------------

CREATE TABLE IF NOT EXISTS `restaurant_settings` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `restaurant_id` INT NOT NULL UNIQUE,
    `logo_url` VARCHAR(255) DEFAULT NULL,
    `address` TEXT DEFAULT NULL,
    `phone` VARCHAR(50) DEFAULT NULL,
    `email` VARCHAR(100) DEFAULT NULL,
    `pan_vat_number` VARCHAR(50) DEFAULT NULL,
    `currency` VARCHAR(10) DEFAULT 'NPR',
    `timezone` VARCHAR(50) DEFAULT 'Asia/Kathmandu',
    `tax_enabled` TINYINT(1) DEFAULT 1,
    `tax_name` VARCHAR(50) DEFAULT 'VAT',
    `tax_percentage` DECIMAL(5,2) DEFAULT 13.00,
    `service_charge_enabled` TINYINT(1) DEFAULT 1,
    `service_charge_type` ENUM('percent','fixed') DEFAULT 'percent',
    `service_charge_amount` DECIMAL(10,2) DEFAULT 10.00,
    `discount_max_percent` DECIMAL(5,2) DEFAULT 20.00,
    `discount_require_permission` TINYINT(1) DEFAULT 1,
    `receipt_footer_msg` TEXT DEFAULT NULL,
    `receipt_paper_size` ENUM('58mm','80mm') DEFAULT '80mm',
    `order_prefix` VARCHAR(10) DEFAULT 'ORD-',
    `order_starting_number` INT DEFAULT 1001,
    `kds_enabled` TINYINT(1) DEFAULT 1,
    `kds_auto_refresh_sec` INT DEFAULT 2,
    `kds_prep_time_mins` INT DEFAULT 15,
    `kds_delayed_threshold_mins` INT DEFAULT 15,
    `qr_ordering_enabled` TINYINT(1) DEFAULT 1,
    `qr_min_order_amount` DECIMAL(10,2) DEFAULT 0.00,
    `qr_instructions` TEXT DEFAULT NULL,
    `qr_opening_time` TIME DEFAULT '08:00:00',
    `qr_closing_time` TIME DEFAULT '22:00:00',
    `loyalty_enabled` TINYINT(1) DEFAULT 1,
    `loyalty_spend_per_point` DECIMAL(10,2) DEFAULT 100.00,
    `loyalty_redemption_rate` DECIMAL(10,2) DEFAULT 1.00,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `payment_settings` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `restaurant_id` INT NOT NULL DEFAULT 1,
    `restaurant_name` VARCHAR(200) DEFAULT 'QR Restaurant',
    `payment_note` VARCHAR(500) DEFAULT NULL,
    `qr_code_image` VARCHAR(255) DEFAULT '',
    `logo` VARCHAR(255) DEFAULT '',
    `tax_enabled` TINYINT(1) DEFAULT 1,
    `tax_percentage` DECIMAL(5,2) DEFAULT 13.00,
    `vat_mode` ENUM('exclusive', 'inclusive') DEFAULT 'exclusive',
    `service_charge_enabled` TINYINT(1) DEFAULT 1,
    `service_charge_type` ENUM('percent', 'fixed') DEFAULT 'percent',
    `service_charge_amount` DECIMAL(10,2) DEFAULT 10.00,
    `address` VARCHAR(255) DEFAULT '',
    `phone` VARCHAR(50) DEFAULT '',
    `email` VARCHAR(100) DEFAULT '',
    `pan_vat` VARCHAR(50) DEFAULT '',
    `currency` VARCHAR(10) DEFAULT 'NPR',
    `currency_symbol` VARCHAR(10) DEFAULT 'Rs.',
    `currency_position` ENUM('left', 'right') DEFAULT 'left',
    `timezone` VARCHAR(64) DEFAULT 'Asia/Kathmandu',
    `is_active` TINYINT(1) DEFAULT 1,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_ps_tenant` (`restaurant_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `payment_gateways` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `restaurant_id` INT NOT NULL DEFAULT 1,
    `name` VARCHAR(50) NOT NULL,
    `merchant_code` VARCHAR(100) DEFAULT '',
    `public_key` VARCHAR(255) DEFAULT '',
    `secret_key` VARCHAR(255) DEFAULT '',
    `environment` ENUM('sandbox', 'production') DEFAULT 'sandbox',
    `status` ENUM('enabled', 'disabled') DEFAULT 'enabled',
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY `uq_tenant_gateway` (`restaurant_id`, `name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `payment_transactions` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `restaurant_id` INT NOT NULL DEFAULT 1,
    `shift_id` INT DEFAULT NULL,
    `transaction_id` VARCHAR(100) NOT NULL UNIQUE,
    `order_id` INT NOT NULL,
    `gateway_name` VARCHAR(50) NOT NULL,
    `amount` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    `status` ENUM('pending', 'paid', 'failed', 'refunded') DEFAULT 'pending',
    `reference_id` VARCHAR(100) DEFAULT '',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX `idx_pt_tenant` (`restaurant_id`, `status`),
    INDEX `idx_pt_order` (`order_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 8. Registers, Shifts & Cash Float Reconciliation
-- ---------------------------------------------------------------------

CREATE TABLE IF NOT EXISTS `registers` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `restaurant_id` INT NOT NULL DEFAULT 1,
    `register_name` VARCHAR(50) NOT NULL,
    `status` VARCHAR(20) DEFAULT 'active',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY `idx_tenant_register` (`restaurant_id`, `register_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `shifts` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `restaurant_id` INT NOT NULL DEFAULT 1,
    `user_id` INT DEFAULT NULL,
    `register_name` VARCHAR(50) NOT NULL DEFAULT 'Counter 01',
    `shift_name` VARCHAR(50) DEFAULT 'Main Shift',
    `staff_id` INT DEFAULT 1,
    `staff_name` VARCHAR(100) NOT NULL DEFAULT 'Cashier',
    `open_time` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `opened_at` DATETIME DEFAULT NULL,
    `close_time` TIMESTAMP NULL DEFAULT NULL,
    `closed_at` DATETIME DEFAULT NULL,
    `opening_cash` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    `closing_cash` DECIMAL(10,2) DEFAULT 0.00,
    `expected_cash` DECIMAL(10,2) DEFAULT 0.00,
    `closing_cash_expected` DECIMAL(10,2) DEFAULT 0.00,
    `closing_cash_actual` DECIMAL(10,2) DEFAULT 0.00,
    `cash_sales` DECIMAL(10,2) DEFAULT 0.00,
    `card_sales` DECIMAL(10,2) DEFAULT 0.00,
    `digital_sales` DECIMAL(10,2) DEFAULT 0.00,
    `qr_sales` DECIMAL(10,2) DEFAULT 0.00,
    `total_sales` DECIMAL(10,2) DEFAULT 0.00,
    `total_refunds` DECIMAL(10,2) DEFAULT 0.00,
    `cash_refunds` DECIMAL(10,2) DEFAULT 0.00,
    `cash_in` DECIMAL(10,2) DEFAULT 0.00,
    `cash_out` DECIMAL(10,2) DEFAULT 0.00,
    `total_ncr` DECIMAL(10,2) DEFAULT 0.00,
    `variance` DECIMAL(10,2) DEFAULT 0.00,
    `status` ENUM('open', 'closed') DEFAULT 'open',
    `denominations_json` TEXT DEFAULT NULL,
    `notes` TEXT DEFAULT NULL,
    `closed_by` VARCHAR(100) DEFAULT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX `idx_shift_status` (`restaurant_id`, `status`),
    INDEX `idx_shift_register` (`restaurant_id`, `register_name`, `status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `register_cash_movements` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `restaurant_id` INT NOT NULL DEFAULT 1,
    `shift_id` INT NOT NULL,
    `type` ENUM('cash_in', 'cash_out') NOT NULL,
    `amount` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    `reason` VARCHAR(255) NOT NULL,
    `expense_id` INT DEFAULT NULL,
    `user_id` INT NOT NULL DEFAULT 1,
    `user_name` VARCHAR(100) NOT NULL DEFAULT 'Admin',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX `idx_movement_shift` (`restaurant_id`, `shift_id`),
    INDEX `idx_movement_type` (`type`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 9. Reservations & Operating Expenses
-- ---------------------------------------------------------------------

CREATE TABLE IF NOT EXISTS `reservations` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `restaurant_id` INT NOT NULL DEFAULT 1,
    `customer_id` INT DEFAULT NULL,
    `customer_name` VARCHAR(100) NOT NULL,
    `customer_phone` VARCHAR(30) NOT NULL,
    `customer_email` VARCHAR(100) DEFAULT '',
    `reservation_date` DATE NOT NULL,
    `reservation_time` TIME NOT NULL,
    `guest_count` INT DEFAULT 2,
    `table_id` INT DEFAULT NULL,
    `table_number` VARCHAR(50) DEFAULT '',
    `status` ENUM('pending', 'confirmed', 'seated', 'completed', 'cancelled', 'no_show') DEFAULT 'confirmed',
    `notes` TEXT DEFAULT NULL,
    `created_by` VARCHAR(100) DEFAULT 'system',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX `idx_res_date` (`restaurant_id`, `reservation_date`, `status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `expenses` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `restaurant_id` INT NOT NULL DEFAULT 1,
    `category` VARCHAR(100) NOT NULL DEFAULT 'General',
    `category_name` VARCHAR(100) NOT NULL DEFAULT 'General',
    `title` VARCHAR(200) NOT NULL DEFAULT 'Expense',
    `description` TEXT DEFAULT NULL,
    `amount` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    `expense_date` DATE NOT NULL,
    `vendor` VARCHAR(150) DEFAULT '',
    `reference_no` VARCHAR(100) DEFAULT '',
    `payment_method` VARCHAR(50) DEFAULT 'cash',
    `notes` TEXT DEFAULT NULL,
    `created_by` VARCHAR(100) DEFAULT 'Admin',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX `idx_exp_tenant_date` (`restaurant_id`, `expense_date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 10. HR, Employees, Shifts, Attendance & Payroll
-- ---------------------------------------------------------------------

CREATE TABLE IF NOT EXISTS `employees` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `restaurant_id` INT NOT NULL DEFAULT 1,
    `user_id` INT DEFAULT NULL,
    `emp_code` VARCHAR(30) NOT NULL,
    `employee_code` VARCHAR(30) DEFAULT '',
    `full_name` VARCHAR(100) NOT NULL,
    `profile_photo` VARCHAR(255) DEFAULT '',
    `email` VARCHAR(100) DEFAULT '',
    `phone` VARCHAR(30) DEFAULT '',
    `address` VARCHAR(255) DEFAULT '',
    `date_of_birth` DATE DEFAULT NULL,
    `gender` VARCHAR(20) DEFAULT '',
    `department` VARCHAR(50) DEFAULT 'Operations',
    `designation` VARCHAR(50) DEFAULT 'Staff',
    `joining_date` DATE DEFAULT NULL,
    `employment_type` VARCHAR(30) DEFAULT 'Full Time',
    `employment_status` VARCHAR(30) DEFAULT 'Active',
    `base_salary` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    `bank_info` TEXT DEFAULT NULL,
    `emergency_contact` VARCHAR(255) DEFAULT '',
    `notes` TEXT DEFAULT NULL,
    `is_active` TINYINT(1) DEFAULT 1,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_tenant_emp` (`restaurant_id`, `emp_code`),
    INDEX `idx_emp_code` (`restaurant_id`, `employee_code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `shift_templates` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `restaurant_id` INT NOT NULL DEFAULT 1,
    `shift_name` VARCHAR(50) NOT NULL,
    `start_time` TIME NOT NULL,
    `end_time` TIME NOT NULL,
    `break_duration_mins` INT DEFAULT 60,
    `grace_period_mins` INT DEFAULT 15,
    `overtime_threshold_mins` INT DEFAULT 480,
    `status` VARCHAR(20) DEFAULT 'Active',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX `idx_tenant_shift` (`restaurant_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `employee_shifts` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `restaurant_id` INT NOT NULL DEFAULT 1,
    `employee_id` INT NOT NULL,
    `shift_template_id` INT NOT NULL,
    `assigned_date` DATE NOT NULL,
    `assigned_by` INT DEFAULT NULL,
    `notes` VARCHAR(255) DEFAULT '',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY `idx_emp_shift_date` (`restaurant_id`, `employee_id`, `assigned_date`),
    INDEX `idx_assigned_date` (`assigned_date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `employee_attendance` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `restaurant_id` INT NOT NULL DEFAULT 1,
    `employee_id` INT NOT NULL,
    `attendance_date` DATE NOT NULL,
    `clock_in` DATETIME DEFAULT NULL,
    `clock_out` DATETIME DEFAULT NULL,
    `break_mins` INT DEFAULT 0,
    `worked_hours` DECIMAL(5,2) DEFAULT 0.00,
    `overtime_hours` DECIMAL(5,2) DEFAULT 0.00,
    `late_mins` INT DEFAULT 0,
    `early_departure_mins` INT DEFAULT 0,
    `status` VARCHAR(30) DEFAULT 'Present',
    `notes` VARCHAR(255) DEFAULT '',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY `idx_emp_att_date` (`restaurant_id`, `employee_id`, `attendance_date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `restaurant_hr_settings` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `restaurant_id` INT NOT NULL UNIQUE,
    `standard_hours_per_day` DECIMAL(4,2) DEFAULT 8.00,
    `break_duration_mins` INT DEFAULT 60,
    `grace_period_mins` INT DEFAULT 15,
    `overtime_threshold_mins` INT DEFAULT 480,
    `overtime_hourly_rate_multiplier` DECIMAL(4,2) DEFAULT 1.50,
    `late_deduction_rate_per_min` DECIMAL(8,2) DEFAULT 0.00,
    `payroll_currency` VARCHAR(10) DEFAULT 'NPR',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `salary_history` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `restaurant_id` INT NOT NULL DEFAULT 1,
    `employee_id` INT NOT NULL,
    `base_salary` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    `effective_date` DATE NOT NULL,
    `reason` VARCHAR(255) DEFAULT '',
    `changed_by` INT DEFAULT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX `idx_tenant_salary` (`restaurant_id`, `employee_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `salary_advances` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `restaurant_id` INT NOT NULL DEFAULT 1,
    `employee_id` INT NOT NULL,
    `advance_date` DATE NOT NULL,
    `amount` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    `reason` VARCHAR(255) DEFAULT '',
    `repayment_method` VARCHAR(50) DEFAULT 'Payroll Deduction',
    `repaid_amount` DECIMAL(12,2) DEFAULT 0.00,
    `status` VARCHAR(30) DEFAULT 'Pending',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX `idx_tenant_adv` (`restaurant_id`, `employee_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `payroll_periods` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `restaurant_id` INT NOT NULL DEFAULT 1,
    `period_name` VARCHAR(50) NOT NULL,
    `start_date` DATE NOT NULL,
    `end_date` DATE NOT NULL,
    `status` VARCHAR(30) DEFAULT 'Draft',
    `total_gross` DECIMAL(14,2) DEFAULT 0.00,
    `total_net` DECIMAL(14,2) DEFAULT 0.00,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_tenant_period` (`restaurant_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `payrolls` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `restaurant_id` INT NOT NULL DEFAULT 1,
    `payroll_period_id` INT NOT NULL,
    `employee_id` INT NOT NULL,
    `base_salary` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    `allowances` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    `overtime_pay` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    `bonus` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    `deductions` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    `advance_deduction` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    `gross_salary` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    `net_salary` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    `status` VARCHAR(30) DEFAULT 'Draft',
    `payment_method` VARCHAR(50) DEFAULT 'Bank Transfer',
    `payment_date` DATETIME DEFAULT NULL,
    `notes` TEXT DEFAULT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY `idx_emp_period` (`restaurant_id`, `payroll_period_id`, `employee_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `hr_audit_logs` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `restaurant_id` INT NOT NULL DEFAULT 1,
    `user_id` INT DEFAULT NULL,
    `action` VARCHAR(50) NOT NULL,
    `target_type` VARCHAR(50) NOT NULL,
    `target_id` INT DEFAULT NULL,
    `old_values` TEXT DEFAULT NULL,
    `new_values` TEXT DEFAULT NULL,
    `ip_address` VARCHAR(45) DEFAULT '',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX `idx_tenant_hr_audit` (`restaurant_id`, `action`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 11. Inventory Management & Recipe Bill of Materials
-- ---------------------------------------------------------------------

CREATE TABLE IF NOT EXISTS `inventory_categories` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `restaurant_id` INT NOT NULL DEFAULT 1,
    `name` VARCHAR(100) NOT NULL,
    `description` VARCHAR(255) DEFAULT '',
    `icon` VARCHAR(50) DEFAULT '📦',
    `display_order` INT DEFAULT 0,
    `status` ENUM('active','inactive') DEFAULT 'active',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY `uq_tenant_inv_cat` (`restaurant_id`, `name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `inventory_units` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `restaurant_id` INT NOT NULL DEFAULT 1,
    `name` VARCHAR(50) NOT NULL,
    `abbreviation` VARCHAR(10) NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY `uq_tenant_inv_unit` (`restaurant_id`, `name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `suppliers` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `restaurant_id` INT NOT NULL DEFAULT 1,
    `company_name` VARCHAR(200) NOT NULL,
    `contact_person` VARCHAR(150) DEFAULT '',
    `phone` VARCHAR(30) DEFAULT '',
    `email` VARCHAR(150) DEFAULT '',
    `address` TEXT DEFAULT NULL,
    `vat_pan` VARCHAR(50) DEFAULT '',
    `outstanding_balance` DECIMAL(12,2) DEFAULT 0.00,
    `performance_rating` DECIMAL(3,1) DEFAULT 0.0,
    `status` ENUM('active','inactive','blacklisted') DEFAULT 'active',
    `notes` TEXT DEFAULT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY `uq_tenant_supplier` (`restaurant_id`, `company_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `inventory_items` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `restaurant_id` INT NOT NULL DEFAULT 1,
    `barcode` VARCHAR(100) DEFAULT '',
    `qr_token` VARCHAR(64) DEFAULT '',
    `name` VARCHAR(200) NOT NULL,
    `category_id` INT DEFAULT NULL,
    `brand` VARCHAR(100) DEFAULT '',
    `supplier_id` INT DEFAULT NULL,
    `unit_id` INT DEFAULT NULL,
    `current_stock` DECIMAL(12,3) DEFAULT 0.000,
    `minimum_stock` DECIMAL(12,3) DEFAULT 0.000,
    `maximum_stock` DECIMAL(12,3) DEFAULT 0.000,
    `purchase_cost` DECIMAL(12,2) DEFAULT 0.00,
    `average_cost` DECIMAL(12,2) DEFAULT 0.00,
    `storage_location` VARCHAR(100) DEFAULT '',
    `batch_number` VARCHAR(100) DEFAULT '',
    `expiry_date` DATE DEFAULT NULL,
    `status` ENUM('active','inactive','discontinued') DEFAULT 'active',
    `notes` TEXT DEFAULT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_item_tenant` (`restaurant_id`, `status`),
    INDEX `idx_inv_cat` (`category_id`),
    INDEX `idx_inv_supp` (`supplier_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `purchase_orders` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `restaurant_id` INT NOT NULL DEFAULT 1,
    `po_number` VARCHAR(50) NOT NULL,
    `supplier_id` INT NOT NULL,
    `status` ENUM('draft','approved','ordered','partial','received','cancelled','completed') DEFAULT 'draft',
    `subtotal` DECIMAL(12,2) DEFAULT 0.00,
    `tax_amount` DECIMAL(12,2) DEFAULT 0.00,
    `discount_amount` DECIMAL(12,2) DEFAULT 0.00,
    `total_amount` DECIMAL(12,2) DEFAULT 0.00,
    `attachments` TEXT DEFAULT NULL,
    `notes` TEXT DEFAULT NULL,
    `created_by` VARCHAR(100) DEFAULT 'admin',
    `approved_by` VARCHAR(100) DEFAULT '',
    `order_date` DATE DEFAULT NULL,
    `expected_date` DATE DEFAULT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY `uq_tenant_po` (`restaurant_id`, `po_number`),
    INDEX `idx_po_supplier` (`supplier_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `purchase_order_items` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `restaurant_id` INT NOT NULL DEFAULT 1,
    `po_id` INT NOT NULL,
    `inventory_item_id` INT NOT NULL,
    `quantity` DECIMAL(12,3) NOT NULL DEFAULT 0.000,
    `unit_cost` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    `total_cost` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    `received_qty` DECIMAL(12,3) DEFAULT 0.000,
    `rejected_qty` DECIMAL(12,3) DEFAULT 0.000,
    INDEX `idx_poi_po` (`po_id`),
    INDEX `idx_poi_item` (`inventory_item_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `goods_receipts` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `restaurant_id` INT NOT NULL DEFAULT 1,
    `po_id` INT DEFAULT NULL,
    `supplier_id` INT DEFAULT NULL,
    `inventory_item_id` INT NOT NULL,
    `received_qty` DECIMAL(12,3) NOT NULL DEFAULT 0.000,
    `rejected_qty` DECIMAL(12,3) DEFAULT 0.000,
    `damaged_qty` DECIMAL(12,3) DEFAULT 0.000,
    `unit_cost` DECIMAL(12,2) DEFAULT 0.00,
    `batch_number` VARCHAR(100) DEFAULT '',
    `expiry_date` DATE DEFAULT NULL,
    `invoice_number` VARCHAR(100) DEFAULT '',
    `received_by` VARCHAR(100) DEFAULT 'admin',
    `received_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `notes` TEXT DEFAULT NULL,
    INDEX `idx_gr_tenant` (`restaurant_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `inventory_transactions` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `restaurant_id` INT NOT NULL DEFAULT 1,
    `inventory_item_id` INT NOT NULL,
    `type` ENUM('purchase','consumption','waste','adjustment','transfer','return','damage','manual') NOT NULL,
    `quantity` DECIMAL(12,3) NOT NULL,
    `direction` ENUM('in','out') NOT NULL,
    `reference_type` VARCHAR(50) DEFAULT '',
    `reference_id` INT DEFAULT NULL,
    `stock_before` DECIMAL(12,3) DEFAULT 0.000,
    `stock_after` DECIMAL(12,3) DEFAULT 0.000,
    `unit_cost` DECIMAL(12,2) DEFAULT 0.00,
    `notes` TEXT DEFAULT NULL,
    `created_by` VARCHAR(100) DEFAULT 'system',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX `idx_it_item` (`inventory_item_id`),
    INDEX `idx_it_tenant` (`restaurant_id`, `created_at`),
    INDEX `idx_it_ref` (`reference_type`, `reference_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `recipes` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `restaurant_id` INT NOT NULL DEFAULT 1,
    `menu_item_id` INT NOT NULL,
    `name` VARCHAR(200) DEFAULT '',
    `yield_qty` DECIMAL(10,2) DEFAULT 1.00,
    `notes` TEXT DEFAULT NULL,
    `status` ENUM('active','inactive') DEFAULT 'active',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_recipe_menu` (`menu_item_id`),
    INDEX `idx_recipe_tenant` (`restaurant_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `recipe_items` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `restaurant_id` INT NOT NULL DEFAULT 1,
    `recipe_id` INT NOT NULL,
    `inventory_item_id` INT NOT NULL,
    `quantity` DECIMAL(12,3) NOT NULL DEFAULT 0.000,
    `unit_id` INT DEFAULT NULL,
    `notes` VARCHAR(255) DEFAULT '',
    INDEX `idx_ri_recipe` (`recipe_id`),
    INDEX `idx_ri_item` (`inventory_item_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `inventory_waste` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `restaurant_id` INT NOT NULL DEFAULT 1,
    `inventory_item_id` INT NOT NULL,
    `quantity` DECIMAL(12,3) NOT NULL,
    `reason` ENUM('kitchen_waste','expired','customer_return','damaged','spoilage','other') DEFAULT 'kitchen_waste',
    `unit_cost` DECIMAL(12,2) DEFAULT 0.00,
    `total_cost` DECIMAL(12,2) DEFAULT 0.00,
    `reported_by` VARCHAR(100) DEFAULT 'admin',
    `approved_by` VARCHAR(100) DEFAULT '',
    `approval_status` ENUM('pending','approved','rejected') DEFAULT 'pending',
    `notes` TEXT DEFAULT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX `idx_waste_tenant` (`restaurant_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `stock_audits` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `restaurant_id` INT NOT NULL DEFAULT 1,
    `inventory_item_id` INT NOT NULL,
    `system_qty` DECIMAL(12,3) NOT NULL DEFAULT 0.000,
    `physical_qty` DECIMAL(12,3) NOT NULL DEFAULT 0.000,
    `variance` DECIMAL(12,3) NOT NULL DEFAULT 0.000,
    `adjustment_made` TINYINT(1) DEFAULT 0,
    `audited_by` VARCHAR(100) DEFAULT 'admin',
    `approved_by` VARCHAR(100) DEFAULT '',
    `notes` TEXT DEFAULT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX `idx_audit_tenant` (`restaurant_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `inventory_alerts` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `restaurant_id` INT NOT NULL DEFAULT 1,
    `inventory_item_id` INT NOT NULL,
    `alert_type` ENUM('low_stock','out_of_stock','near_expiry','expired','overstock') NOT NULL,
    `message` VARCHAR(500) DEFAULT '',
    `is_read` TINYINT(1) DEFAULT 0,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX `idx_alert_tenant` (`restaurant_id`, `is_read`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 12. Asset Management System
-- ---------------------------------------------------------------------

CREATE TABLE IF NOT EXISTS `asset_categories` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `restaurant_id` INT NOT NULL DEFAULT 1,
    `name` VARCHAR(100) NOT NULL,
    `description` VARCHAR(255) DEFAULT '',
    `icon` VARCHAR(50) DEFAULT '🏗️',
    `depreciation_method` ENUM('straight_line','declining_balance','none') DEFAULT 'straight_line',
    `default_useful_life` INT DEFAULT 60,
    `depreciation_rate` DECIMAL(5,2) DEFAULT 0.00,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY `uq_tenant_asset_cat` (`restaurant_id`, `name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `assets` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `restaurant_id` INT NOT NULL DEFAULT 1,
    `asset_code` VARCHAR(50) NOT NULL,
    `qr_token` VARCHAR(64) DEFAULT '',
    `barcode` VARCHAR(100) DEFAULT '',
    `name` VARCHAR(200) NOT NULL,
    `category_id` INT DEFAULT NULL,
    `brand` VARCHAR(100) DEFAULT '',
    `model` VARCHAR(100) DEFAULT '',
    `serial_number` VARCHAR(100) DEFAULT '',
    `purchase_date` DATE DEFAULT NULL,
    `purchase_cost` DECIMAL(12,2) DEFAULT 0.00,
    `supplier_id` INT DEFAULT NULL,
    `warranty_expiry` DATE DEFAULT NULL,
    `assigned_branch` VARCHAR(100) DEFAULT 'Main',
    `assigned_location` VARCHAR(100) DEFAULT '',
    `assigned_employee` VARCHAR(100) DEFAULT '',
    `condition` ENUM('excellent','good','fair','poor','damaged') DEFAULT 'good',
    `status` ENUM('available','in_use','maintenance','repair','retired','disposed','lost') DEFAULT 'available',
    `useful_life_months` INT DEFAULT 60,
    `residual_value` DECIMAL(12,2) DEFAULT 0.00,
    `current_value` DECIMAL(12,2) DEFAULT 0.00,
    `notes` TEXT DEFAULT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY `uq_tenant_asset` (`restaurant_id`, `asset_code`),
    INDEX `idx_asset_status` (`restaurant_id`, `status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `asset_maintenance` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `restaurant_id` INT NOT NULL DEFAULT 1,
    `asset_id` INT NOT NULL,
    `type` ENUM('preventive','corrective','emergency') DEFAULT 'preventive',
    `description` TEXT DEFAULT NULL,
    `technician` VARCHAR(150) DEFAULT '',
    `cost` DECIMAL(12,2) DEFAULT 0.00,
    `parts_used` TEXT DEFAULT NULL,
    `service_date` DATE NOT NULL,
    `next_service_date` DATE DEFAULT NULL,
    `status` ENUM('scheduled','in_progress','completed','cancelled') DEFAULT 'scheduled',
    `notes` TEXT DEFAULT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX `idx_maint_tenant` (`restaurant_id`, `service_date`),
    INDEX `idx_maint_asset` (`asset_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `asset_transfers` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `restaurant_id` INT NOT NULL DEFAULT 1,
    `asset_id` INT NOT NULL,
    `from_location` VARCHAR(100) DEFAULT '',
    `to_location` VARCHAR(100) DEFAULT '',
    `from_employee` VARCHAR(100) DEFAULT '',
    `to_employee` VARCHAR(100) DEFAULT '',
    `transfer_date` DATE NOT NULL,
    `reason` TEXT DEFAULT NULL,
    `transferred_by` VARCHAR(100) DEFAULT 'admin',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX `idx_transfer_tenant` (`restaurant_id`),
    INDEX `idx_transfer_asset` (`asset_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `asset_depreciation` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `restaurant_id` INT NOT NULL DEFAULT 1,
    `asset_id` INT NOT NULL,
    `period_date` DATE NOT NULL,
    `method` ENUM('straight_line','declining_balance') DEFAULT 'straight_line',
    `depreciation_amount` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    `accumulated_depreciation` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    `book_value` DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX `idx_dep_tenant` (`restaurant_id`),
    INDEX `idx_dep_asset` (`asset_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `asset_logs` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `restaurant_id` INT NOT NULL DEFAULT 1,
    `asset_id` INT NOT NULL,
    `event_type` VARCHAR(50) NOT NULL,
    `description` TEXT DEFAULT NULL,
    `changed_by` VARCHAR(100) DEFAULT 'admin',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX `idx_al_tenant` (`restaurant_id`),
    INDEX `idx_al_asset` (`asset_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `asset_warranties` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `restaurant_id` INT NOT NULL DEFAULT 1,
    `asset_id` INT NOT NULL,
    `provider_name` VARCHAR(150) DEFAULT '',
    `policy_number` VARCHAR(100) DEFAULT '',
    `start_date` DATE DEFAULT NULL,
    `expiry_date` DATE NOT NULL,
    `coverage_details` TEXT DEFAULT NULL,
    `claim_status` ENUM('active','claim_pending','repaired','replaced','expired') DEFAULT 'active',
    `claim_notes` TEXT DEFAULT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX `idx_warr_tenant` (`restaurant_id`),
    INDEX `idx_warr_asset` (`asset_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- 13. System, Landing Page & Security Operations
-- ---------------------------------------------------------------------

CREATE TABLE IF NOT EXISTS `landing_page_settings` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `restaurant_id` INT NOT NULL DEFAULT 1,
    `brand_name` VARCHAR(255) DEFAULT 'QR Cafe & Dining',
    `brand_logo` VARCHAR(255) DEFAULT '☕',
    `brand_logo_image` VARCHAR(255) DEFAULT '',
    `hero_badge` VARCHAR(255) DEFAULT '⭐ Gourmet Culinary Experience',
    `hero_title` VARCHAR(255) DEFAULT 'Artisanal Flavors & Modern Dining',
    `hero_subtitle` TEXT DEFAULT NULL,
    `hero_cta_primary` VARCHAR(255) DEFAULT '🍽️ View Signature Menu',
    `hero_cta_secondary` VARCHAR(255) DEFAULT '📍 Location & Hours',
    `qr_notice_text` VARCHAR(500) DEFAULT 'Dining in? Scan the QR code on your table for live ordering & waiter service!',
    `about_badge` VARCHAR(255) DEFAULT 'About Us',
    `about_title` VARCHAR(255) DEFAULT 'Our Culinary Journey',
    `about_text` TEXT DEFAULT NULL,
    `about_feature1_title` VARCHAR(255) DEFAULT '100%',
    `about_feature1_desc` VARCHAR(255) DEFAULT 'Fresh & Organic',
    `about_feature2_title` VARCHAR(255) DEFAULT 'Handcrafted',
    `about_feature2_desc` VARCHAR(255) DEFAULT 'Master Chef Curated',
    `about_feature3_title` VARCHAR(255) DEFAULT 'Fast & Seamless',
    `about_feature3_desc` VARCHAR(255) DEFAULT 'Instant Digital Ordering',
    `contact_phone` VARCHAR(255) DEFAULT '+977 9800000000',
    `contact_email` VARCHAR(255) DEFAULT 'info@qrcafe.com',
    `location_address` VARCHAR(255) DEFAULT 'Kathmandu, Nepal',
    `opening_hours` VARCHAR(255) DEFAULT 'Mon - Sun: 8:00 AM - 10:00 PM',
    `hero_image` VARCHAR(255) DEFAULT '',
    `footer_copyright` VARCHAR(255) DEFAULT '© 2026 QRMS · A Product by Sovryx Tech Pvt. Ltd. · All rights reserved.',
    `kds_password` VARCHAR(255) DEFAULT 'kitchen123',
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_lps_tenant` (`restaurant_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `rate_limits` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `rate_key` VARCHAR(191) NOT NULL,
    `window_start` INT NOT NULL,
    `hits` INT NOT NULL DEFAULT 1,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY `uq_rate_key_window` (`rate_key`, `window_start`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `audit_logs` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `restaurant_id` INT DEFAULT 1,
    `user_id` INT DEFAULT 1,
    `username` VARCHAR(100) DEFAULT 'Admin',
    `event_type` VARCHAR(50) NOT NULL,
    `description` TEXT NOT NULL,
    `ip_address` VARCHAR(50) DEFAULT '',
    `user_agent` VARCHAR(255) DEFAULT '',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX `idx_audit_tenant_event` (`restaurant_id`, `event_type`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `notifications` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `restaurant_id` INT DEFAULT 1,
    `type` VARCHAR(50) DEFAULT 'system',
    `title` VARCHAR(200) NOT NULL,
    `message` TEXT NOT NULL,
    `link` VARCHAR(255) DEFAULT NULL,
    `is_read` TINYINT(1) DEFAULT 0,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX `idx_notif_tenant` (`restaurant_id`, `is_read`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `schema_migrations` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `migration_name` VARCHAR(255) NOT NULL UNIQUE,
    `executed_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;
