<?php
require_once('db.php');
session_start();

// Проверка авторизации и прав администратора
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// Обработка изменения статуса заявки
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $order_id = (int)($_POST['order_id'] ?? 0);
    $action = $_POST['action'];
    $reason = trim($_POST['reason'] ?? '');
    
    if ($order_id > 0) {
        if ($action === 'cancel') {
            if (empty($reason)) {
                $error_message = "Укажите причину отмены.";
            } else {
                $sql = "UPDATE zaiv SET status = 'Отменено', reason = ? WHERE id = ?";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("si", $reason, $order_id);
                $stmt->execute();
                $stmt->close();
                $success_message = "Заявка отменена.";
            }
        } elseif ($action === 'complete') {
            $sql = "UPDATE zaiv SET status = 'Выполнено', reason = ? WHERE id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("si", $reason, $order_id);
            $stmt->execute();
            $stmt->close();
            $success_message = "Заявка выполнена.";
        } elseif ($action === 'inwork') {
            $sql = "UPDATE zaiv SET status = 'В работе' WHERE id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("i", $order_id);
            $stmt->execute();
            $stmt->close();
            $success_message = "Статус изменён на 'В работе'.";
        }
    }
}

// Получение всех заявок
$sql = "SELECT * FROM zaiv ORDER BY created_at DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Мой Не Сам - Панель администратора</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="header-main header-admin">
        <div class="header-content">
            <h1>Панель администратора</h1>
            <nav class="nav-menu">
                <a href="out.php" class="nav-link nav-logout">Выйти</a>
            </nav>
        </div>
    </header>
    
    <main class="main-content admin-content">
        <?php if (isset($success_message)): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($success_message); ?></div>
        <?php endif; ?>
        
        <?php if (isset($error_message)): ?>
            <div class="alert alert-error"><?php echo htmlspecialchars($error_message); ?></div>
        <?php endif; ?>
        
        <div class="orders-container">
            <h2>Все заявки</h2>
            
            <?php if ($result->num_rows > 0): ?>
                <div class="orders-list admin-orders">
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
                                    <p><strong>Клиент:</strong> <?php echo htmlspecialchars($row['user_fio']); ?></p>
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
                            
                            <?php if ($row['status'] !== 'Выполнено' && $row['status'] !== 'Отменено'): ?>
                                <div class="order-actions">
                                    <form method="post" class="action-form">
                                        <input type="hidden" name="order_id" value="<?php echo $row['id']; ?>">
                                        
                                        <?php if ($row['status'] !== 'В работе'): ?>
                                            <button type="submit" name="action" value="inwork" class="btn btn-small btn-work">В работу</button>
                                        <?php endif; ?>
                                        
                                        <button type="button" onclick="showCompleteForm(<?php echo $row['id']; ?>)" class="btn btn-small btn-complete">Выполнено</button>
                                        <button type="button" onclick="showCancelForm(<?php echo $row['id']; ?>)" class="btn btn-small btn-cancel">Отменить</button>
                                    </form>
                                    
                                    <form method="post" id="complete-form-<?php echo $row['id']; ?>" class="action-form action-form-hidden">
                                        <input type="hidden" name="order_id" value="<?php echo $row['id']; ?>">
                                        <input type="hidden" name="action" value="complete">
                                        <textarea name="reason" placeholder="Комментарий к выполнению (необязательно)"></textarea>
                                        <button type="submit" class="btn btn-small btn-complete">Подтвердить выполнение</button>
                                        <button type="button" onclick="hideForm(<?php echo $row['id']; ?>)" class="btn btn-small btn-secondary">Отмена</button>
                                    </form>
                                    
                                    <form method="post" id="cancel-form-<?php echo $row['id']; ?>" class="action-form action-form-hidden">
                                        <input type="hidden" name="order_id" value="<?php echo $row['id']; ?>">
                                        <input type="hidden" name="action" value="cancel">
                                        <textarea name="reason" placeholder="Укажите причину отмены *" required></textarea>
                                        <button type="submit" class="btn btn-small btn-cancel">Подтвердить отмену</button>
                                        <button type="button" onclick="hideForm(<?php echo $row['id']; ?>)" class="btn btn-small btn-secondary">Отмена</button>
                                    </form>
                                </div>
                            <?php endif; ?>
                            
                            <div class="order-footer">
                                <small>Создана: <?php echo date('d.m.Y H:i', strtotime($row['created_at'])); ?></small>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>
            <?php else: ?>
                <div class="no-orders">
                    <p>Пока нет заявок.</p>
                </div>
            <?php endif; ?>
        </div>
    </main>
    
    <footer class="footer">
        <p>&copy; 2024 Портал клининговых услуг «Мой Не Сам»</p>
    </footer>
    
    <script>
        function showCompleteForm(id) {
            hideAllForms(id);
            document.getElementById('complete-form-' + id).classList.remove('action-form-hidden');
        }
        
        function showCancelForm(id) {
            hideAllForms(id);
            document.getElementById('cancel-form-' + id).classList.remove('action-form-hidden');
        }
        
        function hideForm(id) {
            document.getElementById('complete-form-' + id).classList.add('action-form-hidden');
            document.getElementById('cancel-form-' + id).classList.add('action-form-hidden');
        }
        
        function hideAllForms(exceptId) {
            var forms = document.querySelectorAll('.action-form-hidden');
            forms.forEach(function(form) {
                if (!form.id.includes(exceptId)) {
                    form.classList.add('action-form-hidden');
                }
            });
        }
    </script>
</body>
</html>
<?php
$conn->close();
?>
