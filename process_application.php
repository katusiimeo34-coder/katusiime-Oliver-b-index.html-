<?php
/**
 * Bishop Balya College — Public Application / Registration Form Handler
 * Receives POST from the Admissions page, validates, and inserts into the database.
 */
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/db_connect.php';
require_once __DIR__ . '/includes/Applications.php';
require_once __DIR__ . '/includes/Courses.php';

// Start session for CSRF + flash messages
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Only accept POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('admissions.php');
}

// CSRF verification
if (!csrf_verify($_POST['csrf_token'] ?? '')) {
    set_flash('error', 'Invalid session token. Please try again.');
    redirect('admissions.php');
}

// ---- Collect and sanitise input ----
$full_name = clean($_POST['full_name'] ?? '');
$email     = clean($_POST['email'] ?? '');
$phone     = clean($_POST['phone'] ?? '');
$course_id = (int) ($_POST['course_id'] ?? 0);

// ---- Server-side validation ----
$errors = [];

if ($full_name === '') {
    $errors[] = 'Full name is required.';
}
if ($email === '') {
    $errors[] = 'Email is required.';
} elseif (!valid_email($email)) {
    $errors[] = 'Please enter a valid email address.';
}
if ($phone !== '' && !valid_phone($phone)) {
    $errors[] = 'Please enter a valid phone number (e.g. +256 700 000 000).';
}
if ($course_id === 0) {
    $errors[] = 'Please select a course.';
} else {
    // Verify the course actually exists
    $courseModel = new Courses();
    $course = $courseModel->find($course_id);
    if (!$course) {
        $errors[] = 'Selected course does not exist.';
    }
}

// ---- If errors, send back with flash messages ----
if (!empty($errors)) {
    set_flash('error', implode(' ', $errors));
    // Preserve user input for the form
    $_SESSION['form_data'] = compact('full_name', 'email', 'phone', 'course_id');
    redirect('admissions.php');
}

// ---- Insert into database via model (prepared statements) ----
try {
    $appModel = new Applications();
    $newId = $appModel->create([
        'full_name' => $full_name,
        'email'     => $email,
        'phone'     => $phone,
        'course_id' => $course_id,
    ]);

    // Clear preserved form data
    unset($_SESSION['form_data']);

    set_flash('success', "Thank you, $full_name! Your application has been submitted. We will contact you at $email.");
    redirect('admissions.php');
} catch (PDOException $e) {
    error_log('Application submission failed: ' . $e->getMessage());
    set_flash('error', 'Something went wrong. Please try again later.');
    redirect('admissions.php');
}
