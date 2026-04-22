<?php
if (!isset($page_title)) {
    $page_title = 'КУМЗ';
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title><?= h($page_title) ?> | КУМЗ</title>
    <link rel="stylesheet" href="style.css">
    <script defer src="script.js"></script>
</head>
<body>

<!-- ШАПКА -->
<header class="header">
    <div class="container">
        <div class="logo-wrapper">
            <a href="index.php" class="logo">
                <img src="logo.png" alt="Логотип КУМЗ" style="height: 90px; vertical-align: middle;">
            </a>
            <div class="header-title">Каменск-Уральский металлургический завод</div>
        </div>
        
        <div class="header-actions">
            <div class="search-wrapper">
                <input type="text" class="search-input" placeholder="Поиск...">
                <button class="search-btn">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <circle cx="10" cy="10" r="7" stroke="currentColor" stroke-width="1.5"/>
                        <path d="M15 15L21 21" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                    </svg>
                </button>
            </div>
            
            <a href="contacts.php#feedback-form" class="header-icon">
                <svg class="icon" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <rect x="2" y="4" width="20" height="16" rx="2" stroke="currentColor" stroke-width="1.5"/>
                    <path d="M22 7L12 13L2 7" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                <span class="icon-text">Обратная связь</span>
            </a>
            
            <?php if (isset($_SESSION['user_id'])): ?>
                <div class="user-info" style="display: flex; gap: 10px;">
                    <a href="profile.php" class="header-icon">
                        <svg class="icon" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M20 21V19C20 16.8 18.2 15 16 15H8C5.8 15 4 16.8 4 19V21" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                            <circle cx="12" cy="7" r="4" stroke="currentColor" stroke-width="1.5"/>
                        </svg>
                        <span class="icon-text"><?= htmlspecialchars($_SESSION['fullname'] ?? $_SESSION['username']) ?></span>
                    </a>
                    <a href="logout.php" class="header-icon">
                        <svg class="icon" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                            <path d="M16 17L21 12L16 7" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M21 12H9" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                        </svg>
                        <span class="icon-text">Выйти</span>
                    </a>
                </div>
            <?php else: ?>
                <a href="login.php" class="header-icon">
                    <svg class="icon" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M20 21V19C20 16.8 18.2 15 16 15H8C5.8 15 4 16.8 4 19V21" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                        <circle cx="12" cy="7" r="4" stroke="currentColor" stroke-width="1.5"/>
                        <path d="M17 3.5L19 5.5L22 2.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    <span class="icon-text">Вход/Регистрация</span>
                </a>
            <?php endif; ?>
        </div>
    </div>
</header>

<!-- МЕНЮ ПОД ШАПКОЙ -->
<nav class="main-nav">
    <div class="container">
        <ul class="main-nav-list">
            <li><a href="index.php">Главная</a></li>
            <li><a href="about.php">О компании</a></li>
            <li><a href="products.php">Продукция</a></li>
            <li><a href="disclosure.php">Раскрытие информации</a></li>
            <li><a href="suppliers.php">Поставщикам</a></li>
            <li><a href="customers.php">Покупателям</a></li>
            <li><a href="news.php">Новости</a></li>
            <li><a href="contacts.php">Контакты</a></li>
        </ul>
    </div>
</nav>