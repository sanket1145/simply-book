<?php
 include("connection.php");
 if ($_SERVER['REQUEST_METHOD']=='POST')
 {
   $u_Name =$_POST['u_Name'];
   $phno=$_POST['phno'];
   $TxtEmail=$_POST['TxtEmail'];
   $service=$_POST['service'];
   $answer=$_POST['answer'];
   $u_message=$_POST['u_message'];

   
$sql = "INSERT INTO feedbacktable (u_Name, Phone_Number, Email_Address , Did_you_satisfy_with_our_services, Did_you_get_your_Answer, u_message) VALUES ('$u_Name', '$phno', '$TxtEmail','$service','$answer','$u_message')";

if($conn->query($sql)==true)
{
    echo "<script>
    alert('Form Submitted Successfully');
    </script>";

 }
else
{
    echo "Error";
}
 $conn->close();
 }

?>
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
            <head>
            </head>
            <body>
               <h2>🌟Feedback Submitted Successfully🌟</h2><br>
              <h3>Thank you for sharing your feedback</h3>
              <h3>Your Feedback has been received🚀Thanks a bunch for sharing your thoughts with us. 🙌 We're thrilled to have you on board as we work to make things even better. Your input is gold!</h3><br>
              <h3>I hope you enjoy using our service</h3>
              <h4>Stay awesome,</h4>
              <h4>Simply Book</h4>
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