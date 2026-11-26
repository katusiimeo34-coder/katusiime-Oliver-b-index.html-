<?php
/**
 * Bishop Balya College — Single Announcement View
 */
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/Announcements.php';

$id   = (int)($_GET['id'] ?? 0);
$item = $id ? (new Announcements())->find($id) : null;

// Only show published announcements to the public
if (!$item || $item['status'] !== 'published') {
    header('Location: news.php');
    exit;
}
?>

<section class="page-section">
    <div class="container" style="max-width:820px;">

        <p style="margin-bottom:16px;">
            <a href="news.php" style="color:var(--bbc-primary);font-weight:600;">&larr; Back to News &amp; Events</a>
        </p>

        <span style="font-size:12px;color:var(--bbc-primary);font-weight:700;text-transform:uppercase;letter-spacing:0.5px;"><?= e($item['category']) ?></span>
        <h1 style="margin:8px 0 6px;font-size:28px;line-height:1.3;"><?= e($item['title']) ?></h1>
        <p style="color:var(--bbc-muted);font-size:13px;margin-bottom:24px;"><?= format_date($item['published_at'] ?? $item['created_at']) ?></p>

        <?php if (!empty($item['image'])): ?>
            <img src="uploads/images/<?= e($item['image']) ?>"
                 alt="<?= e($item['title']) ?>"
                 style="width:100%;max-height:420px;object-fit:cover;border-radius:8px;margin-bottom:24px;display:block;">
        <?php endif; ?>

        <?php if (!empty($item['video'])): ?>
            <video controls style="width:100%;border-radius:8px;margin-bottom:24px;display:block;background:#000;">
                <source src="uploads/videos/<?= e($item['video']) ?>" type="video/mp4">
                Your browser does not support video playback.
            </video>
        <?php endif; ?>

        <div style="font-size:16px;line-height:1.8;color:var(--bbc-text);">
            <?= nl2br(e($item['content'])) ?>
        </div>

        <div style="margin-top:36px;padding-top:24px;border-top:1px solid var(--bbc-border);">
            <a href="news.php" class="btn" style="background:var(--bbc-primary);color:#fff;">&larr; Back to News &amp; Events</a>
        </div>

    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
