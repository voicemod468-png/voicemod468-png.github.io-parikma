<?php 
session_start(); 
$cartCount = isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0;
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Контакты — Парикмахерская «Харизма»</title>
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
    <h2>О салоне и контакты</h2>
    <div class="card">
        <p><b>Адрес:</b> г. Москва, ул. Пушкина, д. 52</p>
        <p><b>Телефон:</b> +7 (900) 111-11-11</p>
        <p><b>График работы:</b> Ежедневно с 09:00 до 21:00</p>
        <p><b>Email:</b> info@parik-style.ru</p>
    </div>
</div>

</body>
</html>
