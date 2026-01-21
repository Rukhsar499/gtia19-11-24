<?php
class Leavemodel extends CI_Model
{
    public function __construct()
	{
        parent::__construct();
        $this->load->database();
	}
    
	
	 public function getleaveAll()
		{
			$first_day_this_month = date('Y-m-01');
			$last_day_this_month  = date('Y-m-t');
			if($this->session->userdata('admin_type') == 'manager'){
				$manager_id=$this->session->userdata['admin_uid'];
			
			$sql="SELECT LP.*, EMP.name as employeename,EMP.employee_ID,PM.manager_id,PM.name as managername,PN.project_id,PN.project_name";
			$fromb = " FROM `employee_information` EMP, `project_managers` PM,`project_master` PN,`leave_policy` LP ";
			$whered = "WHERE LP.From_Date>='".$first_day_this_month."' AND LP.To_Date<='".$last_day_this_month."' AND  PM.deletion_flag = 0 AND PN.deletion_flag=0 AND PM.manager_id=LP.manager_id AND PN.project_id=LP.project_id AND LP.employee_ID=EMP.employee_ID  AND LP.manager_id=".$manager_id." ";
			$order = "   ORDER BY LP.leaveID DESC ";
			}
			else{
			$sql="SELECT LP.*, EMP.name as employeename,EMP.employee_ID,PM.manager_id,PM.name as managername,PN.project_id,PN.project_name";
			$fromb = " FROM `employee_information` EMP, `project_managers` PM,`project_master` PN,`leave_policy` LP ";
			$whered = "WHERE LP.From_Date>='".$first_day_this_month."' AND LP.To_Date<='".$last_day_this_month."' AND PM.deletion_flag = 0 AND PN.deletion_flag=0 AND PM.manager_id=LP.manager_id AND PN.project_id=LP.project_id AND LP.employee_ID=EMP.employee_ID AND  LP.project_id =EMP.project_id AND EMP.deletion_flag=0 ";
			$order = "   ORDER BY LP.leaveID DESC ";	
				
			}
			$sql = $sql.$fromb.$whered.$order;
			//$sql="select * from leave_policy where deletion_flag=0";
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
	
	
		
		public function insertLeave($arr,$id)
        {
			
		##############################CHECK LEAVE STATUS ##########################################
		
		  

        ##############################CHECK LEAVE STATUS ##########################################		
			
			if(empty($id))
			{
        		$chk=$this->db->insert('leave_policy', $arr); 
        		if(!empty($chk))
        		{
        			$cid=$this->db->insert_id();
					return $cid;
        			
        		}
				
			}
			if(!empty($id))
		   {
        		$this->db->where('leaveID', $id);
        		$query = $this->db->update('leave_policy', $arr);
        		if(!empty($query))
        		{
					
				 if($arr['approved_status']==1)
				 {

                  			 
				  $sqlm="SELECT balance_live FROM manage_leave WHERE employee_ID=".$arr['employee_ID']."";
				  $querym=$this->db->query($sqlm);
					$rowm=$querym->row();
					if(!empty($rowm))
					{
						if(!empty($arr['num_approved_day'])&& $arr['num_approved_day']!=0 ){
						$approved_day=$arr['num_approved_day'];	
						$updatebalanceleave=$rowm->balance_live -$arr['num_approved_day'];
						 $sqlv="UPDATE manage_leave SET balance_live='".$updatebalanceleave."' WHERE employee_ID=".$arr['employee_ID']."";
						$queryv=$this->db->query($sqlv);
						############################## ADD ATTENDENT STATUS ################################
						$datem=array();
						$date_from = strtotime($arr['From_Date']);
						$date_to = strtotime($arr['To_Date']);
						$datem=array(); 
						$j=1;
                       for ($i=$date_from; $i<=$date_to; $i+=86400) {

                        $datem[$j]=date("Y-m-d", $i);
   
	
	                    $j++;	
                       }
						
							
							
							for($r=1;$r<=$approved_day;$r++){
								
						################CHECK DATE ATTENDANCE start ###########################	

                         $empattenID="";
						  $empattenID=$this->selectempattenID($arr['employee_ID'],$datem[$r]);

                          ################CHECK DATE ATTENDANCE End ###########################						  
								
							$datatten['employee_ID']=$arr['employee_ID'];
							$datatten['portal_id']=$arr['portal_id'];
							$datatten['name'] = $arr['name'];
							$datatten['arrival_date']=$datem[$r];
							$datatten['arrival_time']='LEAVE';
							$datatten['attendence_status']='1';
							$datatten['project_id']=$arr['project_id'];
							$datatten['manager_id']=$arr['manager_id'];
							$datatten['project']=$arr['project'];
							$datatten['project_head']=$arr['project_head'];
							$datatten['approved_manager']=0;
							$datatten['created_on']=date('Y-m-d');
							
							if(!empty($empattenID)){
								
							$this->db->where('employeeattend_ID', $empattenID);
        		               $this->db->update('employee_attendence', $datatten);	
								
								
							}
							
							if(empty($empattenID)){
								
								$this->db->insert('employee_attendence', $datatten);
								
							}
								
							}
						
						############################## END ATTENDENT STATUS ################################
						
						$checkmonthlyd=explode('-',$arr['From_Date']);
						$sql="SELECT monthlyapproveID,approved_manager  FROM employee_attendence_monthly_approve WHERE MONTH(approve_date) = '".$checkmonthlyd[1]."' AND YEAR(approve_date) = '".$checkmonthlyd[0]."' AND employee_ID=".$arr['employee_ID']." ";
			
					//$sql="SELECT employee_ID FROM employee_attendence_monthly_approve WHERE approve_date>='".$first_day_this_month."' AND approve_date<='".$last_day_this_month."' AND employee_ID=".$empid." ";
					$query=$this->db->query($sql);
					$row=$query->row();
					if(!empty($row->monthlyapproveID))
					{
						$rowdata=array();
					  $rowdata['approved_manager']=0;
						$rowdata['created_on']=date('Y-m-d');	
						 
						$this->db->where('monthlyapproveID', $row->monthlyapproveID);
						$query = $this->db->update('employee_attendence_monthly_approve', $rowdata);	
						//return $row->approved_manager;
					}
						
						#################################UPDATE MONTHLY APPROVE #################################
		}
						
	}
						
						if(!empty($arr['num_recommend_day'])&& $arr['num_recommend_day']!=0 ){
							
							$withoutpay=$arr['num_approved_day'];
							$totalwithoutpay=$withoutpay+1;
							
							$datet=array();
						$date_from = strtotime($arr['From_Date']);
						$date_to = strtotime($arr['To_Date']);
						$datet=array(); 
						$t=1;
                       for ($i=$date_from; $i<=$date_to; $i+=86400) {

                        $datet[$t]=date("Y-m-d", $i);
   
	
	                    $t++;	
                       }
					   $totalnodays=$arr['num_working_day'];
					        
							for($r=$totalwithoutpay;$r<=$totalnodays;$r++){
							################CHECK DATE ATTENDANCE start ###########################	

                           $empattenID="";
						   $empattenID=$this->selectempattenID($arr['employee_ID'],$datet[$r]);

                          ################CHECK DATE ATTENDANCE End ###########################	
								
								
							$datatten['employee_ID']=$arr['employee_ID'];
							$datatten['portal_id']=$arr['portal_id'];
							$datatten['name'] = $arr['name'];
							$datatten['arrival_date']=$datet[$r];
							$datatten['arrival_time']='LWP';
							$datatten['attendence_status']=0;
							$datatten['project_id']=$arr['project_id'];
							$datatten['manager_id']=$arr['manager_id'];
							$datatten['project']=$arr['project'];
							$datatten['project_head']=$arr['project_head'];
							$datatten['approved_manager']=0;
							$datatten['created_on']=date('Y-m-d');
							
							if(!empty($empattenID)){
								
							$this->db->where('employeeattend_ID', $empattenID);
        		               $this->db->update('employee_attendence', $datatten);	
								
								
							}
							
							if(empty($empattenID)){
								
								$this->db->insert('employee_attendence', $datatten);
								
							}
							
								
								//$this->db->insert('employee_attendence', $datatten);
								
							}
							
				###################MONTHLY APPROVED #########
				  $checkmonthlyd=explode('-',$arr['From_Date']);
						$sql="SELECT monthlyapproveID,approved_manager  FROM employee_attendence_monthly_approve WHERE MONTH(approve_date) = '".$checkmonthlyd[1]."' AND YEAR(approve_date) = '".$checkmonthlyd[0]."' AND employee_ID=".$arr['employee_ID']." ";
			
					//$sql="SELECT employee_ID FROM employee_attendence_monthly_approve WHERE approve_date>='".$first_day_this_month."' AND approve_date<='".$last_day_this_month."' AND employee_ID=".$empid." ";
					$query=$this->db->query($sql);
					$row=$query->row();
					if(!empty($row->monthlyapproveID))
					{
						$rowdata=array();
					  $rowdata['approved_manager']=0;
						$rowdata['created_on']=date('Y-m-d');	
						 
						$this->db->where('monthlyapproveID', $row->monthlyapproveID);
						$query = $this->db->update('employee_attendence_monthly_approve', $rowdata);	
						//return $row->approved_manager;
					}
				
                ##################MONTHLY APPROVED END #######				
							
							
						}	
					
			       return 1;
        	       
				      
				 }	
				if($arr['approved_status']==2)
				 {
                  	  
				  $sqlm="SELECT balance_live FROM manage_leave WHERE employee_ID=".$arr['employee_ID']."";
				  $querym=$this->db->query($sqlm);
					$rowm=$querym->row();
					if(!empty($rowm))
					{
						if(!empty($arr['num_approved_day'])&& $arr['num_approved_day']!=0 ){
						$approved_day=$arr['num_approved_day'];	
						$updatebalanceleave=$rowm->balance_live +$arr['num_approved_day'];
						$sqlv="UPDATE manage_leave SET balance_live='".$updatebalanceleave."' WHERE employee_ID=".$arr['employee_ID']."";
						$queryv=$this->db->query($sqlv);
						############################## ADD ATTENDENT STATUS ################################
						$datem=array();
						$date_from = strtotime($arr['From_Date']);
						$date_to = strtotime($arr['To_Date']);
						$datem=array(); 
						$j=1;
                       for ($i=$date_from; $i<=$date_to; $i+=86400) {

                        $datem[$j]=date("Y-m-d", $i);
   
	
	                    $j++;	
                       }
						
							
							
							for($r=1;$r<=$approved_day;$r++){
								
						############################# SELECT EMP ID #############################
						$empattenid="";
						$empattenid=$this->selectempattenID($arr['employee_ID'],$datem[$r]);
                         $empattenid;
						
                        ################################ END SELECT EMP ID #####################						
								
							$datatten['employee_ID']=$arr['employee_ID'];
							$datatten['portal_id']=$arr['portal_id'];
							$datatten['name'] = $arr['name'];
							$datatten['arrival_date']= "";//$datem[$r];
							$datatten['arrival_time']=""; //'LEAVE';
							$datatten['attendence_status']='0';
							$datatten['project_id']=$arr['project_id'];
							$datatten['manager_id']=$arr['manager_id'];
							$datatten['project']=$arr['project'];
							$datatten['project_head']=$arr['project_head'];
							$datatten['approved_manager']=0;
							$datatten['created_on']=date('Y-m-d');
							   
							$this->db->where('employeeattend_ID', $empattenid);
        		            $this->db->update('employee_attendence', $datatten);
								
								//$this->db->insert('employee_attendence', $datatten);
								
							}
							
							$arrm=array();
							$arrm['num_approved_day']=0;
							$this->db->where('leaveID', $id);
        		            $this->db->update('leave_policy', $arrm);
						
						############################## END ATTENDENT STATUS ################################
						###################MONTHLY APPROVED #########
				  $checkmonthlyd=explode('-',$arr['From_Date']);
						$sql="SELECT monthlyapproveID,approved_manager  FROM employee_attendence_monthly_approve WHERE MONTH(approve_date) = '".$checkmonthlyd[1]."' AND YEAR(approve_date) = '".$checkmonthlyd[0]."' AND employee_ID=".$arr['employee_ID']." ";
			
					//$sql="SELECT employee_ID FROM employee_attendence_monthly_approve WHERE approve_date>='".$first_day_this_month."' AND approve_date<='".$last_day_this_month."' AND employee_ID=".$empid." ";
					$query=$this->db->query($sql);
					$row=$query->row();
					if(!empty($row->monthlyapproveID))
					{
						$rowdata=array();
					  $rowdata['approved_manager']=0;
						$rowdata['created_on']=date('Y-m-d');	
						 
						$this->db->where('monthlyapproveID', $row->monthlyapproveID);
						$query = $this->db->update('employee_attendence_monthly_approve', $rowdata);	
						//return $row->approved_manager;
					}
				
                ##################MONTHLY APPROVED END #######
						}
						
						}
						
						if(!empty($arr['num_recommend_day'])&& $arr['num_recommend_day']!=0 ){
							
							$withoutpay=$arr['num_approved_day'];
							$totalwithoutpay=$withoutpay+1;
							
							$datet=array();
						$date_from = strtotime($arr['From_Date']);
						$date_to = strtotime($arr['To_Date']);
						$datet=array(); 
						$t=1;
                       for ($i=$date_from; $i<=$date_to; $i+=86400) {

                        $datet[$t]=date("Y-m-d", $i);
   
	
	                    $t++;	
                       }
					   $totalnodays=$arr['num_working_day'];
					        
							for($r=$totalwithoutpay;$r<=$totalnodays;$r++){
							############################# SELECT EMP ID #############################
						  $empattenid="";
						  $empattenid=$this->selectempattenID($arr['employee_ID'],$datem[$r]);
                         $empattenid;
						
                        ################################ END SELECT EMP ID #####################		
								
								
							$datatten['employee_ID']=$arr['employee_ID'];
							$datatten['portal_id']=$arr['portal_id'];
							$datatten['name'] = $arr['name'];
							$datatten['arrival_date']=""; //$datet[$r];
							$datatten['arrival_time']=""; //'LWP';
							$datatten['attendence_status']=0;
							$datatten['project_id']=$arr['project_id'];
							$datatten['manager_id']=$arr['manager_id'];
							$datatten['project']=$arr['project'];
							$datatten['project_head']=$arr['project_head'];
							$datatten['approved_manager']=0;
							$datatten['created_on']=date('Y-m-d');
							
								
							//$this->db->insert('employee_attendence', $datatten);
							
							   $this->db->where('employeeattend_ID', $empattenid);
        		               $this->db->update('employee_attendence', $datatten);
								
							}
							
							$arrm=array();
							$arrm['num_recommend_day']=0;
							$this->db->where('leaveID', $id);
        		            $this->db->update('leave_policy', $arrm);
							
						###################MONTHLY APPROVED #########
				  $checkmonthlyd=explode('-',$arr['From_Date']);
						$sql="SELECT monthlyapproveID,approved_manager  FROM employee_attendence_monthly_approve WHERE MONTH(approve_date) = '".$checkmonthlyd[1]."' AND YEAR(approve_date) = '".$checkmonthlyd[0]."' AND employee_ID=".$arr['employee_ID']." ";
			
					//$sql="SELECT employee_ID FROM employee_attendence_monthly_approve WHERE approve_date>='".$first_day_this_month."' AND approve_date<='".$last_day_this_month."' AND employee_ID=".$empid." ";
					$query=$this->db->query($sql);
					$row=$query->row();
					if(!empty($row->monthlyapproveID))
					{
						$rowdata=array();
					  $rowdata['approved_manager']=0;
						$rowdata['created_on']=date('Y-m-d');	
						 
						$this->db->where('monthlyapproveID', $row->monthlyapproveID);
						$query = $this->db->update('employee_attendence_monthly_approve', $rowdata);	
						//return $row->approved_manager;
					}
				
                ##################MONTHLY APPROVED END #######	
							
							
							
						}	
					
			
        	       
				
				return 1;
				 }
                return 1;				 
			}	
		   }	
          
        }
		
		/*public function UpdateLeave($arr,$id,$employee_ID)
        {
			
			if(!empty($id))
		   {
        		$this->db->where('leaveID', $id);
        		$query = $this->db->update('leave_policy', $arr);
        		if(!empty($query))
        		{
				  $sqlm="SELECT balance_live FROM manage_leave WHERE employee_ID=".$employee_ID."";
					$querym=$this->db->query($sqlm);
					$rowm=$querym->row();
					if(!empty($rowm))
					{
						if(!empty($arr['num_approved_day'])){
						$updatebalanceleave=$rowm->balance_live -$arr['num_approved_day'];
						$sqlv="UPDATE manage_leave SET balance_live='".$updatebalanceleave."' WHERE employee_ID=".$employee_ID."";
						$queryv=$this->db->query($sqlv);
						}
					}				  
                  
			
        	       return 1;
				}
				
		   }	
			
		}*/	
		
		public function getLeaveID($id)
		{
			// $sql="SELECT LP.*,EMP.name,PM.name as manager,PN.project_name from leave_policy LP, employee_information EMP,project_managers PM,
          // project_master PN WHERE LP.manager_id=EMP.manager_id AND LP.project_id=EMP.project_id AND LP.employee_ID=EMP.employee_ID AND LP.manager_id=PM.manager_id AND LP.project_id=PN.project_id AND LP.leaveID=".$id."";    
			 $sql="select * from leave_policy where leaveID=".$id."";
			
			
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
		
		
		
		public function deleteLeave($id)
		{
			$sql="delete from leave_policy where leaveID='".$id."'";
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
		
		public function ManagerapproveleaveResultbyhr($manager_id,$employee_ID,$project_id,$fromdate,$todate){
			
			$sql="SELECT LP.*, EMP.name as employeename,EMP.employee_ID,PM.manager_id,PM.name as managername,PN.project_id,PN.project_name";
			$fromb = " FROM `employee_information` EMP, `project_managers` PM,`project_master` PN,`leave_policy` LP ";
			$whered = "WHERE PM.deletion_flag = 0 AND PN.deletion_flag=0 AND PM.manager_id=LP.manager_id AND PN.project_id=LP.project_id AND LP.employee_ID=EMP.employee_ID ";
			$order = "   ORDER BY LP.leaveID DESC ";
			if(!empty($fromdate) && !empty($todate)){
				
			$whered .= " AND  date(LP.From_Date ) >= '".$fromdate."' AND date(LP.To_Date ) <= '".$todate."'";	
				
				
			}
			if(!empty($manager_id))

	        {
			           $whered .= "  AND LP.manager_id=".$manager_id." ";

		    }
			
			if(!empty($employee_ID))

	        {
			           $whered .= "  AND LP.employee_ID=".$employee_ID." ";

		    }
			if(!empty($project_id))

	        {
			           $whered .= "  AND LP.project_id=".$project_id." ";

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
		
		public function selectempattenID($employee_ID,$datew ){
			
		  $sql="SELECT employeeattend_ID FROM employee_attendence WHERE employee_ID=".$employee_ID." AND arrival_date='".$datew."'";
          $query=$this->db->query($sql);
		  $row=$query->row();
			if(!empty($row))
			{
				return $row->employeeattend_ID;
			}
			else
			{
				return "";
			} 		  
		}
		
		public function checkleavestatusBYemployee($employee_ID,$From_Date,$To_Date){
			
		  $sql="SELECT  approved_status FROM leave_policy WHERE employee_ID=".$employee_ID ." AND From_Date='".$From_Date."' AND To_Date='".$To_Date."'";
		  $query=$this->db->query($sql);
		  $row=$query->row();
		  if(!empty($row))
			{
				return $row->approved_status;
			}
			else
			{
				return "";
			} 		  
			
			
		}
		
		public function getempleavepolicy(){
			
			
		  $sql="SELECT  content  FROM leave_content Order by contentID desc limit 0,1";
		  $query=$this->db->query($sql);
		  $row=$query->row();
		  if(!empty($row))
			{
				return $row->content;
			}
			else
			{
				return "";
			} 		  
			
			
			
		}
		
		public function getempleavepolicyempbyyear($employee_ID){
			
		$dateYear=date('Y');	
			
		$sql="SELECT  *  FROM leave_policy WHERE employee_ID=".$employee_ID ." AND  YEAR(leave_policy.apply_date) = '".$dateYear."' ";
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
		
		public function checkapprovedstatusempleavebystatus($approved_status,$leaveID){
			
			
		$sql="SELECT  *  FROM leave_policy WHERE leaveID=".$leaveID."  AND approved_status=".$approved_status."";
        $query=$this->db->query($sql);
		$result=$query->row();
		  if(!empty($result))
			{
				
				
				return $result->leaveID;
			}
			else
			{
				return "";
			}			
			
			
		}
		
		public function getzender($employeeID){
			
			$sql="SELECT  *  FROM employee_information WHERE employee_ID=".$employeeID."  ";
        $query=$this->db->query($sql);
		$result=$query->row();
		  if(!empty($result))
			{
				
				
				return $result->gender;
			}
			else
			{
				return "";
			}
			
			
			
		}
		
}