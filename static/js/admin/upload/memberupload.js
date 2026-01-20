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

async function uploadMember(e) {
    e.preventDefault();

    const csvFile = document.getElementById('csv-file-input').files[0];

    if (!csvFile) {
        alert('Please select a CSV file before submitting.');
        return;
    }

    const formData = new FormData();
    formData.append('csv_file', csvFile);

    try {
        const response = await fetch('/home/admin/import/memberimport.php', {
            method: 'POST',
            body: formData,
        });

        if (!response.ok) {
            throw new Error('Failed to process CSV file.');
        }

        const result = await response.json();

        if (result.success) {
            await memberUpload(result.members);
        } else {
            alert('Error processing members: ' + result.message);
            if (result.debug) console.error(result.debug);
        }
    } catch (error) {
        console.error('Error:', error);
        alert('Error: ' + error.message);
    }
}

async function memberUpload(members) {
    let err = false;

    for (const member of members) {
        const formData = new FormData();
        formData.append('name', member.name);
        formData.append('phone', member.phone);
        formData.append('email', member.email);
        formData.append('password', member.password);
        formData.append('function', member.function);

        try {
            const response = await fetch('/app/model/dbinsert.php', {
                method: 'POST',
                body: formData,
            });

            const result = await response.text();

            if (result.startsWith('success:')) {
            } else if (result.startsWith('error:')) {
                console.error(`Error inserting member: ${result.replace('error:', '').trim()}`);
                err = true;
            } else {
                console.error('Unexpected response:', result);
                err = true;
            }
        } catch (error) {
            console.error('Error inserting member:', error);
            err = true;
        }
    }

    if (err) {
        alert('Error occurred while inserting members.');
    } else {
        alert('All members inserted successfully!');
        location.reload();
    }
}