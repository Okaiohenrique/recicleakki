document.addEventListener("DOMContentLoaded", () => {
    console.log("Status da coleta carregado.");
});

/* Seu menu Mobile */
document.addEventListener("DOMContentLoaded", () => {
    document.querySelector(".menu-icon").addEventListener("click", () => {
        document.querySelector("#activeNav").style.width = "60%";
        setTimeout(() => {
            document.querySelector("#activeNav ul").style.display = "flex";
            document.querySelector("header .header-content .close-icon").style.display = "block";
        }, 200);
    });

    document.querySelector(".close-icon").addEventListener("click", () => {
        document.querySelector("#activeNav").style.width = "0";
        document.querySelector("#activeNav ul").style.display = "none";
        document.querySelector("header .header-content .close-icon").style.display = "none";
    });
});
