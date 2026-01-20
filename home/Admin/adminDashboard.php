<link rel="stylesheet" href="/static/css/admin/adminDashboard/dashboard.css">
<link rel="stylesheet" href="/static/css/admin/adminDashboard/admindashboard.css">


<?php
$AdminController = new AdminController();
$AdminController->adminHeader();
$fetchProducts = $AdminController->encrypt('fetchProducts');
$fetchclienturl = $AdminController->encrypt('fetchClient');

?>
<div class="dashboardpage-intro">       
<h1>Dashboard</h1>

    <div class="stats-grid">
    <div class="stat-card" id="regular-product-btn">
        <h2>Regular Product</h2>
        <p id="product-count"><?= $stats['Product'] ?></p>
    </div>
    
    <div class="stat-card" id="total-user-btn">
        <h2>Total Client</h2>
        <p id="total-count"><?= $stats['Client'] ?></p>
    </div>
    </div>
</div> 
<div class="dashboarddata-container">

<table class="data-table" id="regular-product-table" style="display:none;">
    <thead>
        <tr>
            <th class="col-num">S.n</th>
            <th class="col-image">Image</th>
            <th class="col-name">Name</th>
            <th class="colh-description">Description</th>
        </tr>
    </thead>
    <tbody id="product-table-body">
    </tbody>
</table>

<table class="data-table" id="user-table" style=" display:none;">
    <thead>
        <tr>
            <th class="col-num">S.n</th>
            <th class="col-name">Image</th>
            <th class="col-status">Name</th>
        </tr>
    </thead>
    <tbody id="user-table-body">

    </tbody>
</table>
<script>
    const fetchProductsUrl = "<?= $fetchProducts ?>";
    const fetchClient = "<?= $fetchclienturl ?>";

</script>
<script src="/static/js/admin/dashboard/admindashboard.js"></script>