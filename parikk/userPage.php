<?php
session_start();

if (!isset($_SESSION['user'])) {
    $_SESSION['message'] = "Сначала войдите в личный кабинет!";
    header("Location: auth.php");
    exit();
}

require_once 'database/db.php';
$user = $_SESSION['user'];

// Отмена записи пользователем
if (isset($_GET['cancel'])) {
    $bookingId = (int)$_GET['cancel'];
    $del = $conn->prepare("DELETE FROM bookings WHERE id = :id AND user_id = :user_id");
    $del->execute([':id' => $bookingId, ':user_id' => $user['userId']]);
    $_SESSION['message'] = "Запись отменена.";
    header("Location: userPage.php");
    exit();
}

$stmt = $conn->prepare("SELECT * FROM bookings WHERE user_id = :user_id ORDER BY id DESC");
$stmt->execute([':user_id' => $user['userId']]);
$bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);

$cartCount = isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0;
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Личный кабинет — Парикмахерская «Харизма»</title>
    <link rel="stylesheet" href="style/style.css">
</head>
<body>

<nav class="menu">
    <a href="index.php">Главная</a>
    <a href="services.php">Каталог услуг</a>
    <a href="masters.php">Мастера</a>
    <a href="contacts.php">Контакты</a>
    <a href="cart.php">Корзина (<?= $cartCount ?>)</a>
    <a href="userPage.php">Личный кабинет</a>
    <a href="logout.php">Выход</a>
</nav>

<div class="container">
    <h2>Личный кабинет</h2>

    <?php if (isset($_SESSION['message'])): ?>
        <p class="msg"><?= htmlspecialchars($_SESSION['message']) ?></p>
        <?php unset($_SESSION['message']); endif; ?>

    <div class="card">
        <h3>Мои данные</h3>
        <p><b>ФИО:</b> <?= htmlspecialchars($user['userFio']) ?></p>
        <p><b>Логин:</b> <?= htmlspecialchars($user['userLogin']) ?></p>
        <p><b>Email:</b> <?= htmlspecialchars($user['userEmail']) ?></p>
        <p><b>Телефон:</b> <?= htmlspecialchars($user['userTel']) ?></p>
    </div>

    <h3 style="margin-top: 25px;">Мои записи</h3>
    <?php if (empty($bookings)): ?>
        <div class="card">
            <p>У вас пока нет активных записей.</p>
            <a href="services.php" class="btn">Выбрать услуги</a>
        </div>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Услуга</th>
                    <th>Мастер</th>
                    <th>Дата</th>
                    <th>Время</th>
                    <th>Статус</th>
                    <th>Действие</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($bookings as $b): ?>
                    <tr>
                        <td><?= htmlspecialchars($b['service_title']) ?></td>
                        <td><?= htmlspecialchars($b['master_name']) ?></td>
                        <td><?= htmlspecialchars($b['booking_date']) ?></td>
                        <td><?= htmlspecialchars($b['booking_time']) ?></td>
                        <td><?= htmlspecialchars($b['status']) ?></td>
                        <td><a href="userPage.php?cancel=<?= (int)$b['id'] ?>">Отменить</a></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

</body>
</html>
