<?php
include('include/connection.php');

// Start session for time tracking
session_start();

// Track submission time
$submit_time = microtime(true);
if (!isset($_SESSION['last_submit_time'])) {
    $_SESSION['last_submit_time'] = 0;
}
$time_since_last = $submit_time - $_SESSION['last_submit_time'];

if (isset($_POST['enquiry'])) {
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $subject = $_POST['subject'];
    $message = $_POST['message'];

    // Enhanced Anti-Spam Checks with Debug
    $is_spam = false;
    $spam_reason = '';

    // 1. Honeypot Check
    $website = $_POST['website'] ?? '';
    if (!empty($website)) {
        $is_spam = true;
        $spam_reason = 'Honeypot field filled (bot detected)';
    }

    // 2. Time-Based Analysis (block < 2 seconds)
    if ($time_since_last > 0 && $time_since_last < 2) {
        $is_spam = true;
        $spam_reason = 'Submission too fast (bot behavior)';
    }
    $_SESSION['last_submit_time'] = $submit_time;

    // 3. Keyword Blacklist (expanded to match your test)
    $spam_keywords = [
        'seo', 'rank', 'google', 'traffic', 'link building', '1st page', 'affordable rates',
        'increase position', 'content strategy', 'backlinks', 'expert', 'services', 'http://', 'https://', 'www\.'
    ];
    $message_lower = strtolower($message);
    foreach ($spam_keywords as $keyword) {
        if (stripos($message_lower, $keyword) !== false) {
            $is_spam = true;
            $spam_reason = 'Spam keyword detected: ' . $keyword;
            break;
        }
    }

    // 4. URL Detection (improved to catch domain mentions)
    if (preg_match('/(http[s]?:\/\/|www\.|[a-zA-Z0-9-]+\.[a-zA-Z]{2,})/', $message)) {
        $is_spam = true;
        $spam_reason = 'URL or domain detected in message';
    }

    // 5. Email Validation
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strpos($email, '@example.com') !== false) {
        $is_spam = true;
        $spam_reason = 'Invalid email format';
    }

    // Debug: Output spam status (remove after testing)
    // echo "Is Spam: " . ($is_spam ? 'Yes' : 'No') . ", Reason: " . $spam_reason . "<br>";

    if (isset($_POST['product']) && $_POST['product'] != '') {
        $product = $_POST['product'];
        $price = $_POST['price'];
        $stmt = mysqli_prepare($con, "INSERT INTO `book_query`(`product`, `name`, `email`, `phone`, `subject`, `message`) VALUES (?, ?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "ssssss", $product, $name, $email, $phone, $subject, $message);
    } else {
        $stmt = mysqli_prepare($con, "INSERT INTO `contact`(`name`, `email`, `phone`, `subject`, `message`) VALUES (?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "sssss", $name, $email, $phone, $subject, $message);
    }
    $res = mysqli_stmt_execute($stmt);
    if ($res) {
        // Pass spam flag to mail.php
        $_POST['is_spam'] = $is_spam ? 'true' : 'false';
        $_POST['spam_reason'] = $spam_reason;
        include 'mail.php';
        header("Location: " . $_GET['HTTP_REFERER'] ?? 'contact.php');
        exit();
    } else {
        echo "Error: " . mysqli_error($con);
    }
    mysqli_stmt_close($stmt);
}

if (isset($_POST['newsletter'])) {
    $email = $_POST['email'];

    $stmt = mysqli_prepare($con, "INSERT INTO `newsletter`(`email`) VALUES (?)");
    mysqli_stmt_bind_param($stmt, "s", $email);
    $res = mysqli_stmt_execute($stmt);
    if ($res) {
        header("Location: " . $_SERVER['HTTP_REFERER']);
        exit();
    } else {
        echo "Error: " . mysqli_error($con);
    }
    mysqli_stmt_close($stmt);
}
?>