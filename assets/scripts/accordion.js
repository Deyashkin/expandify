// const accordion = document.querySelector(".accordion");
//
// accordion.addEventListener("click", (e) => {
//     const activePanel = e.target.closest(".accordion-panel");
//     if (!activePanel) return;
//     toggleAccordion(activePanel);
// });
//
// function toggleAccordion(panelToActivate) {
//     const activeButton = panelToActivate.querySelector("button");
//     const activePanel = panelToActivate.querySelector(".accordion-content");
//     const activePanelIsOpened = activeButton.getAttribute("aria-expanded");
//
//     if (activePanelIsOpened === "true") {
//         panelToActivate
//             .querySelector("button")
//             .setAttribute("aria-expanded", false);
//
//         panelToActivate
//             .querySelector(".accordion-content")
//             .setAttribute("aria-hidden", true);
//     } else {
//         panelToActivate.querySelector("button").setAttribute("aria-expanded", true);
//
//         panelToActivate
//             .querySelector(".accordion-content")
//             .setAttribute("aria-hidden", false);
//     }
// }

document.addEventListener("DOMContentLoaded", () => {
    const accordion = document.querySelector(".accordion");
    if (!accordion) return; // Если элемент отсутствует, ничего не делаем

    accordion.addEventListener("click", (e) => {
        const activePanel = e.target.closest(".accordion-panel");
        if (!activePanel) return;
        toggleAccordion(activePanel);
    });

    function toggleAccordion(panelToActivate) {
        const button = panelToActivate.querySelector("button");
        const panelContent = panelToActivate.querySelector(".accordion-content");
        const isOpened = button.getAttribute("aria-expanded") === "true";

        // Закрываем все панели
        document.querySelectorAll(".accordion-panel").forEach(panel => {
            panel.querySelector("button").setAttribute("aria-expanded", false);
            panel.querySelector(".accordion-content").setAttribute("aria-hidden", true);
        });

        // Если выбранная панель была закрыта, открываем её
        if (!isOpened) {
            button.setAttribute("aria-expanded", true);
            panelContent.setAttribute("aria-hidden", false);
        }
    }
});