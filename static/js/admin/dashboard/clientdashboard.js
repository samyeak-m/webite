document.addEventListener("DOMContentLoaded", function () {
    const clientForm = document.getElementById("clientForm");
    const addRowBtn = document.getElementById("addClientRowBtn");
    const container = document.getElementById("client-fields-container");

    let currentModalMode = 'add'; // 'add' or 'edit'

    // ================ ADD CLIENTS ================
    async function saveClients() {
        const rows = container.querySelectorAll(".client-field-row");
        if (rows.length === 0) {
            alert("Please add at least one client!");
            return;
        }

        for (let i = 0; i < rows.length; i++) {
            const client_name = rows[i].querySelector('[name="client_name[]"]').value.trim();
            const imageInput = rows[i].querySelector('[name="image[]"]');
            let uploadedImagePath = "";

            if (!client_name) {
                alert(`Please fill out the name in row ${i + 1}`);
                return;
            }

            // Upload image if selected
            if (imageInput.files && imageInput.files[0]) {
                const imageData = new FormData();
                imageData.append("action", "uploadMedia");
                imageData.append("targetSubDir", "Client");
                imageData.append("isPremium", "no");
                imageData.append("file", imageInput.files[0], imageInput.files[0].name);

                try {
                    const uploadResult = await fetch("/app/controller/utilController.php", {
                        method: "POST",
                        body: imageData,
                    });
                    const responseText = await uploadResult.text();
                    let uploadJson;
                    try {
                        uploadJson = JSON.parse(responseText);
                    } catch {
                        alert("Image upload failed.");
                        return;
                    }
                    if (uploadJson && uploadJson.status === "success") {
                        uploadedImagePath = uploadJson.path;
                    } else {
                        alert("Image upload failed.");
                        return;
                    }
                } catch {
                    alert("Image upload failed.");
                    return;
                }
            } else {
                alert(`Please select an image for row ${i + 1}`);
                return;
            }

            // Insert into database
            const formData = new FormData();
            formData.append("name", client_name);
            formData.append("image", uploadedImagePath);
            formData.append("function", "insertClient");

            try {
                const response = await fetch("/app/model/dbinsert.php", {
                    method: "POST",
                    body: formData,
                });
                const text = await response.text();
                if (!text.startsWith("success:")) {
                    alert("Error: " + text.replace("error:", "").trim());
                    return;
                }
            } catch (error) {
                console.error("Error during insert:", error);
                alert("Network error. Please try again later.");
                return;
            }
        }

        alert("All clients saved successfully!");
        closeClientModal();
        fetchClients();
    }

    // ================ UPDATE CLIENTS ================
    async function updateClient() {
        const rows = container.querySelectorAll(".client-field-row");
        if (rows.length === 0) {
            alert("No clients available for editing!");
            return;
        }

        for (let i = 0; i < rows.length; i++) {
            const clientId = rows[i].querySelector('[name="client_id[]"]')?.value;
            const clientName = rows[i].querySelector('[name="client_name[]"]').value.trim();
            const imageInput = rows[i].querySelector('[name="image[]"]');
            let uploadedImagePath = rows[i].querySelector('.imagepath')?.value || "";

            if (!clientId || !clientName) {
                alert(`Please fill out all fields in row ${i + 1}`);
                return;
            }

            // Upload new image if selected
            if (imageInput && imageInput.files && imageInput.files[0]) {
                const imageData = new FormData();
                imageData.append("action", "uploadMedia");
                imageData.append("targetSubDir", "Client");
                imageData.append("isPremium", "no");
                imageData.append("file", imageInput.files[0], imageInput.files[0].name);

                try {
                    const uploadResult = await fetch("/app/controller/utilController.php", {
                        method: "POST",
                        body: imageData,
                    });
                    const responseText = await uploadResult.text();
                    let uploadJson;
                    try {
                        uploadJson = JSON.parse(responseText);
                    } catch {
                        alert("Image upload failed.");
                        return;
                    }
                    if (uploadJson && uploadJson.status === "success") {
                        uploadedImagePath = uploadJson.path;
                    }
                } catch {
                    alert("Image upload failed.");
                    return;
                }
            }

            // Update in database
            const formData = new FormData();
            formData.append("function", "updateClient");
            formData.append("id", clientId);
            formData.append("name", clientName);
            formData.append("image", uploadedImagePath);

            try {
                const response = await fetch("/app/model/dbupdate.php", {
                    method: "POST",
                    body: formData,
                });
                const text = await response.text();
                if (!text.startsWith("success:")) {
                    alert("Error: " + text.replace("error:", "").trim());
                    return;
                }
            } catch (error) {
                console.error("Error updating client:", error);
                alert("Network error. Please try again later.");
                return;
            }
        }

        alert("All clients updated successfully!");
        closeClientModal();
        fetchClients();
    }

    // ================ FETCH CLIENTS ================
    async function fetchClients() {
        try {
            const response = await fetch(`/app/model/dbfetch.php?function=${fetchClient}`);
            if (!response.ok) throw new Error(`HTTP error! Status: ${response.status}`);

            const result = await response.json();
            const clients = result.data || result;

            const clientTableBody = document.getElementById('client-table-body');
            clientTableBody.innerHTML = '';

            if (!Array.isArray(clients) || clients.length === 0) {
                clientTableBody.innerHTML = '<tr><td colspan="3">No clients found.</td></tr>';
                return;
            }

            clients.forEach(({ client_id, image, client_name }) => {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td><input type="checkbox" class="client-select-checkbox" value="${client_id}"></td>
                    <td>${image ? `<img src="${image}" width="80" style="object-fit: cover;">` : 'No Image'}</td>
                    <td>${client_name.toUpperCase()}</td>
                `;
                clientTableBody.appendChild(row);
            });

        } catch (error) {
            console.error('Error fetching clients:', error);
            alert('Failed to fetch clients.');
        }
    }

    // ================ DELETE SELECTED ================
    async function deleteSelectedClient() {
        const selectedRows = document.querySelectorAll('.client-select-checkbox:checked');
        if (selectedRows.length === 0) {
            alert("Please select at least one client to delete.");
            return;
        }

        if (!confirm(`Are you sure you want to delete ${selectedRows.length} selected client(s)?`)) {
            return;
        }

        for (let i = 0; i < selectedRows.length; i++) {
            const id = selectedRows[i].value;
            const formData = new FormData();
            formData.append("id", id);
            formData.append("function", "deleteClient");

            try {
                const res = await fetch('/app/model/dbdelete.php', {
                    method: 'POST',
                    body: formData,
                });
                const text = await res.text();
                if (text.startsWith("success:")) {
                    selectedRows[i].closest('tr').remove();
                } else {
                    console.warn("Failed to delete client:", id, text);
                }
            } catch (error) {
                console.error('Error deleting client:', error);
            }
        }
        fetchClients();
    }

    // ================ POPULATE EDIT ROWS ================
    async function populateEditRows(clientIds) {
        try {
            const response = await fetch(`/app/model/dbfetch.php?function=${fetchClient}`);
            const result = await response.json();
            const clients = result.data || result;

            const selectedClients = clients.filter(c => clientIds.includes(c.client_id.toString()));

            selectedClients.forEach((client, index) => {
                const row = createClientRow(false); // Always show remove button in edit

                row.querySelector('[name="client_name[]"]').value = client.client_name || '';

                // Hidden client_id
                const hiddenId = document.createElement('input');
                hiddenId.type = 'hidden';
                hiddenId.name = 'client_id[]';
                hiddenId.value = client.client_id;
                row.appendChild(hiddenId);

                // Hidden current image path
                const hiddenImg = document.createElement('input');
                hiddenImg.type = 'hidden';
                hiddenImg.className = 'imagepath';
                hiddenImg.value = client.image || '';
                row.appendChild(hiddenImg);

                // Preview current image
                if (client.image) {
                    const previewContainer = row.querySelector('.image-preview-container');
                    const img = document.createElement('img');
                    img.src = client.image;
                    img.style.maxWidth = "80px";
                    img.style.maxHeight = "80px";
                    img.style.margin = "5px";
                    img.style.border = "1px solid #ddd";
                    img.style.borderRadius = "4px";
                    img.style.objectFit = "cover";
                    previewContainer.appendChild(img);
                }

                container.appendChild(row);
            });

        } catch (error) {
            console.error("Error loading client data:", error);
            alert("Failed to load client data.");
            closeClientModal();
        }
    }

    // ================ ROW CREATION ================
    function createClientRow(showRemoveBtn = true) {
        const row = document.createElement("tr");
        row.className = "client-field-row";
        row.innerHTML = `
            <td><input type="text" name="client_name[]" class="input-section" placeholder="Name" required></td>
            <td>
                <input type="file" name="image[]" class="input-section client-image-input" accept="image/*" onchange="previewImage(event)">
                <div class="image-preview-container" style="display: flex; flex-wrap: wrap; align-items: center; gap: 5px; margin-top: 8px;"></div>
            </td>
            ${showRemoveBtn ? '<td><button type="button" class="remove-field-btn" onclick="removeClientRow(this)">X</button></td>' : '<td></td>'}
        `;
        return row;
    }

    window.addClientRow = function () {
        const row = createClientRow(true);
        container.appendChild(row);
    };

    window.removeClientRow = function (button) {
        const row = button.closest("tr");
        if (container.querySelectorAll(".client-field-row").length > 1) {
            row.remove();
        } else {
            alert("At least one row must remain.");
        }
    };

    // ================ MODAL CONTROLS ================
    window.openClientModal = function (mode = 'add', preselectedIds = []) {
        const modal = document.getElementById("client-modal");
        const modalTitle = document.getElementById("modal-title");
        const submitBtn = document.getElementById("client-submit-btn");

        container.innerHTML = "";
        currentModalMode = mode;

        if (mode === 'add') {
            modalTitle.textContent = "Add New Client";
            submitBtn.textContent = "Save";
            addRowBtn.style.display = "block";
            addClientRow(); // First row
        } else if (mode === 'edit') {
            modalTitle.textContent = "Edit Selected Client(s)";
            submitBtn.textContent = "Update";
            addRowBtn.style.display = "none";

            const ids = preselectedIds.map(id => id.toString());
            if (ids.length === 0) {
                alert("No clients selected.");
                closeClientModal();
                return;
            }
            populateEditRows(ids);
        }

        modal.style.display = "block";
    };

    window.closeClientModal = function () {
        const modal = document.getElementById("client-modal");
        modal.style.display = "none";
        container.innerHTML = "";
        currentModalMode = 'add';
        addRowBtn.style.display = "block";
    };

    // ================ IMAGE PREVIEW ================
    window.previewImage = function (event) {
        const input = event.target;
        const previewContainer = input.closest("td").querySelector(".image-preview-container");
        previewContainer.innerHTML = "";

        const files = input.files;
        if (files && files.length > 0) {
            Array.from(files).forEach(file => {
                if (!file.type.startsWith("image/")) return;

                const reader = new FileReader();
                reader.onload = function (e) {
                    const img = document.createElement("img");
                    img.src = e.target.result;
                    img.style.maxWidth = "80px";
                    img.style.maxHeight = "80px";
                    img.style.margin = "5px";
                    img.style.border = "1px solid #ddd";
                    img.style.borderRadius = "4px";
                    img.style.objectFit = "cover";
                    previewContainer.appendChild(img);
                };
                reader.readAsDataURL(file);
            });
        }
    };

    // Search filter function for client table
function applyFiltersClient() {
    const searchInput = document.getElementById('clientsearchInput');
    const filterValue = searchInput.value.trim().toLowerCase();

    const tableBody = document.getElementById('client-table-body');
    const rows = tableBody.querySelectorAll('tr');

    if (filterValue === '') {
        // If search is empty, show all rows
        rows.forEach(row => {
            row.style.display = '';
        });
        return;
    }

    rows.forEach(row => {
        const clientNameCell = row.querySelector('td:nth-child(3)'); // 3rd column = Client Name
        if (!clientNameCell) return;

        const clientName = clientNameCell.textContent.trim().toLowerCase();

        if (clientName.includes(filterValue)) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
}

function clearClientSearch() {
    const input = document.getElementById('clientsearchInput');
    const clearBtn = document.querySelector('.clear-search');
    input.value = '';
    clearBtn.style.display = 'none';
    applyFiltersClient();
}

// Show/hide clear button
document.getElementById('clientsearchInput')?.addEventListener('input', function () {
    const clearBtn = document.querySelector('.clear-search');
    if (this.value.trim() !== '') {
        clearBtn.style.display = 'block';
    } else {
        clearBtn.style.display = 'none';
    }
});

// Optional: Also trigger search when pressing Enter (better UX)
document.getElementById('clientsearchInput')?.addEventListener('keyup', function (e) {
    if (e.key === 'Enter') {
        applyFiltersClient();
    }
});

    // ================ EVENT LISTENERS ================
    if (addRowBtn) {
        addRowBtn.addEventListener("click", addClientRow);
    }

    if (clientForm) {
        clientForm.addEventListener("submit", async function (e) {
            e.preventDefault();
            if (currentModalMode === 'add') {
                await saveClients();
            } else if (currentModalMode === 'edit') {
                await updateClient();
            }
        });
    }

    document.getElementById('client-btn-delete')?.addEventListener('click', deleteSelectedClient);

    // Edit button - select checkboxes and open modal in edit mode
    document.getElementById('client-btn-edit')?.addEventListener('click', function () {
        const selectedCheckboxes = document.querySelectorAll('.client-select-checkbox:checked');
        if (selectedCheckboxes.length === 0) {
            alert("Please select at least one client to edit.");
            return;
        }
        const selectedIds = Array.from(selectedCheckboxes).map(cb => cb.value);
        openClientModal('edit', selectedIds);
    });

    // Initial load
    fetchClients();
});