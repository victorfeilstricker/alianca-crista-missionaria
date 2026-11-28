<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require 'conexao.php';

if (!isset($_SESSION['admin_id'])) { exit; }

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // 1. Primeiro: Apaga as solicitações ligadas a essa igreja
    $stmt_solicitacoes = $pdo->prepare("DELETE FROM solicitacoes WHERE igreja_id = ?");
    $stmt_solicitacoes->execute([$id]);
    
    // 2. Depois: Apaga a igreja
    $stmt_igreja = $pdo->prepare("DELETE FROM igrejas WHERE id = ?");
    $stmt_igreja->execute([$id]);
    
    header("Location: relatorio.php?status=excluido");
    exit;
}
?>