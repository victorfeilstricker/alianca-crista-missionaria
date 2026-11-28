<?php
require 'conexao.php';

// 1. Criamos a variável vazia no topo para não dar o erro na linha 68
$mensagem = ""; 

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    $titulo = $_POST['titulo'];
    $conteudo = $_POST['conteudo'];
    $nome_imagem = null; 

    // Lógica do Upload da Foto
    if (isset($_FILES['imagem']) && $_FILES['imagem']['error'] === UPLOAD_ERR_OK) {
        $extensao = strtolower(pathinfo($_FILES['imagem']['name'], PATHINFO_EXTENSION));
        $nome_imagem = uniqid() . '.' . $extensao;
        
        $pasta_destino = 'uploads/' . $nome_imagem;
        move_uploaded_file($_FILES['imagem']['tmp_name'], $pasta_destino);
    }

    // Salva no banco de dados 
    $sql = "INSERT INTO newsletter (titulo, conteudo, imagem) VALUES (?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$titulo, $conteudo, $nome_imagem]);

    // 2. Em vez de dar 'echo' direto, guardamos o aviso bonito dentro da variável
    $mensagem = "<div style='background: #d4edda; color: #155724; padding: 15px; text-align: center; margin-bottom: 20px; font-weight: bold; border-radius: 5px;'>Newsletter salva com sucesso!</div>";
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Publicar Newsletter - Rede Cristã</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* Estilos específicos para o formulário ficar gráfico */
        .form-newsletter {
            background: #fff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            max-width: 800px;
            margin: 20px auto;
        }
        .form-newsletter h2 { color: #333; margin-bottom: 20px; border-bottom: 2px solid #007bff; padding-bottom: 10px; }
        .form-newsletter input, .form-newsletter textarea {
            width: 100%;
            padding: 15px;
            margin-bottom: 20px;
            border: 2px solid #eee;
            border-radius: 8px;
            font-size: 16px;
            transition: 0.3s;
        }
        .form-newsletter input:focus, .form-newsletter textarea:focus {
            border-color: #007bff;
            outline: none;
        }
    </style>
</head>
<body class="body-admin">

    <main class="main-painel">
        <div class="form-newsletter">
            <h2>📝 Nova Publicação</h2>
            
            <?php if ($mensagem): ?>
                <div style="background: #d4edda; color: #155724; padding: 10px; border-radius: 5px; margin-bottom: 20px; text-align: center;">
                    <?php echo $mensagem; ?>
                </div>
            <?php endif; ?>

            <form method="POST" enctype="multipart/form-data">
                <label>Título Chamativo:</label>
                <input type="text" name="titulo" placeholder="Ex: Informativo de Junho - Eventos do RS" required>
                
                <label>Conteúdo Completo:</label>
                <textarea name="conteudo" rows="8" placeholder="Escreva aqui as novidades para as igrejas..." required></textarea>

                <!-- Novo campo de imagem -->
                    <label>Foto de Destaque (Opcional):</label>
                    <input type="file" name="imagem" accept="image/*">
    
                                <label for="publico_alvo">Para quem deseja publicar?</label>

                                <select name="publico_alvo" id="publico_alvo" required>
                                    <option value="todos">Publicar para Todos</option>
                                    <option value="igreja">Apenas para Igrejas Logadas</option>
                                    <option value="publico">Apenas Público Geral (Página Aberta)</option>
                                </select>
                
                <button type="submit" class="btn-acao" style="width: 100%; padding: 15px; font-size: 18px;">PUBLICAR BOLETIM</button>
            </form>
        </div>
        
        <div style="text-align: center;">
            <a href="painel.php" class="btn-acao" style="background: #6c757d;">Voltar para o Painel</a>
        </div>
    </main>

</body>
</html>