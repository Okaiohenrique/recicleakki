<?php
include "../conexao.php";
session_start();

if (!isset($_SESSION['usuario_id'])) {
    header("Location: ../reviews/login.php");
    exit;
}

$usuario_id = $_SESSION['usuario_id'];

$sql = "SELECT * FROM coleta WHERE usuario_id = ? ORDER BY id DESC";
$stmt = $conexao->prepare($sql);
$stmt->bind_param("i", $usuario_id);
$stmt->execute();
$resultado = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Minhas Coletas</title>
<style>
table{ width:90%; margin:auto; border-collapse:collapse; }
td,th{ border:1px solid #aaa; padding:10px; }
</style>
</head>
<body>

<h2 style="text-align:center;">Minhas Solicitações</h2>

<table>
<tr>
    <th>ID</th>
    <th>Localização</th>
    <th>Nível</th>
    <th>Observação</th>
    <th>Status</th>
    <th>Data</th>
</tr>

<?php while($c = $resultado->fetch_assoc()): ?>
<tr>
    <td><?= $c['id'] ?></td>
    <td><?= $c['localizacao'] ?></td>
    <td><?= $c['nivel_lixo'] ?></td>
    <td><?= $c['observacao'] ?></td>
    <td><?= $c['status'] ?></td>
    <td><?= $c['aviso_data'] ?></td>
</tr>
<?php endwhile; ?>
</table>

</body>
</html>
