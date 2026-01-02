<?php
session_start();
include "../conexao.php";

// ATIVAR ERROS DETALHADOS
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Incluir PHPMailer
require_once '../admin/phpmailer/src/Exception.php';
require_once '../admin/phpmailer/src/PHPMailer.php';
require_once '../admin/phpmailer/src/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

$mensagem = "";
$tipo_mensagem = "";
$erro_detalhado = ""; // <-- NOVA VARIÁVEL

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    
    // ... resto do seu código até a parte do email ...

    if ($stmt_update->execute()) {
        // Enviar email com PHPMailer
        try {
            $mail = new PHPMailer(true);
            
            // ATIVAR DEBUG
            $mail->SMTPDebug = SMTP::DEBUG_SERVER; // <-- ADICIONAR ESTA LINHA
            $mail->Debugoutput = function($str, $level) {
                global $erro_detalhado;
                $erro_detalhado .= "$str\n";
            };
            
            // Configurações do servidor SMTP (TESTE SIMPLES)
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'SEUEMAIL@gmail.com'; // <-- COLOCAR SEU EMAIL REAL
            $mail->Password = 'SUASENHA'; // <-- COLOCAR SUA SENHA REAL
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = 587;
            $mail->Timeout = 10;
            
            // Para testes locais, desative verificação SSL
            $mail->SMTPOptions = array(
                'ssl' => array(
                    'verify_peer' => false,
                    'verify_peer_name' => false,
                    'allow_self_signed' => true
                )
            );
            
            // Remetente e destinatário
            $mail->setFrom('naoresponda@recicleakki.com', 'Recicleakki');
            $mail->addAddress($email, $usuario['nome']);
            
            // Conteúdo do email
            $mail->isHTML(true);
            $mail->CharSet = 'UTF-8';
            $mail->Subject = 'Teste - Recuperação de Senha';
            $mail->Body = '<h1>Teste</h1><p>Este é um teste.</p>';
            $mail->AltBody = 'Teste de email';
            
            if ($mail->send()) {
                $mensagem = "✅ Email enviado!";
                $tipo_mensagem = "success";
            } else {
                $mensagem = "❌ Erro ao enviar: " . $mail->ErrorInfo;
                $tipo_mensagem = "error";
            }
            
        } catch (Exception $e) {
            $mensagem = "❌ Exception: " . $e->getMessage();
            $tipo_mensagem = "error";
            $erro_detalhado = $mail->ErrorInfo;
        }
    }
}
?>
                    // HTML do email
                    $mail->Body = '
                    <!DOCTYPE html>
                    <html>
                    <head>
                        <meta charset="UTF-8">
                        <style>
                            body {
                                font-family: Arial, sans-serif;
                                line-height: 1.6;
                                color: #333;
                                max-width: 600px;
                                margin: 0 auto;
                                padding: 20px;
                            }
                            .header {
                                background-color: #2EBF85;
                                color: white;
                                padding: 20px;
                                text-align: center;
                                border-radius: 5px 5px 0 0;
                            }
                            .content {
                                background-color: #f9f9f9;
                                padding: 30px;
                                border-radius: 0 0 5px 5px;
                            }
                            .password-box {
                                background-color: #fff;
                                border: 2px dashed #2EBF85;
                                padding: 15px;
                                text-align: center;
                                margin: 20px 0;
                                font-size: 24px;
                                font-weight: bold;
                                color: #2EBF85;
                                border-radius: 5px;
                            }
                            .warning {
                                background-color: #fff3cd;
                                border: 1px solid #ffeaa7;
                                padding: 15px;
                                border-radius: 5px;
                                margin: 20px 0;
                            }
                            .btn {
                                display: inline-block;
                                background-color: #2EBF85;
                                color: white;
                                padding: 12px 24px;
                                text-decoration: none;
                                border-radius: 5px;
                                margin: 10px 0;
                            }
                            .footer {
                                text-align: center;
                                margin-top: 30px;
                                color: #666;
                                font-size: 12px;
                            }
                        </style>
                    </head>
                    <body>
                        <div class="header">
                            <h1>🔐 Recuperação de Senha</h1>
                        </div>
                        <div class="content">
                            <p>Olá <strong>' . htmlspecialchars($usuario['nome']) . '</strong>,</p>
                            <p>Recebemos uma solicitação para recuperação de senha da sua conta na <strong>Recicleakki</strong>.</p>
                            
                            <p>Sua senha temporária é:</p>
                            <div class="password-box">' . $senha_temporaria . '</div>
                            
                            <div class="warning">
                                <p><strong>⚠️ Importante:</strong></p>
                                <ul>
                                    <li>Use esta senha para fazer login</li>
                                    <li>Altere sua senha imediatamente após o login</li>
                                    <li>Esta senha é válida por 24 horas</li>
                                    <li>Se não foi você que solicitou, ignore este email</li>
                                </ul>
                            </div>
                            
                            <p style="text-align: center;">
                                <a href="https://seusite.com/login.php" class="btn">🔗 Fazer Login Agora</a>
                            </p>
                            
                            <p>Atenciosamente,<br>
                            <strong>Equipe Recicleakki</strong></p>
                        </div>
                        <div class="footer">
                            <p>Este é um email automático, por favor não responda.</p>
                            <p>© ' . date('Y') . ' Recicleakki. Todos os direitos reservados.</p>
                        </div>
                    </body>
                    </html>';
                    
                    // Versão texto simples (para clientes de email que não suportam HTML)
                    $mail->AltBody = "Olá " . $usuario['nome'] . ",\n\n" .
                                    "Recebemos uma solicitação para recuperação de senha da sua conta na Recicleakki.\n\n" .
                                    "Sua senha temporária é: " . $senha_temporaria . "\n\n" .
                                    "⚠️ IMPORTANTE:\n" .
                                    "• Use esta senha para fazer login\n" .
                                    "• Altere sua senha imediatamente após o login\n" .
                                    "• Esta senha é válida por 24 horas\n" .
                                    "• Se não foi você que solicitou, ignore este email\n\n" .
                                    "Acesse: https://seusite.com/login.php\n\n" .
                                    "Atenciosamente,\nEquipe Recicleakki";
                    
                    if ($mail->send()) {
                        $mensagem = "✅ Senha temporária enviada para seu email!";
                        $tipo_mensagem = "success";
                    } else {
                        $mensagem = "❌ Erro ao enviar email. Tente novamente mais tarde.";
                        $tipo_mensagem = "error";
                    }
                    
                } catch (Exception $e) {
                    // Log do erro
                    error_log("Erro PHPMailer: " . $mail->ErrorInfo);
                    $mensagem = "❌ Erro no sistema de email. Tente novamente.";
                    $tipo_mensagem = "error";
                }
            } else {
                $mensagem = "❌ Erro ao gerar senha temporária. Tente novamente.";
                $tipo_mensagem = "error";
            }
            
            $stmt_update->close();
        } else {
            // Por segurança, mostrar mensagem genérica mesmo se email não existir
            $mensagem = "✅ Se este email estiver cadastrado, enviaremos instruções.";
            $tipo_mensagem = "success";
        }
        
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#2EBF85">
    <title>Recuperar Senha - Recicleakki</title>

    <link rel="stylesheet" href="../public/css/global.css">
    <link rel="stylesheet" href="../public/css/fonts.css">
    <link rel="stylesheet" href="../public/css/login.css">
    <link rel="stylesheet" href="../public/css/login-responsive.css">
    
    <style>
        /* Estilos para mensagens */
        .alert-message {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            text-align: center;
            font-weight: 500;
            animation: fadeIn 0.5s;
        }
        
        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .alert-error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        .info-card {
            background-color: #e8f5e9;
            border-left: 4px solid #2EBF85;
            padding: 15px;
            margin-bottom: 25px;
            border-radius: 5px;
        }
        
        .info-card h4 {
            color: #2EBF85;
            margin-top: 0;
            margin-bottom: 10px;
        }
        
        .info-card ul {
            margin: 10px 0;
            padding-left: 20px;
        }
        
        .info-card li {
            margin-bottom: 5px;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #333;
        }
        
        .form-group input {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 16px;
            transition: border-color 0.3s;
            box-sizing: border-box;
        }
        
        .form-group input:focus {
            outline: none;
            border-color: #2EBF85;
            box-shadow: 0 0 0 2px rgba(46, 191, 133, 0.2);
        }
        
        .btn-submit {
            width: 100%;
            padding: 14px;
            background-color: #2EBF85;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.3s;
            margin-top: 10px;
        }
        
        .btn-submit:hover {
            background-color: #25a56e;
        }
        
        .btn-submit:disabled {
            background-color: #ccc;
            cursor: not-allowed;
        }
        
        .links {
            text-align: center;
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid #eee;
        }
        
        .links a {
            color: #2EBF85;
            text-decoration: none;
            display: block;
            margin-bottom: 10px;
        }
        
        .links a:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>

    <div class="container">
        <div class="card">

            <div class="logo">
                <img src="../public/images/logo-recileakki.svg" alt="RecicleAkki">
            </div>

            <h2 style="text-align: center; color: #333; margin-bottom: 5px;">Recuperar Senha</h2>
            <p style="text-align: center; color: #666; margin-bottom: 25px;">Digite seu email cadastrado</p>

            <?php if (!empty($mensagem)): ?>
                <div class="alert-message alert-<?= $tipo_mensagem ?>">
                    <?= $mensagem ?>
                </div>
            <?php endif; ?>

            <div class="info-card">
                <h4>📋 Como funciona:</h4>
                <ul>
                    <li>Digite seu email cadastrado abaixo</li>
                    <li>Enviaremos uma senha temporária</li>
                    <li>Use-a para fazer login</li>
                    <li>Altere para uma nova senha segura</li>
                </ul>
            </div>

            <form method="POST" id="formRecuperacao">
                <div class="form-group">
                    <label for="email">Email:</label>
                    <input type="email" 
                        id="email" 
                        name="email" 
                        placeholder="exemplo@email.com" 
                        required
                        value="<?= isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '' ?>">
                </div>

                <button type="submit" class="btn-submit" id="btnEnviar">
                    📧 Enviar Senha Temporária
                </button>
            </form>

            <div class="links">
                <a href="login.php">← Lembrou a senha? Voltar ao login</a>
                <a href="../index.php">🏠 Voltar para a página inicial</a>
            </div>

        </div>
    </div>

    <script>
        // Prevenir múltiplos envios
        const form = document.getElementById('formRecuperacao');
        const btnEnviar = document.getElementById('btnEnviar');
        
        form.addEventListener('submit', function() {
            btnEnviar.disabled = true;
            btnEnviar.innerHTML = '⏳ Enviando...';
        });
        
        // Focar no campo email
        document.getElementById('email').focus();
        
        // Limpar formulário se a página for recarregada
        if (window.history.replaceState) {
            window.history.replaceState(null, null, window.location.href);
        }
    </script>
    
</body>
</html>