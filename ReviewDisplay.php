<?php
include('connection.php');

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch feedback data from the database
$sql = "SELECT * FROM  feedbacktable";
$result = $conn->query($sql);


?>


<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <title>Testimonial HTML</title>
        <link rel="stylesheet" href="style.css">
        
        <!--Fav-icon------------------------------>
<link rel="shortcut icon" href="images/fav-icon.png"/>
<!--poppins-font-family------------------->
<link rel="preconnect" href="https://fonts.gstatic.com">
<link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
<!--using-Font-Awesome-------------------->
<script src="https://kit.fontawesome.com/c8e4d183c2.js" crossorigin="anonymous"></script>
</head>
    </head>
    <body>
        <section id="testimonials">
            <div class="testimonial-heading">
                <span>Comments</span>
                <h1>Client Reviews</h1>
                <h2>What our Clients says about us!!!</h2>
            </div>

            <!--testimonials-box-contaner-->
            <div class="testimonial-box-container">
<?php {
            if ($result->num_rows > 0) {
                // Output data of each row
                while ($row = $result->fetch_assoc()) { 

?>
                <!--Box-1-->
                <div class="testimonial-box">
                    <!--top-->
                    <div class="box-top">
                        <!--profile-->
                        <div class="profile"></div>
                        <!--img-->
                        <div class="profile-img">
                            <img src="images/c-1.jpg" />
                        </div>
                        <!--name-and-username-->
                        <div class="name-user">
                            <strong><?php echo $row['u_Name']; ?></strong>
                            <span><?php echo $row['Email_Address']; ?></span>
                            
                        </div>

                        <!--reviews-->
                        <div class="reviews"></div>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="far fa-star"></i>
                    </div>
                

                <!--Comments-->
                <div class="client-comment">
                    <p><?php echo $row['u_message'];  ?></p>
                </div>
            </div>

             
             
         <?php      
                }
            } else {
                echo "No feedback available.";
            }

            // Close the database connection
            $conn->close();
        
        }?>
            </div>
        </section>
    </body>
    </html>