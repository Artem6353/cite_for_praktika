<?php
require_once('db.php');
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_fio = $_SESSION['fio'];
$user_id = $_SESSION['user_id'];

// Получение заявок пользователя
$sql = "SELECT * FROM zaiv WHERE user_id = ? ORDER BY created_at DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Мой Не Сам - Мои заявки</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="header-main">
        <div class="header-content">
            <h1>Мой Не Сам</h1>
            <nav class="nav-menu">
                <a href="glav.php" class="nav-link">Главная</a>
                <a href="zaiv.php" class="nav-link">Оставить заявку</a>
                <a href="out.php" class="nav-link nav-logout">Выйти</a>
            </nav>
        </div>
    </header>
    
    <main class="main-content">
        <div class="orders-container">
            <h2>Мои заявки</h2>
            
            <?php if ($result->num_rows > 0): ?>
                <div class="orders-list">
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <div class="order-card <?php echo 'status-' . mb_strtolower(str_replace(' ', '-', $row['status'])); ?>">
                            <div class="order-header">
                                <span class="order-id">Заявка #<?php echo $row['id']; ?></span>
                                <span class="order-status status-<?php echo mb_strtolower(str_replace(' ', '-', $row['status'])); ?>">
                                    <?php echo htmlspecialchars($row['status']); ?>
                                </span>
                            </div>
                            <div class="order-body">
                                <div class="order-info">
                                    <p><strong>Адрес:</strong> <?php echo htmlspecialchars($row['adress']); ?></p>
                                    <p><strong>Контакты:</strong> <?php echo htmlspecialchars($row['contact']); ?></p>
                                    <p><strong>Дата и время:</strong> <?php echo date('d.m.Y', strtotime($row['date'])); ?> в <?php echo date('H:i', strtotime($row['time'])); ?></p>
                                    <p><strong>Услуга:</strong> <?php echo htmlspecialchars($row['service']); ?></p>
                                    <p><strong>Оплата:</strong> <?php echo htmlspecialchars($row['pay']); ?></p>
                                </div>
                                <?php if (!empty($row['reason'])): ?>
                                    <div class="order-reason">
                                        <p><strong><?php echo $row['status'] === 'Отменено' ? 'Причина отмены:' : 'Комментарий:' ?></strong></p>
                                        <p><?php echo nl2br(htmlspecialchars($row['reason'])); ?></p>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div class="order-footer">
                                <small>Создана: <?php echo date('d.m.Y H:i', strtotime($row['created_at'])); ?></small>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>
            <?php else: ?>
                <div class="no-orders">
                    <p>У вас пока нет заявок.</p>
                    <a href="zaiv.php" class="btn btn-primary">Создать первую заявку</a>
                </div>
            <?php endif; ?>
        </div>
    </main>
    
    <footer class="footer">
        <p>&copy; 2024 Портал клининговых услуг «Мой Не Сам»</p>
    </footer>
</body>
</html>
<?php
$stmt->close();
$conn->close();
?>
