<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = trim($_POST['login'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($login === '' || $password === '') {
        $_SESSION['message'] = "Заполните все поля!";
        header("Location: auth.php");
        exit();
    }

    require_once 'database/db.php';

    $stmt = $conn->prepare("SELECT * FROM users WHERE login = :login OR email = :email");
    $stmt->execute([':login' => $login, ':email' => $login]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user || !password_verify($password, $user['password'])) {
        $_SESSION['message'] = "Неверный логин или пароль";
        header("Location: auth.php");
        exit();
    }

    session_regenerate_id(true);
    $_SESSION['user'] = [
        'userId' => $user['id'],
        'userLogin' => $user['login'],
        'userEmail' => $user['email'],
        'userTel' => $user['tel'],
        'userFio' => $user['fio']
    ];

    header("Location: userPage.php");
    exit();
}

$cartCount = isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0;
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Авторизация — Парикмахерская «Харизма»</title>
    <link rel="stylesheet" href="style/style.css">
</head>
<body>

<nav class="menu">
    <a href="index.php">Главная</a>
    <a href="services.php">Каталог услуг</a>
    <a href="masters.php">Мастера</a>
    <a href="contacts.php">Контакты</a>
    <a href="cart.php">Корзина (<?= $cartCount ?>)</a>
    <a href="regPage.php">Регистрация</a>
</nav>

<div class="container">
    <?php if (isset($_SESSION['message'])): ?>
        <p class="msg"><?= htmlspecialchars($_SESSION['message']) ?></p>
        <?php unset($_SESSION['message']); endif; ?>

    <form action="auth.php" method="POST">
        <h2>Вход в систему</h2>
        <label>Логин или Email</label>
        <input type="text" required name="login" placeholder="Введите логин">

        <label>Пароль</label>
        <input type="password" required name="password" placeholder="Введите пароль">

        <input type="submit" value="Войти">
        <p>Нет аккаунта? <a href="regPage.php">Зарегистрироваться</a></p>
    </form>
</div>

</body>
</html>
