<?php
// conexao padrao xampp (localhost, root, senha vazia)

$host = 'localhost';
$banco = 'torneio_infinito';
$usuario = 'root';
$senha = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$banco;charset=utf8", $usuario, $senha);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die('Deu ruim na conexao: ' . $e->getMessage());
}
