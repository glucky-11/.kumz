<?php
session_start();
require_once 'config.php';

// Проверка доступа для пользователя с ID 2
if (!isset($_SESSION['user_id']) || $_SESSION['user_id'] != 2) {
    die("Доступ запрещен. Только для администратора.");
}

$ticket_id = (int)$_GET['id'];
$ticket = getTicketById($pdo, $ticket_id);

if (!$ticket) {
    die("Заявка не найдена");
}

// Получаем пользователя
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$ticket['user_id']]);
$user = $stmt->fetch();

// Обработка ответа админа
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['reply'])) {
    $message = trim($_POST['message'] ?? '');
    
    if (!empty($message)) {
        $stmt = $pdo->prepare("INSERT INTO ticket_replies (ticket_id, admin_id, message, is_admin_reply, is_read) VALUES (?, ?, ?, 1, 0)");
        $stmt->execute([$ticket_id, $_SESSION['user_id'], $message]);
        $pdo->prepare("UPDATE tickets SET updated_at = NOW() WHERE id = ?")->execute([$ticket_id]);
        header("Location: admin_ticket_view.php?id=$ticket_id");
        exit;
    }
}

$replies = getTicketReplies($pdo, $ticket_id);

$page_title = 'Заявка #' . $ticket['id'] . ' - Админ';
require_once 'header.php';
?>

<style>
    /* Только уникальные стили для страницы заявки */
    .admin-ticket-container {
        max-width: 1000px;
        margin: 0 auto;
        padding: 40px 20px;
    }
    
    .message-bubble {
        margin-bottom: 20px;
        padding: 20px;
        border-radius: 16px;
    }
    
    .message-user {
        background-color: #f1f5f9;
        border-left: 4px solid #126cf3;
    }
    
    .message-admin {
        background-color: #e8f5e9;
        border-left: 4px solid #2e7d32;
    }
    
    .message-meta {
        font-size: 0.75rem;
        color: #64748b;
        margin-bottom: 10px;
    }
    
    .message-text {
        font-size: 0.95rem;
        line-height: 1.5;
        color: #1e293b;
    }
    
    .attachment-link {
        display: inline-block;
        margin-top: 10px;
        color: #126cf3;
        text-decoration: none;
        font-size: 0.85rem;
    }
    
    .reply-form {
        margin-top: 30px;
        padding-top: 20px;
        border-top: 1px solid #e2e8f0;
    }
    
    .reply-form textarea {
        width: 100%;
        padding: 15px;
        border: 1px solid #cbd5e1;
        border-radius: 16px;
        font-size: 0.95rem;
        margin-bottom: 15px;
        font-family: inherit;
    }
    
    .btn-reply {
        background-color: #2e7d32;
        color: white;
        padding: 12px 24px;
        border: none;
        border-radius: 40px;
        cursor: pointer;
        font-weight: 600;
        transition: background-color 0.2s;
    }
    
    .btn-reply:hover {
        background-color: #1b5e20;
    }
    
    .back-link {
        display: inline-block;
        margin-bottom: 20px;
        color: #126cf3;
        text-decoration: none;
    }
    
    .status-badge {
        display: inline-block;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 600;
    }
    
    .status-open {
        background-color: #fee2e2;
        color: #dc2626;
    }
    
    .status-in_progress {
        background-color: #fef3c7;
        color: #d97706;
    }
    
    .status-closed {
        background-color: #dcfce7;
        color: #16a34a;
    }
    
    @media (max-width: 768px) {
        .message-bubble {
            padding: 15px;
        }
    }
</style>

<div class="admin-ticket-container">
    <a href="admin_tickets.php" class="back-link">← Назад к списку заявок</a>
    
    <div class="ticket-card" style="background: white; border-radius: 24px; padding: 30px; box-shadow: 0 10px 30px rgba(0,0,0,0.08); margin-bottom: 30px;">
        <div class="ticket-header" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; margin-bottom: 20px; padding-bottom: 15px; border-bottom: 1px solid #e2e8f0;">
            <div>
                <h2>Заявка #<?= $ticket['id'] ?>: <?= h($ticket['subject']) ?></h2>
                <div style="margin-top: 10px;">
                    <span class="status-badge status-<?= $ticket['status'] ?>">
                        <?= $ticket['status'] == 'open' ? 'Открыта' : ($ticket['status'] == 'in_progress' ? 'В работе' : 'Закрыта') ?>
                    </span>
                    <span style="margin-left: 10px; font-size: 0.85rem; color: #64748b;">
                        Приоритет: <?= $ticket['priority'] == 'urgent' ? 'Срочный' : ($ticket['priority'] == 'high' ? 'Высокий' : ($ticket['priority'] == 'normal' ? 'Обычный' : 'Низкий')) ?>
                    </span>
                </div>
            </div>
            <div style="font-size: 0.85rem; color: #64748b;">
                Создана: <?= date('d.m.Y H:i', strtotime($ticket['created_at'])) ?>
            </div>
        </div>
        
        <div class="user-info" style="background-color: #f1f5f9; padding: 15px; border-radius: 12px; margin-bottom: 20px;">
            <strong>Информация о пользователе:</strong>
            <p style="margin: 5px 0;"><?= h($user['firstname']) ?> <?= h($user['lastname']) ?> (<?= h($user['username']) ?>)</p>
            <p style="margin: 5px 0;">Email: <?= h($user['email']) ?></p>
        </div>
        
        <div class="message-bubble message-user">
            <div class="message-meta">
                Пользователь: <?= h($user['firstname']) ?> <?= h($user['lastname']) ?> · <?= date('d.m.Y H:i', strtotime($ticket['created_at'])) ?>
            </div>
            <div class="message-text"><?= nl2br(h($ticket['message'])) ?></div>
            <?php if ($ticket['attachment']): ?>
                <a href="ticket_attach/<?= $ticket['attachment'] ?>" class="attachment-link" download target="_blank">📎 Скачать вложение</a>
            <?php endif; ?>
        </div>
        
        <?php foreach ($replies as $reply): ?>
            <div class="message-bubble <?= $reply['is_admin_reply'] ? 'message-admin' : 'message-user' ?>">
                <div class="message-meta">
                    <?= $reply['is_admin_reply'] ? '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="display:inline;vertical-align:middle;margin-right:4px;"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg> Администратор' : 'Пользователь' ?>
                </div>
                <div class="message-text"><?= nl2br(h($reply['message'])) ?></div>
            </div>
        <?php endforeach; ?>
        
        <div class="reply-form">
            <h3>Ответить пользователю</h3>
            <form method="POST">
                <textarea name="message" rows="5" placeholder="Введите ваш ответ..." required></textarea>
                <button type="submit" name="reply" class="btn-reply"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="display:inline;vertical-align:middle;margin-right:6px;"><path d="M22 2L11 13M22 2l-7 20-4-9-9-4 20-7z"/></svg> Отправить ответ</button>
            </form>
        </div>
    </div>
</div>

<?php require_once 'footer.php'; ?>