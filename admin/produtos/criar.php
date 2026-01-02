<?php
include "../../conexao.php";

$categorias = $conexao->query("SELECT * FROM categorias");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nome = $_POST['nome'];
    $descricao = $_POST['descricao'];
    $preco = $_POST['preco'];
    $estoque = $_POST['estoque'];
    $categoria = $_POST['categoria'];

    $imagem = "";
    if (!empty($_FILES['imagem']['name'])) {
        $imagem = time() . "-" . basename($_FILES['imagem']['name']);
        move_uploaded_file($_FILES['imagem']['tmp_name'], "../../public/images/produtos/" . $imagem);
    }

    $sql = "INSERT INTO produtos (categoria_id, nome, descricao, preco, imagem, estoque)
            VALUES ('$categoria', '$nome', '$descricao', '$preco', '$imagem', '$estoque')";

    $conexao->query($sql);

    header("Location: ../../reviews/tela_principal.php");

}
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Adicionar Produto</title>

    <link rel="stylesheet" href="../css/dashboard.css">
    <link rel="stylesheet" href="../css/criar_produto.css">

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
        <li><a href="../coletas/listar.php">🚚 Coletas</a></li>
        <li><a href="../../reviews/chat.php">💬 Chat</a></li>
        <li><a href="../email/listar_interesse.php">👤 Lista de Interesse</a></li>
        <li><a href="../logout.php" class="logout">🚪 Sair</a></li>
    </ul>
</div>

<!-- CONTEÚDO PRINCIPAL -->
<div class="content">

    <h2 class="titulo">Adicionar Produto</h2>

    <form class="form-produto" action="" method="POST" enctype="multipart/form-data">

        <label>Nome:</label>
        <input type="text" name="nome" required>

        <label>Descrição:</label>
        <textarea name="descricao" required></textarea>

        <label>Preço:</label>
        <input type="number" name="preco" step="0.01" required>

        <label>Estoque:</label>
        <input type="number" name="estoque" required>

        <label>Categoria:</label>
        <select name="categoria">
            <?php while ($c = $categorias->fetch_assoc()): ?>
                <option value="<?= $c['id'] ?>"><?= $c['nome'] ?></option>
            <?php endwhile; ?>
        </select>

        <label>Imagem:</label>
        <input type="file" name="imagem" required>

        <button type="submit" class="btn-salvar">Salvar</button>

    </form>

</div>

</body>
</html>
