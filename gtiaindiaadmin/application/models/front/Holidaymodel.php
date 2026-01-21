<?php
class Holidaymodel extends CI_Model
{
    public function __construct()
	{
        parent::__construct();
        $this->load->database();
	}
	
	public function get_attendenceholi_by_empDetail($currentDate,$empID,$project_id,$manager_id){
		  // $sql="select * from employee_attendence where arrival_date='".$currentDate."' AND employee_ID=".$empID." AND project_id=".$project_id." AND manager_id=".$manager_id."";
		     $sql="select * from employee_attendence where arrival_date='".$currentDate."' AND employee_ID=".$empID." AND project_id=".$project_id." ";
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
		  
		   public  function getholiempattendencebyID($employee_ID){
  
  $sql="SELECT * FROM  employee_information WHERE employee_ID= ".$employee_ID."";
  $query=$this->db->query($sql);
			$result=$query->row();
			if(!empty($result))
			{
		      return $result;
				//return $query->num_rows();
			}
			else
			{
				return 1;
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
        		$this->db->where('employeeattend_ID', $id);
        		$query = $this->db->update('employee_attendence', $arr);
        		if(!empty($query))
        		{			
        	       return 1;
				}
				
		   }	
        }
		
		public function check_attendenceholi_by_empDetail($currentDate,$empID,$project_id,$manager_id){
		   $sql="select * from employee_attendence where arrival_date='".$currentDate."' AND employee_ID=".$empID." AND project_id=".$project_id." AND manager_id=".$manager_id."";
		 
			$query=$this->db->query($sql);
			$result=$query->row();
			if(!empty($result))
			{
				
				return $result->employeeattend_ID;
			}
			else
			{
				$result="";
				return $result;
			}
          }
		  
	    public function getallempHolidaydetails()
		{
			$date=date('Y-m-d');
			$sql="select * from holiday_master where deletion_flag = 0 AND YEAR(holiday_master.holiday_date)='".$date."'  order by holiday_date ASC";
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
		
		public function did_delete_row($id){
          $this -> db -> where('employeeattend_ID', $id);
         $query = $this -> db -> delete('employee_attendence');
		       if(!empty($query))
        		{			
        	       return 1;
				}
       }	  
}		  