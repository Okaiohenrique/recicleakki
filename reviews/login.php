<?php
// login.php
session_start();
require_once "../conexao.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = $conexao->real_escape_string($_POST["email"] ?? "");
    $senha = $_POST["senha"] ?? "";

    // Buscar usuário
    $sql = "
        SELECT u.*, cr.saldo as reciclecoins
        FROM usuarios u
        LEFT JOIN carteira_reciclecoin cr ON u.id = cr.usuario_id
        WHERE u.email = ?
        AND u.status = 'aprovado'
        AND u.aprovado = 1
    ";

    $stmt = $conexao->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $usuario = $result->fetch_assoc();
    $stmt->close();

    if ($usuario && password_verify($senha, $usuario["senha"])) {
        // Login bem-sucedido
        $_SESSION["usuario_logado"] = true;
        $_SESSION["usuario_id"] = $usuario["id"];
        $_SESSION["user_nome"] = trim(
            $usuario["nome"] . " " . ($usuario["sobrenome"] ?? ""),
        );
        $_SESSION["user_email"] = $usuario["email"];
        $_SESSION["user_tipo"] = $usuario["tipo"];
        $_SESSION["user_telefone"] = $usuario["telefone"] ?? "";
        $_SESSION["user_endereco"] = $usuario["endereco"] ?? "";
        $_SESSION["user_reciclecoins"] = $usuario["reciclecoins"] ?? 0;

        // Atualizar último acesso
        $sql_update = "UPDATE usuarios SET atualizado_em = NOW() WHERE id = ?";
        $stmt = $conexao->prepare($sql_update);
        $stmt->bind_param("i", $usuario["id"]);
        $stmt->execute();
        $stmt->close();

        // Redirecionar
        if ($usuario["tipo"] === "admin") {
            header("Location: ../admin/dashboard.php");
        } else {
            header("Location: dashboard.php");
        }
        exit();
    } else {
        $erro = "Email ou senha inválidos, ou conta não aprovada.";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#2EBF85">
    <title>Login - Volte a ajudar o meio ambiente!</title>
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

            <p class="subtitle">Faça seu login e volte a ajudar<br><span>o meio ambiente!</span></p>

            <!-- MOSTRAR ERRO -->
            <?php if (!empty($erro)): ?>
                <p style="color:red; text-align:center; margin-bottom:10px;">
                    <?= $erro ?>
                </p>
            <?php endif; ?>

            <!-- FORMULÁRIO -->
            <form method="POST">

                <label>Email</label>
                <input type="email" name="email" placeholder="Digite seu email" required>

                <label>Senha</label>
                <div class="password-box">
                    <input type="password" name="senha" placeholder="Digite sua senha" required>
                    <span class="eye"></span>
                </div>

                <button type="submit" class="login-btn">Fazer login</button>

            </form>

            <p class="register">
                Ainda não tem conta? <a href="formulario_de_interesse.php">Faça seu cadastro agora!</a>
            </p>

            <p class="forgot"><a href="recuperar_senha.php">Esqueceu sua senha?</a></p>

            <a href="../index.php">
                <button class="back-link">Voltar para a tela inicial</button>
            </a>

        </div>

    </div>
    <script src="../public/js/togglePassword.js"></script>
</body>

</html>
