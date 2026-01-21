<?php
        // $dbhost = 'localhost:3306';
		 $dbhost ='localhost';
         $dbuser = 'gtia_contact';
         $dbpass = 'gtia@@@12345###';
		 $database="gtia_contact";
         $conn = new mysqli($dbhost, $dbuser, $dbpass, $database);
   
         if(! $conn ){
            die('Could not connect: ' . mysqli_error());
         }
         //echo 'Connected successfully';
         //mysqli_close($conn);
      ?>