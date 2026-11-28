<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require 'conexao.php';

if (!isset($_SESSION['admin_id'])) { exit; }

if (isset($_GET['id'])) {
    $sql = "UPDATE contatos SET status = 'Lida' WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$_GET['id']]);
}

header("Location: admin_contatos.php");
exit;
?>