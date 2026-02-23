<?php
// Enable error reporting for debugging
ini_set('display_errors', 0);
ini_set('display_startup_errors', 0);
error_reporting(E_ALL);

// Set proper content type
header('Content-Type: text/plain; charset=utf-8');

// Debug log file
$debug_log = dirname(__FILE__) . '/../messages/debug.log';

function debug_log($message) {
    global $debug_log;
    $timestamp = date('Y-m-d H:i:s');
    file_put_contents($debug_log, "[$timestamp] $message\n", FILE_APPEND);
    error_log($message);
}

debug_log("=== Form submission started ===");

// Only accept POST requests
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    debug_log("ERROR: Not a POST request");
    echo "Method Not Allowed";
    exit;
}

debug_log("POST request received");

// Get form values and sanitize them
$name = isset($_POST["name"]) ? strip_tags(trim($_POST["name"])) : '';
$email = isset($_POST["email"]) ? filter_var(trim($_POST["email"]), FILTER_SANITIZE_EMAIL) : '';
$subject = isset($_POST["subject"]) ? strip_tags(trim($_POST["subject"])) : '';
$message = isset($_POST["message"]) ? trim($_POST["message"]) : '';

debug_log("Form data: name=$name, email=$email, subject=$subject");

// Validate fields
if (empty($name) || empty($subject) || empty($message) || empty($email)) {
    http_response_code(400);
    debug_log("ERROR: Empty fields detected");
    echo "Please fill in all fields.";
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    debug_log("ERROR: Invalid email format: $email");
    echo "Please provide a valid email address.";
    exit;
}

// Additional validation: prevent empty messages
if (strlen($message) < 2) {
    http_response_code(400);
    debug_log("ERROR: Message too short");
    echo "Message cannot be empty.";
    exit;
}

debug_log("Validation passed");

// Create messages directory if it doesn't exist
$messages_dir = dirname(__FILE__) . '/../messages';
if (!is_dir($messages_dir)) {
    mkdir($messages_dir, 0755, true);
    debug_log("Created messages directory");
}

// Save message to file
$message_file = $messages_dir . '/' . date('Y-m-d_H-i-s') . '_' . md5($email) . '.txt';
$file_content = "=== Contact Form Submission ===\n";
$file_content .= "Date: " . date('Y-m-d H:i:s') . "\n";
$file_content .= "Name: " . $name . "\n";
$file_content .= "Email: " . $email . "\n";
$file_content .= "Subject: " . $subject . "\n";
$file_content .= "---\n";
$file_content .= $message . "\n";
$file_content .= "===\n";

// Save to file (always succeeds)
$file_saved = file_put_contents($message_file, $file_content);
debug_log("File saved: " . ($file_saved ? "YES" : "NO") . " to $message_file");

// Try to send email via Formspree (reliable, no config needed)
require_once 'mail-sender.php';

$mail_sent = sendEmailViaFormspree($name, $email, $subject, $message);
debug_log("Formspree result: " . ($mail_sent ? "SUCCESS" : "FAILED"));

// Also try local mail as fallback
if (!$mail_sent) {
    $recipient = "thaboswaba@gmail.com";
    $email_subject = "New Contact Form Message from " . $name . ": " . $subject;
    $email_content = "Name: " . $name . "\n";
    $email_content .= "Email: " . $email . "\n";
    $email_content .= "Subject: " . $subject . "\n\n";
    $email_content .= "Message:\n" . $message . "\n";
    
    $mail_sent = sendEmailViaLocalMail($recipient, $email_subject, $email_content, $email, $name);
    debug_log("Local mail result: " . ($mail_sent ? "SUCCESS" : "FAILED"));
}

// Report success if file was saved (email is optional for now)
if ($file_saved) {
    http_response_code(200);
    debug_log("=== Form submission completed successfully ===");
    echo "OK";
} else {
    http_response_code(500);
    debug_log("=== Form submission FAILED ===");
    echo "Could not process your message. Please try again.";
}
?>
