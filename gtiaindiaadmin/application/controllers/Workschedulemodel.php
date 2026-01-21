<?php
class Workschedulemodel extends CI_Model
{
    public function __construct()
	{
        parent::__construct();
        $this->load->database();
	}
	
	public function state(){
		
		
	
     $sql="select distinct(state_name) as statename,state_id from state_location where deletion_flag=0";
			$query=$this->db->query($sql);
			$result=$query->result();
			if(!empty($result))
			{
				return $result;
			}
			else
			{
				return 0;
			}
		
		
		
	}
	
	
	public function city(){
		
		
	
     $sql="select distinct(city_name) as cityname,state_id from state_location where deletion_flag=0";
			$query=$this->db->query($sql);
			$result=$query->result();
			if(!empty($result))
			{
				return $result;
			}
			else
			{
				return 0;
			}
		
		
		
	}
	
	public function insertWorkschedule($arr)
        {
			
			
        		$chk=$this->db->insert('field_work_schedule', $arr); 
        		if(!empty($chk))
        		{
        			$cid=$this->db->insert_id();
					return $cid;
        			
        		}
				
			
			
		}		
    
	
 }	