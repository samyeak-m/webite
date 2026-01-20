<link rel="stylesheet" href="/static/css/layout/slider.css">
<?php
$AdminController = new AdminController();
$fetchSliderimage = $AdminController->encrypt('fetchImageSliders');
?>
<div class="slideshow-container">
  <a class="prev" onclick="plusSlides(-1)">❮</a>
  <a class="next" onclick="plusSlides(1)">❯</a>

  <div class="wave wave1"></div>
  <div class="wave wave2"></div>
  <div class="wave wave3"></div>
</div>
<script>
  const fetchSliderimage = "<?php echo $fetchSliderimage ?>";
</script>
<script src="/static/js/layout/slider.js"></script>