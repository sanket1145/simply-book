<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Appointment Booking System</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
        }
        .container {
            max-width: 800px;
            margin: 20px auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        h1 {
            text-align: center;
        }
        .appointment-list {
            margin-top: 20px;
        }
        .appointment-item {
            padding: 10px;
            border-bottom: 1px solid #ccc;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>My Appointments</h1>
        <div class="appointment-list">
            <?php
            include('connection.php');
            session_start();

            if (!isset($_SESSION['username'])) {
                header("Location: schedule user sign in.php.php");
                exit();
            }

            
            $username = $_SESSION['username'];

            // Retrieve schedule for the logged-in user
            $sql = "SELECT date, time, shop_name FROM barber_bppk INNER JOIN users ON appointments.user_id = users.id WHERE users.username='$username'";
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                // Output data of each row
                while($row = $result->fetch_assoc()) {
                    echo "<div class='appointment-item'>";
                    echo "<strong>Date:</strong> " . $row["date"]. " - <strong>Time:</strong> " . $row["time"]. " - <strong>Shop Name:</strong> " . $row["shop_name"];
                    echo "</div>";
                }
            } else {
                echo "No appointments scheduled.";
            }

            $conn->close();
            ?>
        </div>
    </div>
</body>
</html>
