<?php
/************************************************
 * This helper is used for MANAGER ATTENDENCE Authentication *
 ************************************************/
 
 function checkmanagerattendence($manager_id,$date)
{
	$fl="";
    $CI = & get_instance();
    $CI->load->model('admin/Managerattendencemodel','Managerattendencemodel');
   
    $fl=$CI->Managerattendencemodel->getmanagerattendence($manager_id,$date);
	 if ($fl ) {
            $row = $fl;
    return $row;
}else{
	
	return $fl;
}

}

function get_totalattendence_by_manager($employee_ID,$managerID,$arrivaldate){
 $fl="";
 $CI = & get_instance();
 $CI->load->model('admin/Managerattendencemodel','Managerattendencemodel');
 $total=$CI->Managerattendencemodel->gettotalattendencestatusbymanager($employee_ID,$managerID,$arrivaldate);
 echo $total;
}

function get_attendence_by_manager($currentDate,$empID){
 $fl="";
 $CI = & get_instance();
 $CI->load->model('admin/Managerattendencemodel','Managerattendencemodel');
 $row=$CI->Managerattendencemodel->get_attendence_by_managerDetail($currentDate,$empID);
 if(count($row) > 0){
	
 return $row;
 
 }
 else{
	 return "";
 }
}

function getadminRemark($empID,$arrivaldate){
	
	$remark="";
	$CI = & get_instance();
    $CI->load->model('admin/Monthlyempattendenceapprovedmodel','Monthlyempattendenceapprovedmodel');
	$remark=$CI->Monthlyempattendenceapprovedmodel->get_approve_admin_remark($empID,$arrivaldate);
	return $remark;
}

function getadminApprovestaus($empID,$arrivaldate){
	
	$approvestatus="";
	$CI = & get_instance();
    $CI->load->model('admin/Monthlyempattendenceapprovedmodel','Monthlyempattendenceapprovedmodel');
	$approvestatus=$CI->Monthlyempattendenceapprovedmodel->get_approve_admin_status($empID,$arrivaldate);
	return $approvestatus;
	
	
	
}