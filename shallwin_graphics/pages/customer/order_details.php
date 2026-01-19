<?php
Auth::require_login();
$page_title = 'Order Details';

$order_id = $_GET['id'] ?? null;
$order = $order_id ? Database::fetch_one("SELECT o.*, s.name as service_name, s.base_price FROM orders o JOIN services s ON o.service_id = s.id WHERE o.id = $order_id AND o.user_id = " . Auth::get_user_id()) : null;

if (!$order) {
    header('Location: /shallwin_graphics/customer/my-orders');
    exit;
}

ob_start();
?>

<div class="container py-5">
    <h1 class="mb-4">Order Details</h1>
    
    <div class="row">
        <div class="col-md-8">
            <div class="card mb-4">
                <div class="card-header">
                    <h5>Order <?php echo Helpers::escape($order['order_number']); ?></h5>
                </div>
                <div class="card-body">
                    <p><strong>Service:</strong> <?php echo Helpers::escape($order['service_name']); ?></p>
                    <p><strong>Quantity:</strong> <?php echo $order['quantity']; ?></p>
                    <p><strong>Size:</strong> <?php echo Helpers::escape($order['product_size']); ?></p>
                    <p><strong>Unit Price:</strong> <?php echo Helpers::format_currency($order['base_price']); ?></p>
                    <p><strong>Total Price:</strong> <?php echo Helpers::format_currency($order['total_price']); ?></p>
                    <p><strong>Notes:</strong> <?php echo Helpers::escape($order['notes']); ?></p>
                    <p><strong>Status:</strong> <?php echo Helpers::get_status_badge($order['status']); ?></p>
                    <p><strong>Ordered on:</strong> <?php echo Helpers::format_datetime($order['created_at']); ?></p>
                    <?php if ($order['delivery_date']): ?>
                    <p><strong>Delivery Date:</strong> <?php echo Helpers::format_date($order['delivery_date']); ?></p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    
    <a href="/shallwin_graphics/customer/my-orders" class="btn btn-secondary">Back to Orders</a>
</div>

<?php
$content = ob_get_clean();
include APP_ROOT . '/templates/layout.php';
?>
