<?php
class Empmndtmodel extends CI_Model
{
    public function __construct()
	{
        parent::__construct();
        $this->load->database();
	}
	
	 public function getEmpmndt()
		{
			
			$sql="select emr.name,emr.project,emr.project_head from emp_manager_relation emr
			      inner join employee_information on emr.employee_ID=employee_information.employee_ID
				  inner join project_master on emr.project_id=project_master.project_id
				  inner join project_managers on emr.manager_id=project_managers.manager_id
				  where emr.emp_status=0";
			     
			$query=$this->db->query($sql);
			$result=$query->result();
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
?>