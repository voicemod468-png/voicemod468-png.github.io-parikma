<?php
$host = "mysql:host=localhost;dbname=parikk;charset=utf8mb4";
$user = "root";
$pass = "";
$errMode = [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION];

try {
    $conn = new PDO($host, $user, $pass, $errMode);
} catch (PDOException $e) {
    die("Ошибка подключения к базе данных: " . $e->getMessage());
}
