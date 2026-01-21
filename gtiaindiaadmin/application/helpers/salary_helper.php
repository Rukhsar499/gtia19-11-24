<?php
/************************************************
 * This helper is used for Salary Information *
 ************************************************/
 
 function salaryactivecheck($employee_ID,$salary_date)
{
	$salaryactive="";
   $CI = & get_instance();
   $CI->load->model('admin/Employeesalarymodel');
   $salaryactive=$CI->Employeesalarymodel->getempsalaryactive($employee_ID,$salary_date); 
   return $salaryactive ; 
	
}