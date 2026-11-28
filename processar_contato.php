<?php
require 'conexao.php';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $sql = "INSERT INTO contatos (nome, email, mensagem) VALUES (?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$_POST['nome'], $_POST['email'], $_POST['mensagem']]);
    
    // Feedback de sucesso
    header("Location: contato.php?enviado=1");
}
?>