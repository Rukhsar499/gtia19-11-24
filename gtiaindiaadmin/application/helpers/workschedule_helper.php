<?php
/************************************************
 * This helper is used for Work schedule Action *
 ************************************************/



function monthlyworkschedule($employee_ID,$project_id,$manager_id)
{
	$workscheduledetails="";
    $CI = & get_instance();
    $CI->load->model('front/Workschedulemodel');
    $workscheduledetails=$CI->Workschedulemodel->monthlyworkscheduledetails($employee_ID,$project_id,$manager_id);
    return $workscheduledetails;
}