<?php
session_start();
require_once "../conexao.php";
header("Content-Type: application/json");

if (!isset($_SESSION["usuario_id"]) || $_SESSION["tipo"] !== "admin") {
    echo json_encode(["success" => false, "error" => "Não autorizado"]);
    exit();
}

$user_id = $_POST["user_id"] ?? 0;

if (!$user_id) {
    echo json_encode([
        "success" => false,
        "error" => "ID do usuário não informado",
    ]);
    exit();
}

try {
    $sql =
        "UPDATE chat SET visualizado = 1 WHERE usuario_id = ? AND admin_id IS NULL AND visualizado = 0";
    $stmt = $conexao->prepare($sql);
    $stmt->bind_param("i", $user_id);

    if ($stmt->execute()) {
        echo json_encode(["success" => true]);
    } else {
        echo json_encode([
            "success" => false,
            "error" => "Erro ao marcar como lido",
        ]);
    }
} catch (Exception $e) {
    echo json_encode([
        "success" => false,
        "error" => "Erro interno: " . $e->getMessage(),
    ]);
}
?>
