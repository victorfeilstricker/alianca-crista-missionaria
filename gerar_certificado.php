<?php
session_start();
// Conecta no seu banco de dados
require 'conexao.php';

// Carrega a biblioteca do DomPDF
require_once 'C:\xampp\htdocs\projeto_rede_crista\dompdf\autoload.inc.php';
use Dompdf\Dompdf;
use Dompdf\Options;

// 1. AQUI VOCÊ PUXA OS DADOS DO BANCO (Exemplo baseado na igreja logada)
$id_igreja = $_SESSION['igreja_id'] ?? 1; // Pega o ID da sessão

$stmt = $pdo->prepare("SELECT nome_igreja, nome_pastor FROM igrejas WHERE id = ?");
$stmt->execute([$id_igreja]);
$dados = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$dados) {
    die("Igreja não encontrada.");
}

$igreja = $dados['nome_igreja'];
$pastor = $dados['nome_pastor'];

// 2. MONTA O VISUAL DO CERTIFICADO EM HTML E CSS
$html = '
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body {
            font-family: "Helvetica", "Arial", sans-serif;
            text-align: center;
            color: #333;
            /* Uma borda dupla verde elegante para dar cara de certificado */
            border: 15px double #198754; 
            padding: 60px;
            margin: 20px;
        }
        .titulo {
            color: #198754;
            font-size: 45px;
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-bottom: 50px;
        }
        .texto-comum {
            font-size: 22px;
            color: #555;
            margin-top: 30px;
        }
        .nome-destaque {
            font-size: 35px;
            font-weight: bold;
            color: #000;
            margin: 20px 0;
        }
        .frase-impacto {
            font-size: 26px;
            font-weight: bold;
            color: #198754;
            margin-top: 60px;
            font-style: italic;
        }
        .assinatura {
            margin-top: 100px;
            border-top: 2px solid #000;
            width: 400px;
            margin-left: auto;
            margin-right: auto;
            padding-top: 10px;
            font-size: 18px;
            font-weight: bold;
        }
    </style>
</head>
<body>
    
    <div class="titulo">Certificado de Credenciamento</div>
    
    <div class="texto-comum">Certificamos para os devidos fins que a</div>
    
    <div class="nome-destaque">' . htmlspecialchars($igreja) . '</div>
    
    <div class="texto-comum">sob a abençoada liderança do(a)</div>
    
    <div class="nome-destaque">' . htmlspecialchars($pastor) . '</div>
    
    <div class="frase-impacto">
        "Seja muito bem-vindo, você faz parte da Aliança Cristã 100% pelo Rio Grande."
    </div>
    
    <div class="assinatura">Liderança da Rede Cristã RS</div>

</body>
</html>
';

// 3. CONFIGURA E GERA O PDF
$options = new Options();
$options->set('isHtml5ParserEnabled', true);
$options->set('isRemoteEnabled', true); // Permite carregar imagens externas se precisar no futuro

$dompdf = new Dompdf($options);
$dompdf->loadHtml($html);

// Formato da folha: A4 deitada (landscape) ou em pé (portrait)
$dompdf->setPaper('A4', 'landscape');

// Converte o HTML em PDF
$dompdf->render();

// 4. FORÇA O DOWNLOAD DO ARQUIVO
$dompdf->stream("Certificado_" . str_replace(' ', '_', $igreja) . ".pdf", [
    "Attachment" => true // true = força o download. false = abre no navegador
]);
?>