
document.addEventListener("DOMContentLoaded", () => {

    // Abrir menu lateral
    document.querySelector(".menu-icon").addEventListener("click", () => {
        document.querySelector("#activeNav").style.width = "60%";

        setTimeout(() => {
            document.querySelector("#activeNav ul").style.display = "flex";
            document.querySelector("header .header-content .close-icon").style.display = "block";
        }, 200);
    });

    // Fechar menu lateral
    document.querySelector(".close-icon").addEventListener("click", () => {
        document.querySelector("#activeNav").style.width = "0";
        document.querySelector("#activeNav ul").style.display = "none";
        document.querySelector("header .header-content .close-icon").style.display = "none";
    });
});

document.addEventListener("DOMContentLoaded", () => {

    const menuBtn = document.getElementById("menuBtn");
    const menuLinks = document.querySelector(".menu-links");

    if (menuBtn) {
        menuBtn.addEventListener("click", () => {
            menuLinks.classList.toggle("show");
        });
    }
});
