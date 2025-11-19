<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "maindb";



// Create a connection to the database
$conn = new mysqli($servername, $username, $password, $dbname,3306);

// Check the connection
if ($conn->connect_error) {
    echo("Connection failed: " . $conn->connect_error);
}
else{
   echo "";
}


/*if(strlen($lastname)>=2 && strlen($firstname)>=2 && strlen($middlename)>=2 && strlen($mobile)== 10 && strlen($shopname)>=2 && strlen($address)>2)
        {
        $query="insert into barber_register (lastname,firstname,middlename,dob,gender,email,mobile,shopname,shopaddress,shopcity,ownerimg) values('$lastname','$firstname',' $middlename','$dob','$emaili','$mobile','$shopname','$address','$city','$gender','$images')";
           $fire=mysqli_query($conn,$query);
           if($fire)
           {
              move_uploaded_file($temp_own_photo, $folder.$own_photo);
              move_uploaded_file($temp_workshop_photo, $folder.$workshop_photo);
              move_uploaded_file($temp_workimg1_photo, $folder.$workimg1_photo);
              move_uploaded_file($temp_workimg2_photo, $folder.$workimg2_photo);
              move_uploaded_file($temp_adhar_photo, $folder.$adhar_photo);
              move_uploaded_file($temp_pan_photo, $folder.$pan_photo);
              move_uploaded_file($temp_index_photo, $folder.$index_photo);
              

            
           }       
           else
           {
         
           }  
        }
        else
        {
            echo'<script>  alert("1. Firstname , Lastname and middlename must be greater than \n2. Mobile number must be valid   ")</script>';

        }    
        
        
            echo'<script>alert("1. First , middle and last name must be greater than 2 \n2. shop address and shop name must be greater than 2 \n3. Mobile number must be valid")</script>';
*/

?>
 