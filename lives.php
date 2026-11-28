<?php
// ==========================================
// CONFIGURAÇÕES DA API DO YOUTUBE
// ==========================================
$api_key = 'AIzaSyBteabS-80eUkK9Oyw5gMVoAwrE_X-dic4'; 
$channel_id = 'UCLe-ii81I8oVROUkuHVzFYg'; 

// Busca os últimos vídeos do canal (Esta busca é mais rápida)
$url_videos = "https://www.googleapis.com/youtube/v3/search?part=snippet&channelId={$channel_id}&order=date&maxResults=6&type=video&key={$api_key}";
$json_videos = @file_get_contents($url_videos);
$dados_videos = json_decode($json_videos, true);

$live_agora = false;
$id_video_live = "";
$historico_videos = []; // Array para guardar apenas os vídeos que não são live

if (!empty($dados_videos['items'])) {
    foreach ($dados_videos['items'] as $video) {
        // O YouTube devolve a tag 'liveBroadcastContent' avisando se o vídeo é live, upcoming (estreia) ou none (gravado)
        if (isset($video['snippet']['liveBroadcastContent']) && $video['snippet']['liveBroadcastContent'] === 'live') {
            $live_agora = true;
            $id_video_live = $video['id']['videoId'];
        } else {
            // Se não for live, adiciona na lista do histórico
            $historico_videos[] = $video;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lives e Vídeos - Aliança Cristã</title>

    <!-- ADICIONE ESTA LINHA COM O NOME DO SEU ARQUIVO CSS -->
    <link rel="stylesheet" href="style.css?v=novo">

    <style>
        :root { --vermelho-yt: #FF0000; 
                --fundo: #f4f6f9;
                --azul-escuro: #1c4271;
                --azul-claro: #285b9a;
                --fundo: #f4f6f9; }
        
        body { 
            font-family: Arial, sans-serif; 
            background-color: var(--fundo); 
            margin: 0; 
            padding: 0; /* Tiramos o 20px daqui para o cabeçalho colar nas bordas */
        }
        
        .container { 
            max-width: 1000px; 
            margin: 50px auto; /* O 50px cria o espaço exato entre o cabeçalho e o rodapé */
            padding: 0 20px; /* Mantém o texto desgrudado das laterais no celular */
            min-height: 50vh; /* Garante que o rodapé não suba demais se a página tiver pouco conteúdo */
        }
        
        .header-yt { text-align: center; margin-bottom: 40px; }
        
        /* Destaque da Live */
        .live-container { background: #000; border-radius: 10px; overflow: hidden; margin-bottom: 40px; box-shadow: 0 10px 20px rgba(0,0,0,0.3); text-align: center; color: white; padding: 20px;}
        .badge-ao-vivo { display: inline-block; background-color: var(--vermelho-yt); color: white; padding: 5px 15px; border-radius: 20px; font-weight: bold; font-size: 14px; margin-bottom: 15px; animation: piscar 2s infinite; }
        
        @keyframes piscar { 0% { opacity: 1; } 50% { opacity: 0.5; } 100% { opacity: 1; } }
        
        /* Grid de Vídeos Gravados */
        .grid-videos { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px; }
        .card-video { background: white; border-radius: 8px; overflow: hidden; box-shadow: 0 4px 6px rgba(0,0,0,0.1); transition: transform 0.3s; }
        .card-video:hover { transform: translateY(-5px); }
        .thumb-video { width: 100%; height: 180px; object-fit: cover; }
        .info-video { padding: 15px; }
        .titulo-video { font-size: 15px; font-weight: bold; color: #333; margin: 0 0 10px 0; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
        .btn-assistir { display: block; text-align: center; background-color: #333; color: white; text-decoration: none; padding: 10px; border-radius: 5px; font-weight: bold; }
        .btn-assistir:hover { background-color: var(--vermelho-yt); }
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

    <div class="container">
        <div class="header-yt">
            
            <div style="text-align: center; margin-bottom: 20px;">
                <!-- Coloque o link completo do novo canal do YouTube dentro do href -->
                <a href="https://www.youtube.com/@INSTITUTOALIAN%C3%87ACRIST%C3%83" target="_blank" class="btn-canal-destaque">
                CANAL INSTITUTO ALIANÇA CRISTÃO
                </a>
            </div>
        </div>

        <!-- SEÇÃO DA LIVE AO VIVO -->
        <?php if ($live_agora): ?>
            <div class="live-container">
                <div class="badge-ao-vivo">🔴 ESTAMOS AO VIVO AGORA</div>
                <!-- Incorpora o player do YouTube rodando a live no próprio site -->
                <iframe width="100%" height="500" src="https://www.youtube.com/embed/<?php echo $id_video_live; ?>?autoplay=1" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
            </div>
        <?php else: ?>
            <div style="text-align: center; padding: 20px; background: white; border-radius: 10px; margin-bottom: 40px; color: #666;">
                Nenhuma transmissão ao vivo no momento. Confira nossos vídeos mais recentes abaixo!
            </div>
        <?php endif; ?>

        <!-- SEÇÃO DO HISTÓRICO DE VÍDEOS -->
        <h2 style="color: #333; border-bottom: 2px solid #ccc; padding-bottom: 10px;">Últimos Vídeos e Lives Gravadas</h2>
        
        <div class="grid-videos">
            <?php if (!empty($dados_videos['items'])): ?>
                <?php foreach ($historico_videos as $video): ?>
                    <?php 
                        // Pega os dados do vídeo retornados pelo YouTube
                        $id_vid = $video['id']['videoId'];
                        $titulo = $video['snippet']['title'];
                        $thumb = $video['snippet']['thumbnails']['high']['url'];
                    ?>
                    <div class="card-video">
                        <img src="<?php echo $thumb; ?>" alt="Thumbnail" class="thumb-video">
                        <div class="info-video">
                            <h3 class="titulo-video"><?php echo htmlspecialchars($titulo); ?></h3>
                            <a href="https://www.youtube.com/watch?v=<?php echo $id_vid; ?>" target="_blank" class="btn-assistir">▶ Assistir no YouTube</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>Nenhum vídeo encontrado ou erro na conexão com o YouTube.</p>
            <?php endif; ?>
        </div>

    </div> <!-- Fim da div container -->

    <!-- ======================================================= -->
    <!-- ⬇️ COLE TODO O CÓDIGO DO SEU RODAPÉ AQUI ⬇️ -->
    <!-- ======================================================= -->
    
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


    <!-- ======================================================= -->
    <!-- ⬆️ FIM DO SEU RODAPÉ ⬆️ -->
    <!-- ======================================================= -->

</body>
</html>