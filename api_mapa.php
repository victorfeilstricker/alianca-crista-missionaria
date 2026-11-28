<?php
require 'conexao.php'; // Sua conexão com o banco

// Dizemos para o navegador que este arquivo retorna dados puros em JSON
header('Content-Type: application/json');

try {
    // Busca as cidades onde existem igrejas cadastradas. 
    // O comando DISTINCT garante que, se tiver 10 igrejas em Porto Alegre, ele retorne a cidade só uma vez.
    $stmt = $pdo->query("SELECT DISTINCT municipio FROM igrejas WHERE municipio IS NOT NULL AND municipio != ''");
    $cidades = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    // Converte a lista do PHP para JSON (que o JavaScript entende)
    echo json_encode($cidades);
    
} catch (PDOException $e) {
    echo json_encode(['erro' => $e->getMessage()]);
}
?>