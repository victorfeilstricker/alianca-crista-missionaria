<?php
// 1. Segurança e Sessão
if (session_status() === PHP_SESSION_NONE) { session_start(); }
if (!isset($_SESSION['admin_id'])) {
    header("Location: login-admin.php");
    exit;
}

require 'conexao.php';

// 2. LISTA DE REGIÕES INTEGRADA DIRETAMENTE NO ARQUIVO
$regioes_rs = [
    "Região Norte" => ["Aratiba", "Áurea", "Barão de Cotegipe", "Barra do Rio Azul", "Benjamim Constant do Sul", "Campinas do Sul", "Carlos Gomes", "Centenário", "Entre Rios do Sul", "Erebango", "Erechim", "Erval Grande", "Estação", "Faxinalzinho", "Floriano Peixoto", "Gaurama", "Getúlio Vargas", "Ipiranga do Sul", "Itatiba do Sul", "Jacutinga", "Marcelino Ramos", "Mariano Moro", "Ponte Preta", "São Valentim", "Severiano de Almeida", "Três Arroios", "Viadutos"],
    "Alto do Jacuí" => ["Alto Alegre", "Campos Borges", "Colorado", "Cruz Alta", "Espumoso", "Fortaleza dos Valos", "Ibirapuitã", "Ibirubá", "Lagoa dos Três Cantos", "Mormaço", "Não-me-Toque", "Quinze de Novembro", "Saldanha Marinho", "Salto do Jacuí", "Santa Bárbara do Sul", "Selbach", "Tapera", "Victor Graeff"],
    "Região Campanha" => ["Bagé", "Caçapava do Sul", "Candiota", "Dom Pedrito", "Hulha Negra", "Lavras do Sul"],
    "Região Central" => ["Agudo", "Cacequi", "Cachoeira do Sul", "Cerro Branco", "Dilermando de Aguiar", "Dona Francisca", "Faxinal do Soturno", "Formigueiro", "Itaara", "Ivorá", "Jaguari", "Jari", "Júlio de Castilhos", "Mata", "Nova Esperança do Sul", "Nova Palma", "Novo Cabrais", "Paraíso do Sul", "Pinhal Grande", "Quevedos", "Restinga Seca", "Santa Maria", "Santiago", "São Francisco de Assis", "São João do Polesine", "São Martinho da Serra", "São Pedro do Sul", "São Sepé", "São Vicente do Sul", "Silveira Martins", "Toropi", "Tupanciretã", "Unistalda", "Vila Nova do Sul"],
    "Região Centro Sul" => ["Arambaré", "Arroio dos Ratos", "Barão do Triunfo", "Barra do Ribeiro", "Butiá", "Camaquã", "Cerro Grande do Sul", "Charqueadas", "Chuvisca", "Dom Feliciano", "Mariana Pimentel", "Minas do Leão", "São Jerônimo", "Sentinela do Sul", "Sertão Santana", "Tapes"],
    "Região Fronteira Noroeste" => ["Alecrim", "Alegria", "Boa Vista do Buricá", "Campina das Missões", "Cândido Godói", "Doutor Maurício Cardoso", "Horizontina", "Independência", "Nova Calendária", "Novo Machado", "Porto Lucena", "Porto Mauá", "Porto Vera Cruz", "Santa Rosa", "Santo Cristo", "São José do Inhacorá", "Senador Salgado Filho", "Três de Maio", "Tucunduva", "Tuparendi"],
    "Região Fronteira Oeste" => ["Alegrete", "Barra do Quaraí", "Itaqui", "Maçambará", "Manuel Viana", "Quaraí", "Rosário do Sul", "Santana do Livramento", "São Borja", "São Gabriel", "Uruguaiana"],
    "Região Hortênsias" => ["Bom Jesus", "Cambará do Sul", "Canela", "Gramado", "Jaquirana", "Nova Petrópolis", "São Francisco de Paula", "São José dos Ausentes"],
    "Região Litoral" => ["Arroio do Sal", "Balneário Pinhal", "Capão da Canoa", "Capivari do Sul", "Caraá", "Cidreira", "Dom Pedro de Alcântara", "Imbé", "Mampituba", "Maquiné", "Morrinhos do Sul", "Mostardas", "Osório", "Palmares do Sul", "Santo Antônio da Patrulha", "Terra de Areia", "Torres", "Tramandaí", "Três Cachoeiras", "Três Forquilhas", "Xangri-lá"],
    "Região Médio Alto Uruguai" => ["Alpestre", "Ametista do Sul", "Boa Vista das Missões", "Caiçara", "Cerro Grande", "Cristal do Sul", "Dois Irmãos das Missões", "Engenho Velho", "Erval Seco", "Frederico Westphalen", "Gramado dos Loureiros", "Iraí", "Jaboticaba", "Lajeado do Bugre", "Liberato Salzano", "Nonoai", "Novo Tiradentes", "Palmitinho", "Pinhal", "Pinheirinho do Vale", "Planalto", "Rio dos Índios", "Rodeio Bonito", "Sagrada Família", "Seberi", "Taquaruçu do Sul", "Três Palmeiras", "Trindade do Sul", "Vicente Dutra", "Vista Alegre"],
    "Região Metropolitano - Delta do Jacuí" => ["Alvorada", "Cachoeirinha", "Eldorado do Sul", "Glorinha", "Gravataí", "Guaíba", "Porto Alegre", "Triunfo", "Viamão"],
    "Região Missões" => ["Bossoroca", "Caibaté", "Cerro Largo", "Dezesseis de Novembro", "Entre-Ijuís", "Eugênio de Castro", "Garruchos", "Giruá", "Guarani das Missões", "Itacurubi", "Pirapó", "Porto Xavier", "Roque Gonzales", "Salvador das Missões", "Santo Ângelo", "Santo Antônio das Missões", "São Luiz Gonzaga", "São Miguel das Missões", "São Nicolau", "São Paulo das Missões", "São Pedro do Butiá", "Sete de Setembro", "Ubiretama", "Vitória das Missões"],
    "Região Nordeste" => ["André da Rocha", "Barracão", "Cacique Double", "Caseiros", "Charrua", "Esmeralda", "Ibiaçá", "Ibiraiaras", "Lagoa Vermelha", "Machadinho", "Maximiliano de Almeida", "Monte Alegre dos Campos", "Muitos Capões", "Paim Filho", "Sananduva", "Santo Expedito do Sul", "São João da Urtiga", "São José do Ouro", "Tupanci do Sul", "Vacaria"],
    "Região Noroeste Colonial" => ["Ajuricaba", "Augusto Pestana", "Barra do Guarita", "Bom Progresso", "Braga", "Campo Novo", "Catuípe", "Chiapeta", "Condor", "Coronel Barros", "Coronel Bicaco", "Crissiumal", "Derrubadas", "Esperança do Sul", "Humaitá", "Ijuí", "Inhacorá", "Jóia", "Miraguaí", "Nova Ramada", "Panambi", "Pejuçara", "Redentora", "Santo Augusto", "São Martinho", "São Valério do Sul", "Sede Nova", "Tenente Portela", "Tiradentes do Sul", "Três Passos", "Vista Gaúcha"],
    "Região Paranhana - Encosta da Serra" => ["Igrejinha", "Lindolfo Collor", "Morro Reuter", "Parobé", "Picada Café", "Presidente Lucena", "Riozinho", "Rolante", "Santa Maria do Herval", "Taquara", "Três Coroas"],
    "Região Produção" => ["Água Santa", "Barra Funda", "Camargo", "Carazinho", "Casca", "Chapada", "Ciríaco", "Constantina", "Coqueiros do Sul", "Coxilha", "David Canabarro", "Ernestina", "Gentil", "Marau", "Mato Castelhano", "Muliterno", "Nicolau Vergueiro", "Nova Alvorada", "Nova Boa Vista", "Novo Barreiro", "Palmeira das Missões", "Passo Fundo", "Pontão", "Ronda Alta", "Rondinha", "Santo Antônio do Palma", "Santo Antônio do Planalto", "São Domingos do Sul", "São José das Missões", "Sarandi", "Sertão", "Soledade", "Tapejara", "Vanini", "Vila Lângaro", "Vila Maria"],
    "Região Serra" => ["Antônio Prado", "Bento Gonçalves", "Boa Vista do Sul", "Campestre da Serra", "Carlos Barbosa", "Caxias do Sul", "Cotiporã", "Fagundes Varela", "Farroupilha", "Flores da Cunha", "Garibaldi", "Guabiju", "Guaporé", "Ipê", "Montauri", "Monte Belo do Sul", "Nova Araçá", "Nova Bassano", "Nova Pádua", "Nova Prata", "Nova Roma do Sul", "Paraí", "Protásio Alves", "Santa Tereza", "São Jorge", "São Marcos", "São Valentim do Sul", "Serafina Corrêa", "União da Serra", "Veranópolis", "Vila Flores", "Vista Alegre do Prata"],
    "Região Sul" => ["Amaral Ferrador", "Arroio Grande", "Canguçu", "Capão do Leão", "Cerrito", "Chuí", "Cristal", "Herval", "Jaguarão", "Morro Redondo", "Pedro Osório", "Pelotas", "Pinheiro Machado", "Piratini", "Rio Grande", "Santa Vitória do Palmar", "Santana da Boa Vista", "São José do Norte", "São Lourenço do Sul", "Tavares", "Turuçu"],
    "Região Vale do Caí" => ["Alto Feliz", "Barão", "Bom Princípio", "Brochier", "Maratá", "Capela de Santana", "Feliz", "Harmonia", "Linha Nova", "Montenegro", "Pareci Novo", "Salvador do Sul", "São José do Hortêncio", "São Pedro da Serra", "São Sebastião do Caí", "São Vendelino", "Tupandi", "Vale Real"],
    "Região Vale do Rio dos Sinos" => ["Araricá", "Campo Bom", "Canoas", "Dois Irmãos", "Estância Velha", "Esteio", "Ivoti", "Nova Hartz", "Nova Santa Rita", "Novo Hamburgo", "Portão", "São Leopoldo", "Sapiranga", "Sapucaia do Sul"],
    "Região Vale do Rio Pardo" => ["Arroio do Tigre", "Barros Cassal", "Boqueirão do Leão", "Candelária", "Encruzilhada do Sul", "Estrela Velha", "General Câmara", "Gramado Xavier", "Herveiras", "Ibarama", "Lagoão", "Pantano Grande", "Passa Sete", "Passo do Sobrado", "Rio Pardo", "Santa Cruz do Sul", "Segredo", "Sinimbu", "Sobradinho", "Tunas", "Vale do Sol", "Vale Verde", "Venâncio Aires", "Vera Cruz"],
    "Região Vale do Taquari" => ["Anta Gorda", "Arroio do Meio", "Arvorezinha", "Bom Retiro do Sul", "Capitão", "Colinas", "Cruzeiro do Sul", "Dois Lajeados", "Doutor Ricardo", "Encantado", "Estrela", "Fazenda Vilanova", "Fontoura Xavier", "Ilópolis", "Imigrante", "Itapuca", "Lajeado", "Marques de Souza", "Mato Leitão", "Muçum", "Nova Bréscia", "Paverama", "Poço das Antas", "Pouso Novo", "Progresso", "Putinga", "Relvado", "Roca Sales", "Santa Clara do Sul", "São José do Herval", "Sério", "Tabaí", "Taquari", "Teutônia", "Travesseiro", "Vespasiano Corrêa"]
];

