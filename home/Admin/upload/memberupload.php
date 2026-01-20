<link rel="stylesheet" href="/static/css/admin/upload/productupload.css">
<h2>Import Member CSV</h2>
<form method="post" enctype="multipart/form-data">
    <div class="file-label">CSV File:</div>
    <div class="drop-zone" id="csv-drop-zone">Drag & drop CSV here or click to select</div>
    <input type="file" name="csv_file" id="csv-file-input" accept=".csv" style="display:none;" required>

    <button type="submit" onclick="uploadMember(event)">Import</button>
</form>

<script src="/static/js/admin/upload/memberupload.js"></script>