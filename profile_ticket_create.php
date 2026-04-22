<?php
session_start();
require_once 'config.php';

if (!isLoggedIn()) {
    header('Location: login.php');
    exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');
    $priority = $_POST['priority'] ?? 'normal';
    
    if (empty($subject) || empty($message)) {
        $error = "Пожалуйста, заполните тему и текст заявки";
    } else {
        $attachment_name = null;
        if (isset($_FILES['attachment']) && $_FILES['attachment']['error'] === UPLOAD_ERR_OK) {
            $upload_dir = 'ticket_attach/';
            if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);
            
            $ext = pathinfo($_FILES['attachment']['name'], PATHINFO_EXTENSION);
            $attachment_name = time() . '_' . rand(1000, 9999) . '.' . $ext;
            $upload_path = $upload_dir . $attachment_name;
            
            if (!move_uploaded_file($_FILES['attachment']['tmp_name'], $upload_path)) {
                $error = "Ошибка при загрузке файла";
            }
        }
        
        if (empty($error)) {
            $stmt = $pdo->prepare("INSERT INTO tickets (user_id, subject, message, priority, attachment) VALUES (?, ?, ?, ?, ?)");
            if ($stmt->execute([$_SESSION['user_id'], $subject, $message, $priority, $attachment_name])) {
                header('Location: profile_tickets.php?created=1');
                exit;
            } else {
                $error = "Ошибка при создании заявки";
            }
        }
    }
}

$page_title = 'Новая заявка';
require_once 'header.php';
?>

<style>
    .create-container { max-width: 800px; margin: 0 auto; padding: 40px 20px; }
    .create-card { background: white; border-radius: 24px; padding: 30px; box-shadow: 0 10px 30px rgba(0,0,0,0.08); }
    .form-group { margin-bottom: 20px; }
    .form-group label { display: block; font-weight: 600; margin-bottom: 8px; color: #1e293b; }
    .form-group input, .form-group select, .form-group textarea { width: 100%; padding: 12px 15px; border: 1px solid #cbd5e1; border-radius: 12px; font-size: 1rem; }
    .form-group input:focus, .form-group select:focus, .form-group textarea:focus { outline: none; border-color: #126cf3; }
    .btn-submit { background-color: #126cf3; color: white; padding: 14px 28px; border: none; border-radius: 40px; font-size: 1rem; font-weight: 600; cursor: pointer; transition: background-color 0.2s; }
    .btn-submit:hover { background-color: #0e55c4; }
    .error-message { background-color: #fee; color: #c00; padding: 12px; border-radius: 8px; margin-bottom: 20px; }
    .file-hint { font-size: 0.75rem; color: #64748b; margin-top: 5px; }
</style>

<div class="create-container">
    <div class="create-card">
        <h2>Создание обращения</h2>
        <p style="color: #64748b; margin-bottom: 20px;">Опишите вашу проблему или вопрос. Мы ответим в течение 24 часов.</p>
        
        <?php if ($error): ?>
            <div class="error-message"><?= h($error) ?></div>
        <?php endif; ?>
        
        <form method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label for="subject">Тема заявки *</label>
                <input type="text" id="subject" name="subject" placeholder="Например: Вопрос по сертификатам" required>
            </div>
            
            <div class="form-group">
                <label for="priority">Приоритет *</label>
                <select id="priority" name="priority">
                    <option value="low">Низкий (обычный вопрос)</option>
                    <option value="normal" selected>Обычный (стандартный ответ)</option>
                    <option value="high">Высокий (важный вопрос)</option>
                    <option value="urgent">Срочный (критическая проблема)</option>
                </select>
            </div>
            
            <div class="form-group">
                <label for="message">Сообщение *</label>
                <textarea id="message" name="message" rows="6" placeholder="Подробно опишите ваш вопрос..." required></textarea>
            </div>
            
            <div class="form-group">
                <label for="attachment">Вложение (необязательно)</label>
                <input type="file" id="attachment" name="attachment" accept=".jpg,.png,.pdf,.doc,.docx,.xlsx">
                <div class="file-hint">Максимальный размер 10 МБ. Поддерживаются: PDF, JPG, PNG, DOC, XLS</div>
            </div>
            
            <button type="submit" class="btn-submit">📨 Отправить заявку</button>
        </form>
    </div>
</div>

<?php require_once 'footer.php'; ?>