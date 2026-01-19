<?php
Auth::require_admin();
$page_title = 'Add Service';

$error = '';
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $description = $_POST['description'] ?? '';
    $base_price = $_POST['base_price'] ?? 0;
    $turnaround_days = $_POST['turnaround_days'] ?? 3;
    
    if ($name && $base_price > 0) {
        Database::insert('services', [
            'name' => $name,
            'description' => $description,
            'base_price' => $base_price,
            'turnaround_days' => $turnaround_days,
            'is_active' => 1
        ]);
        $success = true;
        $error = 'Service added successfully!';
    } else {
        $error = 'Please fill in all required fields';
    }
}

ob_start();
?>

<div class="container py-5">
    <h1 class="mb-4">Add New Service</h1>
    
    <?php if ($error): ?>
    <div class="alert alert-<?php echo $success ? 'success' : 'danger'; ?>"><?php echo $error; ?></div>
    <?php endif; ?>
    
    <?php if (!$success): ?>
    <form method="POST" class="col-md-6">
        <div class="form-group">
            <label>Service Name *</label>
            <input type="text" name="name" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Description</label>
            <textarea name="description" class="form-control" rows="4"></textarea>
        </div>
        <div class="form-group">
            <label>Base Price *</label>
            <input type="number" name="base_price" class="form-control" step="0.01" required>
        </div>
        <div class="form-group">
            <label>Turnaround Days</label>
            <input type="number" name="turnaround_days" class="form-control" value="3">
        </div>
        <button type="submit" class="btn btn-success">Add Service</button>
        <a href="/shallwin_graphics/admin/services" class="btn btn-secondary">Back</a>
    </form>
    <?php endif; ?>
</div>

<?php
$content = ob_get_clean();
include APP_ROOT . '/templates/layout.php';
?>
