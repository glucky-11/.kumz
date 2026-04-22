<?php
session_start();
require_once 'config.php';

$page_title = 'Новости';
require_once 'header.php';

// Получаем все новости из БД
$stmt = $pdo->query("SELECT * FROM news ORDER BY date DESC");
$news_list = $stmt->fetchAll();

// Обработка удаления (только для админа)
if (isset($_GET['delete']) && isset($_SESSION['user_id']) && $_SESSION['user_id'] == 2) {
    $id = (int)$_GET['delete'];
    
    // Получаем фото для удаления
    $stmt = $pdo->prepare("SELECT image FROM news WHERE id = ?");
    $stmt->execute([$id]);
    $news = $stmt->fetch();
    
    if ($news && $news['image'] && file_exists('uploads/news/' . $news['image'])) {
        unlink('uploads/news/' . $news['image']);
    }
    
    $pdo->prepare("DELETE FROM news WHERE id = ?")->execute([$id]);
    header('Location: news.php?deleted=1');
    exit;
}

$is_admin = (isset($_SESSION['user_id']) && $_SESSION['user_id'] == 2);
?>

<div class="page-header">
    <div class="container">
        <h1>Новости</h1>
        <?php if ($is_admin): ?>
            <div style="margin-top: 15px;">
                <a href="news_add.php" class="btn-add-news">➕ Добавить новость</a>
            </div>
        <?php endif; ?>
    </div>
</div>

<section class="news-content">
    <div class="container">
        
        <?php if (isset($_GET['deleted'])): ?>
            <div class="success-msg">Новость удалена</div>
        <?php endif; ?>
        
        <?php if (isset($_GET['added'])): ?>
            <div class="success-msg">Новость добавлена</div>
        <?php endif; ?>
        
        <?php if (isset($_GET['updated'])): ?>
            <div class="success-msg">Новость обновлена</div>
        <?php endif; ?>
        
        <?php if (empty($news_list)): ?>
            <div class="no-news" style="text-align: center; padding: 60px; background: white; border-radius: 20px;">
                <p>Новостей пока нет.</p>
            </div>
        <?php else: ?>
            <div class="news-grid">
                <?php foreach ($news_list as $news): ?>
                    <div class="news-card">
                        <div class="news-image">
                            <?php if ($news['image'] && file_exists('uploads/news/' . $news['image'])): ?>
                                <img src="uploads/news/<?= h($news['image']) ?>" alt="<?= h($news['title']) ?>">
                            <?php else: ?>
                                <img src="https://placehold.co/600x400/e2e8f0/1e4663?text=Новость" alt="Новость">
                            <?php endif; ?>
                        </div>
                        <div class="news-date"><?= date('d.m.Y', strtotime($news['date'])) ?></div>
                        <h3 class="news-title"><?= h($news['title']) ?></h3>
                        <p class="news-excerpt"><?= h(mb_substr(strip_tags($news['content']), 0, 150)) ?>...</p>
                        
                        <?php if ($is_admin): ?>
                            <div class="news-actions">
                                <a href="news_edit.php?id=<?= $news['id'] ?>" class="news-btn-edit">✏️</a>
                                <a href="?delete=<?= $news['id'] ?>" class="news-btn-delete" onclick="return confirm('Удалить новость?')">🗑️</a>
                            </div>
                        <?php endif; ?>
                        
                        <a href="news_view.php?id=<?= $news['id'] ?>" class="news-readmore">Подробнее →</a>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
        
    </div>
</section>

<style>
    .btn-add-news {
        display: inline-block;
        padding: 8px 16px;
        background-color: #2e7d32;
        color: white;
        text-decoration: none;
        border-radius: 30px;
        font-size: 0.85rem;
        font-weight: 500;
    }
    .btn-add-news:hover { background-color: #1b5e20; }
    .success-msg {
        background-color: #e8f5e9;
        color: #2e7d32;
        padding: 10px 15px;
        border-radius: 8px;
        margin-bottom: 20px;
        text-align: center;
    }
    .news-actions {
        position: absolute;
        top: 10px;
        right: 10px;
        display: flex;
        gap: 5px;
    }
    .news-card {
        position: relative;
    }
    .news-btn-edit, .news-btn-delete {
        display: inline-block;
        width: 28px;
        height: 28px;
        line-height: 26px;
        text-align: center;
        background-color: white;
        border-radius: 50%;
        text-decoration: none;
        font-size: 0.8rem;
        box-shadow: 0 1px 3px rgba(0,0,0,0.2);
        transition: all 0.2s ease;
    }
    .news-btn-edit {
        color: #126cf3;
        border: 1px solid #126cf3;
    }
    .news-btn-edit:hover {
        background-color: #126cf3;
        color: white;
    }
    .news-btn-delete {
        color: #dc2626;
        border: 1px solid #dc2626;
    }
    .news-btn-delete:hover {
        background-color: #dc2626;
        color: white;
    }
</style>

<?php require_once 'footer.php'; ?>