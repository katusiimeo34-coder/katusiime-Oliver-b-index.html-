<?php
/**
 * Bishop Balya College — Home Page
 */
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/Faculties.php';
require_once __DIR__ . '/includes/Settings.php';
require_once __DIR__ . '/includes/Slides.php';
require_once __DIR__ . '/includes/Announcements.php';

$faculties = (new Faculties())->all();
$slides    = (new Slides())->active();
$latestNews = (new Announcements())->published();
$latestNews = array_slice($latestNews, 0, 3);
$pageTitle = 'Home';
?>

<!-- ===== Hero Slideshow ===== -->
<div class="slideshow-wrap">
    <?php if (!empty($slides)): ?>
        <?php foreach ($slides as $i => $sl): ?>
        <div class="slide<?= $i === 0 ? ' active' : '' ?>">
            <img src="uploads/slides/<?= e($sl['image']) ?>"
                 alt="<?= e($sl['caption'] ?: SITE_NAME) ?>"
                 class="slide-img">
            <div class="slide-overlay">
                <?php if ($i === 0): ?>
                    <h1><?= e(Settings::get('home_hero_title', SITE_NAME)) ?></h1>
                    <p><?= e(Settings::get('home_hero_subtitle', SITE_TAGLINE)) ?></p>
                <?php elseif ($sl['caption']): ?>
                    <h2><?= e($sl['caption']) ?></h2>
                <?php endif; ?>
                <a href="admissions.php" class="btn-hero-primary">Apply Now</a>
                <a href="programs.php"   class="btn-hero-secondary">Explore Programs</a>
            </div>
        </div>
        <?php endforeach; ?>
        <button class="slide-btn slide-prev" onclick="moveSlide(-1)">&#8592;</button>
        <button class="slide-btn slide-next" onclick="moveSlide(1)">&#8594;</button>
        <div class="slide-dots">
            <?php foreach ($slides as $i => $sl): ?>
                <span class="dot<?= $i===0?' active':'' ?>" onclick="goSlide(<?= $i ?>)"></span>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<!-- ===== Program Areas Overview ===== -->
<section class="page-section">
    <div class="container">
        <h2>Our Faculties</h2>
        <p class="subtitle">Explore the academic programs we offer across our faculties.</p>
        <div class="cards-grid">
            <?php foreach ($faculties as $f): ?>
            <div class="card">
                <h3><?= e($f['faculty_name']) ?></h3>
                <p style="color:var(--bbc-muted);font-size:14px;"><?= e(mb_strimwidth($f['description'] ?? '', 0, 120, '…')) ?></p>
                <p style="margin-top:12px;"><a href="programs.php#faculty-<?= $f['faculty_id'] ?>">View programs &rarr;</a></p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ===== Latest News / Announcements ===== -->
<section class="page-section" style="background:var(--bbc-white);">
    <div class="container">
        <h2><?= e(Settings::get('home_news_title', 'Latest News &amp; Announcements')) ?></h2>
        <p class="subtitle"><?= e(Settings::get('home_news_subtitle', '')) ?></p>
        <div class="cards-grid">
            <?php if (empty($latestNews)): ?>
                <p style="color:var(--bbc-muted);">No announcements yet. Check back soon.</p>
            <?php else: ?>
                <?php foreach ($latestNews as $row): ?>
                <div class="card" style="padding:0;overflow:hidden;display:flex;flex-direction:column;">

                    <?php if (!empty($row['image'])): ?>
                        <img src="uploads/images/<?= e($row['image']) ?>"
                             alt="<?= e($row['title']) ?>"
                             style="width:100%;height:180px;object-fit:cover;display:block;">
                    <?php endif; ?>

                    <?php if (!empty($row['video'])): ?>
                        <video controls style="width:100%;display:block;background:#000;max-height:180px;">
                            <source src="uploads/videos/<?= e($row['video']) ?>" type="video/mp4">
                        </video>
                    <?php endif; ?>

                    <div style="padding:16px;flex:1;display:flex;flex-direction:column;">
                        <span style="font-size:11px;color:var(--bbc-primary);font-weight:700;text-transform:uppercase;letter-spacing:0.5px;"><?= e($row['category']) ?></span>
                        <h3 style="margin:6px 0 4px;font-size:16px;"><?= e($row['title']) ?></h3>
                        <p style="color:var(--bbc-muted);font-size:12px;margin-bottom:8px;"><?= format_date($row['published_at'] ?? $row['created_at']) ?></p>
                        <p style="font-size:14px;line-height:1.6;flex:1;"><?= nl2br(e(mb_strimwidth($row['content'], 0, 150, '…'))) ?></p>
                        <p style="margin-top:12px;"><a href="announcement.php?id=<?= $row['id'] ?>" style="color:var(--bbc-primary);font-weight:600;">Read more &rarr;</a></p>
                    </div>

                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
        <div style="text-align:center;margin-top:28px;">
            <a href="news.php" class="btn" style="background:var(--bbc-primary);color:#fff;">View All News &amp; Events</a>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
<script>
(function(){
    var slides = document.querySelectorAll('.slide');
    var dots   = document.querySelectorAll('.dot');
    var cur    = 0;
    if (!slides.length) return;
    function go(n) {
        slides[cur].classList.remove('active');
        dots.length && dots[cur].classList.remove('active');
        cur = (n + slides.length) % slides.length;
        slides[cur].classList.add('active');
        dots.length && dots[cur].classList.add('active');
    }
    window.moveSlide = function(d){ go(cur + d); };
    window.goSlide   = function(n){ go(n); };
    setInterval(function(){ go(cur + 1); }, 5000);
})();
</script>
</body>
</html>
