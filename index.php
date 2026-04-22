<?php
session_start();
require_once 'config.php';
$page_title = 'Главная';
require_once 'header.php';
?>

<!-- БЛОК С ОПИСАНИЕМ -->
<section class="description">
    <div class="container">
        <p><strong>КУМЗ</strong> — это Каменск-Уральский металлургический завод.  
        Это одно из градообразующих предприятий города Каменска-Уральского в Свердловской области.</p>
        <p>КУМЗ был основан специально для снабжения <strong>аэрокосмической промышленности</strong> полуфабрикатами из алюминиевых и магниевых сплавов.</p>
    </div>
</section>

<!-- СЕКЦИЯ: КЛЮЧЕВЫЕ ОТРАСЛИ -->
<section class="directions">
    <div class="container">
        <h2>Ключевые отрасли</h2>
        <div class="grid">
            
            <div class="card">
                <svg class="card-icon-svg" width="48" height="48" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <rect x="4" y="8" width="16" height="12" stroke="currentColor" stroke-width="1.5"/>
                    <path d="M12 4V8M8 4L8 6M16 4L16 6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                </svg>
                <h3>В строительстве</h3>
                <p>Алюминиевые профили, фасадные системы, конструкции для жилых и промышленных объектов.</p>
            </div>
            
            <div class="card">
                <svg class="card-icon-svg" width="48" height="48" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M12 3L7 12H17L12 3Z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/>
                    <path d="M12 15V21M9 18H15" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                </svg>
                <h3>В энергетике</h3>
                <p>Материалы для ЛЭП, трансформаторов, электростанций и возобновляемой энергетики.</p>
            </div>
            
            <div class="card">
                <svg class="card-icon-svg" width="48" height="48" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="8" cy="15" r="3" stroke="currentColor" stroke-width="1.5"/>
                    <circle cx="16" cy="15" r="3" stroke="currentColor" stroke-width="1.5"/>
                    <path d="M5 15H3M19 15H21M11 15H13" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                    <rect x="7" y="7" width="10" height="5" stroke="currentColor" stroke-width="1.5"/>
                </svg>
                <h3>В машиностроении</h3>
                <p>Комплектующие для автомобилей, железнодорожного транспорта, сельхозтехники.</p>
            </div>

            <div class="card">
                <svg class="card-icon-svg" width="48" height="48" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M3 18L4 14H20L21 18H3Z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/>
                    <path d="M7 14L9 6H15L17 14" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/>
                    <path d="M12 6V2" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                </svg>
                <h3>В судостроении</h3>
                <p>Корпусные сплавы, палубные конструкции, устойчивые к морской коррозии.</p>
            </div>

            <div class="card">
                <svg class="card-icon-svg" width="48" height="48" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M12 2L15 7H21L18 12L21 17H15L12 22L9 17H3L6 12L3 7H9L12 2Z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/>
                </svg>
                <h3>В авиастроении</h3>
                <p>Высокопрочные алюминиевые сплавы для фюзеляжей, крыльев и деталей шасси.</p>
            </div>

            <div class="card">
                <svg class="card-icon-svg" width="48" height="48" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M12 2V6M12 10V14M12 18V22" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                    <circle cx="12" cy="12" r="2" stroke="currentColor" stroke-width="1.5"/>
                    <path d="M18 6L16 8M8 16L6 18" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                </svg>
                <h3>В нефтегазовой отрасли</h3>
                <p>Трубы, коррозионностойкие сплавы для бурения и трубопроводов.</p>
            </div>

        </div>
    </div>
</section>

<?php require_once 'footer.php'; ?>