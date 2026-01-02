<?php
session_start();
require_once "../conexao.php";
header("Content-Type: application/json");

if (!isset($_SESSION["usuario_id"]) || $_SESSION["user_tipo"] !== "admin") {
    echo json_encode(["success" => false, "error" => "Não autorizado"]);
    exit();
}

try {
    // Busca TODOS os usuários (mesmo sem mensagens) + informações do chat
    $sql = "
        SELECT
            u.id as user_id,
            u.nome,
            u.email,
            u.status,
            u.criado_em as data_cadastro,
            MAX(c.enviado_em) as ultima_mensagem,
            COUNT(CASE WHEN c.visualizado = 0 AND c.admin_id IS NULL THEN 1 END) as nao_lidas,
            COUNT(c.id) as total_mensagens
        FROM usuarios u
        LEFT JOIN chat c ON u.id = c.usuario_id  -- ✅ LEFT JOIN para pegar todos os usuários
        WHERE u.tipo = 'usuario'
        GROUP BY u.id, u.nome, u.email, u.status, u.criado_em
        ORDER BY ultima_mensagem DESC, u.nome ASC
    ";

    $stmt = $conexao->prepare($sql);
    $stmt->execute();
    $result = $stmt->get_result();

    $conversas = [];
    while ($row = $result->fetch_assoc()) {
        $conversas[] = $row;
    }

    echo json_encode(["success" => true, "conversas" => $conversas]);
} catch (Exception $e) {
    echo json_encode([
        "success" => false,
        "error" => "Erro interno: " . $e->getMessage(),
    ]);
}
?>
