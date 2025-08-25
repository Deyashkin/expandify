var swiper = new Swiper(".reviewsSwiper", {
    slidesPerView: 2,
    spaceBetween: 40,
    pagination: {
        el: ".swiper-reviews .swiper-pagination",
        clickable: true,
    },
    breakpoints: {
        0: {
            slidesPerView: 1,
            spaceBetween: 20,
        },
        968: {
            slidesPerView: 2,
            spaceBetween: 40,
        }
    }
});
