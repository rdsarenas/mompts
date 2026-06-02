<?php
// ══════════════════════════════════════════════════════════════════
// Mompts — Subscribe handler
// Upload this file to the same folder as index.html on Infomaniak
// ══════════════════════════════════════════════════════════════════

// ── CONFIGURATION ─────────────────────────────────────────────────
$notification_email = 'ai.mompts@gmail.com';   // you receive an email for every sign-up
$csv_file           = 'subscribers.csv';        // stored on your server — download via WebFTP
$thank_you_page     = 'thank-you.html';         // redirect after successful sign-up
$site_name          = 'Mompts';
// ──────────────────────────────────────────────────────────────────

// Only accept POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.html');
    exit;
}

// Sanitise inputs
$firstname = isset($_POST['firstname']) ? trim(strip_tags($_POST['firstname'])) : '';
$email     = isset($_POST['email'])     ? trim(strip_tags($_POST['email']))     : '';

// Basic validation
if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header('Location: index.html?error=invalid_email');
    exit;
}
if (empty($firstname)) {
    $firstname = 'Friend';
}

$date = date('Y-m-d H:i:s');
$ip   = $_SERVER['REMOTE_ADDR'] ?? 'unknown';

// ── SAVE TO CSV ────────────────────────────────────────────────────
$new_row    = [$date, $firstname, $email, $ip];
$file_exists = file_exists($csv_file);

$fh = fopen($csv_file, 'a');
if ($fh) {
    // Write header row if file is new
    if (!$file_exists) {
        fputcsv($fh, ['Date', 'First Name', 'Email', 'IP']);
    }
    fputcsv($fh, $new_row);
    fclose($fh);
}

// ── SEND NOTIFICATION EMAIL TO YOU ────────────────────────────────
$subject = "New Mompts subscriber: $firstname";
$message = "
New subscriber on Mompts!

Name:  $firstname
Email: $email
Date:  $date

You can download the full subscriber list (subscribers.csv)
via WebFTP in your Infomaniak panel.
";

$headers  = "From: noreply@mompts.com\r\n";
$headers .= "Reply-To: $email\r\n";
$headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

mail($notification_email, $subject, $message, $headers);

// ── REDIRECT TO THANK-YOU PAGE ─────────────────────────────────────
header("Location: $thank_you_page");
exit;
?>
