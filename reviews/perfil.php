<?php
// perfil.php
session_start();
require_once "../conexao.php";

if (!isset($_SESSION["usuario_logado"])) {
    header("Location: login.php");
    exit();
}

// Buscar dados do usuário
$sql = "
    SELECT u.*, cr.saldo as reciclecoins,
    (SELECT COUNT(*) FROM coleta WHERE usuario_id = u.id AND status = 'realizado') as coletas_realizadas,
    (SELECT COUNT(*) FROM coleta WHERE usuario_id = u.id AND status = 'pendente') as coletas_pendentes
    FROM usuarios u
    LEFT JOIN carteira_reciclecoin cr ON u.id = cr.usuario_id
    WHERE u.id = ?
";

$stmt = $conexao->prepare($sql);
$stmt->bind_param("i", $_SESSION["usuario_id"]);
$stmt->execute();
$result = $stmt->get_result();
$usuario = $result->fetch_assoc();
$stmt->close();

if (!$usuario) {
    header("Location: logout.php");
    exit();
}

$nome_completo = trim($usuario["nome"] . " " . ($usuario["sobrenome"] ?? ""));
$primeiro_nome = explode(" ", $nome_completo)[0];

// Determinar tema atual (com fallback para claro)
$current_theme = isset($_SESSION["theme"]) ? $_SESSION["theme"] : "light";
?>