// 3. Verifica se o administrador escolheu uma região no filtro
$regiao_selecionada = $_GET['filtro_regiao'] ?? '';

// 4. Monta a consulta SQL base (trazendo a descrição e o município)
$sql = "SELECT s.id, s.data_solicitacao, s.status, s.descricao, i.nome_igreja, i.municipio 
        FROM solicitacoes s
        JOIN igrejas i ON s.igreja_id = i.id";
$params = [];

// 5. Aplica o filtro de cidades caso uma região tenha sido selecionada
if (!empty($regiao_selecionada) && isset($regioes_rs[$regiao_selecionada])) {
    $cidades_da_regiao = $regioes_rs[$regiao_selecionada];
    
    // Cria os placeholders dinâmicos (?, ?, ?)
    $placeholders = implode(',', array_fill(0, count($cidades_da_regiao), '?'));
    
    // Adiciona o WHERE no SQL
    $sql .= " WHERE i.municipio IN ($placeholders)";
    $params = $cidades_da_regiao;
}

// 6. Ordena pelas mais recentes
$sql .= " ORDER BY s.data_solicitacao DESC";

// Executa a busca com segurança
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="style.css">
    <style>
        /* Estilos exclusivos para a barra de filtros */
        .filtro-container {
            background-color: #ffffff;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
            display: flex;
            align-items: center;
            gap: 15px;
            border-left: 5px solid #198754;
        }
        .filtro-container select {
            padding: 10px;
            border-radius: 5px;
            border: 1px solid #ccc;
            font-size: 16px;
            min-width: 300px;
        }
        .btn-filtrar {
            background-color: #198754;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
        }
        .btn-filtrar:hover { background-color: #0a5223; }
        .btn-limpar {
            color: #dc3545;
            text-decoration: none;
            font-size: 14px;
            font-weight: bold;
        }
    </style>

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
</head>
<body class="body-admin">

    <?php if (isset($_GET['status']) && $_GET['status'] == 'ok'): ?>
        <div style="background-color: #d4edda; color: #155724; padding: 15px; text-align: center; margin: 10px; border-radius: 5px; font-weight: bold;">
            Status da sugestão atualizado com sucesso!
        </div>
    <?php endif; ?>

    <main class="main-painel">
        <div class="titulo-painel">
            <h2>Gestão de Sugestões</h2>
            <p>Abaixo estão as sugestões recebidas pelo sistema para análise. Use o filtro para buscar por região.</p>
        </div>

        <div class="filtro-container">
            <form method="GET" action="solicitacao.php" style="display: flex; align-items: center; gap: 10px;">
                <label for="filtro_regiao" style="font-weight: bold; color: #333;">Filtrar por Região do RS:</label>
                <select name="filtro_regiao" id="filtro_regiao">
                    <option value="">-- Todas as Regiões --</option>
                    <?php foreach ($regioes_rs as $nome_regiao => $cidades): ?>
                        <option value="<?php echo htmlspecialchars($nome_regiao); ?>" <?php if($regiao_selecionada == $nome_regiao) echo 'selected'; ?>>
                            <?php echo htmlspecialchars($nome_regiao); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <button type="submit" class="btn-filtrar">Buscar</button>
                <?php if(!empty($regiao_selecionada)): ?>
                    <a href="solicitacao.php" class="btn-limpar">❌ Limpar Filtro</a>
                <?php endif; ?>
            </form>
        </div>

        <div class="card-admin">
            <div class="table-responsive">
                <table class="tabela-dados">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Igreja com sugestão</th>
                            <th>Cidade</th> 
                            <th>Descrição da sugestão</th>
                            <th>Data</th>
                            <th>Status</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($stmt->rowCount() > 0): ?>
                            <?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)): 
                                $status_class = ($row['status'] == 'Pendente') ? 'pendente' : 'aprovado';
                            ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($row['id']); ?></td>
                                    <td><?php echo htmlspecialchars($row['nome_igreja']); ?></td>
                                    <td><?php echo htmlspecialchars($row['municipio']); ?></td>
                                    <td><?php echo htmlspecialchars($row['descricao']); ?></td>
                                    <td><?php echo date('d/m/Y', strtotime($row['data_solicitacao'])); ?></td>
                                    <td><span class="badge <?php echo $status_class; ?>"><?php echo htmlspecialchars($row['status']); ?></span></td>
                                    <td>
                                        <?php if ($row['status'] == 'Pendente'): ?>
                                            <a href="atualizar_status.php?id=<?php echo $row['id']; ?>&status=Aprovado" 
                                               style="background-color: #28a745; color: white; padding: 6px 12px; text-decoration: none; border-radius: 4px; font-weight: bold; font-size: 12px; display: inline-block; margin-right: 5px;">
                                               ✅ Aprovar
                                            </a>

                                            <a href="atualizar_status.php?id=<?php echo $row['id']; ?>&status=Negado" 
                                               style="background-color: #dc3545; color: white; padding: 6px 12px; text-decoration: none; border-radius: 4px; font-weight: bold; font-size: 12px; display: inline-block;">
                                               ❌ Negar
                                            </a>
                                        <?php else: ?>
                                            <span style="color: #6c757d; font-weight: bold; font-size: 13px;">Já Avaliado</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" style="text-align: center; padding: 30px; color: #555;">Nenhuma solicitação encontrada para esta região.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <br>
        <a href="painel.php" class="btn-acao">Voltar para o Painel</a>
    </main>

</body>
</html>