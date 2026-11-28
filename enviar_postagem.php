<?php
require 'conexao.php'; 

$nome_pastor = $_POST['nome_pastor'];
$nome_igreja = $_POST['nome_igreja'];

if (isset($_FILES['arquivo_post']) && $_FILES['arquivo_post']['error'] === UPLOAD_ERR_OK) {
    $arquivo = $_FILES['arquivo_post'];
    $extensao = strtolower(pathinfo($arquivo['name'], PATHINFO_EXTENSION));
    
    // 1. Descobre se é vídeo ou foto baseado na extensão
    $tipo = 'foto'; // Define foto como padrão
    if (in_array($extensao, ['mp4', 'avi', 'webm', 'mov'])) {
        $tipo = 'video';
    }
    
    $nome_arquivo = "post_" . time() . "." . $extensao;
    $caminho_destino = "uploads/" . $nome_arquivo;
    
    if (move_uploaded_file($arquivo['tmp_name'], $caminho_destino)) {
        
        // 2. Adiciona a variável $tipo no banco de dados
        $stmt = $pdo->prepare("INSERT INTO postagens (nome_pastor, nome_igreja, arquivo, tipo) VALUES (?, ?, ?, ?)");
        $stmt->execute([$nome_pastor, $nome_igreja, $nome_arquivo, $tipo]);
        
        echo "<script>alert('Postagem enviada com sucesso! Aguardando aprovação do administrador.'); window.location.href='feed.php';</script>";
    } else {
        echo "<script>alert('Erro ao salvar o arquivo.'); window.history.back();</script>";
    }
}
?>