<?php
include "../../conexao.php";

$sql = "SELECT produtos.*, categorias.nome AS categoria
        FROM produtos
        LEFT JOIN categorias ON produtos.categoria_id = categorias.id
        ORDER BY produtos.id DESC";

$result = $conexao->query($sql);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Produtos - Admin</title>

    <link rel="stylesheet" href="../css/dashboard.css">
    <link rel="stylesheet" href="../css/produtos.css">

</head>
<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <div class="logo">
        <img src="../../public/images/logo-recileakki-white.svg" alt="logo">
        <h2>Admin</h2>
    </div>

    <ul class="menu">
        <li><a href="../dashboard.php">📊 Dashboard</a></li>
        <li><a href="listar.php" class="active">🛒 Produtos</a></li>
        <!-- <li><a href="../coletas/listar.php">🚚 Coletas</a></li> -->
        <li><a href="../usuarios/chat_admin.php">💬 Chat</a></li>
        <li><a href="../email/listar_interesse.php">👤 Lista de Interesse</a></li>
        <li><a href="../logout.php" class="logout">🚪 Sair</a></li>
    </ul>
</div>

<div class="content">

    <h2 class="titulo">Gerenciar Produtos</h2>

    <a class="btn-add" href="criar.php">+ Adicionar Produto</a>

    <table class="tabela-produtos">
        <thead>
            <tr>
                <th>ID</th>
                <th>Imagem</th>
                <th>Nome</th>
                <th>Categoria</th>
                <th>Preço</th>
                <th>Estoque</th>
                <th>Ações</th>
            </tr>
        </thead>

        <tbody>
        <?php while ($p = $result->fetch_assoc()): ?>
            <tr>
                <td><?= $p["id"] ?></td>

                <td>
                    <img src="/public/images/produtos/<?= $p[
                        "imagem"
                    ] ?>" alt="produto">
                </td>

                <td><?= $p["nome"] ?></td>
                <td><?= $p["categoria"] ?></td>
                <td>R$ <?= number_format($p["preco"], 2, ",", ".") ?></td>
                <td><?= $p["estoque"] ?></td>

                <td>
                    <a class="btn editar" href="editar.php?id=<?= $p[
                        "id"
                    ] ?>">Editar</a>
                    <a class="btn excluir" href="excluir.php?id=<?= $p[
                        "id"
                    ] ?>" onclick="return confirm('Excluir este produto?')">Excluir</a>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>

</div>

</body>
</html>
