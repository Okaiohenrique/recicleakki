<?php
session_start();
include "../../conexao.php";

if (!isset($_SESSION["usuario_id"])) {
    header("Location: ../login.php");
    exit();
}

$usuario = $_SESSION["usuario_id"];

// consulta saldo
$stmt = $conexao->prepare("
    SELECT saldo
    FROM carteira_reciclecoin
    WHERE usuario_id = ?
");
$stmt->bind_param("i", $usuario);
$stmt->execute();
$result = $stmt->get_result();

$saldo = 0;
if ($result->num_rows > 0) {
    $saldo = $result->fetch_assoc()["saldo"];
}
$saldo_formatado = number_format($saldo, 2, ",", ".");
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Carteira - RecicleCoin</title>
<link rel="stylesheet" href="../css/sidebar.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<?php include "../sidebar.php"; ?>

<style>
/* estilo igual ao seu dashboard */
*{
    margin: 0;
    padding:0;
    box-sizing: border-box;
}
body {
    font-family: Arial, sans-serif;
    background: #f5f8f5;
    margin: 0;
    padding: 0;
}

.container {
    max-width: 900px;
    margin: 40px auto;
    padding: 25px;
    background: #fff;
    border-radius: 14px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.08);
}

h1 {
    color: #2ecf83;
    font-size: 28px;
    text-align: center;
    margin-bottom: 20px;
}

.card {
    text-align: center;
    padding: 25px;
    border-radius: 14px;
    background: #f0fff6;
    border: 2px solid #2ecf83;
    margin-bottom: 25px;
}

.card h2 {
    font-size: 22px;
    color: #1a8f54;
}

.card p {
    margin: 10px 0;
    font-size: 20px;
}

.btn {
    display: block;
    text-align: center;
    margin: 20px auto;
    width: 60%;
    padding: 12px;
    font-size: 18px;
    background: #2ecf83;
    color: white;
    text-decoration: none;
    border-radius: 12px;
    transition: .2s;
}

.btn:hover {
    background: #1e9c62;
}
</style>

</head>
<body>

<div class="container">
    <h1><i class="fas fa-coins"></i> Sua Carteira RecicleCoin</h1>

    <div class="card">
        <h2>Saldo Atual</h2>
        <p><strong><?= $saldo_formatado ?></strong> RC</p>
        <p>≈ R$ <?= $saldo_formatado ?></p>
    </div>

    <a class="btn" href="historico_reciclecoin.php">
        <i class="fas fa-clock"></i> Ver histórico de ganhos
    </a>

    <a class="btn" href="../dashboard.php" style="background:#444;">
        <i class="fas fa-arrow-left"></i> Voltar
    </a>
</div>
<script src="../js/sidebar.js"></script>
</body>
</html>
