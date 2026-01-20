function previewImages(event) {
    const input = event.target;
    const files = Array.from(input.files);
    const previewContainer = document.getElementById('imagePreviewContainer');
    previewContainer.innerHTML = '';

    const dataTransfer = new DataTransfer();

    files.forEach((file) => {
        const reader = new FileReader();
        reader.onload = function (e) {
            const imageWrapper = document.createElement('div');
            imageWrapper.style.position = 'relative';
            imageWrapper.style.display = 'inline-block';
            imageWrapper.style.margin = '5px';

            const img = document.createElement('img');
            img.src = e.target.result;
            img.style.display = 'block';
            img.style.width = '50px';
            img.style.height = '50px';
            img.style.border = '1px solid #ccc';
            img.style.borderRadius = '4px';

            const removeButton = document.createElement('span');
            removeButton.textContent = 'X';
            removeButton.style.position = 'absolute';
            removeButton.style.top = '0';
            removeButton.style.right = '0';
            removeButton.style.backgroundColor = 'red';
            removeButton.style.color = 'white';
            removeButton.style.borderRadius = '50%';
            removeButton.style.cursor = 'pointer';
            removeButton.style.padding = '2px 5px';
            removeButton.style.fontSize = '12px';

            removeButton.addEventListener('click', () => {
                imageWrapper.remove();
                for (let i = 0; i < dataTransfer.items.length; i++) {
                    if (dataTransfer.items[i].getAsFile().name === file.name) {
                        dataTransfer.items.remove(i);
                        break;
                    }
                }
                input.files = dataTransfer.files;
            });

            imageWrapper.appendChild(img);
            imageWrapper.appendChild(removeButton);
            previewContainer.appendChild(imageWrapper);
        };
        reader.readAsDataURL(file);

        dataTransfer.items.add(file);
    });

    input.files = dataTransfer.files;
}

