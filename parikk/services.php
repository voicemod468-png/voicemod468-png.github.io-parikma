<?php
session_start();
require_once 'database/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['service_id'])) {
    $serviceId = (int)$_POST['service_id'];
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }
    if (!in_array($serviceId, $_SESSION['cart'])) {
        $_SESSION['cart'][] = $serviceId;
        $_SESSION['message'] = "Услуга добавлена в корзину!";
    } else {
        $_SESSION['message'] = "Эта услуга уже есть в корзине.";
    }
    header("Location: services.php");
    exit();
}

$services = $conn->query("SELECT * FROM services")->fetchAll(PDO::FETCH_ASSOC);
$cartCount = isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0;
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Каталог услуг — Парикмахерская «Харизма»</title>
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
    <h2>Каталог услуг</h2>

    <?php if (isset($_SESSION['message'])): ?>
        <p class="msg"><?= htmlspecialchars($_SESSION['message']) ?></p>
        <?php unset($_SESSION['message']); endif; ?>

    <div class="cards">
        <?php foreach ($services as $s): ?>
            <div class="card">
                <h3><?= htmlspecialchars($s['title']) ?></h3>
                <p><?= htmlspecialchars($s['description']) ?></p>
                <p><b>Цена: <?= (int)$s['price'] ?> руб.</b></p>
                <form action="services.php" method="POST" style="margin: 0; padding: 0; border: none;">
                    <input type="hidden" name="service_id" value="<?= (int)$s['id'] ?>">
                    <input type="submit" value="В корзину">
                </form>
            </div>
        <?php endforeach; ?>
    </div>
</div>

</body>
</html>
