let slideIndex = 0;

function showSlides() {
    let slides = document.querySelectorAll(".slide");
    slides.forEach(slide => slide.classList.remove("active"));

    slideIndex = (slideIndex + 1) % slides.length;
    slides[slideIndex].classList.add("active");

    setTimeout(showSlides, 3000);
}

showSlides();
