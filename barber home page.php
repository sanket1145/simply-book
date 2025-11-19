
<?php
include('connection.php');
$sql="SELECT * FROM barber_register1";
$all=$conn->query($sql);
?>
<!DOCTYPE html>
<html>
    <head>
        <link rel="stylesheet" href="home page style.css">
        <head>
            <style>
                .box{
        position: relative;
        width: 581px;
        height: 300px;
        display: flex;
        justify-content: center;
        align-items: center;
        background: #060c21;
    }
    .scroll-object .box::before{
        content: '';
      position: absolute;
      top: -2px;
      left: -2px;
      right: -2px;
    
      bottom: -2px;
      background: #fff;
      z-index: -1;
    }
    .scroll-object .box::after{
        content: '';
      position: absolute;
      top: -2px;
      left: -2px;
      right: -2px;
    
      bottom: -2px;
      background: #fff;
      z-index: -2;
      filter: blur(40px);
    }
    .scroll-object .box::before,
    .scroll-object .box::after{
  
    }
    .content1{
        color: #fff;
        padding: 20px;
    }
    .content1 h1{
        color: #00bcd4;
  margin-top: -138px;
  margin-left: 21px;
    }
    .content1 p{
        color: #5b8c23;
  margin-left: -35px;
  margin-top: 20px;
    }
    .finalbox{
        width: 1076px;
        background-color: #fff;
    }
    .box1{
        position: relative;
  width: 403px;
  height: 295px;
  display: flex;
  justify-content: center;
  align-items: center;
  background: #060c21;
  margin-left: 638px;
  margin-top: -293px;
    }
    .scroll-object .box1::before{
        content: '';
      position: absolute;
      top: -2px;
      left: -2px;
      right: -2px;
    
      bottom: -2px;
      background: #fff;
      z-index: -1;
    }
    .scroll-object .box1::after{
        content: '';
      position: absolute;
      top: -2px;
      left: -2px;
      right: -2px;
    
      bottom: -2px;
      background: #fff;
      z-index: -2;
      filter: blur(40px);
    }
    .scroll-object .box1::before,
    .scroll-object .box1::after{
        
    }
    .content2{
        color: #fff;
        padding: 20px;
    }
    .btn{
        padding: 15px 40px;
        border: none;
        outline: none;
        color: #fff;
        cursor: pointer;
        position: relative;
        z-index: 0;
        border-radius: 12px;
        padding-left: 10px;
    }
    .btn::after{
        content: '';
        z-index: -1;
        position: absolute;
        width: 140%;
        height: 100%;
        background-color: #333;
        left: -36px;
        top: 0;
        border: solid #fff;
        border-radius: 10px;
    }
    .btn::before{
        content: '';
        background: linear-gradient(45deg,#00bcd4,#42c010,#16a5bb,#48FF00,#00FFD5,#00bcd4,#00bcd4,#48FF00);
        position: absolute;
        top: -2PX;
  left: -50PX;
  background-size: 600%;
  z-index: -1;
  width: calc(100% + 65px);
  height: calc(100% + 10px);
  filter: blur(8px);
  transition: opacity .3s ease-in-out;
  border-radius: 10px;
  opacity: 1;
  animation: glowing 20s linear infinite alternate;
    }
    @keyframes glowing {
        0%{
            background-position: 0,0;
        }
        50%{
            background-position: 400%,0;
        }
        
        100%{
            background-position: 0,0;
        }
        
        }
        
    .btn:hover::before{
        opacity: 1;
    }
    .btn:active::after{
        background: transparent;
    }
    .btn:active{
        color: #000;
        font-weight: bold;
    }
    a{
                position: relative;
                background:#333;
                color: #fff;
                text-decoration: none;
                text-transform: uppercase;
                font-size: 1.5em;
                letter-spacing: 0.1em;
                font-weight: 400;
                padding: 10px 30px;
                transition: 0.5s;
            }
            a:hover{
                background: var(--clr);
                color: var(--clr);
              letter-spacing: 0.25em;  
              box-shadow: 0 0 35px var(--clr);
            }
            a:before{
                content: '';
                position: absolute;
                inset: 2px;
                background: #27282c;
            }
            a span{
                position: relative;
                z-index: 1;
            }
            a i{
                position: absolute;
                inset: 0;
                display: block;
            }
            a i::before{
                content: '';
                position: absolute;
                top: 0;
                left: 80%;
                width: 10px;
                height: 4px;
                background: #27282c;
                transform: translateX(-50%),skewX(325deg);
                transition: 0.5s;
            }
            a:hover i::before{
                width: 20px;
                left: 20%;
            }
            a i::after{
                content: '';
                position: absolute;
                bottom: 0;
                left: 20%;
                width: 10px;
                height: 4px;
                background: #27282c;
                transform: translateX(-50%) skewX(325deg);
                transition: 0.5s;
            }
            a:hover i::after{
                width: 20px;
                left: 80%;
            }

            </style>
        
    </head>
    <body bgcolor="">
        <div id="hero">
            <!--logo and explorer-->
            <div class="navbar">
                <img src="allimges/logo.jpeg" alt="" class="logo">
            </div>
            <div class="container">
                <div class="info">
                    
                    <h1>SIMPLY BOOKING OF BARBER </h1>
                </div>
            </div>
            <div class="slider">
                <img src="allimges/left-arrow.png" alt="" id="prev">
          
                <div class="preview">
                    <img src="allimges/bg1.jpg" alt="" class="active thmbnail" height="50px">
                    
                    
                    <img src="allimges/bg5.jpg" alt="" class="thmbnail">
                    <img src="allimges/bg6.jpg" alt="" class="thmbnail">
                    <img src="allimges/bg7.webp" alt="" class="thmbnail">
                    <img src="allimges/bg8.jpg" alt="" class="thmbnail">
                    <img src="allimges/bg9.jpg" alt="" class="thmbnail">
                </div>
                <img src="allimges/right-arrow.png" alt="" id="next">
            </div>
        </div>
        <br><br><br><br><br><br>
        <div class="meet">
            <h2 class="title">MEET OUR TEAM</h2>
        </div>


</div>
<br><br><br><br>
<?php
while($row=mysqli_fetch_assoc($all)){


?>
<form action="barberreference.php" method="POST">
<div class="scroll-bg">
    <div class="scroll-div">
        <div class="scroll-object">  
            
                <div class="box">
                    <div class="content1">
                        <br><br><br><br>
                          <h1>
                           <?php echo $row["shopname"];?>
                          </h1> 
                            <p>
                            <br>Owner Name:  <?php echo $row["firstname"];?>
                            <br>Phone:  <?php echo $row["mobile"];?>
                            <br>Address:  <?php echo $row["shopaddress"];?>
                            <br>Email:  <?php echo $row["email"];?>
                          </p>
                          <br><br><br><br>
                            &nbsp;
                          

                            <button type="submit" name="sub" id="sub" class="btn" value="<?php $value = $row["mobile"]; echo htmlspecialchars($value);?>" style="font-family: 'Courier New', Courier, monospace; font-size: large; color: #fff;">Reference</button>&nbsp;&nbsp;
                            </form>
                            <form action="barber booking.php" method="POST">
                          <br>&nbsp&nbsp&nbsp&nbsp&nbsp  <button type="submit" name="sub1" id="sub1" class="btn" value="<?php $value = $row["mobile"]; echo htmlspecialchars($value);?>" style="font-family: 'Courier New', Courier, monospace; font-size: large; color: #fff;'">Booking</button>&nbsp;&nbsp;
                             </form>
                    </div>
                 </div>
                 <div class="box1">
                    <div class="content2">
                          <img src="<?php echo $row["workshopimg"];?>" width="100%" height="100%" alt="">
                         
                    </div>
                 </div>
            </div>             
             
             
          
           
        </div>
    </div>
    
</div>
<?php } ?>
        <script>
            var prev=document.getElementById("prev");
            var next=document.getElementById("next");
            var thumnail=document.getElementsByClassName("thmbnail");
            var hero=document.getElementById("hero");
             
            var backgroundimg=new Array("allimges/bg1.jpg","allimges/bg5.jpg","allimges/bg6.jpg","allimges/bg7.webp","allimges/bg8.jpg","allimges/bg9.jpg");
            let i=0;
            next.onclick=function(){
                if(i<backgroundimg.length-1){
                hero.style.backgroundImage='url("'+backgroundimg[i+1]+'")';
                thumnail[i+1].classList.add("active");
                thumnail[i].classList.remove("active");
                i++;
                }
            }
            prev.onclick=function(){
                if(i>0){
                hero.style.backgroundImage='url("'+backgroundimg[i-1]+'")';
                thumnail[i-1].classList.add("active");
                thumnail[i].classList.remove("active");
                i--;
                }
            }
        </script>
    </body>
</html> 