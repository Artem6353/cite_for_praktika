<?php
require_once('db.php');
session_start();

$login = trim($_POST['login'] ?? '');
$pass = $_POST['pass'] ?? '';

if (empty($login) || empty($pass)) {
    echo '<!DOCTYPE html><html lang="ru"><head><meta charset="UTF-8"><title>Ошибка</title><link rel="stylesheet" href="style.css"></head><body><div class="container"><div class="form-wrapper"><h1>Ошибка</h1><p>Введите логин и пароль.</p><a href="login.php">Вернуться назад</a></div></div></body></html>';
    exit();
}

// Поиск пользователя по логину
$sql = "SELECT * FROM users WHERE login = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $login);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();
    
    // Проверка пароля
    if (password_verify($pass, $user['pass'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['login'] = $user['login'];
        $_SESSION['fio'] = $user['fio'];
        $_SESSION['role'] = $user['role'];
        
        if ($user['role'] === 'admin') {
            header("Location: admin.php");
        } else {
            header("Location: glav.php");
        }
        exit();
    } else {
        echo '<!DOCTYPE html><html lang="ru"><head><meta charset="UTF-8"><title>Ошибка</title><link rel="stylesheet" href="style.css"></head><body><div class="container"><div class="form-wrapper"><h1>Ошибка</h1><p>Неверный логин или пароль.</p><a href="login.php">Вернуться назад</a></div></div></body></html>';
    }
} else {
    echo '<!DOCTYPE html><html lang="ru"><head><meta charset="UTF-8"><title>Ошибка</title><link rel="stylesheet" href="style.css"></head><body><div class="container"><div class="form-wrapper"><h1>Ошибка</h1><p>Неверный логин или пароль.</p><a href="login.php">Вернуться назад</a></div></div></body></html>';
}

$stmt->close();
$conn->close();
?>
