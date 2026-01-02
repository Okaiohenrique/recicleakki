<?php
// editar_senha.php - VERSÃO COMPATÍVEL COM SEU BANCO
session_start();
require_once "../conexao.php";

if (!isset($_SESSION["usuario_id"])) {
    header("Location: ../login.php");
    exit();
}

$usuario_id = $_SESSION["usuario_id"];
$nome = $_SESSION["nome"] ?? "Usuário";
$erro = "";
$sucesso = "";

// Verificar se o usuário tem senha temporária
$tem_senha_temp = false;
try {
    $sql = "SELECT senha_temp FROM usuarios WHERE id = ?";
    $stmt = $conexao->prepare($sql);
    $stmt->bind_param("i", $usuario_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $usuario = $result->fetch_assoc();
    $tem_senha_temp = !empty($usuario["senha_temp"]);
} catch (Exception $e) {
    error_log("Erro ao verificar senha temporária: " . $e->getMessage());
}

// Processar alteração de senha
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $senha_atual = $_POST["senha_atual"] ?? "";
    $nova_senha = $_POST["nova_senha"] ?? "";
    $confirmar_senha = $_POST["confirmar_senha"] ?? "";

    // Validações
    $erros_validacao = [];

    if (empty($senha_atual)) {
        $erros_validacao[] = "A senha atual é obrigatória!";
    }

    if (empty($nova_senha)) {
        $erros_validacao[] = "A nova senha é obrigatória!";
    } elseif (strlen($nova_senha) < 8) {
        $erros_validacao[] = "A nova senha deve ter pelo menos 8 caracteres!";
    } elseif (!preg_match("/[A-Z]/", $nova_senha)) {
        $erros_validacao[] =
            "A senha deve conter pelo menos uma letra maiúscula!";
    } elseif (!preg_match("/[a-z]/", $nova_senha)) {
        $erros_validacao[] =
            "A senha deve conter pelo menos uma letra minúscula!";
    } elseif (!preg_match("/[0-9]/", $nova_senha)) {
        $erros_validacao[] = "A senha deve conter pelo menos um número!";
    }

    if (empty($confirmar_senha)) {
        $erros_validacao[] = "A confirmação de senha é obrigatória!";
    } elseif ($nova_senha !== $confirmar_senha) {
        $erros_validacao[] = "As novas senhas não coincidem!";
    }

    if (!empty($erros_validacao)) {
        $erro = implode("<br>", $erros_validacao);
    } else {
        // Verificar senha atual (pode ser a normal ou temporária)
        try {
            $sql = "SELECT senha, senha_temp FROM usuarios WHERE id = ?";
            $stmt = $conexao->prepare($sql);
            $stmt->bind_param("i", $usuario_id);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($usuario = $result->fetch_assoc()) {
                $senha_valida = false;

                // Verificar senha principal
                if (password_verify($senha_atual, $usuario["senha"])) {
                    $senha_valida = true;
                }
                // Verificar senha temporária (se existir)
                elseif (
                    $usuario["senha_temp"] &&
                    password_verify($senha_atual, $usuario["senha_temp"])
                ) {
                    $senha_valida = true;
                }

                if ($senha_valida) {
                    // Verificar se a nova senha é igual a alguma das anteriores
                    if (
                        password_verify($nova_senha, $usuario["senha"]) ||
                        ($usuario["senha_temp"] &&
                            password_verify(
                                $nova_senha,
                                $usuario["senha_temp"],
                            ))
                    ) {
                        $erro =
                            "A nova senha não pode ser igual a uma senha anterior!";
                    } else {
                        // Atualizar senha e limpar senha temporária
                        $nova_senha_hash = password_hash(
                            $nova_senha,
                            PASSWORD_DEFAULT,
                        );

                        $sql_update = "UPDATE usuarios
                                      SET senha = ?,
                                          senha_temp = NULL,
                                          atualizado_em = NOW()
                                      WHERE id = ?";
                        $stmt_update = $conexao->prepare($sql_update);
                        $stmt_update->bind_param(
                            "si",
                            $nova_senha_hash,
                            $usuario_id,
                        );

                        if ($stmt_update->execute()) {
                            $sucesso = "Senha alterada com sucesso!";

                            // Se tinha senha temporária, mostrar mensagem específica
                            if ($tem_senha_temp) {
                                $sucesso .=
                                    " Sua senha temporária foi removida.";
                            }

                            // Registrar alteração (opcional)
                            registrarAlteracaoSenha($usuario_id, $conexao);

                            // Limpar campos
                            $_POST = [];
                            $tem_senha_temp = false; // Já foi removida
                        } else {
                            $erro =
                                "Erro ao atualizar senha no banco de dados.";
                        }
                    }
                } else {
                    $erro = "Senha atual incorreta!";

                    // Dica se o usuário tem senha temporária
                    if ($tem_senha_temp) {
                        $erro .=
                            " Lembre-se que você também pode usar sua senha temporária.";
                    }
                }
            } else {
                $erro = "Usuário não encontrado!";
            }
        } catch (Exception $e) {
            error_log("Erro ao alterar senha: " . $e->getMessage());
            $erro = "Erro no servidor. Tente novamente mais tarde.";
        }
    }
}

