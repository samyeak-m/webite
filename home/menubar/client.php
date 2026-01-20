<link rel="stylesheet" href="/static/css/menubar/client.css">
<div class="client-main">
    <div class="client-content" id="client-container"></div>
</div>
<?php
$AdminController = new AdminController();
$Clienturl = $AdminController->encrypt('fetchClient');?>
<script>
    const fetchClient= "<?php echo $Clienturl; ?>";
    </script>
<script src="/static/js/client.js"></script>
