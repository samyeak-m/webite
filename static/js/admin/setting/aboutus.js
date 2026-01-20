document.addEventListener("DOMContentLoaded", function () {
  const aboutForm = document.getElementById("aboutusForm");
  const aboutLogoPreview = document.getElementById("about-logo-preview");
  const ownerLogoPreview = document.getElementById("owner-logo-preview");
  const aboutUsMessage = document.getElementById("aboutUsMessage");
  const proprieterName = document.getElementById("proprieter-name");
  const proprieterMessage = document.getElementById("proprieterMessage");

  let aboutId = null;

  async function fetchAboutUs() {
    try {
      const response = await fetch(
        `/app/model/dbfetch.php?function=` + fetchAbout
      );
      if (!response.ok)
        throw new Error(`HTTP error! Status: ${response.status}`);
      const data = await response.json();

      if (data && data.length > 0) {
        const aboutData = data[0];
        aboutId = aboutData.about_id || null;
        aboutUsMessage.value = aboutData.Aboutus || "";
        proprieterName.value = aboutData.Proprieter_name || "";
        proprieterMessage.value = aboutData.Proprieter_message || "";

        if (aboutData.about_image) {
          aboutLogoPreview.src = aboutData.about_image;
          aboutLogoPreview.dataset.path = aboutData.about_image;
          aboutLogoPreview.style.display = "block";
        } else {
          aboutLogoPreview.src = "";
          aboutLogoPreview.dataset.path = "";
          aboutLogoPreview.style.display = "none";
        }

        if (aboutData.Proprieter_image) {
          ownerLogoPreview.src = aboutData.Proprieter_image;
          ownerLogoPreview.dataset.path = aboutData.Proprieter_image;
          ownerLogoPreview.style.display = "block";
        } else {
          ownerLogoPreview.src = "";
          ownerLogoPreview.dataset.path = "";
          ownerLogoPreview.style.display = "none";
        }
      }
    } catch (error) {
      alert("Failed to fetch About Us data.");
    }
  }

  fetchAboutUs();

  aboutForm.addEventListener("submit", async function (e) {
    e.preventDefault();

    if (
      !aboutUsMessage.value.trim() ||
      !proprieterName.value.trim() ||
      !proprieterMessage.value.trim()
    ) {
      alert("Please fill in all required fields.");
      return;
    }

    const aboutLogo = document.getElementById("about-logo");
    const ownerLogo = document.getElementById("company-owner-logo");
    const aboutLogoInput = Array.from(aboutLogo.files);
    const ownerLogoInput = Array.from(ownerLogo.files);

    let uploadedaboutimage;
    let uploadedProprieterImage;
    let failCount = 0;

    if (aboutLogoInput && aboutLogoInput.length > 0) {
      const aboutData = new FormData();
      aboutData.append("action", "uploadMedia");
      aboutData.append("targetSubDir", "AboutUs");
      aboutData.append("isPremium", "no");
      aboutLogoInput.forEach((file, index) => {
        aboutData.append(`file[${index}]`, file);
      });

      try {
        let uploadResult = await fetch("/app/controller/adminController.php", {
          method: "POST",
          body: aboutData,
        });
        const responseText = await uploadResult.text();
        let uploadJson;
        try {
          uploadJson = JSON.parse(responseText);
        } catch {
          failCount++;
        }
        if (uploadJson && uploadJson.status === "success") {
          uploadedaboutimage = uploadJson.path;
        } else {
          failCount++;
        }
      } catch {
        failCount++;
      }
    } else if (aboutLogoPreview.dataset.path) {
      uploadedaboutimage = aboutLogoPreview.dataset.path;
    }

    if (ownerLogoInput && ownerLogoInput.length > 0) {
      const ownerData = new FormData();
      ownerData.append("action", "uploadMedia");
      ownerData.append("targetSubDir", "AboutUs");
      ownerData.append("isPremium", "no");
      ownerLogoInput.forEach((img, num) => {
        ownerData.append(`file[${num}]`, img);
      });

      try {
        let uploadResult = await fetch("/app/controller/adminController.php", {
          method: "POST",
          body: ownerData,
        });
        const responseText = await uploadResult.text();
        let uploadJson;
        try {
          uploadJson = JSON.parse(responseText);
        } catch {
          failCount++;
        }
        if (uploadJson && uploadJson.status === "success") {
          uploadedProprieterImage = uploadJson.path;
        } else {
          failCount++;
        }
      } catch {
        failCount++;
      }
    } else if (ownerLogoPreview.dataset.path) {
      uploadedProprieterImage = ownerLogoPreview.dataset.path;
    }

    if (failCount > 0) {
      alert(`${failCount} image(s) failed to upload. Please fix and retry.`);
      return;
    }

    const formData = new FormData();
    formData.append("aboutus", aboutUsMessage.value.trim());
    formData.append("proprieter_name", proprieterName.value.trim());
    formData.append("proprieter_message", proprieterMessage.value.trim());
    formData.append("about_image", uploadedaboutimage);
    formData.append("proprieter_image", uploadedProprieterImage);

    let url = "/app/model/dbinsert.php";
    if (aboutId) {
      formData.append("id", aboutId);
      formData.append("function", updateAbout);
      url = "/app/model/dbupdate.php";
    } else {
      formData.append("function", insertAbout);
    }

    try {
      const response = await fetch(url, {
        method: "POST",
        body: formData,
      });

      const text = await response.text();
      if (text.startsWith("success:")) {
        alert(
          aboutId
            ? "About Us updated successfully!"
            : "About Us added successfully!"
        );
        window.location.reload();
      } else {
        alert("Error: " + text.replace("error:", "").trim());
      }
    } catch {
      alert("Network error. Please try again later.");
    }
  });

  window.previewImage = function (event, previewId) {
    const input = event.target;
    const preview = document.getElementById(previewId);

    if (input.files && input.files[0]) {
      const reader = new FileReader();
      reader.onload = function (e) {
        preview.src = e.target.result;
        preview.style.display = "block";
      };
      reader.readAsDataURL(input.files[0]);
    }
  };
});
