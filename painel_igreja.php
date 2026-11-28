<?php
// 1. Segurança e Sessão
if (session_status() === PHP_SESSION_NONE) { session_start(); }

if (!isset($_SESSION['igreja_id'])) {
    header("Location: login.php");
    exit;
}

require 'conexao.php';
$igreja_id = $_SESSION['igreja_id'];

// 2. Pega todos os dados da igreja logada (incluindo cidade e foto)
$stmt = $pdo->prepare("SELECT * FROM igrejas WHERE id = ?");
$stmt->execute([$igreja_id]);
$igreja = $stmt->fetch(PDO::FETCH_ASSOC);

// Agora pegamos a cidade de dentro da variável $igreja, mantendo a proteção contra espaços
$cidade_igreja = trim($igreja['municipio']);

// 3. Lógica do Grupo Regional Otimizada com Arrays (Completa)

$norte = ["Aratiba", "Áurea", "Barão de Cotegipe", "Barra do Rio Azul", "Benjamim Constant do Sul", "Campinas do Sul", "Carlos Gomes", "Centenário", "Entre Rios do Sul", "Erebango", "Erechim", "Erval", "Grande Estação", "Faxinalzinho", "Floriano Peixoto", "Gaurama", "Getúlio Vargas", "Ipiranga do Sul", "Itatiba do Sul", "Jacutinga", "Marcelino Ramos", "Mariano Moro", "Ponte Preta", "São Valentim", "Severiano de Almeida", "Três Arroios", "Viadutos"];

$alto_do_jacui = ["Alto Alegre", "Campos Borges", "Colorado", "Cruz Alta", "Espumoso", "Fortaleza dos Valos", "Ibirapuitã", "Ibirubá", "Lagoa dos Três Cantos", "Mormaço", "Não-me-Toque", "Quinze de Novembro", "Saldanha Marinho", "Salto do Jacuí", "Santa Bárbara do Sul", "Selbach", "Tapera", "Victor Graeff"];

$campanha = ["Bagé", "Caçapava do Sul", "Candiota", "Dom Pedrito", "Hulha Negra", "Lavras do Sul"];

$central = ["Agudo", "Cacequi", "Cachoeira do Sul", "Cerro Branco", "Dilermando de Aguiar", "Dona Francisca", "Faxinal do Soturno", "Formigueiro", "Itaara", "Ivorá", "Jaguari", "Jari Júlio de Castilhos", "Mata", "Nova Esperança do Sul", "Nova Palma", "Novo Cabrais", "Paraíso do Sul", "Pinhal Grande", "Quevedos", "Restinga Seca", "Santa Maria", "Santiago", "São Francisco de Assis", "São João do Polesine", "São Martinho da Serra", "São Pedro do Sul", "São Sepé", "São Vicente do Sul", "Silveira Martins", "Toropi", "Tupanciretã", "Unistalda", "Vila Nova do Sul"];

$centro_sul = ["Arambaré", "Arroio dos Ratos", "Barão do Triunfo", "Barra do Ribeiro", "Butiá", "Camaquã", "Cerro Grande do Sul", "Charqueadas", "Chuvisca", "Dom Feliciano", "Mariana Pimentel", "Minas do Leão", "São Jerônimo", "Sentinela do Sul", "Sertão", "Santana", "Tapes"];

$fronteira_noroeste = ["Alecrim", "Alegria", "Boa Vista do Buricá", "Campina das Missões", "Cândido Godói", "Doutor Maurício Cardoso", "Horizontina", "Independência", "Nova Calendária", "Novo Machado", "Porto Lucena", "Porto Mauá", "Porto Vera Cruz", "Santa Rosa", "Santo Cristo", "São José do Inhacorá", "Senador Salgado Filho", "Três de Maio", "Tucunduva", "Tuparendi"];

$fronteira_oeste = ["Alegrete", "Barra do Quaraí", "Itaqui", "Maçambará", "Manuel Viana", "Quaraí", "Rosário do Sul", "Santana do Livramento", "São Borja", "São Gabriel", "Uruguaiana"];

$hortensias = ["Bom Jesus", "Cambará do Sul", "Canela", "Gramado", "Jaquirana", "Nova Petrópolis", "São Francisco de Paula", "São José dos Ausentes"];

$litoral = ["Arroio do Sal", "Balneário Pinhal", "Capão da Canoa", "Capivari do Sul", "Caraá", "Cidreira", "Dom Pedro de Alcântara", "Imbé", "Mampituba", "Maquiné", "Morrinhos do Sul", "Mostardas", "Osório", "Palmares do Sul", "Santo Antônio da Patrulha", "Terra de Areia", "Torres", "Tramandaí", "Três Cachoeiras", "Três Forquilhas", "Xangri-lá"];

