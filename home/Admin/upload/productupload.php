<link rel="stylesheet" href="/static/css/admin/upload/productupload.css">
<h2>Import Premium Product CSV & Images</h2>
<form method="post" enctype="multipart/form-data">
    <div class="file-label">CSV File:</div>
    <div class="drop-zone" id="csv-drop-zone">Drag & drop CSV here or click to select</div>
    <input type="file" name="csv_file" id="csv-file-input" accept=".csv" style="display:none;" required>

    <div class="file-label">ZIP of Images Folder:</div>
    <div class="drop-zone" id="zip-drop-zone">Drag & drop ZIP here or click to select</div>
    <input type="file" name="images_zip" id="zip-file-input" accept=".zip" style="display:none;" required>

    <button type="submit" onclick="uploadproduct('<?php echo $productupload; ?>', event)">Import</button>
</form>

<script src="/static/js/admin/upload/productupload.js"></script>