<?php
require 'conexao.php';

$mensagem = "";

// Verifica se o formulário foi enviado
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome = $_POST['nome'];
    $descricao = $_POST['descricao'];
    // Troca vírgula por ponto para o banco de dados aceitar os centavos
    $preco = str_replace(',', '.', $_POST['preco']); 
    $link = $_POST['link_mercadolivre'];
    
    // Tratamento da Imagem
    $imagem = $_FILES['imagem'];
    // Cria um nome único para a imagem não substituir outra existente
    $nome_imagem = time() . '_' . $imagem['name'];
    $caminho_destino = 'produtos/' . $nome_imagem;
    
    // Move a imagem da memória temporária para a pasta uploads
    if (move_uploaded_file($imagem['tmp_name'], $caminho_destino)) {
        $sql = "INSERT INTO produtos (nome, descricao, preco, imagem, link_mercadolivre) VALUES (?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        
        if ($stmt->execute([$nome, $descricao, $preco, $nome_imagem, $link])) {
            $mensagem = "<div style='color: green; font-weight: bold; margin-bottom: 15px;'>Produto cadastrado com sucesso!</div>";
        } else {
            $mensagem = "<div style='color: red;'>Erro ao salvar no banco de dados.</div>";
        }
    } else {
        $mensagem = "<div style='color: red;'>Erro ao fazer o upload da imagem. Verifique a pasta uploads.</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>CRUD Produtos - Aliança Cristã</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f6f9; padding: 40px; }
        .formulario-container { background: white; padding: 30px; border-radius: 10px; max-width: 600px; margin: 0 auto; box-shadow: 0 4px 8px rgba(0,0,0,0.1); }
        .form-group { margin-bottom: 15px; }
        label { display: block; font-weight: bold; margin-bottom: 5px; color: #0a5223; }
        input[type="text"], input[type="number"], textarea, input[type="file"] { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box; }
        button { background-color: #0a5223; color: white; border: none; padding: 12px 20px; border-radius: 5px; cursor: pointer; font-weight: bold; width: 100%; }
        button:hover { background-color: #198754; }
    </style>
</head>
<body>

    <div class="formulario-container">
        <h2 style="color: #0a5223; text-align: center;">Cadastrar Novo Produto</h2>
        
        <?php echo $mensagem; ?>

        <!-- O enctype="multipart/form-data" é OBRIGATÓRIO para envio de imagens -->
        <form method="POST" action="" enctype="multipart/form-data">
            <div class="form-group">
                <label>Nome do Produto:</label>
                <input type="text" name="nome" required>
            </div>
            
            <div class="form-group">
                <label>Descrição Curta:</label>
                <textarea name="descricao" rows="3" required></textarea>
            </div>
            
            <div class="form-group">
                <label>Preço (R$):</label>
                <input type="text" name="preco" placeholder="Ex: 49,90" required>
            </div>
            
            <div class="form-group">
                <label>Link do Mercado Livre:</label>
                <input type="text" name="link_mercadolivre" placeholder="Cole a URL do anúncio aqui" required>
            </div>
            
            <div class="form-group">
                <label>Foto do Produto:</label>
                <input type="file" name="imagem" accept="image/*" required>
            </div>
            
            <button type="submit">Salvar Produto</button>
        </form>
    </div>

</body>
</html>