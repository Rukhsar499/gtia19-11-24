<?php
class Employeemodel extends CI_Model
{
    public function __construct()
	{
        parent::__construct();
        $this->load->database();
	}
    
	 public function getAllEmployee()
		{
			
				$manager_id=$this->session->userdata['admin_uid'];
				$sql="select * from tbl_brochure where deletion_flag=0  ORDER BY id DESC ";
			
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
		
		
		public function getAllsearchEmployee($from_date,$to_date)
		{
			
				$manager_id=$this->session->userdata['admin_uid'];
				$sql="select * from tbl_brochure where deletion_flag=0  AND  created_at>='".$from_date."' AND  created_at<='".$to_date."' ORDER BY id DESC ";
			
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
		
		
		public function getAllapplyformdetails()
		{
			
				$manager_id=$this->session->userdata['admin_uid'];
				$sql="select * from tbl_apply_form where deletion_flag=0  ORDER BY id DESC ";
			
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
		
		public function deleteapplyform($id)

		{

			//$sql="delete from employee_information where employee_ID='".$id."'";

			$sql="update tbl_apply_form set deletion_flag=1 where id='".$id."'";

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
		
		public function deleteemployee($id)

		{

			//$sql="delete from employee_information where employee_ID='".$id."'";

			$sql="update tbl_brochure set deletion_flag=1 where id='".$id."'";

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