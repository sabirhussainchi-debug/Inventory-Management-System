<?php
function db(): PDO {
    static $pdo;
    $host = 'sql311.infinityfree.com';
    $name = 'if0_43771945_InventoryDB';
    $user = 'if0_43771945';
    $pass = 'IntershipWeb';
    return $pdo ??= new PDO("mysql:host=$host;dbname=$name;charset=utf8mb4", $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
}
function query(string $sql, array $params = []): PDOStatement {
    $st = db()->prepare($sql);
    $st->execute($params);
    return $st;
}