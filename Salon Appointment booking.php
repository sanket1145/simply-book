<!DOCTYPE html>
<?php
      include("connection.php");

      if($_SERVER['REQUEST_METHOD']=='POST')
      {
        $lastname=$_POST['lastname'];
        $firstname=$_POST['firstname'];
        $middlename=$_POST['middlename'];
        $dob=$_POST['dob'];
        $emailid=$_POST['emailid'];
        $mobno=$_POST['mobno'];
        $service=$_POST['service'];  
        $date=$_POST['date'];
        $time=$_POST['time'];

        $sql="insert into salon(lastname,firstname,middlename,dob,emailid,mobno,service,date,time)values(' $lastname','$firstname','$middlename','$dob','$emailid','$mobno','$service','$date','$time')";
        $result=mysqli_query($conn,$sql);
        if($result)
        {
            echo "";
        }
        else{
            echo("Connection failed: ");
        }
      }
    ?>

<head>
  
    <title>SalonShop appointment booking form</title>
    <style>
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
         *{
            margin: 10px;
            padding: 7;
            box-sizing: border-box;
            font-family: "Poppins", sans-serif;
         }
         body{
            height: 100vh;
            align-items: center;
            justify-content: center;
            background-color: skyblue ;
        }
        button :hover{
         
         color: orange;

       }
       input:focus{
            box-shadow: 0 0 8px 0 dodgerblue;
            
        }
        input{
            border-radius: 10px;
         
        }
        select:focus{
            box-shadow: 0 0 8px 0 dodgerblue;
        }
        select{
            border-radius: 10px;
          
        }

        button{
            height: 40px;
            margin: 5px 0px;
            width: 200px;
            border-radius: 5px;
            box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.19),0 6px 20px 0 rgba(0, 0, 0, 0.19) ;
            background-color: #0171d3;
            color: white;
            font-size: 15px;
            box-shadow: 0 0 8px 0 dodgerblue;
        }
        .size{
            font-size: 25px;
            font-family: 'Franklin Gothic Medium', 'Arial Narrow', Arial, sans-serif;
            color: white;
            margin: 10px;
        }
    </style>
   
</head>
<body>
<div>
        <div class="wave"></div>
        <div class="wave"></div>
        <div class="wave"></div>
    </div>
        <div class="size" >
        <center><h1>SalonShop Appointment Booking Form</h1></center><br><br>
        </div>
        <form method="POST">
        <div class="container" margin-top: -30px; style=" margin-top:-40px ;display: block; padding: 1em;border-radius: 30px; border: 3px solid black;background-color: white; margin-left: 230px; margin-bottom: 2px; height: 900px; width: 1000px;">

        <label style="margin-left: 43px;"> <b>Enter Your Full Name:</b><br></label> 
        <input type="text" id="t1" name="lastname" placeholder="last name" style="  margin: 8px 50px;height:35px;width: 250px;padding:7px;cursor: pointer;box-shadow: 0 0 8px 0 dodgerblue;border: none;"> <input type="text" id="t2"  name="firstname" placeholder="first name" style="  margin: 5px 0px;height:35px;width: 250px;padding:7px;cursor: pointer;box-shadow: 0 0 8px 0 dodgerblue;border: none;box-shadow: 0 0 8px 0 dodgerblue;border: none;">  <input type="text" id="t3"  name="middlename" placeholder="middle name" style="  margin: 5px 50px;height:35px;width: 250px;padding:7px;cursor: pointer;box-shadow: 0 0 8px 0 dodgerblue;border: none;"><br><br><br> 

        <label style="margin-left: 43px;"><b>Enter Date Of Birth:</b><br></label> 
        <input type="date" id="t4"  name="dob" style="  margin: 8px 50px;height:35px;width: 250px;padding:7px;cursor: pointer;box-shadow: 0 0 8px 0 dodgerblue;border: none;"><br><br><br> 

        <label style="margin-left: 43px;"><b>Enter Your Email Id:</b><br></label> 
        <input type="email" id="t5"  name="emailid" style="  margin: 8px 50px;height:35px;width: 250px;padding:7px;cursor: pointer;box-shadow: 0 0 8px 0 dodgerblue;border: none;"><br><br><br> 

        <label style="margin-left: 43px;"><b>Enter Your Mobile No:</b><br></label> 
        <input type="number" id="t6"  name="mobno" style="  margin: 8px 50px;height:35px;width: 250px;padding:7px;cursor: pointer;box-shadow: 0 0 8px 0 dodgerblue;border: none;"><br><br><br>  

        <label style="margin-left: 43px;"><b>Select Your Service:</b><br></label> 
        <select id="t7" name="service" style="margin: 5px 50px; height: 35px; padding: 7px;width: 250px;cursor: pointer;box-shadow: 0 0 8px 0 dodgerblue;border: none;">
            <option value="Hair Cut">Hair cut</option>
            <option  value=" Stylish Hair Cut">stylish hair cut</option>

        </select>  <br><br><br> 

        <label style="margin-left: 43px;"><b>Select Date of Appointment:</b><br></label> 
        <input type="date" id="t8" name=" date" style="  margin: 8px 50px;height:35px;width: 250px;padding:7px;cursor: pointer;box-shadow: 0 0 8px 0 dodgerblue;border: none;"><br><br><br> 

        <label style="margin-left: 43px;"><b>Select Appointment Time Slot:</b><br></label> 
        <select id="t9" name="time" style="margin: 8px 50px; height: 35px; padding: 7px;width: 250px;cursor: pointer;box-shadow: 0 0 8px 0 dodgerblue;border: none;">
            <option value="8:00am-9:00am">8:00am-9:00am</option>
            <option  value="9:00am-10:00am">9:00am-10:00am</option>
            <option  value="10:00am-11:00am">10:00am-11:00am</option>
        </select><br><br><br> 

       <center>
            <input id="t10" type="checkbox" style="height: 2em; width: 2em; vertical-align: middle;">
            <label for="t10"><b>I Accept the terms and Conditions</b></label>
       </center> 
       <center><button type="submit"><b>Book Appointment</b></button></center> 
    </form>
    </div>
</body>
</html>