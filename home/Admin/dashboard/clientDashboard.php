<link rel="stylesheet" href="/static/css/admin/adminDashboard/client.css">
<?php
$AdminController = new AdminController();
$AdminController->adminHeader();


$fetchclienturl = $AdminController->encrypt('fetchClient');
$insertclienturl = $AdminController->encrypt('insertClient');
$deleteclienturl = $AdminController->encrypt('deleteClient');
$updateclienturl = $AdminController->encrypt('updateClient');
?>

<div class="wholecontainer">
<div class="clientActionBar">
  <div class="client-btn">
    
    <button class="add-actionBarButton" onclick="openClientModal('add')">Add</button>

    <!-- Edit button - gets selected checkboxes -->
    <button type="button" class="edit-actionBarButton" id="client-btn-edit">Edit</button>

    <button id="client-btn-delete" class="delete-actionBarButton">Delete</button>

  </div>
  <h1 class="client-title">Client Management</h1>

  <div class="right-actionBar">
        <div class="filter">
        
            <input type="text" id="clientsearchInput" class="managesearch"
                placeholder="Search by client name" oninput="applyFilters()">
        </div>

    </div>
</div>

<div class="clientContainer">
  <div class="client-list">
    <div class="table-wrapper">
      <table id="client-table">
        <thead>
          <tr>
            <th class="selectbtn">Select</th>
            <th>Image</th>
            <th>Name</th>
            
          </tr>
        </thead>
        <tbody id="client-table-body">
         
        </tbody>
      </table>
    </div>
  </div>
</div>
</div>

<div id="client-modal" class="client-modal" style="display:none;">
  <div class="client-modal-content">
    <span class="close" onclick="closeClientModal()">&times;</span>
    <h2 id="modal-title">Add Client</h2>
<form id="clientForm" enctype="multipart/form-data" method="POST">
  <table id="client-fields-table" style="width: 100%">
    <thead class="managedata-table">
      <tr>
        <th>Name</th>
        <th>Image</th>
        <th>Delete</th>
      </tr>
    </thead>
    <tbody id="client-fields-container">
    
    </tbody>
  </table>

  <div class="product-form-actions">
    <button type="button" class="add-field-btn" id="addClientRowBtn">Add Row</button>
    <button type="submit" id="client-submit-btn" class="client-save-btn save-btn">Save</button>
  </div>
</form>
  </div>
</div>
<script>
  const fetchClient = "<?php echo $fetchclienturl; ?>";
  const insertClient = "<?php echo $insertclienturl; ?>";
  const deleteClient = "<?php echo $deleteclienturl; ?>";
  const updateClient = "<?php echo $updateclienturl; ?>";
</script>

<script src="/static/js/admin/dashboard/clientdashboard.js"></script>