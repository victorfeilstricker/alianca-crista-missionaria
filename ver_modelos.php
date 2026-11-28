<?php
// Coloque sua chave de API aqui
$api_key = "SUA_API_KEY_AQUI";

$url = "https://generativelanguage.googleapis.com/v1beta/models?key=" . trim($api_key);

$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); // Destrava o XAMPP
$resposta = curl_exec($ch);
curl_close($ch);

echo "<h3>Modelos liberados para a sua chave:</h3>";
echo "<pre>";
print_r(json_decode($resposta, true));
echo "</pre>";
?><?php
// Coloque sua chave de API aqui
$api_key = "SUA_CHAVE_DE_API_AQUI";

$url = "https://generativelanguage.googleapis.com/v1beta/models?key=" . trim($api_key);

$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); // Destrava o XAMPP
$resposta = curl_exec($ch);
curl_close($ch);

echo "<h3>Modelos liberados para a sua chave:</h3>";
echo "<pre>";
print_r(json_decode($resposta, true));
echo "</pre>";
?>