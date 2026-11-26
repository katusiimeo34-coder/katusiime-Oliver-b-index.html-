<?php
/**
 * Bishop Balya College — Faculties & Programs Page
 * Dynamically reads faculties and courses from the database.
 */
$pageTitle = 'Faculties & Programs';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/Faculties.php';
require_once __DIR__ . '/includes/Courses.php';

$facultyModel = new Faculties();
$courseModel  = new Courses();

$faculties = $facultyModel->all();
?>

<section class="page-section">
    <div class="container">
        <h2>Faculties &amp; Programs</h2>
        <p class="subtitle">A detailed breakdown of course offerings across all our faculties.</p>

        <?php foreach ($faculties as $f): ?>
            <?php $courses = $courseModel->byFaculty($f['faculty_id']); ?>
            <div id="faculty-<?= $f['faculty_id'] ?>" class="card" style="margin-bottom:24px;">
                <h3 style="color:var(--bbc-primary);margin-bottom:8px;"><?= e($f['faculty_name']) ?></h3>
                <p style="color:var(--bbc-muted);font-size:14px;margin-bottom:16px;"><?= e($f['description'] ?? '') ?></p>

                <?php if (!empty($courses)): ?>
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Course</th>
                                <th>Award Type</th>
                                <th>Duration</th>
                                <th>Apply</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($courses as $c): ?>
                            <tr>
                                <td><?= e($c['course_name']) ?></td>
                                <td><?= e($c['award_type']) ?></td>
                                <td><?= e($c['duration'] ?? '—') ?></td>
                                <td><a href="admissions.php?course=<?= $c['course_id'] ?>" class="btn btn-sm">Apply</a></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p style="color:var(--bbc-muted);font-style:italic;">No courses listed yet.</p>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
