<?php
/************************************************
 * This helper is used for Leave Information *
 ************************************************/
 
 function leaveBlance($employee_ID)
{
	$balanceleave="";
   $CI = & get_instance();
   $CI->load->model('admin/Manageleavemodel');
   $balanceleave=$CI->Manageleavemodel->getBalanceLeave($employee_ID); 
   return $balanceleave ; 
	
}

function leaveEmployeename($employee_ID){
	
	$Employeename="";
   $CI = & get_instance();
   $CI->load->model('admin/Manageleavemodel');
   $Employeename=$CI->Manageleavemodel->getBalanceLeaveemployee($employee_ID); 
   return $Employeename ; 
	
}

function checkleavestatus($employee_ID,$From_Date,$To_Date){
	$leavestatus="";
	$CI = & get_instance();
   $CI->load->model('front/Leavemodel');
   $leavestatus=$CI->Leavemodel->checkleavestatusBYemployee($employee_ID,$From_Date,$To_Date);
   
  // echo "bithin=".$leavestatus;
  // die;
   if($leavestatus!=""){
   if($leavestatus==0 || $leavestatus==1 )
    {
        $CI->session->set_flashdata('errormessage','You have applyed live same date');
        $redirect=$CI->config->item('base_url').'leave';
        redirect($redirect);
    }
   }
	
   
	
}

function userleavepolicy()
{
	$leavedetails="";
   $CI = & get_instance();
   $CI->load->model('front/Leavemodel');
   $leavedetails=$CI->Leavemodel->getempleavepolicy(); 
   return $leavedetails ; 
	
}

function emptotalleavesal($employee_ID)
{
	$leavedetailsyear="";
   $CI = & get_instance();
   $CI->load->model('front/Leavemodel');
   $leavedetailsyear=$CI->Leavemodel->getempleavepolicyempbyyear($employee_ID); 
   return $leavedetailsyear ; 
	
}
function checkapprovedstatusempleave($approved_status,$id)
{
	if(!empty($approved_status)){
	$leavedetailsstaus="";
   $CI = & get_instance();
   $CI->load->model('front/Leavemodel');
   $leavedetailsstaus=$CI->Leavemodel->checkapprovedstatusempleavebystatus($approved_status,$id); 
  if(!empty($leavedetailsstaus))
    {
        $CI->session->set_flashdata('errormessage','your Approved status is exists');
        $redirect=$CI->config->item('base_url').'admin/leaveapply_list.html';
        redirect($redirect);
    }
	}
    else{
		$CI = & get_instance();
		$CI->session->set_flashdata('errormessage','your Approved status is exists');
        $redirect=$CI->config->item('base_url').'admin/leaveapply_list.html';
        redirect($redirect);
	}	
	
}

function getspecialleaveapprovestatus($empID){
	
	$specialleavestatus="";
   $CI = & get_instance();
   $CI->load->model('admin/Specialleavemodel');
   $specialleavestatus=$CI->Specialleavemodel->specialleaveapprovestatusbyemp($empID); 
   return $specialleavestatus ; 
	
	
}

function get_project_manageremail($manager_id){
	
	$projectmanagermail="";
   $CI = & get_instance();
   $CI->load->model('admin/Projectmanagermodel');
   $projectmanagermail=$CI->Projectmanagermodel->getprojectmanageremail($manager_id); 
   return $projectmanagermail ; 
	
	
}

function get_project_employeemail($employee_ID){
	
	$employeemail="";
   $CI = & get_instance();
   $CI->load->model('admin/Employeemodel');
   $employeemail=$CI->Employeemodel->getEmployee($employee_ID);
   if(!empty($employeemail)){   
   return $employeemail->email ; 
   }
   else{
	   return "";
   }
	
	
}

function checkmanageleaveaddstatus()
{
	$checkleaveaddstatus="";
   $CI = & get_instance();
   $CI->load->model('admin/Manageleavemodel');
   $checkleaveaddstatus=$CI->Manageleavemodel->getaddLeavestatusbymonth(); 
   if(!empty($checkleaveaddstatus)){
	   
	   $CI->session->set_flashdata('errormessage','your leave add is complete for this month');
        $redirect=$CI->config->item('base_url').'admin/manageleave.html';
        redirect($redirect);

   }   
	
}


?>