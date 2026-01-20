document.getElementById('loginForm').addEventListener('submit', async function (e) {
    e.preventDefault();

    const phone = e.target.phone.value.trim();
    const password = e.target.password.value.trim();

    if (!phone || !password) {
        alert('Please enter both phone number and password.');
        return;
    }

    const formData = new FormData();
    formData.append('function', fetchMemLogin);
    formData.append('phone', phone);
    formData.append('password', password);

    try {
        const response = await fetch('/app/model/dbcheck.php', {
            method: 'POST',
            body: formData,
        });

        const resText = await response.text();

        if (resText.startsWith("success:")) {
            window.location.href = '/premium/allpremiumproducts';
        } else if (resText.startsWith("error:")) {
            alert(resText.replace("error:", "").trim());
        } else {
            console.error("Unexpected response:", resText);
            alert("An unexpected error occurred. Please try again.");
        }
    } catch (error) {
        console.error('Error during login:', error);
        alert('An error occurred. Please try again later.');
    }
});