<?php
session_start();
require_once 'config.php';

if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['register'])) {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $lastname = trim($_POST['lastname'] ?? '');
    $firstname = trim($_POST['firstname'] ?? '');
    $patronymic = trim($_POST['patronymic'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    
    if (empty($username) || empty($email) || empty($lastname) || empty($firstname) || empty($password)) {
        $error = "Пожалуйста, заполните все обязательные поля";
    } elseif ($password !== $confirm_password) {
        $error = "Пароли не совпадают";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Введите корректный email";
    } else {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
        $stmt->execute([$username, $email]);
        
        if ($stmt->fetch()) {
            $error = "Пользователь с таким логином или email уже существует";
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (username, email, lastname, firstname, patronymic, password) VALUES (?, ?, ?, ?, ?, ?)");
            
            if ($stmt->execute([$username, $email, $lastname, $firstname, $patronymic, $hashed_password])) {
                $success = "Регистрация успешно завершена! Теперь вы можете войти.";
                $_POST = [];
            } else {
                $error = "Ошибка при регистрации. Попробуйте позже.";
            }
        }
    }
}

$page_title = 'Регистрация';
require_once 'header.php';
?>

<div class="page-header">
    <div class="container">
        <h1>Регистрация</h1>
    </div>
</div>

<section class="register-content">
    <div class="container">
        <div class="register-card">
            <h2>РЕГИСТРАЦИЯ</h2>
            
            <?php if ($error): ?>
                <div style="background:#fee; color:#c00; padding:10px; border-radius:8px; margin-bottom:20px">
                    <?= h($error) ?>
                </div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div style="background:#e8f5e9; color:#2e7d32; padding:10px; border-radius:8px; margin-bottom:20px">
                    <?= h($success) ?>
                </div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label for="username">ЛОГИН *</label>
                    <input type="text" id="username" name="username" placeholder="введите ваш логин" value="<?= h($_POST['username'] ?? '') ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="email">ЭЛ. ПОЧТА *</label>
                    <input type="email" id="email" name="email" placeholder="введите ваш email" value="<?= h($_POST['email'] ?? '') ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="lastname">ФАМИЛИЯ *</label>
                    <input type="text" id="lastname" name="lastname" placeholder="введите вашу фамилию" value="<?= h($_POST['lastname'] ?? '') ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="firstname">ИМЯ *</label>
                    <input type="text" id="firstname" name="firstname" placeholder="введите ваше имя" value="<?= h($_POST['firstname'] ?? '') ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="patronymic">ОТЧЕСТВО</label>
                    <input type="text" id="patronymic" name="patronymic" placeholder="введите ваше отчество" value="<?= h($_POST['patronymic'] ?? '') ?>">
                </div>
                
                <div class="form-group">
                    <label for="password">ПАРОЛЬ *</label>
                    <input type="password" id="password" name="password" placeholder="введите пароль" required>
                </div>
                
                <div class="form-group">
                    <label for="confirm_password">ПОВТОРИТЕ ПАРОЛЬ *</label>
                    <input type="password" id="confirm_password" name="confirm_password" placeholder="повторите пароль" required>
                </div>
                
                <button type="submit" name="register" class="register-btn">ЗАРЕГИСТРИРОВАТЬСЯ</button>
                <div class="form-links">
                    <a href="login.php" class="login-link">уже есть аккаунт? Войти</a>
                </div>
            </form>
        </div>
    </div>
</section>

<?php require_once 'footer.php'; ?>