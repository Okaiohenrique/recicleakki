<?php
session_start();
require_once "../conexao.php";

if (!isset($_SESSION["usuario_id"])) {
    header("Location: login.php");
    exit();
}

$usuario_id = $_SESSION["usuario_id"];

// Busca a coleta mais recente do usuário
$sql = $conexao->prepare("
    SELECT *
    FROM coleta
    WHERE usuario_id = ?
    ORDER BY id DESC
    LIMIT 1
");

$sql->bind_param("i", $usuario_id);
$sql->execute();
$result = $sql->get_result();
$coleta = $result->fetch_assoc();

// Para simulação, se não houver coleta, criamos uma fictícia
$simulacao = false;
if (!$coleta) {
    $simulacao = true;
    $coleta = [
        "status" => "pendente",
        "localizacao" => "Rua das Flores, 123 - Centro",
        "nivel_lixo" => "alto",
        "observacao" => "Coleta de plástico e papel",
        "aviso_data" => date("d/m/Y"),
        "coletor_nome" => "João Silva",
        "coletor_telefone" => "(11) 99999-8888",
        "previsao_chegada" => "30-45 minutos",
        "veiculo" => "Caminhão Verde - Placa ABC1234",
    ];
}
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Status da Coleta - RecicleAkki</title>
    <link rel="stylesheet" href="/recicleakki/public/css/status_coleta.css">
    <link rel="stylesheet" href="/recicleakki/public/css/header.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body class="status-coleta-page">

    <!-- HEADER PADRÃO IGUAL ÀS OUTRAS TELAS -->
    <?php include "header.php"; ?>

    <div class="coleta-container">
        <h2><i class="fas fa-truck-loading"></i> Status da Coleta</h2>

        <?php if ($simulacao): ?>
            <div class="alert alert-info">
                <i class="fas fa-info-circle"></i>
                <p><strong>DEMONSTRAÇÃO:</strong> Esta é uma simulação de como o sistema funcionará. Quando você solicitar uma coleta real, essas informações serão preenchidas automaticamente.</p>
            </div>
        <?php endif; ?>

        <div class="status-box <?php echo $coleta["status"]; ?>">
            <h3>Status atual:</h3>
            <p class="status-text">
                <i class="fas
                    <?php switch ($coleta["status"]) {
                        case "pendente":
                            echo "fa-clock";
                            break;
                        case "agendado":
                            echo "fa-calendar-check";
                            break;
                        case "a_caminho":
                            echo "fa-truck-moving";
                            break;
                        case "realizado":
                            echo "fa-check-circle";
                            break;
                        default:
                            echo "fa-info-circle";
                    } ?>
                "></i>
                <?php echo ucfirst(str_replace("_", " ", $coleta["status"])); ?>
            </p>

            <div class="status-info">
                <p><strong><i class="fas fa-map-marker-alt"></i> Localização:</strong> <?php echo $coleta[
                    "localizacao"
                ]; ?></p>
                <p><strong><i class="fas fa-trash-alt"></i> Nível da lixeira:</strong> <?php echo ucfirst(
                    str_replace("_", " ", $coleta["nivel_lixo"]),
                ); ?></p>

                <?php if (!empty($coleta["observacao"])): ?>
                    <p><strong><i class="fas fa-sticky-note"></i> Observação:</strong> <?php echo $coleta[
                        "observacao"
                    ]; ?></p>
                <?php endif; ?>

                <p><strong><i class="fas fa-calendar-day"></i> Data de solicitação:</strong> <?php echo $coleta[
                    "aviso_data"
                ]; ?></p>

                <?php if (
                    $coleta["status"] == "a_caminho" ||
                    $coleta["status"] == "realizado"
                ): ?>
                    <p><strong><i class="fas fa-user"></i> Coletor:</strong> <?php echo $coleta[
                        "coletor_nome"
                    ] ?? "Aguardando definição"; ?></p>
                    <p><strong><i class="fas fa-phone"></i> Telefone do coletor:</strong> <?php echo $coleta[
                        "coletor_telefone"
                    ] ?? "A definir"; ?></p>
                    <p><strong><i class="fas fa-truck"></i> Veículo:</strong> <?php echo $coleta[
                        "veiculo"
                    ] ?? "A definir"; ?></p>
                <?php endif; ?>

                <?php if ($coleta["status"] == "a_caminho"): ?>
                    <p><strong><i class="fas fa-clock"></i> Previsão de chegada:</strong> <span class="previsao"><?php echo $coleta[
                        "previsao_chegada"
                    ] ?? "Em breve"; ?></span></p>
                <?php endif; ?>
            </div>
        </div>

        <!-- SIMULAÇÃO INTERATIVA -->
        <div class="simulacao-card">
            <h3><i class="fas fa-play-circle"></i> Simule o Progresso da Coleta</h3>
            <p>Clique nos botões abaixo para simular como o status muda durante o processo de coleta:</p>

            <div class="botoes-simulacao">
                <button class="btn-simulacao" data-status="pendente">
                    <i class="fas fa-clock"></i> Pendente
                </button>
                <button class="btn-simulacao" data-status="agendado">
                    <i class="fas fa-calendar-check"></i> Agendado
                </button>
                <button class="btn-simulacao" data-status="a_caminho">
                    <i class="fas fa-truck-moving"></i> A Caminho
                </button>
                <button class="btn-simulacao" data-status="realizado">
                    <i class="fas fa-check-circle"></i> Realizado
                </button>
            </div>

            <p class="dica-simulacao">
                <i class="fas fa-lightbulb"></i> No sistema real, o status mudará automaticamente quando o coletor atualizar o processo.
            </p>
        </div>

        <h3><i class="fas fa-road"></i> Progresso da Coleta</h3>

        <div class="progress-container">
            <div class="step <?php echo $coleta["status"] != "pendente"
                ? "done"
                : "active"; ?>" id="step1">
                <span><i class="fas fa-check"></i> Aprovado</span>
            </div>

            <div class="step <?php echo $coleta["status"] == "agendado" ||
            $coleta["status"] == "a_caminho" ||
            $coleta["status"] == "realizado"
                ? "done"
                : ($coleta["status"] == "pendente"
                    ? ""
                    : "active"); ?>" id="step2">
                <span><i class="fas fa-calendar"></i> Agendado</span>
            </div>

            <div class="step <?php echo $coleta["status"] == "a_caminho" ||
            $coleta["status"] == "realizado"
                ? "done"
                : ($coleta["status"] == "agendado"
                    ? "active"
                    : ""); ?>" id="step3">
                <span><i class="fas fa-truck-moving"></i> A Caminho</span>
            </div>

            <div class="step <?php echo $coleta["status"] == "realizado"
                ? "done"
                : ($coleta["status"] == "a_caminho"
                    ? "active"
                    : ""); ?>" id="step4">
                <span><i class="fas fa-flag-checkered"></i> Coleta Realizada</span>
            </div>
        </div>

        <!-- TIMELINE DETALHADA -->
        <div class="timeline">
            <h3><i class="fas fa-history"></i> Histórico de Atualizações</h3>

            <div class="timeline-item <?php echo $coleta["status"] == "pendente"
                ? "active"
                : "done"; ?>">
                <div class="timeline-icon">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="timeline-content">
                    <h4>Solicitação Recebida</h4>
                    <p>Sua solicitação de coleta foi registrada com sucesso.</p>
                    <span class="timeline-time">Hoje, <?php echo date(
                        "H:i",
                    ); ?></span>
                </div>
            </div>

            <div class="timeline-item <?php echo $coleta["status"] ==
                "agendado" ||
            $coleta["status"] == "a_caminho" ||
            $coleta["status"] == "realizado"
                ? "done"
                : ""; ?>">
                <div class="timeline-icon">
                    <i class="fas fa-calendar-alt"></i>
                </div>
                <div class="timeline-content">
                    <h4>Coleta Agendada</h4>
                    <p>A coleta foi agendada para o período da manhã.</p>
                    <span class="timeline-time"><?php echo $coleta["status"] ==
                        "agendado" ||
                    $coleta["status"] == "a_caminho" ||
                    $coleta["status"] == "realizado"
                        ? "Hoje, 09:00"
                        : "Aguardando..."; ?></span>
                </div>
            </div>

            <div class="timeline-item <?php echo $coleta["status"] ==
                "a_caminho" || $coleta["status"] == "realizado"
                ? "done"
                : ""; ?>">
                <div class="timeline-icon">
                    <i class="fas fa-truck"></i>
                </div>
                <div class="timeline-content">
                    <h4>Coletor a Caminho</h4>
                    <p>Nosso coletor saiu para buscar seus recicláveis.</p>
                    <span class="timeline-time"><?php echo $coleta["status"] ==
                        "a_caminho" || $coleta["status"] == "realizado"
                        ? "Hoje, 10:30"
                        : "Aguardando..."; ?></span>
                </div>
            </div>

            <div class="timeline-item <?php echo $coleta["status"] ==
            "realizado"
                ? "done"
                : ""; ?>">
                <div class="timeline-icon">
                    <i class="fas fa-check-double"></i>
                </div>
                <div class="timeline-content">
                    <h4>Coleta Realizada</h4>
                    <p>Seus recicláveis foram coletados com sucesso!</p>
                    <span class="timeline-time"><?php echo $coleta["status"] ==
                    "realizado"
                        ? "Hoje, 11:15"
                        : "Aguardando..."; ?></span>
                </div>
            </div>
        </div>

        <!-- INFORMAÇÕES ADICIONAIS -->
        <div class="info-extra">
            <h3><i class="fas fa-info-circle"></i> Como funciona?</h3>
            <div class="info-grid">
                <div class="info-item">
                    <i class="fas fa-mobile-alt"></i>
                    <h4>Acompanhe em tempo real</h4>
                    <p>Receba notificações sobre cada atualização do status da sua coleta.</p>
                </div>
                <div class="info-item">
                    <i class="fas fa-clock"></i>
                    <h4>Horário flexível</h4>
                    <p>Escolha o melhor horário para a coleta dos seus recicláveis.</p>
                </div>
                <div class="info-item">
                    <i class="fas fa-coins"></i>
                    <h4>Ganhe RecicleCoins</h4>
                    <p>Cada coleta realizada gera RecicleCoins para sua carteira.</p>
                </div>
            </div>
        </div>

    </div>
    <footer class="footer">
        <p>© 2025 RecicleAkki — Todos os direitos reservados. <i class="fas fa-heart" style="color: #e63946;"></i></p>
    </footer>

    <script>
        // Script para simulação interativa
        document.addEventListener('DOMContentLoaded', function() {
            // Elementos da simulação
            const botoesSimulacao = document.querySelectorAll('.btn-simulacao');
            const statusBox = document.querySelector('.status-box');
            const statusText = document.querySelector('.status-text');
            const steps = document.querySelectorAll('.step');
            const timelineItems = document.querySelectorAll('.timeline-item');

            // Dados de simulação
            const simulacaoDados = {
                pendente: {
                    texto: "Pendente",
                    icone: "fa-clock",
                    cor: "warning",
                    infoExtra: ""
                },
                agendado: {
                    texto: "Agendado",
                    icone: "fa-calendar-check",
                    cor: "secondary",
                    infoExtra: "A coleta foi agendada para amanhã às 10:00"
                },
                a_caminho: {
                    texto: "A Caminho",
                    icone: "fa-truck-moving",
                    cor: "primary",
                    infoExtra: "Coletor: João Silva | Previsão: 30 minutos"
                },
                realizado: {
                    texto: "Realizado",
                    icone: "fa-check-circle",
                    cor: "success",
                    infoExtra: "Coleta finalizada às 11:15"
                }
            };

            // Função para atualizar a simulação
            function atualizarSimulacao(status) {
                const dados = simulacaoDados[status];

                // Atualizar status box
                statusBox.className = 'status-box ' + status;
                statusText.innerHTML = `<i class="fas ${dados.icone}"></i> ${dados.texto}`;

                // Atualizar progresso
                steps.forEach((step, index) => {
                    step.classList.remove('done', 'active');

                    // Atualizar cada passo baseado no status
                    switch(status) {
                        case 'pendente':
                            if (index === 0) step.classList.add('active');
                            break;
                        case 'agendado':
                            if (index <= 1) step.classList.add('done');
                            if (index === 1) step.classList.add('active');
                            break;
                        case 'a_caminho':
                            if (index <= 2) step.classList.add('done');
                            if (index === 2) step.classList.add('active');
                            break;
                        case 'realizado':
                            steps.forEach(s => s.classList.add('done'));
                            break;
                    }
                });

                // Atualizar timeline
                timelineItems.forEach((item, index) => {
                    item.classList.remove('done', 'active');

                    // Lógica baseada no status
                    const statusOrder = ['pendente', 'agendado', 'a_caminho', 'realizado'];
                    const currentIndex = statusOrder.indexOf(status);

                    if (index <= currentIndex) {
                        item.classList.add('done');
                    }
                    if (index === currentIndex) {
                        item.classList.add('active');
                    }
                });

                // Efeito visual
                statusBox.style.transform = 'scale(1.02)';
                setTimeout(() => {
                    statusBox.style.transform = 'scale(1)';
                }, 200);

                // Feedback para o usuário
                console.log(`Status alterado para: ${dados.texto}`);
            }

            // Adicionar eventos aos botões
            botoesSimulacao.forEach(botao => {
                botao.addEventListener('click', function() {
                    const status = this.getAttribute('data-status');
                    atualizarSimulacao(status);

                    // Feedback visual
                    botoesSimulacao.forEach(b => b.classList.remove('ativo'));
                    this.classList.add('ativo');
                });
            });

            // Animação inicial
            if (statusBox) {
                statusBox.style.opacity = '0';
                statusBox.style.transform = 'translateY(20px)';

                setTimeout(() => {
                    statusBox.style.transition = 'all 0.5s ease';
                    statusBox.style.opacity = '1';
                    statusBox.style.transform = 'translateY(0)';
                }, 200);
            }
        });
    </script>

</body>

</html>
