<?php
$page_title = 'Portfolio';

ob_start();
?>

<div class="container py-5">
    <h1 class="mb-4">Our Portfolio</h1>
    
    <div class="row">
        <?php 
        // Display portfolio images
        $portfolio_dir = dirname(dirname(__DIR__)) . '/static/images/portfolio';
        if (is_dir($portfolio_dir)):
            $files = array_diff(scandir($portfolio_dir), ['.', '..']);
            foreach ($files as $file):
                if (in_array(strtolower(pathinfo($file, PATHINFO_EXTENSION)), ['jpg', 'png', 'jpeg', 'gif'])):
        ?>
        <div class="col-md-3 mb-4">
            <img src="/static/images/portfolio/<?php echo $file; ?>" class="img-fluid rounded" alt="Portfolio">
        </div>
        <?php 
                endif;
            endforeach;
        endif;
        ?>
    </div>
</div>

<?php
$content = ob_get_clean();
include APP_ROOT . '/templates/layout.php';
?>
