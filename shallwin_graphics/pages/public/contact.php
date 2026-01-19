<?php
$page_title = 'Contact';

$success = false;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $message = $_POST['message'] ?? '';
    
    if ($name && $email && $message) {
        // Here you can add code to send email or save to database
        $success = true;
    } else {
        $error = 'Please fill in all fields';
    }
}

ob_start();
?>

<div class="container py-5">
    <h1 class="mb-4">Contact Us</h1>
    
    <div class="row">
        <div class="col-md-6">
            <h3>Get in Touch</h3>
            
            <?php if ($success): ?>
            <div class="alert alert-success">Thank you! We'll get back to you soon.</div>
            <?php endif; ?>
            
            <?php if ($error): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <form method="POST">
                <div class="form-group">
                    <label>Name</label>
                    <input type="text" name="name" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Message</label>
                    <textarea name="message" class="form-control" rows="5" required></textarea>
                </div>
                <button type="submit" class="btn btn-primary">Send Message</button>
            </form>
        </div>
        <div class="col-md-6">
            <h3>Contact Information</h3>
            <p>
                <strong>Business Name:</strong><br>
                <?php echo BUSINESS_NAME; ?>
            </p>
            <p>
                <strong>Phone:</strong><br>
                <a href="tel:<?php echo BUSINESS_PHONE; ?>"><?php echo BUSINESS_PHONE; ?></a>
            </p>
            <p>
                <strong>Email:</strong><br>
                <a href="mailto:<?php echo BUSINESS_EMAIL; ?>"><?php echo BUSINESS_EMAIL; ?></a>
            </p>
            <p>
                <strong>Location:</strong><br>
                <?php echo BUSINESS_CITY; ?>
            </p>
            <p>
                <strong>WhatsApp:</strong><br>
                <a href="https://wa.me/<?php echo str_replace(['+', '-', ' '], '', WHATSAPP_NUMBER); ?>">Chat with us</a>
            </p>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
include APP_ROOT . '/templates/layout.php';
?>
