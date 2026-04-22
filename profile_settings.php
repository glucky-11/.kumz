<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$error = '';
$success = '';

// Получаем данные пользователя
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

// Обработка изменения данных
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    $lastname = trim($_POST['lastname'] ?? '');
    $firstname = trim($_POST['firstname'] ?? '');
    $patronymic = trim($_POST['patronymic'] ?? '');
    $email = trim($_POST['email'] ?? '');
    
    if (empty($lastname) || empty($firstname) || empty($email)) {
        $error = "Фамилия, имя и email обязательны для заполнения";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Введите корректный email";
    } else {
        // Проверка, не занят ли email другим пользователем
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
        $stmt->execute([$email, $user_id]);
        if ($stmt->fetch()) {
            $error = "Этот email уже используется другим пользователем";
        } else {
            $stmt = $pdo->prepare("UPDATE users SET lastname = ?, firstname = ?, patronymic = ?, email = ? WHERE id = ?");
            if ($stmt->execute([$lastname, $firstname, $patronymic, $email, $user_id])) {
                $success = "Данные успешно обновлены";
                // Обновляем данные в сессии
                $_SESSION['fullname'] = $firstname . ' ' . $lastname;
                // Обновляем данные пользователя
                $user['lastname'] = $lastname;
                $user['firstname'] = $firstname;
                $user['patronymic'] = $patronymic;
                $user['email'] = $email;
            } else {
                $error = "Ошибка при обновлении данных";
            }
        }
    }
}

// Обработка смены пароля
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['change_password'])) {
    $old_password = $_POST['old_password'] ?? '';
    $new_password = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    
    if (empty($old_password) || empty($new_password) || empty($confirm_password)) {
        $error = "Заполните все поля пароля";
    } elseif ($new_password !== $confirm_password) {
        $error = "Новый пароль и подтверждение не совпадают";
    } elseif (strlen($new_password) < 6) {
        $error = "Новый пароль должен содержать не менее 6 символов";
    } else {
        // Проверяем старый пароль
        if (password_verify($old_password, $user['password'])) {
            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
            if ($stmt->execute([$hashed_password, $user_id])) {
                $success = "Пароль успешно изменен";
            } else {
                $error = "Ошибка при смене пароля";
            }
        } else {
            $error = "Неверный текущий пароль";
        }
    }
}

$page_title = 'Настройки профиля';
require_once 'header.php';
?>

<div class="page-header">
    <div class="container">
        <h1>Настройки профиля</h1>
    </div>
</div>

<section class="profile-settings-content">
    <div class="container">
        <div class="settings-grid">
            
            <!-- Блок: Редактирование данных -->
            <div class="settings-card">
                <h2>Личные данные</h2>
                
                <?php if ($error): ?>
                    <div class="error-msg"><?= h($error) ?></div>
                <?php endif; ?>
                
                <?php if ($success): ?>
                    <div class="success-msg"><?= h($success) ?></div>
                <?php endif; ?>
                
                <form method="POST" action="">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="lastname">Фамилия *</label>
                            <input type="text" id="lastname" name="lastname" value="<?= h($user['lastname']) ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="firstname">Имя *</label>
                            <input type="text" id="firstname" name="firstname" value="<?= h($user['firstname']) ?>" required>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="patronymic">Отчество</label>
                        <input type="text" id="patronymic" name="patronymic" value="<?= h($user['patronymic'] ?? '') ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="email">E-mail *</label>
                        <input type="email" id="email" name="email" value="<?= h($user['email']) ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Логин (изменить нельзя)</label>
                        <input type="text" value="<?= h($user['username']) ?>" disabled style="background-color: #f1f5f9;">
                    </div>
                    
                   <button type="submit" name="update_profile" class="save-btn">
    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="display:inline;vertical-align:middle;margin-right:6px;">
        <path d="M20 14.66V20a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h5.34"/>
        <polygon points="18 2 22 6 12 16 8 16 8 12 18 2"/>
    </svg>
    Сохранить изменения
