<?php
$page_title = 'About';

ob_start();
?>

<div class="container py-5">
    <h1 class="mb-4">About <?php echo BUSINESS_NAME; ?></h1>
    
    <div class="row">
        <div class="col-md-6">
            <img src="/static/images/banners/about.jpg" class="img-fluid rounded" alt="About Us">
        </div>
        <div class="col-md-6">
            <h3>Who We Are</h3>
            <p>We are a leading printing and graphic design company dedicated to delivering high-quality products and exceptional service to our clients.</p>
            
            <h3>Our Mission</h3>
            <p>To provide professional printing and design services that exceed expectations while maintaining the highest standards of quality and customer satisfaction.</p>
            
            <h3>Our Values</h3>
            <ul>
                <li>Quality Excellence</li>
                <li>Customer Focus</li>
                <li>Innovation</li>
                <li>Integrity</li>
                <li>Professional Service</li>
            </ul>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
include APP_ROOT . '/templates/layout.php';
?>
