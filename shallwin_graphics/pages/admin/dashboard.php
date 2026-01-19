<?php
Auth::require_admin();
$page_title = 'Admin Dashboard';

$total_orders = Database::fetch_one("SELECT COUNT(*) as count FROM orders")['count'];
$total_customers = Database::fetch_one("SELECT COUNT(*) as count FROM users")['count'];
$total_revenue = Database::fetch_one("SELECT SUM(total_price) as total FROM orders WHERE status = 'delivered'")['total'] ?? 0;
$pending_orders = Database::fetch_one("SELECT COUNT(*) as count FROM orders WHERE status = 'pending'")['count'];

ob_start();
?>

<div class="container-fluid py-5">
    <h1>Admin Dashboard</h1>
    
    <div class="row mt-4">
        <div class="col-md-3 mb-4">
            <div class="card">
                <div class="card-body">
                    <h5>Total Orders</h5>
                    <p class="h3"><?php echo $total_orders; ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-4">
            <div class="card">
                <div class="card-body">
                    <h5>Total Customers</h5>
                    <p class="h3"><?php echo $total_customers; ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-4">
            <div class="card">
                <div class="card-body">
                    <h5>Total Revenue</h5>
                    <p class="h3"><?php echo Helpers::format_currency($total_revenue); ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-4">
            <div class="card">
                <div class="card-body">
                    <h5>Pending Orders</h5>
                    <p class="h3"><?php echo $pending_orders; ?></p>
                </div>
            </div>
        </div>
    </div>
    
    <div class="mt-5">
        <a href="/admin/orders" class="btn btn-primary">View Orders</a>
        <a href="/admin/customers" class="btn btn-primary">View Customers</a>
        <a href="/admin/services" class="btn btn-primary">View Services</a>
        <a href="/admin/logout" class="btn btn-danger">Logout</a>
    </div>
</div>

<?php
$content = ob_get_clean();
include APP_ROOT . '/templates/layout.php';
?>
