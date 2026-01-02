<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sobre Nós - RecicleAkki</title>
    <link rel="stylesheet" href="/recicleakki/public/css/objetivo.css">
    <link rel="stylesheet" href="/recicleakki/public/css/header.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

</head>
<body>
    <?php include "header.php"; ?>

    <main>
        <img class="title-ilustration about-us" src="../public/images/title-about-us.svg" alt="Conheça um pouco sobre a nossa história">

        <div class="about-text">
            Acreditamos em um futuro mais sustentável e acessível para todos. Nosso projeto nasceu com o propósito de transformar resíduos em valor e conectar pessoas em uma corrente do bem.<br>
            <br>
            Com nossa plataforma, você pode doar materiais recicláveis — como plástico, papel, vidro ou metal — e, em troca, receber moedas verdes que são convertidas em descontos e produtos exclusivos em nossa loja online. Cada doação é um passo para reduzir o lixo no planeta e apoiar artistas e marcas que criam peças únicas a partir de materiais reutilizados.<br>
            <br>
            Aqui, o ciclo se completa: você contribui com a preservação ambiental, ganha créditos sustentáveis e ainda incentiva a economia criativa. É simples, gratificante e cheio de significado. <br>
            <br>
            Nosso objetivo é tornar a reciclagem um hábito recompensador, impulsionar a arte sustentável e fortalecer uma comunidade que cuida do meio ambiente enquanto valoriza a criatividade.<br><br>
                Juntos, transformamos o que iria para o lixo em oportunidade, e cada pequeno gesto constrói um mundo mais limpo e inspirador.
            <br><br>
                Sua doação vira arte. Sua atitude, revolução.
            <!-- <a href="login.php">Junte-se</a> a nós nessa missão e faça parte da mudança! -->
        </div>

        <div class="mission-section">
            <div class="mission-card">
                <i class="fas fa-recycle"></i>
                <h3>Missão Sustentável</h3>
                <p>Transformar resíduos em oportunidades, conectando arte, sustentabilidade e comunidade.</p>
            </div>

            <div class="mission-card">
                <i class="fas fa-palette"></i>
                <h3>Arte com Propósito</h3>
                <p>Dar voz e espaço para artistas que transformam o ordinário em extraordinário.</p>
            </div>

            <div class="mission-card">
                <i class="fas fa-handshake"></i>
                <h3>Comunidade Verde</h3>
                <p>Criar uma rede de pessoas comprometidas com um futuro mais limpo e criativo.</p>
            </div>
        </div>
    </main>

    <footer class="footer">
        <p>© 2025 RecicleAkki — Todos os direitos reservados. <i class="fas fa-heart" style="color: #e63946;"></i></p>
    </footer>

    <script>
        // Animação suave para os cards
        document.addEventListener('DOMContentLoaded', function() {
            const missionCards = document.querySelectorAll('.mission-card');
            missionCards.forEach((card, index) => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(20px)';

                setTimeout(() => {
                    card.style.transition = 'all 0.5s ease';
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                }, 200 + (index * 100));
            });
        });
    </script>
</body>
</html>
