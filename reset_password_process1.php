<?php
session_start();
include("connection.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $token = $_POST['token'];
    $email = $_POST['email'];
    $newPassword = $_POST['password'];
    $confirmPassword = $_POST['password1'];

    // Validate passwords
    if ($newPassword !== $confirmPassword) {
        echo "Passwords do not match. Please try again.";
        exit();
    }

    // Update the password in the database
    $hashedPassword = $newPassword;
    $updatePasswordQuery = "UPDATE usersignin SET Password1=?, reset_token_hash = NULL, reset_token_expires_at = NULL WHERE emailid =? AND  reset_token_hash= ?";
    $stmtUpdatePassword = $conn->prepare($updatePasswordQuery);
    $stmtUpdatePassword->bind_param("sss", $hashedPassword, $email, $token);

    if ($stmtUpdatePassword->execute()) {
       echo "<script>alert('Password reset successfully. You can now login with your new password.');</script>";
echo '<script>
        setTimeout(function(){
            window.location.href = "User Sign In.php";
        }, 3000);
      </script>';
    } else {
        echo "Error updating password. Please try again. " . $stmtUpdatePassword->error;
    }

    // Close the statement
    $stmtUpdatePassword->close();
} else {
    // Redirect to the form if the user tries to access the processing page directly
    header("Location: reset_password1.php");
    exit();
}

// Close the connection
$conn->close();
?>
