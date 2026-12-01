<?php
session_start();
require_once 'database/db.php';

if (isset($_GET['remove'])) {
    $removeId = (int)$_GET['remove'];
    if (isset($_SESSION['cart'])) {
        $_SESSION['cart'] = array_values(array_diff($_SESSION['cart'], [$removeId]));
    }
    header("Location: cart.php");
    exit();
}

// Очистка всей корзины
if (isset($_GET['clear'])) {
    unset($_SESSION['cart']);
    header("Location: cart.php");
    exit();
}

$cartIds = $_SESSION['cart'] ?? [];
$cartServices = [];
$totalPrice = 0;

if (!empty($cartIds)) {
    $placeholders = implode(',', array_fill(0, count($cartIds), '?'));
    $stmt = $conn->prepare("SELECT * FROM services WHERE id IN ($placeholders)");
    $stmt->execute($cartIds);
    $cartServices = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($cartServices as $item) {
        $totalPrice += (int)$item['price'];
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['checkout'])) {
    if (!isset($_SESSION['user'])) {
        $_SESSION['message'] = "Для оформления записи необходимо войти в аккаунт!";
        header("Location: auth.php");
        exit();
    }

    $masterName = trim($_POST['master_name'] ?? '');
    $bookingDate = trim($_POST['booking_date'] ?? '');
    $bookingTime = trim($_POST['booking_time'] ?? '');

    if ($masterName === '' || $bookingDate === '' || $bookingTime === '' || empty($cartServices)) {
        $_SESSION['message'] = "Заполните все поля для записи!";
        header("Location: cart.php");
        exit();
    }

    $insert = $conn->prepare("INSERT INTO bookings (user_id, service_title, master_name, booking_date, booking_time) VALUES (:user_id, :service_title, :master_name, :booking_date, :booking_time)");

    foreach ($cartServices as $service) {
        $insert->execute([
            ':user_id' => $_SESSION['user']['userId'],
            ':service_title' => $service['title'],
            ':master_name' => $masterName,
            ':booking_date' => $bookingDate,
            ':booking_time' => $bookingTime
        ]);
    }

    unset($_SESSION['cart']);
    $_SESSION['message'] = "Запись успешно оформлена!";
    header("Location: userPage.php");
    exit();
}

$masters = $conn->query("SELECT * FROM masters")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Корзина — Парикмахерская «Харизма»</title>
    <link rel="stylesheet" href="style/style.css">
</head>
<body>

<nav class="menu">
    <a href="index.php">Главная</a>
    <a href="services.php">Каталог услуг</a>
    <a href="masters.php">Мастера</a>
    <a href="contacts.php">Контакты</a>
    <a href="cart.php">Корзина (<?= count($cartIds) ?>)</a>
    <?php if (isset($_SESSION['user'])): ?>
        <a href="userPage.php">Личный кабинет</a>
        <a href="logout.php">Выход</a>
    <?php else: ?>
        <a href="auth.php">Вход</a>
        <a href="regPage.php">Регистрация</a>
    <?php endif; ?>
</nav>

<div class="container">
    <h2>Корзина выбранных услуг</h2>

    <?php if (isset($_SESSION['message'])): ?>
        <p class="msg"><?= htmlspecialchars($_SESSION['message']) ?></p>
        <?php unset($_SESSION['message']); endif; ?>

    <?php if (empty($cartServices)): ?>
        <div class="card">
            <p>Ваша корзина пока пуста.</p>
            <a href="services.php" class="btn">Перейти в каталог услуг</a>
        </div>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Услуга</th>
                    <th>Описание</th>
                    <th>Цена</th>
                    <th>Действие</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($cartServices as $item): ?>
                    <tr>
                        <td><?= htmlspecialchars($item['title']) ?></td>
                        <td><?= htmlspecialchars($item['description']) ?></td>
                        <td><?= (int)$item['price'] ?> руб.</td>
                        <td><a href="cart.php?remove=<?= (int)$item['id'] ?>">Удалить</a></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div class="card" style="margin-top: 15px;">
            <h3>Итого: <?= $totalPrice ?> руб.</h3>
            <a href="cart.php?clear=1">Очистить корзину</a>
        </div>

        <form action="cart.php" method="POST">
            <h3>Оформление записи</h3>

            <label>Выберите мастера</label>
            <select name="master_name" required>
                <?php foreach ($masters as $m): ?>
                    <option value="<?= htmlspecialchars($m['name']) ?>">
                        <?= htmlspecialchars($m['name']) ?> (<?= htmlspecialchars($m['specialty']) ?>)
                    </option>
                <?php endforeach; ?>
            </select>

            <label>Дата визита</label>
            <input type="date" name="booking_date" required min="<?= date('Y-m-d') ?>">

            <label>Время визита</label>
            <input type="time" name="booking_time" required min="09:00" max="21:00">

            <input type="submit" name="checkout" value="Подтвердить запись">
        </form>
    <?php endif; ?>
</div>

</body>
</html>
