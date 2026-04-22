<?php
session_start();
require_once 'config.php';
$page_title = 'Продукция';
require_once 'header.php';
?>

<div class="page-header">
    <div class="container">
        <h1>Продукция</h1>
    </div>
</div>

<!-- БЛОК 1: КАТЕГОРИИ ПРОДУКЦИИ -->
<section class="products-categories">
    <div class="container">
        <div class="categories-grid">
            
            <div class="category-card">
    <div class="category-card-inner">
        <svg class="category-icon" width="48" height="48" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
            <rect x="2" y="6" width="20" height="14" rx="1" stroke="currentColor" stroke-width="1.5"/>
            <path d="M8 10H16" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
        </svg>
        <h3>Листовая продукция</h3>
        <p>Листы, плиты из алюминиевых и магниевых сплавов для авиации, судостроения и промышленности.</p>
        
        <?php if (isset($_SESSION['user_id'])): ?>
            <a href="customers.php?product=Листовая продукция" class="order-btn">Сделать заказ</a>
        <?php else: ?>
            <a href="login.php" class="order-btn login-btn-order">Войдите, чтобы заказать</a>
        <?php endif; ?>
    </div>
</div>
            
           <div class="category-card">
        <div class="category-card-inner">
            <svg class="category-icon" width="48" height="48" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <rect x="4" y="6" width="16" height="12" rx="1" stroke="currentColor" stroke-width="1.5"/>
                <rect x="8" y="4" width="8" height="2" stroke="currentColor" stroke-width="1.5"/>
            </svg>
            <h3>Прессовая продукция</h3>
            <p>Профили прессованные из алюминиевых и магниевых сплавов, прутки, трубы прессованные.</p>
            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="customers.php?product=Прессовая продукция" class="order-btn">Сделать заказ</a>
            <?php else: ?>
                <a href="login.php" class="order-btn login-btn-order">Войдите, чтобы заказать</a>
            <?php endif; ?>
        </div>
    </div>
            
            <div class="category-card">
        <div class="category-card-inner">
            <svg class="category-icon" width="48" height="48" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M6 16L8 19L16 10" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                <circle cx="6" cy="16" r="3" stroke="currentColor" stroke-width="1.5"/>
                <circle cx="16" cy="10" r="3" stroke="currentColor" stroke-width="1.5"/>
                <path d="M12 4L14 7L18 7" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
            <h3>Кузнечно-штамповая продукция</h3>
            <p>Штамповки и поковки любой конфигурации, диски для автомобилей.</p>
            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="customers.php?product=Кузнечно-штамповая продукция" class="order-btn">Сделать заказ</a>
            <?php else: ?>
                <a href="login.php" class="order-btn login-btn-order">Войдите, чтобы заказать</a>
            <?php endif; ?>
        </div>
    </div>
            
           <div class="category-card">
        <div class="category-card-inner">
            <svg class="category-icon" width="48" height="48" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <rect x="3" y="8" width="18" height="12" rx="1" stroke="currentColor" stroke-width="1.5"/>
                <path d="M7 12H17" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                <path d="M12 8V6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
            </svg>
            <h3>Теплообменники</h3>
            <p>Заготовки для теплообменников, окрашенные профили и конструкции.</p>
            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="customers.php?product=Теплообменники" class="order-btn">Сделать заказ</a>
            <?php else: ?>
                <a href="login.php" class="order-btn login-btn-order">Войдите, чтобы заказать</a>
            <?php endif; ?>
        </div>
    </div>
    
            
        </div>
    </div>
</section>

<!-- БЛОК 2: СЕРТИФИКАТЫ -->
<section class="certificates">
    <div class="container">
        <h2>Сертификаты и лицензии</h2>
        
        <div class="certificates-grid">
            
            <div class="cert-card">
                <div class="cert-icon">📜</div>
                <div class="cert-content">
                    <h3>ГОСТ Р 58876-2020</h3>
                    <p>Сертификат соответствия ГОСТ Р 58876-2020 (технический эквивалент AS9100D). Разработка, проектирование и производство полуфабрикатов из алюминиевых и магниевых сплавов.</p>
                </div>
            </div>
            
            <div class="cert-card">
                <div class="cert-icon">🌍</div>
                <div class="cert-content">
                    <h3>ISO 9001:2015</h3>
                    <p>Сертификат соответствия международному стандарту ISO 9001:2015 в области производства алюминиевых и магниевых сплавов.</p>
                </div>
            </div>
            
            <div class="cert-card">
                <div class="cert-icon">✈️</div>
                <div class="cert-content">
                    <h3>Производство авиационных материалов</h3>
                    <p>Сертификат на производство авиационного материала для аэрокосмической промышленности.</p>
                </div>
            </div>
            
            <div class="cert-card">
                <div class="cert-icon">⚓</div>
                <div class="cert-content">
                    <h3>Российский Морской Регистр Судоходства</h3>
                    <p>Свидетельство о признании изготовителя (РМРС) для судостроительной отрасли.</p>
                </div>
            </div>
            
        </div>
        
        <div class="products-detail">
            <h3>Основная производственная номенклатура</h3>
            <ul class="products-detail-list">
                <li>Листы и плиты из алюминиевых и магниевых сплавов</li>
                <li>Заготовки для теплообменников</li>
                <li>Профили прессованные из алюминиевых и магниевых сплавов</li>
                <li>Проволока прессованная</li>
                <li>Штамповки и поковки</li>
                <li>Трубы прессованные</li>
                <li>Прутки прессованные</li>
            </ul>
        </div>
        
    </div>
</section>

<?php require_once 'footer.php'; ?>