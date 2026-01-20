if (page !== 'All') {
  var header = document.getElementById("header");

  header.style.backgroundColor = "var(--headcolor)";
  header.style.backdropFilter = "blur(15px)";
}

(function () {
  let touchStartX = 0;
  let touchEndX = 0;
  const threshold = 70;

  const menuToggleInput = document.querySelector('.menuToggle input');
  const menu = document.querySelector('.menu');

  function handleGesture() {
    if (!menuToggleInput) return;
    if (touchStartX - touchEndX > threshold) {
      menuToggleInput.checked = true;
    }
    if (touchEndX - touchStartX > threshold) {
      menuToggleInput.checked = false;
    }
  }

  document.addEventListener('touchstart', function (e) {
    if (e.touches.length === 1) {
      touchStartX = e.touches[0].clientX;
    }
  });

  document.addEventListener('touchend', function (e) {
    if (e.changedTouches.length === 1) {
      touchEndX = e.changedTouches[0].clientX;
      if (!document.querySelector('.similar-con') && window.innerWidth <= 768) {
        handleGesture();
      }
    }
  });
})();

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
      return;
    }

    if (data && data.length > 0) {
      const company = data[0];
      const favicon = document.querySelector("link[rel*='icon']");
      const logoImg = document.getElementById("logo-img");

      if (company.company_logo) {
        logoImg.src = company.company_logo.startsWith("/")
          ? company.company_logo
          : company.company_logo;
        logoImg.alt = company.company_name || "Company Logo";
        favicon.href = company.company_logo.startsWith("/")
          ? company.company_logo
          : company.company_logo;
      }

      const footerPara = document.querySelector(".footpara");
      if (footerPara && company) {
        const { company_name, company_address, company_email, company_phone, company_number } = company;

        if (company_name || company_address || company_email || company_phone || company_number) {
          footerPara.innerHTML = `
           <strong style="color:#00000;">${company_name || ""}</strong><br />
            ${company_address || ""} || ${company_email || ""} ||<br>
            Tel.No. ${company_phone || ""} || Mobile No. ${company_number || ""}
          `;
        } else {
          console.warn("Fetched data is incomplete. Footer will not be updated.");
        }
      }

      const mapContainer = document.querySelector(".map");
      if (company.company_map) {
        if (company.company_map.startsWith("http")) {
          mapContainer.innerHTML = `
            <iframe 
              src="${company.company_map}" 
              width="600" 
              height="450" 
              style="border:0;" 
              allowfullscreen="" 
              loading="lazy" 
              referrerpolicy="no-referrer-when-downgrade">
            </iframe>
          `;
        } else {
          mapContainer.innerHTML = company.company_map;
        }
      } else {
        console.warn("No map URL found or iframe not found.");
        mapContainer.innerHTML = "<p>Map is not available at the moment.</p>";
      }

    } else {
      console.warn("No company data found.");
    }
  } catch (error) {
    console.error("Error fetching company data:", error);
  }
});

document.addEventListener('DOMContentLoaded', () => {
  const resetPasswordModal = document.getElementById('resetPasswordModal');
  const closeResetPasswordModalButton = document.getElementById('closeResetPasswordModal');
  const resetPasswordForm = document.getElementById('resetPasswordForm');

  const resetPasswordLinks = document.querySelectorAll('.resetPasswordLink');
  resetPasswordLinks.forEach(link => {
    link.addEventListener('click', (e) => {
      e.preventDefault();
      resetPasswordModal.style.display = 'block';
    });
  });

  closeResetPasswordModalButton.addEventListener('click', () => {
    resetPasswordModal.style.display = 'none';
  });

  window.addEventListener('click', (event) => {
    if (event.target === resetPasswordModal) {
      resetPasswordModal.style.display = 'none';
    }
  });

  resetPasswordForm.addEventListener('submit', async (e) => {
    e.preventDefault();

    const currentPassword = document.getElementById('currentPassword').value.trim();
    const newPassword = document.getElementById('newPassword').value.trim();
    const confirmNewPassword = document.getElementById('confirmNewPassword').value.trim();

    if (!currentPassword || !newPassword || !confirmNewPassword) {
      alert("All fields are required.");
      return;
    }
    if (currentPassword === newPassword) {
      alert("Current and new password cannot be same.");
      return;
    }

    if (newPassword !== confirmNewPassword) {
      alert("New password and confirm password do not match.");
      return;
    }

    const formData = new FormData();
    formData.append("id", userID);
    formData.append("currentPassword", currentPassword);
    formData.append("newPassword", newPassword);
    formData.append("function", resetPassword);

    try {
      const res = await fetch('/app/model/dbupdate.php', {
        method: 'POST',
        body: formData,
      });
      const text = await res.text();

      if (text.startsWith("success:")) {
        alert("Password reset successfully.");
        resetPasswordModal.style.display = 'none';
        resetPasswordForm.reset();
      } else if (text.startsWith("error:")) {
        alert(`Error: ${text.replace("error:", "").trim()}`);
      } else {
        console.error("Unexpected response:", text);
        alert("An unexpected error occurred. Please try again.");
      }
    } catch (error) {
      console.error("Error resetting password:", error);
      alert("Failed to reset password. Please try again.");
    }
  });
});