<?php
$AdminController = new AdminController();

$fetchabouturl = $AdminController->encrypt('fetchAbout');
$insertabouturl = $AdminController->encrypt('insertAbout');
$updateabouturl = $AdminController->encrypt('updateAbout');
?>
<h2>About Settings</h2>
<div class="aboutus-container">

    <form id="aboutusForm" method="POST" enctype="multipart/form-data"
        style="display: flex; flex-direction: column; gap: 1px;">
        <div class="aboutlogo-con">
            <label for="about-logo" class="labels">About Us Image:</label>
            <div>
                <img loading="lazy" src="" alt="logo" id="about-logo-preview">
                <input type="file" id="about-logo" name="about-logo" class="input-sections product-image"
                    onchange="previewImage(event, 'about-logo-preview')" />
            </div>
        </div>
        <label for="aboutUsMessage" class="labels">About Us</label>
        <textarea name="aboutUsMessage" id="aboutUsMessage" placeholder="Write here . . ."></textarea>
        <div style="display: flex; flex-direction: row; gap: 1px;">
            <label for="company-owner-logo" class="labels">Proprieter image:</label>
            <div>
                <img loading="lazy" src="" alt="logo" id="owner-logo-preview">
                <input type="file" id="company-owner-logo" name="company-owner-logo"
                    class="input-sections product-image" onchange="previewImage(event, 'owner-logo-preview')" />
            </div>
        </div>
        <label for="proprieter-name" class="labels">Proprieter name:</label>
        <input type="text" id="proprieter-name" name="proprieter-name" class="input-sections">
        <label for="proprieterMessage" class="labels">Proprieter Message:</label>
        <textarea name="proprieterMessage" id="proprieterMessage" placeholder="Write here . . ."></textarea>
        <button type="submit" id="about-submit-button" name="submit-button" class="upload-button"
            value="Update Settings">Update about us</button>

    </form>
</div>
<script>
    const fetchAbout = "<?php echo $fetchabouturl; ?>";
    const insertAbout = "<?php echo $insertabouturl; ?>";
    const updateAbout = "<?php echo $updateabouturl; ?>";




</script>
<script src="/static/js/admin/setting/aboutus.js"></script>