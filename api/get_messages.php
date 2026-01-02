<?php
session_start();
require_once "../conexao.php";
header("Content-Type: application/json");

// Debug detalhado
error_log("=== GET_MESSAGES.PHP ACESSADO ===");
error_log("DEBUG SESSION: " . print_r($_SESSION, true));
error_log("DEBUG GET: " . print_r($_GET, true));

// Verifica qual chave de tipo está sendo usada na sessão
$tipoUsuario =
    $_SESSION["user_tipo"] ??
    ($_SESSION["usuario_tipo"] ?? ($_SESSION["user_tipo"] ?? null));
$usuarioId = $_SESSION["usuario_id"] ?? ($_SESSION["user_id"] ?? null);

error_log("Tipo identificado: " . ($tipoUsuario ?: "não encontrado"));
error_log("ID do usuário logado: " . ($usuarioId ?: "não encontrado"));

// Verifica se o usuário está logado
if (!$usuarioId) {
    echo json_encode([
        "success" => false,
        "error" => "Não autorizado - Faça login primeiro",
        "debug" => ["session" => $_SESSION],
    ]);
    exit();
}

// Determina qual user_id usar
$target_user_id = null;

// Se for admin, pega o user_id da query string
if ($tipoUsuario === "admin") {
    // Tenta pegar por diferentes nomes de parâmetro
    $target_user_id = $_GET["user_id"] ?? ($_GET["usuario_id"] ?? null);

    if (!$target_user_id) {
        echo json_encode([
            "success" => false,
            "error" => "Admin: ID do usuário não informado",
            "debug" => ["get_params" => $_GET],
        ]);
        exit();
    }

    error_log("Admin acessando mensagens do usuário: $target_user_id");
} else {
    // Usuário comum: usa seu próprio ID
    $target_user_id = $usuarioId;
    error_log(
        "Usuário comum acessando suas próprias mensagens. ID: $target_user_id",
    );
}

try {
    // Query para buscar mensagens
    $sql = "SELECT
                c.*,
                CASE
                    WHEN c.admin_id IS NOT NULL THEN 'admin'
                    ELSE 'user'
                END as tipo
            FROM chat c
            WHERE c.usuario_id = ?
            ORDER BY c.enviado_em ASC";

    error_log("Executando query para user_id: $target_user_id");

    $stmt = $conexao->prepare($sql);
    $stmt->bind_param("i", $target_user_id);
    $stmt->execute();
    $result = $stmt->get_result();

    $mensagens = [];
    while ($row = $result->fetch_assoc()) {
        $mensagens[] = $row;
    }

    error_log(
        "Encontradas " .
            count($mensagens) .
            " mensagens para user_id: $target_user_id",
    );

    echo json_encode([
        "success" => true,
        "mensagens" => $mensagens,
        "debug" => [
            "target_user_id" => $target_user_id,
            "user_tipo" => $tipoUsuario,
            "total_mensagens" => count($mensagens),
        ],
    ]);
} catch (Exception $e) {
    error_log("💥 Erro get_messages: " . $e->getMessage());
    echo json_encode([
        "success" => false,
        "error" => "Erro interno: " . $e->getMessage(),
    ]);
}
?>