$medio_alto_uruguai = ["Alpestre", "Ametista do Sul", "Boa Vista das Missões", "Caiçara", "Cerro Grande", "Cristal do Sul", "Dois Irmãos das Missões", "Engenho Velho", "Erval Seco", "Frederico Westphalen", "Gramado dos Loureiros", "Iraí", "Jaboticaba", "Lajeado do Bugre", "Liberato Salzano", "Nonoai Novo", "Tiradentes", "Palmitinho", "Pinhal", "Pinheirinho do Vale", "Planalto", "Rio dos Índios", "Rodeio Bonito", "Sagrada Família", "Seberi", "Taquaruçu do Sul", "Três Palmeiras", "Trindade do Sul", "Vicente Dutra", "Vista Alegre"];

$metropolitano_delta_jacui = ["Alvorada", "Cachoeirinha", "Eldorado do Sul", "Glorinha", "Gravataí", "Guaíba", "Porto Alegre", "Triunfo", "Viamão"];

$missoes = ["Bossoroca", "Caibaté", "Cerro Largo", "Dezesseis de Novembro", "Entre-Ijuís", "Eugênio de Castro", "Garruchos", "Giruá", "Guarani das Missões", "Itacurubi", "Pirapó", "Porto Xavier", "Roque Gonzales", "Salvador das Missões", "Santo Ângelo", "Santo Antônio das Missões", "São Luiz Gonzaga", "São Miguel das Missões", "São Nicolau", "São Paulo das Missões", "São Pedro do Butiá", "Sete de Setembro", "Ubiretama", "Vitória das Missões"];

$nordeste = ["André da Rocha", "Barracão", "Cacique Double", "Caseiros", "Charrua Esmeralda", "Ibiaçá", "Ibiraiaras", "Lagoa Vermelha", "Machadinho", "Maximiliano de Almeida", "Monte Alegre dos Campos", "Muitos Capões", "Paim Filho", "Sananduva", "Santo Expedito Sul", "São João da Urtiga", "São José do Ouro", "Tupanci do Sul", "Vacaria"];

$noroeste_colonial = ["Ajuricaba", "Augusto Pestana", "Barra do Guarita", "Bom Progresso", "Braga", "Campo Novo", "Catuípe", "Chiapeta", "Condor", "Coronel Barros", "Coronel Bicaco", "Crissiumal", "Derrubadas", "Esperança do Sul", "Humaitá", "Ijuí", "Inhacorá", "Jóia", "Miraguaí", "Nova Ramada", "Panambi", "Pejuçara", "Redentora", "Santo Augusto", "São Martinho", "São Valério do Sul", "Sede Nova", "Tenente Portela", "Tiradentes do Sul", "Três Passos", "Vista Gaúcha"];

$paranhana_encosta_serra = ["Igrejinha", "Lindolfo Collor", "Morro Reuter", "Parobé", "Picada Café", "Presidente Lucena", "Riozinho", "Rolante", "Santa Maria do Herval", "Taquara", "Três Coroas"];

$producao = ["Água Santa", "Barra Funda", "Camargo", "Carazinho", "Casca", "Chapada Ciríaco", "Constantina", "Coqueiros do Sul", "Coxilha", "David Canabarro", "Ernestina", "Gentil", "Marau", "Mato Castelhano Muliterno", "Nicolau Vergueiro", "Nova Alvorada", "Nova Boa Vista", "Novo Barreiro", "Palmeira das Missões", "Passo Fundo", "Pontão Ronda", "Alta Rondinha", "Santo Antônio do Palma", "Santo Antônio do Planalto", "São Domingos do Sul", "São José das Missões", "Sarandi", "Sertão", "Soledade", "Tapejara", "Vanini", "Vila Lângaro", "Vila Maria"];

$serra = ["Antônio Prado", "Bento Gonçalves", "Boa Vista do Sul", "Campestre da Serra", "Carlos Barbosa", "Caxias do Sul", "Cotiporã", "Fagundes Varela", "Farroupilha", "Flores da Cunha", "Garibaldi", "Guabiju", "Guaporé", "Ipê", "Montauri", "Monte Belo do Sul", "Nova Araçá", "Nova Bassano", "Nova Pádua", "Nova Prata", "Nova Roma do Sul", "Paraí", "Protásio Alves", "Santa Tereza", "São Jorge", "São Marcos", "São Valentim do Sul", "Serafina", "Corrêa", "União da Serra", "Veranópolis", "Vila Flores", "Vista Alegre do Prata"];

