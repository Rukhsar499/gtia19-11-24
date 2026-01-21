<?php
class Noticemodel extends CI_Model
{
    public function __construct()
	{
        parent::__construct();
        $this->load->database();
	}
	
	public function getnoticeAll()
		{
			$arrivaldate=date('Y-m-d');
			$datem="";
           $datem=explode('-',$arrivaldate);
		   $sql="SELECT * FROM tbl_notice where  YEAR(tbl_notice.notice_date) = '".$datem[0]."' AND notice_status=0 AND deletion_flag=0 order by notice_id desc";
		  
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
        public function getnoticebyID($id){
		
		$sql="SELECT * FROM tbl_notice where  notice_id=".$id."";
		
		$query=$this->db->query($sql);
			$result=$query->row();
			if(!empty($result))
			{
				return $result->notice_des;
			}
			else
			{
				return "";
			}	
			
		}

       public function getrecentnotice(){
		   
		$sql="SELECT * FROM tbl_notice WHERE  notice_status=0 AND deletion_flag=0  order by  notice_id desc limit 0,1";
		
		$query=$this->db->query($sql);
			$result=$query->row();
			if(!empty($result))
			{
				return $result;
			}
			else
			{
				return "";
			}	
		   
		   
	   }

       public function getempbirthdaybydate(){
		  $arrivaldate=date('Y-m-d');
			$datem="";
           $datem=explode('-',$arrivaldate); 

           $sql="SELECT * FROM employee_information where  MONTH(employee_information.dob) = '".$datem[1]."' AND DAY(employee_information.dob) = '".$datem[2]."' AND deletion_flag=0 AND employment_status=1 ";
		 
		  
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

       public function getempbirthdaybymonth(){
		  $arrivaldate=date('Y-m-d');
			$datem="";
           $datem=explode('-',$arrivaldate); 

           $sql="SELECT * FROM employee_information where  MONTH(employee_information.dob) = '".$datem[1]."'  AND deletion_flag=0 AND employment_status=1 ORDER BY DAY(employee_information.dob) ASC  ";
		 
		  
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

      public function getnoticebymonth(){
		   
		   $arrivaldate=date('Y-m-d');
			$datem="";
           $datem=explode('-',$arrivaldate); 
		   
		    	 
		$sql="SELECT * FROM tbl_notice WHERE MONTH(tbl_notice.notice_date) = '".$datem[1]."' AND  notice_status=0 AND deletion_flag=0  order by  DAY(tbl_notice.notice_date) ASC";
		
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
    
}	