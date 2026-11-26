<?php
declare(strict_types=1);
function conexion(): PDO {
    $host = getenv('OAX_DB_HOST') ?: '127.0.0.1';
    $db = getenv('OAX_DB_NAME') ?: 'restaurante_oax';
    $user = getenv('OAX_DB_USER') ?: 'root';
    $password = getenv('OAX_DB_PASSWORD') ?: '/Aeiou12';
    return new PDO("mysql:host={$host};dbname={$db};charset=utf8mb4", $user, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
}
