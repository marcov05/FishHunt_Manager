<?php

const DB_CONFIG = [
    'host' => '127.0.0.1',
    'port' => '3306',
    'dbname' => 'fishhunt_manager',
    'user' => 'root',
    'password' => '',
    'charset' => 'utf8mb4',
];

function getConnection(array $config = DB_CONFIG): PDO
{
    $dsn = sprintf(
        'mysql:host=%s;port=%s;dbname=%s;charset=%s',
        $config['host'],
        $config['port'],
        $config['dbname'],
        $config['charset']
    );

    try {
        return new PDO($dsn, $config['user'], $config['password'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    } catch (PDOException $exception) {
        die('Erro ao conectar ao banco de dados: ' . htmlspecialchars($exception->getMessage()));
    }
}
