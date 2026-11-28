<?php
session_start();
require 'conexao.php';

// Garante que a igreja está logada
if (!isset($_SESSION['igreja_id'])) {
    die("Acesso negado. Você precisa fazer login.");
}

$id_igreja = $_SESSION['igreja_id'];

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_FILES['foto_upload'])) {
    $arquivo = $_FILES['foto_upload'];
    
    // Verifica se deu algum erro durante o envio
    if ($arquivo['error'] !== UPLOAD_ERR_OK) {
        die("<script>alert('Erro ao enviar o arquivo.'); window.history.back();</script>");
    }

    // Pega a extensão do arquivo (ex: jpg, png) e deixa em minúsculo
    $extensao = strtolower(pathinfo($arquivo['name'], PATHINFO_EXTENSION));
    
    // Segurança: Lista branca de extensões permitidas
    $permitidos = ['jpg', 'jpeg', 'png'];
    if (!in_array($extensao, $permitidos)) {
        die("<script>alert('Formato inválido! Apenas JPG ou PNG.'); window.history.back();</script>");
    }

    // Cria um nome único para a foto não sobrescrever a de outra igreja (Ex: perfil_15_1689504.jpg)
    $novo_nome = "perfil_" . $id_igreja . "_" . time() . "." . $extensao;
    $caminho_destino = "uploads/" . $novo_nome;

    // Move o arquivo da memória temporária do PHP para a sua pasta uploads
    if (move_uploaded_file($arquivo['tmp_name'], $caminho_destino)) {
        
        // Atualiza o banco de dados com o novo nome da imagem
        $stmt = $pdo->prepare("UPDATE igrejas SET foto_perfil = ? WHERE id = ?");
        $stmt->execute([$novo_nome, $id_igreja]);

        echo "<script>alert('Foto de perfil atualizada com sucesso!'); window.location.href='painel_igreja.php';</script>";
        exit;
        
    } else {
        echo "<script>alert('Erro ao salvar o arquivo. Verifique se a pasta uploads existe.'); window.history.back();</script>";
    }
}
?>