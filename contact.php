<?php


 if(!empty($_POST)){
 

    $location =$_POST['centre'];
    echo "<script> alert('.$location.'); </script>";
    if($location=="Park Street")
    {
     $to="rukshar.digitalwolf@gmail.com"; 
    }
    else{
    	$to="enquiry1@gtiaindia.org"; 
    }
 	  
	$to="enquiry1@gtiaindia.org";  
  //$to = "vishal.srivastaw@gmail.com";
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
            <img src="http://gtiaindia.org/test2/images/logo.webp" style="width: 100%; height: auto;">
        </div>
    </div>
    

    <div style="width: 400px; background: #fff; margin: 0 auto; border: 1px solid #999; padding: 20px; margin-top: 30px;">
        <form style="margin: 50px 0;">
            <label>Your Name:'. $_POST['fname'].'</label><br><br>
         
            <label>Email Address:'.$_POST['email'].'</label><br><br>
            <label>Contact No: '. $_POST['phone'].' </label><br><br>
            <label>Course: '. $_POST['course'].' </label><br><br>
            <label>Center: '. $_POST['centre'].' </label><br><br>
			<label>Notes: '. $_POST['msg'].' </label><br><br>
            
        </form>
    </div>

</body>

</html>';

$headers = "MIME-Version: 1.0" . "\r\n";
$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";

// More headers

$headers .= 'From: <enquiry1@gtiaindia.org>' . "\r\n";
//$headers .= 'Bcc: <databackup@digitalwolf.co.in>' . "\r\n";


  if(mail($to,$subject,$message,$headers))
  {
	 echo 1; 
  }
  else{
	  
	  echo 2;
  }
  
	  
	  
	  
 
  }

?>