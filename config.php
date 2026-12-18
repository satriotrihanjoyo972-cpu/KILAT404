<?php
$host = "localhost";
$db   = "NAMA_DATABASE";
$user = "USERNAME_DATABASE";
$pass = "PASSWORD_DATABASE";

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$db;charset=utf8mb4",
        $user,
        $pass,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
} catch (PDOException $e) {
    http_response_code(500);
    exit("Database belum terhubung.");
}
