<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . ' - ' : ''; echo BUSINESS_NAME; ?></title>
    <link rel="stylesheet" href="/static/css/style.css">
    <link rel="stylesheet" href="/static/css/admin.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="/"><?php echo BUSINESS_NAME; ?></a>
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ml-auto">
                    <li class="nav-item"><a class="nav-link" href="/home">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="/about">About</a></li>
                    <li class="nav-item"><a class="nav-link" href="/services">Services</a></li>
                    <li class="nav-item"><a class="nav-link" href="/portfolio">Portfolio</a></li>
                    <li class="nav-item"><a class="nav-link" href="/contact">Contact</a></li>
                    <?php if (Auth::is_logged_in()): ?>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-toggle="dropdown">
                                <?php echo Auth::get_user_name(); ?>
                            </a>
                            <div class="dropdown-menu" aria-labelledby="userDropdown">
                                <?php if ($_SESSION['type'] === 'admin'): ?>
                                    <a class="dropdown-item" href="/admin/dashboard">Admin Dashboard</a>
                                    <a class="dropdown-item" href="/admin/logout">Logout</a>
                                <?php else: ?>
                                    <a class="dropdown-item" href="/customer/dashboard">My Dashboard</a>
                                    <a class="dropdown-item" href="/customer/my-orders">My Orders</a>
                                    <a class="dropdown-item" href="/customer/logout">Logout</a>
                                <?php endif; ?>
                            </div>
                        </li>
                    <?php else: ?>
                        <li class="nav-item"><a class="nav-link" href="/customer/login">Login</a></li>
                        <li class="nav-item"><a class="nav-link" href="/customer/register">Register</a></li>
                        <li class="nav-item"><a class="nav-link" href="/admin/login">Admin</a></li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main>
        <?php echo $content ?? ''; ?>
    </main>

    <!-- Footer -->
    <footer class="bg-dark text-white mt-5 py-4">
        <div class="container">
            <div class="row">
                <div class="col-md-4">
                    <h5><?php echo BUSINESS_NAME; ?></h5>
                    <p><?php echo BUSINESS_CITY; ?></p>
                </div>
                <div class="col-md-4">
                    <h5>Contact</h5>
                    <p>Phone: <?php echo BUSINESS_PHONE; ?></p>
                    <p>Email: <?php echo BUSINESS_EMAIL; ?></p>
                </div>
                <div class="col-md-4">
                    <h5>Follow Us</h5>
                    <p><a href="#" class="text-white">Facebook</a> | <a href="#" class="text-white">Instagram</a></p>
                </div>
            </div>
            <hr>
            <p class="text-center mb-0">&copy; 2026 <?php echo BUSINESS_NAME; ?>. All rights reserved.</p>
        </div>
    </footer>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/js/bootstrap.min.js"></script>
    <script src="/static/js/main.js"></script>
</body>
</html>
