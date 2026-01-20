document.addEventListener("DOMContentLoaded", function () {
    const logoInput = document.getElementById('company-logo');
    const logoPreview = document.getElementById('logo-preview');
    let companyId = null;

    async function fetchCompanyInfo() {
        try {
            const response = await fetch(`/app/model/dbfetch.php?function=` + fetchCompany);
            const raw = await response.text();
            let data;
            try {
                data = JSON.parse(raw);
            } catch (e) {
                console.error("JSON parse error:", e);
                return;
            }
            if (data && data.length > 0) {
                const company = data[0];
                companyId = company.company_id || null;
                document.getElementById('company-name').value = company.company_name || '';
                document.getElementById('contact-number').value = company.company_number || '';
                document.getElementById('Telephone-number').value = company.company_phone || '';
                document.getElementById('company-address').value = company.company_address || '';
                document.getElementById('company-email').value = company.company_email || '';
                document.getElementById('company-map').value = company.company_map || '';
                if (company.company_logo) {
                    logoPreview.src = company.company_logo;
                    logoPreview.dataset.path = company.company_logo;
                    logoPreview.style.display = 'block';
                } else {
                    logoPreview.src = '';
                    logoPreview.dataset.path = '';
                    logoPreview.style.display = 'none';
                }
            } else {
                companyId = null;
                document.getElementById('company-name').value = '';
                document.getElementById('contact-number').value = '';
                document.getElementById('Telephone-number').value = '';
                document.getElementById('company-address').value = '';
                document.getElementById('company-email').value = '';
                document.getElementById('company-map').value = '';
                logoPreview.src = '';
                logoPreview.dataset.path = '';
                logoPreview.style.display = 'none';
            }
        } catch (error) {
            console.error('Error fetching company info:', error);
        }
    }

    fetchCompanyInfo();

    document.getElementById('submit-button').addEventListener('click', async function (e) {
        e.preventDefault();

        let uploadedLogoPath = "";
        if (logoInput.files && logoInput.files[0]) {
            const imageData = new FormData();
            imageData.append("action", "uploadMedia");
            imageData.append("targetSubDir", "Company");
            imageData.append("isPremium", "no");
            imageData.append("file", logoInput.files[0], logoInput.files[0].name);

            try {
                let uploadResult = await fetch("/app/controller/adminController.php", {
                    method: "POST",
                    body: imageData,
                });
                const responseText = await uploadResult.text();
                let uploadJson;
                try {
                    uploadJson = JSON.parse(responseText);
                } catch {
                    alert("Logo upload failed.");
                }
                if (uploadJson && uploadJson.status === "success") {
                    uploadedLogoPath = uploadJson.path;
                }
            } catch {
                alert("Logo upload failed.");
            }
        } else if (logoPreview.dataset.path) {
            uploadedLogoPath = logoPreview.dataset.path;
        }

        const formData = new FormData();
        formData.append('name', document.getElementById('company-name').value.trim());
        formData.append('number', document.getElementById('contact-number').value.trim());
        formData.append('phone', document.getElementById('Telephone-number').value.trim());
        formData.append('address', document.getElementById('company-address').value.trim());
        formData.append('email', document.getElementById('company-email').value.trim());
        formData.append('map', document.getElementById('company-map').value.trim());
        formData.append('logo', uploadedLogoPath);

        let url, func;
        if (companyId) {
            formData.append('id', companyId);
            func = updateCompany;
            url = '/app/model/dbupdate.php';
        } else {
            func = insertCompany;
            url = '/app/model/dbinsert.php';
        }
        formData.append('function', func);

        try {
            const response = await fetch(url, {
                method: 'POST',
                body: formData
            });
            const text = await response.text();
            if (text.startsWith("success:")) {
                alert("Company info saved!");
                window.location.reload();

            } else {
                alert("Error: " + text.replace("error:", "").trim());
            }
        } catch (error) {
            console.error('Error during insert/update:', error);
            alert("Network error. Please try again later.");
        }
    });
});