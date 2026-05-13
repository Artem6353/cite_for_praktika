-- База данных для портала клининговых услуг "Мой Не Сам"

CREATE DATABASE IF NOT EXISTS moinesam CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE moinesam;

-- Таблица пользователей
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    login VARCHAR(50) NOT NULL UNIQUE,
    pass VARCHAR(255) NOT NULL,
    fio VARCHAR(255) NOT NULL,
    tel VARCHAR(20) NOT NULL,
    email VARCHAR(100) NOT NULL,
    role ENUM('users', 'admin') DEFAULT 'users',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Таблица заявок
CREATE TABLE IF NOT EXISTS zaiv (
    id INT AUTO_INCREMENT PRIMARY KEY,
    adress VARCHAR(500) NOT NULL,
    contact VARCHAR(255) NOT NULL,
    date DATE NOT NULL,
    time TIME NOT NULL,
    service ENUM('Общий клининг', 'Генеральная уборка', 'Послестроительная уборка', 'Химчистка ковров и мебели') NOT NULL,
    pay ENUM('Наличные', 'Банковская карта') NOT NULL,
    user_id INT NOT NULL,
    user_fio VARCHAR(255) NOT NULL,
    status ENUM('Новая заявка', 'В работе', 'Выполнено', 'Отменено') DEFAULT 'Новая заявка',
    reason TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Добавляем администратора по умолчанию (логин: adminka, пароль: password)
INSERT INTO users (login, pass, fio, tel, email, role) 
VALUES ('adminka', 'password', 'Администратор Системы', '+7 (999) 000-00-00', 'admin@moinesam.ru', 'admin');
