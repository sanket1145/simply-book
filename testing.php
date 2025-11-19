<?php
session_start();
require_once 'PHPMailer/src/PHPMailer.php';
require_once 'PHPMailer/src/Exception.php';
require_once 'PHPMailer/src/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;
include("dataconn.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $email = $_POST['TxtEmail'];
    $mail = new PHPMailer(true); // Passing true enables exceptions

    try {
        // Set up your SMTP credentials and settings
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'simplybook24@gmail.com';
        $mail->Password = 'vnei udzw tbjq lxol'; // Update this with your actual Gmail password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS; // Enable TLS encryption, PHPMailer::ENCRYPTION_SMTPS also accepted
        $mail->Port = 587; // TCP port to connect to

        // Set up the email content with HTML formatting
        $mail->setFrom('simplybook24@gmail.com', 'simplybook');
        $mail->addAddress($email);
        $mail->Subject = 'Feedback Form Submission';

        // HTML content for the email
        $htmlBody = "
            <html>
            <head></head>
            <body>
              <p>Feedback form submitted successfully</p>
            </body>
            </html>
        ";

        $mail->Body = $htmlBody;
        $mail->isHTML(true); // Set email format to HTML

        // Send the email
        $mail->send();
        echo '';
    } catch (Exception $e) {
        echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
    }
}

// Close the database connection
$conn->close();
?>