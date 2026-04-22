<?php
session_start();
require_once 'config.php';

$query = trim($_GET['q'] ?? '');
$page_title = 'Поиск: ' . h($query);
require_once 'header.php';
?>

<div class="page-header">
    <div class="container">
        <h1>Результаты поиска</h1>
        <p style="margin-top: 10px; color: #64748b;">По запросу: <strong><?= h($query) ?></strong></p>
    </div>
</div>

<section class="search-content">
    <div class="container">
        
        <?php if (empty($query)): ?>
            <div class="search-empty" style="text-align: center; padding: 60px; background: white; border-radius: 20px;">
                <p>Введите поисковый запрос</p>
            </div>
        <?php else: ?>
            
            <?php
            // Поиск по страницам (статический контент)
            $pages = [
                ['url' => 'index.php', 'title' => 'Главная', 'content' => 'КУМЗ Каменск-Уральский металлургический завод аэрокосмическая промышленность алюминиевые магниевые сплавы'],
                ['url' => 'about.php', 'title' => 'О компании', 'content' => 'история завода продукция слитки прокат профили трубы штамповки диски теплообменники'],
                ['url' => 'products.php', 'title' => 'Продукция', 'content' => 'листовая прессовая кузнечно-штамповая продукция теплообменники сертификаты'],
                ['url' => 'suppliers.php', 'title' => 'Поставщикам', 'content' => 'документы уведомления требования контакты отдел закупок'],
                ['url' => 'customers.php', 'title' => 'Покупателям', 'content' => 'заказ продукция наличие контакты отдел продаж'],
                ['url' => 'contacts.php', 'title' => 'Контакты', 'content' => 'адрес телефон email схема проезда'],
                ['url' => 'disclosure.php', 'title' => 'Раскрытие информации', 'content' => 'акционеры уставный капитал акции отчетность'],
            ];
            
            // Поиск по новостям из БД
            $stmt = $pdo->prepare("SELECT * FROM news WHERE title LIKE ? OR content LIKE ? ORDER BY date DESC");
            $stmt->execute(["%$query%", "%$query%"]);
            $news_results = $stmt->fetchAll();
            
            // Фильтрация страниц
            $page_results = [];
            foreach ($pages as $page) {
                if (stripos($page['title'], $query) !== false || stripos($page['content'], $query) !== false) {
                    $page_results[] = $page;
                }
            }
            
            $has_results = (count($page_results) > 0 || count($news_results) > 0);
            ?>
            
            <?php if (!$has_results): ?>
                <div class="search-empty" style="text-align: center; padding: 60px; background: white; border-radius: 20px;">
                    <p>Ничего не найдено по запросу «<?= h($query) ?>»</p>
                    <p style="margin-top: 10px; font-size: 0.85rem; color: #64748b;">Попробуйте изменить поисковый запрос</p>
                </div>
            <?php else: ?>
                
                <!-- Результаты поиска по страницам -->
                <?php if (count($page_results) > 0): ?>
                    <div class="search-section">
                        <h2>Страницы сайта</h2>
                        <div class="search-results-list">
                            <?php foreach ($page_results as $page): ?>
                                <div class="search-result-item">
                                    <a href="<?= $page['url'] ?>" class="search-result-title"><?= h($page['title']) ?></a>
                                    <p class="search-result-excerpt"><?= h(mb_substr(strip_tags($page['content']), 0, 150)) ?>...</p>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>
                
                <!-- Результаты поиска по новостям -->
                <?php if (count($news_results) > 0): ?>
                    <div class="search-section">
                        <h2>Новости</h2>
                        <div class="search-results-list">
                            <?php foreach ($news_results as $news): ?>
                                <div class="search-result-item">
                                    <div class="search-result-date"><?= date('d.m.Y', strtotime($news['date'])) ?></div>
                                    <a href="news_view.php?id=<?= $news['id'] ?>" class="search-result-title"><?= h($news['title']) ?></a>
                                    <p class="search-result-excerpt"><?= h(mb_substr(strip_tags($news['content']), 0, 150)) ?>...</p>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>
                
            <?php endif; ?>
            
        <?php endif; ?>
        
    </div>
</section>

<style>
    .search-content { padding: 50px 0; background-color: #bcbcbc; min-height: 50vh; }
    .search-section { margin-bottom: 40px; }
    .search-section h2 { font-size: 1.5rem; font-weight: 600; color: #1e293b; margin-bottom: 20px; padding-bottom: 10px; border-bottom: 2px solid #126cf3; display: inline-block; }
    .search-results-list { display: flex; flex-direction: column; gap: 20px; }
    .search-result-item { background: white; border-radius: 16px; padding: 20px; transition: box-shadow 0.2s ease; border: 1px solid #e2e8f0; }
    .search-result-item:hover { box-shadow: 0 5px 15px rgba(0,0,0,0.08); }
    .search-result-date { font-size: 0.75rem; color: #f39c12; margin-bottom: 5px; }
    .search-result-title { font-size: 1.2rem; font-weight: 600; color: #1e4663; text-decoration: none; }
    .search-result-title:hover { color: #126cf3; text-decoration: underline; }
    .search-result-excerpt { font-size: 0.9rem; color: #475569; margin-top: 8px; line-height: 1.5; }
    .search-empty p { color: #64748b; }
    @media (max-width: 768px) { .search-result-title { font-size: 1rem; } }
</style>

<?php require_once 'footer.php'; ?>