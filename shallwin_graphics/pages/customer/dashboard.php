<?php
Auth::require_login();
$page_title = 'Customer Dashboard';

$user_id = Auth::get_user_id();
$user = Database::fetch_one("SELECT * FROM users WHERE id = $user_id");
$orders = Database::fetch_all("SELECT * FROM orders WHERE user_id = $user_id ORDER BY created_at DESC");

ob_start();
?>

<div class="container py-5">
    <h1>Welcome, <?php echo Helpers::escape($user['name']); ?>!</h1>
    
    <div class="row mt-4">
        <div class="col-md-3 mb-4">
            <div class="card">
                <div class="card-body">
                    <h5>Total Orders</h5>
                    <p class="h3"><?php echo count($orders); ?></p>
                </div>
            </div>
        </div>
    </div>
    
    <h3 class="mt-5">My Recent Orders</h3>
    <table class="table">
        <thead>
            <tr>
                <th>Order #</th>
                <th>Service</th>
                <th>Status</th>
                <th>Total</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach (array_slice($orders, 0, 5) as $order): ?>
            <tr>
                <td><?php echo Helpers::escape($order['order_number']); ?></td>
                <td><?php echo $order['product_size']; ?></td>
                <td><?php echo Helpers::get_status_badge($order['status']); ?></td>
                <td><?php echo Helpers::format_currency($order['total_price']); ?></td>
                <td><?php echo Helpers::format_date($order['created_at']); ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    
    <a href="/customer/my-orders" class="btn btn-primary">View All Orders</a>
    <a href="/customer/book-service" class="btn btn-success">Book New Service</a>
    <a href="/customer/logout" class="btn btn-danger">Logout</a>
</div>

<?php
$content = ob_get_clean();
include APP_ROOT . '/templates/layout.php';
?>
