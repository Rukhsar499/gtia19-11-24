<?php
class Userpayslipmodel extends CI_Model
{
    public function __construct()
	{
        parent::__construct();
        $this->load->database();
	}
	public function usergetpayslipdetailsbypdf($project_id,$employee_ID,$portal_id,$payyear,$paymonth){
		
	$sql="SELECT UM.*,VM.designation,VM.branch,VM.project,VM.adhaar,VM.pan,VM.uan,VM.esinumber,VM.join_date,VM.bankname,VM.account_number,VM.ifsc,VM.location,VM.resignation_date,VM.account_holder_name";
    $fromb = " FROM `employee_salary` UM, `employee_information` VM ";
    $whered = "WHERE UM.deletion_flag = 0 AND VM.deletion_flag=0 AND UM.employee_ID=VM.employee_ID ";
			$order = " ORDER BY UM.salary_ID DESC ";
			
			if(!empty($project_id))

	        {
			           $whered .= "  AND UM.project_id=".$project_id." ";

		    }
			if(!empty($employee_ID))

	        {
			           $whered .= "  AND UM.employee_ID=".$employee_ID." ";

		    }
			if(!empty($portal_id))

	        {
			           $whered .= "  AND UM.employee_ID=".$employee_ID." ";

		    }
			
			if(!empty($payyear) ){
				
			$whered .= " AND  YEAR(UM.salary_date ) = '".$payyear."'";	
				
				
			}
			if(!empty($payyear) ){
				
			$whered .= " AND  MONTH(UM.salary_date ) = '".$paymonth."'";	
				
				
			}
			if(!empty($manager_id))

	        {
			          // $whered .= "  AND EMPATTEN.manager_id=".$manager_id." ";

		    }
			
			
			
			 $queryx = $sql.$fromb.$whered.$order;
			
			$query=$this->db->query($queryx);
			$result=$query->row();
			if(!empty($result))
			{
				return $result;
			}
			else
			{
				return "";
			}

            			
		
	}
}	