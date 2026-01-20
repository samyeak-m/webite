<?php
if ($product == 'Product') {
    $producturl = "insertProduct";
    $editproducturl = "updateProduct";
    $fetchProductsurl = "fetchProducts";
    $productFilterStyle = "";
    $premiumFilterStyle = "display: none;";
} elseif ($product == 'PremiumProduct') {
    $producturl = "insertPremiumProduct";
    $fetchProductsurl = "fetchPremiumProducts";
    $editproducturl = "updatePremiumProduct";
    $productFilterStyle = "display: none;";
    $premiumFilterStyle = "";
}
$AdminController = new AdminController();
$fetchcategories = $AdminController->encrypt('fetchCategories');
$fetchProductsurl = $AdminController->encrypt($fetchProductsurl);
$insertProductsurl = $AdminController->encrypt($producturl);
$editProductsurl = $AdminController->encrypt($editproducturl);
$deleteSelectedProductsUrl = $AdminController->encrypt($product == 'PremiumProduct' ? 'deletePremiumProduct' : 'deleteProduct');
$fetchProductsbyidurl = $AdminController->encrypt('fetchProductById');

?>
<div id="uploadproduct-overlay" class="uploadproduct-overlay" style="display: none;"></div>
<section class="uploadproductpopup" id="uploadproductpopup" style="display: none;">
    <span class="uploadproduct-close" onclick="closeUploadProductModal()">&times;</span>
    <?php $AdminController->productupload($product); ?>
</section>
<div id="actionBar">
    <div class="left-actionBar">
        <button id="btn-add-product" class="add-actionBarButton"
            onclick="openProductForm('add','<?php echo $insertProductsurl ?>','<?php echo $product ?>')">
            Add Product
        </button>
        <button id="btn-edit" class="edit-actionBarButton"
            onclick="openProductForm('edit', '<?php echo $editProductsurl ?>','<?php echo $product ?>')">
            Edit
        </button>
        <button id="btn-delete" class="delete-actionBarButton" onclick="deleteSelectedProducts()">
            Delete
        </button>
    </div>

    <h1 class="p-title">Manage Products</h1>

    <div class="right-actionBar">
        <div class="filter" style="<?php echo $productFilterStyle; ?>">
        
            <input type="text" id="productsearchInput" class="managesearch"
                placeholder="Search by product name" oninput="applyFilters()">
        </div>

    </div>
</div>





<div id="productFormModal" class="modal" style="display: none;">
    <div class="modal-content">
            <span class="close" onclick="closeModal()">&times;</span>
        
        <h2 id="productFormTitle"></h2>
        
        <div id="productTableContainer"></div>
        
        <div class="product-form-actions">
            <button id="addbutton" onclick="addProductRow()">Add Row</button>
            <button id="saveproduct">Save</button>
            <button id="updateproduct" onclick="updateProduct()">Update</button>
            <button id="editproduct" onclick="editProduct()">Edit</button>
        </div>
    </div>
</div>
<script>
    const fetchProductsUrl = "<?php echo $fetchProductsurl ?>";
    const fetchCategoriesUrl = "<?php echo $fetchcategories ?>";
    const deleteSelectedProductsUrl = "<?php echo $deleteSelectedProductsUrl ?>";
    const fetchProductsbyidurl = "<?php echo $fetchProductsbyidurl ?>";

</script>
<script src="/static/js/admin/actionbar.js"></script>