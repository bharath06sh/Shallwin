<?php
Auth::require_login();
$page_title = 'My Orders';

$user_id = Auth::get_user_id();
$orders = Database::fetch_all("SELECT o.*, s.name as service_name FROM orders o JOIN services s ON o.service_id = s.id WHERE o.user_id = $user_id ORDER BY o.created_at DESC");

ob_start();
?>

<div class="container py-5">
    <h1 class="mb-4">My Orders</h1>
    
    <table class="table table-striped">
        <thead>
            <tr>
                <th>Order #</th>
                <th>Service</th>
                <th>Quantity</th>
                <th>Total</th>
                <th>Status</th>
                <th>Date</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($orders as $order): ?>
            <tr>
                <td><?php echo Helpers::escape($order['order_number']); ?></td>
                <td><?php echo Helpers::escape($order['service_name']); ?></td>
                <td><?php echo $order['quantity']; ?></td>
                <td><?php echo Helpers::format_currency($order['total_price']); ?></td>
                <td><?php echo Helpers::get_status_badge($order['status']); ?></td>
                <td><?php echo Helpers::format_date($order['created_at']); ?></td>
                <td>
                    <a href="/shallwin_graphics/customer/order-details?id=<?php echo $order['id']; ?>" class="btn btn-sm btn-primary">View</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    
    <?php if (empty($orders)): ?>
    <p class="text-center">No orders yet. <a href="/shallwin_graphics/customer/book-service">Book a service</a></p>
    <?php endif; ?>
</div>

<?php
$content = ob_get_clean();
include APP_ROOT . '/templates/layout.php';
?>
