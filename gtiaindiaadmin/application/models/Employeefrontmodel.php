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
        	// print_r($imagearray);die;
			
			if(empty($emp_id))
			{
        	
        		$chk=$this->db->insert('employee_information', $arr); 
        		if(!empty($chk))
        		{
        			$cid=$this->db->insert_id();
					
				}
             }
       }

  }	   