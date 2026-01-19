<?php
Auth::require_login();
$page_title = 'Rate Service';

$order_id = $_GET['id'] ?? null;
$order = $order_id ? Database::fetch_one("SELECT * FROM orders WHERE id = $order_id AND user_id = " . Auth::get_user_id() . " AND status = 'delivered'") : null;

$error = '';
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $order) {
    $rating = $_POST['rating'] ?? 0;
    $review_text = $_POST['review_text'] ?? '';
    
    if ($rating >= 1 && $rating <= 5) {
        Database::insert('ratings', [
            'order_id' => $order_id,
            'user_id' => Auth::get_user_id(),
            'service_id' => $order['service_id'],
            'rating' => $rating,
            'review_text' => $review_text,
            'is_verified_purchase' => 1
        ]);
        $success = true;
        $error = 'Thank you for your review!';
    } else {
        $error = 'Please select a valid rating';
    }
}

ob_start();
?>

<div class="container py-5">
    <div class="col-md-6">
        <h1 class="mb-4">Rate Service</h1>
        
        <?php if ($error): ?>
        <div class="alert alert-<?php echo $success ? 'success' : 'danger'; ?>"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <?php if ($order && !$success): ?>
        <form method="POST">
            <div class="form-group">
                <label>Rating (1-5 stars) *</label>
                <select name="rating" class="form-control" required>
                    <option value="">Select rating...</option>
                    <option value="5">⭐⭐⭐⭐⭐ Excellent</option>
                    <option value="4">⭐⭐⭐⭐ Good</option>
                    <option value="3">⭐⭐⭐ Average</option>
                    <option value="2">⭐⭐ Poor</option>
                    <option value="1">⭐ Very Poor</option>
                </select>
            </div>
            <div class="form-group">
                <label>Review</label>
                <textarea name="review_text" class="form-control" rows="5" placeholder="Share your experience..."></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Submit Review</button>
        </form>
        <?php elseif (!$order): ?>
        <div class="alert alert-warning">No delivered orders found to rate.</div>
        <?php endif; ?>
    </div>
</div>

<?php
$content = ob_get_clean();
include APP_ROOT . '/templates/layout.php';
?>
