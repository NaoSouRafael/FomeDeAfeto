<?php
$host = 'oacxn0.h.filess.io';
$port = '3306';
$dbname = 'FomeDeAfeto_battleare';
$user = 'FomeDeAfeto_battleare';
$pass = 'd99b973a7aa8793de23bdb8376379f2940b606c0';

try {
    $pdo = new PDO("mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erro ao conectar com o banco de dados: " . $e->getMessage());
}