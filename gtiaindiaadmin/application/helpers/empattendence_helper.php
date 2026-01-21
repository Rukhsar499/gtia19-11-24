<?php
/************************************************
 * This helper is used for EMPLOYEE ATTENDENCE Authentication *
 ************************************************/
 
 function checkempattendence($employee_ID,$date)
{
    $CI = & get_instance();
    $CI->load->model('front/Frontmodel');
   
    $fl=$CI->Frontmodel->getempattendence($employee_ID,$date);
	 if (count($fl) > 0) {
            $row = $fl[0];
    return $row;
}else{
	
	return $fl;
}

}

function get_client_ip_server() {
	$CI = & get_instance();
	$ipaddress = '';
	
	
	 if($_SERVER['REMOTE_ADDR'])
		$ipaddress = $_SERVER['REMOTE_ADDR'];
	else
		$ipaddress = 'UNKNOWN';

	return $ipaddress;
}

function get_attendence_by_emp($currentDate,$empID,$project_id,$manager_id){
 $fl="";
 $CI = & get_instance();
 $CI->load->model('admin/Empattendencemodel','Empattendencemodel');
 $row=$CI->Empattendencemodel->get_attendence_by_empDetail($currentDate,$empID,$project_id,$manager_id);
 if(count($row) > 0){
	
 return $row;
 
 }
 else{
	 return "";
 }
}

function get_totalattendence_by_emp($employee_ID,$projectID,$managerID,$arrivaldate){
 $fl="";
 $CI = & get_instance();
 $CI->load->model('admin/Empattendencemodel','Empattendencemodel');
 $total=$CI->Empattendencemodel->gettotalattendencestatusbyemp($employee_ID,$projectID,$managerID,$arrivaldate);
 echo $total;
}
function get_emp_portalID($employee_ID)
{
	$portal_id="";
	$CI = & get_instance();
    $CI->load->model('admin/Projectemployeemanagermodel','Projectemployeemanagermodel');
	$portal_id=$CI->Projectemployeemanagermodel->get_emp_portalID_mnr($employee_ID);
	return $portal_id;
	
}

function get_employee_name($employee_ID){
	
	$name="";
	$CI = & get_instance();
    $CI->load->model('admin/Projectemployeemanagermodel','Projectemployeemanagermodel');
	$name=$CI->Projectemployeemanagermodel->get_employee_name_mnr($employee_ID);
	return $name;
	
}

function get_project_name($project_id){
	
	$project="";
	$CI = & get_instance();
    $CI->load->model('admin/Projectemployeemanagermodel','Projectemployeemanagermodel');
	$project=$CI->Projectemployeemanagermodel->get_project_name_mnr($project_id);
	return $project;
	
}

function get_project_head_name($manager_id){
	
	$manager="";
	$CI = & get_instance();
    $CI->load->model('admin/Projectemployeemanagermodel','Projectemployeemanagermodel');
	$manager=$CI->Projectemployeemanagermodel->get_project_head_name_mnr($manager_id);
	return $manager;
	
	
}

function getmanagerApprovestaus($empID,$arrivaldate){
	
	$approvestatus="";
	$CI = & get_instance();
    $CI->load->model('admin/Monthlyempattendenceapprovedmodel','Monthlyempattendenceapprovedmodel');
	$approvestatus=$CI->Monthlyempattendenceapprovedmodel->get_approve_manager_status($empID,$arrivaldate);
	return $approvestatus;
	
	
	
}

 function getmanagerRemark($empID,$arrivaldate){
	
	$remark="";
	$CI = & get_instance();
    $CI->load->model('admin/Monthlyempattendenceapprovedmodel','Monthlyempattendenceapprovedmodel');
	$remark=$CI->Monthlyempattendenceapprovedmodel->get_approve_manager_remark($empID,$arrivaldate);
	return $remark;
	
	
}

function dailygetempattenstatus($empID,$arrivaldate){
	
	$remarkdaily="";
	$CI = & get_instance();
    $CI->load->model('admin/Empexcelmodel','Empexcelmodel');
	$remark=$CI->Empexcelmodel->fetch_data_empattendence_daily($empID,$arrivaldate);
	return $remark;
	
	
	
	
}

function get_totalattendence_by_emp_daily($employee_ID,$projectID,$managerID,$arrivaldate,$date_to){
 $fl="";
 $CI = & get_instance();
 $CI->load->model('admin/Empattendencemodel','Empattendencemodel');
 $total=$CI->Empattendencemodel->gettotalattendencestatusbyempdaily($employee_ID,$projectID,$managerID,$arrivaldate,$date_to);
 echo $total;
}