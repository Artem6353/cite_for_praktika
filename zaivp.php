<?php
require_once('db.php');
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$adress = trim($_POST['adress'] ?? '');
$contact = trim($_POST['contact'] ?? '');
$date = $_POST['date'] ?? '';
$time = $_POST['time'] ?? '';
$service = $_POST['service'] ?? '';
$pay = $_POST['pay'] ?? '';

// Проверка заполнения всех обязательных полей
if (empty($adress) || empty($contact) || empty($date) || empty($time) || empty($service) || empty($pay)) {
    echo '<!DOCTYPE html><html lang="ru"><head><meta charset="UTF-8"><title>Ошибка</title><link rel="stylesheet" href="style.css"></head><body><div class="container"><div class="form-wrapper"><h1>Ошибка</h1><p>Все поля обязательны для заполнения.</p><a href="zaiv.php">Вернуться назад</a></div></div></body></html>';
    exit();
}

$user_fio = $_SESSION['fio'];
$user_id = $_SESSION['user_id'];

// Вставка заявки в базу данных
$sql = "INSERT INTO zaiv (adress, contact, date, time, service, pay, user_id, user_fio, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'Новая заявка')";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ssssssis", $adress, $contact, $date, $time, $service, $pay, $user_id, $user_fio);

if ($stmt->execute()) {
    header("Location: rasmotr.php");
    exit();
} else {
    echo '<!DOCTYPE html><html lang="ru"><head><meta charset="UTF-8"><title>Ошибка</title><link rel="stylesheet" href="style.css"></head><body><div class="container"><div class="form-wrapper"><h1>Ошибка</h1><p>Произошла ошибка при создании заявки. Попробуйте позже.</p><a href="zaiv.php">Вернуться назад</a></div></div></body></html>';
}

$stmt->close();
$conn->close();
?>
