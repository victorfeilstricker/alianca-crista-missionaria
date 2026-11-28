<?php
// 1. Segurança e Sessão
if (session_status() === PHP_SESSION_NONE) { session_start(); }
if (!isset($_SESSION['admin_id'])) {
    header("Location: login-admin.php");
    exit;
}

require 'conexao.php';

// 2. LISTA DE REGIÕES INTEGRADA
$regioes_rs = [
    "Região Norte" => ["Aratiba", "Áurea", "Barão de Cotegipe", "Barra do Rio Azul", "Benjamim Constant do Sul", "Campinas do Sul", "Carlos Gomes", "Centenário", "Entre Rios do Sul", "Erebango", "Erechim", "Erval Grande", "Estação", "Faxinalzinho", "Floriano Peixoto", "Gaurama", "Getúlio Vargas", "Ipiranga do Sul", "Itatiba do Sul", "Jacutinga", "Marcelino Ramos", "Mariano Moro", "Ponte Preta", "São Valentim", "Severiano de Almeida", "Três Arroios", "Viadutos"],
    "Alto do Jacuí" => ["Alto Alegre", "Campos Borges", "Colorado", "Cruz Alta", "Espumoso", "Fortaleza dos Valos", "Ibirapuitã", "Ibirubá", "Lagoa dos Três Cantos", "Mormaço", "Não-me-Toque", "Quinze de Novembro", "Saldanha Marinho", "Salto do Jacuí", "Santa Bárbara do Sul", "Selbach", "Tapera", "Victor Graeff"],
    "Região Serra" => ["Antônio Prado", "Bento Gonçalves", "Boa Vista do Sul", "Campestre da Serra", "Carlos Barbosa", "Caxias do Sul", "Cotiporã", "Fagundes Varela", "Farroupilha", "Flores da Cunha", "Garibaldi", "Guabiju", "Guaporé", "Ipê", "Montauri", "Monte Belo do Sul", "Nova Araçá", "Nova Bassano", "Nova Pádua", "Nova Prata", "Nova Roma do Sul", "Paraí", "Protásio Alves", "Santa Tereza", "São Jorge", "São Marcos", "São Valentim do Sul", "Serafina Corrêa", "União da Serra", "Veranópolis", "Vila Flores", "Vista Alegre do Prata"],
    "Região Vale do Rio dos Sinos" => ["Araricá", "Campo Bom", "Canoas", "Dois Irmãos", "Estância Velha", "Esteio", "Ivoti", "Nova Hartz", "Nova Santa Rita", "Novo Hamburgo", "Portão", "São Leopoldo", "Sapiranga", "Sapucaia do Sul"],
    "Região Litoral" => ["Arroio do Sal", "Balneário Pinhal", "Capão da Canoa", "Capivari do Sul", "Caraá", "Cidreira", "Dom Pedro de Alcântara", "Imbé", "Mampituba", "Maquiné", "Morrinhos do Sul", "Mostardas", "Osório", "Palmares do Sul", "Santo Antônio da Patrulha", "Terra de Areia", "Torres", "Tramandaí", "Três Cachoeiras", "Três Forquilhas", "Xangri-lá"]
    // Adicionei as principais para o código não ficar gigante aqui, mas você pode colar o array completo do arquivo anterior se quiser!
];

// --- 3. CONSULTAS GERAIS (KPIs do Topo) ---
// Cadastros Ativos
$stmt_ativos = $pdo->query("SELECT COUNT(*) as total FROM igrejas");
$total_ativos = $stmt_ativos->fetch(PDO::FETCH_ASSOC)['total'];

// Cadastros Últimos 7 dias
$stmt_7d = $pdo->query("SELECT COUNT(*) as total FROM igrejas WHERE data_cadastro >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)");
$cadastros_7d = $stmt_7d->fetch(PDO::FETCH_ASSOC)['total'];

// Últimas Solicitações (Últimos 5)
$stmt_ultimas = $pdo->query("SELECT i.nome_igreja, s.status, s.data_solicitacao FROM solicitacoes s JOIN igrejas i ON s.igreja_id = i.id ORDER BY s.data_solicitacao DESC LIMIT 5");

