<?php
// email/funcoes_email.php

require_once '../phpmailer/src/Exception.php';
require_once '../phpmailer/src/PHPMailer.php';
require_once '../phpmailer/src/SMTP.php';
require_once 'email_config.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

/**
 * Envia email de recuperação de senha
 */
function enviarEmailRecuperacao($destinatario, $nome, $senhaTemporaria) {
    try {
        $mail = new PHPMailer(true);
        
        // Configurações do servidor
        configurarSMTP($mail);
        
        // Remetente e destinatário
        $mail->setFrom(EMAIL_FROM, EMAIL_FROM_NAME);
        $mail->addReplyTo(EMAIL_REPLY_TO, EMAIL_REPLY_NAME);
        $mail->addAddress($destinatario, $nome);
        
        // Conteúdo
        $mail->isHTML(true);
        $mail->Subject = 'Recuperação de Senha - ' . SITE_NAME;
        $mail->Body = gerarHTMLRecuperacao($nome, $senhaTemporaria);
        $mail->AltBody = gerarTextoRecuperacao($nome, $senhaTemporaria);
        $mail->addCustomHeader('X-Mailer', 'Recicleakki Mailer');
        
        if ($mail->send()) {
            // Registrar sucesso
            registrarLogEmail('RECUPERACAO_SENHA', $destinatario, true);
            return true;
        } else {
            registrarLogEmail('RECUPERACAO_SENHA', $destinatario, false, $mail->ErrorInfo);
            return false;
        }
        
    } catch (Exception $e) {
        registrarLogEmail('RECUPERACAO_SENHA', $destinatario, false, $e->getMessage());
        error_log("Erro PHPMailer: " . $e->getMessage());
        return false;
    }
}

/**
 * Configura as opções SMTP do PHPMailer
 */
function configurarSMTP(&$mail) {
    $mail->isSMTP();
    $mail->Host = SMTP_HOST;
    $mail->SMTPAuth = true;
    $mail->Username = SMTP_USER;
    $mail->Password = SMTP_PASS;
    $mail->SMTPDebug = SMTP_DEBUG;
    $mail->Debugoutput = function($str, $level) {
        error_log("PHPMailer [$level]: $str");
    };
    
    // Configurar segurança
    if (SMTP_SECURE == 'ssl') {
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
    } elseif (SMTP_SECURE == 'tls') {
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    } else {
        $mail->SMTPSecure = '';
    }
    
    $mail->Port = SMTP_PORT;
    $mail->CharSet = 'UTF-8';
    $mail->Timeout = 30;
    $mail->SMTPOptions = array(
        'ssl' => array(
            'verify_peer' => false,
            'verify_peer_name' => false,
            'allow_self_signed' => true
        )
    );
}

/**
 * Gera HTML para email de recuperação
 */
