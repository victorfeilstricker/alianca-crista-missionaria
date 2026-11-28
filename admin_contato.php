<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
if (!isset($_SESSION['admin_id'])) { header("Location: login-admin.php"); exit; }
require 'conexao.php';

// Busca as mensagens
$mensagens = $pdo->query("SELECT * FROM contatos ORDER BY data_envio DESC");
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Mensagens de Contato</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="body-admin">
    <main class="main-painel">
        <h2>Mensagens Recebidas</h2>
        <div class="card-admin">
            <table class="tabela-dados">
                <thead>
                    <tr><th>Data</th><th>Nome</th><th>E-mail</th><th>Mensagem</th></tr>
                </thead>
                <tbody>
                    <?php while ($m = $mensagens->fetch(PDO::FETCH_ASSOC)): ?>
                        
                            <tr>
                                <td><?php echo date('d/m/Y H:i', strtotime($m['data_envio'])); ?></td>
                                    <td><?php echo htmlspecialchars($m['nome']); ?></td>
                                    <td><?php echo htmlspecialchars($m['email']); ?></td>
                                    <td><?php echo htmlspecialchars($m['mensagem']); ?></td>
                                <td>
                                <?php if ($m['status'] == 'Nao Lida'): ?>
                                    <a href="marcar_lida.php?id=<?php echo $m['id']; ?>" 
                                        style="background-color: #007bff; color: white; padding: 5px 10px; border-radius: 4px; text-decoration: none; font-size: 12px;">
                                        Marcar como Lida
                                    </a>
                                <?php else: ?>
                                     <span style="color: #6c757d; font-size: 12px;">✅ Lida</span>
                                <?php endif; ?>
                                 </td>
                            </tr>

                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
        <br>
        <a href="painel.php" class="btn-acao">Voltar</a>
    </main>
</body>
</html>