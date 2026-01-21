<?php
/************************************************
 * This helper is used for Employee Information *
 ************************************************/
 
 function sinempinfo($employee_ID)
{
   $CI = & get_instance();
   $CI->load->model('admin/employeemodel');
   $sngdetails=$CI->employeemodel->getEmployee($employee_ID); 
   return $sngdetails ; 
	
}

function scanimageDetailsEmp($employee_ID)
{
   $CI = & get_instance();
   $CI->load->model('front/Imagesmodel');
   $sngdetails=$CI->Imagesmodel->scanimageDetails($employee_ID); 
   return $sngdetails ; 
	
}

function get_employeeidbyprojectmanager($managerid)
{
   $CI = & get_instance();
   $CI->load->model('admin/Projectmanagermodel');
   $employeeid=$CI->Projectmanagermodel->getprojectmanagerEmployeeID($managerid); 
   return $employeeid ; 
	
}

function getdownloadimage($employee_ID){
	$downloaddetails="";
	$CI = & get_instance();
   $CI->load->model('admin/employeemodel');
   $downloaddetails=$CI->employeemodel->getdownloadimagebyempid($employee_ID); 
   return $downloaddetails ;
	
	
}


function getprojectIDbyempid($employee_ID){
	$project_id="";
	$CI = & get_instance();
   $CI->load->model('front/Employeefrontmodel');
   $project_id=$CI->Employeefrontmodel->frontgetprojectIDbyempid($employee_ID); 
   return $project_id ;
	
	
}
function getmanagerIDbyempid($employee_ID){
	$manager_id="";
	$CI = & get_instance();
   $CI->load->model('front/Employeefrontmodel');
   $manager_id=$CI->Employeefrontmodel->frontgetmanagerIDbyempid($employee_ID); 
   return $manager_id ;
	
	
}