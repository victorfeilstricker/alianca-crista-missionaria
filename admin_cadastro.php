<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
if (!isset($_SESSION['admin_id'])) { die("Acesso negado."); }
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastro Administrador</title>
    <link rel="stylesheet" href="style.css"> 
</head>
<body class="body-admin">

    <main class="main-login">
        <div class="container-login container-admin">
            <h2>Cadastrar Novo Administrador</h2>
            
            <form action="admin_salvar.php" method="POST">
                <label>Nome:</label>
                <input type="text" name="nome" required>
                
                <label>E-mail:</label>
                <input type="email" name="email" required>
                
                <label>Senha:</label>
                <input type="password" name="senha" required>
                
                <button type="submit">Cadastrar</button>
            </form>
            <br>
            <a href="painel.php">Voltar para o Painel</a>
        </div>
    </main>

</body>
</html>