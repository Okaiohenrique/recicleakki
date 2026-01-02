<?php
session_start();
require_once "../conexao.php";
header("Content-Type: application/json");

// VERIFICA SE O USUÁRIO ESTÁ LOGADO (não precisa ser admin)
if (!isset($_SESSION["usuario_id"])) {
    echo json_encode(["success" => false, "error" => "Não autorizado"]);
    exit();
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    echo json_encode(["success" => false, "error" => "Método não permitido"]);
    exit();
}

$mensagem = trim($_POST["mensagem"] ?? "");
$user_id = $_SESSION["usuario_id"]; // PEGA O ID DA SESSÃO DO USUÁRIO

if (empty($mensagem)) {
    echo json_encode(["success" => false, "error" => "Mensagem vazia"]);
    exit();
}

try {
    // PARA MENSAGEM DO USUÁRIO: admin_id é NULL
    $sql =
        "INSERT INTO chat (admin_id, usuario_id, mensagem, enviado_em) VALUES (NULL, ?, ?, NOW())";
    $stmt = $conexao->prepare($sql);
    $stmt->bind_param("is", $user_id, $mensagem);

    if ($stmt->execute()) {
        echo json_encode([
            "success" => true,
            "message_id" => $conexao->insert_id,
        ]);
    } else {
        echo json_encode([
            "success" => false,
            "error" => "Erro ao enviar mensagem",
        ]);
    }
} catch (Exception $e) {
    echo json_encode([
        "success" => false,
        "error" => "Erro interno: " . $e->getMessage(),
    ]);
}
?>
