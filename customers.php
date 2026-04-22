<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$page_title = 'Покупателям';
require_once 'header.php';

// Обработка формы заказа
$order_success = '';
$order_error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_order'])) {
    $user_id = $_SESSION['user_id'];
    $product = trim($_POST['product'] ?? '');
    $quantity = trim($_POST['quantity'] ?? '');
    $specifications = trim($_POST['specifications'] ?? '');
    $contact_person = trim($_POST['contact_person'] ?? '');
    $contact_phone = trim($_POST['contact_phone'] ?? '');
    $comment = trim($_POST['comment'] ?? '');
    
    if (empty($product) || empty($quantity) || empty($contact_person) || empty($contact_phone)) {
        $order_error = "Пожалуйста, заполните все обязательные поля";
    } else {
        try {
            // Создаем таблицу orders, если её нет
            $pdo->exec("CREATE TABLE IF NOT EXISTS orders (
                id INT AUTO_INCREMENT PRIMARY KEY,
                user_id INT NOT NULL,
                product VARCHAR(200) NOT NULL,
                quantity VARCHAR(100) NOT NULL,
                specifications TEXT,
                contact_person VARCHAR(100) NOT NULL,
                contact_phone VARCHAR(50) NOT NULL,
                comment TEXT,
                status ENUM('new', 'processing', 'completed', 'cancelled') DEFAULT 'new',
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
            )");
            
            $stmt = $pdo->prepare("INSERT INTO orders (user_id, product, quantity, specifications, contact_person, contact_phone, comment) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$user_id, $product, $quantity, $specifications, $contact_person, $contact_phone, $comment]);
            $order_success = "Ваш заказ успешно отправлен! Наш менеджер свяжется с вами в ближайшее время.";
            
            // Очистка формы
            $_POST = [];
        } catch(PDOException $e) {
            $order_error = "Ошибка при оформлении заказа. Попробуйте позже.";
        }
    }
}

$selected_product = $_GET['product'] ?? '';
?>

<div class="page-header">
    <div class="container">
        <h1>Покупателям</h1>
    </div>
</div>

<section class="customers-content">
    <div class="container">
        
        <div class="customers-card">
            <h2>Контакты отдела продаж</h2>
            <div class="contacts-info">
                <div class="contact-item-large">
                    <div class="contact-icon-large">📧</div>
                    <div class="contact-details-large">
                        <div class="contact-label-large">Электронная почта для заявок</div>
                        <a href="mailto:sales@kumz.ru" class="contact-value-large">sales@kumz.ru</a>
                        <p class="contact-desc">По вопросам приобретения продукции, которая находится на складе</p>
                    </div>
                </div>
                
                
                <div class="contact-item-large">
                    <div class="contact-icon-large">🕐</div>
                    <div class="contact-details-large">
                        <div class="contact-label-large">Режим работы</div>
                        <div class="contact-value-large">Пн-Пт: 8:00–17:00 (по местному времени)</div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="customers-card stock-card">
            <h2>Продукция в наличии</h2>
            <div class="stock-info">
                <div class="stock-badge">📦</div>
                <div class="stock-text">
                    <div class="stock-date">Актуально на: <strong><?= date('d.m.Y г.') ?></strong></div>
                    <p>Широкий ассортимент продукции со склада готов к отгрузке. Для уточнения наличия и резервирования обращайтесь в отдел продаж.</p>
                </div>
            </div>
            
            <div class="stock-categories">
                <div class="stock-category">
                    <h3>Листовая продукция</h3>
                    <p>Листы, плиты различных размеров и сплавов</p>
                </div>
                <div class="stock-category">
                    <h3>Прессовая продукция</h3>
                    <p>Профили, прутки, трубы прессованные</p>
                </div>
                <div class="stock-category">
                    <h3>Кузнечно-штамповая</h3>
                    <p>Штамповки, поковки, диски</p>
                </div>
                <div class="stock-category">
                    <h3>Теплообменники</h3>
                    <p>Заготовки для теплообменного оборудования</p>
                </div>
            </div>
        </div>
        
        <!-- Блок 3: Форма заказа -->
        <div class="customers-card order-form-card">
            <h2>Оформить заказ</h2>
            
            <?php if ($order_error): ?>
                <div class="order-error"><?= h($order_error) ?></div>
            <?php endif; ?>
            
            <?php if ($order_success): ?>
                <div class="order-success"><?= h($order_success) ?></div>
            <?php endif; ?>
            
            <form class="order-form" method="POST" action="">
                <div class="form-row">
                    <div class="form-group">
                        <label for="product">Выберите продукцию *</label>
                        <select id="product" name="product" required>
                            <option value="">-- Выберите продукцию --</option>
                            <option value="Листовая продукция" <?= $selected_product == 'Листовая продукция' ? 'selected' : '' ?>>Листовая продукция</option>
                            <option value="Прессовая продукция" <?= $selected_product == 'Прессовая продукция' ? 'selected' : '' ?>>Прессовая продукция</option>
                            <option value="Кузнечно-штамповая продукция" <?= $selected_product == 'Кузнечно-штамповая продукция' ? 'selected' : '' ?>>Кузнечно-штамповая продукция</option>
                            <option value="Теплообменники" <?= $selected_product == 'Теплообменники' ? 'selected' : '' ?>>Теплообменники</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="quantity">Количество (тонн/штук) *</label>
                        <input type="text" id="quantity" name="quantity" placeholder="например: 5 тонн" required>
                    </div>
                </div>
                
            
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="contact_person">Контактное лицо *</label>
                        <input type="text" id="contact_person" name="contact_person" value="<?= h($_SESSION['fullname'] ?? '') ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="contact_phone">Телефон *</label>
                        <input type="tel" id="contact_phone" name="contact_phone" placeholder="+7 (___) ___-__-__" required>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="comment">Комментарий к заказу</label>
                    <textarea id="comment" name="comment" rows="3" placeholder="Дополнительная информация..."></textarea>
                </div>
                
               <button type="submit" name="submit_order" class="submit-order-btn"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="display:inline;vertical-align:middle;margin-right:6px;"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="M22 7L12 13L2 7"/></svg> Отправить заявку</button>
            </form>
        </div>
        
    </div>
</section>

<?php require_once 'footer.php'; ?>