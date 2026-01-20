document.addEventListener('DOMContentLoaded', async function () {
    const scriptTag = document.querySelector('script[src="/static/js/products/product.js"]');
    const limitAttr = scriptTag.getAttribute('data-limit');
    const limit = parseInt(limitAttr, 10);

    try {
        const response = await fetch('/app/model/dbfetch.php?function=' + fetchProduct);
        if (!response.ok) {
            throw new Error('Network response was not ok ' + response.statusText);
        }
        let data = await response.json();
        if (limit > 0) {
            data = data.slice(0, Math.min(limit, 3));
        }
        renderProducts(data);
    } catch (error) {
        console.error('There has been a problem with your fetch operation:', error);
    }

    function renderProducts(products) {
        const productsContainer = document.getElementById('products-container');
        productsContainer.innerHTML = '';

        products.forEach(product => {
            const productCard = `
           <figure class="products-card">
                    <a href="singleproduct?id=${product.product_id}" class="product-link">
                        <img loading="lazy" src="${product.product_image}" alt="Software Image" onerror="this.src='static/img/errorimg.png'; this.alt='Error Logo image';">
                        <figcaption class="similarproduct">
                            <h2 class="product-name">${product.product_name}</h2>
                        </figcaption>
                    </a>
                </figure>
        `;
            productsContainer.insertAdjacentHTML('beforeend', productCard);
        });
    }
});