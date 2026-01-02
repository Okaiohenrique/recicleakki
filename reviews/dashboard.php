<?php
session_start();
include "../conexao.php";

// IGNORA LOGIN SE DEV MODE ATIVO
if (!isset($_SESSION["usuario_id"]) && !isset($_SESSION["dev_mode"])) {
    header("Location: ../login.php");
    exit();
}

// pega o ID do usuário logado
$usuario_id = $_SESSION["usuario_id"];

// ------------ SALDO DA CARTEIRA ----------------
$stmt = $conexao->prepare(
    "SELECT saldo FROM carteira_reciclecoin WHERE usuario_id = ?",
);
$stmt->bind_param("i", $usuario_id);
$stmt->execute();
$res = $stmt->get_result();

$saldo_reciclecoin = 0;
if ($res->num_rows > 0) {
    $row = $res->fetch_assoc();
    $saldo_reciclecoin = floatval($row["saldo"]);
}

// ------------ NÍVEL DO USUÁRIO ----------------
$stmt = $conexao->prepare(
    "SELECT nivel FROM nivel_lixo WHERE usuario_id = ? ORDER BY id DESC LIMIT 1",
);
$stmt->bind_param("i", $usuario_id);
$stmt->execute();
$result = $stmt->get_result();

// define o nível caso exista registro
$nivel = $result->num_rows > 0 ? $result->fetch_assoc()["nivel"] : 0;

