<?php
// 1. Segurança e Sessão
if (session_status() === PHP_SESSION_NONE) { session_start(); }
if (!isset($_SESSION['admin_id'])) {
    header("Location: login-admin.php");
    exit;
}
require 'conexao.php';

// 2. Lógica de Filtros
$termo = $_GET['termo'] ?? '';
$tipo = $_GET['tipo'] ?? 'municipio';
$resultados = [];

if (!empty($termo)) {
    $sql_busca = "SELECT * FROM igrejas WHERE $tipo LIKE :termo ORDER BY nome_igreja ASC";
    $stmt = $pdo->prepare($sql_busca);
    $stmt->execute(['termo' => "%$termo%"]);
    $resultados = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel Administrativo - Aliança Cristã</title>
    
    <!-- Link para o arquivo CSS universal do projeto -->
    <link rel="stylesheet" href="style.css">
</head>

    <?php if (isset($_GET['status']) && $_GET['status'] == 'excluido'): ?>
        <div style="background-color: #d4edda; color: #155724; padding: 15px; text-align: center; margin: 10px; border-radius: 5px; font-weight: bold;">
            Cadastro excluído com sucesso!
        </div>
    <?php endif; ?>

 <!-- Banner Vermelho do Contador -->
<div style="background-color: #dc3545; color: #ffffff; text-align: center; padding: 12px; font-weight: bold; font-size: 16px; width: 100%; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
    ⚠️ ATENÇÃO: O plano do sistema vence em <span id="contador-tempo">Calculando...</span>
</div>

<!-- Script do Contador -->
<script>
    const dataVencimento = new Date("2027-10-06T00:00:00").getTime();
    const atualizador = setInterval(function() {
        const agora = new Date().getTime();
        const distancia = dataVencimento - agora;

        if (distancia < 0) {
            clearInterval(atualizador);
            document.getElementById("contador-tempo").innerHTML = "CONTRATO EXPIRADO!";
            return;
        }

        const diasTotais = Math.floor(distancia / (1000 * 60 * 60 * 24));
        const meses = Math.floor(diasTotais / 30);
        const dias = diasTotais % 30;
        const horas = Math.floor((distancia % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        const minutos = Math.floor((distancia % (1000 * 60 * 60)) / (1000 * 60));
        const segundos = Math.floor((distancia % (1000 * 60)) / 1000);

        let textoTempo = "";
        if (meses > 0) textoTempo += meses + " meses, ";
        textoTempo += dias + " dias, " + horas + "h " + minutos + "m " + segundos + "s";

        document.getElementById("contador-tempo").innerHTML = textoTempo;
    }, 1000);
</script>

<!-- Cabeçalho Principal do Admin -->
<header class="header-admin">
    <div class="logo">
        <img src="img/logo.png" alt="Logo" style="max-width: 95px; border-radius: 15px; box-shadow: 0 8px 20px">
    </div>
    <nav>
        <ul>
            <!-- Adicionei a tag <li> em todos os links para o menu não quebrar o layout -->
            <li><a href="painel.php" style="color: #266d7b; text-decoration: none; font-weight: bold; font-size: 14px;">MAPAS</a></li>
            <li><a href="dashboard_estatisticas.php" style="color: #266d7b; text-decoration: none; font-weight: bold; font-size: 14px;">ESTATÍSTICAS</a></li>
            <li><a href="solicitacao.php" style="color: #266d7b; text-decoration: none; font-weight: bold; font-size: 14px;">SUGESTÃO</a></li>
            <li><a href="relatorio.php" style="color: #266d7b; text-decoration: none; font-weight: bold; font-size: 14px;">RELATÓRIOS</a></li>
            <li><a href="admin_newsletter.php" style="color: #266d7b; text-decoration: none; font-weight: bold; font-size: 14px;">NEWSLETT</a></li>
            <li><a href="admin_contato.php" style="color: #266d7b; text-decoration: none; font-weight: bold; font-size: 14px;">CONTATOS</a></li>
            <li><a href="admin_cadastro.php" style="color: #266d7b; text-decoration: none; font-weight: bold; font-size: 14px;">CADASTRAR</a></li>
            <li><a href="admin_postagem.php" style="color: #266d7b; text-decoration: none; font-weight: bold; font-size: 14px;">POSTAGENS</a></li>
            <li><a href="lives.php" style="color: #266d7b; text-decoration: none; font-weight: bold; font-size: 14px;">LIVES</a></li>
            <li><a href="logout.php" class="btn-logout">(LOGOUT)</a></li>
        </ul>
    </nav>
</header>

    <main class="main-painel">
        <div class="titulo-painel">
            <h2>Relatórios e Gestão de Igrejas</h2>
        </div>

        <div class="card-admin" style="margin-bottom: 20px;">
            <form action="relatorio.php" method="GET" style="display: flex; gap: 10px; align-items: flex-end; flex-wrap: wrap;">
                <div style="flex: 2;">
                    <label style="font-weight: bold;">Termo de Busca:</label>
                    <input type="text" name="termo" value="<?php echo htmlspecialchars($termo); ?>" placeholder="Digite aqui..." style="width: 100%; padding: 10px; border-radius: 4px; border: 1px solid #ccc;">
                </div>
                <div style="flex: 1;">
                    <label style="font-weight: bold;">Filtrar por:</label>
                    <select name="tipo" style="width: 100%; padding: 10px; border-radius: 4px; border: 1px solid #ccc;">
                        <option value="municipio" <?php echo ($tipo == 'municipio') ? 'selected' : ''; ?>>Cidade</option>
                        <option value="nome_igreja" <?php echo ($tipo == 'nome_igreja') ? 'selected' : ''; ?>>Nome da Igreja</option>
                        <option value="nome_pastor" <?php echo ($tipo == 'nome_pastor') ? 'selected' : ''; ?>>Nome do Pastor</option>
                    </select>
                </div>
                <button type="submit" class="btn-acao" style="padding: 10px 20px;">FILTRAR</button>
            </form>
        </div>

        <?php if (!empty($termo)): ?>
            <div class="card-admin">
                <h3>Resultados encontrados:</h3>
                <table class="tabela-dados">
                    <thead>
                        <tr>
                            <th>Igreja</th>
                            <th>Pastor</th>
                            <th>Cidade</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($resultados as $igreja): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($igreja['nome_igreja']); ?></td>
                                <td><?php echo htmlspecialchars($igreja['nome_pastor']); ?></td>
                                <td><?php echo htmlspecialchars($igreja['municipio']); ?></td>
                                <td>
                                    <a href="https://wa.me/<?php echo preg_replace('/[^0-9]/', '', $igreja['telefone'] ?? ''); ?>" 
                                       target="_blank" style="color: #25d366; font-weight: bold; margin-right: 15px;">WhatsApp</a>

                                    <a href="excluir_igreja.php?id=<?php echo $igreja['id']; ?>" 
                                       onclick="return confirm('Tem certeza que deseja excluir esta igreja?');" 
                                       style="color: #dc3545; font-weight: bold;">Excluir</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>

        <br>
        <a href="painel.php" class="btn-acao">Voltar para o Painel</a>
    </main>

</body>
</html>