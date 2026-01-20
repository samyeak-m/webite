<?php
$AdminController = new AdminController();

$fetchimagesliderurl = $AdminController->encrypt('fetchImageSliders');
$insertimagesliderurl = $AdminController->encrypt('insertImageSlider');
$updateimagesliderurl = $AdminController->encrypt('updateImageSlider');
$deleteimagesliderurl = $AdminController->encrypt('deleteImageSlider');
?>
<h2>Image Slider</h2>
<div class="image-slider-container">
    <div class="image-scroll-wrapper">
        <h3>Mobile Images</h3>

        <div class="slider-column mobile-column">
        </div>
        <h3>Desktop Images</h3>

        <div class="slider-column desktop-column">
        </div>
    </div>

    <div class="file-upload-container">
        <form id="slider-form" enctype="multipart/form-data" method="post">
            <label for="file-upload" class="labels">Upload New Image:</label>
            <select id="slider-type" name="slider-type" required style="margin-bottom:10px;">
                <option value="" disabled selected>Select Type</option>
                <option value="mobile">Mobile</option>
                <option value="desktop">Desktop</option>
            </select>
            <input type="file" id="file-upload" name="file[]" class="file-upload-input product-image" accept="image/*"
                multiple onchange="previewImages(event)">
            <div id="imagePreviewContainer"></div>
            <button type="submit" id="upload-button" class="upload-button" value="Update Settings">Upload Slider</button>
        </form>
    </div>
</div>
<script src="/static/js/admin/setting/slider.js"></script>

<script>
    const fetchImageSliders = "<?php echo $fetchimagesliderurl; ?>";
    const insertImageSlider = "<?php echo $insertimagesliderurl; ?>";
    const updateImageSlider = "<?php echo $updateimagesliderurl; ?>";
    const deleteImageSlider = "<?php echo $deleteimagesliderurl; ?>";
</script>