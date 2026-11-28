<?php
// Garantir que a sessão inicie apenas uma vez
if (session_status() === PHP_SESSION_NONE) { session_start(); }
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Login Administrativo - rede de credenciamento cristã</title>
    <link rel="stylesheet" href="style.css?v=novo">
</head>
<body class="body-admin">

    <header>
        <div class="logo">
              <img src="img/logo.png" alt="Bandeira do Rio Grande do Sul" style="max-width: 95px; border-radius: 15px; box-shadow: 0 8px 20px">
        </div>
        <nav>
            <ul>
                <li><a href="home.html">HOME</a></li>
                <li><a href="sobre.html">SOBRE NÓS</a></li>
                <li><a href="como-funicona.html">SOBRE LGPD</a></li>
                <li><a href="newsletter.php">NOTÍCIAS</a></li>
                <li><a href="cadastro.html">CADASTRE-SE</a></li>
                <li><a href="login.php">LOGIN</a></li>
                <li><a href="feed.php">POSTAGENS</a></li>
                <li><a href="lives.php">LIVES</a></li>
                <li><a href="login-admin.php" style="color: var(--azul-claro);">ADMINISTRATIVO</a></li>
                <li><a href="contato.html">CONTATO</a></li>
            </ul>
        </nav>
    </header>

    <main class="main-login">
        <div class="container-login container-admin">
            
            <div class="alerta-restrito">ÁREA RESTRITA: ACESSO EXCLUSIVO</div>
            
            <div class="cabecalho-login">
                <h2>Login do Administrador</h2>
            </div>

            <form action="login_processar.php" method="POST">
                 <label for="email">E-mail:</label>
                 <input type="email" name="email" id="email" required>

                <label for="senha">Senha:</label>
                <input type="password" name="senha" id="senha" required>

                <button type="submit">ENTRAR</button>

                <?php if(isset($_GET['erro'])): ?>
                    <div class="msg-alerta msg-erro">
                        ❌ E-mail ou senha incorretos!
                    </div>
                <?php endif; ?>

                <?php if(isset($_GET['sucesso'])): ?>
                    <div class="msg-alerta msg-sucesso">
                        ✅ Tudo certo! Redirecionando...
                    </div>
                 <?php endif; ?>
            </form>

        </div> 
        </main>

</body>
</html>