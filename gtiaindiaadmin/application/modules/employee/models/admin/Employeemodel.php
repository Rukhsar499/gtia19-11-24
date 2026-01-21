<?php
class employeemodel extends CI_Model
{
    public function __construct()
	{
        parent::__construct();
        $this->load->database();
	}
    
	public function loademployee()
	{
		$sql="select * from `employee_information`";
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
	
	public function loademployeesingle($id)
	{
		$sql="select * from employee_information where employee_ID='".$id."'";
		$query=$this->db->query($sql);
		$row=$query->row();
		if(!empty($row))
		{
			return $row;
		}
		else
		{
			return "";
		}
	}
	
	public function insertData($arr,$id)
        {
        	// print_r($imagearray);die;
			
			if(empty($id))
			{
        	
        		$chk=$this->db->insert('employee_information', $arr); 
        		if(!empty($chk))
        		{
        			$cid=$this->db->insert_id();
					return $cid;
        			
        		}
				
			}
           if(!empty($id))
		   {
        		$this->db->where('employee_ID', $id);
        		$query = $this->db->update('employee_information', $arr);
        		if(!empty($query))
        		{			
        	       return 1;
				}
				
		   }	
        }
	
	public function deleteemployee($id)
	{
		 
		$sql="delete from employee_information where employee_ID='".$id."'";
		$query=$this->db->query($sql);
		if(!empty($query))
		{
			return 1;
		}
		else
		{
			return "";
		}
	}
}