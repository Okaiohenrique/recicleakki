<?php
session_start();
require "../../conexao.php";
require __DIR__ . "/enviar.php";

// Verifica se recebeu ID
if (!isset($_GET['id'])) {
    die("ID inválido.");
}

$interesse_id = intval($_GET['id']);

// 1. Buscar dados do formulário
$sql = $conexao->prepare("SELECT * FROM interesse WHERE id = ?");
$sql->bind_param("i", $interesse_id);
$sql->execute();
$result = $sql->get_result();

if ($result->num_rows === 0) {
    die("Interesse não encontrado.");
}

$dados = $result->fetch_assoc();

$nome = $dados['nome'];
$sobrenome = $dados['sobrenome'];
$email = $dados['email'];

// 2. VERIFICAR SE O USUÁRIO JÁ EXISTE
$check = $conexao->prepare("SELECT id FROM usuarios WHERE email = ?");
$check->bind_param("s", $email);
$check->execute();
$checkResult = $check->get_result();

if ($checkResult->num_rows > 0) {

    // Já existe – apenas marcar interesse como aprovado
    $update = $conexao->prepare("UPDATE interesse SET aprovado = 1 WHERE id = ?");
    $update->bind_param("i", $interesse_id);
    $update->execute();

    header("Location: listar_interesse.php?msg=usuario_existente");
    exit;
}

// 3. Criar senha temporária
$senha_temporaria = substr(str_shuffle("abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789"), 0, 10);
$senha_hash = password_hash($senha_temporaria, PASSWORD_DEFAULT);

// 4. Criar usuário
$insert = $conexao->prepare("
    INSERT INTO usuarios (nome, sobrenome, email, senha, tipo, status, aprovado)
    VALUES (?, ?, ?, ?, 'usuario', 'aprovado', 1)
");

$insert->bind_param("ssss", $nome, $sobrenome, $email, $senha_hash);

if (!$insert->execute()) {
    die("Erro ao criar usuário: " . $conexao->error);
}

// 5. Marcar interesse como aprovado
$update = $conexao->prepare("UPDATE interesse SET aprovado = 1 WHERE id = ?");
$update->bind_param("i", $interesse_id);
$update->execute();

// 6. Enviar e-mail
$mensagem = "
    <h2>Seu cadastro foi aprovado!</h2>
    <p>Olá, <strong>$nome</strong>,</p>
    <p>Seu cadastro no RecicleAkki foi aprovado.</p>
    <p><strong>Email:</strong> $email</p>
    <p><strong>Senha temporária:</strong> $senha_temporaria</p>
    <p>Troque sua senha no primeiro acesso.</p>
";

echo "<h1>ENVIANDO EMAIL...</h1>";
$resultadoEnvio = enviarEmail($email, "Acesso liberado - RecicleAkki", $mensagem);
echo "<pre>";
print_r($resultadoEnvio);
echo "</pre>";

// 7. Redirecionar
header("Location: listar_interesse.php?sucesso=1");
exit;
