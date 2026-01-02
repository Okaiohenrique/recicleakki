<?php
include "../../conexao.php";

$id = $_GET['id'];

$sql = "DELETE FROM produtos WHERE id=$id";
$conexao->query($sql);

header("Location: listar.php");
exit();
?>
