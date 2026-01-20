<link rel="stylesheet" href="/static/css/admin/adminDashboard/dashboard.css">
<link rel="stylesheet" href="/static/css/admin/adminDashboard/actionbar.css">

<?php
$AdminController = new AdminController();
$AdminController->adminHeader();
$fetchProducts = $AdminController->encrypt('fetchProducts');

?>
<div class="fixed">
<?php $AdminController->actionbar('Product');
?>

</div>
<div class="managedata-container">
    
    <table class="managedata-table">
        <thead class="manageproducttable-header">
            <tr>
                <th class="colh-select">Select</th>
                <th class="col-image">Image</th>
                <th class="col-name">Name</th>
                <th class="colh-description">Description</th>
            </tr>
        </thead>
        <tbody id="product-table-body">
        </tbody>
    </table>
</div>
<script>
    const fetchProductsdashboard = "<?php echo $fetchProducts ?>";
</script>
<script src="/static/js/admin/dashboard/productDashboard.js"></script>