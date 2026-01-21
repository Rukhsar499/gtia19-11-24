<?php
class Jobassignedmodel extends CI_Model
{
    public function __construct()
	{
        parent::__construct();
        $this->load->database();
	}
    
	
	 

       

        public function insertjob($arr)

        {

           
                $chk=$this->db->insert('tbl_job_assigned', $arr);

                if(!empty($chk))

                {

                    $cid=$this->db->insert_id();

                    return $cid;

                   

                }

         }

       

        public function updatejob($arr,$id)

        {

                $this->db->where('job_id', $id);

                $query = $this->db->update('tbl_job_assigned', $arr);

                if(!empty($query))

                {           

                   return 1;

                }

        }
		
		public function updateworkstatusstart($job_id,$schedule_date,$user_id){
			
			$workstatus=array();
			$workstatus['workschedule_status']='1';
			$this->db->where('workscheduleunique_ID', $job_id);
			$query = $this->db->update('field_work_schedule', $workstatus);

                if(!empty($query))

                {           

                   return 1;

                }
			
			
		}
		
		public function updateworkstatusend($job_id,$schedule_date,$user_id,$work_status){
			
			$workstatus=array();
			$workstatus['workschedule_status']='2';
			$workstatus['work_status']=$work_status;
			$this->db->where('workscheduleunique_ID', $job_id);
			$query = $this->db->update('field_work_schedule', $workstatus);

                if(!empty($query))

                {           

                   return 1;

                }
			
			
		} 
		
		public function getjoblatlong($job_id,$user_id){
			
			
			 $sql="select job_latitude,job_lognitude from  tbl_job_assigned where employee_ID=".$user_id." AND job_id='".$job_id."' ";
			
			$query=$this->db->query($sql);
			$row=$query->row();
			
				if(!empty($row)){
					
				return 	$row;
				}
                else{
					
					return "";
				}				
		}
		
		
		public function getemplatlong($user_id){
			
			$arrival_date=date('Y-m-d');
			
			$sql="select current_latitude,current_lognitude,total_distance from  employee_attendence where employee_ID=".$user_id." AND arrival_date='".$arrival_date."' ";
			
			$query=$this->db->query($sql);
			$row=$query->row();
			
			if(!empty($row))
			{
				return $row;
				
			}
            else{
				
				
				return "";
			}			
			
			
		}
		
		
		public function updatejobdistance($job_id,$user_id,$distance){
			
			
			if(!empty($job_id)){
			 $arr=array();
			 $arr['distance']=$distance;
			 
		     $this->db->where('job_id',$job_id);	 
		     $this->db->where('employee_ID', $user_id);
             $query = $this->db->update('tbl_job_assigned', $arr);
        		if(!empty($query))
        		{			
        	       return $job_id;
				}
		 
		 
	    }
		}
		
		
		public function updateempdistance($employee_ID,$distanceB,$lat,$long){
			if(!empty($employee_ID)){
			$arrival_date=date('Y-m-d');	
			 $arr=array();
			 $arr['current_latitude']=$lat;
			 $arr['current_lognitude']=$long;
			 $arr['total_distance']=$distanceB;
		     $this->db->where('arrival_date',$arrival_date);	 
		     $this->db->where('employee_ID', $employee_ID);
             $query = $this->db->update('employee_attendence', $arr);
        		if(!empty($query))
        		{			
        	       return $employee_ID;
				}
		 
		 
	    }
			
			
		}
		
		public function updatelastempdistance($employee_ID,$distanceB,$distance){
			
			
			if(!empty($employee_ID)){
			$arrival_date=date('Y-m-d');	
			 $arr=array();
			 $arr['last_distance']=$distance;
			 $arr['total_distance']=$distanceB;
		     $this->db->where('arrival_date',$arrival_date);	 
		     $this->db->where('employee_ID', $employee_ID);
             $query = $this->db->update('employee_attendence', $arr);
        		if(!empty($query))
        		{			
        	       return $employee_ID;
				}
		 
		 
	    }
			
		}
		
		
		
		
		
}