<?php
session_start();
require_once 'config.php';

if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = trim($_POST['user_login'] ?? '');
    $password = $_POST['user_password'] ?? '';
    
    if (!empty($login) && !empty($password)) {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? OR email = ?");
        $stmt->execute([$login, $login]);
        $user = $stmt->fetch();
        
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['fullname'] = $user['firstname'] . ' ' . $user['lastname'];
            header('Location: index.php');
            exit;
        } else {
            $error = "Неверный логин или пароль";
        }
    } else {
        $error = "Заполните все поля";
    }
}

$page_title = 'Вход';
require_once 'header.php';
?>

<div class="page-header">
    <div class="container">
        <h1>Вход в личный кабинет</h1>
    </div>
</div>

<section class="login-content">
    <div class="container">
        <div class="login-card">
            <h2>ВХОД</h2>
            
            <?php if ($error): ?>
                <div style="background:#fee; color:#c00; padding:10px; border-radius:8px; margin-bottom:20px">
                    <?= h($error) ?>
                </div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label>ЛОГИН или E-MAIL</label>
                    <input type="text" name="user_login" placeholder="введите ваш логин или email" required>
                </div>
                
                <div class="form-group">
                    <label>ПАРОЛЬ</label>
                    <input type="password" name="user_password" placeholder="введите ваш пароль" required>
                </div>
                
                <div class="form-links">
                    <a href="register.php">зарегистрироваться</a>
                </div>
                
                <button type="submit" class="login-btn">ВОЙТИ</button>
            </form>
        </div>
    </div>
</section>

<?php require_once 'footer.php'; ?>