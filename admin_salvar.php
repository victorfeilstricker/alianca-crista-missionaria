<?php
// 1. Inicia a sessão e verifica se o admin está logado
if (session_status() === PHP_SESSION_NONE) { session_start(); }

if (!isset($_SESSION['admin_id'])) {
    die("Acesso negado. Você precisa estar logado como administrador.");
}

require 'conexao.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $senha = $_POST['senha'];

    // 2. Proteção: Criptografa a senha antes de salvar
    $senha_hash = password_hash($senha, PASSWORD_DEFAULT);

    try {
        // 3. Verifica se o e-mail do administrador já está cadastrado
        $stmt_check = $pdo->prepare("SELECT id FROM administradores WHERE email = ?");
        $stmt_check->execute([$email]);

        if ($stmt_check->rowCount() > 0) {
            // Tela de Aviso de Admin Já Cadastrado (Redireciona em 10s)
            ?>
            <!DOCTYPE html>
            <html lang="pt-br">
            <head>
                <meta charset="UTF-8">
                <title>Aviso - Administrador Existente</title>
                <meta http-equiv="refresh" content="10;url=login.php">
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
                    .mensagem-aviso { 
                        background: #ffffff; 
                        padding: 40px; 
                        border-radius: 10px; 
                        box-shadow: 0 10px 30px rgba(0,0,0,0.1); 
                        text-align: center; 
                        border-top: 6px solid #ff9800; 
                    }
                    .mensagem-aviso h2 { 
                        color: #ff9800; 
                        font-size: 26px; 
                        margin-bottom: 10px; 
                    }
                    .mensagem-aviso p { 
                        color: #555; 
                        font-size: 16px; 
                        margin-bottom: 5px;
                    }
                </style>
            </head>
            <body>
                <div class="mensagem-aviso">
                    <h2>⚠️ USUÁRIO JÁ CADASTRADO</h2>
                    <p>Este e-mail de administrador já possui um registro no sistema.</p>
                    <p>Você será redirecionado para a página de login em <strong>10 segundos</strong>...</p>
                </div>
            </body>
            </html>
            <?php
            exit; // Para a execução para não tentar inserir no banco
        } else {
            // 4. Insere no banco de dados com segurança (Prepare Statement)
            $sql = "INSERT INTO administradores (nome, email, senha_hash) VALUES (?, ?, ?)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$nome, $email, $senha_hash]);

            echo "<script>alert('Administrador cadastrado com sucesso!'); window.location.href='painel.php';</script>";
        }
        
    } catch (PDOException $e) {
        echo "Erro ao cadastrar: " . $e->getMessage();
    }
}
?>