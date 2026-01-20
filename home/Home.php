<link rel="stylesheet" href="/static/css/index.css">
<?php
$controller = new Controller();
$DBController = new DBController();
$controller->header('Home');
$controller->slider();
$DBController->createTable();
?>


<section class="mdabout">
    <h1 class="animate">Who Are We</h1>
    <?php
    $controller->mdmessage();
    ?>
</section>

<div class="products" id="products">
    <h1 class="animate">Product</h1>
    <?php
    $controller->products(8);
    ?>
     <div class="btnshow">
        <a href="/allproducts" class="Pshowmore-btn">Show More</a>
    </div>
</div>

<div class="products" id="client">
    <h1 class="animate">Our Customers</h1>
    <?php
    $controller->client();
    ?>
</div>



<section class="contact_us">
    <?php
    $controller->contact();
    ?>
</section>
<?php
$controller->footer();
?>