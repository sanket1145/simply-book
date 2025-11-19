<?php
include('connection.php');
session_start();

if(isset($_SESSION['username'])){
  $e=$_SESSION['username'];

  $sql="SELECT * FROM barber_book  where emailid='$e'";
  $all=$conn->query($sql);

  

}



?>


<html >
  <head><style>
.mainhead{
    position: absolute;
    top:8%;
    left:45%;
}
.back{
    position: relative;
    height:25%;
    width:30%;
    left:33%;
    top:20%;
    margin-top: 20px;;
    border-radius: 25%;
    background-color: #7a00ff;
}

.sname{
    color: #fff;
    position: absolute;
    
    left:50%;
    top:20%;
}
.sname1{
    color: #fff;
    position: absolute;
    
    left:25%;
    top:25%;
}
.sname2{
    color: #fff;
    position: absolute;
    
    left:25%;
    top:40%;
}
.sname3{
    color: #fff;
    position: absolute;
    
    left:25%;
    top:55%;
}
.book {
  margin-top: 5px;
  background-color: #fff;
  border: 1px solid #d5d9d9;
  border-radius: 8px;
  box-shadow: rgba(213, 217, 217, .5) 0 2px 5px 0;
  box-sizing: border-box;
  color: #0f1111;
  cursor: pointer;
  display: inline-block;
  font-family: "Amazon Ember",sans-serif;
  font-size: 13px;
  line-height: 29px;
  padding: 0 10px 0 11px;
  position: absolute;
  top:85%;
  left:40%;
  text-align: center;
  text-decoration: none;
  user-select: none;
  -webkit-user-select: none;
  touch-action: manipulation;
  vertical-align: middle;
  width: 100px;
}

.book:hover {
  background-color: #f7fafa;
}

.book:focus {
  border-color: #008296;
  box-shadow: rgba(213, 217, 217, .5) 0 2px 5px 0;
  outline: 0;
}
.m1{
  position: absolute;
  top:20%;
  left:46%;
}
.oy{
  position: absolute;
  color:#fff;
  left:25%;
  top:2%;
}
.oy1{
  position: absolute;
  color:#fff;
  left:25%;
  top:70%;
}
  </style>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Responsive Profile Cards | CodingLab</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.2/css/all.min.css"/>
  </head>
  <body>
    <h1 class="mainhead"><i>Schedule </i></h1><br><br>


    <?php  while($row=mysqli_fetch_assoc($all)){


?>
   <div class="back">

    <form action="schedule cancel.php" method="POST">
       <h3 class="oy" id="oy">Type :<?php echo $row['type']?> </h3>
       <h3 class="sname1"> Name :<?php echo $row['firstname']." ".$row['middlename']." ".$row['lastname'];?> </h3>
       <h3 class="sname2">Date :<?php echo $row['bookingdate']?> </h3>
       <h3 class="sname3">Time :<?php echo $row['slot']?> </h3>
       <h3 class="oy1">Shop Mobile :<?php echo $row['mobadmin']?> </h3>

       <button type="submit" class="book" name="sub" id="sub">Cancel</button>
       <input type="hidden" name="sl" id="sl" value="<?php $value = $row["slot"]; echo htmlspecialchars($value);?>">
       <input type="hidden" name="mobcu" id="mobcu" value="<?php $value = $row["mobcustomer"]; echo htmlspecialchars($value);?>">

       <input type="hidden" name="mobadmin" id="mobadmin" value="<?php $value = $row["mobadmin"]; echo htmlspecialchars($value);?>">
       <input type="hidden" name="ty" id="ty" value="<?php $value = $row["type"]; echo htmlspecialchars($value);?>">

      </form>
    </div>
    <?php } ?>
    
      </body>
</html>