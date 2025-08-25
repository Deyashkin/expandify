document.addEventListener('DOMContentLoaded', () => {
    const modalZoom = document.querySelector('.modal-zoom');
    const openZoomBtns = document.querySelectorAll('.modal-zoom-open');
    const formZoom = document.querySelector('.modal-zoom__form');

    openZoomBtns.forEach(btn => {
        btn.addEventListener('click', (e) => {
            e.preventDefault();
            modalZoom.classList.add('active');
        });
    });

    modalZoom.addEventListener('click', (e) => {
        if (!formZoom.contains(e.target)) {
            modalZoom.classList.remove('active');
        }
    });
});

document.addEventListener('DOMContentLoaded', () => {
    const modalOffer = document.querySelector('.modal-offer');
    const openOfferBtns = document.querySelectorAll('.modal-offer-open');
    const formOffer = document.querySelector('.modal-offer__form');

    openOfferBtns.forEach(btn => {
        btn.addEventListener('click', (e) => {
            e.preventDefault();
            modalOffer.classList.add('active');
        });
    });

    modalOffer.addEventListener('click', (e) => {
        if (!formOffer.contains(e.target)) {
            modalOffer.classList.remove('active');
        }
    });
});



