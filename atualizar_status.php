<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require 'conexao.php';

// Segurança: Só o admin logado pode fazer isso
if (!isset($_SESSION['admin_id'])) {
    header("Location: login-admin.php");
    exit;
}

// Verifica se a URL enviou o ID da solicitação e o novo status
if (isset($_GET['id']) && isset($_GET['status'])) {
    $id_solicitacao = $_GET['id'];
    $novo_status = $_GET['status']; // Vai receber 'Aprovado' ou 'Negado'

    // Medida de segurança: Garante que só esses dois status sejam aceitos
    if ($novo_status === 'Aprovado' || $novo_status === 'Negado') {
        
        // Atualiza no banco de dados
        $sql = "UPDATE solicitacoes SET status = :status WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['status' => $novo_status, 'id' => $id_solicitacao]);
    }
}

// Depois de atualizar o banco, devolve o admin para a tela de solicitações
header("Location: solicitacao.php");
exit;
?>