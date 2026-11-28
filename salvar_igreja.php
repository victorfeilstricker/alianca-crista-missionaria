<?php
require 'conexao.php'; // Certifique-se de que o nome do seu arquivo de conexão é este

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 1. Recebendo os dados com os nomes corretos que vêm do HTML
    $nome = $_POST['nome_igreja'];
    $email = $_POST['email'];
    $senha = password_hash($_POST['senha'], PASSWORD_DEFAULT);
    $cidade = $_POST['cidade'];       // Antes estava 'municipio'
    $indicacao = $_POST['indicacao']; // Antes estava 'cpf_cnpj'

    // 2. Verifica se usuário já existe
    $stmt = $pdo->prepare("SELECT id FROM igrejas WHERE email = ?");
    $stmt->execute([$email]);
    
    if ($stmt->rowCount() > 0) {
        // Usuário já cadastrado com redirecionamento em 10 segundos
        echo "<h3>Usuário já cadastrado! Você será redirecionado em 10 segundos...</h3>";
        header("refresh:10;url=login.php");
        exit;
    } else {
        // 3. Insere no banco (Sem o cpf_cnpj)
        $sql = "INSERT INTO igrejas (nome_igreja, email, senha_hash, municipio, indicacao) VALUES (?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$nome, $email, $senha, $cidade, $indicacao]);

        // 4. Tela de Sucesso com Redirecionamento
        ?>
        <!DOCTYPE html>
        <html lang="pt-br">
        <head>
            <meta charset="UTF-8">
            <title>Cadastro Realizado</title>
            <meta http-equiv="refresh" content="3;url=login.php">
            <style>
                body { 
                    font-family: sans-serif; 
                    background-color: #f4f6f9; 
                    display: flex; 
                    align-items: center; 
                    justify-content: center; 
                    height: 100vh; 
                    margin: 0; 
                }
                .mensagem-sucesso { 
                    background: #ffffff; 
                    padding: 40px; 
                    border-radius: 10px; 
                    box-shadow: 0 10px 30px rgba(0,0,0,0.1); 
                    text-align: center; 
                    border-top: 6px solid #198754; 
                }
                .mensagem-sucesso h2 { 
                    color: #198754; 
                    font-size: 28px; 
                    margin-bottom: 10px; 
                }
                .mensagem-sucesso p { 
                    color: #555; 
                    font-size: 16px; 
                }
                .spinner {
                    margin-top: 20px;
                    border: 4px solid rgba(0,0,0,0.1);
                    width: 30px;
                    height: 30px;
                    border-radius: 50%;
                    border-left-color: #198754;
                    animation: spin 1s linear infinite;
                    display: inline-block;
                }
                @keyframes spin { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }
            </style>
        </head>
        <body>
            <div class="mensagem-sucesso">
                <h2>✅ CADASTRO REALIZADO!</h2>
                <p>A sua igreja foi registrada com sucesso na Aliança Cristã.</p>
                <p>Redirecionando para a tela de login...</p>
                <div class="spinner"></div>
            </div>
        </body>
        </html>
        <?php
        exit;
    }
}
?>