$sul = ["Amaral Ferrador", "Arroio Grande", "Canguçu", "Capão do Leão", "Cerrito", "Chuí", "Cristal", "Herval", "Jaguarão", "Morro Redondo", "Pedro Osório", "Pelotas", "Pinheiro Machado", "Piratini", "Rio Grande", "Santa Vitória do Palmar", "Santana da Boa Vista", "São José do Norte", "São Lourenço do Sul", "Tavares", "Turuçu"];

$vale_do_cai = ["Alto Feliz", "Barão", "Bom Princípio", "Brochier do Maratá", "Capela de Santana", "Feliz", "Harmonia", "Linha Nova", "Maratá", "Montenegro", "Pareci", "Novo Salvador do Sul", "São José do Hortêncio", "São Pedro da Serra", "São Sebastião do Caí", "São Vendelino", "Tupandi", "Vale Real"];

$vale_do_rio_dos_sinos = ["Araricá", "Campo Bom", "Canoas", "Dois Irmãos", "Estância Velha", "Esteio", "Ivoti", "Nova Hartz", "Nova Santa Rita", "Novo Hamburgo", "Portão", "São Leopoldo", "Sapiranga", "Sapucaia do Sul"];

$vale_do_rio_pardo = ["Arroio do Tigre", "Barros Cassal", "Boqueirão do Leão", "Candelária", "Encruzilhada do Sul", "Estrela Velha", "General Câmara", "Gramado", "Xavier", "Herveiras", "Ibarama", "Lagoão", "Pantano Grande", "Passa", "Sete Passo do Sobrado", "Rio Pardo", "Santa Cruz do Sul", "Segredo", "Sinimbu", "Sobradinho", "Tunas", "Vale do Sol", "Vale Verde", "Venâncio Aires", "Vera Cruz"];

$vale_do_taquari = ["Anta Gorda", "Arroio do Meio", "Arvorezinha", "Bom Retiro do Sul", "Capitão Colinas", "Cruzeiro do Sul", "Dois Lageados", "Doutor Ricardo", "Encantado", "Estrela", "Fazenda Vila Nova", "Fontoura Xavier", "Ilópolis", "Imigrante", "Itapuca", "Lajeado", "Marques de Souza", "Mato Leitão", "Muçum", "Nova Bréscia", "Paverama", "Poço das Antas", "Pouso Novo", "Progresso", "Putinga", "Relvado", "Roca Sales", "Santa Clara do Sul", "São José do Herval", "Sério", "Tabaí", "Taquari", "Teutônia", "Travesseiro", "Vespasiano Corrêa"];

