<link rel="stylesheet" href="/static/css/products/singleproduct.css">
<?php
$controller = new Controller();
$controller->header('Products');

$controller->productdetail($productId);

?>

<section class="similar-wrapper">
<h1 class="animate">Similar Products</h1>

    <div class="similar-con">
        <?php
        $controller->products(8);
        ?>
    </div>
</section>
<?php
$controller->footer();

?>