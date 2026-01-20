document.addEventListener('DOMContentLoaded', () => {
    let allProducts = [];
    document.getElementById('productsearchInput').addEventListener('input', applyFilters);
    fetchAndRenderProducts();

    async function fetchAndRenderProducts() {
        const response = await fetch('/app/model/dbfetch.php?function=' + fetchProductsUrl);
        const data = await response.json();
        allProducts = data;
        renderProducts(allProducts);
    }

    function renderProducts(products) {
        const productTableBody = document.getElementById('product-table-body');
        productTableBody.innerHTML = '';

        products.forEach(product => {
            const row = document.createElement('tr');
            row.innerHTML = `
                <td class="col-select"><input type="checkbox" class="select" data-product-id="${product.product_id}"></td>
                <td class="col-image"><img src="${product.product_image}" alt="${product.product_name}" class="product-image" /></td>
                <td class="col-name">${capitalizeWords(product.product_name)}</td>
                <td class="col-description">${product.product_description}</td>
            `;
            productTableBody.appendChild(row);
        });
        const event = new CustomEvent('productsRendered', { detail: products });
        document.dispatchEvent(event);
    }

    function applyFilters() {
        const searchInput = document.getElementById('productsearchInput').value.toLowerCase();

        const filtered = allProducts.filter(product => {
            const matchesSearch = product.product_name.toLowerCase().includes(searchInput);
           
            return matchesSearch ;
        });

        renderProducts(filtered);
    }

    function capitalizeWords(str) {
    if (!str) return '';
    return str.replace(/\b\w/g, char => char.toUpperCase());
}
    


});