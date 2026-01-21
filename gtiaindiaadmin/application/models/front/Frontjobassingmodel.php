<?php

class Frontjobassingmodel extends CI_Model
{
    public function __construct()
	{
        parent::__construct();
        $this->load->database();
	}
	
	public function frontgetjobstarttime($workscheduleunique_ID){
		
		
		$sql="SELECT 	job_start_time  FROM tbl_job_assigned  WHERE job_id='".$workscheduleunique_ID."'  ";
		
		$query=$this->db->query($sql);
			$result=$query->row();
			if(!empty($result))
			{
				return $result->job_start_time;
			}
			else
			{
				return "";
			}	
		
	}
	
	public function frontgetjobendtime($workscheduleunique_ID){
		
		$sql="SELECT 	job_end_time  FROM tbl_job_assigned  WHERE job_id='".$workscheduleunique_ID."'  ";
		
		$query=$this->db->query($sql);
			$result=$query->row();
			if(!empty($result))
			{
				return $result->job_end_time;
			}
			else
			{
				return "";
			}	
		
		
		
	}
	
	
	public function frontgetworkstatus($workscheduleunique_ID){
		
		$sql="SELECT 	work_status  FROM tbl_job_assigned  WHERE job_id='".$workscheduleunique_ID."'  ";
		
		$query=$this->db->query($sql);
			$result=$query->row();
			if(!empty($result))
			{
				return $result->work_status;
			}
			else
			{
				return "";
			}	
		
	}
	
	public function frontgetjobcomment($workscheduleunique_ID){
		
		
		$sql="SELECT 	comments  FROM tbl_job_assigned  WHERE job_id='".$workscheduleunique_ID."'  ";
		
		$query=$this->db->query($sql);
			$result=$query->row();
			if(!empty($result))
			{
				return $result->comments;
			}
			else
			{
				return "";
			}	
	}
	
	public function frontgetjobdistance($workscheduleunique_ID){
		
		$sql="SELECT 	distance  FROM tbl_job_assigned  WHERE job_id='".$workscheduleunique_ID."'  ";
		
		$query=$this->db->query($sql);
			$result=$query->row();
			if(!empty($result))
			{
				return $result->distance;
			}
			else
			{
				return "";
			}	
		
	}
	
		   
    
}	