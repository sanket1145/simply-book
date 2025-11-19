
<?php
include('connection.php');
$sql="SELECT * FROM doctor_register";
$all=$conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
   <style>body{
   background: white;
   margin: 0;
   padding: 0;
   overflow: scroll;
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
    top: -50px;
}
.navbar .logo{
    width: 100px;
    height: 30px 0;
    cursor: pointer;
    border-radius: 50%;
}
.container{
    position: absolute;
    left:50%;
    top:50%;
    transform: translate(-50%,-50%);
    width:1000px;
    height:600px;
    padding:50px;
    background-color: #f5f5f5;
    box-shadow: 0 30px 50px #dbdbdb;
}
#slide{
    width:max-content;
    margin-top:50px;
}
.item{
    width:200px;
    height:300px;
    background-position: 50% 50%;
    display: inline-block;
    transition: 0.5s;
    background-size: cover;
    position: absolute;
    z-index: 1;
    top:50%;
    transform: translate(0,-50%);
    border-radius: 20px;
    box-shadow:  0 30px 50px #505050;
}
.item:nth-child(1),
.item:nth-child(2){
    left:0;
    top:0;
    transform: translate(0,0);
    border-radius: 0;
    width:100%;
    height:100%;
    box-shadow: none;
}
.item:nth-child(3){
    left:50%;
}
.item:nth-child(4){
    left:calc(50% + 220px);
}
.item:nth-child(5){
    left:calc(50% + 440px);
}
.item:nth-child(n+6){
    left:calc(50% + 660px);
    opacity: 0;
}
.item .content{
    position: absolute;
    top:50%;
    left:100px;
    width:300px;
    text-align: left;
    padding:0;
    color:black;
    transform: translate(0,-50%);
    display: none;
    font-family: system-ui;
}
.item:nth-child(2) .content{
    display: block;
    z-index: 11111;
}
.item .name{
    font-size: 40px;
    font-weight: bold;
    opacity: 0;
    animation:showcontent 1s ease-in-out 1 forwards
}
.item .des{
    margin:20px 0;
    opacity: 0;
    animation:showcontent 1s ease-in-out 0.3s 1 forwards
}
.item button{
    padding:10px 20px;
    border:none;
    opacity: 0;
    animation:showcontent 1s ease-in-out 0.6s 1 forwards
}
@keyframes showcontent{
    from{
        opacity: 0;
        transform: translate(0,100px);
        filter:blur(33px);
    }to{
        opacity: 1;
        transform: translate(0,0);
        filter:blur(0);
    }
}
.buttons{
    position: absolute;
    bottom:30px;
    z-index: 222222;
    text-align: center;
    width:100%;
}
.buttons button{
    width:50px;
    height:50px;
    border-radius: 50%;
    border:1px solid #555;
    transition: 0.5s;
}.buttons button:hover{
    background-color: #bac383;
}
.barbar{
    margin-top: 680px;
  margin-left: 218px;
  width: 1098px;
  background-color: black;
}

.barbar a::before{ 
    border-color: black black rgba(0,0,0,0) rgba(0,0,0,0);
    z-index: -1;
}
.barbar a::after{
    border-color: rgba(0,0,0,0) rgba(0,0,0,0) black  black;
    box-shadow: 25px 25px 25px rgba(46,46,49,.8);
}
@keyframes rotate {
    0%{
        transform: translateX(-50%) translateY(-50%) rotate(0deg);
    }
    100%
    {
        transform: translateX(-50%) translateY(-50%) rotate(360deg);  
    }
}
.barbrinfo{
    background-color: #4ce8f9;
  width: 88%;
  height: 310px;
  margin-top: 8%;
  margin-left: 89px;
}
.blv{
  
    background: red;
    margin-top: 680px;
    margin-left: 218px;
    width: 2100px;
    background-color: black;

}
.scroll-bg
{
    
    width: 75%;
    margin: 1% auto;
    padding: 26px;
    border-radius: 50px;
    border-style:solid;
    margin-top: -670px;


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
    margin-top: -80px;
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
    top: -27px;
    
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
    top: -1PX;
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
.meet{
    width: 1346px;
  margin-left: 118px;
  margin-top: 750px;
  border-style: dotted;
  background-color: #000;
  height: 269px;
}
.title{
    font-size: 150px;
    /*-webkit-text-stroke: 1px #fff;*/
    color: transparent;
    background-image: linear-gradient(#35ccf6,#5ff7e0);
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
a{
    position: relative;
    background: #333;
    color: #333;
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
    top: -1;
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
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">
</head>
<body bgcolor="blue">
    <div class="container">
        <div id="slide">
            <div class="navbar">
                <img src="allimges/logo.jpeg" alt="" class="logo">
            </div>
            <div class="item" style="background-image: url(hos1.webp);">
                <div class="content">
                    <div class="name">Simply Booking Of Doctor Appointment</div>
                    
                </div>
            </div>
            <div class="item" style="background-image: url(hos2.jpeg);">
                <div class="content">
                    <div class="name">Simply Booking Of Doctor Appointment</div>
                    
                </div>
            </div>
            <div class="item" style="background-image: url(hos3.jpeg);">
                <div class="content">
                    <div class="name">Simply Booking Of Doctor Appointment</div>
                    
                </div>
            </div>
            <div class="item" style="background-image: url(hos4.webp);">
                <div class="content">
                    <div class="name">Simply Booking Of Doctor Appointment</div>
                    
                </div>
            </div>
            <div class="item" style="background-image: url(hos5.jpg);">
                <div class="content">
                    <div class="name">Simply Booking Of Doctor Appointment</div>
                    
                </div>
            </div>
            <div class="item" style="background-image: url(hos6.jpg);">
                <div class="content">
                    <div class="name">Simply Booking Of Doctor Appointment</div>
                    
                </div>
            </div>
        </div>
        <div class="buttons">
            <button id="prev"><i class="fa-solid fa-angle-left"></i></button>
            <button id="next"><i class="fa-solid fa-angle-right"></i></button>
        </div>
    </div>


    <script >
         document.getElementById('next').onclick = function(){
    let lists = document.querySelectorAll('.item');
    document.getElementById('slide').appendChild(lists[0]);
}
document.getElementById('prev').onclick = function(){
    let lists = document.querySelectorAll('.item');
    document.getElementById('slide').prepend(lists[lists.length - 1]);
}

  
    </script>
    <br><br><br>
    <br><br><br>
    <div class="meet">
        <h2 class="title">MEET OUR TEAM</h2>
    </div>
    <br>
    <br><br><br>
    <div class="blv">

    </div>
    <br><br><br><br><br>
    <?php
while($row=mysqli_fetch_assoc($all)){


?>
<form action="doctorreference.php" method="POST">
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
                            <form action="doctor appointment booking.php" method="POST">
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
       
</body>
</html>
  