</button>
                </form>
            </div>
            
            <!-- Блок: Смена пароля -->
            <div class="settings-card">
                <h2>Смена пароля</h2>
                
                <form method="POST" action="">
                    <div class="form-group">
                        <label for="old_password">Текущий пароль *</label>
                        <input type="password" id="old_password" name="old_password" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="new_password">Новый пароль *</label>
                        <input type="password" id="new_password" name="new_password" required>
                        <div class="password-hint">Минимум 6 символов</div>
                    </div>
                    
                    <div class="form-group">
                        <label for="confirm_password">Подтвердите новый пароль *</label>
                        <input type="password" id="confirm_password" name="confirm_password" required>
                    </div>
                    
                    <button type="submit" name="change_password" class="change-pwd-btn">
    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="display:inline;vertical-align:middle;margin-right:6px;">
        <rect x="3" y="11" width="18" height="11" rx="2" stroke="currentColor"/>
        <path d="M7 11V7a5 5 0 0 1 10 0v4" stroke="currentColor"/>
    </svg>
    Сменить пароль
</button>

                </form>
            </div>
            
        </div>
        
        <div class="settings-links">
            <a href="profile.php" class="back-link">
    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="display:inline;vertical-align:middle;margin-right:4px;">
        <path d="M19 12H5M12 19l-7-7 7-7"/>
    </svg>
    Вернуться в личный кабинет
</a>
        </div>
    </div>
</section>

<style>
    .profile-settings-content { padding: 50px 0; background-color: #bcbcbc; min-height: 60vh; }
    .settings-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 30px; max-width: 1000px; margin: 0 auto; }
    .settings-card { background: white; border-radius: 24px; padding: 30px; box-shadow: 0 10px 30px rgba(0,0,0,0.08); }
    .settings-card h2 { font-size: 1.5rem; font-weight: 600; color: #1e293b; margin-bottom: 25px; padding-bottom: 10px; border-bottom: 2px solid #126cf3; display: inline-block; }
    .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 0; }
    .form-group { margin-bottom: 20px; }
    .form-group label { display: block; font-weight: 600; color: #1e4663; margin-bottom: 8px; font-size: 0.85rem; }
    .form-group input { width: 100%; padding: 12px 15px; border: 1px solid #cbd5e1; border-radius: 12px; font-size: 0.95rem; }
    .form-group input:focus { outline: none; border-color: #126cf3; }
    .form-group input:disabled { background-color: #f1f5f9; color: #64748b; }
    .password-hint { font-size: 0.7rem; color: #94a3b8; margin-top: 5px; }
    .save-btn, .change-pwd-btn { background-color: #126cf3; color: white; padding: 12px 24px; border: none; border-radius: 40px; font-size: 0.9rem; font-weight: 600; cursor: pointer; transition: all 0.2s ease; width: 100%; }
    .save-btn:hover, .change-pwd-btn:hover { background-color: #0e55c4; transform: translateY(-2px); }
    .change-pwd-btn { background-color: #2e7d32; }
    .change-pwd-btn:hover { background-color: #1b5e20; }
    .error-msg { background-color: #fee; color: #c00; padding: 10px; border-radius: 8px; margin-bottom: 20px; font-size: 0.85rem; }
    .success-msg { background-color: #e8f5e9; color: #2e7d32; padding: 10px; border-radius: 8px; margin-bottom: 20px; font-size: 0.85rem; }
    .back-link { display: inline-block; margin-top: 30px; text-align: center; color: #126cf3; text-decoration: none; }
    .settings-links { text-align: center; }
    @media (max-width: 768px) { .settings-grid { grid-template-columns: 1fr; } .form-row { grid-template-columns: 1fr; gap: 0; } .settings-card { padding: 20px; } }
</style>

<?php require_once 'footer.php'; ?>