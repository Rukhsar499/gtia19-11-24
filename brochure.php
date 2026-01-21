<?php
include('database.php');
 if(!empty($_POST)){
	 
	 $apply_date=date('Y-m-d H:i:s');
	 $created_at=date('Y-m-d');
	$sql = "INSERT INTO tbl_brochure(user_name,email,phone,apply_date,created_at)VALUES ('".$_POST["user_name"]."','".$_POST["email"]."','".$_POST["phone"]."','".$apply_date."','".$created_at."')"; 
	mysqli_query($conn, $sql);
 	  
	//$to="sangbaran82@gmail.com";  
	$to="enquiry1@gtiaindia.org"; 
$subject="There is a new brochure download on your website, please find the below details";	  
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
        <div style="margin: 50px 0;">
            <label>Name:'. $_POST['user_name'].'</label><br><br>
          
            <label>Email Address:'.$_POST['email'].'</label><br><br>
            <label>Contact No: '. $_POST['phone'].' </label><br><br>
            <label>Course: '. $_POST['course'].' </label><br><br>
            <label>Center: '. $_POST['centre'].' </label><br><br>
            
        </div>
    </div>

</body>

</html>';

$headers = "MIME-Version: 1.0" . "\r\n";
$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";

// More headers
$headers .= 'From: <enquiry1@gtiaindia.org>' . "\r\n";
$headers .= 'CC: <vishal.sriastaw@gmail.com>' . "\r\n";

$headers .= 'Bcc: <databackup@digitalwolf.co.in>' . "\r\n";


  if(mail($to,$subject,$message,$headers)){
	  
	  
	  
	##################################################### MAIL  FOR  STUDENT #############################################################
	$message="";
    $to=$_POST['email'];  
$subject="Hi " .$_POST['user_name']." please download the brochure from GTIA";	  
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
        <p> HI '.$_POST['user_name'].'</p></p>
		<p>Thank you for your enquiry on our website.</p>
		<p><a href="https://gtiaindia.org/GTIA_Brochure.pdf">Please click here to download the brochure.</a></p>
		<p>Regards</p>
		<p>GTIA Team</p>
                <p>For other enquiry please contact us +917604014541 / +917604014542.</p>
    </div>

</body>

</html>';

$headers = "MIME-Version: 1.0" . "\r\n";
$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";

// More headers
$headers .= 'From: <enquiry1@gtiaindia.org>' . "\r\n";

///mail($to,$subject,$message,$headers);
 if(mail($to,$subject,$message,$headers)){
    ##################################################### MAIL FOR STUDENT END ###########################################################	
	  
	    echo 1; 
   }
   else
   {
      echo 2;
   }
	  
  }
  else{
	  
	  echo 2;
  }
  
	  
	  
	  
 
  }

?>