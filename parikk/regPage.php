<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = trim($_POST['login'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $repPassword = $_POST['repPassword'] ?? '';
    $email = trim($_POST['email'] ?? '');
    $tel = trim($_POST['tel'] ?? '');
    $fio = trim($_POST['fio'] ?? '');

    if ($login === '' || $password === '' || $repPassword === '' || $email === '' || $tel === '' || $fio === '') {
        $_SESSION['message'] = "Заполните все поля!";
        header("Location: regPage.php");
        exit();
    }

    if ($password !== $repPassword) {
        $_SESSION['message'] = "Введенные пароли не совпадают!";
        header("Location: regPage.php");
        exit();
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['message'] = "Некорректный email";
        header("Location: regPage.php");
        exit();
    }

    require_once 'database/db.php';

    $check = $conn->prepare("SELECT EXISTS(SELECT 1 FROM users WHERE login = :login) AS login_err, EXISTS(SELECT 1 FROM users WHERE email = :email) AS email_err");
    $check->execute([':login' => $login, ':email' => $email]);
    $res = $check->fetch(PDO::FETCH_ASSOC);

    $errors = [];
    if ($res['login_err']) $errors[] = 'Логин занят';
    if ($res['email_err']) $errors[] = 'Email занят';

    if (!empty($errors)) {
        $_SESSION['message'] = implode('. ', $errors) . '!';
        header("Location: regPage.php");
        exit();
    }

    $stmt = $conn->prepare("INSERT INTO users (login, password, email, tel, fio) VALUES (:login, :password, :email, :tel, :fio)");
    $stmt->execute([
        ':login' => $login,
        ':password' => password_hash($password, PASSWORD_DEFAULT),
        ':email' => $email,
        ':tel' => $tel,
        ':fio' => $fio
    ]);

    $_SESSION['message'] = "Успешная регистрация! Теперь войдите в аккаунт.";
    header("Location: auth.php");
    exit();
}

$cartCount = isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0;
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Регистрация — Парикмахерская «Харизма»</title>
    <link rel="stylesheet" href="style/style.css">
</head>
<body>

<nav class="menu">
    <a href="index.php">Главная</a>
    <a href="services.php">Каталог услуг</a>
    <a href="masters.php">Мастера</a>
    <a href="contacts.php">Контакты</a>
    <a href="cart.php">Корзина (<?= $cartCount ?>)</a>
    <a href="auth.php">Вход</a>
</nav>

<div class="container">
    <?php if (isset($_SESSION['message'])): ?>
        <p class="msg"><?= htmlspecialchars($_SESSION['message']) ?></p>
        <?php unset($_SESSION['message']); endif; ?>

    <form action="regPage.php" method="POST">
        <h2>Регистрация</h2>

        <label>Логин</label>
        <input type="text" required name="login" placeholder="Введите логин">

        <label>Пароль</label>
        <input type="password" required name="password" placeholder="Введите пароль">

        <label>Повторите пароль</label>
        <input type="password" required name="repPassword" placeholder="Повторите пароль">

        <label>Email</label>
        <input type="email" required name="email" placeholder="Введите Email">

        <label>Телефон</label>
        <input type="tel" required name="tel" placeholder="Введите телефон">

        <label>ФИО</label>
        <input type="text" required name="fio" placeholder="Введите ФИО">

        <input type="submit" value="Зарегистрироваться">
        <p>Уже есть аккаунт? <a href="auth.php">Войти</a></p>
    </form>
</div>

</body>
</html>
