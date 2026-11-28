<?php
require 'conexao.php';

// 1. Processa o envio de um novo comentário
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['acao']) && $_POST['acao'] == 'comentar') {
    $postagem_id = $_POST['postagem_id'];
    $texto = trim($_POST['texto']);

    if (!empty($texto)) {
        $sql = "INSERT INTO comentarios (postagem_id, texto) VALUES (?, ?)";
        $pdo->prepare($sql)->execute([$postagem_id, $texto]);
    }
    // Redireciona para a mesma página para limpar o formulário e evitar F5 duplicado
    header("Location: feed.php");
    exit;
}

// 2. Busca APENAS as postagens APROVADAS (da mais nova para a mais antiga)
$sql_posts = "SELECT * FROM postagens WHERE status = 'aprovado' ORDER BY data_postagem DESC";
$stmt_posts = $pdo->query($sql_posts);
$postagens = $stmt_posts->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Feed - Aliança Cristã</title>

        <!-- ADICIONADO: Puxa o visual do seu cabeçalho e rodapé -->
    <link rel="stylesheet" href="style.css">

    <style>
        :root {
    --azul-escuro: #1c4271;
    --azul-claro: #285b9a;
    --fundo: #f4f6f9;
}
        
        body { 
            font-family: Arial, sans-serif; 
            background-color: var(--fundo); 
            margin: 0; 
            padding: 0; /* AJUSTADO: Zerado para o menu encostar nas bordas */
        }
        
        .feed-container { 
            max-width: 600px; 
            margin: 50px auto 60px auto; /* AJUSTADO: Espaço no topo e no final da página */
            padding: 0 20px; /* Mantém o feed desgrudado no celular */
            min-height: 50vh;
        }
        
        /* Estilo do Card da Postagem */
        .card-post { background: #fff; border-radius: 10px; padding: 20px; margin-bottom: 30px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); }
        .post-header { display: flex; justify-content: space-between; color: #666; font-size: 12px; margin-bottom: 15px; border-bottom: 1px solid #eee; padding-bottom: 10px; }
        .post-descricao { font-size: 16px; color: #333; margin-bottom: 15px; line-height: 1.5; }
        
        /* Mídia */
        .post-midia { width: 100%; border-radius: 8px; background-color: #000; margin-bottom: 15px; }
        .post-midia img, .post-midia video { width: 100%; max-height: 500px; object-fit: contain; border-radius: 8px; display: block; }
        
        /* Comentários */
        .secao-comentarios { background-color: #f9f9f9; padding: 15px; border-radius: 8px; margin-top: 15px; }
        .titulo-comentarios { font-size: 14px; font-weight: bold; color: var(--verde-escuro); margin-bottom: 10px; border-bottom: 1px solid #ddd; padding-bottom: 5px; }
        .comentario-item { font-size: 14px; color: #444; margin-bottom: 10px; padding-bottom: 10px; border-bottom: 1px dashed #ccc; }
        .comentario-item:last-child { border-bottom: none; margin-bottom: 0; padding-bottom: 0; }
        .comentario-data { font-size: 11px; color: #999; display: block; margin-top: 3px; }
        
        /* Formulário de Comentário */
        .form-comentario { display: flex; margin-top: 15px; gap: 10px; }
        .form-comentario input[type="text"] { flex: 1; padding: 10px; border: 1px solid #ccc; border-radius: 20px; outline: none; }
        .form-comentario button { background-color: var(--verde-claro); color: white; border: none; padding: 10px 20px; border-radius: 20px; cursor: pointer; font-weight: bold; }
        .form-comentario button:hover { background-color: var(--verde-escuro); }
    </style>
</head>
<body>

    <!-- ======================================================= -->
    <!-- ⬇️ COLE TODO O CÓDIGO DO SEU CABEÇALHO / MENU AQUI ⬇️ -->
    <!-- ======================================================= -->
    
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


    <!-- ======================================================= -->
    <!-- ⬆️ FIM DO SEU CABEÇALHO ⬆️ -->
    <!-- ======================================================= -->

    <div class="feed-container">
        <h2 style="color: var(--verde-escuro); text-align: center; margin-bottom: 30px;">Comunidade Aliança Cristã</h2>

            <!-- Botão para abrir o Pop-up -->
        <div style="text-align: center; margin: 20px 0;">
            <button onclick="abrirModal()" style="background-color: var(--azul-escuro, #1c4271); color: white; padding: 10px 20px; border: none; border-radius: 8px; cursor: pointer; font-weight: bold;">+ Fazer Nova Postagem</button>
        </div>

            <!-- Fundo Escuro do Pop-up -->
        <div id="modalPostagem" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.7); z-index: 1000; align-items: center; justify-content: center;">
    
            <!-- Caixa do Formulário -->
        <div style="background: white; padding: 30px; border-radius: 12px; width: 90%; max-width: 500px; position: relative;">
            <span onclick="fecharModal()" style="position: absolute; top: 15px; right: 20px; font-size: 24px; cursor: pointer; font-weight: bold;">&times;</span>
        
            <h3 style="color: var(--azul-escuro); margin-bottom: 20px;">Enviar Postagem para Aprovação</h3>
        
            <form action="enviar_postagem.php" method="POST" enctype="multipart/form-data" style="display: flex; flex-direction: column; gap: 15px;">
                <div>
                    <label>Nome do Pastor:</label>
                    <input type="text" name="nome_pastor" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px;">
                </div>
                <div>
                    <label>Nome da Igreja / Congregação:</label>
                    <input type="text" name="nome_igreja" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px;">
                </div>
                <div>
                    <label>Vídeo ou Imagem:</label>
                    <input type="file" name="arquivo_post" accept="video/mp4, image/jpeg, image/png" required style="width: 100%;">
                </div>
            <button type="submit" style="background-color: #198754; color: white; padding: 12px; border: none; border-radius: 5px; cursor: pointer; font-weight: bold;">Enviar para Aprovação</button>
        </form>
    </div>
</div>

        <script>
            // Funções para abrir e fechar o Pop-up
            function abrirModal() {
                document.getElementById('modalPostagem').style.display = 'flex';
            }
            function fecharModal() {
                document.getElementById('modalPostagem').style.display = 'none';
            }
        </script>

        <?php if (count($postagens) > 0): ?>
            <?php foreach ($postagens as $post): ?>
                <div class="card-post">
                    
                    <div class="post-header">
                        <strong>Publicação da Rede</strong>
                        <span><?php echo date('d/m/Y \à\s H:i', strtotime($post['data_postagem'])); ?></span>
                    </div>

                    <div class="post-descricao">
                        <?php echo nl2br(htmlspecialchars($post['descricao'])); ?>
                    </div>

                    <div class="post-midia">
                        <?php if ($post['tipo'] == 'foto'): ?>
                            <img src="uploads/<?php echo htmlspecialchars($post['arquivo']); ?>" alt="Foto da postagem">
                        <?php elseif ($post['tipo'] == 'video'): ?>
                            <video controls preload="metadata">
                                <source src="uploads/<?php echo htmlspecialchars($post['arquivo']); ?>">
                                Seu navegador não suporta a exibição de vídeos.
                            </video>
                        <?php endif; ?>
                    </div>

                    <!-- Área de Comentários -->
                    <div class="secao-comentarios">
                        <div class="titulo-comentarios">Comentários</div>
                        
                        <?php
                        // Busca os comentários específicos desta postagem
                        $sql_comentarios = "SELECT * FROM comentarios WHERE postagem_id = ? ORDER BY data_comentario ASC";
                        $stmt_com = $pdo->prepare($sql_comentarios);
                        $stmt_com->execute([$post['id']]);
                        $comentarios = $stmt_com->fetchAll(PDO::FETCH_ASSOC);
                        ?>

                        <?php if (count($comentarios) > 0): ?>
                            <?php foreach ($comentarios as $comentario): ?>
                                <div class="comentario-item">
                                    <?php echo htmlspecialchars($comentario['texto']); ?>
                                    <span class="comentario-data"><?php echo date('d/m/Y H:i', strtotime($comentario['data_comentario'])); ?></span>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div style="font-size: 13px; color: #777;">Seja o primeiro a comentar!</div>
                        <?php endif; ?>

                        <!-- Campo para novo comentário -->
                        <form class="form-comentario" method="POST" action="">
                            <input type="hidden" name="acao" value="comentar">
                            <input type="hidden" name="postagem_id" value="<?php echo $post['id']; ?>">
                            <input type="text" name="texto" placeholder="Escreva um comentário..." required autocomplete="off">
                            <button type="submit">Enviar</button>
                        </form>
                    </div>

                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p style="text-align: center; color: #666;">Nenhuma publicação encontrada. Seja o primeiro a postar!</p>
        <?php endif; ?>

    </div>

    <!-- ======================================================= -->
    <!-- ⬇️ COLE TODO O CÓDIGO DO SEU RODAPÉ AQUI ⬇️ -->
    <!-- ======================================================= -->
    
             <footer>
        <div>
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

    <!-- ======================================================= -->
    <!-- ⬆️ FIM DO SEU RODAPÉ ⬆️ -->
    <!-- ======================================================= -->

</body>
</html>