if (in_array($cidade_igreja, $alto_do_jacui)) {
    $link_grupo = "https://chat.whatsapp.com/F3k0fXFbbT68zqZAAn9ZVc";
} elseif (in_array($cidade_igreja, $vale_do_rio_dos_sinos)) {
    $link_grupo = "https://chat.whatsapp.com/Hee2dSm22orCDo9GKnQHHX";
} elseif (in_array($cidade_igreja, $vale_do_cai)) {
    $link_grupo = "https://chat.whatsapp.com/HjdBCOzN08F94TuZ6A3jfK";
} elseif (in_array($cidade_igreja, $serra)) {
    $link_grupo = "https://chat.whatsapp.com/KVY9AoLmaG54zcIadPfknt";
} elseif (in_array($cidade_igreja, $hortensias)) {
    $link_grupo = "https://chat.whatsapp.com/BrFaeUdkv0PH8qVlnGSdPg";
} elseif (in_array($cidade_igreja, $vale_do_rio_pardo)) {
    $link_grupo = "https://chat.whatsapp.com/HngsdVUpbgn3Wb6qQVe9X1";
} elseif (in_array($cidade_igreja, $vale_do_taquari)) {
    $link_grupo = "https://chat.whatsapp.com/DmSOYEefShLB9brp0w2oWe";
} elseif (in_array($cidade_igreja, $sul)) {
    $link_grupo = "https://chat.whatsapp.com/HqrYWUIDDY7KxBwznfUMmr";
} elseif (in_array($cidade_igreja, $producao)) {
    $link_grupo = "https://chat.whatsapp.com/IvvLH04BkJd2dli3NT41gQ";
} elseif (in_array($cidade_igreja, $paranhana_encosta_serra)) {
    $link_grupo = "https://chat.whatsapp.com/Gv9FABuyRvVL3TrehYlm0i";
} elseif (in_array($cidade_igreja, $noroeste_colonial)) {
    $link_grupo = "https://chat.whatsapp.com/Jj02KmowLejE4X6ooX2ura";
} elseif (in_array($cidade_igreja, $nordeste)) {
    $link_grupo = "https://chat.whatsapp.com/BAQj8b4kSEe5QezGphaXlk";
} elseif (in_array($cidade_igreja, $missoes)) {
    $link_grupo = "https://chat.whatsapp.com/LV7jmg7mHLx0pPYCkb0Cyv";
} elseif (in_array($cidade_igreja, $metropolitano_delta_jacui)) {
    $link_grupo = "https://chat.whatsapp.com/I4j3DUnud2B6EmF5BDk9sc";
} elseif (in_array($cidade_igreja, $medio_alto_uruguai)) {
    $link_grupo = "https://chat.whatsapp.com/Fl5dHsS6zyDJRNW2dGYwDF";
} elseif (in_array($cidade_igreja, $litoral)) {
    $link_grupo = "https://chat.whatsapp.com/K78gMo1QwuxK8MRIpAtenQ";
} elseif (in_array($cidade_igreja, $fronteira_oeste)) {
    $link_grupo = "https://chat.whatsapp.com/BoSoaKSoJLqK5hz5Nrd9PN";
} elseif (in_array($cidade_igreja, $fronteira_noroeste)) {
    $link_grupo = "https://chat.whatsapp.com/IgTfFupdovm16okVoG61Ao";
} elseif (in_array($cidade_igreja, $centro_sul)) {
    $link_grupo = "https://chat.whatsapp.com/GzZfCvc34t65D7l0uQDDdK";
} elseif (in_array($cidade_igreja, $central)) {
    $link_grupo = "https://chat.whatsapp.com/KSMaH2mdqLA5SKVzLjmVZW";
} elseif (in_array($cidade_igreja, $campanha)) {
    $link_grupo = "https://chat.whatsapp.com/E11XNZTVJUAHV1kBFd5vHE";
} elseif (in_array($cidade_igreja, $norte)) {
    $link_grupo = "https://chat.whatsapp.com/I9IqNyJIVpa9B4AmekOTts";
}
 else {
    $link_grupo = "EM_DESENVOLVIMENTO";
}

// 4. Puxar as solicitações dessa igreja
$sql_sol = "SELECT * FROM solicitacoes WHERE igreja_id = :igreja_id ORDER BY data_solicitacao DESC";
$stmt_sol = $pdo->prepare($sql_sol);
$stmt_sol->execute(['igreja_id' => $igreja_id]);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel da Igreja - Aliança Cristã 100% pelo rs</title>
    <link rel="stylesheet" href="style.css"> 
</head>
<body class="body-admin">

    <header>
          <!-- CABEÇALHO COMPLETO -->
    <header style="display: flex; justify-content: space-between; align-items: center; padding: 15px 40px; width: 100%; box-sizing: border-box;">
    
    <!-- LADO ESQUERDO: A LOGO DO ESTADO -->
    <div class="logo-topo">
        <!-- Ajuste o 'src' se o nome ou a pasta da imagem da logo for diferente -->
        <img src="img/logo.png" alt="Logo Aliança Cristã" style="height: 60px; object-fit: contain;">
    </div>

    <!-- LADO DIREITO: FOTO E MENU DO USUÁRIO -->
    <div style="display: flex; align-items: center; gap: 15px;">
        
        <?php
        // Verifica se a igreja tem foto de verdade. Se não tiver, puxa um avatar padrão da web.
        if (!empty($igreja['foto_perfil']) && $igreja['foto_perfil'] != 'padrao.png') {
            $caminho_foto = "uploads/" . $igreja['foto_perfil'];
        } else {
            $caminho_foto = "https://cdn-icons-png.flaticon.com/512/149/149071.png"; 
        }
        ?>
        
        <!-- Mostra a foto já com o tamanho forçado de 45px -->
        <img src="<?php echo $caminho_foto; ?>" alt="Perfil" style="width: 45px; height: 45px; border-radius: 50%; object-fit: cover; border: 2px solid #ffffff; background-color: #f4f6f9;">

        <!-- Mostra os links -->
        <div style="display: flex; gap: 15px; align-items: center;">
            <a href="painel_igreja.php" style="color: #002e57; text-decoration: none; font-weight: bold; font-size: 14px;">MEU PAINEL</a>
            <a href="newsletter_login.php" style="color: #266d7b; text-decoration: none; font-weight: bold; font-size: 14px;">NEWSLETTER</a>
            <a href="LGPD.html" style="color: #266d7b; text-decoration: none; font-weight: bold; font-size: 14px;">SOBRE LGPD</a>
            <a href="feed.php" style="color: #266d7b; text-decoration: none; font-weight: bold; font-size: 14px;">POSTAGENS</a>
            <a href="lives.php" style="color: #266d7b; text-decoration: none; font-weight: bold; font-size: 14px;">LIVES</a>
            <a href="logout.php" style="color: #ff4d4d; text-decoration: none; font-weight: bold; font-size: 14px;">SAIR</a>
        </div>
    </div>

