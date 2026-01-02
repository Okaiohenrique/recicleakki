<?php
// sidebar.php - VERSÃO FINAL CONSISTENTE
$current_page = basename($_SERVER["PHP_SELF"]);
$current_path = $_SERVER["REQUEST_URI"];

function isActive($page, $current)
{
    if (is_array($page)) {
        foreach ($page as $p) {
            if (strpos($current, $p) !== false) {
                return "active";
            }
        }
        return "";
    }
    return strpos($current, $page) !== false ? "active" : "";
}
?>

<!-- SIDEBAR PRINCIPAL -->
<div class="sidebar">
    <div class="logo">
        <img src="/recicleakki/public/images/logo-recileakki-white.svg" alt="Recicleakki">
        <h2>Painel Admin</h2>
    </div>

    <ul class="menu">
        <li>
            <a href="/recicleakki/admin/dashboard.php" class="<?php echo $current_page ==
            "dashboard.php"
                ? "active"
                : ""; ?>">
                <i class="fas fa-chart-bar"></i>
                <span>Dashboard</span>
            </a>
        </li>

        <!-- <li>
            <a href="/recicleakki/admin/produtos/listar.php" class="<?php echo isActive(
                "produtos",
                $current_path,
            ); ?>">
                <i class="fas fa-shopping-bag"></i>
                <span>Produtos</span>
            </a>
        </li> -->

        <li>
            <a href="/recicleakki/admin/coletas/listar.php" class="<?php echo isActive(
                "coletas",
                $current_path,
            ); ?>">
                <i class="fas fa-recycle"></i>
                <span>Coletas</span>
            </a>
        </li>

        <li>
            <a href="/recicleakki/admin/usuarios/chat_admin.php" class="<?php echo isActive(
                "chat_admin",
                $current_path,
            ); ?>">
                <i class="fas fa-comments"></i>
                <span>Chat</span>
                <?php if (isset($total_nao_lidas) && $total_nao_lidas > 0): ?>
                    <span class="notification-badge"><?php echo $total_nao_lidas; ?></span>
                <?php endif; ?>
            </a>
        </li>

        <li>
            <a href="/recicleakki/admin/email/listar_interesse.php" class="<?php echo isActive(
                "interesse",
                $current_path,
            ); ?>">
                <i class="fas fa-users"></i>
                <span>Interesses</span>
            </a>
        </li>

        <li>
            <a href="logout.php" class="logout">
                <i class="fas fa-sign-out-alt"></i>
                <span>Sair</span>
            </a>
        </li>
    </ul>
</div>

<!-- BOTÃO TOGGLE PARA MOBILE -->
<div class="menu-toggle">
    <i class="fas fa-bars"></i>
</div>
