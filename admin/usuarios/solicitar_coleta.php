<?php
include "../conexao.php";
session_start();

if (!isset($_SESSION['usuario_id'])) {
    header("Location: ../reviews/login.php");
    exit;
}

$mensagem = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $usuario_id = $_SESSION['usuario_id'];
    $local = $_POST["localizacao"];
    $nivel = $_POST["nivel_lixo"];
    $obs = $_POST["observacao"];

    $sql = "INSERT INTO coleta (usuario_id, localizacao, nivel_lixo, observacao, status)
            VALUES (?, ?, ?, ?, 'pendente')";

    $stmt = $conexao->prepare($sql);
    $stmt->bind_param("isss", $usuario_id, $local, $nivel, $obs);

    if ($stmt->execute()) {
        $mensagem = "Coleta solicitada com sucesso!";
    } else {
        $mensagem = "Erro ao solicitar: " . $conexao->error;
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Solicitar Coleta</title>
<style>
body{
    font-family: arial; background:#eef; padding:20px;
}
.form{ background:white; padding:20px; width:400px; margin:auto; border-radius:10px; }
input,select,textarea{ width:100%; padding:10px; margin-top:10px; }
button{ background:green; color:white; padding:12px; width:100%; margin-top:10px; }
.msg{ background:#c8ffc8; padding:10px; margin-bottom:10px; }
</style>
</head>
<body>

<div class="form">
<h2>Solicitar Coleta</h2>

<?php if ($mensagem): ?>
    <div class="msg"><?= $mensagem ?></div>
<?php endif; ?>

<form method="POST">
    <label>Localização</label>
    <input type="text" name="localizacao" required>

    <label>Nível do lixo</label>
    <select name="nivel_lixo">
        <option value="normal">Normal</option>
        <option value="quase_cheia">Quase cheia</option>
        <option value="cheia">Cheia</option>
    </select>

    <label>Observação</label>
    <textarea name="observacao"></textarea>

    <button type="submit">Enviar solicitação</button>
</form>
</div>

</body>
</html>
