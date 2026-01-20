<?php
    $AdminController = new AdminController();
    
$fetchcompanyurl = $AdminController->encrypt('fetchCompany');
$insertcompanyurl = $AdminController->encrypt('insertCompany');
$updatecompanyurl = $AdminController->encrypt('updateCompany');
?>
    <h2>Company Settings</h2>
<div id="companySettings-container">

<div class="companylogo-con">
    <label for="company-logo" class="labels">Company Logo:</label>
    <div>
    <img loading="lazy" src="" class="companyinfoimg" alt="logo" id="logo-preview" >
    
    <input type="file" id="company-logo" name="company-logo" class="input-sections product-image" onchange="previewImage(event, 'logo-preview')"/>
    </div>
</div> 

    <label for="company-name" class="labels">Company Name:</label>
    <input type="text" id="company-name" name="company-name" class="input-sections" value="" placeholder="Enter company name">

    <label for="contact-number" class="labels">Contact Number:</label>
    <input type="number" id="contact-number" name="contact-number" class="input-sections" value="" placeholder="Enter contact number">

    <label for="telephone-number" class="labels">Telephone Number:</label>
    <input type="number" id="Telephone-number" name="Telephone-number" class="input-sections" value="" placeholder="Enter telephone number">

    <label for="company-address" class="labels">Company Address:</label>
    <input type="text" id="company-address" name="company-address" class="input-sections" value="" placeholder="Enter company address">

    <label for="company-email" class="labels">Company E-mail:</label>
    <input type="email" id="company-email" name="company-email" class="input-sections" value="" placeholder="Enter company email">

    <label for="company-map" class="labels">Company Map:</label>
    <input type="text" id="company-map" name="company-map" class="input-sections" value="" placeholder="Enter company map link">

    <input type="submit" id="submit-button" class="upload-button" name="submit-button" value="Update Settings">
</div>
<script>
    const fetchCompany = "<?php echo $fetchcompanyurl; ?>"; 
    const insertCompany = "<?php echo $insertcompanyurl; ?>";
    const updateCompany = "<?php echo $updatecompanyurl; ?>";


  

</script>
<script src="/static/js/admin/setting/companyInfo.js"></script>
