<?php
// config.php - файл конфигурации для всего сайта

// Настройки подключения к базе данных
define('DB_HOST', 'localhost');
define('DB_NAME', 'kumz_db');
define('DB_USER', 'root');
define('DB_PASS', '');

// Подключение к БД
try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8",
        DB_USER,
        DB_PASS,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
} catch(PDOException $e) {
    die("Ошибка подключения к базе данных: " . $e->getMessage());
}

// Функция для проверки авторизации
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Функция для получения данных пользователя
function getUserData($pdo, $user_id) {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$user_id]);
    return $stmt->fetch();
}

// Функция для безопасного вывода данных
function h($string) {
    return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}
// Получить все заявки пользователя
function getUserTickets($pdo, $user_id) {
    $stmt = $pdo->prepare("
        SELECT t.*, 
               (SELECT COUNT(*) FROM ticket_replies WHERE ticket_id = t.id AND is_admin_reply = 1 AND is_read = 0) as new_replies
        FROM tickets t 
        WHERE t.user_id = ? 
        ORDER BY t.created_at DESC
    ");
    $stmt->execute([$user_id]);
    return $stmt->fetchAll();
}

// Получить одну заявку с проверкой прав
function getTicketById($pdo, $ticket_id, $user_id = null) {
    if ($user_id) {
        $stmt = $pdo->prepare("SELECT * FROM tickets WHERE id = ? AND user_id = ?");
        $stmt->execute([$ticket_id, $user_id]);
    } else {
        $stmt = $pdo->prepare("SELECT * FROM tickets WHERE id = ?");
        $stmt->execute([$ticket_id]);
    }
    return $stmt->fetch();
}

// Получить все ответы на заявку
function getTicketReplies($pdo, $ticket_id) {
    $stmt = $pdo->prepare("SELECT * FROM ticket_replies WHERE ticket_id = ? ORDER BY created_at ASC");
    $stmt->execute([$ticket_id]);
    return $stmt->fetchAll();
}

// Отметить ответы как прочитанные
function markRepliesAsRead($pdo, $ticket_id, $user_id) {
    $stmt = $pdo->prepare("
        UPDATE ticket_replies 
        SET is_read = 1 
        WHERE ticket_id = ? AND is_admin_reply = 1 AND is_read = 0
    ");
    $stmt->execute([$ticket_id]);
}

// Получить все заявки (для админа)
function getAllTickets($pdo, $status = null, $limit = 50) {
    try {
        if ($status && $status != 'all') {
            // Используем подготовленный запрос с явным приведением limit к INT
            $sql = "SELECT t.*, u.username, u.firstname, u.lastname 
                    FROM tickets t 
                    JOIN users u ON t.user_id = u.id 
                    WHERE t.status = :status 
                    ORDER BY t.updated_at DESC 
                    LIMIT :limit";
            $stmt = $pdo->prepare($sql);
            $stmt->bindValue(':status', $status, PDO::PARAM_STR);
            $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
            $stmt->execute();
        } else {
            $sql = "SELECT t.*, u.username, u.firstname, u.lastname 
                    FROM tickets t 
                    JOIN users u ON t.user_id = u.id 
                    ORDER BY t.updated_at DESC 
                    LIMIT :limit";
            $stmt = $pdo->prepare($sql);
            $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
            $stmt->execute();
        }
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        // Логируем ошибку и возвращаем пустой массив
        error_log("SQL Error in getAllTickets: " . $e->getMessage());
        return [];
    }
}
// Подсчет заявок по статусам
function getTicketsStats($pdo) {
    $stats = [];
    $statuses = ['open', 'in_progress', 'closed'];
    foreach ($statuses as $status) {
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM tickets WHERE status = ?");
        $stmt->execute([$status]);
        $stats[$status] = $stmt->fetchColumn();
    }
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM tickets");
    $stmt->execute();
    $stats['total'] = $stmt->fetchColumn();
    return $stats;
}
?>