// Função para registrar alteração de senha (opcional)
function registrarAlteracaoSenha($usuario_id, $conexao)
{
    try {
        // Se tiver tabela de logs
        if (false) {
            // Altere para true se tiver tabela logs
            $sql_log = "INSERT INTO logs_alteracao_senha
                       (usuario_id, ip, user_agent, data)
                       VALUES (?, ?, ?, NOW())";
            $stmt_log = $conexao->prepare($sql_log);
            $ip = $_SERVER["REMOTE_ADDR"];
            $user_agent = $_SERVER["HTTP_USER_AGENT"] ?? "";
            $stmt_log->bind_param("iss", $usuario_id, $ip, $user_agent);
            $stmt_log->execute();
        }
    } catch (Exception $e) {
        error_log("Erro ao registrar log de senha: " . $e->getMessage());
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alterar Senha - Recicleakki</title>
    <link rel="stylesheet" href="/recicleakki/public/css/global.css">
    <link rel="stylesheet" href="/recicleakki/public/css/fonts.css">
    <link rel="stylesheet" href="/recicleakki/public/css/header.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* ESTILOS (mantenha os mesmos do código anterior) */
        /* Usando as variáveis CSS */
        .senha-container {
            max-width: 500px;
            margin: 40px auto;
            padding: 30px;
            background: var(--bg-secondary);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            transition: var(--transition);
        }

        .senha-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .senha-header i {
            font-size: 3rem;
            color: var(--primary);
            margin-bottom: 15px;
        }

        .senha-header h1 {
            color: var(--text-primary);
            margin-bottom: 10px;
            font-size: 1.8rem;
        }

        .senha-header p {
            color: var(--text-secondary);
            font-size: 0.95rem;
        }

        .alert-temp-password {
            background: var(--warning-light, #fff3cd);
            border: 1px solid var(--warning-border, #ffeaa7);
            color: var(--warning-dark, #856404);
            padding: 12px 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
        }

        .alert-temp-password i {
            margin-right: 10px;
            font-size: 1.2rem;
        }

        .senha-form .form-group {
            margin-bottom: 25px;
        }

        .senha-form label {
            display: block;
            margin-bottom: 8px;
            color: var(--text-primary);
            font-weight: 500;
        }

        .senha-form .input-with-icon {
            position: relative;
        }

        .senha-form input {
            width: 100%;
            padding: 14px 45px 14px 15px;
            border: 2px solid var(--border-color);
            border-radius: 8px;
            font-size: 1rem;
            transition: all 0.3s;
            background: var(--bg-secondary);
            color: var(--text-primary);
        }

        .senha-form input:focus {
            border-color: var(--primary);
            outline: none;
            box-shadow: 0 0 0 3px rgba(46, 191, 133, 0.1);
        }

        .senha-form .toggle-password {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: var(--gray);
            cursor: pointer;
            font-size: 1.1rem;
        }

        .strength-meter {
            height: 6px;
            background: var(--border-color);
            border-radius: 3px;
            margin-top: 8px;
            overflow: hidden;
        }

        .strength-fill {
            height: 100%;
            width: 0%;
            transition: width 0.3s, background 0.3s;
            border-radius: 3px;
        }

        .strength-text {
            font-size: 0.85rem;
            margin-top: 5px;
            color: var(--text-secondary);
        }

        .requirements {
            background: var(--light);
            padding: 15px;
            border-radius: 8px;
            margin-top: 20px;
            font-size: 0.9rem;
        }

        .requirements h4 {
            margin-top: 0;
            color: var(--text-primary);
            font-size: 0.95rem;
        }

        .requirements ul {
            list-style: none;
            padding: 0;
            margin: 10px 0 0 0;
        }

        .requirements li {
            margin-bottom: 6px;
            display: flex;
            align-items: center;
            color: var(--text-secondary);
        }

        .requirements li i {
            margin-right: 8px;
            font-size: 0.8rem;
        }

        .requirements li.valid i {
            color: var(--success);
        }

        .requirements li.invalid i {
            color: var(--danger);
        }

        /* Botão de alterar senha melhorado */
        .btn-alterar {
            width: 100%;
            padding: 16px;
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            color: var(--white);
            border: none;
            border-radius: 10px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 20px;
            position: relative;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(46, 191, 133, 0.3);
            letter-spacing: 0.5px;
        }

        .btn-alterar:hover {
            background: linear-gradient(135deg, var(--primary-dark) 0%, var(--primary) 100%);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(46, 191, 133, 0.4);
        }

        .btn-alterar:active {
            transform: translateY(0);
            box-shadow: 0 2px 10px rgba(46, 191, 133, 0.3);
        }

        .btn-alterar:disabled {
            background: linear-gradient(135deg, var(--gray) 0%, #a0a0a0 100%);
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
        }

        /* Efeito de brilho ao passar o mouse */
        .btn-alterar::after {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg,
                transparent,
                rgba(255, 255, 255, 0.2),
                transparent);
            transition: left 0.7s;
        }

        .btn-alterar:hover::after {
            left: 100%;
        }

        .alert {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 25px;
            border: 1px solid transparent;
        }

        .alert-success {
            background: rgba(39, 174, 96, 0.1);
            color: var(--success);
            border-color: rgba(39, 174, 96, 0.2);
        }

        .alert-error {
            background: rgba(230, 57, 70, 0.1);
            color: var(--danger);
            border-color: rgba(230, 57, 70, 0.2);
        }

        .back-link {
            display: inline-block;
            margin-top: 20px;
            color: var(--primary);
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s;
        }

        .back-link:hover {
            text-decoration: underline;
            color: var(--primary-dark);
        }

        /* Adicionando variáveis extras para modo escuro */
        :root {
            --warning-light: #fff3cd;
            --warning-border: #ffeaa7;
            --warning-dark: #856404;
        }

        [data-theme="dark"] {
            --warning-light: rgba(245, 158, 11, 0.1);
            --warning-border: rgba(245, 158, 11, 0.3);
            --warning-dark: #f59e0b;
        }

        @media (max-width: 768px) {
            .senha-container {
                margin: 20px;
                padding: 20px;
            }

            .btn-alterar {
                padding: 14px;
                font-size: 1rem;
            }
        }

        /* Adicionando ícone ao botão (opcional) */
        .btn-alterar i {
            margin-right: 8px;
            font-size: 1rem;
        }
    </style>
</head>
<body>
    <?php include "header.php"; ?>

    <div class="senha-container">
        <div class="senha-header">
            <i class="fas fa-key"></i>
            <h1>Alterar Senha</h1>
            <p>Olá, <?= htmlspecialchars(
                $nome,
            ) ?>. Para sua segurança, escolha uma senha forte.</p>

            <?php if ($tem_senha_temp): ?>
                <div class="alert-temp-password">
                    <i class="fas fa-info-circle"></i>
                    <div>
                        <strong>Você tem uma senha temporária ativa.</strong><br>
                        Você pode usar sua senha atual <strong>ou</strong> a senha temporária para fazer a alteração.
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <?php if ($sucesso): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i>
                <div><?= nl2br(htmlspecialchars($sucesso)) ?></div>
            </div>
        <?php endif; ?>

        <?php if ($erro): ?>
            <div class="alert alert-error">
                <i class="fas fa-exclamation-triangle"></i>
                <div><?= nl2br(htmlspecialchars($erro)) ?></div>
            </div>
        <?php endif; ?>

        <form method="POST" class="senha-form" id="senhaForm">
            <div class="form-group">
                <label for="senha_atual">
                    Senha Atual
                    <?php if ($tem_senha_temp): ?>
                        <small style="color: #666; font-weight: normal;">(ou senha temporária)</small>
                    <?php endif; ?>
                </label>
                <div class="input-with-icon">
                    <input type="password"
                           id="senha_atual"
                           name="senha_atual"
                           placeholder="Digite sua senha atual"
                           required
                           autocomplete="current-password">
                    <button type="button" class="toggle-password" data-target="senha_atual">
                        <i class="fas fa-eye"></i>
                    </button>
                </div>
            </div>

            <div class="form-group">
                <label for="nova_senha">Nova Senha</label>
                <div class="input-with-icon">
                    <input type="password"
                           id="nova_senha"
                           name="nova_senha"
                           placeholder="Digite a nova senha"
                           required
                           minlength="8"
                           autocomplete="new-password">
                    <button type="button" class="toggle-password" data-target="nova_senha">
                        <i class="fas fa-eye"></i>
                    </button>
                </div>
                <div class="strength-meter">
                    <div class="strength-fill" id="strengthFill"></div>
                </div>
                <div class="strength-text" id="strengthText">Força da senha: muito fraca</div>
            </div>

            <div class="form-group">
                <label for="confirmar_senha">Confirmar Nova Senha</label>
                <div class="input-with-icon">
                    <input type="password"
                           id="confirmar_senha"
                           name="confirmar_senha"
                           placeholder="Digite novamente a nova senha"
                           required
                           autocomplete="new-password">
                    <button type="button" class="toggle-password" data-target="confirmar_senha">
                        <i class="fas fa-eye"></i>
                    </button>
                </div>
                <div id="confirmMessage" class="strength-text"></div>
            </div>

            <div class="requirements">
                <h4><i class="fas fa-shield-alt"></i> Requisitos de segurança:</h4>
                <ul>
                    <li id="req-length" class="invalid">
                        <i class="fas fa-times"></i> Pelo menos 8 caracteres
                    </li>
                    <li id="req-uppercase" class="invalid">
                        <i class="fas fa-times"></i> Pelo menos uma letra maiúscula
                    </li>
                    <li id="req-lowercase" class="invalid">
                        <i class="fas fa-times"></i> Pelo menos uma letra minúscula
                    </li>
                    <li id="req-number" class="invalid">
                        <i class="fas fa-times"></i> Pelo menos um número
                    </li>
                    <li id="req-match" class="invalid">
                        <i class="fas fa-times"></i> As senhas devem coincidir
                    </li>
                </ul>
            </div>

            <button type="submit" class="btn-alterar" id="btnAlterar" disabled>
                <i class="fas fa-save"></i> Alterar Senha
            </button>

            <div style="text-align: center; margin-top: 20px;">
                <a href="perfil.php" class="back-link">
                    <i class="fas fa-arrow-left"></i> Voltar para o perfil
                </a>
            </div>
        </form>
    </div>

    <script>
        // VALIDAÇÃO EM TEMPO REAL (JavaScript mantido igual)
        const novaSenhaInput = document.getElementById('nova_senha');
        const confirmSenhaInput = document.getElementById('confirmar_senha');
        const strengthFill = document.getElementById('strengthFill');
        const strengthText = document.getElementById('strengthText');
        const btnAlterar = document.getElementById('btnAlterar');

        const requirements = {
            length: document.getElementById('req-length'),
            uppercase: document.getElementById('req-uppercase'),
            lowercase: document.getElementById('req-lowercase'),
            number: document.getElementById('req-number'),
            match: document.getElementById('req-match')
        };

        function checkPasswordStrength(password) {
            let score = 0;

            if (password.length >= 8) score++;
            if (password.length >= 12) score++;
            if (/[A-Z]/.test(password)) score++;
            if (/[a-z]/.test(password)) score++;
            if (/[0-9]/.test(password)) score++;

            return score;
        }

        function updateStrengthVisual(password) {
            const strength = checkPasswordStrength(password);

            let width = 0;
            let color = '#dc3545';
            let text = 'Muito fraca';

            if (strength >= 3) {
                width = 40;
                color = '#ffc107';
                text = 'Fraca';
            }
            if (strength >= 4) {
                width = 60;
                color = '#ffc107';
                text = 'Média';
            }
            if (strength >= 5) {
                width = 80;
                color = '#28a745';
                text = 'Forte';
            }
            if (strength >= 6) {
                width = 100;
                color = '#2EBF85';
                text = 'Muito forte';
            }

            strengthFill.style.width = width + '%';
            strengthFill.style.backgroundColor = color;
            strengthText.textContent = `Força da senha: ${text}`;
            strengthText.style.color = color;
        }

        function validateRequirements(password, confirmPassword) {
            let allValid = true;

            const lengthValid = password.length >= 8;
            updateRequirement('length', lengthValid);

            const uppercaseValid = /[A-Z]/.test(password);
            updateRequirement('uppercase', uppercaseValid);

            const lowercaseValid = /[a-z]/.test(password);
            updateRequirement('lowercase', lowercaseValid);

            const numberValid = /[0-9]/.test(password);
            updateRequirement('number', numberValid);

            const matchValid = password && confirmPassword && password === confirmPassword;
            updateRequirement('match', matchValid);

            allValid = lengthValid && uppercaseValid && lowercaseValid &&
                      numberValid && matchValid;

            btnAlterar.disabled = !allValid;

            return allValid;
        }

        function updateRequirement(type, isValid) {
            const element = requirements[type];
            if (isValid) {
                element.classList.remove('invalid');
                element.classList.add('valid');
                element.querySelector('i').className = 'fas fa-check';
            } else {
                element.classList.remove('valid');
                element.classList.add('invalid');
                element.querySelector('i').className = 'fas fa-times';
            }
        }

        novaSenhaInput.addEventListener('input', function() {
            const password = this.value;
            const confirmPassword = confirmSenhaInput.value;

            updateStrengthVisual(password);
            validateRequirements(password, confirmPassword);
        });

        confirmSenhaInput.addEventListener('input', function() {
            const password = novaSenhaInput.value;
            const confirmPassword = this.value;

            const confirmMessage = document.getElementById('confirmMessage');
            if (!password) {
                confirmMessage.textContent = '';
            } else if (password === confirmPassword) {
                confirmMessage.textContent = '✓ As senhas coincidem';
                confirmMessage.style.color = '#2EBF85';
            } else {
                confirmMessage.textContent = '✗ As senhas não coincidem';
                confirmMessage.style.color = '#dc3545';
            }

            validateRequirements(password, confirmPassword);
        });

        document.querySelectorAll('.toggle-password').forEach(button => {
            button.addEventListener('click', function() {
                const targetId = this.getAttribute('data-target');
                const input = document.getElementById(targetId);
                const icon = this.querySelector('i');

                if (input.type === 'password') {
                    input.type = 'text';
                    icon.className = 'fas fa-eye-slash';
                } else {
                    input.type = 'password';
                    icon.className = 'fas fa-eye';
                }
            });
        });

        document.getElementById('senhaForm').addEventListener('submit', function(e) {
            const password = novaSenhaInput.value;
            const confirmPassword = confirmSenhaInput.value;

            if (!validateRequirements(password, confirmPassword)) {
                e.preventDefault();
                alert('Por favor, corrija os erros no formulário antes de enviar.');
            }
        });
    </script>
</body>
</html>
