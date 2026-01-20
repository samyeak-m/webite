function previewImage(event) {
    const input = event.target;
    const previewContainer = input.closest('td').querySelector('.image-preview-container');
    previewContainer.innerHTML = '';

    const files = input.files;
    if (files && files.length > 0) {
        Array.from(files).forEach(file => {
            const reader = new FileReader();
            reader.onload = function (e) {
                const img = document.createElement('img');
                img.src = e.target.result;
                img.alt = file.name;
                img.style.maxWidth = '100px';
                img.style.maxHeight = '100px';
                img.style.margin = '5px';
                previewContainer.appendChild(img);
            };
            reader.readAsDataURL(file);
        });
    }
}

function uploadProductForm() {
    let overlay = document.getElementById('uploadproduct-overlay');
    if (!overlay) {
        overlay = document.createElement('div');
        overlay.id = 'uploadproduct-overlay';
        overlay.className = 'uploadproduct-overlay';
        document.body.appendChild(overlay);
        overlay.addEventListener('click', closeUploadProductModal);
    }
    overlay.style.display = 'block';

    const popup = document.getElementById('uploadproductpopup');
    popup.style.display = 'block';
    popup.classList.add('uploadproduct-modal');
}

function closeUploadProductModal() {
    document.getElementById('uploadproductpopup').style.display = 'none';
    document.getElementById('uploadproduct-overlay').style.display = 'none';
}

let renderedProducts = [];
let renderedPremiumProducts = [];

document.addEventListener('premiumProductsRendered', (event) => {
    renderedPremiumProducts = event.detail;
});

document.addEventListener('productsRendered', (event) => {
    renderedProducts = event.detail;
});

function openProductForm(mode, url, type) {
    const modal = document.getElementById('productFormModal');
    const productTableContainer = document.getElementById('productTableContainer');
    const addRowElements = document.getElementById('addbutton');
    const saveButton = document.getElementById('saveproduct');
    const editButton = document.getElementById('editproduct');
    const updateButton = document.getElementById('updateproduct');
    const titlebtn = document.getElementById('productFormTitle');

    if (mode === 'add') {

        productTableContainer.innerHTML = `
            <form id="productForm" enctype="multipart/form-data" method="POST">
                <input type="hidden" class="product-func" value="${url}">
                <input type="hidden" class="product-type" value="${type}">
                <table id="editableProductsTable">
                    <thead  class="managepremiumtable-header">
                        <tr>
                            <th>Name</th>
                            <th>Description</th>
                            <th>Image</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><input type="text" class="product-name" name="name" placeholder="Enter name"></td>
                           
                            <td><input type="text" class="product-description" name="description" placeholder="Enter description"></td>
                            <td>
                                <input type="file" class="product-image" name="images[]" multiple onchange="previewImage(event)" >
                                <div class="image-preview-container"></div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </form>
        `;
        addRowElements.style.display = 'inline-block';
        saveButton.style.display = 'inline-block';
        editButton.style.display = 'none';
        updateButton.style.display = 'none';
        titlebtn.innerHTML = 'Add ' + type.replace(/([A-Z])/g, ' $1').trim();

    } else if (mode === 'edit') {
        const isPremium = type == "Product" ? 'no' : 'yes';
        const products = isPremium == 'yes' ? renderedPremiumProducts : renderedProducts;

        const selectedCheckboxes = document.querySelectorAll('.select:checked');

        const selectedProductIds = Array.from(selectedCheckboxes).map(cb => cb.dataset.productId);

        const selectedProducts = selectedProductIds.length > 0
            ? products.filter(product => {
                const productId = isPremium === 'yes' ? product.pre_id : product.product_id;
                return productId && selectedProductIds.includes(productId.toString());
            })
            : products;


        if (selectedProducts.length === 0) {
            alert('No products available for editing. Count: ' + selectedProducts.length);
            return;
        }

        productTableContainer.innerHTML = `
            <form id="productForm" enctype="multipart/form-data">
                <input type="hidden" class="product-func" value="${url}">
                <input type="hidden" class="product-type" value="${type}">
                <table id="editableProductsTable">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Description</th>
                            <th>Image</th>
                        </tr>
                    </thead>
                    <tbody>
                        ${selectedProducts.map(product => {
            const imagePath = isPremium == 'yes'
                ? (Array.isArray(product.pre_image) ? JSON.stringify(product.pre_image) : JSON.stringify([product.pre_image || '/static/img/placeholder.png']))
                : (Array.isArray(product.product_image) ? product.product_image[0] : product.product_image || '/static/img/placeholder.png');

            return `
<tr>
    <td><input type="hidden" class="product" value="${isPremium == 'yes' ? product.pre_id : product.product_id}">
    <input type="text" class="product-name" name="name" value="${isPremium == 'yes' ? product.pre_name : product.product_name}"></td>
   
    <td><input type="text" class="product-description" name="description" value="${isPremium == 'yes' ? product.pre_description : product.product_description}"></td>
    <td>
        <input type="hidden" class="imagepath" value='${imagePath}'>
        <div class="image-preview-container">
         <img src="${isPremium == 'yes' ? JSON.parse(imagePath)[0] : imagePath}" alt="${isPremium == 'yes' ? product.pre_name : product.product_name}" width="50" height="50">
        </div>
        <br>
        <input type="file" class="product-image" name="images[]" multiple onchange="previewImage(event)">
    </td>
</tr>
`;
        }).join('')}
                    </tbody>
                </table>
            </form>
        `;

        addRowElements.style.display = 'none';
        saveButton.style.display = 'none';
        editButton.style.display = 'none';
        updateButton.style.display = 'inline-block';
        titlebtn.innerHTML = 'Edit ' + type.replace(/([A-Z])/g, ' $1').trim();


    
    }

    modal.style.display = 'block';
}




