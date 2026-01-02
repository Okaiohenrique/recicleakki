<?php
// cart.php
session_start();
require_once "conexao.php";
if (empty($_SESSION['usuario_id'])) {
    header("Location: reviews/login.php");
    exit;
}
$uid = (int)$_SESSION['usuario_id'];

// buscar itens do carrinho
$stmt = $conexao->prepare("SELECT c.id as cid, p.id as pid, p.nome, p.preco, p.imagem, c.quantidade, p.estoque
                       FROM carrinho c
                       JOIN produtos p ON p.id = c.produto_id
                       WHERE c.usuario_id = ?");
$stmt->bind_param("i", $uid);
$stmt->execute();
$res = $stmt->get_result();
$itens = $res->fetch_all(MYSQLI_ASSOC);
$stmt->close();

$total = 0;
foreach ($itens as $it) $total += $it['preco'] * $it['quantidade'];
?>
<!doctype html>
<html lang="pt-br">

<head>
    <meta charset="utf-8">
    <title>Carrinho</title>
    <link rel="stylesheet" href="public/css/cart.css">
</head>

<body>
    <?php include 'header.php'; ?>
    <main class="cart container">
        <h1>Seu Carrinho</h1>

        <?php if (empty($itens)): ?>
            <p>Seu carrinho está vazio. <a href="tela_principal.php">Ver produtos</a></p>
        <?php else: ?>
            <table class="cart-table">
                <thead>
                    <tr>
                        <th>Produto</th>
                        <th>Preço</th>
                        <th>Quantidade</th>
                        <th>Subtotal</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($itens as $i): ?>
                        <tr>
                            <td class="prod"><img src="public/images/produtos/<?= $i['imagem'] ?>" alt=""><span><?= htmlspecialchars($i['nome']) ?></span></td>
                            <td>R$ <?= number_format($i['preco'], 2, ',', '.') ?></td>
                            <td>
                                <form action="update_cart.php" method="post">
                                    <input type="hidden" name="cid" value="<?= $i['cid'] ?>">
                                    <input type="number" name="quantidade" min="1" max="<?= $i['estoque'] ?>" value="<?= $i['quantidade'] ?>">
                                    <button type="submit">Atualizar</button>
                                </form>
                            </td>
                            <td>R$ <?= number_format($i['preco'] * $i['quantidade'], 2, ',', '.') ?></td>
                            <td>
                                <a href="remove_from_cart.php?cid=<?= $i['cid'] ?>" class="btn-danger" onclick="return confirm('Remover?')">Remover</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <div class="cart-summary">
                <p>Total: <strong>R$ <?= number_format($total, 2, ',', '.') ?></strong></p>
                <a class="btn" href="tela_principal.php">Continuar comprando</a>
                <a class="btn primary" href="checkout.php">Finalizar compra</a>
            </div>
        <?php endif; ?>
    </main>
</body>

</html>