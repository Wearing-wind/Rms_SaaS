<?php
// admin/logout.php - Tenant & Support Impersonation Logout Controller
require_once __DIR__ . '/../config.php';

Auth::startSession();

if (isset($_GET['exit_impersonation']) && !empty($_SESSION['impersonating_superadmin'])) {
    $saId = isset($_SESSION['sa_original_admin_id']) ? (int)$_SESSION['sa_original_admin_id'] : 0;
    $saEmail = $_SESSION['sa_original_email'] ?? '';
    $saRole = $_SESSION['sa_original_role'] ?? 'SUPER_ADMIN';
    $saFullName = $_SESSION['sa_original_full_name'] ?? 'Super Admin';
    $saRestaurantId = isset($_SESSION['sa_original_restaurant_id'])
        ? (int)$_SESSION['sa_original_restaurant_id']
        : (isset($_SESSION['sa_restaurant_id']) ? (int)$_SESSION['sa_restaurant_id'] : 1);

    if ($saId <= 0) {
        Auth::logout();
        header('Location: ../super-admin/login.php');
        exit;
    }

    // Rotate the session ID in place so a fresh session cookie is issued.
    // (Auth::logout() + startSession() reuses the old session ID, so the
    // browser keeps the deleted cookie and the next request loses the session.)
    Auth::regenerateSession();

    $_SESSION = [];
    $_SESSION['admin_id'] = $saId;
    $_SESSION['user_id'] = $saId;
    $_SESSION['admin_logged_in'] = true;
    $_SESSION['is_super_admin'] = true;
    $_SESSION['role'] = $saRole;
    $_SESSION['email'] = $saEmail;
    $_SESSION['admin_email'] = $saEmail;
    $_SESSION['full_name'] = $saFullName;
    $_SESSION['restaurant_id'] = $saRestaurantId;
    $_SESSION['sa_restaurant_id'] = $saRestaurantId;

    Security::logAudit("SUPER_ADMIN_EXIT_IMPERSONATION", "Super Admin ({$saEmail}) exited impersonation session via logout");

    header('Location: ../super-admin/restaurants.php');
    exit;
}

Auth::logout();
header('Location: login.php');
exit;
