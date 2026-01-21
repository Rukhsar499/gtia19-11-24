<?php
class Employeefrontmodel extends CI_Model
{
    public function __construct()
	{
        parent::__construct();
        $this->load->database();
	}
	
	public function insertData($arr,$emp_id)
        {
			 
			
			if(empty($emp_id))
			{
        	
        		$chk=$this->db->insert('employee_information', $arr); 
        		if(!empty($chk))
        		{
        			$cid=$this->db->insert_id();
					
					return $cid;
					
				}
             }
			 
			 if(!empty($emp_id))
		   {
			   
			   
			   
        		$this->db->where('employee_ID', $emp_id);
        		$query = $this->db->update('employee_information', $arr);
        		if(!empty($query))
        		{			
        	       return $emp_id;
				}
				
		   }	
       }
	   
	public function frontgetprojectIDbyempid($employee_ID){
		   
		$sql="select project_id from employee_information where employee_ID=".$employee_ID." AND  deletion_flag=0 AND emp_status=0 ";
        $query=$this->db->query($sql);
			$result=$query->row();
			if(!empty($result))
			{
				return $result->project_id;
			}
			else
			{
				return "";
			}		
		   
	   }
	   
	   public function frontgetmanagerIDbyempid($employee_ID){
		   
		$sql="select manager_id from employee_information where employee_ID=".$employee_ID." AND  deletion_flag=0 AND emp_status=0 ";
        $query=$this->db->query($sql);
			$result=$query->row();
			if(!empty($result))
			{
				return $result->manager_id;
			}
			else
			{
				return "";
			}		
		   
	   }

  }	   