<?php
class contactmodel extends CI_Model
{
    public function __construct()
	{
        parent::__construct();
        $this->load->database();
	}
    
	public function loadcontact()
	{
		$sql="select * from tbl_contact";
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
	
	public function contactsingle($id)
	{
		$sql="select * from tbl_contact where id='".$id."'";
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
        	
        		$chk=$this->db->insert('tbl_contact', $arr); 
        		if(!empty($chk))
        		{
        			$cid=$this->db->insert_id();
					return $cid;
        			
        		}
				
			}
           if(!empty($id))
		   {
        		$this->db->where('id', $id);
        		$query = $this->db->update('tbl_contact', $arr);
        		if(!empty($query))
        		{			
        	       return 1;
				}
				
		   }	
        }
	
	public function deletecontact($id)
	{
		 
		$sql="delete from tbl_contact where id='".$id."'";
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