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
    <title>Мой Не Сам - Создать заявку</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="header-main">
        <div class="header-content">
            <h1>Мой Не Сам</h1>
            <nav class="nav-menu">
                <a href="glav.php" class="nav-link">Главная</a>
                <a href="rasmotr.php" class="nav-link">Мои заявки</a>
                <a href="out.php" class="nav-link nav-logout">Выйти</a>
            </nav>
        </div>
    </header>
    
    <main class="main-content">
        <div class="form-wrapper form-wide">
            <h2>Оставить заявку на уборку</h2>
            <form method="post" action="zaivp.php">
                <div class="form-group">
                    <label for="adress">Адрес *</label>
                    <input type="text" id="adress" name="adress" placeholder="Укажите адрес объекта" required>
                </div>
                
                <div class="form-group">
                    <label for="contact">Контактные данные *</label>
                    <input type="text" id="contact" name="contact" placeholder="Телефон или email для связи" required>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="date">Желаемая дата *</label>
                        <input type="date" id="date" name="date" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="time">Желаемое время *</label>
                        <input type="time" id="time" name="time" required>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="service">Вид услуги *</label>
                    <select id="service" name="service" required>
                        <option value="" disabled selected>Выберите услугу</option>
                        <option value="Общий клининг">Общий клининг</option>
                        <option value="Генеральная уборка">Генеральная уборка</option>
                        <option value="Послестроительная уборка">Послестроительная уборка</option>
                        <option value="Химчистка ковров и мебели">Химчистка ковров и мебели</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="pay">Способ оплаты *</label>
                    <select id="pay" name="pay" required>
                        <option value="" disabled selected>Выберите способ оплаты</option>
                        <option value="Наличные">Наличные</option>
                        <option value="Банковская карта">Банковская карта</option>
                    </select>
                </div>
                
                <div class="form-buttons">
                    <button type="submit" class="btn btn-primary">Отправить заявку</button>
                    <a href="rasmotr.php" class="btn btn-secondary">Посмотреть мои заявки</a>
                </div>
            </form>
        </div>
    </main>
    
    <footer class="footer">
        <p>&copy; 2024 Портал клининговых услуг «Мой Не Сам»</p>
    </footer>
</body>
</html>
