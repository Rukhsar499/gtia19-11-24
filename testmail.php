<?php


use PHPMailer\PHPMailer\PHPMailer; 
use PHPMailer\PHPMailer\Exception; 
 
// Include PHPMailer library files 
require 'PHPMailer/Exception.php'; 
require 'PHPMailer/PHPMailer.php'; 
require 'PHPMailer/SMTP.php'; 
 
// Create an instance of PHPMailer class 
$mail = new PHPMailer;


//$mail->isSMTP();
$mail->Host     = 'smtp.gtiaindia.org';
$mail->SMTPAuth = true;
$mail->Username = "enquiry@gtiaindia.org";
$mail->Password = 'India#123';
$mail->setFrom('enquiry@gtiaindia.org', 'Alias');
$mail->addReplyTo("enquiry@gtiaindia.org", "Alias");
$mail->SMTPSecure = 'tls';
$mail->Port     = 25;
// Add cc or bcc  
$mail->addCC('bithin.moulick@rtns.in'); 
$mail->addBCC('enquiry@gtiaindia.org');
// $mail->addCC('sangbaran.karmakar@rtns.in'); 
 
// Email subject 
$mail->Subject = 'Send Email via SMTP using PHPMailer'; 
 
// Set email format to HTML 
$mail->isHTML(true); 
 
// Email body content 
$mailContent = ' 
    <h2>Send HTML Email using SMTP Server in PHP</h2> 
    <p>It is a test email by CodexWorld, sent via SMTP server with PHPMailer using PHP.</p> 
    <p>Read the tutorial and download this script from <a href="https://www.codexworld.com/">CodexWorld</a>.</p>'; 
$mail->Body = $mailContent; 
 
// Send email 
if(!$mail->send()){ 
    echo 'Message could not be sent. Mailer Error: '.$mail->ErrorInfo; 
}else{ 
    echo 'Message has been sent.'; 
}
?>