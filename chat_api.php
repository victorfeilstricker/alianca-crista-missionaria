<?php
// chat_api.php
header('Content-Type: application/json');
error_reporting(0); // Evita que erros do XAMPP quebrem o formato JSON

// 1. COLE A SUA CHAVE AQUI
$api_key = "SUA_API_KEY_AQUI"; 

// 2. Recebe a mensagem do usuário
$dados = json_decode(file_get_contents('php://input'), true);
$mensagem_usuario = $dados['mensagem'] ?? '';

if (empty($mensagem_usuario)) {
    echo json_encode(['resposta' => 'Mensagem vazia.']);
    exit;
}

// 3. O Prompt de Sistema
$prompt_treinamento = "Você é o assistente virtual da Rede Cristã de Credenciamento do Rio Grande do Sul. Responda de forma educada, acolhedora e direta (máximo de 3 parágrafos curtos). Ajude com dúvidas sobre credenciamento, análise e informações das igrejas. A dúvida do usuário é: " . $mensagem_usuario;

// URL definitiva com o atalho inteligente para a versão mais recente
$url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-flash-latest:generateContent?key=" . trim($api_key);

// Monta o pacote de dados
$dados_post = [
    "contents" => [
        [
            "parts" => [
                ["text" => $prompt_treinamento]
            ]
        ]
    ]
];

// 5. Faz a conexão segura via cURL garantindo que a URL foi passada
$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($dados_post));
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); // Destrava o XAMPP

$resposta = curl_exec($ch);
$erro_curl = curl_error($ch);
curl_close($ch);

// MODO DETETIVE
if ($erro_curl) {
    echo json_encode(['resposta' => "Erro no XAMPP: " . $erro_curl]);
    exit;
}

$resultado = json_decode($resposta, true);

if (isset($resultado['error'])) {
    echo json_encode(['resposta' => "Erro da API do Google: " . $resultado['error']['message']]);
    exit;
}

// Extrai o texto da resposta da IA ou exibe erro
$texto_ia = $resultado['candidates'][0]['content']['parts'][0]['text'] ?? "Erro desconhecido ao ler a resposta da IA.";

echo json_encode(['resposta' => $texto_ia]);
?>