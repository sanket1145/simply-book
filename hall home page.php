<?php
include('connection.php');
$sql="SELECT * FROM hall_register";
$all=$conn->query($sql);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
   <style>
    .slider{
    width: 1300px;
    max-width: 100vw;
    height: 700px;
    margin: auto;
    position: relative;
    overflow: hidden;
}
.slider .list{
    position: absolute;
    width: max-content;
    height: 100%;
    left: 0;
    top: 0;
    display: flex;
    transition: 1s;
}
.slider .list img{
    width: 1300px;
    max-width: 100vw;
    height: 100%;
    object-fit: cover;
}
.slider .buttons{
    position: absolute;
    top: 45%;
    left: 5%;
    width: 90%;
    display: flex;
    justify-content: space-between;
}
.slider .buttons button{
    width: 50px;
    height: 50px;
    border-radius: 50%;
    background-color: #fff5;
    color: #fff;
    border: none;
    font-family: monospace;
    font-weight: bold;
}
.slider .dots{
    position: absolute;
    bottom: 10px;
    left: 0;
    color: #fff;
    width: 100%;
    margin: 0;
    padding: 0;
    display: flex;
    justify-content: center;
}
.slider .dots li{
    list-style: none;
    width: 10px;
    height: 10px;
    background-color: #fff;
    margin: 10px;
    border-radius: 20px;
    transition: 0.5s;
}
.slider .dots li.active{
    width: 30px;
}
@media screen and (max-width: 768px){
    .slider{
        height: 400px;
    }
}
.scroll-bg
{
    
    width: 75%;
    margin: 1% auto;
    padding: 26px;
    border-radius: 50px;
    border-style:solid;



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
.meet{
    width: 1346px;
  margin-left: 118px;
  margin-top: 1px;
  border-style: dotted;
  background-color: #000;
  height: 269px;
}
.title{
    font-size: 150px;
    /*-webkit-text-stroke: 1px #fff;*/
    color: transparent;
    background-image: linear-gradient(#2399c8,#501be1);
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
  margin-top: -119px;
  margin-left: 35px;
    }
    .content1 p{
        color: #5b8c23;
  margin-left: -19px;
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
        top: -35px;
        left: 32px;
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
<body>

    <div class="slider">
        <div class="list">
            <div class="item">
                <img src="holl1.jpg" alt="">
            </div>
            <div class="item">
                <img src="holl2.jpg" alt="">
            </div>
            <div class="item">
                <img src="holl3.jpg" alt="">
                <h1>mona</h1>
            </div>
            <div class="item">
                <img src="holl4.jpg" alt="">
            </div>
            <div class="item">
                <img src="holl1.jpg" alt="">
            </div>
        </div>
        <div class="buttons">
            <button id="prev"><</button>
            <button id="next">></button>
        </div>
        <ul class="dots">
            <li class="active"></li>
            <li></li>
            <li></li>
            <li></li>
            <li></li>
        </ul>
    </div>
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
<form action="hallrefernce.php" method="POST">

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
                          <br><br><br>
                          
                          <button type="submit" name="sub" id="sub" class="btn" value="<?php $value = $row["mobile"]; echo htmlspecialchars($value);?>" style="font-family: 'Courier New', Courier, monospace; font-size: large; color: #fff;">Reference</button>&nbsp;&nbsp;
                            </form>
                            <form action="Hall Booking Form.php" method="POST">
                          <br>&nbsp&nbsp  <button type="submit" name="sub1" id="sub1" class="btn" value="<?php $value = $row["mobile"]; echo htmlspecialchars($value);?>" style="font-family: 'Courier New', Courier, monospace; font-size: large; color: #fff;'">Booking</button>&nbsp;&nbsp;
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
    <script >
  let slider = document.querySelector('.slider .list');
let items = document.querySelectorAll('.slider .list .item');
let next = document.getElementById('next');
let prev = document.getElementById('prev');
let dots = document.querySelectorAll('.slider .dots li');

let lengthItems = items.length - 1;
let active = 0;
next.onclick = function(){
    active = active + 1 <= lengthItems ? active + 1 : 0;
    reloadSlider();
}
prev.onclick = function(){
    active = active - 1 >= 0 ? active - 1 : lengthItems;
    reloadSlider();
}
function reloadSlider(){
    slider.style.left = -items[active].offsetLeft + 'px';
    // 
    let last_active_dot = document.querySelector('.slider .dots li.active');
    last_active_dot.classList.remove('active');
    dots[active].classList.add('active');
}

dots.forEach((li, key) => {

})
window.onresize = function(event) {
    reloadSlider();
};



    </script>
</body>
</html>