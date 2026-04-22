<?php
session_start();
require_once 'config.php';

if (!isLoggedIn()) {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$tickets = getUserTickets($pdo, $user_id);

$page_title = 'Мои заявки';
require_once 'header.php';
?>

<style>
    .tickets-container { max-width: 1200px; margin: 0 auto; padding: 40px 20px; }
    .tickets-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; flex-wrap: wrap; gap: 15px; }
    .btn-create { background-color: #126cf3; color: white; padding: 12px 24px; border-radius: 8px; text-decoration: none; font-weight: 600; transition: background-color 0.2s; }
    .btn-create:hover { background-color: #0e55c4; }
    .tickets-table { width: 100%; background: white; border-radius: 16px; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
    .tickets-table table { width: 100%; border-collapse: collapse; }
    .tickets-table th, .tickets-table td { padding: 15px 20px; text-align: left; border-bottom: 1px solid #e2e8f0; }
    .tickets-table th { background-color: #f1f5f9; font-weight: 600; color: #1e293b; }
    .tickets-table tr:hover { background-color: #f8fafc; }
    .status { display: inline-block; padding: 4px 12px; border-radius: 20px; font-size: 0.75rem; font-weight: 600; }
    .status-open { background-color: #fee2e2; color: #dc2626; }
    .status-in_progress { background-color: #fef3c7; color: #d97706; }
    .status-closed { background-color: #dcfce7; color: #16a34a; }
    .priority { font-size: 0.75rem; font-weight: 600; }
    .priority-high { color: #dc2626; }
    .priority-urgent { color: #b91c1c; font-weight: 700; }
    .priority-normal { color: #6b7280; }
    .priority-low { color: #10b981; }
    .new-badge { background-color: #ef4444; color: white; border-radius: 20px; padding: 2px 8px; font-size: 0.7rem; margin-left: 8px; }
    .no-tickets { text-align: center; padding: 60px; color: #64748b; }
    @media (max-width: 768px) {
        .tickets-table th, .tickets-table td { padding: 10px; font-size: 0.85rem; }
        .tickets-table th:nth-child(4), .tickets-table td:nth-child(4) { display: none; }
    }
</style>

<!-- ОСНОВНОЙ КОНТЕНТ -->
<div class="tickets-container">
    <div class="tickets-header">
        <h2>Все обращения в поддержку</h2>
        <a href="profile_ticket_create.php" class="btn-create">➕ Создать новую заявку</a>
    </div>
    
    <div class="tickets-table">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Тема</th>
                    <th>Статус</th>
                    <th>Приоритет</th>
                    <th>Дата</th>
                    <th>Действия</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($tickets) > 0): ?>
                    <?php foreach ($tickets as $ticket): ?>
                        <tr>
                            <td>#<?= $ticket['id'] ?></td>
                            <td>
                                <?= h($ticket['subject']) ?>
                                <?php if ($ticket['new_replies'] > 0): ?>
                                    <span class="new-badge">новых: <?= $ticket['new_replies'] ?></span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="status status-<?= $ticket['status'] ?>">
                                    <?= $ticket['status'] == 'open' ? 'Открыта' : ($ticket['status'] == 'in_progress' ? 'В работе' : 'Закрыта') ?>
                                </span>
                            </td>
                            <td>
                                <span class="priority priority-<?= $ticket['priority'] ?>">
                                    <?= $ticket['priority'] == 'urgent' ? '🔥 Срочно' : ($ticket['priority'] == 'high' ? 'Высокий' : ($ticket['priority'] == 'normal' ? 'Обычный' : 'Низкий')) ?>
                                </span>
                            </td>
                            <td><?= date('d.m.Y H:i', strtotime($ticket['created_at'])) ?></td>
                            <td><a href="profile_ticket_view.php?id=<?= $ticket['id'] ?>" style="color:#126cf3;">Открыть →</a></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="6" class="no-tickets">У вас пока нет ни одной заявки. Создайте первую!</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once 'footer.php'; ?>