<?php
include "../conexao.php";
session_start();

$id = $_GET['id'];
$novo_status = $_GET['s'];

$sql = "UPDATE coleta SET status = ? WHERE id = ?";
$stmt = $conexao->prepare($sql);
$stmt->bind_param("si", $novo_status, $id);
$stmt->execute();

header("Location: listar.php");
exit;
