document.addEventListener('DOMContentLoaded', async function () {
    const scriptTag = document.querySelector('script[src="/static/js/premiumproducts/premiumproducts.js"]');
    const limitAttr = scriptTag.getAttribute('data-limit');
    const limit = parseInt(limitAttr, 10);

    let fullData = [];
    let displayedProducts = [];

    try {

        const response = await fetch('/app/model/dbfetch.php?function=' + fetchPremiumProduct);
        if (!response.ok) {
            throw new Error('Network response was not ok ' + response.statusText);
        }
        fullData = await response.json();
        if (limit > 0) {
            fullData = fullData.slice(0, Math.min(limit, 12));
        }
        displayedProducts = [...fullData];
        renderProducts(displayedProducts);

        const categoryFilter = document.getElementById('categoryFilter');
        if (categoryFilter) {
            populateCategoryDropdown(fullData);
        }
    } catch (error) {
        console.error('There has been a problem with your fetch operation:', error);
    }

    const searchInput = document.getElementById('productSearch');
    if (searchInput) {
        searchInput.addEventListener('input', function () {
            const searchTerm = this.value.toLowerCase();
            const filteredProducts = displayedProducts.filter(product =>
                product.pre_name.toLowerCase().includes(searchTerm)
            );
            if (filteredProducts.length === 0) {
                renderProducts(displayedProducts);
                return;
            } else {
                renderProducts(filteredProducts);
            }
        });

        searchInput.addEventListener('keydown', function (e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                searchInput.blur();
            }
        });
    }

    const categoryFilter = document.getElementById('categoryFilter');
    if (categoryFilter) {
        categoryFilter.addEventListener('change', function () {
            const selectedCategory = this.value;
            const filteredProducts = selectedCategory
                ? displayedProducts.filter(product => product.category_name === selectedCategory)
                : displayedProducts;
            renderProducts(filteredProducts);
        });
    }

    function renderProducts(products) {
        const productsContainer = document.getElementById('premiumproducts-container');
        if (!productsContainer) return;

        productsContainer.innerHTML = '';

        products.forEach(product => {
            let imageUrl = 'static/img/errorimg.png';
            try {
                const images = JSON.parse(product.pre_image);
                if (Array.isArray(images) && images.length > 0) {
                    imageUrl = images[0].replace(/\\\//g, '/');
                }
            } catch (e) {
                console.error('Error parsing image URL:', e);
            }

            const productCard = `
                <figure class="products-cardPremium" data-id="${product.pre_id}">
                    <img loading="lazy" src="${imageUrl}" alt="Software Image" onerror="this.src='static/img/errorimg.png'; this.alt='Error Logo image';">
                    <figcaption>
                        <h2 class="product-name">${product.pre_name}</h2>
                        <p class="product-description">${product.pre_description}</p>
                        <div class="actionbtn">
                            <button class="enquire-btn">Enquire</button>
                        </div>
                    </figcaption>
                </figure>
            `;
            productsContainer.insertAdjacentHTML('beforeend', productCard);
        });

        const premiumlink = document.querySelectorAll('.products-cardPremium');
        premiumlink.forEach(button => {
            button.addEventListener('click', function () {
                const productId = this.getAttribute('data-id');
                window.location.href = `/premium/singleproduct?id=${productId}`;
            });
        });
    }


    function populateCategoryDropdown(products) {
        const categorySet = new Set(products.map(product => product.category_name));
        const categorySelect = document.getElementById('categoryFilter');

        if (!categorySelect) return;

        categorySet.forEach(category => {
            const option = document.createElement('option');
            option.value = category;
            option.textContent = category;
            categorySelect.appendChild(option);
        });
    }
});