document.addEventListener("DOMContentLoaded", function () {
    const form = document.getElementById("slider-form");
    const fileInput = document.getElementById("file-upload");
    const mobileColumn = document.querySelector('.slider-column.mobile-column');
    const desktopColumn = document.querySelector('.slider-column.desktop-column');

    async function fetchSliderImages() {
        try {
            const response = await fetch(`/app/model/dbfetch.php?function=` + fetchImageSliders);
            if (!response.ok) throw new Error(`HTTP error! Status: ${response.status}`);
            const images = await response.json();

            mobileColumn.querySelectorAll('.imageContainer').forEach(e => e.remove());
            desktopColumn.querySelectorAll('.imageContainer').forEach(e => e.remove());

            if (!Array.isArray(images) || images.length === 0) {
                console.warn('No slider images found or invalid data format.');
                return;
            }

            const mobileImages = images.filter(img => img.type === 'mobile');
            const desktopImages = images.filter(img => img.type === 'desktop');

            mobileImages.forEach(img => {
                const container = document.createElement('div');
                container.className = 'imageContainer';

                const actions = document.createElement('div');
                actions.className = 'image-actions';

                const editBtn = document.createElement('button');
                editBtn.className = 'editButton';
                editBtn.dataset.id = img.id;
                editBtn.textContent = '✏️';

                const deleteBtn = document.createElement('button');
                deleteBtn.className = 'deleteButton';
                deleteBtn.dataset.id = img.id;
                deleteBtn.textContent = '🗑️';

                actions.appendChild(editBtn);
                actions.appendChild(deleteBtn);

                const image = document.createElement('img');
                image.loading = 'lazy';
                image.src = img.image_url;
                image.alt = 'slider image';
                image.className = 'slider-image';
                image.dataset.id = img.slider_id;

                container.appendChild(actions);
                container.appendChild(image);
                mobileColumn.appendChild(container);

                editBtn.addEventListener('click', () => editSliderImage(img.slider_id));
                deleteBtn.addEventListener('click', () => {
                    console.log("Delete button clicked for id:", img.slider_id);
                    deleteSliderImage(img.slider_id);
                });
            });

            desktopImages.forEach(img => {
                const container = document.createElement('div');
                container.className = 'imageContainer';

                const actions = document.createElement('div');
                actions.className = 'image-actions';

                const editBtn = document.createElement('button');
                editBtn.className = 'editButton';
                editBtn.dataset.id = img.id;
                editBtn.textContent = '✏️';

                const deleteBtn = document.createElement('button');
                deleteBtn.className = 'deleteButton';
                deleteBtn.dataset.id = img.id;
                deleteBtn.textContent = '🗑️';

                actions.appendChild(editBtn);
                actions.appendChild(deleteBtn);

                const image = document.createElement('img');
                image.loading = 'lazy';
                image.src = img.image_url;
                image.alt = 'slider image';
                image.className = 'slider-image';
                image.dataset.id = img.slider_id;

                container.appendChild(actions);
                container.appendChild(image);
                desktopColumn.appendChild(container);

                editBtn.addEventListener('click', () => editSliderImage(img.slider_id));
                deleteBtn.addEventListener('click', () => {
                    console.log("Delete button clicked for id:", img.slider_id);
                    deleteSliderImage(img.slider_id);
                });
            });

        } catch (error) {
            console.error('Error fetching slider images:', error);
            alert('Failed to fetch slider images. Please try again later.');
        }
    }

    fetchSliderImages();

    async function deleteSliderImage(id) {
        console.log("Deleting slider image with id:", id);
        if (!confirm('Are you sure you want to delete this image?')) return;

        const formData = new FormData();
        formData.append('id', id);
        formData.append('function', deleteImageSlider);

        try {
            const response = await fetch('/app/model/dbdelete.php', {
                method: 'POST',
                body: formData,
            });
            const text = await response.text();
            if (text.startsWith('success:')) {
                alert('Image deleted successfully!');
                window.location.reload();
            } else {
                alert('Failed to delete image: ' + text);
            }
        } catch (error) {
            console.error('Error deleting image:', error);
            alert('Failed to delete image. Please try again later.');
        }
    }

    function editSliderImage(id) {
        const newImageInput = document.createElement('input');
        newImageInput.type = 'file';
        newImageInput.accept = 'image/*';

        newImageInput.addEventListener('change', async function () {
            const file = newImageInput.files[0];
            if (!file) return;

            const imageData = new FormData();
            imageData.append("action", "uploadMedia");
            imageData.append("targetSubDir", "Slider");
            imageData.append("isPremium", "no");
            imageData.append("file", file, file.name);

            try {
                let imageurl = await fetch("/app/controller/adminController.php", {
                    method: "POST",
                    body: imageData,
                });
                imageurl = await imageurl.json();

                if (imageurl.status === "success") {
                    const imagepath = imageurl.path;

                    const formData = new FormData();
                    formData.append('id', id);
                    formData.append('image_url', imagepath);
                    formData.append('function', updateImageSlider);

                    const response = await fetch('/app/model/dbupdate.php', {
                        method: 'POST',
                        body: formData,
                    });
                    const text = await response.text();
                    if (text.startsWith('success:')) {
                        alert('Image updated successfully!');
                        window.location.reload();
                    } else {
                        alert('Failed to update image: ' + text);
                    }
                } else {
                    alert("Image upload failed: " + imageurl.message);
                    console.error("Upload failed:", imageurl.message);
                }
            } catch (error) {
                console.error('Error updating image:', error);
                alert('Failed to update image. Please try again later.');
            }
        });

        newImageInput.click();
    }

    form.addEventListener("submit", async function (e) {
        e.preventDefault();

        const files = Array.from(fileInput.files);
        const typeSelect = document.getElementById("slider-type");
        const type = typeSelect.value;

        if (!type) {
            alert("Please select a type (mobile or desktop) for the image(s).");
            return;
        }

        if (files.length === 0) {
            alert("Please select at least one image to upload.");
            return;
        }

        let successCount = 0;
        let failCount = 0;

        for (let i = 0; i < files.length; i++) {
            const imageData = new FormData();
            imageData.append("action", "uploadMedia");
            imageData.append("targetSubDir", "Slider");
            imageData.append("isPremium", "no");
            imageData.append("file", files[i], files[i].name);

            try {
                let imageurl = await fetch("/app/controller/adminController.php", {
                    method: "POST",
                    body: imageData,
                });
                imageurl = await imageurl.json();

                if (imageurl.status === "success") {
                    const imagepath = imageurl.path;

                    const formData = new FormData();
                    formData.append("image_url", imagepath);
                    formData.append("type", type);
                    formData.append("function", insertImageSlider);

                    const response = await fetch("/app/model/dbinsert.php", {
                        method: "POST",
                        body: formData,
                    });
                    const text = await response.text();
                    if (text.startsWith("success:")) {
                        successCount++;
                    } else {
                        failCount++;
                        console.error("Upload failed:", text);
                    }
                } else {
                    failCount++;
                    alert("Image upload failed: " + imageurl.message);
                    console.error("Upload failed:", imageurl.message);
                }
            } catch (error) {
                failCount++;
                console.error("Network error:", error);
            }
        }

        if (successCount > 0) {
            alert(`${successCount} image(s) uploaded successfully!`);
            window.location.reload();
        }
        if (failCount > 0) {
            alert(`${failCount} image(s) failed to upload.`);
        }

        fileInput.value = "";
        typeSelect.value = "";
    });
});