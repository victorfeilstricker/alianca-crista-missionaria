<?php
session_start();
require 'conexao.php'; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $senha = trim($_POST['senha']);

    try {
        // 1. Busca a igreja pelo e-mail no banco
        $stmt = $pdo->prepare("SELECT * FROM igrejas WHERE email = ?");
        $stmt->execute([$email]);
        $igreja = $stmt->fetch(PDO::FETCH_ASSOC);

        // 2. Lendo a coluna correta do banco: senha_hash
        if ($igreja && password_verify($senha, $igreja['senha_hash'])) {
            
            // 3. Login aprovado! Salva os dados na sessão
            $_SESSION['igreja_id'] = $igreja['id'];
            $_SESSION['igreja_nome'] = $igreja['nome_igreja'];
            
            // Redireciona para o painel da igreja (ajuste o nome da página se for diferente)
            header("Location: painel_igreja.php"); 
            exit;
            
        } else {
            // Se errou a senha ou o e-mail não existe
            echo "<script>
                    alert('E-mail ou senha incorretos!');
                    window.location.href='login.php';
                  </script>";
            exit;
        }
    } catch (PDOException $e) {
        echo "Erro no banco de dados: " . $e->getMessage();
    }
}
?>