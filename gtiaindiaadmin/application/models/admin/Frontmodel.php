<?php
class Frontmodel extends CI_Model
{
    public function __construct()
	{
        parent::__construct();
        $this->load->database();
	}
	
	 public function authenticate($portal_id, $password) {
       $this->db->from('employee_information');
       $this->db->where('portal_id', $portal_id);
        $this->db->where('password', $password);
        $this->db->where('employment_status', '1');
		$this->db->where('deletion_flag', '0');
        
        $this->db->limit(1);

        $query = $this->db->get();
        // print_r($query->result());
        // die;
        return $query->result();
    }
	
	 public function getempattendence($employee_ID,$date) {
		 $this->db->from('employee_attendence');
		  $this->db->where('employee_ID', $employee_ID);
		  $this->db->where('arrival_date', $date);
		  $this->db->limit(1);
          $query = $this->db->get();
		  return $query->result();
        
	 }

    public function empattendenceInsert($arr) {
		
		$chk=$this->db->insert('employee_attendence', $arr); 
        		if(!empty($chk))
        		{
        			$cid=$this->db->insert_id();
					return $cid;
        			
        		}

    }

    public function empattendenceUpdate($arr,$id)
    {
		
		        $this->db->where('employeeattend_ID', $id);
        		$query = $this->db->update('employee_attendence', $arr);
        		if(!empty($query))
        		{			
        	       return 1;
				}
	}

    public function empattendenceStatus($empstatusID){
		
		$sql="select attendence_status from  employee_attendence where employeeattend_ID='".$empstatusID."'";
			
			$query=$this->db->query($sql);
			$row=$query->row();
			
				return $row;
			
			
		
		
	}

    public function empcheckpass($employee_ID,$password){
		
		
		$sql="select * from  employee_information where employee_ID=".$employee_ID." AND password='".$password."' ";
			
			$query=$this->db->query($sql);
			$row=$query->row();
			
				if(!empty($row)){
					
					
					echo 1;
				}
				else{
					
					echo 0;
				}
		
		
	}

     public function empupdatepass($employee_ID,$confirm_password){
		 if(!empty($employee_ID)){
			 $arr=array();
			 $arr['password']=$confirm_password;
		 $this->db->where('employee_ID', $emp_id);
         $query = $this->db->update('employee_information', $arr);
        		if(!empty($query))
        		{			
        	       return $emp_id;
				}
		 
		 
	    }	
	 
	 } 
}
?>	