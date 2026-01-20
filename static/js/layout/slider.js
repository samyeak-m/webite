var slideIndex = 1;

function plusSlides(n) {
    showSlides(slideIndex += n);
}

function showSlides(n) {
    const slides = document.getElementsByClassName("mySlides");
    if (slides.length === 0) return;

    if (n > slides.length) slideIndex = 1;
    if (n < 1) slideIndex = slides.length;

    for (let i = 0; i < slides.length; i++) {
        slides[i].style.display = "none";
    }

    slides[slideIndex - 1].style.display = "block";
}

setInterval(() => plusSlides(1), 5000);

document.addEventListener("DOMContentLoaded", async function () {
    try {

        const response = await fetch("/app/model/dbfetch.php?function=" + fetchSliderimage);
        if (!response.ok) throw new Error(`HTTP error! status: ${response.status}`);

        const sliderData = await response.json();
        if (Array.isArray(sliderData) && sliderData.length > 0) {
            const isMobile = window.innerWidth <= 768;
            const slideshowContainer = document.querySelector(".slideshow-container");

            sliderData.forEach((slider, index) => {
                if ((isMobile && slider.type === "mobile") || (!isMobile && slider.type === "desktop")) {
                    const slideDiv = document.createElement("div");
                    slideDiv.className = "mySlides slide";

                    slideDiv.innerHTML = `
                        <img loading="lazy" class="slider-image" src="${slider.image_url}" alt="Slider ${index + 1}" onerror="this.src='static/img/errorimg.png'; this.alt='Error Image';">
                    `;

                    slideshowContainer.appendChild(slideDiv);
                }
            });

            showSlides(slideIndex);
        } else {
            console.warn("No slider data found.");
        }
    } catch (error) {
        console.error("Error fetching slider data:", error);
    }
});