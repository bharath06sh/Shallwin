<?php
$page_title = 'Page Not Found';

ob_start();
?>

<div class="container py-5 text-center">
    <h1 class="display-4">404</h1>
    <p class="lead">Page Not Found</p>
    <p>Sorry, the page you're looking for doesn't exist.</p>
    <a href="/" class="btn btn-primary">Go Back Home</a>
</div>

<?php
$content = ob_get_clean();
include APP_ROOT . '/templates/layout.php';
?>
