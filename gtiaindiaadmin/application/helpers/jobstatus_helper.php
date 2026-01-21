<?php
/************************************************
 * This helper is used for Job Status Information *
 ************************************************/
 
 function getjobstarttime($workscheduleunique_ID)
{
	$jobstarttime="";
   $CI = & get_instance();
   $CI->load->model('front/Frontjobassingmodel');
   $jobstarttime=$CI->Frontjobassingmodel->frontgetjobstarttime($workscheduleunique_ID); 
   return $jobstarttime ; 
	
}

function getjobendtime($workscheduleunique_ID)
{
	
	$jobendtime="";
   $CI = & get_instance();
   $CI->load->model('front/Frontjobassingmodel');
   $jobendtime=$CI->Frontjobassingmodel->frontgetjobendtime($workscheduleunique_ID); 
   return $jobendtime ; 
	
}

function getworkstatus($workscheduleunique_ID)
{
	$workstatus="";
   $CI = & get_instance();
   $CI->load->model('front/Frontjobassingmodel');
   $workstatus=$CI->Frontjobassingmodel->frontgetworkstatus($workscheduleunique_ID); 
   return $workstatus ; 
	
	
}

function getjobcomment($workscheduleunique_ID)
{
	
	$jobcomment="";
   $CI = & get_instance();
   $CI->load->model('front/Frontjobassingmodel');
   $jobcomment=$CI->Frontjobassingmodel->frontgetjobcomment($workscheduleunique_ID); 
   return $jobcomment ; 
}


function getjobdistance($workscheduleunique_ID)
{
	
	$jobdistance="";
   $CI = & get_instance();
   $CI->load->model('front/Frontjobassingmodel');
   $jobdistance=$CI->Frontjobassingmodel->frontgetjobdistance($workscheduleunique_ID); 
   return $jobdistance ; 
}