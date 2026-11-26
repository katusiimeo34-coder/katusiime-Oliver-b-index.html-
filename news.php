<?php
/**
 * Bishop Balya College — News & Events Page
 * Shows published announcements from the database.
 */
$pageTitle = 'News & Events';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/Announcements.php';

$items = (new Announcements())->published();
?>

<section class="page-section">
    <div class="container">
        <h2>News &amp; Events</h2>
        <p class="subtitle">Campus life, graduation updates, and announcements.</p>

        <?php if (empty($items)): ?>
            <p class="empty-state">No announcements published yet. Check back soon.</p>
        <?php else: ?>
            <div class="cards-grid">
                <?php foreach ($items as $row): ?>
                <div class="card" style="padding:0;overflow:hidden;display:flex;flex-direction:column;">

                    <?php if (!empty($row['image'])): ?>
                        <img src="uploads/images/<?= e($row['image']) ?>"
                             alt="<?= e($row['title']) ?>"
                             style="width:100%;height:200px;object-fit:cover;display:block;">
                    <?php endif; ?>

                    <?php if (!empty($row['video'])): ?>
                        <video controls style="width:100%;display:block;background:#000;max-height:220px;">
                            <source src="uploads/videos/<?= e($row['video']) ?>" type="video/mp4">
                            Your browser does not support video.
                        </video>
                    <?php endif; ?>

                    <div style="padding:16px;flex:1;display:flex;flex-direction:column;">
                        <span style="font-size:11px;color:var(--bbc-primary);font-weight:700;text-transform:uppercase;letter-spacing:0.5px;"><?= e($row['category']) ?></span>
                        <h3 style="margin:6px 0 4px;font-size:17px;"><?= e($row['title']) ?></h3>
                        <p style="color:var(--bbc-muted);font-size:12px;margin-bottom:10px;"><?= format_date($row['published_at'] ?? $row['created_at']) ?></p>
                        <p style="font-size:14px;line-height:1.6;flex:1;"><?= nl2br(e(mb_strimwidth($row['content'], 0, 200, '…'))) ?></p>
                        <p style="margin-top:12px;"><a href="announcement.php?id=<?= $row['id'] ?>" style="color:var(--bbc-primary);font-weight:600;">Read more &rarr;</a></p>
                    </div>

                </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
