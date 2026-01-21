<?php
class Pmrelationmodel extends CI_Model
{
    public function __construct()
	{
        parent::__construct();
        $this->load->database();
	}
	
	 public function getallPmrelation()
		{
			$sql="select * from project_manager_relation where deletion_flag = 0";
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
		
		public function getsinglePmrelation($id)
		{
			$sql="select * from  project_manager_relation where project_manager_relationID='".$id."'";
			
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
        	
        		$chk=$this->db->insert('project_manager_relation', $arr); 
        		if(!empty($chk))
        		{
        			$cid=$this->db->insert_id();
					return $cid;
        			
        		}
				
			}
           if(!empty($id))
		   {
        		$this->db->where('project_manager_relationID', $id);
        		$query = $this->db->update('project_manager_relation', $arr);
        		if(!empty($query))
        		{			
        	       return 1;
				}
				
		   }	
        }
		
		public function deletepmrelation($id)
		{
			
			$sql="update project_manager_relation set deletion_flag=1 where project_manager_relationID='".$id."'";
			//echo $sql;
			//die;
			$query=$this->db->query($sql);

			//$result=$query->result();
			if(!empty($query))
			{
				return 1 ;
			}
			else
			{
				return "";
			}
		}
		
		public function getprojectrel($id="")
		{
			$sql="select project_master.project_name,project_managers.name,
			      project_manager_relation.project_manager_relationID,
				  project_manager_relation.state,project_manager_relation.city
			      from  project_manager_relation inner join project_master
			      on project_master.project_id=project_manager_relation.project_id 
				  inner join project_managers
				  on  project_managers.manager_id=project_manager_relation.manager_id
				  where project_manager_relation.deletion_flag=0";
				 
				  $query=$this->db->query($sql);
				  if(!empty($query))
			{
				//return 1 ;
				$result=$query->result();
				return $result;
			}
			else
			{
				return "";
			}
		}
		
		public function getcity($state_id)
		{
			$sql="select city_name from state_location where state_name='".$state_id."' AND deletion_flag=0";
			$query=$this->db->query($sql);
			if(!empty($query))
			{
				$x='<option value=""> Please select city</option>';
				
				$result=$query->result();
				foreach($result as $rescity)
				{
					$x.='<option value="'.$rescity->city_name.'">'.$rescity->city_name.'</option>';
				}
				return $x;
			}
			else
			{
				return "";
			}
		}
		
}  
?>