<?php
session_start();
include "../../conexao.php";

if (!isset($_SESSION["usuario_id"])) {
    header("Location: ../public/reviews/login.php");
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
<link rel="stylesheet" href="../css/sidebar.css">
<title>Histórico RecicleCoin</title>

<?php include "../sidebar.php"; ?>

<style>
body { font-family: Arial; background: #f5f5f5; padding: 20px; }
.container { max-width: 900px; margin: auto; background: #fff; padding: 25px; border-radius: 12px; }
table { width: 100%; border-collapse: collapse; margin-top: 15px; }
th, td { padding: 10px; border-bottom: 1px solid #ccc; }
th { background: #2ecf83; color: white; }
</style>

</head>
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
<style>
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

    <a class="btn" href="carteira.php" style="background:#444;">
        <i class="fas fa-arrow-left"></i> Voltar
    </a>
</div>

</body>
</html>
