<?php
      if(isset($_POST['submit1']))
      { 
     
        $lastname=$_POST['last_name'];
        $firstname=$_POST['first_name'];
        $middlename=$_POST['middle_name'];
        $emaili=$POST['emailid']; 
        $mobile=$POST['mob'];
        $shopname=$POST['shopn'];
        $address=$POST['add'];
        $city=$POST['city'];
        $gender=$_POST['gender'];

        $own_photo= $_FILES['own']['name'];
        $temp_own_photo= $_FILES['own']['name'];
        $workshop_photo= $_FILES['workshop']['name'];
        $temp_workshop_photo= $_FILES['workshop']['name'];
        $workimg1_photo= $_FILES['workimg1']['name'];
        $temp_workimg1_photo= $_FILES['workimg1']['name'];
        $workimg2_photo= $_FILES['workimg2']['name'];
        $temp_workimg2_photo= $_FILES['workimg2']['name'];
        $adhar_photo= $_FILES['adharcard']['name'];
        $temp_adhar_photo= $_FILES['adharcard']['name'];
        $pan_photo= $_Files['pancard']['name'];
        $temp_pan_photo= $_Files['pancard']['name'];
        $index_photo= $_Files['shopindex']['name'];
        $temp_index_photo= $_Files['shopindex']['name'];
      
        $folder='adminimages/'; 
        $data=[];
        $data=[$own_photo,$workshop_photo,$workimg1_photo,$workimg2_photo,$adhar_photo,$pan_photo,$index_photo];

   print_r($data);
        
      }

      ?>