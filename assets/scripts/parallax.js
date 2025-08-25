// window.addEventListener("scroll", function() {
//     // Сколько пикселей прокручено
//     const scrolled = window.scrollY;
//
//     // Получаем элементы
//     const imgBack = document.querySelector(".image-block__image-back");
//     const imgFront = document.querySelector(".image-block__image-front");
//
//     // Коэффициенты "скорости" параллакса
//     const speedBack = 0.3;   // "Задняя" картинка движется медленнее
//     const speedFront = 0.6;  // "Передняя" картинка движется быстрее
//
//     // Меняем позицию через translateY
//     imgBack.style.transform = `translate(-50%, ${scrolled * speedBack}px)`;
//     imgFront.style.transform = `translate(-50%, ${scrolled * speedFront}px)`;
// });
//



document.addEventListener("DOMContentLoaded", () => {
    window.addEventListener("scroll", () => {
        const scrollOffset = window.scrollY;
        const factor = 0.17;

        const backImg = document.querySelector(".image-block__image-back");
        const frontImg = document.querySelector(".image-block__image-front");

        if (backImg && frontImg) {
            backImg.style.transform = `translateX(-25%) translateY(calc(-70% - ${scrollOffset * factor}px))`;
            frontImg.style.transform = `translateX(25%) translateY(calc(10% + ${scrollOffset * factor}px))`;
        }
    });
});


