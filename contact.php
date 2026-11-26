<?php
/**
 * Bishop Balya College — Contact Us Page
 * Physical location, Google Maps integration, inquiry form, and email addresses.
 */
$pageTitle = 'Contact Us';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/Courses.php';

$courses  = (new Courses())->all();
$flash = get_flash();
$formData = $_SESSION['contact_data'] ?? [];
unset($_SESSION['contact_data']);
?>

<section class="page-section">
    <div class="container">
        <h2>Contact Us</h2>
        <p class="subtitle">Get in touch with us — we'd love to hear from you.</p>

        <?php if ($flash): ?>
            <?php foreach ($flash as $type => $message): ?>
                <div class="alert alert-<?= $type === 'error' ? 'error' : 'success' ?>"><?= e($message) ?></div>
            <?php endforeach; ?>
        <?php endif; ?>

        <div class="detail-grid">
            <!-- Contact info + Map -->
            <section class="admin-section">
                <h3>Our Location</h3>
                <table class="detail-table" style="margin-bottom:20px;">
                    <tr><th>Address</th><td><?= e(SITE_ADDRESS) ?></td></tr>
                    <tr><th>General Email</th><td><a href="mailto:<?= e(EMAIL_INFO) ?>"><?= e(EMAIL_INFO) ?></a></td></tr>
                    <tr><th>Admissions Email</th><td><a href="mailto:<?= e(EMAIL_ADMISSIONS) ?>"><?= e(EMAIL_ADMISSIONS) ?></a></td></tr>
                </table>

                <!-- Google Maps embed (Fort Portal City) -->
                <iframe
                    src="https://www.google.com/maps?q=Fort+Portal+City+Uganda&output=embed"
                    width="100%" height="300" style="border:0;border-radius:6px;"
                    loading="lazy" referrerpolicy="no-referrer-when-downgrade">
                </iframe>
            </section>

            <!-- Inquiry form -->
            <section class="admin-section">
                <h3>Send Us a Message</h3>
                <form method="POST" action="process_contact.php">
                    <?= csrf_field() ?>

                    <div class="form-group">
                        <label for="name">Your Name *</label>
                        <input type="text" id="name" name="name"
                               value="<?= e($formData['name'] ?? '') ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="email">Your Email *</label>
                        <input type="email" id="email" name="email"
                               value="<?= e($formData['email'] ?? '') ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="subject">Subject</label>
                        <input type="text" id="subject" name="subject"
                               value="<?= e($formData['subject'] ?? '') ?>">
                    </div>

                    <div class="form-group">
                        <label for="message">Message *</label>
                        <textarea id="message" name="message" rows="5" required><?= e($formData['message'] ?? '') ?></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary btn-block">Send Message</button>
                </form>
            </section>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
