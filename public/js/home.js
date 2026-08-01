function scrollToSection(sectionId) {
    var element = document.getElementById(sectionId);
    if (element) {
        var offset = 70;
        var elementPosition = element.getBoundingClientRect().top + window.scrollY;
        window.scrollTo({ top: elementPosition - offset, behavior: 'smooth' });
    }
}
document.addEventListener("DOMContentLoaded", function () {
    const carousel = document.getElementById("mainCarousel");
    const thumbs = document.querySelectorAll(".carousel-thumb");

    function setActiveThumb(idx) {
        thumbs.forEach((t, i) => t.classList.toggle("active", i === idx));
    }

    thumbs.forEach((thumb, idx) => {
        thumb.addEventListener("click", () => setActiveThumb(idx));
    });
});