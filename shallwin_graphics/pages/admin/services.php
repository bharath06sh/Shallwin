<?php
Auth::require_admin();
$page_title = 'Services';

ob_start();
?>

<div class="container-fluid py-5">
    <h1 class="mb-4">Services Management</h1>
    
    <a href="/shallwin_graphics/admin/add-service" class="btn btn-success mb-3">Add New Service</a>
    
    <table class="table table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Price</th>
                <th>Turnaround Days</th>
                <th>Active</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $services = Database::fetch_all("SELECT * FROM services ORDER BY id DESC");
            foreach ($services as $service):
            ?>
            <tr>
                <td><?php echo $service['id']; ?></td>
                <td><?php echo Helpers::escape($service['name']); ?></td>
                <td><?php echo Helpers::format_currency($service['base_price']); ?></td>
                <td><?php echo $service['turnaround_days']; ?> days</td>
                <td><?php echo $service['is_active'] ? 'Yes' : 'No'; ?></td>
                <td>
                    <a href="#" class="btn btn-sm btn-primary">Edit</a>
                    <a href="#" class="btn btn-sm btn-danger">Delete</a>
                </td>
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
