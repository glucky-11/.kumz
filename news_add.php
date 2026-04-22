<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_id'] != 2) {
    die("Доступ запрещен");
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $content = trim($_POST['content'] ?? '');
    $date = $_POST['date'] ?? date('Y-m-d');
    
    if (empty($title) || empty($content)) {
        $error = "Заполните заголовок и содержание";
    } else {
        $image_name = null;
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $upload_dir = 'uploads/news/';
            if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);
            
            $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $image_name = time() . '_' . rand(1000, 9999) . '.' . $ext;
            move_uploaded_file($_FILES['image']['tmp_name'], $upload_dir . $image_name);
        }
        
        $stmt = $pdo->prepare("INSERT INTO news (title, content, date, image) VALUES (?, ?, ?, ?)");
        $stmt->execute([$title, $content, $date, $image_name]);
        header('Location: news.php?added=1');
        exit;
    }
}

$page_title = 'Добавить новость';
require_once 'header.php';
?>

<div class="page-header">
    <div class="container"><h1>Добавить новость</h1></div>
</div>

<section class="news-add-content">
    <div class="container">
        <div class="news-add-card">
            <?php if ($error): ?>
                <div class="error-msg"><?= h($error) ?></div>
            <?php endif; ?>
            
            <form method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label>Заголовок *</label>
                    <input type="text" name="title" required>
                </div>
                
                <div class="form-group">
                    <label>Дата</label>
                    <input type="date" name="date" value="<?= date('Y-m-d') ?>">
                </div>
                
                <div class="form-group">
                    <label>Фото (необязательно)</label>
                    <input type="file" name="image" accept=".jpg,.jpeg,.png,.webp">
                </div>
                
                <div class="form-group">
                    <label>Содержание *</label>
                    <textarea name="content" rows="10" required></textarea>
                </div>
                
                <button type="submit" class="submit-btn">Опубликовать</button>
                <a href="news.php" class="cancel-btn">Отмена</a>
            </form>
        </div>
    </div>
</section>

<style>
    .news-add-card { max-width: 800px; margin: 0 auto; background: white; border-radius: 24px; padding: 30px; }
    .form-group { margin-bottom: 20px; }
    .form-group label { display: block; font-weight: 600; margin-bottom: 8px; }
    .form-group input, .form-group textarea { width: 100%; padding: 12px; border: 1px solid #cbd5e1; border-radius: 12px; }
    .submit-btn { background-color: #126cf3; color: white; padding: 10px 24px; border: none; border-radius: 30px; cursor: pointer; }
    .cancel-btn { margin-left: 15px; color: #64748b; text-decoration: none; }
    .error-msg { background-color: #fee; color: #c00; padding: 10px; border-radius: 8px; margin-bottom: 20px; }
</style>

<?php require_once 'footer.php'; ?>