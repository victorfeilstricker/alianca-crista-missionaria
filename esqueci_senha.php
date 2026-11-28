<?php
require 'conexao.php';

$mensagem_tela = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);

    // 1. Verifica se o e-mail existe no banco
    $stmt = $pdo->prepare("SELECT id, nome_igreja FROM igrejas WHERE email = ?");
    $stmt->execute([$email]);
    $igreja = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($igreja) {
        // 2. Gera um token único e a data de expiração (1 hora de validade)
        $token = bin2hex(random_bytes(32)); 
        $expiracao = date('Y-m-d H:i:s', strtotime('+1 hour'));

        // 3. Salva o token no banco de dados
        $stmt_token = $pdo->prepare("UPDATE igrejas SET token_recuperacao = ?, token_expiracao = ? WHERE email = ?");
        $stmt_token->execute([$token, $expiracao, $email]);

        // 4. Prepara o link e envia o e-mail
        // ATENÇÃO: Troque "seudominio.com.br" pelo link real do seu site na Hostinger
        $link_recuperacao = "https://seudominio.com.br/redefinir_senha.php?token=" . $token;

        $assunto = "Recuperação de Senha - Rede Cristã RS";
        $mensagem_email = "
        <html>
        <body style='font-family: Arial; color: #333;'>
            <h2>Olá, " . $igreja['nome_igreja'] . "!</h2>
            <p>Você solicitou a redefinição da sua senha.</p>
            <p>Clique no link abaixo para criar uma nova senha (este link é válido por 1 hora):</p>
            <p><a href='$link_recuperacao' style='background: #198754; color: white; padding: 10px 15px; text-decoration: none; border-radius: 5px;'>Redefinir Minha Senha</a></p>
            <br>
            <p>Se você não pediu isso, apenas ignore este e-mail.</p>
        </body>
        </html>";

        $headers  = "MIME-Version: 1.0\r\n";
        $headers .= "Content-type:text/html;charset=UTF-8\r\n";
        $headers .= "From: Rede Cristã <contato@seudominio.com.br>\r\n"; // Seu e-mail da Hostinger

        @mail($email, $assunto, $mensagem_email, $headers);
    }
    
    // Por segurança, sempre mostramos a mesma mensagem, mesmo se o e-mail não existir (evita que hackers descubram e-mails válidos)
    $mensagem_tela = "<div style='background: #d4edda; color: #155724; padding: 15px; border-radius: 5px; text-align: center; margin-bottom: 20px;'>
                        Se o e-mail estiver cadastrado, você receberá um link de recuperação em instantes. Verifique sua caixa de entrada e o SPAM.
                      </div>";
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Esqueci Minha Senha</title>
    <style>
        body { font-family: sans-serif; background: #f4f6f9; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .caixa-login { background: white; padding: 40px; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); width: 100%; max-width: 400px; text-align: center; border-top: 5px solid #198754; }
        input { width: 90%; padding: 10px; margin: 10px 0; border: 1px solid #ccc; border-radius: 4px; }
        button { background: #198754; color: white; border: none; padding: 12px; width: 100%; border-radius: 4px; cursor: pointer; font-weight: bold; margin-top: 10px; }
        button:hover { background: #0a5223; }
        a { color: #198754; text-decoration: none; font-size: 14px; display: block; margin-top: 15px; }
    </style>
</head>
<body>
    <div class="caixa-login">
        <h2 style="color: #198754;">Recuperar Senha</h2>
        <p style="color: #555; font-size: 14px; margin-bottom: 20px;">Digite seu e-mail de cadastro. Enviaremos um link seguro para você.</p>
        
        <?php echo $mensagem_tela; ?>

        <form method="POST">
            <input type="email" name="email" placeholder="E-mail da Igreja" required>
            <button type="submit">Enviar Link de Recuperação</button>
        </form>
        <a href="login.php">Voltar para o Login</a>
    </div>
</body>
</html>