// Liderança: Quem indicou mais igrejas (Top 5 Pastores Líderes Gerais)
$stmt_lideres = $pdo->query("SELECT indicacao as pastor, COUNT(*) as qtd_indicacoes FROM igrejas WHERE indicacao IS NOT NULL AND indicacao != '' GROUP BY indicacao ORDER BY qtd_indicacoes DESC LIMIT 5");


// --- 4. LÓGICA DOS FILTROS ---
$busca_regiao = $_GET['busca_regiao'] ?? '';
$busca_cidade = $_GET['busca_cidade'] ?? '';
$busca_pastor = $_GET['busca_pastor'] ?? '';

// Filtro 1: Contagem por Região
$total_regiao = 0;
if (!empty($busca_regiao) && isset($regioes_rs[$busca_regiao])) {
    $cidades_in = implode(',', array_fill(0, count($regioes_rs[$busca_regiao]), '?'));
    $stmt_reg = $pdo->prepare("SELECT COUNT(*) as total FROM igrejas WHERE municipio IN ($cidades_in)");
    $stmt_reg->execute($regioes_rs[$busca_regiao]);
    $total_regiao = $stmt_reg->fetch(PDO::FETCH_ASSOC)['total'];
}

// Filtro 2: Contagem por Cidade
$total_cidade = 0;
if (!empty($busca_cidade)) {
    $stmt_cid = $pdo->prepare("SELECT COUNT(*) as total FROM igrejas WHERE municipio LIKE ?");
    $stmt_cid->execute(["%$busca_cidade%"]);
    $total_cidade = $stmt_cid->fetch(PDO::FETCH_ASSOC)['total'];
}

