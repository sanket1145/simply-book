<?php
include("connection.php");
require_once 'PHPMailer.php';
require_once 'Exception.php';
require_once 'SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;
if(isset($_POST['sub']))
{
    $email;
    $fname;
    $mname;
    $lname;
    $slot11;
    $bookingdate;
    $mobilecustomer;
    $mob=$_POST['mobadmin'];
    $type=$_POST['ty'];
    $slot=$_POST['sl'];
    $mobcustomer=$_POST['mobcu'];

    $sql1="select * from adminsignin where mobile='$mob'";
    $result1=$conn->query($sql1);
    

     $sql6="select * from barber_book where mobcustomer='$mobcustomer' and type='$type' and slot='$slot'";
     $result6=$conn->query($sql6);
     if($result6->num_rows > 0)
     {
         $row=$result6->fetch_assoc();
         $fname=$row['firstname'];
         $mname=$row['middlename'];
         $lname=$row['lastname'];
         $slot11=$row['slot'];
         $mobilecustomer=$row['mobcustomer'];
         $bookingdate=$row['bookingdate'];
     }



    $sql="delete from barber_book where mobadmin='$mob' and type='$type' and slot='$slot'";
    if($conn->query($sql)===TRUE){

        session_start();
       
        
    if($result1->num_rows > 0)
    {
        $row=$result1->fetch_assoc();
        $email=$row['emailid'];
    }
    

        if ($_SERVER["REQUEST_METHOD"] == "POST") {
          $email1 = $email;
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
                $mail->addAddress($email1);
                $mail->Subject = 'Appointment Cancelling ';
        
                // HTML content for the email
                $htmlBody = "
                    <html>
                    <head></head>
                    <body>
                    <h1><center>Appointment Canceled </center></h1><br><br>
                    <h3>Customer Name       : $lname $fname $mname</h3>
                    <h3>Customer Mobile     : $mobilecustomer</h3>
                    <h3>Appointment Date    : $bookingdate</h3>
                    <h3>Timing              : $slot11</h3>
                    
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
        
        echo "<script>alert('Appointment Canceled Successfully')</script>";
    }
    

       
    }

    




?>