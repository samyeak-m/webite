let editingRows = [];

document.addEventListener("DOMContentLoaded", function () {
    const catForm = document.getElementById("categoryForm");

    async function fetchCategories() {
        try {
            const response = await fetch(`/app/model/dbfetch.php?function=` + fetchCategori);
            if (!response.ok) throw new Error(`HTTP error! Status: ${response.status}`);
            const categories = await response.json();

            const categoryTableBody = document.getElementById('category-table-body');
            categoryTableBody.innerHTML = '';

            if (!Array.isArray(categories) || categories.length === 0) {
                console.warn('No categories found or invalid data format.');
                return;
            }

            categories.forEach(category => {
                if (category.category_name) {
                    const row = document.createElement('tr');
                    row.innerHTML = `
                        <td><input type="checkbox" class="category-select-checkbox selectbtn" value="${category.category_id}"></td>
                        <td>${category.category_id}</td>
                        <td>${category.category_name}</td>
                    `;
                    categoryTableBody.appendChild(row);
                }
            });
        } catch (error) {
            console.error('Error fetching categories:', error);
            alert('Failed to fetch categories. Please try again later.');
        }
    }

    fetchCategories();

    window.openCategoryModal = function () {
        document.getElementById('category-modal').style.display = 'block';
        const modalTitle = document.getElementById('modal-title');
        const addFieldBtn = document.querySelector('.add-field-btn');
        const container = document.getElementById('category-fields-container');
        container.innerHTML = '';

        modalTitle.textContent = "Add New Category";
        addFieldBtn.style.display = 'inline-block';
        const fieldRow = document.createElement('div');
        fieldRow.className = 'category-field-row';
        fieldRow.innerHTML = `<input type="text" class="input-section" name="category_name[]" placeholder="Category Name">`;
        container.appendChild(fieldRow);
    };

    window.closeCategoryModal = function () {
        document.getElementById('category-modal').style.display = 'none';
        document.getElementById('category-fields-container').innerHTML = '';
        editingRows = [];
        document.querySelector('.add-field-btn').style.display = 'inline-block';
    };

    window.addCategoryField = function () {
        const container = document.getElementById('category-fields-container');
        const fieldRow = document.createElement('div');
        fieldRow.className = 'category-field-row';
        fieldRow.innerHTML = `
            <input type="text" name="category_name[]" class="input-section" placeholder="Category Name">
            <button class="remove-field-btn" type="button" onclick="removeField(this)">×</button>
        `;
        container.appendChild(fieldRow);
    };

    window.removeField = function (button) {
        const row = button.parentElement;
        row.remove();
    };

    catForm.addEventListener("submit", async function (e) {
        e.preventDefault();

        const nameInputs = catForm.querySelectorAll('[name="category_name[]"]');

        if (nameInputs.length === 0) {
            alert("Please enter at least one category name!");
            return;
        }

        let success = false;

        for (let i = 0; i < nameInputs.length; i++) {
            const name = nameInputs[i].value.trim();
            if (!name) continue;

            const formData = new FormData();
            formData.append("name", name);
            formData.append("function", insertCategory);

            try {
                const res = await fetch("/app/model/dbinsert.php", {
                    method: "POST",
                    body: formData,
                });
                const text = await res.text();
                if (text.startsWith("success:")) {
                    success = true;
                }
            } catch (error) {
                alert("Error saving data!");
            }
        }

        if (success) {
            alert("Data is successfully added to database");
        }

        catForm.reset();
        closeCategoryModal();
        fetchCategories();
    });


    async function deleteSelectedCategories() {
        const selectedRows = document.querySelectorAll('.category-select-checkbox:checked');
        if (selectedRows.length === 0) {
            alert("Please select at least one category to delete.");
            return;
        }

        if (!confirm(`Are you sure you want to delete ${selectedRows.length} selected category(s)?`)) {
            return;
        }

        for (let i = 0; i < selectedRows.length; i++) {
            const id = selectedRows[i].value;
            const formData = new FormData();
            formData.append("id", id);
            formData.append("function", deleteCategory);

            try {
                const res = await fetch('/app/model/dbdelete.php', {
                    method: 'POST',
                    body: formData,
                });
                const text = await res.text();
                if (text.startsWith("success:")) {
                    selectedRows[i].closest('tr').remove();
                }
            } catch (error) {
                console.log(`Error deleting Category ID ${id}:`, error);
            }
        }
        fetchCategories();
    }

    document.getElementById('category-btn-delete').addEventListener('click', deleteSelectedCategories);
});