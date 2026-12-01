<?php 
session_start(); 
$cartCount = isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0;
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Парикмахерская «Харизма» — Главная</title>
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
        <a href="userPage.php">Личный кабинет (<?= htmlspecialchars($_SESSION['user']['userLogin']) ?>)</a>
        <a href="logout.php">Выход</a>
    <?php else: ?>
        <a href="auth.php">Вход</a>
        <a href="regPage.php">Регистрация</a>
    <?php endif; ?>
</nav>

<div class="container">
    <div class="banner">
        <h1>Парикмахерская «Харизма»</h1>
        <p>Современные мужские и женские стрижки, сложное окрашивание и уход за бородой.</p>
        <a href="services.php" class="btn">Выбрать услуги</a>
    </div>

    <h2>Почему выбирают нас</h2>
    <div class="cards">
        <div class="card">
            <h3>Опытные мастера</h3>
            <p>Наши стилисты и барберы регулярно проходят обучение и следят за трендами.</p>
        </div>
        <div class="card">
            <h3>Стерильность и уход</h3>
            <p>Используем профессиональную косметику и строго соблюдаем нормы дезинфекции.</p>
        </div>
        <div class="card">
            <h3>Удобная запись</h3>
            <p>Выберите услуги в корзину, укажите мастера и удобное время для визита.</p>
        </div>
    </div>
</div>

</body>
</html>
