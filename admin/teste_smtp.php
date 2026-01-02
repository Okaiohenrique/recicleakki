<?php
// teste_smtp.php
session_start();
require_once "../conexao.php";

// Incluir PHPMailer
require_once '../phpmailer/src/Exception.php';
require_once '../phpmailer/src/PHPMailer.php';
require_once '../phpmailer/src/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

$resultado = "";
$debug = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $smtp_host = $_POST["smtp_host"] ?? 'smtp.gmail.com';
    $smtp_port = $_POST["smtp_port"] ?? 587;
    $smtp_user = $_POST["smtp_user"] ?? '';
    $smtp_pass = $_POST["smtp_pass"] ?? '';
    $smtp_secure = $_POST["smtp_secure"] ?? 'tls';
    $email_teste = $_POST["email_teste"] ?? '';
    
    try {
        $mail = new PHPMailer(true);
        
        // Configurações de debug
        $mail->SMTPDebug = SMTP::DEBUG_SERVER;
        $mail->Debugoutput = function($str, $level) {
            global $debug;
            $debug .= "$level: $str\n";
        };
        
        // Configurações do servidor
        $mail->isSMTP();
        $mail->Host = $smtp_host;
        $mail->SMTPAuth = true;
        $mail->Username = $smtp_user;
        $mail->Password = $smtp_pass;
        $mail->SMTPSecure = constant('PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_' . strtoupper($smtp_secure));
        $mail->Port = $smtp_port;
        $mail->CharSet = 'UTF-8';
        $mail->Timeout = 10;
        
        // Remetente e destinatário
        $mail->setFrom($smtp_user, 'Teste Recicleakki');
        $mail->addAddress($email_teste);
        
        // Conteúdo
        $mail->isHTML(true);
        $mail->Subject = 'Teste de Email - Recicleakki';
        $mail->Body = '<h1>Teste de Email</h1><p>Este é um email de teste do sistema Recicleakki.</p>';
        $mail->AltBody = 'Teste de Email - Recicleakki';
        
        if ($mail->send()) {
            $resultado = "✅ Email enviado com sucesso!";
        } else {
            $resultado = "❌ Falha ao enviar email.";
        }
        
    } catch (Exception $e) {
        $resultado = "❌ Erro: " . $mail->ErrorInfo;
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teste SMTP - Recicleakki</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 600px; margin: 50px auto; padding: 20px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input, select { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; }
        button { background: #2EBF85; color: white; border: none; padding: 12px 20px; border-radius: 5px; cursor: pointer; }
        .result { margin-top: 20px; padding: 15px; border-radius: 5px; }
        .success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .debug { background: #f8f9fa; padding: 15px; border-radius: 5px; margin-top: 20px; font-family: monospace; font-size: 12px; white-space: pre-wrap; }
    </style>
</head>
<body>
    <h1>🔧 Teste de Configuração SMTP</h1>
    
    <form method="POST">
        <div class="form-group">
            <label>SMTP Host:</label>
            <input type="text" name="smtp_host" value="smtp.gmail.com" required>
        </div>
        
        <div class="form-group">
            <label>SMTP Port:</label>
            <select name="smtp_port">
                <option value="587" selected>587 (TLS)</option>
                <option value="465">465 (SSL)</option>
                <option value="25">25 (Normal)</option>
            </select>
        </div>
        
        <div class="form-group">
            <label>SMTP Secure:</label>
            <select name="smtp_secure">
                <option value="tls" selected>TLS</option>
                <option value="ssl">SSL</option>
                <option value="">Nenhum</option>
            </select>
        </div>
        
        <div class="form-group">
            <label>Email (usuário SMTP):</label>
            <input type="email" name="smtp_user" placeholder="seuemail@gmail.com" required>
        </div>
        
        <div class="form-group">
            <label>Senha/App Password:</label>
            <input type="password" name="smtp_pass" placeholder="Sua senha ou App Password" required>
        </div>
        
        <div class="form-group">
            <label>Email para teste:</label>
            <input type="email" name="email_teste" placeholder="email@teste.com" required>
        </div>
        
        <button type="submit">📧 Testar Conexão SMTP</button>
    </form>
    
    <?php if (!empty($resultado)): ?>
        <div class="result <?= strpos($resultado, '✅') !== false ? 'success' : 'error' ?>">
            <?= $resultado ?>
        </div>
    <?php endif; ?>
    
    <?php if (!empty($debug)): ?>
        <div class="debug">
            <strong>Log de Debug:</strong><br>
            <?= htmlspecialchars($debug) ?>
        </div>
    <?php endif; ?>
    
    <div style="margin-top: 30px; padding: 15px; background: #e7f3ff; border-radius: 5px;">
        <h3>⚙️ Configurações Comuns:</h3>
        <p><strong>Gmail:</strong></p>
        <ul>
            <li>Host: smtp.gmail.com</li>
            <li>Porta: 587 (TLS) ou 465 (SSL)</li>
            <li>Segurança: TLS ou SSL</li>
            <li>Email: kaioveloz889@gmail.com</li>
            <li>Senha: App Password (com 2FA) ou senha normal</li>
        </ul>
        
        <p><strong>Outlook/Hotmail:</strong></p>
        <ul>
            <li>Host: smtp-mail.outlook.com</li>
            <li>Porta: 587</li>
            <li>Segurança: STARTTLS</li>
        </ul>
    </div>
</body>
</html>