<!DOCTYPE html>
<html lang="pt-BR" data-theme="<?php echo $current_theme; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meu Perfil - RecicleAkki</title>

    <!-- CSS principal -->
    <link rel="stylesheet" href="/recicleakki/public/css/header.css">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <?php include "header.php"; ?>

    <style>
    /* ===== VARIÁVEIS GLOBAIS (SE NÃO ESTIVEREM NO header.css) ===== */
    :root {
        --primary: #2ebf85;
        --primary-dark: #25aa75;
        --primary-light: #e8f5f0;
        --secondary: #3498db;
        --secondary-dark: #2980b9;
        --secondary-light: #ebf5fb;
        --danger: #e63946;
        --danger-dark: #d32f2f;
        --danger-light: #fde8e8;
        --warning: #f39c12;
        --warning-dark: #e67e22;
        --warning-light: #fef5e7;
        --success: #27ae60;
        --success-dark: #219653;
        --success-light: #e8f5e8;
        --dark: #2c3e50;
        --dark-light: #34495e;
        --light: #f8f9fa;
        --gray: #6b7280;
        --gray-light: #9ca3af;
        --gray-lighter: #e5e7eb;
        --white: #ffffff;
        --bg-primary: #f5f7fa;
        --bg-secondary: #ffffff;
        --text-primary: #2c3e50;
        --text-secondary: #6b7280;
        --border-color: #e5e7eb;
        --radius: 12px;
        --radius-sm: 8px;
        --radius-lg: 16px;
        --shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        --shadow-lg: 0 10px 25px rgba(0, 0, 0, 0.15);
        --shadow-sm: 0 2px 5px rgba(0, 0, 0, 0.05);
        --transition: all 0.3s ease;
    }

    /* ===== VARIÁVEIS DO MODO ESCURO (APENAS QUANDO ATIVADO) ===== */
    [data-theme="dark"] {
        --primary: #2ebf85;
        --primary-dark: #34d399;
        --primary-light: #064e3b;
        --secondary: #60a5fa;
        --secondary-dark: #3b82f6;
        --secondary-light: #1e3a8a;
        --danger: #ef4444;
        --danger-dark: #dc2626;
        --danger-light: #7f1d1d;
        --warning: #f59e0b;
        --warning-dark: #d97706;
        --warning-light: #78350f;
        --success: #10b981;
        --success-dark: #059669;
        --success-light: #064e3b;
        --dark: #f8fafc;
        --dark-light: #e2e8f0;
        --light: #1e293b;
        --gray: #94a3b8;
        --gray-light: #64748b;
        --gray-lighter: #334155;
        --white: #0f172a;
        --bg-primary: #0f172a;
        --bg-secondary: #1e293b;
        --text-primary: #f1f5f9;
        --text-secondary: #cbd5e1;
        --border-color: #334155;
        --shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
        --shadow-lg: 0 10px 25px rgba(0, 0, 0, 0.4);
        --shadow-sm: 0 2px 5px rgba(0, 0, 0, 0.2);
    }

    /* ===== ESTILOS ESPECÍFICOS DO PERFIL ===== */
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
        background-color: var(--bg-primary);
        color: var(--text-primary);
        line-height: 1.6;
        transition: background-color 0.3s ease, color 0.3s ease;
    }

    .profile-container {
        max-width: 900px;
        margin: 2rem auto;
        padding: 0 1rem;
    }

    .profile-card {
        background: var(--white);
        border-radius: var(--radius);
        box-shadow: var(--shadow);
        overflow: hidden;
        border: 1px solid var(--border-color);
        transition: all 0.3s ease;
    }

    .profile-header {
        background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
        padding: 2rem;
        text-align: center;
        color: var(--text-primary);
    }

    .profile-avatar {
        width: 100px;
        height: 100px;
        margin: 0 auto 1rem;
        border-radius: 50%;
        border: 4px solid var(--white);
        overflow: hidden;
        background: var(--white);
        box-shadow: var(--shadow-lg);
    }

    .profile-avatar .avatar-placeholder {
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
        color: var(--white);
        font-size: 2.5rem;
        font-weight: 700;
    }

    .profile-header h1 {
        font-size: 1.8rem;
        margin-bottom: 0.5rem;
        font-weight: 700;
        color: var(--white);
    }

    .profile-header p {
        opacity: 0.9;
        margin-bottom: 0.25rem;
        color: var(--white);
    }

    .profile-stats {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1rem;
        padding: 1.5rem;
        background: var(--bg-primary);
    }

    .stat-card {
        background: var(--white);
        padding: 1.5rem;
        border-radius: var(--radius);
        text-align: center;
        border: 1px solid var(--border-color);
        transition: var(--transition);
    }

    .stat-card:hover {
        transform: translateY(-2px);
        box-shadow: var(--shadow);
    }

    .stat-value {
        font-size: 2rem;
        font-weight: 700;
        color: var(--primary);
        margin-bottom: 0.5rem;
    }

    .stat-card div:last-child {
        color: var(--text-secondary);
        font-size: 0.9rem;
        font-weight: 600;
    }

    .profile-info {
        padding: 2rem;
    }

    .profile-info h2 {
        color: var(--text-primary);
        margin-bottom: 1.5rem;
        font-size: 1.5rem;
        font-weight: 700;
        padding-bottom: 0.75rem;
        border-bottom: 2px solid var(--primary-light);
    }

    .info-group {
        margin-bottom: 1.5rem;
    }

    .info-group label {
        display: block;
        color: var(--text-secondary);
        font-weight: 600;
        margin-bottom: 0.5rem;
        font-size: 0.9rem;
    }

    .info-group .value {
        padding: 0.75rem 1rem;
        background: var(--bg-primary);
        border-radius: var(--radius);
        border: 1px solid var(--border-color);
        color: var(--text-primary);
        word-break: break-word;
    }

    .profile-actions {
        padding: 1.5rem;
        border-top: 1px solid var(--border-color);
        display: flex;
        gap: 1rem;
        flex-wrap: wrap;
        background: var(--bg-primary);
    }

    /* ===== BOTÕES ===== */
    .btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        padding: 0.75rem 1.5rem;
        border-radius: var(--radius);
        text-decoration: none;
        font-weight: 600;
        transition: var(--transition);
        cursor: pointer;
        border: none;
        font-size: 0.95rem;
    }

    .btn-primary {
        background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
        color: var(--white);
        box-shadow: 0 4px 12px rgba(46, 191, 133, 0.3);
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(46, 191, 133, 0.4);
    }

    .btn-outline {
        background: transparent;
        color: var(--primary);
        border: 2px solid var(--primary);
    }

    .btn-outline:hover {
        background: var(--primary-light);
        transform: translateY(-2px);
    }

    /* ===== RESPONSIVIDADE ===== */
    @media (max-width: 768px) {
        .profile-container {
            margin: 1rem auto;
            padding: 0 0.75rem;
        }

        .profile-header {
            padding: 1.5rem 1rem;
        }

        .profile-avatar {
            width: 80px;
            height: 80px;
        }

        .profile-avatar .avatar-placeholder {
            font-size: 2rem;
        }

        .profile-header h1 {
            font-size: 1.5rem;
        }

        .profile-stats {
            grid-template-columns: repeat(2, 1fr);
            padding: 1rem;
            gap: 0.75rem;
        }

        .stat-card {
            padding: 1rem;
        }

        .stat-value {
            font-size: 1.5rem;
        }

        .profile-info {
            padding: 1.5rem;
        }

        .profile-actions {
            padding: 1rem;
            gap: 0.75rem;
        }

        .btn {
            padding: 0.6rem 1rem;
            font-size: 0.9rem;
        }
    }

    @media (max-width: 480px) {
        .profile-stats {
            grid-template-columns: 1fr;
        }

        .profile-actions {
            flex-direction: column;
        }

        .btn {
            width: 100%;
            justify-content: center;
        }
    }
    </style>
