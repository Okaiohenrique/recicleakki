<?php
// /user/chat_usuario.php
session_start();
require_once "../conexao.php";

if (!isset($_SESSION["usuario_id"])) {
    header("Location: ../login.php");
    exit();
}

$usuario = $_SESSION["usuario_id"];
$nome = $_SESSION["nome"] ?? "Você";

// Buscar mensagens não lidas para badge
$nao_lidas = 0;
try {
    $sql =
        "SELECT COUNT(*) as total FROM chat WHERE usuario_id = ? AND visualizado = 0 AND admin_id IS NOT NULL";
    $stmt = $conexao->prepare($sql);
    $stmt->bind_param("i", $usuario);
    $stmt->execute();
    $result = $stmt->get_result();
    $nao_lidas = $result->fetch_assoc()["total"];
} catch (Exception $e) {
    error_log("Erro ao contar mensagens não lidas: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chat com Suporte - Recicleakki</title>
    <link rel="stylesheet" href="/recicleakki/public/css/chat.css">
    <link rel="stylesheet" href="/recicleakki/public/css/header.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

    <?php include "header.php"; ?>

    <div class="chat-container">
        <div class="chat-header">
            <div class="chat-info">
                <i class="fas fa-headset"></i>
                <div>
                    <h2>Suporte RecicleAkki</h2>
                    <span class="chat-status online">
                        <i class="fas fa-circle"></i> Online
                    </span>
                </div>
            </div>
            <div class="chat-actions">
                <?php if ($nao_lidas > 0): ?>
                    <span class="unread-badge"><?php echo $nao_lidas; ?> não lidas</span>
                <?php endif; ?>
                <button class="btn-refresh" id="btnRefresh" title="Atualizar conversa">
                    <i class="fas fa-sync-alt"></i>
                </button>
            </div>
        </div>

        <div id="conversa-info" style="display:none;" data-conv="suporte"></div>

        <div class="chat-box" id="chatBox" data-type="user" data-user="<?= htmlspecialchars(
            $usuario,
        ) ?>">
            <div class="loading-messages">
                <i class="fas fa-spinner fa-spin"></i>
                <p>Carregando mensagens...</p>
            </div>
        </div>

        <form id="chatForm" class="chat-form">
            <div class="message-input-container">
                <input id="msgInput" type="text" name="mensagem"
                       placeholder="Digite sua mensagem para o suporte..."
                       autocomplete="off" required>
                <input type="hidden" name="dest_tipo" value="suporte">
                <button type="submit" class="btn-send">
                    <i class="fas fa-paper-plane"></i> Enviar
                </button>
            </div>
        </form>
    </div>

    <script src="/recicleakki/public/js/chat.js"></script>
    <script>
        // Inicialização
        document.addEventListener('DOMContentLoaded', function() {
            if (typeof window.userChat !== 'undefined') {
                window.userChat.init(<?php echo json_encode($usuario); ?>);
            }
        });
    </script>
</body>
</html>
