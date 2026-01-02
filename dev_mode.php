<?php
session_start();

// USUÁRIO ADMIN FAKE PARA DESENVOLVIMENTO
$_SESSION['usuario_id'] = 999999; 
$_SESSION['tipo'] = "admin"; 
$_SESSION['dev_mode'] = true;

header("Location: admin/index.php");
exit;