</head>
<body>

    <main class="profile-container">
        <div class="profile-card">
            <div class="profile-header">
                <div class="profile-avatar">
                    <div class="avatar-placeholder">
                        <?php echo strtoupper(substr($primeiro_nome, 0, 1)); ?>
                    </div>
                </div>
                <h1><?php echo htmlspecialchars($nome_completo); ?></h1>
                <p><?php echo htmlspecialchars($usuario["email"]); ?></p>
                <p>Membro desde <?php echo date(
                    "d/m/Y",
                    strtotime($usuario["criado_em"]),
                ); ?></p>
            </div>

            <div class="profile-stats">
                <div class="stat-card">
                    <div class="stat-value"><?php echo number_format(
                        $usuario["reciclecoins"],
                        2,
                    ); ?></div>
                    <div>RecicleCoins</div>
                </div>
                <div class="stat-card">
                    <div class="stat-value"><?php echo $usuario[
                        "coletas_realizadas"
                    ]; ?></div>
                    <div>Coletas Realizadas</div>
                </div>
                <div class="stat-card">
                    <div class="stat-value"><?php echo $usuario[
                        "coletas_pendentes"
                    ]; ?></div>
                    <div>Coletas Pendentes</div>
                </div>
                <div class="stat-card">
                    <div class="stat-value">
                        <?php echo $usuario["tipo"] === "admin"
                            ? "Administrador"
                            : "Usuário"; ?>
                    </div>
                    <div>Tipo de Conta</div>
                </div>
            </div>

            <div class="profile-info">
                <h2>Informações Pessoais</h2>

                <div class="info-group">
                    <label>Nome Completo</label>
                    <div class="value"><?php echo htmlspecialchars(
                        $nome_completo,
                    ); ?></div>
                </div>

                <div class="info-group">
                    <label>Email</label>
                    <div class="value"><?php echo htmlspecialchars(
                        $usuario["email"],
                    ); ?></div>
                </div>

                <?php if (!empty($usuario["telefone"])): ?>
                <div class="info-group">
                    <label>Telefone</label>
                    <div class="value"><?php echo htmlspecialchars(
                        $usuario["telefone"],
                    ); ?></div>
                </div>
                <?php endif; ?>

                <?php if (!empty($usuario["endereco"])): ?>
                <div class="info-group">
                    <label>Endereço</label>
                    <div class="value"><?php echo nl2br(
                        htmlspecialchars($usuario["endereco"]),
                    ); ?></div>
                </div>
                <?php endif; ?>

                <div class="info-group">
                    <label>Status da Conta</label>
                    <div class="value">
                        <?php
                        $status_text = [
                            "pendente" => " Pendente de Aprovação",
                            "aprovado" => " Aprovada",
                            "reprovado" => " Reprovada",
                        ];
                        echo $status_text[$usuario["status"]] ??
                            $usuario["status"];
                        ?>
                    </div>
                </div>
            </div>

            <div class="profile-actions">
                <!--<a href="editar_perfil.php" class="btn btn-primary">
                    <i class="fas fa-edit"></i> Editar Perfil
                </a>-->
                <a href="trocar_senha.php" class="btn btn-outline">
                    <i class="fas fa-key"></i> Trocar Senha
                </a>
                <!--<a href="minhas_coletas.php" class="btn btn-outline">
                    <i class="fas fa-history"></i> Ver Coletas
                </a>
                <a href="minhas_reciclecoins.php" class="btn btn-outline">
                    <i class="fas fa-wallet"></i> Minha Carteira
                </a>-->
            </div>
        </div>
    </main>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // DEBUG: Verificar o que está acontecendo
        console.log('Tema na tag HTML:', document.documentElement.getAttribute('data-theme'));
        console.log('LocalStorage theme:', localStorage.getItem('theme'));
        console.log('Preferência do sistema:', window.matchMedia('(prefers-color-scheme: dark)').matches);

        // Se não houver tema definido, forçar modo claro
        if (!document.documentElement.getAttribute('data-theme')) {
            document.documentElement.setAttribute('data-theme', 'light');
            localStorage.setItem('theme', 'light');
            console.log('Forçado tema claro');
        }

        // Transição suave
        setTimeout(() => {
            document.body.style.transition = 'background-color 0.3s ease, color 0.3s ease';
        }, 100);
    });
    </script>
</body>
</html>
