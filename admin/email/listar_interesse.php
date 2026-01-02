<?php
session_start();
require "../../conexao.php";

// Verifica se é admin
if (!isset($_SESSION["usuario_id"]) || $_SESSION["user_tipo"] !== "admin") {
    header("Location: ../index.php");
    exit();
}

// Consulta todos os registros enviados pelo formulário de interesse
$sql = $conexao->query("SELECT * FROM interesse ORDER BY criado_em DESC");

// Contadores para estatísticas
$total_interessados = $sql->num_rows;
$pendentes = $conexao
    ->query("SELECT COUNT(*) as total FROM interesse WHERE aprovado = 0")
    ->fetch_assoc()["total"];
$aprovados = $conexao
    ->query("SELECT COUNT(*) as total FROM interesse WHERE aprovado = 1")
    ->fetch_assoc()["total"];
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Interesse de Usuários - Recicleakki</title>
    <link rel="stylesheet" href="../css/listar_interesse.css">
    <link rel="stylesheet" href="../css/sidebar.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>
    <!-- SIDEBAR -->
    <?php include "../sidebar.php"; ?>

    <!-- BOTÃO TOGGLE MOBILE -->
    <!--<div class="menu-toggle">
        <i class="fas fa-bars"></i>
    </div>-->

    <!-- ÁREA PRINCIPAL -->
    <div class="container">
        <!-- HEADER -->
        <div class="page-header">
            <h1><i class="fas fa-users"></i> Lista de Interessados</h1>
            <div class="header-stats">
                <div class="stat-badge pending">
                    <i class="fas fa-clock"></i>
                    <span><?php echo $pendentes; ?> Pendentes</span>
                </div>
            </div>
        </div>

        <!-- CARDS DE ESTATÍSTICAS -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon total">
                    <i class="fas fa-users"></i>
                </div>
                <div class="stat-info">
                    <h3>Total</h3>
                    <div class="stat-number"><?php echo $total_interessados; ?></div>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon pending">
                    <i class="fas fa-user-clock"></i>
                </div>
                <div class="stat-info">
                    <h3>Pendentes</h3>
                    <div class="stat-number"><?php echo $pendentes; ?></div>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon approved">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="stat-info">
                    <h3>Aprovados</h3>
                    <div class="stat-number"><?php echo $aprovados; ?></div>
                </div>
            </div>
        </div>

        <!-- TABELA -->
        <div class="table-wrapper">
            <div class="table-header">
                <h2><i class="fas fa-list"></i> Lista de Interessados</h2>
                <div class="search-box">
                    <input type="text" id="searchInterests" placeholder="Buscar interessados...">
                    <i class="fas fa-search"></i>
                </div>
            </div>

            <table id="interestsTable">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nome Completo</th>
                        <th>Contato</th>
                        <th>Mensagem</th>
                        <th>Data</th>
                        <th>Status</th>
                        <th>Ações</th>
                    </tr>
                </thead>

                <tbody>
                    <?php while ($row = $sql->fetch_assoc()):

                        $dataFormatada = date(
                            "d/m/Y H:i",
                            strtotime($row["criado_em"]),
                        );
                        $mensagemResumida =
                            strlen($row["mensagem"]) > 50
                                ? substr($row["mensagem"], 0, 50) . "..."
                                : $row["mensagem"];
                        ?>
                        <tr>
                            <td>
                                <span class="id-badge">#<?= $row["id"] ?></span>
                            </td>

                            <td>
                                <div class="user-info">
                                    <div class="user-name"><?= htmlspecialchars(
                                        $row["nome"] . " " . $row["sobrenome"],
                                    ) ?></div>
                                    <div class="user-email"><?= htmlspecialchars(
                                        $row["email"],
                                    ) ?></div>
                                </div>
                            </td>

                            <td>
                                <?php if ($row["telefone"]): ?>
                                    <div class="contact-info">
                                        <i class="fas fa-phone"></i>
                                        <span><?= htmlspecialchars(
                                            $row["telefone"],
                                        ) ?></span>
                                    </div>
                                <?php else: ?>
                                    <span class="no-phone">Não informado</span>
                                <?php endif; ?>
                            </td>

                            <td>
                                <div class="message-preview" title="<?= htmlspecialchars(
                                    $row["mensagem"],
                                ) ?>">
                                    <?= htmlspecialchars($mensagemResumida) ?>
                                </div>
                            </td>

                            <td>
                                <div class="date-info">
                                    <div class="date"><?= $dataFormatada ?></div>
                                    <div class="time-ago">
                                        <?php
                                        $dataCriacao = new DateTime(
                                            $row["criado_em"],
                                        );
                                        $agora = new DateTime();
                                        $diferenca = $agora->diff($dataCriacao);

                                        if ($diferenca->d > 0) {
                                            echo $diferenca->d . " dias atrás";
                                        } elseif ($diferenca->h > 0) {
                                            echo $diferenca->h . " horas atrás";
                                        } else {
                                            echo $diferenca->i .
                                                " minutos atrás";
                                        }
                                        ?>
                                    </div>
                                </div>
                            </td>

                            <td>
                                <?php if ($row["aprovado"] == 1): ?>
                                    <span class="status-badge aprovado">
                                        <i class="fas fa-check"></i>
                                        Aprovado
                                    </span>
                                <?php else: ?>
                                    <span class="status-badge pendente">
                                        <i class="fas fa-clock"></i>
                                        Pendente
                                    </span>
                                <?php endif; ?>
                            </td>

                            <td>
                                <div class="action-buttons">
                                    <?php if ($row["aprovado"] == 0): ?>
                                        <a class="btn-aprovar"
                                           href="aprovar.php?id=<?= $row[
                                               "id"
                                           ] ?>"
                                           title="Aprovar interessado">
                                            <i class="fas fa-check"></i>
                                            Aprovar
                                        </a>

                                        <button class="btn-view view-message"
                                                data-message="<?= htmlspecialchars(
                                                    $row["mensagem"],
                                                ) ?>"
                                                data-name="<?= htmlspecialchars(
                                                    $row["nome"] .
                                                        " " .
                                                        $row["sobrenome"],
                                                ) ?>"
                                                title="Ver mensagem completa">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                    <?php else: ?>
                                        <span class="ja">
                                            <i class="fas fa-user-check"></i>
                                            Usuário Criado
                                        </span>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php
                    endwhile; ?>
                </tbody>
            </table>

            <!-- PIE DE PÁGINA -->
            <div class="table-footer">
                <div class="table-info">
                    Mostrando <strong><?php echo $total_interessados; ?></strong> interessados no total
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL PARA MENSAGEM COMPLETA -->
    <div id="messageModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Mensagem de <span id="modalUserName"></span></h3>
                <button class="modal-close">&times;</button>
            </div>
            <div class="modal-body">
                <p id="modalMessageContent"></p>
            </div>
            <div class="modal-footer">
                <button class="btn-modal-close">Fechar</button>
            </div>
        </div>
    </div>
    <script src="../js/sidebar.js"></script>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // // Menu mobile toggle
        // const menuToggle = document.querySelector('.menu-toggle');
        // const sidebar = document.querySelector('.sidebar');

        // if (menuToggle && sidebar) {
        //     menuToggle.addEventListener('click', function() {
        //         sidebar.classList.toggle('active');
        //     });
        // }

        // Busca em tempo real
        const searchInput = document.getElementById('searchInterests');
        if (searchInput) {
            searchInput.addEventListener('input', function() {
                const searchTerm = this.value.toLowerCase();
                const rows = document.querySelectorAll('#interestsTable tbody tr');

                rows.forEach(row => {
                    const text = row.textContent.toLowerCase();
                    row.style.display = text.includes(searchTerm) ? '' : 'none';
                });
            });
        }

        // Modal para mensagem completa
        const viewButtons = document.querySelectorAll('.view-message');
        const modal = document.getElementById('messageModal');
        const modalUserName = document.getElementById('modalUserName');
        const modalMessageContent = document.getElementById('modalMessageContent');
        const closeButtons = document.querySelectorAll('.btn-modal-close, .modal-close');

        viewButtons.forEach(button => {
            button.addEventListener('click', function() {
                const message = this.dataset.message;
                const name = this.dataset.name;

                modalUserName.textContent = name;
                modalMessageContent.textContent = message;
                modal.style.display = 'block';
            });
        });

        // Fechar modal
        function closeMessageModal() {
            modal.style.display = 'none';
        }

        closeButtons.forEach(button => {
            button.addEventListener('click', closeMessageModal);
        });

        // Fechar modal clicando fora
        window.addEventListener('click', function(event) {
            if (event.target === modal) {
                closeMessageModal();
            }
        });
    });
    </script>

</body>
</html>
