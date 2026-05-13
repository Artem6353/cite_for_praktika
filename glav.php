<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Мой Не Сам - Главная</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="header-main">
        <div class="header-content">
            <h1>Мой Не Сам</h1>
            <nav class="nav-menu">
                <a href="zaiv.php" class="nav-link">Оставить заявку</a>
                <a href="rasmotr.php" class="nav-link">Мои заявки</a>
                <a href="out.php" class="nav-link nav-logout">Выйти</a>
            </nav>
        </div>
    </header>
    
    <main class="main-content">
        <div class="welcome-block">
            <h2>Добро пожаловать, <?php echo htmlspecialchars($_SESSION['fio']); ?>!</h2>
            <p>Вы можете оставить заявку на уборку или просмотреть статус ваших существующих заявок.</p>
            <div class="action-buttons">
                <a href="zaiv.php" class="btn btn-primary">Создать заявку</a>
                <a href="rasmotr.php" class="btn btn-secondary">Посмотреть заявки</a>
            </div>
        </div>
    </main>
    
    <footer class="footer">
        <p>&copy; 2024 Портал клининговых услуг «Мой Не Сам»</p>
    </footer>
</body>
</html>
