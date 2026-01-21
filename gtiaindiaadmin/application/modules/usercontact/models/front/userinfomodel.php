<?php
class Userinfomodel extends CI_Model
{
    public function __construct()
	{
        parent::__construct();
        $this->load->database();
	}
	
	
    public function getallUserinfo()
	    {
			$sql="select * from tbl_info where deletion_flag=0";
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
		
	 public function insertData($arr,$id)
        {
        	// print_r($imagearray);die;
			
			if(empty($id))
			{
        	
        		$chk=$this->db->insert('tbl_info', $arr); 
        		if(!empty($chk))
        		{
        			$cid=$this->db->insert_id();
					return $cid;
        			
        		}
				
			}	
		
		}
		
}






?>