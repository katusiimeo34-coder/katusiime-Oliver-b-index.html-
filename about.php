<?php
/**
 * Bishop Balya College — About Us Page
 */
$pageTitle = 'About Us';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/Settings.php';

// Parse core values (pipe or newline separated)
$valuesRaw = Settings::get('about_values', '');
$valuesList = array_filter(array_map('trim', preg_split('/[|\n]/', $valuesRaw)));
?>

<section class="page-section">
    <div class="container">
        <h2>About <?= e(SITE_NAME) ?></h2>
        <p class="subtitle">History, mission, vision, and the people who lead our institution.</p>

        <!-- History -->
        <div class="card" style="margin-bottom:20px;display:flex;align-items:flex-start;gap:24px;flex-wrap:wrap;">
            <img src="images/theological-logo.png" alt="Theological College" style="width:120px;height:auto;flex-shrink:0;margin-top:4px;">
            <div>
                <h3>Our History</h3>
                <p><?= e(Settings::get('about_history')) ?></p>
            </div>
        </div>

        <!-- Mission, Vision, Values -->
        <div class="cards-grid" style="margin-bottom:20px;">
            <div class="card">
                <h3>Mission</h3>
                <p style="color:var(--bbc-muted);font-size:14px;"><?= e(Settings::get('about_mission')) ?></p>
            </div>
            <div class="card">
                <h3>Vision</h3>
                <p style="color:var(--bbc-muted);font-size:14px;"><?= e(Settings::get('about_vision')) ?></p>
            </div>
            <div class="card">
                <h3>Core Values</h3>
                <ul style="color:var(--bbc-muted);font-size:14px;padding-left:20px;">
                    <?php foreach ($valuesList as $v): ?>
                        <li><?= e($v) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>

        <!-- Administration & Leadership -->
        <div class="card">
            <h3>Administration &amp; Leadership</h3>
            <p style="color:var(--bbc-muted);font-size:14px;margin-bottom:20px;">Our college is led by a dedicated team committed to academic quality and spiritual formation.</p>
            <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(180px,1fr));gap:20px;">
                <?php
                $leaders = [
                    ['name_key'=>'about_principal', 'photo_key'=>'about_principal_photo', 'title'=>'Principal'],
                    ['name_key'=>'about_registrar', 'photo_key'=>'about_registrar_photo', 'title'=>'Academic Registrar'],
                    ['name_key'=>'about_dean',      'photo_key'=>'about_dean_photo',      'title'=>'Dean of Students'],
                    ['name_key'=>'about_chaplain',  'photo_key'=>'about_chaplain_photo',  'title'=>'Chaplain'],
                ];
                foreach ($leaders as $l):
                    $photo = Settings::get($l['photo_key'], '');
                    $name  = Settings::get($l['name_key'], 'To be announced');
                ?>
                <div style="text-align:center;">
                    <?php if ($photo): ?>
                        <img src="<?= e($photo) ?>" alt="<?= e($name) ?>"
                             style="width:180px;height:180px;object-fit:cover;border-radius:50%;border:4px solid var(--bbc-primary);margin-bottom:10px;">
                    <?php else: ?>
                        <div style="width:180px;height:180px;border-radius:50%;background:var(--bbc-border);display:flex;align-items:center;justify-content:center;margin:0 auto 10px;font-size:60px;">👤</div>
                    <?php endif; ?>
                    <p style="font-weight:700;color:var(--bbc-primary);margin-bottom:2px;"><?= e($name) ?></p>
                    <p style="font-size:13px;color:var(--bbc-muted);"><?= e($l['title']) ?></p>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
