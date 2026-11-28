<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
require 'conexao.php';

$nome_igreja = $_POST['nome_igreja'];
$nome_pastor = $_POST['nome_pastor'] ?? '';
$email = $_POST['email'];
$senha = $_POST['senha'];
$telefone = $_POST['telefone'];
$cidade = $_POST['cidade']; 
$aceitou_lgpd = isset($_POST['aceitou_lgpd']) ? 1 : 0; // <-- 1. VARIÁVEL ADICIONADA AQUI

$senha_criptografada = password_hash($senha, PASSWORD_DEFAULT);

// 1. LÓGICA DA FOTO
$nome_foto = 'padrao.png';

if (isset($_FILES['foto_upload']) && $_FILES['foto_upload']['error'] === UPLOAD_ERR_OK) {
    $arquivo = $_FILES['foto_upload'];
    $extensao = strtolower(pathinfo($arquivo['name'], PATHINFO_EXTENSION));
    
    if (in_array($extensao, ['jpg', 'jpeg', 'png'])) {
        $nome_foto = "perfil_" . time() . "." . $extensao;
        $caminho_destino = "uploads/" . $nome_foto;
        
        move_uploaded_file($arquivo['tmp_name'], $caminho_destino);
    }
}

// 2. SALVA NO BANCO DE DADOS
try {
    // 2. COLUNA aceitou_lgpd ADICIONADA NO INSERT E O CORRESPONDENTE '?' NO VALUES
    $stmt = $pdo->prepare("INSERT INTO igrejas (nome_igreja, nome_pastor, email, senha_hash, telefone, foto_perfil, municipio, aceitou_lgpd) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    
    // 3. VARIÁVEL $aceitou_lgpd ADICIONADA NO FINAL DO ARRAY DO EXECUTE
    $stmt->execute([$nome_igreja, $nome_pastor, $email, $senha_criptografada, $telefone, $nome_foto, $cidade, $aceitou_lgpd]);
} catch (PDOException $e) {
    die("<div style='background:#ffdddd; padding:20px; color:red; border:2px solid red; font-family:sans-serif;'>
            <h2>🚨 ERRO NO BANCO DE DADOS:</h2>
            <p>" . $e->getMessage() . "</p>
         </div>");
}

// 3. E-MAIL DE BOAS-VINDAS
$para = $email;
$assunto = "Bem-vindo à Aliança Cristã Missionária";
$mensagem = "
<html>
<head>
  <title>Bem-vindo!</title>
</head>
<body style='font-family: Arial, sans-serif; color: #333;'>
  <h2 style='color: #1c4271;'>Olá, $nome_pastor!</h2>
  <p>O seu cadastro na <strong>Aliança Cristã Missionária</strong> foi realizado com sucesso.</p>
  <p>Seus dados foram enviados para o nosso painel e passarão por uma análise da liderança.</p>
  <p>Em breve, você receberá atualizações sobre o seu status.</p>
  <br>
  <p>Que Deus abençoe ricamente a sua igreja!</p>
  <p><em>Atenciosamente,<br>Equipe Aliança Cristã Missionária</em></p>
</body>
</html>
";

$headers  = "MIME-Version: 1.0" . "\r\n";
$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
$headers .= "From: Aliança Cristã <contato@seudominio.com.br>" . "\r\n";

@mail($para, $assunto, $mensagem, $headers);

// 4. WHATSAPP DE BOAS-VINDAS
$telefone_limpo = "55" . preg_replace("/[^0-9]/", "", $telefone); 
$mensagem_zap = "✅ *Olá, seja bem vindo pastor $nome_pastor!*\n\nSeu cadastro na Aliança Cristã Missionária foi realizado com sucesso!\n\nQue Deus abençoe ricamente a sua igreja!";

$url_api = "https://api.z-api.io/instances/3F6C4A5478966127932752B7684F8B2A/token/E67B545D0EBC9E91C846DD9A/send-text";
$token_api = "E67B545D0EBC9E91C846DD9A";

   $dados_zap = [
    "phone" => $telefone_limpo,
    "message" => $mensagem_zap
];

// 1. Crie uma variável com o seu Client-Token de segurança
$client_token = "F2275c3e8345e4cc995c6cf9330c05c81S";

$ch_zap = curl_init($url_api);
curl_setopt($ch_zap, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch_zap, CURLOPT_POST, true);

// 2. Adicionamos o 'Client-Token' na lista de cabeçalhos
curl_setopt($ch_zap, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json',
    'Client-Token: ' . $client_token 
]);

curl_setopt($ch_zap, CURLOPT_POSTFIELDS, json_encode($dados_zap));
curl_setopt($ch_zap, CURLOPT_SSL_VERIFYPEER, false); 
$resposta_zap = curl_exec($ch_zap);
curl_close($ch_zap);

?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastro Realizado</title>
    <meta http-equiv="refresh" content="3;url=login.php">
    <style>
        body { 
            font-family: sans-serif; 
            background-color: #f4f6f9; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            height: 100vh; 
            margin: 0; 
        }
        .mensagem-sucesso { 
            background: #ffffff; 
            padding: 40px; 
            border-radius: 10px; 
            box-shadow: 0 10px 30px rgba(0,0,0,0.1); 
            text-align: center; 
            border-top: 6px solid #1c4271; 
        }
        .mensagem-sucesso h2 { 
            color: #1c4271; 
            font-size: 28px; 
            margin-bottom: 10px; 
        }
        .mensagem-sucesso p { 
            color: #555; 
            font-size: 16px; 
        }
        .spinner {
            margin-top: 20px;
            border: 4px solid rgba(0,0,0,0.1);
            width: 30px;
            height: 30px;
            border-radius: 50%;
            border-left-color: #1c4271;
            animation: spin 1s linear infinite;
            display: inline-block;
        }
        @keyframes spin { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }
    </style>
</head>
<body>
    <div class="mensagem-sucesso">
        <h2>✅ CADASTRO REALIZADO!</h2>
        <p>A sua igreja foi registrada com sucesso na Aliança Cristã.</p>
        <p>Redirecionando para a tela de login...</p>
        <div class="spinner"></div>
    </div>
</body>
</html>