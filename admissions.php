<?php
/**
 * Bishop Balya College — Admissions / Student Portal
 * Online application form that submits to process_application.php.
 */
$pageTitle = 'Admissions';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/Courses.php';
require_once __DIR__ . '/includes/Faculties.php';

$courseModel  = new Courses();
$facultyModel = new Faculties();

$courses   = $courseModel->all();
$faculties = $facultyModel->all();

// Preserve form data on validation error
$formData = $_SESSION['form_data'] ?? [];
unset($_SESSION['form_data']);

// Pre-select course if passed via ?course=ID query param
$preselectCourse = (int) ($_GET['course'] ?? 0);
if ($preselectCourse > 0) {
    $formData['course_id'] = $preselectCourse;
}

$flash = get_flash();
?>

<section class="page-section">
    <div class="container" style="max-width:680px;">
        <h2>Admissions &amp; Online Application</h2>
        <p class="subtitle">Apply for a course or submit an inquiry. We'll get back to you by email.</p>

        <?php if ($flash): ?>
            <?php foreach ($flash as $type => $message): ?>
                <div class="alert alert-<?= $type === 'error' ? 'error' : 'success' ?>"><?= e($message) ?></div>
            <?php endforeach; ?>
        <?php endif; ?>

        <div class="card">
            <form method="POST" action="process_application.php">
                <?= csrf_field() ?>

                <div class="form-group">
                    <label for="full_name">Full Name *</label>
                    <input type="text" id="full_name" name="full_name"
                           value="<?= e($formData['full_name'] ?? '') ?>" required>
                </div>

                <div class="form-group">
                    <label for="email">Email Address *</label>
                    <input type="email" id="email" name="email"
                           value="<?= e($formData['email'] ?? '') ?>" required>
                </div>

                <div class="form-group">
                    <label for="phone">Phone Number</label>
                    <input type="text" id="phone" name="phone"
                           value="<?= e($formData['phone'] ?? '') ?>"
                           placeholder="+256 700 000 000">
                </div>

                <div class="form-group">
                    <label for="faculty_filter">Filter by Faculty</label>
                    <select id="faculty_filter" onchange="filterCourses()">
                        <option value="">All Faculties</option>
                        <?php foreach ($faculties as $f): ?>
                            <option value="<?= $f['faculty_id'] ?>"><?= e($f['faculty_name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="course_id">Select Course *</label>
                    <select id="course_id" name="course_id" required>
                        <option value="">— Select a course —</option>
                        <?php foreach ($courses as $c): ?>
                            <option value="<?= $c['course_id'] ?>"
                                    data-faculty="<?= $c['faculty_id'] ?>"
                                    <?= ($formData['course_id'] ?? 0) == $c['course_id'] ? 'selected' : '' ?>>
                                <?= e($c['course_name']) ?> (<?= e($c['award_type']) ?>, <?= e($c['duration'] ?? '—') ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary btn-block">Submit Application</button>
            </form>
        </div>

        <p style="text-align:center;margin-top:16px;color:var(--bbc-muted);font-size:14px;">
            Questions? Email <a href="mailto:<?= e(EMAIL_ADMISSIONS) ?>"><?= e(EMAIL_ADMISSIONS) ?></a>
        </p>
    </div>
</section>

<script>
function filterCourses() {
    var facultyId = document.getElementById('faculty_filter').value;
    var courseSelect = document.getElementById('course_id');
    var options = courseSelect.querySelectorAll('option[data-faculty]');

    options.forEach(function(opt) {
        if (!facultyId || opt.dataset.faculty === facultyId) {
            opt.style.display = '';
        } else {
            opt.style.display = 'none';
        }
    });

    // Reset selection if hidden
    var selected = courseSelect.options[courseSelect.selectedIndex];
    if (selected && selected.dataset.faculty && selected.dataset.faculty !== facultyId && facultyId) {
        courseSelect.value = '';
    }
}
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
