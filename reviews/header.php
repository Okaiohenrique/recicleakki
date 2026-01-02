<?php
// header.php - VERSÃO COM TEMA
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once "../conexao.php";

// Verificar se usuário está logado
$usuario_logado =
    isset($_SESSION["usuario_logado"]) && $_SESSION["usuario_logado"] === true;
$user_data = null;
$nome_completo = "Usuário";
$reciclecoins = 0;
$user_tipo = "usuario";
$user_email = "";
$primeiro_nome = "U";

if ($usuario_logado && isset($_SESSION["usuario_id"])) {
    // Buscar dados atualizados do usuário
    $sql = "
        SELECT u.*, cr.saldo as reciclecoins
        FROM usuarios u
        LEFT JOIN carteira_reciclecoin cr ON u.id = cr.usuario_id
        WHERE u.id = ?
    ";

    $stmt = $conexao->prepare($sql);
    $stmt->bind_param("i", $_SESSION["usuario_id"]);
    $stmt->execute();
    $result = $stmt->get_result();
    $user_data = $result->fetch_assoc();
    $stmt->close();

    if ($user_data) {
        $nome_completo = trim(
            $user_data["nome"] . " " . ($user_data["sobrenome"] ?? ""),
        );
        $reciclecoins = $user_data["reciclecoins"] ?? 0;
        $user_tipo = $user_data["tipo"];
        $user_email = $user_data["email"];
    } else {
        $nome_completo =
            $_SESSION["user_nome"] ?? ($_SESSION["usuario_nome"] ?? "Usuário");
        $reciclecoins = $_SESSION["user_reciclecoins"] ?? 0;
        $user_tipo =
            $_SESSION["user_tipo"] ?? ($_SESSION["usuario_tipo"] ?? "usuario");
        $user_email = $_SESSION["user_email"] ?? "";
    }

    $primeiro_nome = explode(" ", $nome_completo)[0];
}
?>
<!DOCTYPE html>
<html lang="pt-BR" data-theme="<?php echo $_SESSION["theme_preference"] ??
    "light"; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RecicleAkki</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* SEU CSS ORIGINAL (NÃO MODIFICADO) */
        /* Header Responsivo */

    </style>
