<?php
   include("connection.php");
 if ($_SERVER['REQUEST_METHOD']=='POST')
 {
   $u_Name = $_POST['u_name'];
   $TxtEmail=$_POST['TxtEmail'];
   $phno=$_POST['phno'];
   $u_message=$_POST['u_message'];

   
$sql = "INSERT INTO complainttable (u_name, emailadd, phonenumber, suggestion) VALUES ('$u_Name', '$TxtEmail', '$phno', '$u_message')";

if($conn->query($sql)==true)
{
    echo "<script>
    alert('Form Submitted Successfully');
    </script>";
}
else{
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
    $u_Name = $_POST['u_name'];
    $TxtEmail=$_POST['TxtEmail'];
    $phno=$_POST['phno'];
    $u_message=$_POST['u_message'];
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
        $mail->addAddress('sanketpatil1142005@gmail.com', 'Admin');
        $mail->Subject = 'Complaint Form';

        // HTML content for the email
        $htmlBody = "
            <html>
            <head>
            </head>
            <body>
              <h1><b>complaint Form</b></h1>
              <p>Name= $u_Name</p>
              <p>Email= $TxtEmail</p>
              <p>ph no= $phno</p>
              <p>message=$u_message</p>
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