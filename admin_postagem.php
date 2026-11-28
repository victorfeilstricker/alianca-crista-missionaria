<?php
require 'conexao.php';

// Busca apenas as postagens que estão pendentes
$stmt = $pdo->query("SELECT * FROM postagens WHERE status = 'pendente' ORDER BY data_postagem DESC");
$postagens_pendentes = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Aprovar Postagens</title>
    <link rel="stylesheet" href="style.css">
</head>
<body style="background-color: #f4f6f9; padding: 40px;">
    
    <h2 style="color: var(--azul-escuro); text-align: center;">Painel de Autorização de Postagens</h2>
    
    <div style="display: flex; flex-wrap: wrap; gap: 20px; justify-content: center; margin-top: 30px;">
        <?php foreach($postagens_pendentes as $post): ?>
            <div style="background: white; padding: 20px; border-radius: 10px; width: 350px; box-shadow: 0 4px 10px rgba(0,0,0,0.1);">
                <h4 style="margin: 0 0 5px 0; color: #333;"><?= htmlspecialchars($post['nome_pastor']) ?></h4>
                <p style="margin: 0 0 15px 0; color: #777; font-size: 14px;"><?= htmlspecialchars($post['nome_igreja']) ?></p>
                
                    <!-- Verifica qual é o tipo de arquivo para mostrar a tag certa -->
                    <?php if ($post['tipo'] === 'video'): ?>
                        <video controls style="width: 100%; border-radius: 8px; margin-bottom: 15px; background: #000;">
                            <source src="uploads/<?= htmlspecialchars($post['arquivo']) ?>" type="video/mp4">
                            Seu navegador não suporta vídeos.
                        </video>
                    <?php else: ?>
                        <img src="uploads/<?= htmlspecialchars($post['arquivo']) ?>" alt="Postagem" style="width: 100%; border-radius: 8px; margin-bottom: 15px; object-fit: cover;">
                    <?php endif; ?>
                
                <div style="display: flex; gap: 10px;">
                    <!-- Botão de Aprovar -->
                    <a href="moderacao.php?id=<?= $post['id'] ?>&acao=aprovar" style="flex: 1; text-align: center; background: #198754; color: white; padding: 10px; text-decoration: none; border-radius: 5px; font-weight: bold;">Aprovar</a>
                    
                    <!-- Botão de Negar -->
                    <a href="moderacao.php?id=<?= $post['id'] ?>&acao=rejeitar" style="flex: 1; text-align: center; background: #dc3545; color: white; padding: 10px; text-decoration: none; border-radius: 5px; font-weight: bold;">Negar</a>
                </div>
            </div>
        <?php endforeach; ?>
        
        <?php if(empty($postagens_pendentes)): ?>
            <p style="text-align: center; color: #666;">Não há postagens pendentes de aprovação no momento.</p>
        <?php endif; ?>
    </div>
</body>
</html>