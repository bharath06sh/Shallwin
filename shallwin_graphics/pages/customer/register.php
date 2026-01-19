<?php
$page_title = 'Customer Register';

$error = '';
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    
    if ($name && $email && $phone && $password && $password === $confirm_password) {
        // Check if user exists
        $conn = Database::getConnection();
        $email_escaped = $conn->real_escape_string($email);
        $existing = Database::fetch_one("SELECT id FROM users WHERE email = '$email_escaped'");
        
        if ($existing) {
            $error = 'Email already registered';
        } else {
            try {
                $hashed_password = password_hash($password, PASSWORD_BCRYPT);
                Database::insert('users', [
                    'name' => $name,
                    'email' => $email,
                    'phone' => $phone,
                    'password' => $hashed_password
                ]);
                $success = true;
                $error = 'Registration successful! Redirecting to login...';
                echo '<script>setTimeout(function() { window.location.href = "/shallwin_graphics/customer/login"; }, 2000);</script>';
            } catch (Exception $e) {
                $error = 'Registration error: ' . $e->getMessage();
            }
        }
    } else {
        $error = 'Please fill in all fields and passwords must match';
    }
}

ob_start();
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <h1 class="mb-4 text-center">Customer Registration</h1>
            
            <?php if ($error): ?>
            <div class="alert alert-<?php echo $success ? 'success' : 'danger'; ?>"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <?php if (!$success): ?>
            <form method="POST">
                <div class="form-group">
                    <label>Full Name</label>
                    <input type="text" name="name" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Email Address</label>
                    <input type="email" name="email" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Phone Number</label>
                    <input type="tel" name="phone" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Confirm Password</label>
                    <input type="password" name="confirm_password" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-primary btn-block">Register</button>
            </form>
            
            <hr>
            <p class="text-center">Already have an account? <a href="/shallwin_graphics/customer/login">Login here</a></p>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
include APP_ROOT . '/templates/layout.php';
?>
