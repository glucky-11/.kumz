<?php
session_start();
require_once 'config.php';

$id = (int)$_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM news WHERE id = ?");
$stmt->execute([$id]);
$news = $stmt->fetch();

if (!$news) {
    header('Location: news.php');
    exit;
}

$page_title = h($news['title']);
require_once 'header.php';
?>

<div class="page-header">
    <div class="container">
        <h1>Новости</h1>
    </div>
</div>

<section class="news-view-content">
    <div class="container">
        <div class="news-view-card">
            <a href="news.php" class="back-link">← Ко всем новостям</a>
            
            <?php if ($news['image'] && file_exists('uploads/news/' . $news['image'])): ?>
                <div class="news-view-image">
                    <img src="uploads/news/<?= h($news['image']) ?>" alt="<?= h($news['title']) ?>">
                </div>
            <?php endif; ?>
            
            <div class="news-view-date"><?= date('d.m.Y', strtotime($news['date'])) ?></div>
            <h1 class="news-view-title"><?= h($news['title']) ?></h1>
            <div class="news-view-content-text">
                <?= nl2br(h($news['content'])) ?>
            </div>
        </div>
    </div>
</section>

<style>
    .news-view-content { padding: 50px 0; background-color: #bcbcbc; min-height: 60vh; }
    .news-view-card { max-width: 900px; margin: 0 auto; background: white; border-radius: 24px; padding: 40px; box-shadow: 0 10px 30px rgba(0,0,0,0.08); }
    .back-link { display: inline-block; margin-bottom: 20px; color: #126cf3; text-decoration: none; }
    .back-link:hover { text-decoration: underline; }
    .news-view-image { margin-bottom: 25px; border-radius: 16px; overflow: hidden; }
    .news-view-image img { width: 100%; height: auto; object-fit: cover; }
    .news-view-date { font-size: 0.85rem; color: #126cf3; margin-bottom: 15px; }
    .news-view-title { font-size: 2rem; font-weight: 700; color: #1e293b; margin-bottom: 25px; }
    .news-view-content-text { font-size: 1rem; line-height: 1.6; color: #000000; }
    @media (max-width: 768px) { .news-view-card { padding: 25px; } .news-view-title { font-size: 1.5rem; } }
</style>

<?php require_once 'footer.php'; ?>