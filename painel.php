<?php
// Garante que a sessão inicie apenas uma vez
if (session_status() === PHP_SESSION_NONE) { 
    session_start(); 
}

// Proteção: Se não estiver logado, manda de volta pro login
if (!isset($_SESSION['admin_id'])) {
    header("Location: login-admin.php");
    exit;
}

// Conecta ao banco de dados
require 'conexao.php';

// (Consultas de KPIs e Tabelas removidas para otimizar o carregamento da página)
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel Administrativo - Mapa - Aliança Cristã 100% pelo RS</title>
    
    <link rel="stylesheet" href="style.css">
    
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <style>
        /* Ajuste para o mapa ocupar bem o espaço da tela agora que está sozinho */
        .main-painel {
            padding: 20px 40px;
        }
        #mapa-rs {
            width: 100%; 
            height: calc(100vh - 150px); /* Faz o mapa ocupar quase a tela toda */
            min-height: 500px;
            border-radius: 12px; 
            z-index: 1;
            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
            border: 2px solid #198754;
        }
    </style>
</head>
<body class="body-admin">


        <!-- Banner Vermelho do Contador -->
<div style="background-color: #dc3545; color: #ffffff; text-align: center; padding: 12px; font-weight: bold; font-size: 16px; width: 100%; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
    ⚠️ ATENÇÃO: O plano do sistema vence em <span id="contador-tempo">Calculando...</span>
</div>

    <!-- Script que faz a contagem regressiva funcionar -->
    <script>
        // 1. DEFINA A DATA DE VENCIMENTO AQUI (Formato: Ano-Mês-DiaTHora:Minuto:Segundo)
        // Exemplo: 12 meses a partir de hoje seria 2027-10-06
        const dataVencimento = new Date("2027-10-06T00:00:00").getTime();

        // Atualiza o contador a cada 1 segundo (1000 milissegundos)
        const atualizador = setInterval(function() {
            const agora = new Date().getTime();
            const distancia = dataVencimento - agora;

            // Se o tempo acabar, mostra mensagem de expirado
            if (distancia < 0) {
                clearInterval(atualizador);
                document.getElementById("contador-tempo").innerHTML = "CONTRATO EXPIRADO!";
                return;
            }

            // Faz os cálculos matemáticos para converter os milissegundos
            const diasTotais = Math.floor(distancia / (1000 * 60 * 60 * 24));
            const meses = Math.floor(diasTotais / 30);
            const dias = diasTotais % 30;
            const horas = Math.floor((distancia % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            const minutos = Math.floor((distancia % (1000 * 60 * 60)) / (1000 * 60));
            const segundos = Math.floor((distancia % (1000 * 60)) / 1000);

            // Monta o texto que vai aparecer na tela
            let textoTempo = "";
            if (meses > 0) textoTempo += meses + " meses, ";
            textoTempo += dias + " dias, " + horas + "h " + minutos + "m " + segundos + "s";

            // Injeta o texto no banner HTML
            document.getElementById("contador-tempo").innerHTML = textoTempo;
        }, 1000);
    </script>
    <header class="header-admin">
        <div class="logo">
            <img src="img/logo.png" alt="Bandeira do Rio Grande do Sul" style="max-width: 95px; border-radius: 15px; box-shadow: 0 8px 20px">
        </div>
        <nav>
            <ul>
                <li><a href="painel.php" style="color: #266d7b; text-decoration: none; font-weight: bold; font-size: 14px;">MAPAS</a></li>
                <a href="dashboard_estatisticas.php"  style="color: #266d7b; text-decoration: none; font-weight: bold; font-size: 14px;" >ESTATÍSTICAS</a> 
                <a href="solicitacao.php" style="color: #266d7b; text-decoration: none; font-weight: bold; font-size: 14px;" >SUGESTÃO</a>
                <a href="relatorio.php" style="color: #266d7b; text-decoration: none; font-weight: bold; font-size: 14px;" >RELATÓRIOS</a>
                <a href="admin_newsletter.php"  style="color: #266d7b; text-decoration: none; font-weight: bold; font-size: 14px;" >NEWSLETT</a>
                <a href="admin_contato.php"  style="color: #266d7b; text-decoration: none; font-weight: bold; font-size: 14px;" >CONTATOS</a>
                <a href="admin_cadastro.php"  style="color: #266d7b; text-decoration: none; font-weight: bold; font-size: 14px;" >CADASTRAR</a>
                <a href="admin_postagem.php" style="color: #266d7b; text-decoration: none; font-weight: bold; font-size: 14px;" >POSTAGENS</a>
                <a href="lives.php"  style="color: #266d7b; text-decoration: none; font-weight: bold; font-size: 14px;" >LIVES</a>
                <li><a href="logout.php" class="btn-logout">(LOGOUT)</a></li>
            </ul>
        </nav>
    </header>

    <main class="main-painel">
        <div id="mapa-rs"></div>
    </main>

  <script>
    // 1. Inicializa o mapa vazio imediatamente (Carregamento instantâneo)
    var mapa = L.map('mapa-rs').setView([-29.7549, -53.1499], 7);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap'
    }).addTo(mapa);

    // 2. O PHP entrega APENAS os nomes das cidades (muito rápido, não trava a tela)
    var igrejas = [
        <?php
        $sql_mapa = "SELECT nome_igreja, municipio FROM igrejas WHERE municipio != '' LIMIT 50";
        $stmt_mapa = $pdo->query($sql_mapa);
        
        while($igreja = $stmt_mapa->fetch(PDO::FETCH_ASSOC)) {
            // Imprime apenas os nomes para o JavaScript ler
            echo "{ nome: '" . addslashes($igreja['nome_igreja']) . "', cidade: '" . addslashes($igreja['municipio']) . "' },\n";
        }
        ?>
    ];

    // 3. O JavaScript busca as coordenadas em segundo plano sem travar a tela
    igrejas.forEach(function(item, index) {
        // Colocamos um intervalo de tempo (1 segundo entre cada busca) 
        // para respeitar o limite do OpenStreetMap e não ser bloqueado
        setTimeout(function() {
            var urlConsulta = `https://nominatim.openstreetmap.org/search?q=${encodeURIComponent(item.cidade)},+RS,+Brasil&format=json&limit=1`;
            
            fetch(urlConsulta)
                .then(response => response.json())
                .then(data => {
                    if (data && data.length > 0) {
                        // Se encontrou a cidade, coloca o alfinete!
                        var lat = data[0].lat;
                        var lon = data[0].lon;
                        L.marker([lat, lon]).addTo(mapa)
                         .bindPopup("<b style='color: #0a5223; font-size: 14px;'>" + item.nome + "</b>");
                    }
                })
                .catch(erro => console.error("Erro ao buscar a cidade:", item.cidade));
                
        }, index * 1000); // Multiplica o índice por 1000ms (1 segundo)
    });
</script>
</body>
</html>