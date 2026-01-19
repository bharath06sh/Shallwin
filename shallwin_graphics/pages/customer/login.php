<?php
$page_title = 'Customer Login';

$error = '';
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    
    if (Auth::login($email, $password, 'customer')) {
        Helpers::redirect('/customer/dashboard');
    } else {
        $error = 'Invalid email or password';
    }
}

ob_start();
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <h1 class="mb-4 text-center">Customer Login</h1>
            
            <?php if ($error): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <form method="POST">
                <div class="form-group">
                    <label>Email Address</label>
                    <input type="email" name="email" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-primary btn-block">Login</button>
            </form>
            
            <hr>
            <p class="text-center">Don't have an account? <a href="/customer/register">Register here</a></p>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
include APP_ROOT . '/templates/layout.php';
?>
