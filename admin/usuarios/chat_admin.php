<?php
session_start();
require_once "../../conexao.php";

// Verifica login
if (!isset($_SESSION["usuario_id"]) || $_SESSION["user_tipo"] !== "admin") {
    header("Location: ../index.php");
    exit();
}

$admin_id = $_SESSION["usuario_id"];
$admin_nome = $_SESSION["nome"] ?? "Administrador";

// Buscar total de mensagens não lidas para a sidebar
$total_nao_lidas = 0;
try {
    $sql =
        "SELECT COUNT(*) as total FROM chat WHERE visualizado = 0 AND admin_id IS NULL";
    $stmt = $conexao->prepare($sql);
    $stmt->execute();
    $result = $stmt->get_result();
    $total_nao_lidas = $result->fetch_assoc()["total"];
} catch (Exception $e) {
    error_log("Erro ao contar mensagens não lidas: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chat Administrativo - Recicleakki</title>

    <!-- CSS -->
    <link rel="stylesheet" href="../css/sidebar.css">
    <link rel="stylesheet" href="../css/chat_admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>
    <!-- SIDEBAR -->
    <?php // Define a variável para a sidebar

// $total_nao_lidas = $total_nao_lidas;
    include "../sidebar.php"; ?>

    <!-- LAYOUT DO CHAT -->
    <div class="admin-layout">
        <!-- SIDEBAR DE CONVERSAS -->
        <div class="chat-sidebar">
            <div class="chat-sidebar-header">
                <h3><i class="fas fa-comments"></i> Conversas</h3>
                <button class="btn-refresh" id="btnRefresh" title="Atualizar conversas">
                    <i class="fas fa-sync-alt"></i>
                </button>
            </div>

            <div class="search-box">
                <input type="text" id="searchConversations" placeholder="Buscar usuário...">
                <i class="fas fa-search"></i>
            </div>

            <div class="conversations-list" id="conversationsList">
                <div class="loading-conversations">
                    <i class="fas fa-spinner fa-spin"></i>
                    <p>Carregando conversas...</p>
                </div>
            </div>
        </div>

        <!-- ÁREA DO CHAT -->
        <div class="chat-area">
            <div class="chat-container">
                <div class="chat-header">
                    <div class="current-chat-info">
                        <i class="fas fa-user"></i>
                        <div>
                            <h2 id="currentChatTitle">Selecione uma conversa</h2>
                            <span id="currentChatStatus" class="chat-status">Clique em um usuário para começar</span>
                        </div>
                    </div>
                    <div class="chat-actions">
                        <button id="btnMarkRead" class="btn-action" title="Marcar como lido" disabled>
                            <i class="fas fa-check-double"></i>
                        </button>
                    </div>
                </div>

                <div id="chatBox" class="chat-box">
                    <div class="chat-placeholder">
                        <i class="fas fa-comments"></i>
                        <h3>Selecione uma conversa</h3>
                        <p>Escolha um usuário na lista ao lado para visualizar e enviar mensagens</p>
                    </div>
                </div>

                <form id="chatForm" class="chat-form" style="display: none;">
                    <input type="hidden" id="destId" name="dest_id">
                    <div class="message-input-container">
                        <input id="msgInput" type="text" name="mensagem"
                            placeholder="Digite sua mensagem..." required maxlength="500">
                        <button type="submit" class="btn-send">
                            <i class="fas fa-paper-plane"></i> Enviar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- JavaScript -->
    <script src="../js/sidebar.js"></script>
    <script src="../js/chat_admin.js"></script>
    <script>
        // Inicialização
        document.addEventListener('DOMContentLoaded', function() {
            if (typeof window.chatSystem !== 'undefined') {
                window.chatSystem.init(<?php echo json_encode($admin_id); ?>);
            }
        });
    </script>
</body>
</html>
