<?php
// Inicia a sessão para poder acessá-la
session_start();

// Limpa todas as variáveis da sessão
session_unset();

// Destrói a sessão completamente
session_destroy();

// Redireciona de volta para a página inicial (Home)
header("Location: home.html");
exit;
?>