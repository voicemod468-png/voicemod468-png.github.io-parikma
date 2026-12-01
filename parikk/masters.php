<?php
session_start();
require_once 'database/db.php';
$masters = $conn->query("SELECT * FROM masters")->fetchAll(PDO::FETCH_ASSOC);
$cartCount = isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0;
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Наши мастера — Парикмахерская «Харизма»</title>
    <link rel="stylesheet" href="style/style.css">
</head>
<body>

<nav class="menu">
    <a href="index.php">Главная</a>
    <a href="services.php">Каталог услуг</a>
    <a href="masters.php">Мастера</a>
    <a href="contacts.php">Контакты</a>
    <a href="cart.php">Корзина (<?= $cartCount ?>)</a>
    <?php if (isset($_SESSION['user'])): ?>
        <a href="userPage.php">Личный кабинет</a>
        <a href="logout.php">Выход</a>
    <?php else: ?>
        <a href="auth.php">Вход</a>
        <a href="regPage.php">Регистрация</a>
    <?php endif; ?>
</nav>

<div class="container">
    <h2>Наши мастера</h2>
    <div class="cards">
        <?php foreach ($masters as $m): ?>
            <div class="card">
                <h3><?= htmlspecialchars($m['name']) ?></h3>
                <p><?= htmlspecialchars($m['specialty']) ?></p>
                <a href="services.php" class="btn">Выбрать услугу</a>
            </div>
        <?php endforeach; ?>
    </div>
</div>

</body>
</html>
