<?php
session_start();
require_once 'config.php';

if (!isLoggedIn()) {
    header('Location: login.php');
    exit;
}

$ticket_id = (int)$_GET['id'];
$ticket = getTicketById($pdo, $ticket_id, $_SESSION['user_id']);

if (!$ticket) {
    header('Location: profile_tickets.php');
    exit;
}

markRepliesAsRead($pdo, $ticket_id, $_SESSION['user_id']);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['reply'])) {
    $message = trim($_POST['message'] ?? '');
    
    if (!empty($message)) {
        $stmt = $pdo->prepare("INSERT INTO ticket_replies (ticket_id, user_id, message, is_admin_reply) VALUES (?, ?, ?, 0)");
        $stmt->execute([$ticket_id, $_SESSION['user_id'], $message]);
        $pdo->prepare("UPDATE tickets SET updated_at = NOW() WHERE id = ?")->execute([$ticket_id]);
        header("Location: profile_ticket_view.php?id=$ticket_id");
        exit;
    }
}

$replies = getTicketReplies($pdo, $ticket_id);

$page_title = 'Заявка #' . $ticket['id'];
require_once 'header.php';
?>

<style>
    .ticket-container { max-width: 900px; margin: 0 auto; padding: 40px 20px; }
    .ticket-card { background: white; border-radius: 24px; padding: 30px; box-shadow: 0 10px 30px rgba(0,0,0,0.08); margin-bottom: 30px; }
    .ticket-header { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; margin-bottom: 20px; padding-bottom: 15px; border-bottom: 1px solid #e2e8f0; }
    .ticket-status { display: inline-block; padding: 4px 12px; border-radius: 20px; font-size: 0.75rem; font-weight: 600; }
    .ticket-status-open { background-color: #fee2e2; color: #dc2626; }
    .ticket-status-in_progress { background-color: #fef3c7; color: #d97706; }
    .ticket-status-closed { background-color: #dcfce7; color: #16a34a; }
    .message-bubble { margin-bottom: 20px; padding: 20px; border-radius: 16px; }
    .message-user { background-color: #f1f5f9; border-left: 4px solid #126cf3; }
    .message-admin { background-color: #e8f5e9; border-left: 4px solid #2e7d32; }
    .message-meta { font-size: 0.75rem; color: #64748b; margin-bottom: 10px; }
    .message-text { font-size: 0.95rem; line-height: 1.5; color: #1e293b; }
    .attachment-link { display: inline-block; margin-top: 10px; color: #126cf3; text-decoration: none; font-size: 0.85rem; }
    .reply-form { margin-top: 30px; padding-top: 20px; border-top: 1px solid #e2e8f0; }
    .reply-form textarea { width: 100%; padding: 15px; border: 1px solid #cbd5e1; border-radius: 16px; font-size: 0.95rem; margin-bottom: 15px; }
    .btn-reply { background-color: #126cf3; color: white; padding: 12px 24px; border: none; border-radius: 40px; cursor: pointer; transition: background-color 0.2s; }
    .btn-reply:hover { background-color: #0e55c4; }
    .back-link { display: inline-block; margin-bottom: 20px; color: #126cf3; text-decoration: none; }
    .ticket-closed-notice { background-color: #f1f5f9; padding: 15px; border-radius: 12px; text-align: center; color: #64748b; margin-top: 20px; }
    @media (max-width: 768px) { .ticket-card { padding: 20px; } }
</style>

<div class="ticket-container">
    <a href="profile_tickets.php" class="back-link">← Ко всем заявкам</a>
    
    <div class="ticket-card">
        <div class="ticket-header">
            <div>
                <h2><?= h($ticket['subject']) ?></h2>
                <div style="margin-top: 10px;">
                    <span class="ticket-status ticket-status-<?= $ticket['status'] ?>">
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
        
        <div class="message-bubble message-user">
            <div class="message-meta">
                Вы · <?= date('d.m.Y H:i', strtotime($ticket['created_at'])) ?>
            </div>
            <div class="message-text"><?= nl2br(h($ticket['message'])) ?></div>
            <?php if ($ticket['attachment']): ?>
                <a href="ticket_attach/<?= $ticket['attachment'] ?>" class="attachment-link" download>📎 Скачать вложение</a>
            <?php endif; ?>
        </div>
        
        <?php foreach ($replies as $reply): ?>
            <div class="message-bubble <?= $reply['is_admin_reply'] ? 'message-admin' : 'message-user' ?>">
                <div class="message-meta">
                    <?= $reply['is_admin_reply'] ? '👨‍💼 Поддержка КУМЗ' : 'Вы' ?> · <?= date('d.m.Y H:i', strtotime($reply['created_at'])) ?>
                </div>
                <div class="message-text"><?= nl2br(h($reply['message'])) ?></div>
                <?php if ($reply['attachment']): ?>
                    <a href="ticket_attach/<?= $reply['attachment'] ?>" class="attachment-link" download>📎 Скачать вложение</a>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
        
        <?php if ($ticket['status'] == 'closed'): ?>
            <div class="ticket-closed-notice">
                🔒 Эта заявка закрыта. Если у вас остались вопросы, создайте новую заявку.
            </div>
        <?php else: ?>
            <div class="reply-form">
                <h3>Ответить</h3>
                <form method="POST">
                    <textarea name="message" rows="4" placeholder="Введите ваш ответ..." required></textarea>
                    <button type="submit" name="reply" class="btn-reply">Отправить ответ</button>
                </form>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once 'footer.php'; ?>