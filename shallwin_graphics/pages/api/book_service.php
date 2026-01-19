<?php
// API endpoint for booking service
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!Auth::is_logged_in()) {
        Helpers::json_response(['success' => false, 'message' => 'Please login first'], 401);
    }
    
    $service_id = $_POST['service_id'] ?? 0;
    $quantity = $_POST['quantity'] ?? 0;
    $product_size = $_POST['product_size'] ?? '';
    $notes = $_POST['notes'] ?? '';
    
    if ($service_id && $quantity > 0) {
        $service = Database::fetch_one("SELECT * FROM services WHERE id = $service_id");
        if (!$service) {
            Helpers::json_response(['success' => false, 'message' => 'Service not found'], 404);
        }
        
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
        
        Helpers::json_response(['success' => true, 'message' => 'Order placed successfully', 'order_number' => $order_number], 200);
    } else {
        Helpers::json_response(['success' => false, 'message' => 'Invalid service or quantity'], 400);
    }
}

Helpers::json_response(['success' => false, 'message' => 'Invalid request'], 400);
?>
