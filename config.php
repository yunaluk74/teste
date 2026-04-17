<?php
$host = 'localhost';
$db   = 'alunos_db';
$user = 'root';
$pass = ''; // Padrão do XAMPP é vazio

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    #print("Conexão ao DB $db realiada com sucesso.");
} catch (PDOException $e) {
    die("Erro na conexão: " . $e->getMessage());
}
?>

