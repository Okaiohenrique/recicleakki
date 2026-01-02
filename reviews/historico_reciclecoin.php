<?php
session_start();
include "../conexao.php";

if (!isset($_SESSION["usuario_id"])) {
    header("Location: login.php");
    exit();
}

$usuario = $_SESSION["usuario_id"];

$stmt = $conexao->prepare("
    SELECT * FROM reciclecoin_ganhos
    WHERE usuario_id = ?
    ORDER BY data_registro DESC
");
$stmt->bind_param("i", $usuario);
$stmt->execute();
$dados = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="stylesheet" href="../public/css/dashboard.css">
<link rel="stylesheet" href="/recicleakki/public/css/header.css">
<title>Histórico RecicleCoin</title>

<style>
body {
    font-family: Arial;
    background: var(--bg-primary);
    /*padding: 20px;*/
    color: var(--text-primary);
    transition: var(--transition);
}

.container {
    max-width: 900px;
    background: var(--bg-secondary);
    padding: 25px;
    border-radius: var(--radius);
    box-shadow: var(--shadow);
    margin: 40px auto;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 15px;
}

th, td {
    padding: 10px;
    border-bottom: 1px solid var(--border-color);
}

th {
    background: var(--primary);
    color: var(--white);
}

td {
    color: var(--text-secondary);
    background: var(--bg-secondary);
}

tr:hover td {
    background: var(--primary-light);
    transition: var(--transition);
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

/* Estilo adicional para melhorar a tabela no modo escuro */
tr:nth-child(even) td {
    background: rgba(0, 0, 0, 0.05);
}

[data-theme="dark"] tr:nth-child(even) td {
    background: rgba(255, 255, 255, 0.05);
}
</style>

</head>
    <!-- HEADER PRINCIPAL -->
    <?php include "header.php"; ?>
<body>



<div class="container">
    <h2>Histórico de ganhos RecicleCoin</h2>

    <table>
    <tr>
        <th>Data</th>
        <th>Material</th>
        <th>Peso (kg)</th>
        <th>Valor (R$)</th>
        <th>Ganho (RC)</th>
    </tr>

    <?php while ($row = $dados->fetch_assoc()) { ?>
        <tr>
            <td><?= $row["data_registro"] ?></td>
            <td><?= $row["coleta_id"] ?></td>
            <td><?= $row["peso_kg"] ?></td>
            <td><?= $row["valor_reais"] ?></td>
            <td><strong><?= $row["reciclecoin_recebido"] ?></strong></td>
        </tr>
    <?php } ?>
    </table>

    <a class="btn" href="dashboard.php" style="background:#444;">
        <i class="fas fa-arrow-left"></i> Voltar
    </a>
</div>

</body>
</html>