</head>
<body>
    <header class="top-header" id="topHeader">
        <!-- Logo à ESQUERDA -->
        <div class="logo-area">
            <img src="/recicleakki/public/images/logo-recileakki.svg" alt="Logo RecicleAkki">
        </div>

        <!-- Botão Hamburguer para Mobile -->
        <button class="menu-toggle" id="menuToggle" aria-label="Abrir menu">
            <i class="fas fa-bars" id="menuIcon"></i>
        </button>

        <!-- Overlay para fechar menu ao clicar fora -->
        <div class="menu-overlay" id="menuOverlay"></div>

        <!-- Container do menu e usuário à DIREITA -->
        <div class="menu-container" id="menuContainer">
            <!-- Menu de Navegação Principal -->
            <nav class="menu" id="mainMenu">
                <a href="dashboard.php" class="<?php echo basename(
                    $_SERVER["PHP_SELF"],
                ) == "dashboard.php"
                    ? "active"
                    : ""; ?>">
                    <i class="fas fa-home"></i> <span>Home</span>
                </a>
                <a href="tela_principal.php" class="<?php echo basename(
                    $_SERVER["PHP_SELF"],
                ) == "tela_principal.php"
                    ? "active"
                    : ""; ?>">
                    <i class="fas fa-leaf"></i> <span>Sustentabilidade</span>
                </a>
                <a href="chat.php" class="<?php echo basename(
                    $_SERVER["PHP_SELF"],
                ) == "chat.php"
                    ? "active"
                    : ""; ?>">
                    <i class="fas fa-comments"></i> <span>Suporte</span>
                </a>
                <a href="status_de_coleta.php" class="<?php echo basename(
                    $_SERVER["PHP_SELF"],
                ) == "status_de_coleta.php"
                    ? "active"
                    : ""; ?>">
                    <i class="fas fa-truck"></i> <span>Status de Coleta</span>
                </a>
                <a href="objetivo.php" class="<?php echo basename(
                    $_SERVER["PHP_SELF"],
                ) == "objetivo.php"
                    ? "active"
                    : ""; ?>">
                    <i class="fas fa-info-circle"></i> <span>Sobre Nós</span>
                </a>
            </nav>

            <!-- Área do usuário (à direita do menu) -->
            <div class="user-area" id="userArea">
                <?php if ($usuario_logado): ?>
                    <div class="user-dropdown" id="userDropdownContainer">
                        <button class="user-toggle" id="userToggle" aria-label="Menu do usuário">
                            <div class="user-avatar">
                                <div class="avatar-placeholder">
                                    <?php echo strtoupper(
                                        substr($primeiro_nome, 0, 1),
                                    ); ?>
                                </div>
                            </div>
                            <span class="user-name"><?php echo htmlspecialchars(
                                $nome_completo,
                            ); ?></span>
                            <i class="fas fa-chevron-down"></i>
                        </button>

                        <!-- Dropdown menu -->
                        <div class="dropdown-menu" id="userDropdown">
                            <div class="dropdown-header">
                                <div class="user-info">
                                    <div class="user-avatar small">
                                        <div class="avatar-placeholder">
                                            <?php echo strtoupper(
                                                substr($primeiro_nome, 0, 1),
                                            ); ?>
                                        </div>
                                    </div>
                                    <div class="user-details">
                                        <strong><?php echo htmlspecialchars(
                                            $nome_completo,
                                        ); ?></strong>
                                        <small><?php echo htmlspecialchars(
                                            $user_email,
                                        ); ?></small>
                                        <div class="user-balance">
                                            <i class="fas fa-coins"></i>
                                            <span><?php echo number_format(
                                                $reciclecoins,
                                                2,
                                            ); ?> RecicleCoins</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="dropdown-divider"></div>

                            <a href="perfil.php" class="dropdown-item">
                                <i class="fas fa-user"></i> Meu Perfil
                            </a>
                            <!--<a href="editar_perfil.php" class="dropdown-item">
                                <i class="fas fa-edit"></i> Editar Perfil
                            </a>-->
                            <a href="trocar_senha.php" class="dropdown-item">
                                <i class="fas fa-key"></i> Trocar Senha
                            </a>

                            <!--<div class="dropdown-divider"></div>

                            <a href="minhas_coletas.php" class="dropdown-item">
                                <i class="fas fa-recycle"></i> Minhas Coletas
                            </a>

                            <a href="minhas_reciclecoins.php" class="dropdown-item">
                                <i class="fas fa-wallet"></i> Minha Carteira
                            </a>-->

                            <?php if ($user_tipo === "admin"): ?>
                                <div class="dropdown-divider"></div>
                                <a href='/recicleakki/admin/dashboard.php' class="dropdown-item admin">
                                    <i class="fas fa-crown"></i> Painel Admin
                                </a>
                            <?php endif; ?>

                            <!--<div class="dropdown-divider"></div>

                            <a href="configuracoes.php" class="dropdown-item">
                                <i class="fas fa-cog"></i> Configurações
                            </a>
                            <a href="ajuda.php" class="dropdown-item">
                                <i class="fas fa-question-circle"></i> Ajuda
                            </a>-->

                            <div class="dropdown-divider"></div>

                            <a href="../logout.php" class="dropdown-item logout">
                                <i class="fas fa-sign-out-alt"></i> Sair
                            </a>
                        </div>
                    </div>
                <?php else: ?>
                    <!-- Se não estiver logado -->
                    <div class="auth-buttons">
                        <a href="login.php" class="btn btn-outline">Entrar</a>
                        <a href="cadastro.php" class="btn btn-primary">Cadastrar</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </header>

    <!-- Botão de Tema (será criado pelo JavaScript) -->

    <!-- Script COMPLETO com Tema -->
    <script>
        (function() {
            'use strict';

            // ===== SISTEMA DE TEMA =====
            function setupThemeSystem() {
                // Criar botão de tema se não existir
                if (!document.querySelector('.theme-toggle')) {
                    const themeToggle = document.createElement('button');
                    themeToggle.className = 'theme-toggle';
                    themeToggle.setAttribute('aria-label', 'Alternar tema claro/escuro');
                    themeToggle.innerHTML = `
                        <i class="fas fa-sun sun"></i>
                        <i class="fas fa-moon moon"></i>
                    `;
                    document.body.appendChild(themeToggle);

                    // Verificar tema salvo
                    let currentTheme = localStorage.getItem('recicleakki-theme');

                    // Se não tem tema salvo, verificar preferência do sistema
                    if (!currentTheme) {
                        const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
                        currentTheme = prefersDark ? 'dark' : 'light';
                        localStorage.setItem('recicleakki-theme', currentTheme);
                    }

                    // Aplicar tema inicial
                    document.documentElement.setAttribute('data-theme', currentTheme);

                    // // Salvar no PHP session também
                    // fetch('set_theme.php?theme=' + currentTheme)
                    //     .catch(err => console.log('Não foi possível salvar tema na sessão PHP'));

                    // Configurar clique no botão
                    themeToggle.addEventListener('click', function() {
                        const html = document.documentElement;
                        const currentTheme = html.getAttribute('data-theme');
                        const newTheme = currentTheme === 'dark' ? 'light' : 'dark';

                        // Aplicar transição suave
                        html.style.transition = 'background-color 0.3s ease, color 0.3s ease';
                        html.setAttribute('data-theme', newTheme);

                        // Salvar preferência
                        localStorage.setItem('recicleakki-theme', newTheme);


                        // Remover transição após animação
                        setTimeout(() => {
                            html.style.transition = '';
                        }, 300);
                    });

                    // Ouvir mudanças na preferência do sistema
                    window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', (e) => {
                        if (!localStorage.getItem('recicleakki-theme')) {
                            const newTheme = e.matches ? 'dark' : 'light';
                            document.documentElement.setAttribute('data-theme', newTheme);
                            localStorage.setItem('recicleakki-theme', newTheme);
                        }
                    });

                    console.log('Sistema de tema configurado!');
                }
            }

            // ===== MENU MOBILE =====
            function setupMobileMenu() {
                const topHeader = document.getElementById('topHeader');
                const menuToggle = document.getElementById('menuToggle');
                const menuIcon = document.getElementById('menuIcon');
                const menuContainer = document.getElementById('menuContainer');
                const menuOverlay = document.getElementById('menuOverlay');

                if (!menuToggle || !menuContainer) return;

                menuToggle.addEventListener('click', function(e) {
                    e.stopPropagation();
                    topHeader.classList.toggle('active');
                    if (menuOverlay) menuOverlay.classList.toggle('active');

                    if (topHeader.classList.contains('active')) {
                        menuIcon.classList.remove('fa-bars');
                        menuIcon.classList.add('fa-times');
                        menuToggle.setAttribute('aria-label', 'Fechar menu');
                        document.body.style.overflow = 'hidden';
                    } else {
                        menuIcon.classList.remove('fa-times');
                        menuIcon.classList.add('fa-bars');
                        menuToggle.setAttribute('aria-label', 'Abrir menu');
                        document.body.style.overflow = '';
                    }
                });

                if (menuOverlay) {
                    menuOverlay.addEventListener('click', function() {
                        topHeader.classList.remove('active');
                        menuOverlay.classList.remove('active');
                        menuIcon.classList.remove('fa-times');
                        menuIcon.classList.add('fa-bars');
                        menuToggle.setAttribute('aria-label', 'Abrir menu');
                        document.body.style.overflow = '';
                    });
                }

                document.addEventListener('keydown', function(e) {
                    if (e.key === 'Escape' && topHeader.classList.contains('active')) {
                        topHeader.classList.remove('active');
                        if (menuOverlay) menuOverlay.classList.remove('active');
                        menuIcon.classList.remove('fa-times');
                        menuIcon.classList.add('fa-bars');
                        menuToggle.setAttribute('aria-label', 'Abrir menu');
                        document.body.style.overflow = '';
                    }
                });
            }

            // ===== DROPDOWN DO USUÁRIO =====
            function setupUserDropdown() {
                const userToggle = document.getElementById('userToggle');
                const userDropdownContainer = document.getElementById('userDropdownContainer');

                if (userToggle && userDropdownContainer) {
                    userToggle.addEventListener('click', function(e) {
                        e.stopPropagation();
                        e.preventDefault();
                        userDropdownContainer.classList.toggle('active');
                    });

                    document.addEventListener('click', function(e) {
                        if (userDropdownContainer && !userDropdownContainer.contains(e.target)) {
                            userDropdownContainer.classList.remove('active');
                        }
                    });

                    document.addEventListener('keydown', function(e) {
                        if (e.key === 'Escape' && userDropdownContainer.classList.contains('active')) {
                            userDropdownContainer.classList.remove('active');
                        }
                    });

                    if (window.innerWidth <= 768) {
                        const dropdownLinks = document.querySelectorAll('.dropdown-item');
                        dropdownLinks.forEach(link => {
                            link.addEventListener('click', () => {
                                userDropdownContainer.classList.remove('active');
                            });
                        });
                    }
                }
            }

            // ===== INICIALIZAÇÃO =====
            function init() {
                setupThemeSystem();
                setupMobileMenu();
                setupUserDropdown();

                // Fechar menus ao redimensionar
                window.addEventListener('resize', function() {
                    if (window.innerWidth > 768) {
                        const topHeader = document.getElementById('topHeader');
                        const menuIcon = document.getElementById('menuIcon');
                        const menuToggle = document.getElementById('menuToggle');
                        const menuOverlay = document.getElementById('menuOverlay');

                        if (topHeader && topHeader.classList.contains('active')) {
                            topHeader.classList.remove('active');
                            if (menuOverlay) menuOverlay.classList.remove('active');
                            if (menuIcon) {
                                menuIcon.classList.remove('fa-times');
                                menuIcon.classList.add('fa-bars');
                            }
                            if (menuToggle) {
                                menuToggle.setAttribute('aria-label', 'Abrir menu');
                            }
                            document.body.style.overflow = '';
                        }
                    }
                });
            }

            // Iniciar quando o DOM estiver pronto
            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', init);
            } else {
                init();
            }

        })();
    </script>

    <!-- PHP para salvar tema na sessão (opcional) -->
    <?php
// Criar arquivo set_theme.php na mesma pasta do header
// Conteúdo do arquivo set_theme.php:
/*
    <?php
    session_start();
    if (isset($_GET['theme']) && in_array($_GET['theme'], ['light', 'dark'])) {
        $_SESSION['theme_preference'] = $_GET['theme'];
        echo 'OK';
    }
    ?>
    */
?>
</body>
</html>
