// Slider-hero.js
document.addEventListener("DOMContentLoaded", function () {
    new Swiper(".heroSwiper", {
        spaceBetween: 100,
        effect: "fade",
        fadeEffect: {
            crossFade: true, // Полностью скрывает предыдущий слайд
        },
        loop: true, // Зацикливание слайдов
        navigation: {
            nextEl: ".swiper-button-next",
            prevEl: ".swiper-button-prev",
        },
        pagination: {
            el: ".swiper-pagination",
            clickable: true,
        },
        autoplay: {
            delay: 5000, // Задержка перед сменой слайда
        },
    });
});
