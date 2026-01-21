<?php
class salarymodel extends CI_Model
{
    public function __construct()
	{
        parent::__construct();
        $this->load->database();
	}
    
	public function loadsalary()
	{
		$sql="select * from salary";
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
	
	public function loadsalarysingle($id)
	{
		$sql="select * from salary where id='".$id."'";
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
        	
        		$chk=$this->db->insert('salary', $arr); 
        		if(!empty($chk))
        		{
        			$cid=$this->db->insert_id();
					return $cid;
        			
        		}
				
			}
           if(!empty($id))
		   {
        		$this->db->where('id', $id);
        		$query = $this->db->update('salary', $arr);
        		if(!empty($query))
        		{			
        	       return 1;
				}
				
		   }	
        }
	
	public function deletesalary($id)
	{
		 
		$sql="delete from salary where id='".$id."'";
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