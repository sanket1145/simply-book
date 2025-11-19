<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Appointment Booking Form</title>
</head>
<body>
    <h2>Appointment Booking Form</h2>
    <form action="book_appointment.php" method="POST">
        <label for="fullname">Full Name:</label>
        <input type="text" id="fullname" name="fullname" required><br><br>
        
        <label for="date">Select Date:</label>
        <input type="date" id="date" name="date" min="<?php echo date('Y-m-d', strtotime('+1 day')); ?>" required><br><br>
        
        <label for="time">Select Time Slot:</label>
        <select name="time" id="time" required>
            <option value="1:00pm-2:00pm">1:00pm-2:00pm</option>
            <option value="1:00pm-2:00pm">5:00pm-7:00pm</option>
            <option value="1:00pm-2:00pm">6:00pm-7:00pm</option>
            <?php
        

            // Get bookings for today
            $today = date('Y-m-d');
            $sql = "SELECT time FROM appointments WHERE date = '$today'";
            $result = $conn->query($sql);
            $bookedSlots = array();
            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    $bookedSlots[] = $row['time'];
                }
            }

            // Define time slots (change as needed)
            $startTime = strtotime('09:00:00');
            $endTime = strtotime('17:00:00');
            $interval = 30 * 60; // 30 minutes

            // Generate available time slots for tomorrow
            $nextDay = strtotime('+1 day');
            for ($i = $startTime; $i < $endTime; $i += $interval) {
                $time = date('H:i', $i);
                if (!in_array($time, $bookedSlots)) {
                    echo "<option value='$time'>$time</option>";
                }
            }

            // Close connection
            $conn->close();
            ?>
        </select><br><br>
        
        <button type="submit">Book Appointment</button>
    </form>
</body>
</html>
