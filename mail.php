<?php
extract($_POST);
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

// Create an instance; passing `true` enables exceptions
$mail = new PHPMailer(true);

try {
    // Server settings
    $mail->SMTPDebug = SMTP::DEBUG_SERVER; // Enable verbose debug output
    $mail->isSMTP(); // Send using SMTP
    $mail->Host = 'smtp.gmail.com'; // Set the SMTP server
    $mail->SMTPAuth = true; // Enable SMTP authentication
    $mail->Username = 'example@gmail.com'; // SMTP username
    $mail->Password = ''; // SMTP password (verify App Password)
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS; // Use STARTTLS
    $mail->Port = 587; // TCP port

    // Recipients
    $mail->setFrom('example@gmail.com', 'Alwin Lighting Pvt Ltd');

    // Determine recipients based on spam flag
    $is_spam = ($_POST['is_spam'] === 'true');
    $spam_reason = $_POST['spam_reason'] ?? 'Unknown';
    $body = 'Name: ' . $name . '<br>Email: ' . $email . '<br>Mobile Number: ' . $phone . '<br>Subject: ' . $subject . '<br>Message: ' . $message;

    if ($is_spam) {
        $mail->clearAddresses();
        $mail->addAddress('example@yahoo.com', 'Spam Alert'); // Replace with your spam email
        $mail->Subject = 'Spam Detected on Alwin Lighting Form';
        $mail->Body = $body . '<br><strong>Spam Reason:</strong> ' . $spam_reason;
    } else {
        $mail->clearAddresses();
        // $mail->addAddress('alwyslighting@gmail.com', $name);
        $mail->addAddress('example@yahoo.com', $name);
        $mail->Subject = 'New Enquiry from Alwin Lighting Pvt Ltd';
        $mail->Body = $body;
    }

    // Content
    $mail->isHTML(true); // Set email format to HTML

    $mail->send();
    echo "<script>alert('Email Send Successfully'); window.location.href = 'contact.php'</script>";
} catch (Exception $e) {
    echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
}
?>