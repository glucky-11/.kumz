<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();

if (!$user) {
    session_destroy();
    header('Location: login.php');
    exit;
}

$page_title = 'Личный кабинет';
require_once 'header.php';
?>

<div class="page-header">
    <div class="container">
        <h1>Личный кабинет</h1>
    </div>
</div>

<section class="profile-content" style="flex:1; padding:50px 0; background-color:#bcbcbc;">
    <div class="container">
        <div class="profile-card" style="max-width:600px; margin:0 auto; background-color:#fff; border-radius:24px; padding:40px; box-shadow:0 10px 30px rgba(0,0,0,0.08); border:1px solid #e2e8f0;">
            <h2 style="font-size:1.6rem; font-weight:600; color:#1e293b; margin-bottom:25px; padding-bottom:12px; border-bottom:3px solid #126cf3; display:inline-block;">Добро пожаловать, <?= h($user['firstname']) ?> <?= h($user['lastname']) ?>!</h2>
            
            <div class="profile-info" style="margin-top:25px;">
                <div class="info-row" style="display:flex; padding:12px 0; border-bottom:1px solid #e2e8f0;">
                    <div class="info-label" style="width:150px; font-weight:600; color:#1e4663;">Логин:</div>
                    <div class="info-value" style="flex:1; color:#334155;"><?= h($user['username']) ?></div>
                </div>
                <div class="info-row" style="display:flex; padding:12px 0; border-bottom:1px solid #e2e8f0;">
                    <div class="info-label" style="width:150px; font-weight:600; color:#1e4663;">Email:</div>
                    <div class="info-value" style="flex:1; color:#334155;"><?= h($user['email']) ?></div>
                </div>
                <div class="info-row" style="display:flex; padding:12px 0; border-bottom:1px solid #e2e8f0;">
                    <div class="info-label" style="width:150px; font-weight:600; color:#1e4663;">Фамилия:</div>
                    <div class="info-value" style="flex:1; color:#334155;"><?= h($user['lastname']) ?></div>
                </div>
                <div class="info-row" style="display:flex; padding:12px 0; border-bottom:1px solid #e2e8f0;">
                    <div class="info-label" style="width:150px; font-weight:600; color:#1e4663;">Имя:</div>
                    <div class="info-value" style="flex:1; color:#334155;"><?= h($user['firstname']) ?></div>
                </div>
                <div class="info-row" style="display:flex; padding:12px 0; border-bottom:1px solid #e2e8f0;">
                    <div class="info-label" style="width:150px; font-weight:600; color:#1e4663;">Отчество:</div>
                    <div class="info-value" style="flex:1; color:#334155;"><?= h($user['patronymic'] ?? '—') ?></div>
                </div>
                <div class="info-row" style="display:flex; padding:12px 0;">
                    <div class="info-label" style="width:150px; font-weight:600; color:#1e4663;">Дата регистрации:</div>
                    <div class="info-value" style="flex:1; color:#334155;"><?= date('d.m.Y', strtotime($user['created_at'])) ?></div>
                </div>
            </div>
             <div class="profile-actions" style="margin-top: 30px; text-align: center;">
                <a href="profile_tickets.php" class="profile-link"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="display:inline;vertical-align:middle;margin-right:6px;"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="M22 7L12 13L2 7"/></svg> Мои заявки</a>
<a href="profile_settings.php" class="profile-link" style="background-color: #64748b;">
    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="display:inline;vertical-align:middle;margin-right:6px;">
        <circle cx="12" cy="12" r="3"/>
        <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"/>
    </svg>
    Настройки профиля
</a>
    <?php if ($_SESSION['user_id'] == 2): // Если вы админ (id=2) ?>
        <a href="admin_tickets.php" class="profile-link" style="background-color:#000000;"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="1.5" style="display:inline;vertical-align:middle;margin-right:6px;"><path d="M12 2L15 7H21L18 12L21 17H15L12 22L9 17H3L6 12L3 7H9L12 2Z"/><circle cx="12" cy="12" r="2"/></svg> Админ-панель</a>
    <?php endif; ?>
    
    <a href="logout.php" class="profile-link logout" style="background-color:#000000;"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="1.5" style="display:inline;vertical-align:middle;margin-right:6px;"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><path d="M16 17L21 12L16 7"/><path d="M21 12H9"/></svg> Выйти</a>
</div>
            </div>
        </div>
    </div>
</section>

<?php require_once 'footer.php'; ?>