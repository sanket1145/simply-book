
<?php
include('connection.php');
$sql="SELECT * FROM hotel_register";
$all=$conn->query($sql);
?>
<!DOCTYPE html>
<html>
    <head>
        <link rel="stylesheet" href="hotel home css.css">
        <style type="text/css">
       body{
        margin: 0;
       }
       .bgimage{
        position: relative;
        width: 100%;
        height: 100vh;
        background-image: url('ho1.jpg');
        background-repeat: no-repeat;
        background-size: cover;
        background-position: center;
       
        animation: bgchngw 5s linear infinite ;

       }
       @keyframes bgchngw {
         0%{
            background-image: url('ho1.jpg');
         }
         20%{
            background-image: url('ho1.jpg');
         }
         25%{
            background-image: url('ho2.jpg');
         }
         45%{
            background-image: url('ho2.jpg');
         }
         50%{
            background-image: url('ho4.jpg');
         }
         70%{
            background-image: url('ho4.jpg');
         }
         75%{
            background-image: url('ho5.jpg');
         }
         95%{
            background-image: url('ho5.jpg');
         }
         

       }
       .overlay{
        position: absolute;
        width: 100%;
        height: 100%;
        top: 0px;
        left: 0px;
        background-color: rgb(0, 0, 0,0.3);
       }
       .content{
        position: relative;
        width: 100%;
        height: 61%;
        color: white;
        display: flex;
        justify-content: center;
        align-items: center;
        flex-direction: column;
        z-index: 2;
       }
       .content h1{
        font-size: 60px;
        margin-bottom: 0px;
       }
       .content h1 span{
        color: #00bcd4;
       }
       .box{
        position: relative;
        width: 518px;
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
        background: linear-gradient(235deg,#89ff00,#060c21,#00bcd4);
    }
    .content1{
        color: #fff;
        padding: 20px;
    }
    .content1 h1{
        color: #00bcd4;
  margin-top: -107px;
  margin-left: 21px;
    }
    .content1 p{
        color: #5b8c23;
  margin-left: -35px;
  margin-top: 20px;
    }
    .navbar
{

    width: 90%;
    margin: auto;
    display: flex;
    align-items: center;
    justify-content: space-between;
    position: relative;
    z-index: 10;
}
.navbar .logo{
    width: 100px;
    height: 30px 0;
    cursor: pointer;
    border-radius: 50%;
}
.meet{
    width: 1277px;
  margin-left: 156px;
  margin-top: -108px;
 
   background: linear-gradient(45deg,#00bcd4,#42c010,#16a5bb,#48FF00,#00FFD5,#00bcd4,#00bcd4,#48FF00);
}
.title{
    font-size: 150px;
    /*-webkit-text-stroke: 1px #fff;*/
    color: transparent;
    background-image: linear-gradient(white,white);
    background-repeat: no-repeat;
    -webkit-background-clip: text;
    background-position: -1300px 0;
    animation: baccolor 5s linear infinite alternate;
}
@keyframes baccolor{
    100%{
        background-position: 0 0;
    }
}
.scroll-bg
{
    
    width: 75%;
    margin: 1% auto;
    padding: 26px;
    border-radius: 50px;
    border-style:solid;
    margin-top: -44px;


}
.scroll-div{
    width: 1109px;
    border-color: black;
    height: 360px;
    overflow: hidden;
 
    overflow-y: scroll;
}
.scroll-object{
    color: black;
font-family: cursive;
font-size: 15px;
padding:45px;


}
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
  margin-top: -85px;
  margin-left: 40px;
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
        top: -42px;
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
        border-radius: 10px;
        border: solid #fff;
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
                background: #333;
                color: #fff;
                text-decoration: none;
                text-transform: uppercase;
                font-size: 1.5em;
                letter-spacing: 0.1em;
                font-weight: 400;
                padding: 10px 30px;
                transition: 0.5s;
                top: -26px;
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
                top: 0;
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
        
        <div class="bgimage">
            <div class="overlay">
               
            </div>
            <div class="navbar">
                <img src="allimges/logo.jpeg" alt="" class="logo">
            </div>
            <div class="content">
               
                <h1>SIMPLY <span>BOOKING</span> OF <span>HOTEL</span> </h1>
            </div>
        </div>

        <br><br><br><br><br>
        <div class="meet">
            <h2 class="title">REFERENCE......</h2>
        </div>

        <br><br><br><br>
        <?php
while($row=mysqli_fetch_assoc($all)){


?>
<form action="hotelreference.php" method="POST">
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
                          
                          <button type="submit" name="sub" id="sub" class="btn" value="<?php $value = $row["mobile"]; echo htmlspecialchars($value);?>" style="font-family: 'Courier New', Courier, monospace; font-size: large; color: #fff;">Reference</button>&nbsp;&nbsp;
                            </form>
                            <form action="hotel booking.php" method="POST">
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
    
</div><br><br>
<?php } ?>
       

        
    </body>
</html>