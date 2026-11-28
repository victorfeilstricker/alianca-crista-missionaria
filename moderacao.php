<?php
require 'conexao.php';

$id = $_GET['id'] ?? null;
$acao = $_GET['acao'] ?? null;

if ($id && $acao) {
    if ($acao === 'aprovar') {
        $status_novo = 'aprovado';
    } elseif ($acao === 'rejeitar') {
        $status_novo = 'rejeitado';
    }

    $stmt = $pdo->prepare("UPDATE postagens SET status = ? WHERE id = ?");
    $stmt->execute([$status_novo, $id]);
}

// Volta para a tela do admin automaticamente após atualizar o banco
header("Location: admin_postagem.php"); // Verifique se o nome da sua tela de admin é exatamente este
exit;
?>