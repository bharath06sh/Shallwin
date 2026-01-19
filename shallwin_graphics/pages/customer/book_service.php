<?php
Auth::require_login();
$page_title = 'Book Service';

$service_id = $_GET['service_id'] ?? null;
$service = $service_id ? Database::fetch_one("SELECT * FROM services WHERE id = $service_id") : null;

$error = '';
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $service_id = $_POST['service_id'] ?? '';
    $quantity = $_POST['quantity'] ?? '';
    $product_size = $_POST['product_size'] ?? '';
    $notes = $_POST['notes'] ?? '';
    
    if ($service_id && $quantity) {
        $service = Database::fetch_one("SELECT * FROM services WHERE id = $service_id");
        $total_price = $service['base_price'] * $quantity;
        $order_number = 'ORD-' . date('YmdHis') . '-' . rand(1000, 9999);
        
        Database::insert('orders', [
            'order_number' => $order_number,
            'user_id' => Auth::get_user_id(),
            'service_id' => $service_id,
            'product_size' => $product_size,
            'quantity' => $quantity,
            'notes' => $notes,
            'total_price' => $total_price,
            'status' => 'pending'
        ]);
        
        $success = true;
        $error = 'Order placed successfully! Order #' . $order_number;
    } else {
        $error = 'Please fill in all required fields';
    }
}

ob_start();
?>

<div class="container py-5">
    <h1 class="mb-4">Book a Service</h1>
    
    <?php if ($error): ?>
    <div class="alert alert-<?php echo $success ? 'success' : 'danger'; ?>"><?php echo $error; ?></div>
    <?php endif; ?>
    
    <?php if (!$success): ?>
    <form method="POST" class="col-md-6">
        <div class="form-group">
            <label>Select Service *</label>
            <select name="service_id" class="form-control" required>
                <option value="">Choose a service...</option>
                <?php 
                $services = Database::fetch_all("SELECT * FROM services WHERE is_active = 1");
                foreach ($services as $s): 
                ?>
                <option value="<?php echo $s['id']; ?>" <?php echo ($service && $s['id'] == $service['id']) ? 'selected' : ''; ?>>
                    <?php echo $s['name']; ?> - <?php echo Helpers::format_currency($s['base_price']); ?>
                </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label>Product Size</label>
            <input type="text" name="product_size" class="form-control" placeholder="e.g., A4, 100x200mm">
        </div>
        <div class="form-group">
            <label>Quantity *</label>
            <input type="number" name="quantity" class="form-control" min="1" required>
        </div>
        <div class="form-group">
            <label>Additional Notes</label>
            <textarea name="notes" class="form-control" rows="4" placeholder="Any special requirements?"></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Place Order</button>
        <a href="/shallwin_graphics/services" class="btn btn-secondary">Back to Services</a>
    </form>
    <?php endif; ?>
</div>

<?php
$content = ob_get_clean();
include APP_ROOT . '/templates/layout.php';
?>
