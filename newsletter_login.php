<?php
require 'conexao.php';
$sql = "SELECT * FROM newsletter WHERE publico_alvo IN ('todos', 'igreja') ORDER BY data_publicacao DESC";
$stmt = $pdo->prepare($sql);
$noticias = $pdo->query($sql);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Newsletter - Rede Cristã</title>
    <link rel="stylesheet" href="style.css">

</head>
<body>
    <!-- CABEÇALHO INSERIDO AQUI -->
    <header>
        <div class="logo">
            <img src="img/logo.png" alt="Logo Rede Cristã">
        </div>
        <nav>
            <ul>
          <!-- CABEÇALHO COMPLETO -->
    <header style="display: flex; justify-content: space-between; align-items: center; padding: 15px 40px; width: 100%; box-sizing: border-box;">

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
            <a href="painel_igreja.php" style="color: #ffffff; text-decoration: none; font-weight: bold; font-size: 14px;">MEU PAINEL</a>
            <a href="newsletter_login.php" style="color: #ffffff; text-decoration: none; font-weight: bold; font-size: 14px;">NEWSLETTER</a>
            <a href="logout.php" style="color: #ff4d4d; text-decoration: none; font-weight: bold; font-size: 14px;">SAIR</a>
        </div>
    </div>
            </ul>
        </nav>
    </header>

       
    <!-- CONTEÚDO PRINCIPAL DA NEWSLETTER -->
    <main style="padding: 40px 50px; background-color: #f4f6f9; min-height: 80vh;">
        <h1 style="color: var(--verde-escuro); margin-bottom: 10px;">Boletins Informativos</h1>
        <hr style="margin-bottom: 30px; border: 1px solid var(--cinza-claro);">
        
        <?php while ($n = $noticias->fetch(PDO::FETCH_ASSOC)): ?>
            <div class="card-admin" style="margin-bottom: 20px; padding: 25px;">
                <h2 style="color: var(--verde-escuro); margin-bottom: 5px;"><?php echo htmlspecialchars($n['titulo']); ?></h2>
                <small style="color: #666; font-weight: bold;">Publicado em: <?php echo date('d/m/Y', strtotime($n['data_publicacao'])); ?></small>
                <p style="margin-top: 15px; line-height: 1.6; color: #444;"><?php echo nl2br(htmlspecialchars($n['conteudo'])); ?></p>
            </div>
        <?php endwhile; ?>
    </main>

</body>
</html>