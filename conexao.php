<?php
$host = 'localhost';
$db   = 'rede_crista_rs'; // Coloque o nome do seu banco local aqui, caso seja diferente
$user = 'root';           // O usuário padrão do XAMPP é sempre root
$pass = '';               // A senha padrão do XAMPP é sempre vazia
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";

try {
     $pdo = new PDO($dsn, $user, $pass);
} catch (\PDOException $e) {
     throw new \PDOException($e->getMessage(), (int)$e->getCode());
}
?>