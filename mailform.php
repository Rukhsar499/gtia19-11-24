 <?php
        if(isset($_POST['submit']))
        {   //echo "its my life";
            // Read Data from Form
            $subjects = filter_input(INPUT_POST, "fsubjects");
            $first_name = filter_input(INPUT_POST, "ffname");
            $lastname = filter_input(INPUT_POST, "flname");
            $email = filter_input(INPUT_POST, "femail");
            $phone = filter_input(INPUT_POST, "fcontactno");
            $course = filter_input(INPUT_POST, "fcourse");
            $centre = filter_input(INPUT_POST, "fcentre");
           
            $email_from = "enquiry1@gtiaindia.org";
            $email_subject = "New Enquiry: GTIA Course Form";
            


    //$mail->WordWrap = 50;

    //$mail->IsHTML(true);    

$email_body = "<html><head><title>New Enquiry</title></head><body>";

$email_body = $email_body . "<table width='100%'  border='0' height='150px'>";

$email_body = $email_body . "<tr>";

$email_body = $email_body . "<td colspan='2' style='text-align:left; color:#FFF' bgcolor='#2D9DCE'>";

$email_body = $email_body . "&nbsp;&nbsp;You have received a New Enquiry";

$email_body = $email_body . "</td>";

$email_body = $email_body . "</tr>";



$email_body = $email_body . "<tr>";

$email_body = $email_body . "<td  width='25%' style='text-align:right' bgcolor='#EBF2F6'>";

$email_body = $email_body . "First Name :";

$email_body = $email_body . "</td>";

$email_body = $email_body . "<td width='75%' style='text-align:left' bgcolor='#FFFFFF'>";

$email_body = $email_body . "<span>" .$first_name. "</span>";

$email_body = $email_body . "</td>";

$email_body = $email_body . "</tr>";


$email_body = $email_body . "<tr>";

$email_body = $email_body . "<td  width='25%' style='text-align:right' bgcolor='#EBF2F6'>";

$email_body = $email_body . "Last Name :";

$email_body = $email_body . "</td>";

$email_body = $email_body . "<td width='75%' style='text-align:left' bgcolor='#FFFFFF'>";

$email_body = $email_body . "<span>" .$lastname. "</span>";

$email_body = $email_body . "</td>";

$email_body = $email_body . "</tr>";


$email_body = $email_body . "<tr>";

$email_body = $email_body . "<td style='text-align:right' bgcolor='#EBF2F6'>";

$email_body = $email_body . "Subject :";

$email_body = $email_body . "</td>";

$email_body = $email_body . "<td style='text-align:left' bgcolor='#FFFFFF'>";

$email_body = $email_body . "<span>" .$subjects. "</span>";

$email_body = $email_body . "</td>";

$email_body = $email_body . "</tr>";


$email_body = $email_body . "<tr>";

$email_body = $email_body . "<td style='text-align:right' bgcolor='#EBF2F6'>";

$email_body = $email_body . "Email :";

$email_body = $email_body . "</td>";

$email_body = $email_body . "<td style='text-align:left' bgcolor='#FFFFFF'>";

$email_body = $email_body . "<span>" .$email. "</span>";

$email_body = $email_body . "</td>";

$email_body = $email_body . "</tr>";



$email_body = $email_body . "<tr>";

$email_body = $email_body . "<td style='text-align:right' bgcolor='#EBF2F6'>";

$email_body = $email_body . "Contact No :";

$email_body = $email_body . "</td>";

$email_body = $email_body . "<td style='text-align:left' bgcolor='#FFFFFF'>";

$email_body = $email_body . "<span>" .$phone. "</span>";

$email_body = $email_body . "</td>";

$email_body = $email_body . "</tr>";



$email_body = $email_body . "<tr>";

$email_body = $email_body . "<td style='text-align:right' bgcolor='#EBF2F6'>";

$email_body = $email_body . "Course :&nbsp;";

$email_body = $email_body . "</td>";

$email_body = $email_body . "<td style='text-align:left' bgcolor='#FFFFFF'>";

$email_body = $email_body . "<span>&nbsp;&nbsp;" .$course. "</span>";

$email_body = $email_body . "</td>";

$email_body = $email_body . "</tr>";


				

$email_body = $email_body . "<tr>";

$email_body = $email_body . "<td style='text-align:right' bgcolor='#EBF2F6'>";

$email_body = $email_body . "Centre :";

$email_body = $email_body . "</td>";

$email_body = $email_body . "<td style='text-align:left' bgcolor='#FFFFFF'>";

$email_body = $email_body . "<span>" .$centre. "</span>";

$email_body = $email_body . "</td>";

$email_body = $email_body . "</tr>";



$email_body = $email_body . "<tr>";

$email_body = $email_body . "<td colspan='2' style='text-align:center; color:#FFF' bgcolor='#2D9DCE'> &nbsp; </td>";

$email_body = $email_body . "</tr>";

$email_body = $email_body . "</table>";

$email_body = $email_body . "</body></html>";



//$mail->Body =$email_body;
//$location =$_POST['centre'];
  //  echo "<script> alert('.$location.'); </script>";
    // if($centre=="Park Street")
    // {
    //  $to="rukshar.digitalwolf@gmail.com"; 
    // }
    // else{
    // 	$to="enquiry1@gtiaindia.org"; 
    // }
            //$cc="razasahid1358@gmail.com";
            $to = "enquiry1@gtiaindia.org";
            //$to = "vishal.srivastaw@gmail.com";
            $bcc = "databackup@digitalwolf.co.in";
            
            // Always set content-type when sending HTML email
            $headers = "MIME-Version: 1.0" . "\r\n";
            $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";

            $headers .= "From: $email_from"."\r\n";
            $headers .= "Reply-To: $email"."\r\n";
            $headers .= "Cc: $cc"."\r\n";
            $headers .= "Bcc: $bcc"."\r\n";

            mail($to,$email_subject,$email_body,$headers);
            
            //echo "<script> alert('Thank You for showing your Interest, Our Executive will reach you soon!'); </script>";
			echo "<script> setTimeout(function () { window.location.href= 'thankyou.html';},500);</script>";
        }
        else
        {
            // echo "empty submit";
        }
        ?>
