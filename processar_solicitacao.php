<?php
// 1. Inicia a sessão e conecta ao banco
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require 'conexao.php';

// 2. Proteção: Garante que apenas igrejas logadas possam enviar solicitações
if (!isset($_SESSION['igreja_id'])) {
    header("Location: login.php");
    exit;
}

// 3. Verifica se o formulário foi enviado via POST e se o campo não está vazio
if ($_SERVER["REQUEST_METHOD"] == "POST" && !empty(trim($_POST['descricao']))) {
    
    $igreja_id = $_SESSION['igreja_id'];
    $descricao = trim($_POST['descricao']);

    // 4. Prepara o comando SQL de inserção
    // Nota: Não precisamos enviar a 'data_solicitacao' nem o 'status', 
    // pois o banco de dados já coloca a data atual e o status 'Pendente' automaticamente!
    $sql = "INSERT INTO solicitacoes (igreja_id, descricao) VALUES (:igreja_id, :descricao)";
    $stmt = $pdo->prepare($sql);
    
    // 5. Executa a inserção e redireciona de volta
    if ($stmt->execute(['igreja_id' => $igreja_id, 'descricao' => $descricao])) {
        // Sucesso: Redireciona com o gatilho da mensagem verde
        header("Location: painel_igreja.php?sucesso_solicitacao=1");
        exit;
    } else {
        // Em caso de falha no servidor
        echo "Erro ao registrar a solicitação no banco de dados.";
    }
} else {
    // Se alguém tentar acessar a página direto pela URL, devolve para o painel
    header("Location: painel_igreja.php");
    exit;
}
?>