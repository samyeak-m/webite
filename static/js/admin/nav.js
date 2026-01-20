const hamburgerButton = document.getElementById('hamburger-button');
const sidebar = document.querySelector('.sidebar');
const chevronButton = document.querySelectorAll('.chevronButton');

chevronButton.forEach((button) => {
    button.addEventListener("click", () => {
        if (button.closest('.sidebar')) {
            sidebar.classList.remove('active');
        }
    });
});

hamburgerButton.addEventListener("click", () => {
    sidebar.classList.toggle('active');
});

let touchStartX = 0;
let touchEndX = 0;
const threshold = 50;

function handleSwipeGesture() {
    if (touchEndX - touchStartX > threshold) {
        sidebar.classList.add('active');
    }
    if (touchStartX - touchEndX > threshold) {
        sidebar.classList.remove('active');
    }
}

document.getElementById('navLogout-button').addEventListener('click', function () {
    window.location.href = '/logout';
});

let mouseDown = false;
let mouseStartX = 0;
let mouseEndX = 0;
const dragThreshold = 80;

document.addEventListener('mousedown', (e) => {
    mouseDown = true;
    mouseStartX = e.screenX;
});

document.addEventListener('mouseup', (e) => {
    if (!mouseDown) return;
    mouseEndX = e.screenX;
    if (mouseEndX - mouseStartX > dragThreshold) {
        sidebar.classList.add('active');
    }
    if (mouseStartX - mouseEndX > dragThreshold) {
        sidebar.classList.remove('active');
    }
    mouseDown = false;
});

document.addEventListener('keydown', (e) => {
    if (e.ctrlKey && e.key.toLowerCase() === 'b') {
        sidebar.classList.toggle('active');
    }
});


document.addEventListener("DOMContentLoaded", async function () {
    try {
        const response = await fetch("/app/model/dbfetch.php?function=" + fetchCompanydetails);
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }

        const raw = await response.text();
        let data;

        try {
            data = JSON.parse(raw);
        } catch (e) {
            console.error("JSON parse error:", e);
            console.error("Raw response:", raw);
            return;
        }

        if (data && data.length > 0) {
            const company = data[0];
            const favicon = document.querySelector("link[rel*='icon']");
            const logoImg = document.querySelector("#navLogo img");

            if (company.company_logo) {
                if (logoImg) {
                    logoImg.src = company.company_logo.startsWith("/")
                        ? company.company_logo
                        : company.company_logo;
                    logoImg.alt = company.company_name || "Company Logo";
                }

                // Update the favicon
                if (favicon) {
                    favicon.href = company.company_logo.startsWith("/")
                        ? company.company_logo
                        : company.company_logo;
                }
            }
        } else {
            console.warn("No company data found.");
        }
    } catch (error) {
        console.error("Error fetching company data:", error);
    }
});
