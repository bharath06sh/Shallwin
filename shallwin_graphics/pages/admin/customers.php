<?php
Auth::require_admin();
$page_title = 'Customers';

$customers = Database::fetch_all("SELECT * FROM users ORDER BY created_at DESC");

ob_start();
?>

<div class="container-fluid py-5">
    <h1 class="mb-4">Customers</h1>
    
    <table class="table table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>City</th>
                <th>Joined</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($customers as $customer): ?>
            <tr>
                <td><?php echo $customer['id']; ?></td>
                <td><?php echo Helpers::escape($customer['name']); ?></td>
                <td><?php echo Helpers::escape($customer['email']); ?></td>
                <td><?php echo Helpers::escape($customer['phone']); ?></td>
                <td><?php echo Helpers::escape($customer['city']); ?></td>
                <td><?php echo Helpers::format_date($customer['created_at']); ?></td>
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
