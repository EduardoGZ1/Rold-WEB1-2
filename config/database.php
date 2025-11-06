<?php
$host = 'sql212.infinityfree.com';
$dbname = 'if0_40297372_teste';
$username = 'if0_40297372';
$password = 'g5PcYqsvM5YB';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo "Erro de conexão: " . $e->getMessage();
    die();
}
?>