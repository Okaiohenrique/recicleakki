<?php
session_start();
include "../conexao.php";

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require "../phpmailer/src/Exception.php";
require "../phpmailer/src/PHPMailer.php";
require "../phpmailer/src/SMTP.php";

function gerarSenha($tamanho = 10)
{
    return substr(str_shuffle("abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789@#$!"), 0, $tamanho);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $tipo = $_POST['tipo'];

    $senha_temporaria = gerarSenha();
    $senha_hash = password_hash($senha_temporaria, PASSWORD_DEFAULT);

    // INSERIR USUÁRIO NOVO
    $sql = $conexao->prepare("INSERT INTO usuarios (nome, email, senha, tipo) VALUES (?, ?, ?, ?)");
    $sql->bind_param("ssss", $nome, $email, $senha_hash, $tipo);

    if ($sql->execute()) {

        // CRIA OBJETO PHPMailer
        $mail = new PHPMailer(true);

        try {
            $mail->isSMTP();
            $mail->Host = "smtp.gmail.com";
            $mail->SMTPAuth = true;
            $mail->Username = "seuemail@gmail.com";
            $mail->Password = "SENHA_DO_APLICATIVO"; // Lembre: senha de aplicativo
            $mail->SMTPSecure = "tls";
            $mail->Port = 587;

            $mail->setFrom("seuemail@gmail.com", "RecicleAkki");
            $mail->addAddress($email);

            $mail->Subject = "Sua conta foi criada!";
            $mail->Body = "
Olá, $nome!

Sua conta foi criada no RecicleAkki.

Email: $email
Senha temporária: $senha_temporaria

Entre com essa senha e depois troque no menu “Alterar senha”.

Acesse: https://seu-dominio.com/login/login.php
";

            $mail->send();
            echo "Usuário criado e email enviado!";
        } catch (Exception $e) {
            echo "Erro ao enviar e-mail: {$mail->ErrorInfo}";
        }
    } else {
        echo "Erro ao criar usuário";
    }
}
