<?php
session_start();
require_once "../conexao.php";
header("Content-Type: application/json");

if (!isset($_SESSION["usuario_id"]) || $_SESSION["tipo"] !== "admin") {
    echo json_encode(["success" => false, "error" => "Não autorizado"]);
    exit();
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    echo json_encode(["success" => false, "error" => "Método não permitido"]);
    exit();
}

$user_id = $_POST["user_id"] ?? 0;
$mensagem = trim($_POST["mensagem"] ?? "");

if (!$user_id || empty($mensagem)) {
    echo json_encode(["success" => false, "error" => "Dados incompletos"]);
    exit();
}

try {
    $admin_id = $_SESSION["usuario_id"];

    $sql =
        "INSERT INTO chat (admin_id, usuario_id, mensagem, enviado_em) VALUES (?, ?, ?, NOW())";
    $stmt = $conexao->prepare($sql);
    $stmt->bind_param("iis", $admin_id, $user_id, $mensagem);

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
