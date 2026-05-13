<?php
require_once('db.php');
session_start();

$login = trim($_POST['login'] ?? '');
$pass = $_POST['pass'] ?? '';
$repeatpass = $_POST['repeatpass'] ?? '';
$fio = trim($_POST['fio'] ?? '');
$tel = trim($_POST['tel'] ?? '');
$email = trim($_POST['email'] ?? '');

// Проверка заполнения всех полей
if (empty($login) || empty($pass) || empty($repeatpass) || empty($fio) || empty($tel) || empty($email)) {
    echo '<!DOCTYPE html><html lang="ru"><head><meta charset="UTF-8"><title>Ошибка</title><link rel="stylesheet" href="style.css"></head><body><div class="container"><div class="form-wrapper"><h1>Ошибка</h1><p>Все поля обязательны для заполнения.</p><a href="index.php">Вернуться назад</a></div></div></body></html>';
    exit();
}

// Проверка совпадения паролей
if ($pass !== $repeatpass) {
    echo '<!DOCTYPE html><html lang="ru"><head><meta charset="UTF-8"><title>Ошибка</title><link rel="stylesheet" href="style.css"></head><body><div class="container"><div class="form-wrapper"><h1>Ошибка</h1><p>Пароли не совпадают.</p><a href="index.php">Вернуться назад</a></div></div></body></html>';
    exit();
}

// Проверка занятости логина
$sql = "SELECT 1 FROM users WHERE login = ? LIMIT 1";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $login);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    echo '<!DOCTYPE html><html lang="ru"><head><meta charset="UTF-8"><title>Ошибка</title><link rel="stylesheet" href="style.css"></head><body><div class="container"><div class="form-wrapper"><h1>Ошибка</h1><p>Логин уже занят. Выберите другой.</p><a href="index.php">Вернуться назад</a></div></div></body></html>';
    $stmt->close();
    exit();
}
$stmt->close();

// Хеширование пароля
$hashed_pass = password_hash($pass, PASSWORD_DEFAULT);

// Вставка пользователя в базу данных
$sql = "INSERT INTO users (login, pass, fio, tel, email, role) VALUES (?, ?, ?, ?, ?, 'users')";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sssss", $login, $hashed_pass, $fio, $tel, $email);

if ($stmt->execute()) {
    $_SESSION['user_id'] = $conn->insert_id;
    $_SESSION['login'] = $login;
    $_SESSION['fio'] = $fio;
    $_SESSION['role'] = 'users';
    header("Location: glav.php");
    exit();
} else {
    echo '<!DOCTYPE html><html lang="ru"><head><meta charset="UTF-8"><title>Ошибка</title><link rel="stylesheet" href="style.css"></head><body><div class="container"><div class="form-wrapper"><h1>Ошибка</h1><p>Произошла ошибка при регистрации. Попробуйте позже.</p><a href="index.php">Вернуться назад</a></div></div></body></html>';
}
$stmt->close();
$conn->close();
?>
