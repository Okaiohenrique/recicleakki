// Seleciona todos os cards de produtos
const productCards = document.querySelectorAll(".product-card");

// Adiciona uma interação de clique
productCards.forEach(card => {
    card.addEventListener("click", () => {
        card.classList.add("clicked");

        // Remove após animação
        setTimeout(() => {
            card.classList.remove("clicked");
        }, 200);
    });
});