function closeModal() {
    document.getElementById('productFormModal').style.display = 'none';
}

document.getElementById("saveproduct")
    .addEventListener("click", async function (e) {
        e.preventDefault();

        const productFuncElement = document.querySelector(".product-func");
        const producttype = document.querySelector(".product-type").value;
        if (!productFuncElement) return alert("Function not defined");

        const rows = document.querySelectorAll("#editableProductsTable tbody tr");
        const isPremium = producttype === "Product" ? "no" : "yes";

        for (const row of rows) {
            const nameEl = row.querySelector(".product-name");
            const descEl = row.querySelector(".product-description");
            const mediaInput = row.querySelector(".product-image");

            const productName = nameEl?.value.trim();
            const productDescription = descEl?.value.trim();

            if (
                !productName ||
                !productDescription ||
                !mediaInput ||
                mediaInput.files.length === 0
            ) {
                alert("Please fill out all fields and select at least one file.");
                return;
            }

            const mediaFiles = Array.from(mediaInput.files);
            const imageData = new FormData();
            imageData.append("action", "uploadMedia");
            imageData.append("targetSubDir", producttype);
            imageData.append("isPremium", isPremium);
            mediaFiles.forEach((file, index) => {
                imageData.append(`file[${index}]`, file);
            });

            try {
                const imagefetch = await fetch("/app/controller/adminController.php", {
                    method: "POST",
                    body: imageData,
                });

                const imageResponse = await imagefetch.json();
                if (imageResponse.status !== "success") {
                    alert("Error uploading images: " + imageResponse.message);
                    return;
                }

                const imagePaths = imageResponse.path;
                const image = JSON.stringify(imagePaths).replace(/^"|"$/g, "");
                const formData = new FormData();
                formData.append("function", productFuncElement.value);
                formData.append("name", productName);
                formData.append("description", productDescription);
                formData.append("image", image);

                const response = await fetch("/app/model/dbinsert.php", {
                    method: "POST",
                    body: formData,
                });

                const result = await response.text();

                if (!result.startsWith("success:")) {
                    alert(result.replace("error:", "").trim());
                    return;
                }

            } catch (err) {
                console.error("Product insert failed:", err.message);
                return;
            }
        }

        alert("All products saved successfully!");
        closeModal();
        location.reload();
    });




