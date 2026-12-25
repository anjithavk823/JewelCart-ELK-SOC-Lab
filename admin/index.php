<?php
require '../config.php';require_admin();log_event($conn,'ADMIN_DASHBOARD_VIEW','Viewed admin dashboard');
$users=$conn->query("SELECT COUNT(*) c FROM users")->fetch_assoc()['c'];
$products=$conn->query("SELECT COUNT(*) c FROM products WHERE is_active=1")->fetch_assoc()['c'];
$orders=$conn->query("SELECT COUNT(*) c FROM orders")->fetch_assoc()['c'];
$logs=$conn->query("SELECT COUNT(*) c FROM activity_logs")->fetch_assoc()['c'];
$page_title='Admin Dashboard';require '../partials/header.php';
?>
<h1>Admin Dashboard</h1>
<div class="admin-grid"><div class="stat">Users<b><?=$users?></b></div><div class="stat">Products<b><?=$products?></b></div><div class="stat">Orders<b><?=$orders?></b></div><div class="stat">Log events<b><?=$logs?></b></div></div>
<div class="actions"><a class="btn" href="<?=BASE_URL?>/admin/products.php">Manage products</a><a class="btn secondary" href="<?=BASE_URL?>/admin/orders.php">Manage orders</a><a class="btn secondary" href="<?=BASE_URL?>/admin/logs.php">View activity logs</a></div>
<?php require '../partials/footer.php'; ?>
