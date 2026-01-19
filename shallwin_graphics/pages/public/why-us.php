<?php
$page_title = 'Why Us';

ob_start();
?>

<div class="container py-5">
    <h1 class="mb-4">Why Choose <?php echo BUSINESS_NAME; ?>?</h1>
    
    <div class="row">
        <div class="col-md-6 mb-4">
            <h3>✓ Fast Turnaround</h3>
            <p>We understand the importance of timely delivery. Our team works efficiently to ensure your orders are completed within the promised timeframe without compromising quality.</p>
        </div>
        <div class="col-md-6 mb-4">
            <h3>✓ Expert Team</h3>
            <p>Our experienced professionals have years of expertise in the printing and design industry, ready to bring your vision to life.</p>
        </div>
        <div class="col-md-6 mb-4">
            <h3>✓ Affordable Pricing</h3>
            <p>We offer competitive pricing without compromising on quality. Get the best value for your money with our transparent pricing structure.</p>
        </div>
        <div class="col-md-6 mb-4">
            <h3>✓ Premium Quality</h3>
            <p>We use only the highest quality materials and state-of-the-art printing technology to ensure exceptional results every time.</p>
        </div>
        <div class="col-md-6 mb-4">
            <h3>✓ Customer Support</h3>
            <p>Our dedicated customer support team is available to answer your questions and assist you throughout the ordering process.</p>
        </div>
        <div class="col-md-6 mb-4">
            <h3>✓ Customization</h3>
            <p>Every project is unique. We offer customization options to meet your specific needs and requirements.</p>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
include APP_ROOT . '/templates/layout.php';
?>
