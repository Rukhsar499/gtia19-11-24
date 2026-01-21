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
	   
	     if(strlen($portal_id)<=4)
		 {	 
          $this->db->where('employee_ID', $portal_id);
	     }
		 else{
			 
			$this->db->where('portal_id', $portal_id); 
		 }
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
	
	public function empworkattendenceInsert($arr) {
		
		$chk=$this->db->insert('tbl_work_assing', $arr); 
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
					
					
					return 1;
				}
				else{
					
					return 0;
				}
		
		
	}

     public function empupdatepass($employee_ID,$confirm_password){
		 if(!empty($employee_ID)){
			 $arr=array();
			 $arr['password']=$confirm_password;
		 $this->db->where('employee_ID', $employee_ID);
         $query = $this->db->update('employee_information', $arr);
        		if(!empty($query))
        		{			
        	       return $employee_ID;
				}
		 
		 
	    }	
	 
	 } 
	 
	 public function empupdatefcmToken($portal_id,$fcm_token){
		 if(!empty($portal_id)){
			 $arr=array();
			 $arr['fcm_token']=$fcm_token;
		 $this->db->where('portal_id', $portal_id);
         $query = $this->db->update('employee_information', $arr);
        		if(!empty($query))
        		{			
        	       return $portal_id;
				}
		 
		 
	    }	
	 
	 }
	 
	 public function empupdatefcmTokenbyID($employee_ID,$fcm_token){
		 if(!empty($employee_ID)){
			 $arr=array();
			 $arr['fcm_token']=$fcm_token;
		 $this->db->where('employee_ID', $employee_ID);
         $query = $this->db->update('employee_information', $arr);
        		if(!empty($query))
        		{			
        	       return $employee_ID;
				}
		 
		 
	    }	
	 
	 }
	 
	 public function updatelogoutempattendence($data,$arrival_date,$user_id){
		 
		 
		 $sql="select * from  employee_attendence where employee_ID=".$user_id." AND arrival_date='".$arrival_date."' ";
			
			$query=$this->db->query($sql);
			$row=$query->row();
			
				if(!empty($row)){
					$this->db->where('arrival_date',$arrival_date);
                    $this->db->where('employee_ID',$user_id);
		            $query = $this->db->update('employee_attendence',$data);
					
					return 1;
				}
				else{
					
					return 0;
				}
		 
		 
		 
		 
	 }
	 
	 public function updatecurrentlatitude($employee_ID,$arrival_date,$lat,$long){
		 
		 if(!empty($employee_ID)){
			 $arr=array();
			 $arr['current_latitude']=$lat;
			 $arr['current_lognitude']=$long;
		     $this->db->where('arrival_date',$arrival_date);	 
		     $this->db->where('employee_ID', $employee_ID);
             $query = $this->db->update('employee_attendence', $arr);
        		if(!empty($query))
        		{			
        	       return $employee_ID;
				}
		 
		 
	    }
		 
	 }
	 
	 public function getempdepartureaddress($arrival_date,$user_id){
		 
		$sql="select departure_address from  employee_attendence where employee_ID=".$user_id." AND arrival_date='".$arrival_date."' ";
			
			$query=$this->db->query($sql);
			$row=$query->row(); 
			if(!empty($row)){
					
					
					return $row->departure_address;
				}
				else{
					
					return "";
				}
		 
		 
	 }
	 
	 public function getemplatlongdetails($arrival_date,$user_id){
		 
		 
		 $sql="select latitude,lognitude,current_latitude,current_lognitude,total_distance from  employee_attendence where employee_ID=".$user_id." AND arrival_date='".$arrival_date."' ";
			
			$query=$this->db->query($sql);
			$row=$query->row(); 
			if(!empty($row)){
					
					
					return $row;
				}
				else{
					
					return "";
				}
		 
		 
	 }
}
?>	