// Filtro 3: Busca por Pastor (Quantas igrejas ele indicou)
$total_pastor = 0;
$igrejas_do_pastor = [];
if (!empty($busca_pastor)) {
    $stmt_past = $pdo->prepare("SELECT nome_igreja, municipio FROM igrejas WHERE indicacao LIKE ?");
    $stmt_past->execute(["%$busca_pastor%"]);
    $igrejas_do_pastor = $stmt_past->fetchAll(PDO::FETCH_ASSOC);
    $total_pastor = count($igrejas_do_pastor);
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Estatísticas e Filtros - Instituto aliança Cristã</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        .kpi-box {
            background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); text-align: center; border-bottom: 4px solid #198754;
        }
        .kpi-box h3 { margin: 0; font-size: 14px; color: #6c757d; text-transform: uppercase; }
        .kpi-box .numero { font-size: 36px; font-weight: bold; color: #0a5223; margin-top: 10px; }
        
        .filtros-section {
            background: #f8f9fa; padding: 20px; border-radius: 8px; margin-bottom: 30px; border: 1px solid #ddd;
        }
        .form-group { display: flex; gap: 10px; margin-bottom: 15px; align-items: center;}
        .form-group input, .form-group select { padding: 10px; border: 1px solid #ccc; border-radius: 4px; flex: 1; }
        .btn-busca { background: #198754; color: white; border: none; padding: 10px 20px; border-radius: 4px; cursor: pointer; font-weight: bold;}
        
        .resultado-box { background: #e9ecef; padding: 15px; border-radius: 5px; margin-top: 10px; font-weight: bold; color: #333;}
        
        .tabelas-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .tabela-card { background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
        .tabela-card table { width: 100%; border-collapse: collapse; margin-top: 15px;}
        .tabela-card th, .tabela-card td { padding: 10px; border-bottom: 1px solid #eee; text-align: left; }
        .tabela-card th { background: #f4f6f9; color: #333; }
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
        <div class="titulo-painel">
            <h2>Estatísticas e Relatórios de Liderança</h2>
            <p>Análise de dados da Aliança Cristã.</p>
        </div>

        <div class="dashboard-grid">
            <div class="kpi-box">
                <h3>Cadastros Ativos</h3>
                <div class="numero"><?php echo $total_ativos; ?></div>
            </div>
            <div class="kpi-box">
                <h3>Novos Cadastros (7 Dias)</h3>
                <div class="numero text-azul"><?php echo $cadastros_7d; ?></div>
            </div>
            <div class="kpi-box" style="border-bottom-color: #ffc107;">
                <h3>Feedback / Avaliações</h3>
                <div class="numero text-laranja">100%</div>
                <small style="color: #888;">Nível de Aprovação</small>
            </div>
        </div>

        <div class="filtros-section">
            <h3 style="margin-bottom: 20px; color: #0a5223;">Filtros de Gestão e Liderança</h3>
            
            <form method="GET" class="form-group">
                <label style="width: 150px;">Igrejas por Região:</label>
                <select name="busca_regiao">
                    <option value="">Selecione a Região...</option>
                    <?php foreach ($regioes_rs as $nome => $cids): ?>
                        <option value="<?php echo $nome; ?>" <?php if($busca_regiao == $nome) echo 'selected'; ?>><?php echo $nome; ?></option>
                    <?php endforeach; ?>
                </select>
                <button type="submit" class="btn-busca">Filtrar</button>
            </form>
            <?php if(!empty($busca_regiao)): ?>
                <div class="resultado-box">Resultado: Existem <?php echo $total_regiao; ?> igrejas cadastradas na <?php echo $busca_regiao; ?>.</div>
            <?php endif; ?>

            <hr style="border: 0; border-top: 1px solid #ddd; margin: 20px 0;">

            <form method="GET" class="form-group">
                <label style="width: 150px;">Igrejas por Cidade:</label>
                <input type="text" name="busca_cidade" placeholder="Digite o nome do município..." value="<?php echo htmlspecialchars($busca_cidade); ?>">
                <button type="submit" class="btn-busca">Filtrar</button>
            </form>
            <?php if(!empty($busca_cidade)): ?>
                <div class="resultado-box">Resultado: Existem <?php echo $total_cidade; ?> igrejas cadastradas em "<?php echo htmlspecialchars($busca_cidade); ?>".</div>
            <?php endif; ?>

            <hr style="border: 0; border-top: 1px solid #ddd; margin: 20px 0;">

            <form method="GET" class="form-group">
                <label style="width: 150px;">Rede do Pastor Líder:</label>
                <input type="text" name="busca_pastor" placeholder="Digite o nome do Pastor que indicou..." value="<?php echo htmlspecialchars($busca_pastor); ?>">
                <button type="submit" class="btn-busca">Pesquisar Hierarquia</button>
            </form>
            <?php if(!empty($busca_pastor)): ?>
                <div class="resultado-box" style="background-color: #d4edda; border-left: 4px solid #198754;">
                    O Pastor(a) <strong><?php echo htmlspecialchars($busca_pastor); ?></strong> cadastrou/indicou um total de <?php echo $total_pastor; ?> igrejas.
                    <?php if($total_pastor > 0): ?>
                        <ul style="margin-top: 10px; font-weight: normal;">
                            <?php foreach($igrejas_do_pastor as $ig): ?>
                                <li><?php echo $ig['nome_igreja']; ?> (<?php echo $ig['municipio']; ?>)</li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>

        <div class="tabelas-grid">
            <div class="tabela-card">
                <h3 style="color: #0a5223;">Últimas Sujestão</h3>
                <table>
                    <tr>
                        <th>Igreja</th>
                        <th>Data</th>
                        <th>Status</th>
                    </tr>
                    <?php while($row = $stmt_ultimas->fetch(PDO::FETCH_ASSOC)): ?>
                    <tr>
                        <td><?php echo $row['nome_igreja']; ?></td>
                        <td><?php echo date('d/m', strtotime($row['data_solicitacao'])); ?></td>
                        <td><strong><?php echo $row['status']; ?></strong></td>
                    </tr>
                    <?php endwhile; ?>
                </table>
            </div>

            <div class="tabela-card">
                <h3 style="color: #0a5223;">Top Pastores Líderes (Mais Indicações)</h3>
                <table>
                    <tr>
                        <th>Nome do Pastor / Indicação</th>
                        <th>Igrejas Trazidas</th>
                    </tr>
                    <?php while($row = $stmt_lideres->fetch(PDO::FETCH_ASSOC)): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['pastor']); ?></td>
                        <td><strong style="color: #198754;"><?php echo $row['qtd_indicacoes']; ?></strong></td>
                    </tr>
                    <?php endwhile; ?>
                </table>
            </div>
        </div>

    </main>
</body>
</html>