function gerarHTMLRecuperacao($nome, $senhaTemporaria) {
    return '
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset="UTF-8">
        <style>
            body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; max-width: 600px; margin: 0 auto; }
            .container { padding: 20px; }
            .header { background-color: #2EBF85; color: white; padding: 20px; text-align: center; border-radius: 5px 5px 0 0; }
            .content { background-color: #f9f9f9; padding: 30px; border-radius: 0 0 5px 5px; }
            .password-box { background-color: #fff; border: 2px dashed #2EBF85; padding: 15px; text-align: center; margin: 20px 0; font-size: 24px; font-weight: bold; color: #2EBF85; }
            .warning { background-color: #fff3cd; border: 1px solid #ffeaa7; padding: 15px; border-radius: 5px; margin: 20px 0; }
            .footer { text-align: center; margin-top: 30px; color: #666; font-size: 12px; }
            .btn { display: inline-block; background-color: #2EBF85; color: white; padding: 12px 24px; text-decoration: none; border-radius: 5px; }
        </style>
    </head>
    <body>
        <div class="container">
            <div class="header">
                <h1>🔐 Recuperação de Senha</h1>
            </div>
            <div class="content">
                <p>Olá <strong>' . htmlspecialchars($nome) . '</strong>,</p>
                <p>Recebemos uma solicitação para recuperação de senha da sua conta na <strong>' . SITE_NAME . '</strong>.</p>
                
                <p>Sua senha temporária é:</p>
                <div class="password-box">' . htmlspecialchars($senhaTemporaria) . '</div>
                
                <div class="warning">
                    <p><strong>⚠️ Importante:</strong></p>
                    <ul>
                        <li>Use esta senha para fazer login</li>
                        <li>Altere sua senha imediatamente após o login</li>
                        <li>Esta senha é válida por ' . SENHA_TEMPORARIA_VALIDADE . ' horas</li>
                        <li>Se não foi você que solicitou, ignore este email</li>
                    </ul>
                </div>
                
                <p style="text-align: center;">
                    <a href="' . SITE_URL . '../reviews/login.php" class="btn">🔗 Fazer Login Agora</a>
                </p>
                
                <p>Atenciosamente,<br>
                <strong>Equipe ' . SITE_NAME . '</strong></p>
            </div>
            <div class="footer">
                <p>Este é um email automático, por favor não responda.</p>
                <p>© ' . date('Y') . ' ' . SITE_NAME . '. Todos os direitos reservados.</p>
            </div>
        </div>
    </body>
    </html>';
}

/**
 * Gera texto simples para email de recuperação
 */
function gerarTextoRecuperacao($nome, $senhaTemporaria) {
    return "Olá " . $nome . ",\n\n" .
        "Recebemos uma solicitação para recuperação de senha da sua conta na " . SITE_NAME . ".\n\n" .
        "Sua senha temporária é: " . $senhaTemporaria . "\n\n" .
        "⚠️ IMPORTANTE:\n" .
        "• Use esta senha para fazer login\n" .
        "• Altere sua senha imediatamente após o login\n" .
        "• Esta senha é válida por " . SENHA_TEMPORARIA_VALIDADE . " horas\n" .
        "• Se não foi você que solicitou, ignore este email\n\n" .
        "Acesse: " . SITE_URL . "../reviews/login.php\n\n" .
        "Atenciosamente,\nEquipe " . SITE_NAME;
}

/**
 * Registra log de envio de email
 */
function registrarLogEmail($tipo, $destinatario, $sucesso, $erro = '') {
    try {
        // Se tiver tabela de logs
        $pdo = new PDO('mysql:host=localhost;dbname=recicleakki;charset=utf8mb4', 'root', '');
        $sql = "INSERT INTO logs_sistema (acao, modulo, descricao, ip) VALUES (?, 'EMAIL', ?, ?)";
        $stmt = $pdo->prepare($sql);
        $descricao = $sucesso ? 
            "Email $tipo enviado para $destinatario" : 
            "Falha ao enviar email $tipo para $destinatario: $erro";
        $ip = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
        $stmt->execute([$tipo, $descricao, $ip]);
    } catch (Exception $e) {
        // Apenas logar no arquivo de logs do PHP
        error_log("Log email: " . ($sucesso ? 'Sucesso' : 'Erro') . " - $destinatario - $erro");
    }
}

/**
 * Método alternativo usando mail() do PHP
 */
function enviarEmailAlternativo($destinatario, $nome, $senhaTemporaria) {
    $assunto = "Recuperação de Senha - " . SITE_NAME;
    $mensagem = gerarTextoRecuperacao($nome, $senhaTemporaria);
    $headers = "From: " . EMAIL_FROM . "\r\n" .
            "Reply-To: " . EMAIL_REPLY_TO . "\r\n" .
            "X-Mailer: PHP/" . phpversion() . "\r\n" .
            "MIME-Version: 1.0\r\n" .
            "Content-Type: text/plain; charset=UTF-8\r\n";
    
    return mail($destinatario, $assunto, $mensagem, $headers);
}
?>