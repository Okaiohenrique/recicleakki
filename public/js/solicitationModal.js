document.addEventListener("DOMContentLoaded", () => {
    const solicitationModal = document.querySelector("body .solicitation-modal");
    const solicitationButtons = document.querySelectorAll(".header-content.dashboard a.solicitation");
    const closeButton = document.querySelector(".solicitation-close-button");

    solicitationButtons.forEach(button => {
        button.addEventListener("click", event => {
            event.preventDefault();
            if (solicitationModal.style.display === "none" || !solicitationModal.style.display) {
                setTimeout(() => {
                    solicitationModal.style.display = "flex";
                }, 400)
                document.querySelector("#activeNav").style.width = "0"
                document.querySelector("#activeNav ul").style.display = "none"
                document.querySelector("header .header-content .close-icon").style.display = "none"
            } else {
                solicitationModal.style.display = "none";
            }
        });
    });

    if (closeButton) {
        closeButton.addEventListener("click", () => {
            solicitationModal.style.display = "none";
        });
    }
});