<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Rede Cristã de Credenciamento</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <header>

                <link rel="manifest" href="manifest.json">
        <meta name="theme-color" content="#198754">

        <script>
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', () => {
            navigator.serviceWorker.register('sw.js')
                .then(registration => {
                console.log('App Registrado com sucesso:', registration.scope);
                })
                .catch(error => {
                console.log('Falha ao registrar o App:', error);
                });
            });
        }
</script>
        <div class="logo">
            <img src="img/logo.png" alt="Bandeira do Rio Grande do Sul" style="max-width: 95px; border-radius: 15px; box-shadow: 0 8px 20px">
        </div>
        <nav>
            <ul>
                <li><a href="home.html">HOME</a></li>
                <li><a href="sobre.html">SOBRE NÓS</a></li>
                <li><a href="LGPD.html">SOBRE LGPD</a></li>
                <li><a href="newsletter.php">NOTICIAS</a></li>
                <li><a href="cadastro.html">CADASTRE-SE</a></li>
                <li><a href="login.php">LOGIN</a></li>
                <li><a href="feed.php">POSTAGENS</a></li>
                <li><a href="lives.php">LIVES</a></li>
                <li><a href="login-admin.php" style="color: var(branco);">ADMINISTRATIVO</a></li>
                <li><a href="contato.html">CONTATO</a></li>
            </ul>
        </nav>
    </header>

    <main class="main-login">
        <div class="container-login">
            
            <div class="cabecalho-login">
                <h2>Acessar Sistema</h2>
                <p>Entre com seu e-mail e senha cadastrados.</p>
            </div>

            <form action="validar_login.php" method="POST">
                <div class="grupo-input">
                    <label>E-mail</label>
                    <input type="email" name="email" required placeholder="seuemail@exemplo.com">
                </div>
                
                <div class="grupo-input">
                    <label>Senha</label>
                    <input type="password" name="senha" required placeholder="••••••••">
                </div>
                
                <button type="submit" class="btn-entrar">ENTRAR</button>
                <a href="esqueci_senha.php" class="link-esqueci-senha">Esqueceu sua senha?</a>

               <?php if(isset($_GET['erro'])): ?>
                    <div class="msg-alerta msg-erro">
                        ❌ E-mail ou senha incorretos!
                    </div>
                <?php endif; ?>

                <?php if(isset($_GET['cadastro']) && $_GET['cadastro'] == 'ok'): ?>
                     <div class="msg-alerta msg-sucesso" style="background-color: #d1ecf1; color: #0c5460; border-color: #bee5eb;">
                        ✅ Cadastro realizado com sucesso! Por favor, faça seu login abaixo.
                    </div>
                <?php endif; ?>
            </form> <div class="links-acesso">
                <a href="cadastro.html" class="link-cadastrar">Ainda não tem cadastro?</a>
            </div>

        </div> </main>

    <footer>
         <div>
             <a href="index.html">HOME</a>
            <a href="sobre.html">SOBRE NÓS</a>
            <a href="como-funicona.html">COMO FUNCIONA</a>
            <a href="cadastro.html">CADASTRE-SE</a>
            <a href="login.html">LOGIN</a>
            <a href="login-admin.html" style="color: var(--azul-claro);">ADMINISTRATIVO</a>
            <a href="contato.html">CONTATO</a>
        </div>
        <div>
            <p>Iinstitutoaliancacrista@gmail.com</p>
            <p>&copy; 2026 Instituto aliança Cristã. Todos os direitos reservados.</p>
        </div>
    </footer>

</body>
</html>