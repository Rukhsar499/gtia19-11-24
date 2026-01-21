<?php
class Empattendencemodel extends CI_Model
{
    public function __construct()
	{
        parent::__construct();
        $this->load->database();
	}
	
	public function groupgetallempattendence(){
		
		 $first_day_this_month = date('Y-m-01'); // hard-coded '01' for first day

          $last_day_this_month  = date('Y-m-t');
		
	   if($this->session->userdata('admin_type') == 'manager'){
				
			 $manager_id=$this->session->userdata['admin_uid'];	
			 
			  $sql="select UM.*,VM.project_id,VM.manager_id  from employee_attendence UM,employee_information VM  where UM.arrival_date>='".$first_day_this_month."' AND  UM.arrival_date<='".$last_day_this_month."' AND VM.deletion_flag=0 AND VM.project_id=UM.project_id AND VM.manager_id=UM.manager_id AND VM.employee_ID=UM.employee_ID  AND VM.manager_id=".$manager_id." AND VM.deletion_flag=0 group by employee_ID";	
			}
            else{			
			  $sql="select UM.*,VM.project_id as projectid,VM.manager_id as managerid  from employee_attendence UM,employee_information VM  where UM.arrival_date>='".$first_day_this_month."' AND  UM.arrival_date<='".$last_day_this_month."' AND VM.deletion_flag=0 AND VM.project_id=UM.project_id AND VM.manager_id=UM.manager_id AND VM.employee_ID=UM.employee_ID AND VM.deletion_flag=0  group by UM.employee_ID";
			
			}
			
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
    
	 public function getallempattendence()
		{
			
			$first_day_this_month = date('Y-m-01'); // hard-coded '01' for first day

            $last_day_this_month  = date('Y-m-t');
			
			if($this->session->userdata('admin_type') == 'manager'){
				
			 $manager_id=$this->session->userdata['admin_uid'];	
			 
			 // $sql="select * from employee_attendence where  arrival_date>='".$first_day_this_month."' AND  arrival_date<='".$last_day_this_month."' AND deletion_flag=0  AND manager_id=".$manager_id;
                $sql="select UM.*,VM.project_id,VM.manager_id  from employee_attendence UM,employee_information VM  where UM.arrival_date>='".$first_day_this_month."' AND  UM.arrival_date<='".$last_day_this_month."' AND VM.deletion_flag=0 AND VM.project_id=UM.project_id AND VM.manager_id=UM.manager_id AND VM.employee_ID=UM.employee_ID  AND VM.manager_id=".$manager_id." AND VM.deletion_flag=0";			 
			}
            else{			
			//$sql="select * from employee_attendence where  arrival_date>='".$first_day_this_month."' AND  arrival_date<='".$last_day_this_month."' AND deletion_flag=0 ";
			  $sql="select UM.*,VM.project_id as projectid,VM.manager_id as managerid  from employee_attendence UM,employee_information VM  where UM.arrival_date>='".$first_day_this_month."' AND  UM.arrival_date<='".$last_day_this_month."' AND VM.deletion_flag=0 AND VM.project_id=UM.project_id AND VM.manager_id=UM.manager_id AND VM.employee_ID=UM.employee_ID AND VM.deletion_flag=0 ";
			}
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
		
		public function getallempattendencebymanager()
		{
			if($this->session->userdata('admin_type') == 'manager'){
				
			 $manager_id=$this->session->userdata['admin_uid'];	
			 
			  $sql="select * from employee_attendence where deletion_flag=0 AND  attendence_created_by!=0   AND manager_id=".$manager_id;	
			}
            else{			
			$sql="select * from employee_attendence where deletion_flag=0 AND  attendence_created_by!=0 ";
			}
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
        	
        		$chk=$this->db->insert('employee_attendence', $arr); 
        		if(!empty($chk))
        		{
        			$cid=$this->db->insert_id();
					return $cid;
        			
        		}
				
			}
           if(!empty($id))
		   {
        		$this->db->where('employee_attendence', $id);
        		$query = $this->db->update('employee_attendence', $arr);
        		if(!empty($query))
        		{			
        	       return 1;
				}
				
		   }	
        }
		public function updateempattendence($id){
			
			$arr=array();
			
			if(!empty($id))
		   {
			   $arr['approved_manager']='1';
        		$this->db->where('employeeattend_ID', $id);
        		$query = $this->db->update('employee_attendence', $arr);
        		if(!empty($query))
        		{			
        	       return 1;
				}
				
		   }	
			
			
		}
		
		public function updateempstatus($id,$status){
			
			$arr=array();
			
			if(!empty($id) && $status==0)
		   {
			   $status=1;
			   $arr['attendence_status']='1';
        		$this->db->where('employeeattend_ID', $id);
        		$query = $this->db->update('employee_attendence', $arr);
        		if(!empty($query))
        		{
                 $x='<button type="button" class="btn btn-success" onclick="changeappstatus('.$id.','.$status.')">Active</button>';					
        	       return $x;
				}
				
		   }
           if(!empty($id) && $status==1)
		   {
			   $status=0;
			   $arr['attendence_status']='0';
        		$this->db->where('employeeattend_ID', $id);
        		$query = $this->db->update('employee_attendence', $arr);
        		if(!empty($query))
        		{
                 $x='<button type="button" class="btn btn-warning" onclick="changeappstatus('.$id.','.$status.')">Inactive</button>';					
        	       return $x;
				}
				
		   }			   
			
			
		}
		public function empattendenceResultbyhr($manager_id,$employee_ID,$project_id,$fromdate,$todate){
			
			$sql="SELECT EMPATTEN.*, EMP.name as employeename,EMP.employee_ID, 	PM.manager_id,PM.name as managername,PN.project_id,PN.project_name";
			$fromb = " FROM `employee_information` EMP, `project_managers` PM,`project_master` PN,`employee_attendence` EMPATTEN ";
			$whered = "WHERE PM.deletion_flag = 0 AND PN.deletion_flag=0 AND PM.manager_id=EMPATTEN.manager_id AND PN.project_id=EMPATTEN.project_id AND EMPATTEN.employee_ID=EMP.employee_ID";
			$order = " ORDER BY EMPATTEN.employeeattend_ID DESC ";
			if(!empty($fromdate) && !empty($todate)){
				
			$whered .= " AND  date(EMPATTEN.arrival_date) >= '".$fromdate."' AND date(EMPATTEN.arrival_date) <= '".$todate."'";	
				
				
			}
			if(!empty($manager_id))

	        {
			           $whered .= "  AND EMPATTEN.manager_id=".$manager_id." ";

		    }
			
			if(!empty($employee_ID))

	        {
			           $whered .= "  AND EMPATTEN.employee_ID=".$employee_ID." ";

		    }
			if(!empty($project_id))

	        {
			           $whered .= "  AND EMPATTEN.project_id=".$project_id." ";

		    }
			 $queryx = $sql.$fromb.$whered.$order;
			
			$query=$this->db->query($queryx);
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
		
		public function ManagerattendenceResultbyhr($manager_id,$employee_ID,$project_id,$fromdate,$todate){
			
			$sql="SELECT EMPATTEN.*,count(EMPATTEN.attendence_status!=0)as total, EMP.name as employeename,EMP.employee_ID,PM.manager_id,PM.name as managername,PN.project_id,PN.project_name";
			$fromb = " FROM `employee_information` EMP, `project_managers` PM,`project_master` PN,`employee_attendence` EMPATTEN ";
			$whered = "WHERE PM.deletion_flag = 0 AND PN.deletion_flag=0 AND PM.manager_id=EMPATTEN.manager_id AND PN.project_id=EMPATTEN.project_id AND EMPATTEN.employee_ID=EMP.employee_ID ";
			$order = "  GROUP BY EMPATTEN.employee_ID ORDER BY EMPATTEN.employeeattend_ID DESC ";
			if(!empty($fromdate) && !empty($todate)){
				
			$whered .= " AND  date(EMPATTEN.arrival_date) >= '".$fromdate."' AND date(EMPATTEN.arrival_date) <= '".$todate."'";	
				
				
			}
			if(!empty($manager_id))

	        {
			           $whered .= "  AND EMPATTEN.manager_id=".$manager_id." ";

		    }
			
			if(!empty($employee_ID))

	        {
			           $whered .= "  AND EMPATTEN.employee_ID=".$employee_ID." ";

		    }
			if(!empty($project_id))

	        {
			           $whered .= "  AND EMPATTEN.project_id=".$project_id." ";

		    }
			 $queryx = $sql.$fromb.$whered.$order;
			
			$query=$this->db->query($queryx);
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
		
		public function get_attendence_by_empDetail($currentDate,$empID,$project_id,$manager_id){
		   $sql="select * from employee_attendence where arrival_date='".$currentDate."' AND employee_ID=".$empID." AND project_id=".$project_id." AND manager_id=".$manager_id."";
		  
			$query=$this->db->query($sql);
			$result=$query->row();
			if(!empty($result))
			{
				
				return $result;
			}
			else
			{
				$result="";
				return $result;
			}
          }
		  
		  public function updateempstatusbymngr($id,$status){
			
			$arr=array();
			
			if(!empty($id) && $status==0)
		   {
			   $status=1;
			   $arr['attendence_status']='1';
        		$this->db->where('employeeattend_ID', $id);
        		$query = $this->db->update('employee_attendence', $arr);
        		if(!empty($query))
        		{
                 $x=1;					
        	       return $x;
				}
				
		   }
           if(!empty($id) && $status==1)
		   {
			   $status=0;
			   $arr['attendence_status']='0';
        		$this->db->where('employeeattend_ID', $id);
        		$query = $this->db->update('employee_attendence', $arr);
        		if(!empty($query))
        		{
                 $x=0;					
        	       return $x;
				}
				
		   }			   
			
			
		}
		public function gettotalattendencestatusbyemp($employee_ID,$projectID,$managerID,$arrivaldate){
			
			           $datem="";
			           $datem=explode('-',$arrivaldate);
			
			$sql="SELECT EMPATTEN.*,count(EMPATTEN.attendence_status)as total, EMP.name as employeename,EMP.employee_ID, 	PM.manager_id,PM.name as managername,PN.project_id,PN.project_name";
			$fromb = " FROM `employee_information` EMP, `project_managers` PM,`project_master` PN,`employee_attendence` EMPATTEN ";
			$whered = "WHERE PM.deletion_flag = 0 AND PN.deletion_flag=0 AND PM.manager_id=EMPATTEN.manager_id AND PN.project_id=EMPATTEN.project_id AND EMPATTEN.employee_ID=EMP.employee_ID AND EMPATTEN.employee_ID=".$employee_ID." AND EMPATTEN.manager_id=".$managerID." AND EMPATTEN.project_id=".$projectID." AND EMPATTEN.attendence_status=1 AND MONTH(EMPATTEN.arrival_date) = '".$datem[1]."' AND YEAR(EMPATTEN.arrival_date) = '".$datem[0]."'" ;
			$order = "  GROUP BY EMPATTEN.employee_ID ORDER BY EMPATTEN.employeeattend_ID DESC ";
			$queryx = $sql.$fromb.$whered.$order;
			
			
			$query=$this->db->query($queryx);
			$result=$query->row();
			if(!empty($result))
			{
				return $result->total;
			}
			else
			{
				return 0;
			}
		}
		
		public function empattendenceInsert($arr) {
		
		$chk=$this->db->insert('employee_attendence', $arr); 
        		if(!empty($chk))
        		{
        			$cid=$this->db->insert_id();
					return $cid;
        			
        		}

    }
	public function deletecreatemanagerattendance($id){
		
		$sql="update employee_attendence set deletion_flag=1 where employeeattend_ID=".$id."";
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

  }