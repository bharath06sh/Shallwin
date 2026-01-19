<?php
Auth::require_admin();
$page_title = 'Ratings';

$ratings = Database::fetch_all("SELECT r.*, u.name as customer_name, s.name as service_name FROM ratings r JOIN users u ON r.user_id = u.id JOIN services s ON r.service_id = s.id ORDER BY r.created_at DESC");

ob_start();
?>

<div class="container-fluid py-5">
    <h1 class="mb-4">Customer Ratings & Reviews</h1>
    
    <table class="table table-striped">
        <thead>
            <tr>
                <th>Customer</th>
                <th>Service</th>
                <th>Rating</th>
                <th>Review</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($ratings as $rating): ?>
            <tr>
                <td><?php echo Helpers::escape($rating['customer_name']); ?></td>
                <td><?php echo Helpers::escape($rating['service_name']); ?></td>
                <td>
                    <?php for ($i = 0; $i < $rating['rating']; $i++): ?>
                    ⭐
                    <?php endfor; ?>
                </td>
                <td><?php echo Helpers::truncate($rating['review_text'], 100); ?></td>
                <td><?php echo Helpers::format_date($rating['created_at']); ?></td>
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
