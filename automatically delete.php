<?php
include('connection.php');
// Assuming you have already established a connection to your database

// Get the current date
$currentDate = date("Y-m-d");

// SQL query to delete entries where the booking date is less than the current date
$sql = "DELETE FROM barber_book WHERE bookingdate < '$currentDate'";

// Execute the query
if ($conn->query($sql) === TRUE) {
    echo "Entries deleted successfully";
} else {
    echo "Error deleting entries: " . $conn->error;
}

// Close the database connection
$conn->close();
?>
