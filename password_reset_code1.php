<?php
session_start();
require_once 'PHPMailer.php';
require_once 'Exception.php';
require_once 'SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;
 include("connection.php");


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];

    // Generating token
    $token = bin2hex(random_bytes(16));
    $token_hash = $token;

    // Setting token expiry time (30 minutes from now)
    $expiry = date("Y-m-d H:i:s", time() + 60 * 60 * 12);

    // Update the database with the token and expiry
    $sql = "UPDATE usersignin SET reset_token_hash  = ?, reset_token_expires_at = ? WHERE emailid = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $token_hash, $expiry, $email);

    if ($stmt->execute()) {
        // Send email with the token using PHPMailer
        $mail = new PHPMailer;

        // Set up your SMTP credentials and settings
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'simplybook24@gmail.com';
        $mail->Password = 'vnei udzw tbjq lxol';
        $mail->SMTPSecure = 'ssl';
        $mail->Port = 465;

        // Set the SMTP class
        $resetLink = "http://localhost/Simply%20Book/reset_password1.php?token=$token&email=$email";

        // Set up the email content with HTML formatting
        $mail->setFrom('simplybook24@gmail.com', 'simplybook');
        $mail->addAddress($email);
        $mail->Subject = 'Password Reset link';

        // HTML content for the email
        $htmlBody = "
            <html>
            <head></head>
            <body>
                <p>Hello,</p>
                <p>Your password reset token is: <strong>$token</strong>.</p>
                <p>Email: $email</p>
                <p>Click the following link to reset your password:<br> <a href=$resetLink >Click Here to reset Password</a></p>
                <p>Thank you!</p>
                <p>This is system generated Email Don't Replay here</p>
            </body>
            </html>
        ";

        $mail->Body = $htmlBody;
        $mail->isHTML(true); // Set email format to HTML

        // Send the email
        if ($mail->send()) {
            echo '<script>alert("Password reset link sent to your email. Redirecting to login page in 5 seconds.");</script>';
            echo '<script>
                    setTimeout(function(){
                        window.location.href = "User Sign In.php";
                    }, 3000);
                  </script>';
        } else {
            echo 'Failed to send email. Please try again.'. $mail->ErrorInfo;
        }
    } else {
        echo "Error updating database. Please try again.";
    }

    // Close the statement
    $stmt->close();
}

// Close the database connection
$conn->close();
?>
