document.addEventListener("DOMContentLoaded", () => {

    const loginForm = document.getElementById("loginForm");
    loginForm.addEventListener("submit", function (e) {
        e.preventDefault();

        const formData = new FormData(loginForm);

        fetch("/home/log/save_login.php", {
            method: "POST",
            body: formData,
        })
            .then((res) => res.text())
            .then((res) => {
                if (res === "success") {
                    alert("Login successful!");
                    window.location.href = "/premium/allpremiumproducts";
                } else {
                    alert(res);
                }
            })
            .catch((error) => console.error("Error during login:", error));
    });
});