<?php
include('connection.php');

// Get username and password from form
$username = $_POST['username'];
$password = $_POST['password'];

// Query database for user
$sql = "SELECT * FROM usersignin WHERE emailid='$username' AND password1='$password'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    // User found, set session variable
    $_SESSION['username'] = $username;
    
    header("Location: schedule.php");
} else {
    // Invalid login, redirect back to login page
    
}

$conn->close();
?>
