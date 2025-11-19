<?php


include('connection.php');
$currentDate = date("Y-m-d");

$sql = "DELETE FROM barber_book WHERE bookingdate < '$currentDate'";
$result=$conn->query($sql);


$conn->close();
?>