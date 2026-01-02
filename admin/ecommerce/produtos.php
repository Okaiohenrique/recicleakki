<!-- <?php
// product.php
session_start();
require_once "conexao.php";

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = $con->prepare("SELECT p.*, c.nome AS categoria FROM produtos p LEFT JOIN categorias c ON p.categoria_id = c.id WHERE p.id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$res = $stmt->get_result();
$produto = $res->fetch_assoc();
$stmt->close();

if (!$produto) {
    echo "Produto não encontrado";
    exit;
}
?> -->
<!doctype html>
<html lang="pt-br">

<head>
    <meta charset="utf-8">
    <title><?= htmlspecialchars($produto['nome']) ?></title>
    <link rel="stylesheet" href="../../admin/css/produtos.css">
</head>

<body>
    <?php include 'header.php'; ?>
    <header>
        <div class="header-content">

            <a href="index.php">
                <img src="../../public/images/logo-recileakki.svg" alt="Logo Recicleakki">
            </a>

            <div class="menu-nav">
                <ul>
                    <li><a href="reviews/sobre.php">Sobre nós</a></li>
                </ul>
            </div>

            <div class="side-nav" id="activeNav">
                <ul>
                    <li><a href="reviews/sobre.php">Sobre nós</a></li>
                </ul>
                <span class="close-icon">&times;</span>
            </div>

            <span class="menu-icon">&#9776;</span>
        </div>
    </header>
    <main class="product-page">
        <div class="media">
            <img src="public/images/produtos/<?= htmlspecialchars($produto['imagem']) ?>" alt="">
        </div>
        <div class="info">
            <h1><?= htmlspecialchars($produto['nome']) ?></h1>
            <p class="category"><?= htmlspecialchars($produto['categoria'] ?? '') ?></p>
            <p class="price">R$ <?= number_format($produto['preco'], 2, ',', '.') ?></p>
            <p class="desc"><?= nl2br(htmlspecialchars($produto['descricao'])) ?></p>

            <?php if ($produto['estoque'] > 0): ?>
                <form action="add_to_cart.php" method="post">
                    <input type="hidden" name="produto_id" value="<?= $produto['id'] ?>">
                    <label>Quantidade:
                        <input type="number" name="quantidade" value="1" min="1" max="<?= $produto['estoque'] ?>">
                    </label>
                    <button class="btn" type="submit">Adicionar ao carrinho</button>
                </form>
            <?php else: ?>
                <p class="out">Sem estoque</p>
            <?php endif; ?>

        </div>
    </main>
</body>

</html>