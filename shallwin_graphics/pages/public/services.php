<?php
$page_title = 'Services';

$services = Database::fetch_all("SELECT * FROM services WHERE is_active = 1");

ob_start();
?>

<div class="container py-5">
    <h1 class="mb-4">Our Services</h1>
    
    <div class="row">
        <?php foreach ($services as $service): ?>
        <div class="col-md-4 mb-4">
            <div class="card h-100">
                <img src="<?php echo Helpers::escape($service['image_url']); ?>" class="card-img-top" alt="<?php echo Helpers::escape($service['name']); ?>">
                <div class="card-body">
                    <h5 class="card-title"><?php echo Helpers::escape($service['name']); ?></h5>
                    <p class="card-text"><?php echo Helpers::escape($service['description']); ?></p>
                    <p class="text-muted">Turnaround: <?php echo $service['turnaround_days']; ?> days</p>
                    <p class="text-primary font-weight-bold"><?php echo Helpers::format_currency($service['base_price']); ?></p>
                    <a href="/customer/book-service?service_id=<?php echo $service['id']; ?>" class="btn btn-primary">Book Now</a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<?php
$content = ob_get_clean();
include APP_ROOT . '/templates/layout.php';
?>
