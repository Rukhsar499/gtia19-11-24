<?php
/************************************************
 * This helper is used for Holi day Information *
 ************************************************/
 
function get_attendenceholi_by_emp($currentDate,$empID,$project_id,$manager_id){
 $fl="";
 $CI = & get_instance();
 $CI->load->model('front/Holidaymodel','Holidaymodel');
 $row=$CI->Holidaymodel->get_attendenceholi_by_empDetail($currentDate,$empID,$project_id,$manager_id);
 if(count($row) > 0){
	
 return $row;
 
 }
 else{
	 return "";
 }
}

