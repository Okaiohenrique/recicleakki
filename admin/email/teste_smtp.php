<?php
// teste_email_hosting.php
require_once 'phpmailer/src/PHPMailer.php';

$mail = new PHPMailer\PHPMailer\PHPMailer(true);

try {
    // Configurações para hospedagem compartilhada (geralmente)
    $mail->isSMTP();
    $mail->Host = 'localhost'; // OU o SMTP do seu provedor
    $mail->SMTPAuth = false; // Muitas vezes não precisa de autenticação
    $mail->Port = 25; // Porta padrão
    
    // Se seu provedor fornecer dados SMTP:
    // $mail->Host = 'smtp.seuprovedor.com';
    // $mail->SMTPAuth = true;
    // $mail->Username = 'seuemail@seudominio.com';
    // $mail->Password = 'suasenha';
    // $mail->SMTPSecure = 'tls';
    // $mail->Port = 587;
    
    $mail->setFrom('contato@seudominio.com', 'Seu Site');
    $mail->addAddress('kaioveloz889@gmail.com');
    
    $mail->Subject = 'Teste do Hosting';
    $mail->Body = 'Testando envio direto do servidor';
    
    if ($mail->send()) {
        echo "✅ Enviado pelo servidor!";
    } else {
        echo "❌ Erro: " . $mail->ErrorInfo;
    }
} catch (Exception $e) {
    echo "Exception: " . $e->getMessage();
}
?>