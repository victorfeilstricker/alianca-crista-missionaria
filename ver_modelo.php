<?php
$api_key = "SUA_API_KEY_AQUI"; // Cole sua chave aqui!
$url = "https://generativelanguage.googleapis.com/v1beta/models?key=" . trim($api_key);

$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
$resposta = curl_exec($ch);
curl_close($ch);

$resultado = json_decode($resposta, true);

echo "<h3>Modelos de Texto Liberados para a sua Chave:</h3>";
echo "<ul style='font-family: sans-serif; font-size: 16px;'>";

foreach ($resultado['models'] as $modelo) {
    // Mostra apenas os modelos que servem para o nosso chat (generateContent)
    if (isset($modelo['supportedGenerationMethods']) && in_array('generateContent', $modelo['supportedGenerationMethods'])) {
        echo "<li><b>" . $modelo['name'] . "</b></li>";
    }
}
echo "</ul>";
?>