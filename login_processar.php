<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require 'conexao.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $senha = $_POST['senha'];

    // 1. Busca os dados do administrador no banco
    $sql = "SELECT id, senha_hash FROM administradores WHERE email = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$email]);
    
    // Faz o fetch UMA ÚNICA VEZ
    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

    // 2. Verifica se o usuário existe e se a senha está correta
    if ($usuario && password_verify($senha, $usuario['senha_hash'])) {
        // LOGIN COM SUCESSO
        $_SESSION['admin_id'] = $usuario['id'];
        header("Location: painel.php");
        exit;
    } else {
        // ERRO NO LOGIN - Redireciona com aviso vermelho
        header("Location: login-admin.php?erro=1");
        exit;
    }
}
?>