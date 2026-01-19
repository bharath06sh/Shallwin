<?php
Auth::require_admin();
$page_title = 'Orders';

$orders = Database::fetch_all("SELECT o.*, u.name as customer_name, s.name as service_name FROM orders o JOIN users u ON o.user_id = u.id JOIN services s ON o.service_id = s.id ORDER BY o.created_at DESC");

ob_start();
?>

<div class="container-fluid py-5">
    <h1 class="mb-4">Orders Management</h1>
    
    <table class="table table-striped">
        <thead>
            <tr>
                <th>Order #</th>
                <th>Customer</th>
                <th>Service</th>
                <th>Quantity</th>
                <th>Total</th>
                <th>Status</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($orders as $order): ?>
            <tr>
                <td><?php echo Helpers::escape($order['order_number']); ?></td>
                <td><?php echo Helpers::escape($order['customer_name']); ?></td>
                <td><?php echo Helpers::escape($order['service_name']); ?></td>
                <td><?php echo $order['quantity']; ?></td>
                <td><?php echo Helpers::format_currency($order['total_price']); ?></td>
                <td><?php echo Helpers::get_status_badge($order['status']); ?></td>
                <td><?php echo Helpers::format_date($order['created_at']); ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    
    <a href="/shallwin_graphics/admin/dashboard" class="btn btn-secondary">Back to Dashboard</a>
</div>

<?php
$content = ob_get_clean();
include APP_ROOT . '/templates/layout.php';
?>
