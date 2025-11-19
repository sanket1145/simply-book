<?php
include('connection.php');

if(isset($_POST['submit1'])) { 
    $type_shop="Barber";
    $lastname = $_POST['last_name'];
    $firstname = $_POST['first_name'];
    $middlename = $_POST['middle_name'];
    $dob = $_POST['DOB'];
    $emaili = $_POST['emailid']; 
    $mobile = $_POST['mob'];
    $shopname = $_POST['shopn'];
    $address = $_POST['add'];
    $city = $_POST['city'];
    $gender = $_POST['gender'];

    $upload_dir = "barberadminimages/"; 
    $upload_files = array();
    $upload_ok = array();
    if(strlen($lastname)>=2 && strlen($firstname)>=2 && strlen($middlename)>=2 && strlen($mobile)== 10 && strlen($shopname)>=2 && strlen($address)>2)
{
    for ($i = 1; $i <= 7; $i++) {
        $file_key = "imageUpload$i";
        if(isset($_FILES[$file_key]) && $_FILES[$file_key]['error'] === UPLOAD_ERR_OK) {
            $upload_file = $upload_dir . basename($_FILES[$file_key]["name"]);
            $imageType = strtolower(pathinfo($upload_file, PATHINFO_EXTENSION));
            $check = $_FILES[$file_key]["size"];
            $upload_ok[$i] = 0;

            // Check image format and sizek
            if ($check !== false && ($imageType == 'jpg' || $imageType == 'png' || $imageType == 'jpeg' || $imageType == 'gif')) {
                $upload_ok[$i] = 1;
            } else {
                echo "<script>alert('Please change the format or size of Image $i')</script>";
                break;
            }

            // Move uploaded file
            if ($upload_ok[$i] == 1) {
                if (move_uploaded_file($_FILES[$file_key]["tmp_name"], $upload_file)) {
                    $upload_files[] = $upload_file;
                } else {
                    echo "<script>alert('Error uploading Image $i')</script>";
                    break;
                }
            }
        } else {
            echo "<script>alert('Please select Image $i')</script>";
            break;
        }
    }

    // Check if all images are uploaded successfully

    if (count($upload_files) == 7) {
        $sql = "INSERT INTO barber_register1 (type1,lastname, firstname, middlename, dob, gender, email, mobile, shopname, shopaddress, shopcity, ownerimg, workshopimg, workimg1, workimg2, adharimg, panimg, indeximg) VALUES ('$type_shop','$lastname', '$firstname', '$middlename', '$dob', '$gender', '$emaili', '$mobile', '$shopname', '$address', '$city', '" . implode("','", $upload_files) . "')";
    
        if ($conn->query($sql) === TRUE) {
            echo "<script>alert('Your data uploaded successfully')</script>";
            header('Location:done.html');

        } else 
        {
            echo "<script>alert('Error: " . $conn->error . "')</script>";
        }
    } else {
        echo "<script>alert('Please upload all required images')</script>";
    }
}
    else
    {
        echo'<script>alert("1. First , middle and last name must be greater than 2 \n2. shop address and shop name must be greater than 2 \n3. Mobile number must be valid")</script>';
    }
}
?>
<!DOCTYPE html>

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Information Uploading Form</title>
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
            background-color: skyblue;
            align-items: center;
            justify-content: center;
          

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
            font-size: 15px;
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
            margin: 10px;
        }
        .barber{
            position: relative;
           left:40%;
           font-family: sans-serif;
           font-style: italic;
           font-size: 20px;;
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
         
        <center><h1>Barbar Shop Registration Form</h1></center><br><br>
        </div>
        <form  method="POST" enctype="multipart/form-data">
       
        <div class="container" style="display: block; padding: 1em;border-radius: 40px; border: 3px solid black;background-color: white; margin-left: 230px; margin-top: -40px; margin-bottom: 2px; height: 1170px; width: 1000px;">
        <centre><label name="barber" class="barber">Barber Information </label></centre><br><br>
        <label style="margin-left: 50px;"> <b>Enter Your Full Name:</b><br></label>
        <input type="text" name="last_name" id="last_name" placeholder="last name" style="margin: 10px 50px;height:35px;width:250px;padding:7px; box-shadow: 0 0 8px 0 dodgerblue;border: none;" required> <input type="text" id="t2" name="first_name" placeholder="first name" style="margin: 5px 0px;height:35px;width:250px;padding:7px; box-shadow: 0 0 8px 0 dodgerblue;border: none;" required>  <input type="text" name="middle_name" id="t3" placeholder="middle name" style="margin: 5px 50px;height:35px;width:250px;padding:7px; box-shadow: 0 0 8px 0 dodgerblue;border: none;" required ><br><br><br>

        <label style="margin-left: 50px;" ><b>Enter Date Of Birth:</b> </label>  <label style="margin-left: 260px;"> <b>Select Your Gender:</b></label>
        <input type="date" name="DOB" id="t4" style="margin: 8px 50px;height:35px;width:250px;padding:7px;box-shadow: 0 0 8px 0 dodgerblue;border: none;" required>
        <input type="radio" value="Male" name="gender" id="t5" style="margin-left: 50px;height: 2em; width: 2em; vertical-align: middle;margin-left: 140px;" required>
        <label for="t5" ><b>Male</b></label>
        <input type="radio" value="Female"  name="gender" id="t6" style="margin-left: 30px;height: 2em; width: 2em; vertical-align: middle;" required>
        <label for="t6"><b>Female</b></label>
        <input type="radio" value="Other"  name="gender"  id="t7" style="margin-left: 30px;height: 2em; width: 2em; vertical-align: middle;" required>
        <label for="t7"><b>Other</b></label><br><br><br>
        <label style="margin-left: 50px;"><b>Enter Your Email Id:</b></label><label style="margin-left: 260px;"><b>Enter Your Mobile no:</b><br></label>
        <input type="email" name="emailid" id="t8" style="margin: 8px 50px;height:35px;width:250px;padding:7px;box-shadow: 0 0 8px 0 dodgerblue;border: none;" required>
        <input type="text" name="mob" id="t9" style="margin: 10px 50px;height:35px;width:250px;padding:7px; margin-left: 140px;box-shadow: 0 0 8px 0 dodgerblue;border: none;" required><br><br>

        <label style="margin-left: 50px;"><b>Enter Name Of Your Shop:</b><br></label>
        <input type="text" name="shopn" id="t10" style="margin: 8px 50px;height:35px;width:250px;padding:7px;box-shadow: 0 0 8px 0 dodgerblue;border: none;" required><br><br>

        <label style="margin-left: 43px;"><b>Enter Your Shop Address:</b></label> <label style="margin-left: 220px;"><b>Select City Of Your Shop:</b><br></label>
        <input type="Text" name="add" id="t11" style="margin: 8px 50px;height:35px;width:250px;padding:7px;box-shadow: 0 0 8px 0 dodgerblue;border: none;" required>

        <select id="t12" name="city" style="margin: 10px 50px;height: 35px;padding: 7px; margin-left: 143px; width: 250px;box-shadow: 0 0 8px 0 dodgerblue;border: none;" required>
            <option><b>Manchar</b></option>
            <option><b>Khed</b></option>
            <option><b>Bhosari</b></option>
            <option><b>Mumbai</b></option>
        </select><br><br>
        </select><br>
        <label style="margin-left: 50px;"><b>Please Upload Your Photo:</b></label><label style="margin-left: 215px;"><b>Please Upload Your WorkShop Photo:</b><br></label>
        <input type="file" name="imageUpload1" accept=" .jpg, .png, .jpeg" id="own" style="margin: 8px 50px;height:35px;width:250px;padding:7px;box-shadow: 0 0 8px 0 dodgerblue;border: none;" required>
        <input type="file" name="imageUpload2" accept=" .jpg, .png, .jpeg" id="t13" style="margin: 10px 50px;height:35px;width:250px;padding:7px;margin-left: 150px;box-shadow: 0 0 8px 0 dodgerblue;border: none;" required><br><br><br>
        <label style="margin-left: 50px;"><b>Please Upload Your Work images:</b><br><br></label>
		<label style="margin-left: 60px;"><b>Image1:</b></label>
        <label style="margin-left: 340px;"><b>Image2:</b></label><br>
        <input type="file" name="imageUpload3" accept=" .jpg, .png, .jpeg" id="t14" style="margin: 8px 50px;height:35px;width:250px;padding:7px;box-shadow: 0 0 8px 0 dodgerblue;border: none;" required>
        <input type="file" name="imageUpload4" accept=" .jpg, .png, .jpeg" id="t16" style="margin: 8px 145px;height:35px;width:250px;padding:7px;box-shadow: 0 0 8px 0 dodgerblue;border: none;" required><br><br><br>

		<label style="margin-left: 50px;"><b>Please Upload Your Adhaar card:</b></label>
        <label style="margin-left: 155px;"><b>Please Upload Your Pan Card:</b></label><br>
        <input type="file" name="imageUpload5" accept=" .jpg, .png, .jpeg" id="t15" style="margin: 8px 50px;height:35px;width:250px;padding:7px;box-shadow: 0 0 8px 0 dodgerblue;border: none;" required>
        <input type="file" name="imageUpload6" accept=" .jpg, .png, .jpeg" id="t17" style="margin: 8px 145px;height:35px;width:250px;padding:7px;box-shadow: 0 0 8px 0 dodgerblue;border: none;" required><br><br><br>
        <label style="margin-left: 50px;"><b>Please Upload Your Shop Index Image:</b></label><br>
        <input type="file" name="imageUpload7" accept=" .jpg, .png, .jpeg" id="t18" style="margin: 8px 50px;height:35px;width:250px;padding:7px;box-shadow: 0 0 8px 0 dodgerblue;border: none;" required><br><br><br>
        
        <center>
            <input id="t10" type="checkbox" style="height: 2em; width: 2em; vertical-align: middle;" required>
            <label for="t10"><b>We are not Responsible for any misuse of data.</b></label>
          </center> 
          <center><button type="submit" name="submit1"><b>Register</b></button></center> 
    </form>
    </div>
</body>
</html>