<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Мой Не Сам - Регистрация</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <div class="form-wrapper">
            <h1>Регистрация</h1>
            <form method="post" action="register.php">
                <input type="text" name="login" placeholder="Логин" required>
                <input type="password" name="pass" placeholder="Пароль" required>
                <input type="password" name="repeatpass" placeholder="Повторите пароль" required>
                <input type="text" name="fio" placeholder="ФИО" required>
                <input type="tel" name="tel" placeholder="Телефон" required>
                <input type="email" name="email" placeholder="Email" required>
                <button type="submit">Зарегистрироваться</button>
            </form>
            <p class="form-link">Есть аккаунт? <a href="login.php">Войдите!</a></p>
        </div>
    </div>
</body>
</html>
