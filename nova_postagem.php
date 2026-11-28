<?php
require 'conexao.php';
$mensagem = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $descricao = $_POST['descricao'];
    $arquivo = $_FILES['midia'];
    
    // Verifica se é imagem ou vídeo pelo tipo do arquivo
    $tipo_mime = $arquivo['type'];
    $tipo = (strpos($tipo_mime, 'video') !== false) ? 'video' : 'foto';
    
    // Nome único e destino (lembre de ter a pasta 'uploads')
    $nome_arquivo = time() . '_' . preg_replace("/[^a-zA-Z0-9.]/", "", $arquivo['name']);
    $destino = 'uploads/' . $nome_arquivo;
    
    if (move_uploaded_file($arquivo['tmp_name'], $destino)) {
        $sql = "INSERT INTO postagens (tipo, arquivo, descricao) VALUES (?, ?, ?)";
        $pdo->prepare($sql)->execute([$tipo, $nome_arquivo, $descricao]);
        $mensagem = "<div style='color: green; font-weight: bold;'>Postagem publicada com sucesso!</div>";
    } else {
        $mensagem = "<div style='color: red;'>Erro ao enviar o arquivo.</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Nova Postagem - Aliança Cristã</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f6f9; padding: 40px; }
        .container { background: white; padding: 30px; border-radius: 10px; max-width: 500px; margin: 0 auto; box-shadow: 0 4px 8px rgba(0,0,0,0.1); }
        .form-group { margin-bottom: 15px; }
        label { display: block; font-weight: bold; margin-bottom: 5px; color: #0a5223; }
        textarea, input[type="file"] { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box; }
        button { background-color: #0a5223; color: white; border: none; padding: 12px 20px; border-radius: 5px; cursor: pointer; font-weight: bold; width: 100%; margin-top: 10px;}
        button:disabled { background-color: #ccc; cursor: not-allowed; }
        #alerta-video { color: red; font-weight: bold; display: none; margin-top: 10px; font-size: 14px; }
    </style>
</head>
<body>

    <div class="container">
        <h2 style="color: #0a5223; text-align: center;">Criar Nova Postagem</h2>
        
        <?php echo $mensagem; ?>

        <form method="POST" action="" enctype="multipart/form-data">
            <div class="form-group">
                <label>O que você quer compartilhar?</label>
                <textarea name="descricao" rows="4" required placeholder="Escreva uma mensagem..."></textarea>
            </div>
            
            <div class="form-group">
                <label>Selecione uma Foto ou Vídeo (Máx 5 min):</label>
                <!-- Aceita apenas imagens e vídeos -->
                <input type="file" name="midia" id="inputMidia" accept="image/*, video/*" required>
                <div id="alerta-video">⚠️ O vídeo selecionado tem mais de 5 minutos. Escolha um vídeo mais curto.</div>
            </div>
            
            <button type="submit" id="btnPublicar">Publicar no Feed</button>
        </form>
    </div>

    <!-- O "Cérebro" que mede o vídeo -->
    <script>
        const inputMidia = document.getElementById('inputMidia');
        const btnPublicar = document.getElementById('btnPublicar');
        const alertaVideo = document.getElementById('alerta-video');

        inputMidia.addEventListener('change', function(evento) {
            const arquivo = evento.target.files[0];
            
            // Reseta o visual
            btnPublicar.disabled = false;
            alertaVideo.style.display = 'none';

            // Se for vídeo, faz a medição
            if (arquivo && arquivo.type.startsWith('video/')) {
                const videoTemporario = document.createElement('video');
                videoTemporario.preload = 'metadata';
                
                videoTemporario.onloadedmetadata = function() {
                    window.URL.revokeObjectURL(videoTemporario.src); // Limpa a memória
                    const duracao = videoTemporario.duration; // Duração em segundos
                    
                    // 5 minutos = 300 segundos
                    if (duracao > 300) {
                        btnPublicar.disabled = true; // Bloqueia o botão
                        alertaVideo.style.display = 'block'; // Mostra o erro
                        inputMidia.value = ''; // Limpa o arquivo selecionado
                    }
                }
                videoTemporario.src = URL.createObjectURL(arquivo);
            }
        });
    </script>
</body>
</html>