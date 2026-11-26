<?php
/**
 * Bishop Balya College — Contact Form Handler
 * Validates and processes inquiry form submissions from contact.php.
 * For now, emails are logged — configure mail() or PHPMailer for live sending.
 */
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Only accept POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('contact.php');
}

// CSRF verification
if (!csrf_verify($_POST['csrf_token'] ?? '')) {
    set_flash('error', 'Invalid session token. Please try again.');
    redirect('contact.php');
}

// ---- Collect and sanitise input ----
$name    = clean($_POST['name'] ?? '');
$email   = clean($_POST['email'] ?? '');
$subject = clean($_POST['subject'] ?? '');
$message = clean($_POST['message'] ?? '');

// ---- Server-side validation ----
$errors = [];

if ($name === '') {
    $errors[] = 'Your name is required.';
}
if ($email === '') {
    $errors[] = 'Your email is required.';
} elseif (!valid_email($email)) {
    $errors[] = 'Please enter a valid email address.';
}
if ($message === '') {
    $errors[] = 'A message is required.';
}

if (!empty($errors)) {
    set_flash('error', implode(' ', $errors));
    $_SESSION['contact_data'] = compact('name', 'email', 'subject', 'message');
    redirect('contact.php');
}

// ---- Process the inquiry ----
// In production, send an email to EMAIL_INFO using mail() or PHPMailer.
// For now, log it so the admin can review inquiries.
$logEntry = sprintf(
    "[%s] From: %s <%s> | Subject: %s | Message: %s\n",
    date('Y-m-d H:i:s'),
    $name,
    $email,
    $subject ?: '(no subject)',
    $message
);
error_log("BBC Contact inquiry: " . $logEntry, 3, __DIR__ . '/storage/contact_inquiries.log');

set_flash('success', "Thank you, $name! Your message has been received. We'll respond to $email soon.");
redirect('contact.php');
