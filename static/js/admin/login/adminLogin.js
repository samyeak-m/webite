document.getElementById('loginForm').addEventListener('submit', async function (e) {
    e.preventDefault();

    const username = e.target.phone.value.trim();
    const password = e.target.password.value.trim();

    if (!username || !password) {
        alert('Please enter both username and password.');
        return;
    }
    const formData = new FormData(loginForm);
    formData.set("username", username);
    formData.set("password", password);
    formData.append("function", fetchAdminlog);

    try {
        const response = await fetch('/app/model/dbcheck.php', {
            method: 'POST',
            body: formData
        })
            .then((res) => res.text())
            .then((res) => {
                if (res.startsWith("success:")) {
                    window.location.href = '/admin/adminDashboard';
                } else if (res.startsWith("error:")) {
                    alert(res.replace("error:", "").trim());
                } else {
                    console.error("Unexpected response:", res);
                }
            })
            .catch((error) => console.error("Error during suspension:", error));
    }
    catch (e) {
        console.error("err : ", e);
    }
});