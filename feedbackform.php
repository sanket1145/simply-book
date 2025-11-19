<!DOCTYPE html>
<?php
session_start();
include("connection.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Getting the submitted email
    $email = $_POST['TxtEmail'] ?? '';

    // Validate email
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "Please enter a valid email address.";
        exit();
    }

    // Check if the email exists in the database
    $checkEmailQuery = "SELECT COUNT(*) AS count FROM feedbacktable WHERE Email_Address = ?";
    $stmtCheckEmail = $conn->prepare($checkEmailQuery);
    $stmtCheckEmail->bind_param("s", $email);
    $stmtCheckEmail->execute();
    $resultCheckEmail = $stmtCheckEmail->get_result();

    $row = $resultCheckEmail->fetch_assoc();
    $count = $row['count'];

    // Close the statement
    $stmtCheckEmail->close();

    if ($count > 0) {
        // Email exists, proceed to password_reset_code.php
        header("email=" . urlencode($email));
        exit();
    } else {
        // Email does not exist, show alert
        echo "Email not found.";
        exit();
    }
}

?>



<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Feedback Form html & css</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
  <script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.slim.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
  <link rel="stylesheet" href="style1.css">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
  </head>
  <body>
          <div class="container feedback-form">
            <div class="feedback-img">
                <img src="download.jpg" alt="">
            </div>
            <form action="feddbackdatabase.php" method="POST">
                <h3>Drop Us A Feedback</h3>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <input type="text" name="u_Name" class="form-control" placeholder="Your Name">
                        </div>
                    <div class="form-group">
                        <input type="number" name="phno" class="form-control" placeholder="Your Phone Number">
                    </div>
                    <div class="form-group">
                        <p>Did you Get Your Answer?</p>
                        Yes<input type="radio" name="answer" value='Yes'>
                        No<input type="radio"  name="answer" value='No'>
                    </div>
                    <textarea name="u_message" class="form-control" placeholder="You Message or Suggestion" style="width: 600px;height: 150px;margin-bottom: 8px;"></textarea>
                     <div class="form-group">
                        <input type="submit" name="btnsubmit" class="btnFeedback" value="Send Feedback" style="outline: none;">
                     </div>
                    </div>
                <div class="col-md-6">
                    <div class="form-group">
                     <input type="text" name="TxtEmail" class="form-control" placeholder="Enter Email Address">
                     <p>Did You Satisfy with Our Services?</p>
                     Yes<input type="radio" name="service" value='Yes'>
                     No<input type="radio" name="service" value='No'>
                    </div>
                   
                </div>
                </div>
            </form>
          </div>


  </body>
</html>