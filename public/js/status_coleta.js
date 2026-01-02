document.addEventListener("DOMContentLoaded", () => {
    console.log("Status de coleta carregado.");

    const statusItems = document.querySelectorAll(".status-item");

    statusItems.forEach(item => {
        item.addEventListener("mouseover", () => {
            item.classList.add("hover");
        });

        item.addEventListener("mouseout", () => {
            item.classList.remove("hover");
        });
    });

    // Marcar automaticamente o status atual
    const statusAtual = document.querySelector(".status-atual");

    if (statusAtual) {
        statusAtual.classList.add("ativo");

        // animação de destaque
        statusAtual.style.transition = "0.4s";
        statusAtual.style.transform = "scale(1.05)";
        setTimeout(() => {
            statusAtual.style.transform = "scale(1)";
        }, 500);
    }
});
