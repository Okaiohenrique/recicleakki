<?php
session_start();
include "../conexao.php";

if (!isset($_SESSION["usuario_id"])) {
    header("Location: ../login.php");
    exit();
}

$usuario = $_SESSION["usuario_id"];

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $material = $_POST["material"];
    $peso = floatval($_POST["peso"]);
    $valor_kg = 1.00; // valor fixo por kg
    $valor_reais = $peso * $valor_kg;

    // 30% vira RecicleCoin
    $reciclecoin = $valor_reais * 0.30;

    // insere coleta
    $stmt = $conexao->prepare("
        INSERT INTO coletas (usuario_id, tipo_material, peso_kg, status)
        VALUES (?, ?, ?, 'coletado')
    ");
    $stmt->bind_param("isd", $usuario, $material, $peso);
    $stmt->execute();
    $coleta_id = $stmt->insert_id;

    // registra ganhos
    $stmt2 = $conexao->prepare("
        INSERT INTO reciclecoin_ganhos 
        (usuario_id, coleta_id, peso_kg, valor_reais, reciclecoin_recebido)
        VALUES (?, ?, ?, ?, ?)
    ");
    $stmt2->bind_param("iiddi", $usuario, $coleta_id, $peso, $valor_reais, $reciclecoin);
    $stmt2->execute();

    // atualiza carteira
    $stmt3 = $conexao->prepare("
        INSERT INTO carteira_reciclecoin (usuario_id, saldo)
        VALUES (?, ?)
        ON DUPLICATE KEY UPDATE saldo = saldo + VALUES(saldo)
    ");
    $stmt3->bind_param("id", $usuario, $reciclecoin);
    $stmt3->execute();

    header("Location: carteira.php?sucesso=1");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Registrar Coleta</title>
</head>
<body>

<h2>Registrar coleta</h2>

<form method="post">
    <label>Tipo de material:</label><br>
    <input type="text" name="material" required><br><br>

    <label>Peso (kg):</label><br>
    <input type="number" name="peso" step="0.01" required><br><br>

    <button type="submit">Registrar</button>
</form>

</body>
</html>
