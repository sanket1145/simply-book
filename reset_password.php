<?php
session_start();
error_reporting(0);
include("connection.php");

if ($_SERVER["REQUEST_METHOD"] == "GET") {
    // Getting email and token from URL parameters
    $email = $_GET['email'];
    $token = $_GET['token'];

    // Validate email and token
    if (empty($email) || empty($token)) {
        echo 'Invalid request. Email and token are required.';
        exit();
    }

    // Check if the reset token is valid
    $checkTokenQuery = "SELECT * FROM adminsignin WHERE emailid = ? AND reset_token_hash =? AND reset_token_expires_at > NOW()";
    $stmtCheckToken = $conn->prepare($checkTokenQuery);
    $stmtCheckToken->bind_param("ss", $email, $token);
    $stmtCheckToken->execute();
    $resultCheckToken = $stmtCheckToken->get_result();

    if ($resultCheckToken->num_rows > 0) {
        // Display the password reset form
        // You can include the HTML form code here
    } else {
        echo 'Invalid or expired reset token.';
    }

    // Close the statement
    $stmtCheckToken->close();
} elseif ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Getting email and token from the form
    $email = $_POST['email'];
    $token = $_POST['token'];
    $newPassword = $_POST['password'];
    $confirmPassword = $_POST['password1'];

    // Validate passwords
    if ($newPassword !== $confirmPassword) {
        echo "Passwords do not match. Please try again.";
        exit();
    }

    // Update the password in the database
    $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
    $updatePasswordQuery = "UPDATE adminsignin SET password1='$newPassword', reset_token_hash = NULL, reset_token_expires_at = NULL WHERE emailid =? AND  reset_token_hash =?";
    $stmtUpdatePassword = $conn->prepare($updatePasswordQuery);
    $stmtUpdatePassword->bind_param("sss", $confirmPassword, $email, $token);

    if ($stmtUpdatePassword->execute()) {
        echo "Password reset successfully. You can now <a href='AdminSignIn.php'>login</a> with your new password.";
    } else {
        echo "Error updating password. Please try again. " . $stmtUpdatePassword->error;
    }

    // Close the statement
    $stmtUpdatePassword->close();
} else {
    echo 'Invalid request.';
}

// Close the connection
$conn->close();
?>

<!DOCTYPE html>
    <head>
   
        <title>Forgot Password</title>
<style>
*{
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Poppins', sans-serif;
}
body {
    margin: auto;
    font-family: -apple-system, BlinkMacSystemFont, sans-serif;
    overflow: auto;
    background: linear-gradient(315deg, rgba(101,0,94,1) 3%, rgba(60,132,206,1) 38%, rgba(48,238,226,1) 68%, rgba(255,25,25,1) 98%);
    animation: gradient 15s ease infinite;
    background-size: 400% 400%;
    background-attachment: fixed;
}

@keyframes gradient {
    0% {
        background-position: 0% 0%;
    }
    50% {
        background-position: 100% 100%;
    }
    100% {
        background-position: 0% 0%;
    }
}

.wave {
    background: rgb(255 255 255 / 25%);
    border-radius: 1000% 1000% 0 0;
    position: fixed;
    width: 200%;
    height: 12em;
    animation: wave 10s -3s linear infinite;
    transform: translate3d(0, 0, 0);
    opacity: 0.8;
    bottom: 0;
    left: 0;
    z-index: -1;
}

.wave:nth-of-type(2) {
    bottom: -1.25em;
    animation: wave 18s linear reverse infinite;
    opacity: 0.8;
}

.wave:nth-of-type(3) {
    bottom: -2.5em;
    animation: wave 20s -1s reverse infinite;
    opacity: 0.9;
}

@keyframes wave {
    2% {
        transform: translateX(1);
    }

    25% {
        transform: translateX(-25%);
    }

    50% {
        transform: translateX(-50%);
    }

    75% {
        transform: translateX(-25%);
    }

    100% {
        transform: translateX(1);
    }
}
.container{
    height: 100vh;
    width: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
  
    column-gap: 60px;
}
.form{
    position: absolute;
    max-width: 430px;
    width: 100%;
    padding: 30px;
    border-radius: 6px;
    background: whitesmoke;
    border-radius: 30px;
    box-shadow: 0 0 8px 0 rgb(2, 12, 22);
}
header{
    font-size: 30px;
    font-weight: 600;
    color: #232836;
    text-align: center;
}
form{
    margin-top: 30px;
  
}
.form .field{
    position: relative;
    height: 50px;
    width: 100%;
    margin-top: 20px;
    border-radius: 6px;
}
.field input,
.field button{
    height: 100%;
    width: 100%;
    border: none;
    font-size: 16px;
    font-weight: 400;
    border-radius: 6px;
}
.field input{
    outline: none;
    padding: 0 15px;
    border: 1px solid#CACACA;
}
.field input:focus{
    border-bottom-width: 2px;
    border-color: dodgerblue;
    box-shadow: 0 0 8px 0 dodgerblue;
}
.eye-icon{
    position: absolute;
    top: 50%;
    right: 10px;
    transform: translateY(-50%);
    font-size: 18px;
    color: #8b8b8b;
    cursor: pointer;
    padding: 5px;
}
.field button{
    color: white;
    background-color: #0171d3;
    transition: all 0.3s ease;
    cursor: pointer;
	font-family: bold;
}
.field button:hover{
    background-color: #016dcb;
}
.form-link{
    text-align: center;
    margin-top: 10px;
}
.form-link span,
.form-link a{
    font-size: 14px;
    font-weight: 400;
    color: #232836;
}
.form a{
    color: #0171d3;
    text-decoration: none;
}
.form-content a:hover{
    text-decoration: underline; 
}
</style>              
       
                        
    </head>
    <body>
	 <div>
        <div class="wave"></div>
        <div class="wave"></div>
        <div class="wave"></div>
		</div>
        <section class="container forms">
            <div class="form login">
                <div class="form-content">
                    <header><b>Forgot Password</b></header>
                    <form method="post" action="reset_password_process.php">
                    <input type="hidden" name="token" value="<?php echo $token; ?>">
                    <input type="hidden" name="email" value="<?php echo $email; ?>">
                        <div class="field input-field"> 
                            <input type="password" placeholder=" Enter New Password" class="password" id="t2" name="password" required>
                            <i class='bx bx-hide eye-icon'></i>
                        </div>
                        <div class="field input-field"> 
                            <input type="password" placeholder="Confirm New Password" class="password" id="t2" name="password1" required>
                            <i class='bx bx-hide eye-icon'></i>
                        </div>
                        <div class="field button-field">
                            <button type="submit" name="submit"><h3><b>Forgot Password</b></h3></button>
                        </div>
                    </form>

                    <div class="form-link">
                        <span>Click To Sign In Again <a href="AdminSignIn.php" class="link signup-link">Sign In</a></span>
                    </div>
                </div>


            </div>
        </section>
    </body>
</html>