
<?php
session_start();
require "../conexao.php";

$erro = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = $_POST["email"];
    $senha = $_POST["senha"];

    // busca apenas administradores
    $stmt = $conexao->prepare(
        "SELECT * FROM usuarios WHERE email = ? AND tipo = 'admin'",
    );
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    // verifica se achou o admin
    if ($result->num_rows > 0) {
        $admin = $result->fetch_assoc();

        // verifica a senha
        if (password_verify($senha, $admin["senha"])) {
            $_SESSION["usuario_id"] = $admin["id"];
            $_SESSION["nome"] = $admin["nome"];
            $_SESSION["user_tipo"] = "admin";

            header("Location: dashboard.php");
            exit();
        } else {
            $erro = "Senha incorreta!";
        }
    } else {
        $erro = "Admin não encontrado!";
    }
}
?>
<!-- <!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="../admin/css/admin.css">
    <title>Login | Painel Admin</title>
</head>

<body class="login-admin">

    <form method="POST" class="login-card">
        <h2>Painel Administrativo</h2>

        <?php if (!empty($erro)): ?>
            <p class="erro"><?= $erro ?></p>
        <?php endif; ?>

        <input type="email" name="email" placeholder="E-mail admin" required>
        <input type="password" name="senha" placeholder="Senha" required>

        <button type="submit">Entrar</button>
    </form>

</body>

</html> -->

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#2EBF85">
    <title>Painel Administrativo</title>
    <link rel="shortcut icon" href="../public/images/recicleakki-favicon.svg" type="image/x-icon">
    <link rel="stylesheet" href="../public/css/global.css">
    <link rel="stylesheet" href="../public/css/fonts.css">
    <link rel="stylesheet" href="../public/css/login.css">
    <link rel="stylesheet" href="../public/css/login-responsive.css">
</head>

<body>
    <div class="container">

        <div class="card">

            <!-- LOGO CENTRALIZADA -->
            <div class="logo">
                <img src="../public/images/logo-recileakki.svg" alt="Reciclagem" />
            </div>

            <p class="subtitle">Painel<br><span>Administrativo</span></p>

            <!-- MOSTRAR ERRO -->
            <?php if (!empty($erro)): ?>
                <p style="color:red; text-align:center; margin-bottom:10px;">
                    <?= $erro ?>
                </p>
            <?php endif; ?>

            <!-- FORMULÁRIO -->
            <form method="POST">

            <?php if (!empty($erro)): ?>
            <p class="erro"><?= $erro ?></p>
        <?php endif; ?>
                <label>Email</label>
                <input type="email" name="email" placeholder="E-mail admin" required>

                <label>Senha</label>
                <div class="password-box">
                    <input type="password" name="senha" placeholder="Digite sua senha" required>
                    <span class="eye"></span>
                </div>

                <button type="submit" class="login-btn">Fazer login</button>

            </form>

            <p class="forgot"><a href="recuperar_senha.php">Esqueceu sua senha?</a></p>

            <a href="../index.php">
                <button class="back-link">Voltar para a tela inicial</button>
            </a>

        </div>

    </div>
    <script src="../public/js/togglePassword.js"></script>
</body>

</html>
