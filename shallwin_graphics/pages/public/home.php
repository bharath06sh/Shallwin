<?php
$page_title = 'Home';

// Get featured services
$services = Database::fetch_all("SELECT * FROM services WHERE is_active = 1 LIMIT 6");

// Get ratings
$ratings = Database::fetch_all("
    SELECT r.rating, r.review_text, u.name, r.created_at
    FROM ratings r
    JOIN users u ON r.user_id = u.id
    ORDER BY r.created_at DESC
    LIMIT 5
");

ob_start();
?>

<div class="hero-section" style="background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('/static/images/banners/hero.jpg'); background-size: cover; padding: 100px 0; color: white; text-align: center;">
    <div class="container">
        <h1 class="display-4">Welcome to <?php echo BUSINESS_NAME; ?></h1>
        <p class="lead">Professional Printing & Graphic Design Services</p>
        <a href="/services" class="btn btn-primary btn-lg">View Services</a>
        <a href="/customer/book-service" class="btn btn-outline-light btn-lg">Book Now</a>
    </div>
</div>

<!-- Featured Services -->
<section class="py-5">
    <div class="container">
        <h2 class="text-center mb-5">Our Services</h2>
        <div class="row">
            <?php foreach ($services as $service): ?>
            <div class="col-md-4 mb-4">
                <div class="card">
                    <img src="<?php echo Helpers::escape($service['image_url']); ?>" class="card-img-top" alt="<?php echo Helpers::escape($service['name']); ?>">
                    <div class="card-body">
                        <h5 class="card-title"><?php echo Helpers::escape($service['name']); ?></h5>
                        <p class="card-text"><?php echo Helpers::truncate($service['description'], 100); ?></p>
                        <p class="text-primary font-weight-bold"><?php echo Helpers::format_currency($service['base_price']); ?></p>
                        <a href="/customer/book-service?service_id=<?php echo $service['id']; ?>" class="btn btn-primary">Book Now</a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Ratings Section -->
<section class="py-5 bg-light">
    <div class="container">
        <h2 class="text-center mb-5">Customer Reviews</h2>
        <div class="row">
            <?php foreach ($ratings as $rating): ?>
            <div class="col-md-4 mb-4">
                <div class="card">
                    <div class="card-body">
                        <div class="rating mb-2">
                            <?php for ($i = 0; $i < $rating['rating']; $i++): ?>
                            ⭐
                            <?php endfor; ?>
                        </div>
                        <p class="card-text">"<?php echo Helpers::escape($rating['review_text']); ?>"</p>
                        <p class="text-muted mb-0">- <?php echo Helpers::escape($rating['name']); ?></p>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Why Us Section -->
<section class="py-5">
    <div class="container">
        <h2 class="text-center mb-5">Why Choose Us?</h2>
        <div class="row">
            <div class="col-md-3 text-center">
                <h4>Fast Turnaround</h4>
                <p>Quick delivery without compromising quality</p>
            </div>
            <div class="col-md-3 text-center">
                <h4>Expert Team</h4>
                <p>Experienced professionals ready to help</p>
            </div>
            <div class="col-md-3 text-center">
                <h4>Affordable Pricing</h4>
                <p>Best rates in the industry</p>
            </div>
            <div class="col-md-3 text-center">
                <h4>Premium Quality</h4>
                <p>High-quality materials and printing</p>
            </div>
        </div>
    </div>
</section>

<?php
$content = ob_get_clean();
include APP_ROOT . '/templates/layout.php';
?>
