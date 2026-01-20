<link rel="stylesheet" href="/static/css/products/productdetail.css">

<?php
$productId = isset($_GET['id']) ? $_GET['id'] : null;
if (!$productId) {
    echo '<script> alert("Product not found!");</script>';
    exit;
}
$AdminController = new AdminController();
$Producturl = $AdminController->encrypt('fetchProductById');
?>

<div id="product-detail"></div>

<script>
    const productId = "<?php echo htmlspecialchars($productId, ENT_QUOTES, 'UTF-8'); ?>";
    const fetchUrl = "/app/model/dbfetch.php?function=<?php echo $Producturl; ?>&id=" + productId;

    fetch(fetchUrl)
        .then(response => response.json())
        .then(products => {
            if (!products.length) {
                alert("product not found");
                return;
            }
            const product = products[0];

            document.getElementById('product-detail').innerHTML = `
        <div class="single-product-container">
            <figure class="product-card">
                <div class="product-page">
                    <div class="image-gallery">
                        <div class="container">
                            <div class="main-image" id="mainImageContainer" onmousemove="moveZoom(event)"
                                onmouseover="showZoomedImage()" onmouseout="hideZoomedImage()">
                                <img loading="lazy" id="mainImage"
                                    src="${product.product_image}"
                                    alt="Main Product Image">
                            </div>
                            <div class="zoom-container" id="zoomContainer">
                                <img loading="lazy" id="zoomedImage"
                                    src="${product.product_image}"
                                    alt="Zoomed Image">
                            </div>
                        </div>
                        <div class="thumbnail-wrapper">
                            <div class="thumbnail-images" id="thumbnailContainer">
                                <img loading="lazy" src="${product.product_image}" alt="Thumbnail" class="thumb" onclick="changeToImage(this)">
                            </div>
                        </div>
                    </div>
                </div>
                <figcaption class="product-sdetail">
                    <h2 class="product-sname">${product.product_name}</h2>
                    <p class="product-sdescription">
                        ${product.product_description}
                    </p>
                    <div class="actionbtn">
                        <a class="enquire-sbtn" href="tel:+977 9841619196">Call Us</a>
                    </div>
                </figcaption>
            </figure>
        </div>
        `;
        })
        .catch(() => {
            console.err("Error fetching product details.");
        });

    function changeToImage(element) {
        var mainImage = document.getElementById('mainImage');
        var zoomedImage = document.getElementById('zoomedImage');
        mainImage.src = element.src;
        zoomedImage.src = element.src;
    }

    function showZoomedImage() {
        var zoomContainer = document.getElementById('zoomContainer');
        zoomContainer.style.opacity = '1';
        zoomContainer.style.zIndex = '3';
        zoomContainer.style.display = 'block';
    }

    function hideZoomedImage() {
        var zoomContainer = document.getElementById('zoomContainer');
        zoomContainer.style.opacity = '0';
        zoomContainer.style.zIndex = '1';
    }

    function moveZoom(event) {
        var zoomedImage = document.getElementById('zoomedImage');
        var rect = event.target.getBoundingClientRect();
        var x = event.clientX - rect.left;
        var y = event.clientY - rect.top;
        var xPercent = (x / rect.width) * 100;
        var yPercent = (y / rect.height) * 100;
        zoomedImage.style.transformOrigin = `${xPercent}% ${yPercent}%`;
        zoomedImage.style.transform = "scale(2)";
    }
</script>