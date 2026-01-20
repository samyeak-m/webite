<link rel="stylesheet" href="/static/css/admin/adminDashboard/category.css">
<?php
$AdminController = new AdminController();
$AdminController->adminHeader();

$fetchcategoriesurl = $AdminController->encrypt('fetchCategories');
$insertcategoryurl = $AdminController->encrypt('insertCategory');
$deletecategoryurl = $AdminController->encrypt('deleteCategory');
?>

<div class="categoryactionBar">
  <div class="category-btn">
    <button class="add-actionBarButton" onclick="openCategoryModal('add')">Add Category</button>
    <button id="category-btn-delete" class="delete-actionBarButton">Delete</button>
  </div>
  <h1 class="cat-title">Category Dashboard</h1>
</div>
<div class="categorycontainer">


  <div class="category-list">
    <div class="table-wrapper">
      <table border="1" id="category-table">
        <thead>
          <tr>
            <th class="selectbtn">Select</th>
            <th class="category-id">Category ID</th>
            <th>Category Name</th>
          </tr>
        </thead>
        <tbody id="category-table-body">
        </tbody>
      </table>
    </div>
  </div>
</div>

<div id="category-modal" class="categorymodal">
  <div class="category-modal-content">
    <span class="close" onclick="closeCategoryModal()">&times;</span>
    <h2 id="modal-title">Add New Category</h2>

    <form id="categoryForm">
      <div id="category-fields-container">
        <div class="category-field-row">
          <input type="text" name="category_name[]" class="input-section" placeholder="Category Name">

        </div>
      </div>

      <div class="button-con">
        <button type="button" class="add-field-btn" onclick="addCategoryField()">+ Add More</button>
        <button type="submit" class="category-save-btn save-btn">Save</button>
      </div>
    </form>
  </div>
</div>
<script>
  const fetchCategori = "<?php echo $fetchcategoriesurl; ?>";
  const insertCategory = "<?php echo $insertcategoryurl; ?>";
  const deleteCategory = "<?php echo $deletecategoryurl; ?>";

</script>
<script src="/static/js/admin/dashboard/category.js"></script>