<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require __DIR__ . '/../phpmailer/src/Exception.php';
require __DIR__ . '/../phpmailer/src/PHPMailer.php';
require __DIR__ . '/../phpmailer/src/SMTP.php';

function enviarEmail($destino, $assunto, $mensagemHtml) {

    $mail = new PHPMailer(true);

    try {
        // Config SMTP
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'kaioveloz160@gmail.com';
        $mail->Password = 'ccantlczevkpujat'; // senha app (sem espaços)
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        // Debug (MOSTRA ERRO NO NAVEGADOR)
        $mail->SMTPDebug = 2;
        $mail->Debugoutput = 'html';

        // IMPORTANTE
        $mail->CharSet = 'UTF-8';
        $mail->Encoding = 'base64';

        // SSL Fix (necessário para Gmail em XAMPP)
        $mail->SMTPOptions = [
            'ssl' => [
                'verify_peer' => false,
                'verify_peer_name' => false,
                'allow_self_signed' => true
            ]
        ];

        // Dados do e-mail
        $mail->setFrom('kaioveloz160@gmail.com', 'RecicleAkki');
        $mail->addAddress($destino);

        $mail->isHTML(true);
        $mail->Subject = $assunto;
        $mail->Body = $mensagemHtml;

        // Envia
        $mail->send();
        return "OK";

    } catch (Exception $e) {
        return "Erro ao enviar: " . $mail->ErrorInfo;
    }
}
