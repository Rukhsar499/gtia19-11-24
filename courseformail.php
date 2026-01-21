<?php 

include('database.php');
 
	

  if(!empty($_POST)){
	  
	 $apply_date=date('Y-m-d H:i:s');
	 $created_date=date('Y-m-d');
	$sql = "INSERT INTO tbl_apply_form(fname,lname,email,phone,course,centre,apply_date,created_date)VALUES ('".$_POST["fname"]."','".$_POST["lname"]."','".$_POST["email"]."','".$_POST["phone"]."','".$_POST["course"]."','".$_POST["centre"]."','".$apply_date."','".$created_date."')"; 
	mysqli_query($conn, $sql); 
	  
	  
 	  
	$to="sangbaran82@gmail.com,enquiry1@gtiaindia.org";  
$subject="There is a new enquiry on your website, please find the below details";	  
$message = '
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>GTIA</title>
    <style>
        * {
            margin: 0;
            padding: 0;
        }

        body {
            background: #e8e8e8;
        }

    </style>
</head>

<body>

    <div style="width: 400px; background: #fff; margin: 0 auto; border: 1px solid #999; padding: 20px;">
        <div style="width: 250px;">
            <img src="https://gtiaindia.org/images/logo.webp" style="width: 100%; height: auto;">
        </div>
    </div>
    

    <div style="width: 400px; background: #fff; margin: 0 auto; border: 1px solid #999; padding: 20px; margin-top: 30px;">
        <form style="margin: 50px 0;">
            <label>First Name:'. $_POST['fname'].'</label><br><br>
            <label>Last Name: '. $_POST['lname'].'</label><br><br>
            <label>Email Address:'.$_POST['email'].'</label><br><br>
            <label>Contact No: '. $_POST['phone'].' </label><br><br>
            <label>Enquiry for the course:'.$_POST['course'].'</label><br><br>
            <label>Enquiry for the centre:'. $_POST['centre'].' </label>
        </form>
    </div>

</body>

</html>';

$headers = "MIME-Version: 1.0" . "\r\n";
$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";

// More headers
$headers .= 'From: <enquiry1@gtiaindia.org>' . "\r\n";


  if(mail($to,$subject,$message,$headers)){
	  
	 echo 1; 
	  
  }
  else{
	  
	  echo 2;
  }
  
	  
	  
	  
 
  }

?>