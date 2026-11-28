<?php
require 'conexao.php';
// Busca apenas as notícias marcadas para 'todos' ou 'publico' na tabela newsletter
$sql = "SELECT * FROM newsletter WHERE publico_alvo IN ('todos', 'publico') ORDER BY data_publicacao DESC";
$noticias = $pdo->query($sql);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Newsletter - Aliança Cristã Missionária</title>
    <link rel="stylesheet" href="style.css?v=novo">
</head>
<body>
    <!-- CABEÇALHO INSERIDO AQUI -->
    <header>
        <div class="logo">
              <img src="img/logo.png" alt="Bandeira do Rio Grande do Sul" style="max-width: 95px; border-radius: 15px; box-shadow: 0 8px 20px">
        </div>
        <nav>
            <ul>
                <li><a href="home.html">HOME</a></li>
                <li><a href="sobre.html">SOBRE NÓS</a></li>
                <li><a href="LGPD.html">SOBRE LGPD</a></li>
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

    <!-- CONTEÚDO PRINCIPAL DA NEWSLETTER -->
    <main style="padding: 40px 50px; background-color: var(--fundo); min-height: 80vh;">
        <h1 style="color: var(--azul-escuro); margin-bottom: 10px;">Boletins Informativos</h1>
        <hr style="margin-bottom: 30px; border: 1px solid var(--cinza-claro);">
        
        <?php while ($n = $noticias->fetch(PDO::FETCH_ASSOC)): ?>
            
            <div class="card-admin" style="margin-bottom: 20px; padding: 25px;">
                <h2 style="color: var(--azul-escuro); margin-bottom: 5px;"><?php echo htmlspecialchars($n['titulo']); ?></h2>
                <small style="color: #666; font-weight: bold;">Publicado em: <?php echo date('d/m/Y', strtotime($n['data_publicacao'])); ?></small>
                
                <!-- A IMAGEM AGORA FICA DENTRO DO CARD -->
                <?php if (!empty($n['imagem'])): ?>
                    <div style="text-align: center; margin-top: 20px; margin-bottom: 20px;">
                        <img src="uploads/<?php echo htmlspecialchars($n['imagem']); ?>" alt="Imagem da Notícia" style="max-width: 25%; height: auto; border-radius: 8px; box-shadow: 0 4px 8px rgba(0,0,0,0.1);">
                    </div>
                <?php endif; ?>

                <p style="margin-top: 15px; line-height: 1.6; color: #444;"><?php echo nl2br(htmlspecialchars($n['conteudo'])); ?></p>
            </div>
            
        <?php endwhile; ?>
    </main>

</body>
</html>