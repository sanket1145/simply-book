
<?php
include('connection.php');
if(isset($_POST['sub1']))
{
   $mob=$_POST["sub1"];
   
   $sql="SELECT * FROM doctor_register WHERE mobile='$mob'";
   $all=$conn->query($sql);
   

?>
<html>
 
 
 
 
  <head>
    <title>doctor Appointment Booking form</title>
    <style>
         *{
            margin: -4px;
            padding: 7;
            box-sizing: border-box;
            font-family: "Poppins", sans-serif;
         }
       body{
            height: 100vh;
           
            align-items: center;
            justify-content: center;
          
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
        button :hover{
         
         color: orange;

        }
        button{
            height: 40px;
            margin: 5px 0px;
            width: 200px;
            border-radius: 5px;
            box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.19),0 6px 20px 0 rgba(0, 0, 0, 0.19) ;
            background-color: #0171d3;
            color: white;
            font-size:15px;
            box-shadow: 0 0 8px 0 dodgerblue;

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
        .size{
            font-size: 25px;
            font-family: 'Franklin Gothic Medium', 'Arial Narrow', Arial, sans-serif;
            color: white;
        }
        
     
    </style>
</head>
<body>
    <div class="size" >
    <center><h1>Doctor Appointment Booking Form</h1></center>
    </div>
     <div>
        <div class="wave"></div>
        <div class="wave"></div>
        <div class="wave"></div>
    </div>

       
        <div class="container" style=" align-items:center; justify-content: center;display: block; padding: 1em;border-radius: 40px; border: 3px solid black;background-color: white; margin-left: 230px; margin-top: 40px; margin-bottom: 2px; height: 840px; width: 1020px;">
      <form action="doctor book insert.php" method="POST">
       <Label style="margin-left: 43px; "> <b>Enter Your Full Name:</b><br> </Label>
        <input type="text" id="t1" name="lastname" placeholder="last name"  style="margin: 8px 50px;height:35px;width:250px;padding:7px; cursor: pointer; box-shadow: 0 0 8px 0 dodgerblue;border: none;" required> <input type="text" id="t2" name="firstname" placeholder="first name" style="margin: 5px 0px;height:35px;width:235px;padding:7px; cursor: pointer; box-shadow: 0 0 8px 0 dodgerblue;border: none;"required>  <input type="text" id="t3" name="middlename" placeholder="middle name" style="margin: 5px 50px;height:35px;width:250px;padding:7px; cursor: pointer; box-shadow: 0 0 8px 0 dodgerblue;border: none;" required ><br><br><br>

        <label style="margin-left: 43px;"><b>Enter Date Of Birth:</b> </label>  <label style="margin-left: 235px;"> <b>Select Your Gender:</b></label><br>
        <input type="date" id="t4" name="dob" style="margin: 8px 50px;height:35px;width:250px;padding:7px; cursor: pointer;box-shadow: 0 0 8px 0 dodgerblue;border: none;" required>
        <input type="radio" value="Male" name="gender" id="t5" style="margin-left: 60px;height: 2em; width: 2em; vertical-align: middle;margin-left: 105px; cursor: pointer; " required>
        <label for="t5" ><b>Male</b></label>
        <input type="radio" value="Female"  name="gender" id="t6" style="margin-left: 30px;height: 2em; width: 2em; vertical-align: middle; cursor: pointer;" required>
        <label for="t6"><b>Female</b></label>
        <input type="radio" value="Other"  name="gender"  id="t7" style="margin-left: 30px;height: 2em; width: 2em; vertical-align: middle; cursor: pointer;" required>
        <label for="t7"><b>Other</b></label><br><br><br><br>
        <label style="margin-left: 43px;"><b>Enter Your Email Id:</b></label><label style="margin-left: 235px; "><b>Enter Your Mobile no:</b><br></label>
        <input type="email" id="t8" name="emailid" style="margin: 8px 50px;height:35px;width:250px;padding:7px; cursor: pointer;box-shadow: 0 0 8px 0 dodgerblue;border: none;" required>
        <input type="number" id="t9" name="mobno" style="margin: 10px 50px;height:35px;width:250px;padding:7px; margin-left: 115px; cursor: pointer; box-shadow: 0 0 8px 0 dodgerblue;border: none;" required><br><br><br>

       <label style="margin-left: 43px;"><b> Select Clinic Place:</b></label><label style="margin-left: 235px;"><b> Type Of Specialist:</b><br></label>
        <select name="ClinicPlace" style="margin: 8px 50px;height: 35px;padding: 7px;width: 250px; cursor: pointer; box-shadow: 0 0 8px 0 dodgerblue;border: none;">
          <option value="Mancher" >Mancher</option>
          <option  value="Khed">Khed</option>
          <option  value="Awasari">Awasari</option>
       </select>

       <select name="TypeOfSpecialist" style="margin: 8px 50px;height: 35px;padding: 7px;margin-left: 112px; width: 250px; cursor: pointer; box-shadow: 0 0 8px 0 dodgerblue;border: none;">
        <option  value="Physicians">Physicians</option>
        <option  value="Dentist">Dentist</option>
        <option  value="Others">Others </option>
       </select><br><br><br>

      <label style="margin-left: 43px;"> <b>Describe The Reason For Visit:</b><br></label>
       <input type="text" id="t9" name="Reason" style="margin: 8px 50px;height:35px;width:250px;padding:7px; cursor: pointer; box-shadow: 0 0 8px 0 dodgerblue;border: none;" required><br><br><br>

      <label style="margin-left: 43px;"><b> Select Booking Date:</b></label> <label style="margin-left: 235px;"><b> Select TimeSlot :</b><br></label>
       &nbsp  &nbsp &nbsp &nbsp &nbsp &nbsp &nbsp &nbsp <input type="date" name="datePicker1" id="datePicker" required>
        &nbsp &nbsp &nbsp &nbsp &nbsp &nbsp &nbsp &nbsp &nbsp &nbsp &nbsp &nbsp &nbsp &nbsp &nbsp &nbsp &nbsp &nbsp &nbsp &nbsp 

       <select name="time" style="margin: 8px 50px;height: 35px;padding: 7px;width: 250px;margin-left: 120px; cursor: pointer; box-shadow: 0 0 8px 0 dodgerblue;border: none;">
       <option value="10:00am-11:00pm" >10:00am-11:00pm</option>
        <option value="11:00pm-12:00pm">11:00pm-12:00pm</option>
        <option value="12:00pm-1:00pm">12:00pm-1:00pm</option>
        <option value="3:00pm-4:00pm">3:00pm-4:00pm</option>
        <option value="4:00pm-5:00pm">4:00pm-5:00pm</option>
       </select><br><br><br>
       
       <center>
        <input id="t10" type="checkbox" style="height: 2em; width: 2em; vertical-align: middle;" required>
        <label for="t10"><b>I Accept the terms and Conditions</b></label>
      </center> 
      <?php while($row=mysqli_fetch_assoc($all))
      {?>
      <input type="submit" name="sub11" value="<?php echo htmlspecialchars($row['mobile']); ?>">
      <center><button type="submit" name="sub12"  ><b>Book Appointment</b></button></center> 
    </form>
    <?php }?>
    </div>
	<?php }?>
	<script>
	document.addEventListener('DOMContentLoaded', function () {
      var datePicker = document.getElementById('datePicker');
      
      // Get the current date in the format YYYY-MM-DD
      var currentDate = new Date().toISOString().split("T")[0];
      
      // Set the min attribute of the date input to disable past dates
      datePicker.setAttribute('min', currentDate);
    });
	</script>
</body>
</html>