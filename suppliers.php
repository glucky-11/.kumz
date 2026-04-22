<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$page_title = 'Поставщикам';
require_once 'header.php';

// Обработка анкеты поставщика
$anketa_success = '';
$anketa_error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_anketa'])) {
    $company_name = trim($_POST['company_name'] ?? '');
    $inn = trim($_POST['inn'] ?? '');
    $ogrn = trim($_POST['ogrn'] ?? '');
    $contact_person = trim($_POST['contact_person'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $product_types = trim($_POST['product_types'] ?? '');
    
    if (empty($company_name) || empty($inn) || empty($ogrn) || empty($contact_person) || empty($phone) || empty($email) || empty($product_types)) {
        $anketa_error = "Заполните все поля";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $anketa_error = "Введите корректный email";
    } else {
        try {
            $pdo->exec("CREATE TABLE IF NOT EXISTS supplier_requests (
                id INT AUTO_INCREMENT PRIMARY KEY,
                user_id INT NOT NULL,
                company_name VARCHAR(200) NOT NULL,
                inn VARCHAR(20) NOT NULL,
                ogrn VARCHAR(20) NOT NULL,
                contact_person VARCHAR(100) NOT NULL,
                phone VARCHAR(50) NOT NULL,
                email VARCHAR(100) NOT NULL,
                product_types VARCHAR(255) NOT NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            )");
            
            $stmt = $pdo->prepare("INSERT INTO supplier_requests (user_id, company_name, inn, ogrn, contact_person, phone, email, product_types) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$_SESSION['user_id'], $company_name, $inn, $ogrn, $contact_person, $phone, $email, $product_types]);
            
            $anketa_success = "Заявка отправлена!";
            $_POST = [];
        } catch(PDOException $e) {
            $anketa_error = "Ошибка отправки";
        }
    }
}
?>

<div class="page-header">
    <div class="container">
        <h1>Поставщикам</h1>
    </div>
</div>

<section class="suppliers-content">
    <div class="container">
        
        <!-- Блок: Документы и уведомления -->
        <div class="suppliers-card">
            <h2>Документы и уведомления</h2>
            <div class="docs-list">
                <div class="doc-item">
                    <div class="doc-icon">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                            <path d="M12 3v12m0 0-3-3m3 3 3-3M5 17v2a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2v-2"/>
                        </svg>
                    </div>
                    <div class="doc-info">
                        <a href="uploads/preyskurant_lom_2025.pdf" class="doc-title" download>Прейскурант цен на алюминиевый лом с 01.12.2025</a>
                        <span class="doc-date">PDF, 245 КБ</span>
                    </div>
                </div>
                
                <div class="doc-item">
                    <div class="doc-icon">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                            <path d="M12 3v12m0 0-3-3m3 3 3-3M5 17v2a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2v-2"/>
                        </svg>
                    </div>
                    <div class="doc-info">
                        <a href="uploads/pismo_rekvizity.pdf" class="doc-title" download>Письмо-уведомление о смене реквизитов ПАО «КУМЗ»</a>
                        <span class="doc-date">PDF, 128 КБ</span>
                    </div>
                </div>
                
                <div class="doc-item">
                    <div class="doc-icon">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                            <path d="M12 3v12m0 0-3-3m3 3 3-3M5 17v2a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2v-2"/>
                        </svg>
                    </div>
                    <div class="doc-info">
                        <a href="uploads/standarty_kachestva.pdf" class="doc-title" download>Стандарты качества поставляемой продукции</a>
                        <span class="doc-date">PDF, 512 КБ</span>
                    </div>
                </div>
                
                <div class="doc-item">
                    <div class="doc-icon">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                            <path d="M12 3v12m0 0-3-3m3 3 3-3M5 17v2a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2v-2"/>
                        </svg>
                    </div>
                    <div class="doc-info">
                        <a href="uploads/tehnicheskie_trebovaniya.pdf" class="doc-title" download>Технические требования к сырью и материалам</a>
                        <span class="doc-date">PDF, 324 КБ</span>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Блок: Требования к поставщикам -->
        <div class="suppliers-card">
            <h2>Требования к поставщикам</h2>
            <div class="requirements-list">
                <div class="req-item">
                    <div class="req-number">1</div>
                    <div class="req-text">Наличие сертификатов качества на поставляемую продукцию</div>
                </div>
                <div class="req-item">
                    <div class="req-number">2</div>
                    <div class="req-text">Соответствие стандартам ГОСТ и ISO</div>
                </div>
                <div class="req-item">
                    <div class="req-number">3</div>
                    <div class="req-text">Своевременное предоставление сопроводительной документации</div>
                </div>
                <div class="req-item">
                    <div class="req-number">4</div>
                    <div class="req-text">Соблюдение сроков поставки</div>
                </div>
                <div class="req-item">
                    <div class="req-number">5</div>
                    <div class="req-text">Наличие системы менеджмента качества (СМК)</div>
                </div>
            </div>
        </div>
        
        <!-- Блок: Анкета поставщика (компактная) -->
        <div class="suppliers-card">
            <h2>Анкета поставщика</h2>
            
            <?php if ($anketa_success): ?>
                <div class="anketa-success"><?= h($anketa_success) ?></div>
            <?php endif; ?>
            
            <?php if ($anketa_error): ?>
                <div class="anketa-error"><?= h($anketa_error) ?></div>
            <?php endif; ?>
            
            <form class="anketa-form" method="POST" action="">
                <div class="form-group">
                    <input type="text" name="company_name" placeholder="Наименование организации *" required>
                </div>
                
                <div style="display: flex; gap: 10px;">
                    <input type="text" name="inn" placeholder="ИНН *" style="flex:1" required>
                    <input type="text" name="ogrn" placeholder="ОГРН *" style="flex:1" required>
                </div>
                
                <div style="display: flex; gap: 10px;">
                    <input type="text" name="contact_person" placeholder="Контактное лицо *" style="flex:1" required>
                    <input type="tel" name="phone" placeholder="Телефон *" style="flex:1" required>
                </div>
                
                <div style="display: flex; gap: 10px;">
                    <input type="email" name="email" placeholder="E-mail *" style="flex:1" required>
                    <input type="text" name="product_types" placeholder="Продукция *" style="flex:1" required>
                </div>
                
                <button type="submit" name="submit_anketa" class="submit-anketa-btn" style="margin-top: 15px;">Отправить заявку</button>
            </form>
        </div>
        
        <!-- Блок: Контактная информация -->
                
                <div class="contact-item">
                    <div class="contact-icon">📧</div>
                    <div class="contact-details">
                        <div class="contact-label">Электронная почта</div>
                        <a href="mailto:zakupki@kumz.ru" class="contact-value">zakupki@kumz.ru</a>
                    </div>
                </div>
                
                <div class="contact-item">
                    <div class="contact-icon">🕐</div>
                    <div class="contact-details">
                        <div class="contact-label">Режим работы</div>
                        <div class="contact-value">Пн-Чт: 8:00–17:00, Пт: 8:00–16:00</div>
                    </div>
                </div>
                
                <div class="contact-item">
                    <div class="contact-icon">📍</div>
                    <div class="contact-details">
                        <div class="contact-label">Адрес</div>
                        <div class="contact-value">623405, Свердловская обл., г. Каменск-Уральский, ул. Заводская, 5</div>
                    </div>
                </div>
            </div>
        </div>
        
    </div>
</section>

<?php require_once 'footer.php'; ?>