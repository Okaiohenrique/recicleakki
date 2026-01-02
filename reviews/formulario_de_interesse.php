<?php
session_start();
include "../conexao.php";

$mensagemSucesso = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nome = $_POST["nome"];
    $sobrenome = $_POST["sobrenome"];
    $email = $_POST["email"];
    $telefone = $_POST["telefone"];
    $mensagem = $_POST["mensagem"];

    $stmt = $conexao->prepare(
        "INSERT INTO interesse (nome, sobrenome, email, telefone, mensagem) VALUES (?, ?, ?, ?, ?)",
    );
    $stmt->bind_param("sssss", $nome, $sobrenome, $email, $telefone, $mensagem);

    if ($stmt->execute()) {
        $mensagemSucesso =
            "Cadastro enviado com sucesso! Entraremos em contato.";
    } else {
        $erro = "Erro ao enviar formulário. Tente novamente.";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#2EBF85">
    <title>Cadastro de Interesse</title>

    <link rel="stylesheet" href="../public/css/global.css">
    <link rel="stylesheet" href="../public/css/fonts.css">
    <link rel="stylesheet" href="../public/css/login.css">
    <link rel="stylesheet" href="../public/css/login-responsive.css">
</head>

<body>

    <div class="container">
        <div class="card">

            <div class="logo">
                <img src="../public/images/logo-recileakki.svg" alt="RecicleAkki">
            </div>

            <p class="subtitle">Cadastre seu interesse e faça parte<br><span>da RecicleAkki!</span></p>

            <?php if (!empty($mensagemSucesso)): ?>
                <p class="success-msg"><?= $mensagemSucesso ?></p>
            <?php endif; ?>

            <?php if (!empty($erro)): ?>
                <p class="error-msg"><?= $erro ?></p>
            <?php endif; ?>

            <form method="POST">

                <label>Nome</label>
                <input type="text" name="nome" placeholder="Digite seu nome" required>

                <label>Sobrenome</label>
                <input type="text" name="sobrenome" placeholder="Digite seu sobrenome">

                <label>Email</label>
                <input type="email" name="email" placeholder="Digite seu email" required>

                <label>Telefone</label>
                <input type="text" name="telefone" placeholder="(99) 99999-9999">

                <label>Mensagem</label>
                <textarea name="mensagem" placeholder="Conte para nós como deseja participar!" style="padding:1rem; border-radius:0.5rem; ;"></textarea>

                <button type="submit" class="login-btn">Enviar cadastro</button>

            </form>

            <p class="register">
                Já possui conta? <a href="login.php">Faça login</a>
            </p>

            <a href="../index.php">
                <button class="back-link">Voltar para a tela inicial</button>
            </a>

        </div>
    </div>

</body>

</html>
