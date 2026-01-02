<?php
include "../../conexao.php";

$id = $_GET['id'];
$categorias = $conexao->query("SELECT * FROM categorias");

$produto = $conexao->query("SELECT * FROM produtos WHERE id = $id")->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nome = $_POST['nome'];
    $descricao = $_POST['descricao'];
    $preco = $_POST['preco'];
    $estoque = $_POST['estoque'];
    $categoria = $_POST['categoria'];

    $imagem = $produto['imagem'];

    if (!empty($_FILES['imagem']['name'])) {
        $imagem = time() . "-" . basename($_FILES['imagem']['name']);
        move_uploaded_file($_FILES['imagem']['tmp_name'], "../../public/images/produtos/" . $imagem);
    }

    $sql = "UPDATE produtos SET 
                categoria_id='$categoria',
                nome='$nome',
                descricao='$descricao',
                preco='$preco',
                imagem='$imagem',
                estoque='$estoque'
            WHERE id=$id";

    $conexao->query($sql);

    header("Location: listar.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="../admin/css/produtos.css">
    <title>Editar Produto</title>
</head>
<body>

<h2>Editar Produto</h2>

<form action="" method="POST" enctype="multipart/form-data">

    <label>Nome:</label><br>
    <input type="text" name="nome" value="<?= $produto['nome'] ?>" required><br><br>

    <label>Descrição:</label><br>
    <textarea name="descricao" required><?= $produto['descricao'] ?></textarea><br><br>

    <label>Preço:</label><br>
    <input type="number" name="preco" value="<?= $produto['preco'] ?>" step="0.01" required><br><br>

    <label>Estoque:</label><br>
    <input type="number" name="estoque" value="<?= $produto['estoque'] ?>" required><br><br>

    <label>Categoria:</label><br>
    <select name="categoria">
        <?php while ($c = $categorias->fetch_assoc()): ?>
            <option value="<?= $c['id'] ?>" <?= $c['id']==$produto['categoria_id']?'selected':'' ?>>
                <?= $c['nome'] ?>
            </option>
        <?php endwhile; ?>
    </select><br><br>

    <label>Imagem atual:</label><br>
    <img src="/public/images/produtos/<?= $produto['imagem'] ?>" width="120"><br><br>

    <label>Trocar imagem:</label><br>
    <input type="file" name="imagem"><br><br>

    <button type="submit">Salvar alterações</button>

</form>

</body>
</html>
