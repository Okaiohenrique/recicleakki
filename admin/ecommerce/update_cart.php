<?php
// update_cart.php
session_start();
require_once "conexao.php";
if (empty($_SESSION['usuario_id'])) { header("Location: reviews/login.php"); exit; }

$cid = (int)($_POST['cid'] ?? 0);
$qtd = max(1, (int)($_POST['quantidade'] ?? 1));

// verifica estoque do produto através do carrinho
$stmt = $conexao->prepare("SELECT produto_id FROM carrinho WHERE id = ?");
$stmt->bind_param("i",$cid);
$stmt->execute();
$stmt->bind_result($pid);
if (!$stmt->fetch()) { $stmt->close(); header("Location: cart.php"); exit; }
$stmt->close();

$stmt2 = $conexao->prepare("SELECT estoque FROM produtos WHERE id = ?");
$stmt2->bind_param("i",$pid);
$stmt2->execute();
$stmt2->bind_result($estoque);
$stmt2->fetch();
$stmt2->close();

if ($qtd > $estoque) {
    $_SESSION['msg'] = "Quantidade maior que estoque.";
    header("Location: cart.php");
    exit;
}

$stmt3 = $conexao->prepare("UPDATE carrinho SET quantidade = ? WHERE id = ?");
$stmt3->bind_param("ii",$qtd,$cid);
$stmt3->execute();
$stmt3->close();

header("Location: cart.php");
exit;