function addProductRow() {
    const table = document.getElementById('editableProductsTable').getElementsByTagName('tbody')[0];
    const newRow = document.createElement('tr');

    newRow.innerHTML = `
        <td><input type="text" class="product-name" placeholder="Enter name"></td>
      
        <td><input type="text" class="product-description" placeholder="Enter description"></td>
        <td>
            <input type="file" class="product-image" multiple onchange="previewImage(event)">
            <div class="image-preview-container"></div>
        </td>
        <td><button type="button" class="delete" onclick="deleteProductRow(this)">X</button></td>
    `;

    table.appendChild(newRow);
}

function deleteProductRow(button) {
    const row = button.closest('tr');
    row.remove();
}

async function deleteSelectedProducts() {
    const selectedCheckboxes = document.querySelectorAll('.select:checked');
    if (selectedCheckboxes.length === 0) {
        return alert('Please select at least one product to delete.');
    }

    const productIds = Array.from(selectedCheckboxes).map(cb => cb.dataset.productId);

    if (!confirm(`Are you sure you want to delete ${productIds.length} product(s)?`)) return;

    try {
        for (const id of productIds) {
            const formData = new FormData();
            formData.append('function', deleteSelectedProductsUrl);
            formData.append('id', id);

            const response = await fetch('/app/model/dbdelete.php', {
                method: 'POST',
                body: formData
            });

            const result = await response.text();

            if (!result.startsWith("success:")) {
                alert(`Failed to delete product with ID ${id}: ${result.replace("error:", "").trim()}`);
                return;
            }
        }

        alert('All selected products have been deleted successfully.');
        location.reload();
    } catch (error) {
        console.error('Error deleting products:', error);
        alert('An error occurred while deleting products.');
    }
}

async function updateProduct() {
    const rows = document.querySelectorAll("#editableProductsTable tbody tr");
    const productFuncElement = document.querySelector(".product-func");
    if (!productFuncElement) return alert("Function not defined");

    const producttype = document.querySelector(".product-type").value;
    const isPremium = producttype === "Product" ? "no" : "yes";

    for (const row of rows) {
        const idEl = row.querySelector(".product");
        const nameEl = row.querySelector(".product-name");
        const descEl = row.querySelector(".product-description");
        const mediaInput = row.querySelector(".product-image");
        let productImage = row.querySelector(".imagepath").value;

        const productId = idEl?.value;
        const productName = nameEl?.value.trim();
        const productDescription = descEl?.value.trim();
        if (!productId || !productName || !productDescription) {
            alert("Please fill out all fields.");
            return;
        }

        const formData = new FormData();
        formData.append("function", productFuncElement.value);
        formData.append("id", productId);
        formData.append("name", productName);
        formData.append("description", productDescription);

        if (mediaInput && mediaInput.files.length > 0) {
            const mediaFiles = Array.from(mediaInput.files);
            const imageData = new FormData();
            imageData.append("action", "uploadMedia");
            imageData.append("targetSubDir", producttype);
            imageData.append("isPremium", isPremium);
            mediaFiles.forEach((file, index) => {
                imageData.append(`file[${index}]`, file);
            });

            try {
                const imagefetch = await fetch("/app/controller/adminController.php", {
                    method: "POST",
                    body: imageData,
                });

                const imageResponse = await imagefetch.json();
                if (imageResponse.status !== "success") {
                    alert("Error uploading images: " + imageResponse.message);
                    return;
                }

                const imagePaths = imageResponse.path;
                productImage = JSON.stringify(imagePaths).replace(/^"|"$/g, "");
            } catch (err) {
                console.error("Image upload failed:", err.message);
                return;
            }
        }
        formData.append("image", productImage);

        try {
            const response = await fetch("/app/model/dbupdate.php", {
                method: "POST",
                body: formData,
            });

            const result = await response.text();

            if (!result.startsWith("success:")) {
                alert(result.replace("error:", "").trim());
                location.reload();
                return;
            }
        } catch (err) {
            console.error("Product update failed:", err.message);
            return;
        }
    }

    alert("Product(s) updated successfully!");
    location.reload();
    closeModal();
}