</header>
    </header>

    <main class="main-painel">
        <div class="titulo-painel">
            <h2>Bem-vindo ao Painel da Igreja</h2>
        </div>

        <div style="background: linear-gradient(135deg, #25d366, #128c7e); color: white; padding: 25px; border-radius: 15px; margin: 20px 0; display: flex; align-items: center; justify-content: space-between; gap: 20px; box-shadow: 0 4px 10px rgba(0,0,0,0.2);">
    
    <!-- Texto do grupo -->
    <div style="flex-grow: 1;">
        <h3 style="margin: 0;">Comunidade Regional</h3>
        <p style="margin: 5px 0 0; opacity: 0.9;">Você está no grupo de <strong><?php echo htmlspecialchars($cidade_igreja); ?></strong></p>
    </div>

    <!-- Botão ou Mensagem (Forçado a não quebrar de linha) -->
    <div style="flex-shrink: 0;">
        <?php if ($link_grupo == 'EM_DESENVOLVIMENTO'): ?>
            <span style="background: white; color: #6c757d; padding: 10px 20px; border-radius: 50px; font-weight: bold; font-size: 14px; white-space: nowrap;">
                Sem grupo disponível
            </span>
        <?php else: ?>
            <a href="<?php echo $link_grupo; ?>" target="_blank" 
               style="background: white; color: #25d366; padding: 10px 20px; border-radius: 50px; text-decoration: none; font-weight: bold; box-shadow: 0 2px 5px rgba(0,0,0,0.2); white-space: nowrap; display: inline-block;">
               ENTRAR NO GRUPO 📱
            </a>
        <?php endif; ?>
    </div>
