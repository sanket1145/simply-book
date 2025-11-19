<?php

include('connection.php');
require_once 'PHPMailer.php';
require_once 'Exception.php';
require_once 'SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

$last = $_POST['lastname'];
$first = $_POST['firstname'];
$middle = $_POST['middlename'];
$mobcu = $_POST['mobno'];
$dob = $_POST['dob'];
$gender = $_POST['gender'];
$emailid = $_POST['emailid'];
$typespelist = $_POST['TypeOfSpecialist'];
$reason = $_POST['Reason'];
$date = $_POST['datePicker1'];
$time = $_POST['time'];
$mobad = isset($_POST['sub11']) ? $_POST['sub11'] : '';


$sql="SELECT * FROM doctor_register WHERE mobile='$mobad'";
$all=$conn->query($sql);

while($row=mysqli_fetch_assoc($all))
{
$shopname=$row['shopname'];
$emailid1=$row['email'];
}
// Construct the datetime string
$datetime = $date . ' ' . $time;

// Check for existing bookings on the selected date and time
$query = "SELECT COUNT(*) as count FROM barber_book WHERE bookingdate = '$date' AND slot = '$time' AND mobadmin='$mobad'";
$result = $conn->query($query);
$row = $result->fetch_assoc();
$count = $row['count'];
if(strlen($last)>=3 && strlen($first)>=3 && strlen($middle)>=3 && strlen($mobcu)== 10 )
{

if ($count > 0) {
    echo "<script>alert('The selected time slot is already booked. Please choose another slot.');</script>";
   
} else {
    // Insert the appointment into the database

    $sql = "INSERT INTO barber_book (lastname, firstname, middlename, dob, gender, emailid, mobcustomer, type1, reason, bookingdate, slot, mobadmin,type) 
            VALUES ('$last', '$first', '$middle', '$dob', '$gender', '$emailid', '$mobcu', '$typespelist', '$reason', '$date', '$time', '$mobad','Doctor')";

    if ($conn->query($sql) === TRUE) {
     echo "<script>alert('Appointment booked successfully.');</script>";
     session_start();
       
        
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
             $email = $emailid1;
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
                $mail->Subject = 'Appointment Booking ';
        
                // HTML content for the email
                $htmlBody = "
                    <html>
                    <head></head>
                    <body>
                    <h1><center>Appointment Booked </center></h1><br><br>
                    <h3>Customer Name       : $last $first $middle</h3>
                    <h3>Customer Mobile     : $mobcu</h3>
                    <h3>Shop Name           : $shopname</h3>
                    <h3>Appointment Date    : $date</h3>
                    <h3>Timing              : $time</h3>
                    <h3>Reason              : $reason</h3>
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
        
        
    }
    
}
}
else
{
    echo'<script>alert("1. First , middle and last name must be greater than 2 \n2. Mobile number must be valid")</script>';

}
?>