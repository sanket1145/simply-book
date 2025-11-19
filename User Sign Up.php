<!DOCTYPE html>
<html lang="en">
    <?php
      include("connection.php");

      if($_SERVER['REQUEST_METHOD']=='POST')
      {
        $firstname=$_POST['firstname'];
        $lastname=$_POST['lastname'];
        $emailid=$_POST['emailid'];
        $password=$_POST['password'];  
        $mobile1=$_POST['mobile'];  
        if(strlen($firstname)>=2 && strlen($lastname)>=2 && strlen($password)>6 && strlen($mobile1)==10)
        {
        $sql="insert into usersignin(firstname,lastname,emailid,password1,mobile)values('$firstname','$lastname','$emailid','$password','$mobile1')";
        $result=mysqli_query($conn,$sql);
        if($result)
        {
            echo "<script>  alert('Sign Up Successful !!!  ');</script>";
        }
      }
      else
      {
        echo'<script>  alert("1. Firstname and Lastname must be greater than 3.\n2. Password must be of 6  ")</script>';

      }
    }
      
    ?>
<head>
    <title>User Sign Up form</title>
    <style>
                  
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap');

*{
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Poppins', sans-serif;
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
.container{
    height: 100vh;
    width: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    column-gap: 30px;
}
.form{
    position: absolute;
    max-width: 430px;
    width: 100%;
    padding: 30px;
    border-radius: 6px;
    background: whitesmoke;
    border-radius: 30px;
    box-shadow: 0 0 8px 0 black;
}
header{
    font-size: 30px;
    font-weight: 600;
    color: #232836;
    text-align: center;
}
form{
    margin-top: 30px;
}
.form .field{
    position: relative;
    height: 50px;
    width: 100%;
    margin-top: 20px;
    border-radius: 6px;
}
.field input,
.field button{
    height: 100%;
    width: 100%;
    border: none;
    font-size: 16px;
    font-weight: 400;
    border-radius: 6px;
}
.field input{
    outline: none;
    padding: 0 15px;
    border: 1px solid#CACACA;
}
.field input:focus{
    border-bottom-width: 2px;
    border-color: dodgerblue;
    box-shadow: 0 0 8px 0 dodgerblue;
}
.eye-icon{
    position: absolute;
    top: 50%;
    right: 10px;
    transform: translateY(-50%);
    font-size: 18px;
    color: #8b8b8b;
    cursor: pointer;
    padding: 5px;
}
.field button{
    color: #fff;
    background-color: #0171d3;
    transition: all 0.3s ease;
    cursor: pointer;
}
.field button:hover{
    background-color: #016dcb;
}
.form-link{
    text-align: center;
    margin-top: 10px;
}
.form-link span,
.form-link a{
    font-size: 14px;
    font-weight: 400;
    color: #232836;
}
.form a{
    color: #0171d3;
    text-decoration: none;
}
.form-content a:hover{
    text-decoration: underline;
}
    </style>
</head>
<body>
 <div>
        <div class="wave"></div>
        <div class="wave"></div>
        <div class="wave"></div>
		</div>
    <section class="container">
    <div class="form signup">
        <div class="form-content">
            <header><b>User Sign up</b></Sign></header>
            <form method="POST" >
                <div class="field input-field">
                    <input type="text" placeholder="Enter Your Firstname" class="input" id="t1" name="firstname" required>
                </div>
                <div class="field input-field">
                    <input type="text" placeholder="Enter Your lastname" class="input" id="t2" name="lastname" required>
                </div>
    
                <div class="field input-field">
                    <input type="email" placeholder="Enter Email Id" class="input" id="t3" name="emailid" required>
                </div>
                <div class="field input-field">
                    <input type="text" placeholder="Enter Mobile" class="input" id="t5" name="mobile" required>
                </div>
                <div class="field input-field">
                    <input type="password" placeholder="Create password" class="password" id="t4" name="password" required>
                </div>

                <div class="field button-field">
                    <button type="submit"><b><h3>Sign Up</h3></b></button>
                </div>
            </form>

            <div class="form-link">
                <span>Already have an account? <a href="User Sign In.php" class="link login-link">Sign In</a></span>
            </div>
        </div>


    </div>
    </section>
</body>
</html>