
<?php
include('connection.php');
if(isset($_POST['sub']))
{
   $mob=$_POST["sub"];
   
$sql="SELECT * FROM barber_register1 WHERE mobile='$mob'";
$all=$conn->query($sql);

?>

<!DOCTYPE html>
<html>
    <head>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;600;700&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
        <link rel="stylesheet" href="reference css.css">
        
    </head>
    <body >
    <?php
            while($row=mysqli_fetch_assoc($all))
            {


?>
        <div class="container">
            <nav>
               
                <div class="navbar">
                    <img src="allimges/logo.jpeg" alt="" class="logo">
                </div>
                
            </nav>
  
     <div class="wrapper">
        <div class="cols cols0">
            <span class="topline">Hello</span>
            <h1>I'm <span class="multitext"></span></h1>
            <p>My name is <?php echo $row["firstname"]?>. and i am from <?php echo $row["shopcity"]?>. i am professional barbar.</p>
            <div class="btns">
                <button class="btn" style="font-family: 'Courier New', Courier, monospace; font-size: large; color: #fff;'">Booking</button>&nbsp;&nbsp;
            </div>
        </div>
        <div class="cols cols1">
            <div class="imgbox">
                <img src="im6.jpg" alt="" id="splsh">
                <img src="<?php echo $row['ownerimg'];?>" alt="">
            </div>
        </div>
     </div>

    
        </div>
        

        <script src="https://unpkg.com/typed.js@2.1.0/dist/typed.umd.js"></script>">
    <script>

        var typeeffect=new Typed(".multitext",{
            strings:["<?php echo $row["firstname"]?>","Barbar"],
            loop :true,
            typeSpeed:100,
            backSpeed:80,
            backDelay:1500
        })
    </script>
    <br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br>
    <div class="meet">
        <h2 class="title">REFERENCE......</h2>
    </div>
    <br><br><br><br>
    <div class="scroll-bg">
        <div class="scroll-div">
            <div class="scroll-object">  
                
                    <div class="box">
                        <div class="content1">
                            <img src="<?php echo $row['workimg1'];?>" width="100%" height="100%" alt="">
                        </div>
                     </div>
                     <div class="box1">
                        <div class="content2">
                              <img src="<?php echo $row['workimg2'];?>" width="100%" height="100%" alt="">
                             
                        </div>
                     </div>
                     <br><br><br><br>
                    
                </div>             
                 
                 
              
               
            </div>
        </div>
        
    </div>
    <br><br><br><br><br><br><br><br><br>
    <div class="contact-div">
        <div class="contact">
            <h2 class="con">
                Opening Hours &nbsp
                <br>
            </h2>
            <p class="para">
                Weekday <br>
                10AM-9PM <br>
                Sunday <br>
                10AM-1PM
            </p>
            <div class="btns">
                <button class="btn" style="font-family: 'Courier New', Courier, monospace; font-size: large; color: #fff;'">Booking</button>&nbsp;&nbsp;
            </div>
        </div>
        <div class="opening">
            <h1 class="op">Contact</h1>
            <br>
            <p class="op1">
                Mobile no: <br>
                <?php echo $row['mobile'];?> <br>
                Email:<br>
                <?php echo $row['email'];?>
            </p>
        </div>
    </div><?php } }else{
       header('location:Barber Appointment Booking.php');
    }?>
    </body>
</html>