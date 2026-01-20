<?php
$controller = new Controller();

$controller->header("Abouts");
$controller->slider();
?>

<div class="aboutus">
    <h1 class="animate">Proprietor Message</h1>
    <?php $controller->companyprofile(); ?>
</div>

<div class="aboutus-message">
    <h1 class="animate">Who Are We</h1>
    <?php $controller->mdmessage(); ?>
</div>

<?php
$controller->footer();
?>
