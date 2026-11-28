<?php
require 'conexao.php';

$mensagem_tela = "";
$mostrar_formulario = false;

// 1. Pega o token que veio pelo link do e-mail (ex: redefinir_senha.php?token=codigo...)
$token = $_GET['token'] ?? '';

if (empty($token)) {
    die("Link inválido ou quebrado.");
}

// 2. Confere se o token existe e se ainda está no prazo de validade
$stmt = $pdo->prepare("SELECT id FROM igrejas WHERE token_recuperacao = ? AND token_expiracao > NOW()");
$stmt->execute([$token]);
$igreja = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$igreja) {
    $mensagem_tela = "<div style='color: red; padding: 15px;'>❌ Este link é inválido ou já expirou. Peça um novo link.</div>";
} else {
    $mostrar_formulario = true; // O token é válido, podemos mostrar a tela de nova senha
}

// 3. Processa a nova senha quando o usuário clica em "Salvar"
if ($_SERVER["REQUEST_METHOD"] == "POST" && $mostrar_formulario) {
    $nova_senha = $_POST['nova_senha'];
    $senha_hash = password_hash($nova_senha, PASSWORD_DEFAULT);

    // Atualiza a senha e "limpa" o token para ele não poder ser usado de novo
    $stmt_update = $pdo->prepare("UPDATE igrejas SET senha_hash = ?, token_recuperacao = NULL, token_expiracao = NULL WHERE id = ?");
    $stmt_update->execute([$senha_hash, $igreja['id']]);

    echo "<script>alert('Senha alterada com sucesso! Você já pode fazer login.'); window.location.href='login.php';</script>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Criar Nova Senha</title>
    <style>
        body { font-family: sans-serif; background: #f4f6f9; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .caixa-login { background: white; padding: 40px; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); width: 100%; max-width: 400px; text-align: center; border-top: 5px solid #198754; }
        input { width: 90%; padding: 10px; margin: 10px 0; border: 1px solid #ccc; border-radius: 4px; }
        button { background: #198754; color: white; border: none; padding: 12px; width: 100%; border-radius: 4px; cursor: pointer; font-weight: bold; margin-top: 10px; }
    </style>
</head>
<body>
    <div class="caixa-login">
        <h2 style="color: #198754;">Criar Nova Senha</h2>
        
        <?php echo $mensagem_tela; ?>

        <?php if ($mostrar_formulario): ?>
            <p style="color: #555; font-size: 14px;">Digite a sua nova senha de acesso abaixo.</p>
            <form method="POST">
                <input type="password" name="nova_senha" placeholder="Digite a nova senha" required minlength="6">
                <button type="submit">Salvar e Entrar</button>
            </form>
        <?php endif; ?>
    </div>
</body>
</html>