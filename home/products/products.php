<link rel="stylesheet" href="/static/css/products/product.css">
<div class="product-main">
    <div class="content" id="products-container"></div>
</div>
<?php
$AdminController = new AdminController();
$Producturl = $AdminController->encrypt('fetchProducts');?>
<script>
    const fetchProduct= "<?php echo $Producturl; ?>";
    </script>
<script src="/static/js/products/product.js" data-limit="<?php echo $limit; ?>"></script>
