<?php
session_start();
require_once 'config.php';
$page_title = 'Контакты';
require_once 'header.php';

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['send_message'])) {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');
    
    if (empty($name) || empty($email) || empty($subject) || empty($message)) {
        $error = "Пожалуйста, заполните все поля";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Введите корректный email";
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO messages (name, email, subject, message) VALUES (?, ?, ?, ?)");
            $stmt->execute([$name, $email, $subject, $message]);
            $success = "Сообщение успешно отправлено!";
            $_POST = [];
        } catch(PDOException $e) {
            $error = "Ошибка при сохранении сообщения. Попробуйте позже.";
        }
    }
}
?>

<div class="page-header">
    <div class="container">
        <h1>Контакты</h1>
    </div>
</div>

<section class="contacts-content">
    <div class="container">
        
        <div class="contacts-grid">
            <div class="contact-block">
                <div class="contact-block-icon">
                    <svg class="contact-svg-icon" width="32" height="32" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <rect x="2" y="4" width="20" height="16" rx="2" stroke="currentColor" stroke-width="1.5"/>
                        <path d="M22 7L12 13L2 7" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </div>
                <h3>E-MAIL</h3>
                <a href="mailto:any@kumz.ru">any@kumz.ru</a>
            </div>
            
            <div class="contact-block">
                <div class="contact-block-icon">
                    <svg class="contact-svg-icon" width="32" height="32" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7z" stroke="currentColor" stroke-width="1.5"/>
                        <circle cx="12" cy="9" r="3" stroke="currentColor" stroke-width="1.5"/>
                    </svg>
                </div>
                <h3>АДРЕС</h3>
                <p>623405 Свердловская обл.<br>г. Каменск-Уральский,<br>ул. Заводская, 5</p>
            </div>
            
            <div class="contact-block">
                <div class="contact-block-icon">
                    <svg class="contact-svg-icon" width="32" height="32" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.362 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.574 2.81.7A2 2 0 0 1 22 16.92z" stroke="currentColor" stroke-width="1.5"/>
                    </svg>
                </div>
                <h3>ТЕЛЕФОН</h3>
                <a href="tel:+73439395300">+7 (3439) 39-53-00</a>
            </div>
        </div>
        
        <div class="contacts-persons">
            <h2>Контактные лица</h2>
            <div class="persons-grid">
                
                <div class="person-card">
                    <h3>Приёмная генерального директора</h3>
                    <a href="tel:+73439395116" class="person-phone">📞 +7 (3439) 39-51-16</a>
                    <a href="tel:+73439395018" class="person-phone">📞 +7 (3439) 39-50-18</a>
                </div>
                
                <div class="person-card">
                    <h3>Приёмная коммерческого директора</h3>
                    <a href="tel:+73439395068" class="person-phone">📞 +7 (3439) 39-50-68</a>
                </div>
                
                <div class="person-card">
                    <h3>Приёмная директора по экономике и финансам</h3>
                    <a href="tel:+73439395172" class="person-phone">📞 +7 (3439) 39-51-72</a>
                </div>
                
                <div class="person-card">
                    <h3>Дирекция по закупкам</h3>
                    <a href="tel:+73439395459" class="person-phone">📞 +7 (3439) 39-54-59</a>
                </div>
                
                <div class="person-card">
                    <h3>Начальник отдела продаж "Дистрибьюторы и металлопроизводства"</h3>
                    <a href="tel:+73439395074" class="person-phone">📞 +7 (3439) 39-50-74</a>
                </div>
                
                <div class="person-card">
                    <h3>Начальник отдела продаж "Строит. и тран., нефт. и газ. отр. пром. машин"</h3>
                    <a href="tel:+73439395070" class="person-phone">📞 +7 (3439) 39-50-70</a>
                </div>
                
                <div class="person-card">
                    <h3>Начальник отдела экспортных продаж</h3>
                    <a href="tel:+73439395376" class="person-phone">📞 +7 (3439) 39-53-76</a>
                </div>
                
                <div class="person-card">
                    <h3>Начальник бюро по социальной работе</h3>
                    <a href="tel:+73439395137" class="person-phone">📞 +7 (3439) 39-51-37</a>
                </div>
                
                <div class="person-card">
                    <h3>Пресс-служба</h3>
                    <a href="tel:+73439395073" class="person-phone">📞 +7 (3439) 39-50-73</a>
                </div>
                
            </div>
        </div>
        
       <div class="contacts-map">
    <h2>Схема проезда</h2>
    <div class="map-placeholder">
        <iframe src="https://yandex.ru/map-widget/v1/?um=constructor%3A1a2b3c4d5e6f7g8h9i0j&source=constructor&mode=search&text=623405%2C%20Свердловская%20область%2C%20г.%20Каменск-Уральский%2C%20ул.%20Заводская%2C%205&what=concept&map_layer=map&lang=ru_RU&pt=60.950000,56.416667,flag" 
                width="100%" 
                height="400" 
                frameborder="0"
                allowfullscreen="true"
                style="border: 0; border-radius: 16px;">
        </iframe>
    </div>
</div>
        
        <div class="contacts-form" id="feedback-form">
            <h2>Написать нам</h2>
            
            <?php if ($error): ?>
                <div class="error-message" style="background-color: #fee; color: #c00; padding: 10px; border-radius: 8px; margin-bottom: 20px;">
                    <?= h($error) ?>
                </div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="success-message" style="background-color: #e8f5e9; color: #2e7d32; padding: 10px; border-radius: 8px; margin-bottom: 20px;">
                    <?= h($success) ?>
                </div>
            <?php endif; ?>
            
            <form class="feedback-form" method="POST" action="">
                <div class="form-row">
                    <div class="form-group">
                        <label for="name">Ваше имя *</label>
                        <input type="text" id="name" name="name" value="<?= h($_POST['name'] ?? '') ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="email">E-mail *</label>
                        <input type="email" id="email" name="email" value="<?= h($_POST['email'] ?? '') ?>" required>
                    </div>
                </div>
                <div class="form-group">
                    <label for="subject">Тема сообщения *</label>
                    <input type="text" id="subject" name="subject" value="<?= h($_POST['subject'] ?? '') ?>" required>
                </div>
                <div class="form-group">
                    <label for="message">Сообщение *</label>
                    <textarea id="message" name="message" rows="5" required><?= h($_POST['message'] ?? '') ?></textarea>
                </div>
                <div class="form-group">
                    <button type="submit" name="send_message" class="submit-btn">Отправить сообщение</button>
                </div>
            </form>
        </div>
        
    </div>
</section>

<?php require_once 'footer.php'; ?>