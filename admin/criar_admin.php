<?php
require "../conexao.php";

// Criar primeiro ADMIN
$nome = "Administrador";
$sobrenome = "Master";
$email = "ismael@admin.com";
$senha = password_hash("123456", PASSWORD_DEFAULT);
$tipo = "admin";

// Inserir administrador na tabela
$sql = $conexao->prepare("
    INSERT INTO usuarios (nome, sobrenome, email, senha, tipo)
    VALUES (?, ?, ?, ?, ?)
");

$sql->bind_param("sssss", $nome, $sobrenome, $email, $senha, $tipo);

if ($sql->execute()) {
    echo "<h2>Administrador criado com sucesso!</h2>";
    echo "<p>Email: <b>$email</b></p>";
    echo "<p>Senha: <b>123456</b></p>";
    echo "<a href='index.php'>Ir para o login do admin</a>";
} else {
    echo "Erro ao criar admin: " . $sql->error;
}
?>
