var swiper = new Swiper(".casesSwiper", {
    slidesPerView: 2,
    grid: {
        rows: 2,
    },
    spaceBetween: 30,
    // autoHeight: true, // Автоматическая высота
    pagination: {
        el: ".swiper-cases .swiper-pagination",
        clickable: true,
    },
    breakpoints: {
        // Для экранов 768px и меньше
        0: { // от 0 до 768px
            slidesPerView: 1,
            grid: {
                rows: 2,
            },
            autoHeight: true, // Включаем авто-высоту для мобильных
            spaceBetween: 0, // Можно уменьшить отступ для мобильных
        },
        769: { // от 769px и выше
            slidesPerView: 2,
            grid: {
                rows: 2,
            },
            spaceBetween: 30,
        }
    }
});
