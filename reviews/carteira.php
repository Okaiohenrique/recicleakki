<?php
session_start();
include "../conexao.php";

if (!isset($_SESSION["usuario_id"])) {
    header("Location: login.php");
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
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../public/css/dashboard.css">
    <link rel="stylesheet" href="/recicleakki/public/css/header.css">

    <!-- HEADER PRINCIPAL -->
    <?php include "header.php"; ?>

<style>
/* estilo igual ao seu dashboard */
/* Utilizando as variáveis CSS */
body {
    font-family: Arial, sans-serif;
    background: var(--bg-primary);
    margin: 0;
    padding: 0;
    color: var(--text-primary);
    transition: var(--transition);
}

.container {
    max-width: 900px;
    margin: 40px auto;
    padding: 25px;
    background: var(--bg-secondary);
    border-radius: var(--radius);
    box-shadow: var(--shadow);
}

h1 {
    color: var(--primary);
    font-size: 28px;
    text-align: center;
    margin-bottom: 20px;
}

.card {
    text-align: center;
    padding: 25px;
    border-radius: var(--radius);
    background: var(--primary-light);
    border: 2px solid var(--primary);
    margin-bottom: 25px;
}

.card h2 {
    font-size: 22px;
    color: var(--primary-dark);
}

.card p {
    margin: 10px 0;
    font-size: 20px;
    color: var(--text-secondary);
}

.btn {
    display: block;
    text-align: center;
    margin: 20px auto;
    width: 60%;
    padding: 12px;
    font-size: 18px;
    background: var(--primary);
    color: var(--white);
    text-decoration: none;
    border-radius: var(--radius);
    transition: var(--transition);
    border: none;
    cursor: pointer;
}

.btn:hover {
    background: var(--primary-dark);
}

/* Classe utilitária para textos */
.text-secondary {
    color: var(--text-secondary);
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

    <a class="btn" href="dashboard.php" style="background:#444;">
        <i class="fas fa-arrow-left"></i> Voltar
    </a>
</div>

</body>
</html>