</div>

        <div class="card-admin" style="margin-bottom: 20px;">
            <h3>Fazer uma sugestão</h3>
            <form action="processar_solicitacao.php" method="POST">
                <div style="margin-bottom: 10px;">
                    <label for="descricao" style="display: block; font-weight: bold; margin-bottom: 5px;">Descreva sua sugestão:</label>
                    <textarea name="descricao" id="descricao" rows="4" required style="width: 100%; padding: 10px; border-radius: 4px; border: 1px solid #ccc; resize: vertical;"></textarea>
                </div>
        
                <button type="submit" style="background-color: var(--verde-escuro); color: white; border: none; padding: 10px 20px; border-radius: 4px; cursor: pointer; font-weight: bold;">
                    ENVIAR SUGESTÃO
                </button>

                <?php if(isset($_GET['sucesso_solicitacao'])): ?>
                    <div class="msg-alerta msg-sucesso" style="margin-top: 15px; padding: 10px; background-color: #d4edda; color: #155724; border-radius: 4px;">
                        ✅ Sugestão enviada com sucesso! Ela já está na fila do administrador.
                    </div>
                <?php endif; ?>
            </form>
        </div>

        <div class="card-admin">
            <h3>Minhas Sugestão</h3>
            <table class="tabela-dados">
                <thead>
                    <tr>
                        <th>Data</th>
                        <th>Descrição</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($sol = $stmt_sol->fetch(PDO::FETCH_ASSOC)): ?>
                        <tr>
                            <td><?php echo date('d/m/Y', strtotime($sol['data_solicitacao'])); ?></td>
                            <td><?php echo htmlspecialchars($sol['descricao']); ?></td>
                            <td>
                                <span class="badge <?php echo ($sol['status'] == 'Pendente') ? 'pendente' : 'aprovado'; ?>">
                                    <?php echo htmlspecialchars($sol['status']); ?>
                                </span>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </main>

    <style>
    #chat-flutuante {
        position: fixed; bottom: 20px; right: 20px; width: 350px;
        background: #fff; border-radius: 10px; box-shadow: 0 5px 20px rgba(0,0,0,0.3);
        display: none; flex-direction: column; z-index: 9999; border: 2px solid #198754;
    }
    #chat-header {
        background: #198754; color: white; padding: 15px; border-radius: 8px 8px 0 0;
        font-weight: bold; display: flex; justify-content: space-between; cursor: pointer;
    }
    #chat-mensagens {
        height: 320px; padding: 15px; overflow-y: auto; display: flex; flex-direction: column; gap: 10px;
        background: #f4f6f9; font-family: sans-serif;
    }
    .msg { padding: 10px 15px; border-radius: 8px; max-width: 85%; font-size: 14px; line-height: 1.4; }
    .msg-user { background: #0a5223; color: white; align-self: flex-end; border-bottom-right-radius: 0; }
    .msg-bot { background: #e9ecef; color: #333; align-self: flex-start; border-bottom-left-radius: 0; }
    #chat-input-area { display: flex; padding: 10px; border-top: 1px solid #ddd; background: #fff; border-radius: 0 0 10px 10px; }
    #chat-input-area input { flex: 1; padding: 10px; border: 1px solid #ccc; border-radius: 4px; outline: none; }
    #chat-input-area button { background: #198754; color: white; border: none; padding: 10px 15px; margin-left: 5px; border-radius: 4px; cursor: pointer; font-weight: bold;}
    
    #btn-abrir-chat {
        position: fixed; bottom: 20px; right: 20px; background: #198754; color: white;
        border: none; border-radius: 50%; width: 65px; height: 65px; font-size: 28px;
        cursor: pointer; box-shadow: 0 4px 10px rgba(0,0,0,0.2); z-index: 9998; transition: 0.3s;
    }
    #btn-abrir-chat:hover { transform: scale(1.1); }
</style>

<button id="btn-abrir-chat" onclick="toggleChat()">💬</button>

<div id="chat-flutuante">
    <div id="chat-header" onclick="toggleChat()">
        <span>Levi</span>
        <span>✖</span>
    </div>
    <div id="chat-mensagens">
        <div class="msg msg-bot">A paz! Sou o levi o assistente da Aliança Cristã 100% pelo RS. Em que posso te ajudar hoje?</div>
    </div>
    <div id="chat-input-area">
        <input type="text" id="mensagem-usuario" placeholder="Digite sua dúvida..." onkeypress="if(event.key === 'Enter') enviarMensagem()">
        <button onclick="enviarMensagem()">Enviar</button>
    </div>
</div>

<a href="gerar_certificado.php" style="background-color: #198754; color: white; padding: 12px 20px; text-decoration: none; border-radius: 5px; font-weight: bold; display: inline-block;">
    📥 Baixar Certificado Oficial
</a>

<script>
    function toggleChat() {
        const chat = document.getElementById('chat-flutuante');
        const btn = document.getElementById('btn-abrir-chat');
        if (chat.style.display === 'none' || chat.style.display === '') {
            chat.style.display = 'flex';
            btn.style.display = 'none';
        } else {
            chat.style.display = 'none';
            btn.style.display = 'block';
        }
    }

    async function enviarMensagem() {
        const input = document.getElementById('mensagem-usuario');
        const texto = input.value.trim();
        if (!texto) return;

        const areaMensagens = document.getElementById('chat-mensagens');
        
        // Adiciona a mensagem do usuário na tela
        areaMensagens.innerHTML += `<div class="msg msg-user">${texto}</div>`;
        input.value = ''; 
        
        // Coloca um aviso de "Digitando..."
        const idDigitando = "digitando-" + Date.now();
        areaMensagens.innerHTML += `<div id="${idDigitando}" class="msg msg-bot"><em>Digitando...</em></div>`;
        areaMensagens.scrollTop = areaMensagens.scrollHeight;

        try {
            // Chama o seu backend PHP
            const response = await fetch('chat_api.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ mensagem: texto })
            });
            
            const data = await response.json();
            
            // Tira o "Digitando..." e coloca a resposta da Inteligência Artificial
            document.getElementById(idDigitando).remove();
            areaMensagens.innerHTML += `<div class="msg msg-bot">${data.resposta}</div>`;
            
        } catch (error) {
            document.getElementById(idDigitando).remove();
            areaMensagens.innerHTML += `<div class="msg msg-bot" style="color: red;">Erro de conexão com o servidor.</div>`;
        }
        
        areaMensagens.scrollTop = areaMensagens.scrollHeight;
    }
</script>



</body>
</html>