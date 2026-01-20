<link rel="stylesheet" href="/static/css/admin/adminDashboard/companySettings.css">

<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
    $AdminController = new AdminController();
    $AdminController->adminHeader();

?>


<div id="companySettings-container-main">

<?php
    $AdminController->companyInfo();
?>
<?php
    $AdminController->aboutUs();
?>
<?php
    $AdminController->slider();
?>
</div>