// valores dinâmicos — depois você pode puxar do banco
$impacto = 32;
$pontos = 540;
$pedidos = 8;
$cupons = 2;
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RecicleAkki - E-commerce Sustentável</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../public/css/global.css">
    <link rel="stylesheet" href="../public/css/dashboard.css">
    <link rel="stylesheet" href="../public/css/header.css">
    <style>
        /* ESTILOS ADICIONAIS PARA O CARROSSEL */
        .carousel-container {
            max-width: 1200px;
            margin: 50px auto;
            padding: 0 20px;
            position: relative;
        }

        .carousel-container .title {
            text-align: center;
            margin-bottom: 30px;
            color: #2EBF85;
            font-size: 28px;
        }

        .carousel {
            position: relative;
            overflow: hidden;
            border-radius: 15px;
            background: #f8f9fa;
            padding: 20px 0;
        }

        .carousel-track {
            display: flex;
            transition: transform 0.5s ease-in-out;
            gap: 20px;
            padding: 0 60px;
        }

        .product {
            flex: 0 0 calc(100% / 3 - 14px);
            background: white;
            border-radius: 10px;
            padding: 20px;
            text-align: center;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            transition: transform 0.3s;
            min-height: 350px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .product:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }

        .product img {
            width: 100%;
            height: 180px;
            object-fit: cover;
            border-radius: 8px;
            margin-bottom: 15px;
        }

        .product h3 {
            color: #2EBF85;
            margin: 10px 0;
            font-size: 18px;
            min-height: 50px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .product p {
            font-size: 22px;
            font-weight: bold;
            color: #333;
            margin: 10px 0;
        }

        .product .btn-ml {
            display: inline-block;
            background: #2EBF85;
            color: white;
            padding: 10px 20px;
            border-radius: 25px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s;
            margin-top: 10px;
        }

        .product .btn-ml:hover {
            background: #25a56e;
            transform: scale(1.05);
        }

        .prev, .next {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            background: #2EBF85;
            color: white;
            border: none;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            font-size: 24px;
            cursor: pointer;
            z-index: 10;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s;
        }

        .prev:hover, .next:hover {
            background: #25a56e;
            transform: translateY(-50%) scale(1.1);
        }

        .prev { left: 10px; }
        .next { right: 10px; }

        .carousel-indicators {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-top: 20px;
        }

        .carousel-indicator {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: #ddd;
            cursor: pointer;
            transition: background 0.3s;
        }

        .carousel-indicator.active {
            background: #2EBF85;
        }

        @media (max-width: 1024px) {
            .product {
                flex: 0 0 calc(100% / 2 - 10px);
            }
        }

        @media (max-width: 768px) {
            .product {
                flex: 0 0 100%;
            }
            
            .prev, .next {
                width: 40px;
                height: 40px;
                font-size: 18px;
            }
            
            .carousel-track {
                padding: 0 50px;
            }
        }
    </style>
</head>
<body>

    <!-- HEADER PRINCIPAL -->
    <?php include "header.php"; ?>

    <!-- HERO SECTION -->
    <section class="hero">
        <div class="hero-content">
            <h1> Bem-vindo ao <span>RecicleAkki</span></h1>
            <p class="hero-sub">
                Um e-commerce sustentável criado para quem acredita que pequenas atitudes constroem um futuro melhor.
            </p>
            <p class="hero-desc">
                Aqui cada compra apoia iniciativas ambientais, incentiva o consumo consciente e reduz o impacto no planeta.
            </p>
            <a href="objetivo.php" class="btn-ml">
                Conheça nossa missão <i class="fas fa-heart"></i>
            </a>
        </div>
    </section>

    <!-- SESSÃO DE CONSCIENTIZAÇÃO -->
    <section class="container">
        <div class="banner-ambiental">
            <h2><i class="fas fa-hands-helping"></i> Juntos podemos mudar o futuro do planeta</h2>
            <p>
                Cada compra que você faz aqui contribui para um mundo mais limpo, justo e sustentável.
                Nosso e-commerce apoia iniciativas ambientais, incentiva o consumo consciente e oferece produtos que reduzem o impacto ambiental.
            </p>
            <a href="tela_principal.php" class="btn-ml">
                Saiba mais <i class="fas fa-arrow-right"></i>
            </a>
        </div>
    </section>

    <!-- RESUMO DO USUÁRIO -->
    <section class="resumo">
        <div class="card">
            <h3><i class="fas fa-recycle"></i> Seu Impacto</h3>
            <p><strong><?= $impacto ?> kg</strong> de resíduos reciclados</p>
        </div>

        <div class="card">
            <h3><i class="fas fa-seedling"></i> Pontos Verdes</h3>
            <p><strong><?= $pontos ?> pts</strong></p>
        </div>

        <div class="card">
            <h3><i class="fas fa-shopping-bag"></i> Compras Sustentáveis</h3>
            <p><strong><?= $pedidos ?></strong> pedidos</p>
        </div>

        <div class="card">
            <h3><i class="fas fa-ticket-alt"></i> Cupons</h3>
            <p><strong><?= $cupons ?></strong> disponíveis</p>
        </div>

        <!-- CARD RECICLECOIN -->
        <div class="card card-wallet">
            <div class="card-icon">
                <i class="fas fa-coins"></i>
            </div>

            <div class="card-content">
                <h3>RecicleCoin</h3>
                <span class="card-number">
                    <?= number_format($saldo_reciclecoin, 2, ",", ".") ?> RC
                </span>
                <a href="carteira.php" class="wallet-link">
                    Ver Carteira
                </a>
            </div>
        </div>
    </section>

    <!-- CARROSSEL DE PRODUTOS SUSTENTÁVEIS -->
    <section class="carousel-container">
        <h1 class="title">Produtos Sustentáveis em Destaque </h1>

        <div class="carousel">
            <button class="prev" id="prevBtn">&#10094;</button>

            <div class="carousel-track" id="carouselTrack">
                <!-- PRODUTO 1 -->
                <div class="product">
                    <img src="../public/images/hq720.jpg" alt="Kit Reciclagem Doméstica">
                    <h3>Kit Reciclagem Doméstica</h3>
                    <p>R$ 59,90</p>
                    <a href="https://http2.mlstatic.com/D_NQ_NP_2X_620344-MLB89205618288_082025-F-composteira-domestica-60-litros-preta-4-modulos-compostagem.webp" target="_blank" class="btn-ml">
                        <i class="fas fa-shopping-cart"></i> Comprar
                    </a>
                </div>

                <!-- PRODUTO 2 -->
                <div class="product">
                    <img src="../public/images/gama-eco.jpg" alt="Sacola de lixo Reciclavel">
                    <h3>Sacola de lixo Reciclável</h3>
                    <p>R$ 22,09</p>
                    <a href="https://mercadolivre.com/sec/2pZZFJ7" target="_blank" class="btn-ml">
                        <i class="fas fa-shopping-cart"></i> Comprar
                    </a>
                </div>

                <!-- PRODUTO 3 -->
                <div class="product">
                    <img src="../public/images/lixeira-basculante-02.jpg" alt="Lixeira 100% Reciclada">
                    <h3>Lixeira 100% Reciclada</h3>
                    <p>R$ 639,92</p>
                    <a href="https://mercadolivre.com/sec/1k7kp1m" target="_blank" class="btn-ml">
                        <i class="fas fa-shopping-cart"></i> Comprar
                    </a>
                </div>

                <!-- PRODUTO 4 -->
                <div class="product">
                    <img src="../public/images/15859379525e877e209eba0_1585937952_3x2_md.jpg" alt="Composteira Caseira">
                    <h3>Composteira Caseira</h3>
                    <p>R$ 119,90</p>
                    <a href="#" target="_blank" class="btn-ml">
                        <i class="fas fa-shopping-cart"></i> Comprar
                    </a>
                </div>

                <!-- PRODUTO 5 -->
                <div class="product">
                    <img src="../public/images/hq720.jpg" alt="Eco Copo Reutilizável">
                    <h3>Eco Copo Reutilizável</h3>
                    <p>R$ 24,90</p>
                    <a href="#" target="_blank" class="btn-ml">
                        <i class="fas fa-shopping-cart"></i> Comprar
                    </a>
                </div>
                
                <!-- PRODUTO 6 (adicionei mais um para testar o scroll) -->
                <div class="product">
                    <img src="../public/images/gama-eco.jpg" alt="Canudo de Inox">
                    <h3>Canudo de Inox Reutilizável</h3>
                    <p>R$ 39,90</p>
                    <a href="#" target="_blank" class="btn-ml">
                        <i class="fas fa-shopping-cart"></i> Comprar
                    </a>
                </div>
            </div>

            <button class="next" id="nextBtn">&#10095;</button>
        </div>
    </section>

    <footer class="footer">
        <p>© 2025 RecicleAkki — Todos os direitos reservados. <i class="fas fa-heart" style="color: #e63946;"></i></p>
    </footer>

    <script>
        // CARROSSEL SCRIPT
        document.addEventListener('DOMContentLoaded', function() {
            const carouselTrack = document.getElementById('carouselTrack');
            const products = document.querySelectorAll('.product');
            const prevBtn = document.getElementById('prevBtn');
            const nextBtn = document.getElementById('nextBtn');
            
            let currentIndex = 0;
            const productsPerView = getProductsPerView();
            
            // Configurar largura inicial dos produtos
            setupProductWidth();
            
            // Event listeners
            prevBtn.addEventListener('click', () => moveCarousel(-1));
            nextBtn.addEventListener('click', () => moveCarousel(1));
            
            // Função para mover o carrossel
            window.moveCarousel = function(direction) {
                const totalProducts = products.length;
                const maxIndex = Math.ceil(totalProducts / productsPerView) - 1;
                
                currentIndex += direction;
                
                // Loop infinito
                if (currentIndex < 0) {
                    currentIndex = maxIndex;
                } else if (currentIndex > maxIndex) {
                    currentIndex = 0;
                }
                
                updateCarousel();
            }
            
            // Função para atualizar a posição
            function updateCarousel() {
                const productWidth = products[0].offsetWidth + 20; // width + gap
                const translateX = -currentIndex * productWidth * productsPerView;
                
                carouselTrack.style.transform = `translateX(${translateX}px)`;
            }
            
            // Função para calcular produtos por view
            function getProductsPerView() {
                const width = window.innerWidth;
                if (width <= 768) return 1;
                if (width <= 1024) return 2;
                return 3;
            }
            
            // Função para ajustar largura
            function setupProductWidth() {
                const productsPerView = getProductsPerView();
                const productWidth = `calc(100% / ${productsPerView} - 14px)`;
                
                products.forEach(product => {
                    product.style.flex = `0 0 ${productWidth}`;
                });
                
                updateCarousel();
            }
            
            // Redimensionar janela
            window.addEventListener('resize', () => {
                setupProductWidth();
                updateCarousel();
            });
            
            // Auto play (opcional)
            setInterval(() => moveCarousel(1), 5000);
        });
    </script>
</body>
</html>