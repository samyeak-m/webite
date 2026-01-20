function setupDropZone(dropZoneId, fileInputId) {
    const dropZone = document.getElementById(dropZoneId);
    const fileInput = document.getElementById(fileInputId);

    dropZone.addEventListener('click', () => fileInput.click());

    dropZone.addEventListener('dragover', (e) => {
        e.preventDefault();
        dropZone.classList.add('dragover');
    });

    dropZone.addEventListener('dragleave', () => {
        dropZone.classList.remove('dragover');
    });

    dropZone.addEventListener('drop', (e) => {
        e.preventDefault();
        dropZone.classList.remove('dragover');
        if (e.dataTransfer.files.length) {
            fileInput.files = e.dataTransfer.files;
            dropZone.textContent = e.dataTransfer.files[0].name;
        }
    });

    fileInput.addEventListener('change', () => {
        if (fileInput.files.length) {
            dropZone.textContent = fileInput.files[0].name;
        }
    });
}

setupDropZone('csv-drop-zone', 'csv-file-input');
setupDropZone('zip-drop-zone', 'zip-file-input');

async function uploadproduct(url, e) {
    e.preventDefault();

    const csvFile = document.getElementById('csv-file-input').files[0];
    const zipFile = document.getElementById('zip-file-input').files[0];

    if (!csvFile || !zipFile) {
        alert('Please select both CSV and ZIP files before submitting.');
        return;
    }

    const formData = new FormData();
    formData.append('csv_file', csvFile);
    formData.append('images_zip', zipFile);
    formData.append('function', url);

    try {
        const response = await fetch('/home/admin/import/productimport.php', {
            method: 'POST',
            body: formData,
        });

        if (!response.ok) {
            throw new Error('Failed to upload files and fetch data.');
        }

        const importData = await response.json();

        await premiumUpload(importData);

    } catch (error) {
        console.error('Error:', error);
        alert('Error: ' + error.message);
    }
}

async function premiumUpload(datas) {
    let err = false;

    if (datas.debug) {
        datas.forEach(item => {
            console.error(item.debug);
        });
    }

    for (const data of datas) {
        const formData = new FormData();
        formData.append("name", data.name);
        formData.append("description", data.description);
        formData.append("category_id", data.category_id);
        formData.append("image", data.image_url);
        formData.append("function", data.function);

        try {
            const response = await fetch('/app/model/dbinsert.php', {
                method: 'POST',
                body: formData,
            });

            const result = await response.text();

            if (result.startsWith("success:")) {
            } else if (result.startsWith("error:")) {
                console.error(`Error: ${result.replace("error:", "").trim()}`);
                err = true;
            } else {
                console.error("Unexpected response:", result);
                err = true;
            }
        } catch (error) {
            console.error('Error in Upload:', error);
            err = true;
        }
    }

    if (err) {
        alert('Error occurred while uploading the product.');
    } else {
        alert('All products uploaded successfully!');
        location.reload();
    }
}