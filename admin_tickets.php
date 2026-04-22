<?php
session_start();
require_once 'config.php';
include 'header.php';

// Простая проверка админа (в реальном проекте сделайте нормальную)
// Для начала добавим столбец is_admin в таблицу users
$is_admin = ($_SESSION['user_id'] == 2); // первый зарегистрированный пользователь — админ

if (!$is_admin) {
    die("Доступ запрещен");
}

$status_filter = $_GET['status'] ?? 'all';
$stats = getTicketsStats($pdo);
$tickets = getAllTickets($pdo, $status_filter, 100);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Управление заявками | Админ-панель</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .admin-container { max-width: 1400px; margin: 0 auto; padding: 40px 20px; }
        .stats-grid { display: flex; gap: 20px; margin-bottom: 30px; flex-wrap: wrap; }
        .stat-card { background: white; border-radius: 16px; padding: 20px; text-align: center; flex: 1; min-width: 120px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .stat-number { font-size: 2rem; font-weight: 700; color: #126cf3; }
        .stat-label { color: #64748b; font-size: 0.85rem; }
        .filter-tabs { display: flex; gap: 10px; margin-bottom: 20px; flex-wrap: wrap; }
        .filter-tab { padding: 8px 20px; border-radius: 30px; text-decoration: none; background-color: #f1f5f9; color: #1e293b; }
        .filter-tab.active { background-color: #126cf3; color: white; }
        .tickets-table { background: white; border-radius: 16px; overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 12px 15px; text-align: left; border-bottom: 1px solid #e2e8f0; }
        th { background-color: #f1f5f9; font-weight: 600; }
        .status-select { padding: 4px 8px; border-radius: 6px; border: 1px solid #cbd5e1; font-size: 0.8rem; }
        .btn-view { background-color: #126cf3; color: white; padding: 4px 12px; border-radius: 6px; text-decoration: none; font-size: 0.8rem; }
        .btn-view:hover { background-color: #0e55c4; }
    </style>
</head>
<body>
<div class="admin-container">
    <h1>Управление заявками</h1>
    
    <div class="stats-grid">
        <div class="stat-card"><div class="stat-number"><?= $stats['total'] ?></div><div class="stat-label">Всего</div></div>
        <div class="stat-card"><div class="stat-number"><?= $stats['open'] ?></div><div class="stat-label">Открытые</div></div>
        <div class="stat-card"><div class="stat-number"><?= $stats['in_progress'] ?></div><div class="stat-label">В работе</div></div>
        <div class="stat-card"><div class="stat-number"><?= $stats['closed'] ?></div><div class="stat-label">Закрытые</div></div>
    </div>
    
    <div class="filter-tabs">
        <a href="?status=all" class="filter-tab <?= $status_filter == 'all' ? 'active' : '' ?>">Все</a>
        <a href="?status=open" class="filter-tab <?= $status_filter == 'open' ? 'active' : '' ?>">Открытые</a>
        <a href="?status=in_progress" class="filter-tab <?= $status_filter == 'in_progress' ? 'active' : '' ?>">В работе</a>
        <a href="?status=closed" class="filter-tab <?= $status_filter == 'closed' ? 'active' : '' ?>">Закрытые</a>
    </div>
    
    <div class="tickets-table">
        <table>
            <thead>
                <tr><th>ID</th><th>Пользователь</th><th>Тема</th><th>Статус</th><th>Приоритет</th><th>Дата</th><th>Действия</th></tr>
            </thead>
            <tbody>
                <?php foreach ($tickets as $ticket): ?>
                <tr>
                    <td>#<?= $ticket['id'] ?></td>
                    <td><?= h($ticket['firstname']) ?> <?= h($ticket['lastname']) ?><br><small><?= h($ticket['username']) ?></small></td>
                    <td><?= h($ticket['subject']) ?></td>
                    <td>
                        <select class="status-select" data-id="<?= $ticket['id'] ?>">
                            <option value="open" <?= $ticket['status'] == 'open' ? 'selected' : '' ?>>Открыта</option>
                            <option value="in_progress" <?= $ticket['status'] == 'in_progress' ? 'selected' : '' ?>>В работе</option>
                            <option value="closed" <?= $ticket['status'] == 'closed' ? 'selected' : '' ?>>Закрыта</option>
                        </select>
                    </td>
                    <td><?= $ticket['priority'] ?></td>
                    <td><?= date('d.m.Y', strtotime($ticket['created_at'])) ?></td>
                    <td><a href="admin_ticket_view.php?id=<?= $ticket['id'] ?>" class="btn-view">Открыть</a></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
document.querySelectorAll('.status-select').forEach(select => {
    select.addEventListener('change', function() {
        const ticketId = this.dataset.id;
        const newStatus = this.value;
        fetch('admin_ticket_status.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: `id=${ticketId}&status=${newStatus}`
        }).then(response => response.json()).then(data => {
            if (data.success) location.reload();
        });
    });
});
</script>
</body>
</html>
<?php require_once 'footer.php'; ?>
<?php include 'footer.php'; ?>