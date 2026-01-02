<?php
session_start(); ?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RecicleAkki - Produtos Sustentáveis</title>
    <link rel="stylesheet" href="/recicleakki/public/css/tela_principal.css">
    <link rel="stylesheet" href="/recicleakki/public/css/header.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>

    <!-- HEADER IGUAL AO DASHBOARD -->
    <?php include "header.php"; ?>
    <!-- HERO SECTION -->
    <section class="hero-lista">
        <h1>Produtos por Categoria</h1>
        <p>Escolha uma categoria e veja produtos sustentáveis selecionados especialmente para você.</p>
    </section>

    <!-- CATEGORIAS -->
    <div class="categories-list">
        <span class="category-item active" data-category="all">Todas</span>
        <span class="category-item" data-category="plastico"><i class="fas fa-wine-bottle"></i> Plástico</span>
        <span class="category-item" data-category="papel"><i class="fas fa-file-alt"></i> Papel</span>
        <span class="category-item" data-category="metal"><i class="fas fa-cube"></i> Metal</span>
        <span class="category-item" data-category="vidro"><i class="fas fa-glass-whiskey"></i> Vidro</span>
        <span class="category-item" data-category="eletronicos"><i class="fas fa-laptop"></i> Eletrônicos</span>
        <span class="category-item" data-category="organico"><i class="fas fa-apple-alt"></i> Orgânico</span>
        <span class="category-item" data-category="textil"><i class="fas fa-tshirt"></i> Têxtil</span>
        <span class="category-item" data-category="bateria"><i class="fas fa-battery-full"></i> Bateria</span>
        <span class="category-item" data-category="oleo"><i class="fas fa-oil-can"></i> Óleo</span>
    </div>

    <!-- PRODUTOS -->
    <section class="products-section">
        <h2 class="title">Produtos Sustentáveis </h2>
        <p class="filter-info" id="filterInfo">Mostrando todos os produtos</p>

        <div class="products-grid" id="productsGrid">

            <div class="product-card" data-type="plastico">
                <img src="../public/images/D_Q_NP_608950-MLB89168396994_082025-F.webp" alt="Adesivos para Lixeiras">
                <div class="product-info">
                    <h3>Adesivos para Lixeiras</h3>
                    <p>R$ 19,39</p>
                    <div class="category-badges">
                        <span class="category-badge">Plástico</span>
                    </div>
                    <a class="btn-ml" href="https://mercadolivre.com/sec/2F6QgLF" target="_blank">
                        <i class="fas fa-shopping-cart"></i> Comprar
                    </a>
                </div>
            </div>

            <div class="product-card" data-type="plastico">
                <img src="../public/images/gama-eco.jpg" alt="Sacola de Lixo Reforçada">
                <div class="product-info">
                    <h3>Sacola de Lixo Reforçada</h3>
                    <p>R$ 22,09</p>
                    <div class="category-badges">
                        <span class="category-badge">Plástico</span>
                    </div>
                    <a class="btn-ml" href="https://mercadolivre.com/sec/2pZZFJ7" target="_blank">
                        <i class="fas fa-shopping-cart"></i> Comprar
                    </a>
                </div>
            </div>

            <div class="product-card" data-type="plastico papel organico eletronicos">
                <img src="../public/images/lixeira-basculante-02.jpg" alt="Lixeira Reciclada">
                <div class="product-info">
                    <h3>Lixeira Reciclada</h3>
                    <p>R$ 639,92</p>
                    <div class="category-badges">
                        <span class="category-badge">Plástico</span>
                        <span class="category-badge">Papel</span>
                        <span class="category-badge">Orgânico</span>
                        <span class="category-badge">Eletrônicos</span>
                    </div>
                    <a class="btn-ml" href="https://mercadolivre.com/sec/1k7kp1m" target="_blank">
                        <i class="fas fa-shopping-cart"></i> Comprar
                    </a>
                </div>
            </div>

            <div class="product-card" data-type="metal">
                <img src="../public/images/D_NQ_NP_2X_898517-MLA96145932169_102025-F.webp" alt="Amassador de Lata">
                <div class="product-info">
                    <h3>Amassador de Lata</h3>
                    <p>R$ 14,90</p>
                    <div class="category-badges">
                        <span class="category-badge">Metal</span>
                    </div>
                    <a class="btn-ml" href="https://mercadolivre.com/sec/1H3rN4n" target="_blank">
                        <i class="fas fa-shopping-cart"></i> Comprar
                    </a>
                </div>
            </div>

            <div class="product-card" data-type="papel">
                <img src="../public/images/D_NQ_NP_2X_655538-MLA95669068496_102025-F.webp" alt="Papel Sulfite Reciclado">
                <div class="product-info">
                    <h3>Papel Sulfite Reciclado</h3>
                    <p>R$ 65,76</p>
                    <div class="category-badges">
                        <span class="category-badge">Papel</span>
                    </div>
                    <a class="btn-ml" href="https://mercadolivre.com/sec/31Yh8c2" target="_blank">
                        <i class="fas fa-shopping-cart"></i> Comprar
                    </a>
                </div>
            </div>

            <!-- Produtos adicionais para demonstração -->
            <div class="product-card" data-type="vidro">
                <img src="../public/images/placeholder-vidro.jpg" alt="Potes de Vidro Reutilizáveis">
                <div class="product-info">
                    <h3>Potes de Vidro Reutilizáveis</h3>
                    <p>R$ 45,90</p>
                    <div class="category-badges">
                        <span class="category-badge">Vidro</span>
                    </div>
                    <a class="btn-ml" href="#" target="_blank">
                        <i class="fas fa-shopping-cart"></i> Comprar
                    </a>
                </div>
            </div>

            <div class="product-card" data-type="eletronicos">
                <img src="../public/images/placeholder-eletronicos.jpg" alt="Carregador Solar">
                <div class="product-info">
                    <h3>Carregador Solar Portátil</h3>
                    <p>R$ 89,90</p>
                    <div class="category-badges">
                        <span class="category-badge">Eletrônicos</span>
                    </div>
                    <a class="btn-ml" href="#" target="_blank">
                        <i class="fas fa-shopping-cart"></i> Comprar
                    </a>
                </div>
            </div>

        </div>
    </section>

    <footer class="footer">
        <p>© 2025 RecicleAkki — Todos os direitos reservados. <i class="fas fa-heart" style="color: #e63946;"></i></p>
    </footer>

    <script>
        // Filtro de categorias
        document.addEventListener('DOMContentLoaded', function() {
            const categoryItems = document.querySelectorAll('.category-item');
            const productCards = document.querySelectorAll('.product-card');
            const filterInfo = document.getElementById('filterInfo');

            // Função para filtrar produtos
            function filterProducts(category) {
                let visibleCount = 0;

                productCards.forEach(card => {
                    if (category === 'all' || card.getAttribute('data-type').includes(category)) {
                        card.style.display = 'flex';
                        visibleCount++;
                    } else {
                        card.style.display = 'none';
                    }
                });

                // Atualizar informação do filtro
                if (category === 'all') {
                    filterInfo.textContent = `Mostrando todos os ${visibleCount} produtos`;
                } else {
                    const categoryName = document.querySelector(`[data-category="${category}"]`).textContent.trim();
                    filterInfo.textContent = `Mostrando ${visibleCount} produtos na categoria: ${categoryName}`;
                }

                // Atualizar categoria ativa
                categoryItems.forEach(item => {
                    item.classList.remove('active');
                });
                document.querySelector(`[data-category="${category}"]`).classList.add('active');
            }

            // Adicionar eventos de clique nas categorias
            categoryItems.forEach(item => {
                item.addEventListener('click', function() {
                    const category = this.getAttribute('data-category');
                    filterProducts(category);
                });
            });

            // Inicializar com todos os produtos visíveis
            filterProducts('all');

            // Adicionar placeholder para imagens quebradas
            document.querySelectorAll('img').forEach(img => {
                img.addEventListener('error', function() {
                    this.src = 'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjgwIiBoZWlnaHQ9IjIwMCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cmVjdCB3aWR0aD0iMTAwJSIgaGVpZ2h0PSIxMDAlIiBmaWxsPSIjZThmNWYwIi8+PHRleHQgeD0iNTAlIiB5PSI1MCUiIGZvbnQtZmFtaWx5PSJBcmlhbCwgc2Fucy1zZXJpZiIgZm9udC1zaXplPSIxNCIgZmlsbD0iIzJlYmY4NSIgdGV4dC1hbmNob3I9Im1pZGRsZSIgZHk9Ii4zZW0iPlByb2R1dG8gU3VzdGVudMOhdmVsPC90ZXh0Pjwvc3ZnPg==';
                    this.alt = 'Imagem do produto sustentável';
                });
            });
        });
    </script>
</body>
</html>
