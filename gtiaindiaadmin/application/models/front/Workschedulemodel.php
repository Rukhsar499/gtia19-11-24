<?php
class Workschedulemodel extends CI_Model
{
    public function __construct()
	{
        parent::__construct();
        $this->load->database();
	}
	
	public function state(){
		
		
	
     $sql="select distinct(state_name) as statename,state_id,state_code from state_location where deletion_flag=0";
			$query=$this->db->query($sql);
			$result=$query->result();
			if(!empty($result))
			{
				return $result;
			}
			else
			{
				return 0;
			}
		
		
		
	}
	
	
	public function city(){
		
		
	
     $sql="select distinct(city_name) as cityname,state_id,branch_code from state_location where deletion_flag=0";
			$query=$this->db->query($sql);
			$result=$query->result();
			if(!empty($result))
			{
				return $result;
			}
			else
			{
				return 0;
			}
		
		
		
	}
	
	public function insertWorkschedule($arr,$id)
        {
			
			  if(empty($id))
		        {
			
        		$chk=$this->db->insert('field_work_schedule', $arr); 
        		if(!empty($chk))
        		{
        			$cid=$this->db->insert_id();
					return $cid;
        			
        		}
				}	
				
				if(!empty($id))
		        {
					$this->db->where('workschedule_ID', $id);
					$query = $this->db->update('field_work_schedule', $arr);
					if(!empty($query))
					{			
					   return $id;
					}
				
		       }	
				
			
			
		}
      
       public function monthlyworkscheduledetails($employee_ID,$project_id,$manager_id){
		   
		   $checkmonthlyd=explode('-',date('Y-m-d'));
						$sql="SELECT *  FROM field_work_schedule WHERE MONTH(schedule_date) = '".$checkmonthlyd[1]."' AND YEAR(schedule_date) = '".$checkmonthlyd[0]."' AND employee_ID=".$employee_ID ." AND project_id=".$project_id." AND manager_id=".$manager_id." ";
			
					//$sql="SELECT employee_ID FROM employee_attendence_monthly_approve WHERE approve_date>='".$first_day_this_month."' AND approve_date<='".$last_day_this_month."' AND employee_ID=".$empid." ";
					$query=$this->db->query($sql);
					$row=$query->result();
					if(!empty($row))
					{
						
						return $row;
					}
					else{
						
						return "";
					}
		   
		   
		   
	   }

       public function getempworkscheduledetails($workschedule_ID,$schedule_date){
		   
		   $sql="SELECT *  FROM field_work_schedule WHERE  workschedule_ID=".$workschedule_ID." AND schedule_date='".$schedule_date."'";
		  
		   $query=$this->db->query($sql);
					$row=$query->row();
					if(!empty($row))
					{
					
                        $fieldwork=$row->workschedule_ID.'|'.$row->customer_name .'|'.$row->location.'|'.$row->schedule_date.'|'.$row->work_assing .'|'. $row->activity_type.'|'. $row->workschedule_status ;				
						return $fieldwork;
					}
					else{
						
						return "";
					}
		   
		   
	   }

         public function getproductbyempID($empid){
			 
			 $sql="SELECT product_master.product_id,product_master.product_name FROM product_master WHERE product_master.product_id in(select tbl_spares_engineer_relation.assinged_productid  FROM tbl_spares_engineer_relation WHERE tbl_spares_engineer_relation.assinged_type=0 AND tbl_spares_engineer_relation.deletion_flag=0 AND tbl_spares_engineer_relation.engineer_id=".$empid.")AND product_master.deletion_flag=0 ";
			 $query=$this->db->query($sql);
			$result=$query->result();
			if(!empty($result))
			{
				return $result;
			}
			else
			{
				return 0;
			}
		 }

         public function getmodelbyempID($empid){
			 
			 $sql="SELECT model_master.model_id,model_master.model_name FROM model_master WHERE model_master.model_id in(select tbl_spares_engineer_relation.assigned_modelid  FROM tbl_spares_engineer_relation WHERE tbl_spares_engineer_relation.assinged_type=0 AND tbl_spares_engineer_relation.deletion_flag=0 AND tbl_spares_engineer_relation.engineer_id=".$empid.")AND model_master.deletion_flag=0 ";
			 $query=$this->db->query($sql);
			 $result=$query->result();
			if(!empty($result))
			{
				return $result;
			}
			else
			{
				return 0;
			}
		 }

         public function getproductbymodelid($assigned_modelid,$empid){
			 
			 
		  $sql="SELECT product_master.product_id,product_master.product_name FROM product_master WHERE product_master.product_id in(select tbl_spares_engineer_relation.assinged_productid  FROM tbl_spares_engineer_relation WHERE tbl_spares_engineer_relation.assinged_type=0 AND tbl_spares_engineer_relation.deletion_flag=0 AND tbl_spares_engineer_relation.engineer_id=".$empid." AND tbl_spares_engineer_relation.assigned_modelid=".$assigned_modelid." )AND product_master.deletion_flag=0 ";
			$query=$this->db->query($sql);
			$result=$query->result();
			if(!empty($result))
			{
				$x='<select class="form-control" name="productid" id="productid" onchange="getpartno(this.value);">';
				$x.='<option value="">Please select product id</option>';
				foreach($result as $row){
					
				$x.='<option value="'.$row->product_id.'">'.$row->product_name.'</option>';	
					
				}
				$x.='</select>';
				
				return $x;
				
			}
			else
			{
				return 0;
			}	 
			 
			 
		 }	

        public function getpartnobyempid($assigned_modelid,$employee_ID,$assinged_productid){
			
		$sql="SELECT assinged_partno from tbl_spares_engineer_relation WHERE assigned_modelid=".$assigned_modelid." AND assinged_productid=".$assinged_productid." AND engineer_id=".$employee_ID." AND assinged_type=0 AND deletion_flag=0 group by assinged_partno ";	
		$query=$this->db->query($sql);
			$result=$query->result();
			if(!empty($result))
			{
				$x='<select class="form-control" name="partno" id="partno" onchange="getserialno(this.value);">';
				$x.='<option value="">Please select Part no</option>';
				foreach($result as $row){
					
				$x.='<option value="'.$row->assinged_partno.'">'.$row->assinged_partno.'</option>';	
					
				}
				$x.='</select>';
				
				return $x;
				
			}
			else
			{
				return 0;
			}	 
			 	
			
		}

       public function getserialnobyempid($assigned_modelid,$employee_ID,$assinged_productid,$assinged_partno){
		   
		   $sql="SELECT assigned_sn_number from tbl_spares_engineer_relation WHERE assigned_modelid=".$assigned_modelid." AND assinged_productid=".$assinged_productid." AND engineer_id=".$employee_ID." AND assinged_partno='".$assinged_partno."'  AND assinged_type=0 AND deletion_flag=0 group by assigned_sn_number ";	
		    $query=$this->db->query($sql);
			$result=$query->result();
			if(!empty($result))
			{
				$x='<select class="form-control" name="sn_number" id="sn_number" >';
				$x.='<option value="">Please select serial no</option>';
				foreach($result as $row){
					
				$x.='<option value="'.$row->assigned_sn_number.'">'.$row->assigned_sn_number.'</option>';	
					
				}
				$x.='</select>';
				
				return $x;
				
			}
			else
			{
				return 0;
			}
		   
		   
	   }

      public function getdistributequantitybyempid($assigned_modelid,$employee_ID,$assinged_productid,$assinged_partno){
		  
		  //$sql="SELECT move_distribute_quantity,used_quantity from spares_movement WHERE move_modelid=".$assigned_modelid." AND engineer_id =".$employee_ID." AND move_productid=".$assinged_productid." AND move_partno ='".$assinged_partno."' AND deletion_flag=0";
		  $sql="SELECT sum(move_distribute_quantity) as move_distribute_quantity ,sum(used_quantity) as used_quantity from spares_movement WHERE move_modelid=".$assigned_modelid." AND engineer_id =".$employee_ID." AND move_productid=".$assinged_productid." AND move_partno ='".$assinged_partno."' AND deletion_flag=0";
		  $query=$this->db->query($sql);
		  $result=$query->row();
			if(!empty($result)){
				
				return $result->move_distribute_quantity."_".$result->used_quantity;
			}
			else{
				
				return 0;
			}
	  }

      public function getusedquantitybyempid($assigned_modelid,$employee_ID,$assinged_productid,$assinged_partno,$assinged_quantity,$assigned_sn_number){
		  
		 $sql="UPDATE tbl_spares_engineer_relation set assinged_type=1 where assinged_productid=".$assinged_productid." AND assigned_modelid=".$assigned_modelid." AND assinged_partno='".$assinged_partno."' AND assigned_sn_number='".$assigned_sn_number."' AND engineer_id=".$employee_ID." AND deletion_flag=0 ";
         $query=$this->db->query($sql);
		 if($query){
			 
			 $current_quantity=$assinged_quantity-1;
			 
		######################################### UPDATE SPARES  MOVEMENT  TABLE ###########
         $sqlp="SELECT * FROM tbl_spares_engineer_relation WHERE assinged_type=1  AND assinged_productid=".$assinged_productid." AND assigned_modelid=".$assigned_modelid." AND assinged_partno='".$assinged_partno."'  AND engineer_id=".$employee_ID." AND deletion_flag=0 ";
         $queryp=$this->db->query($sqlp);
         $total_assigned=$queryp->num_rows();
		

         $sql_uses="UPDATE spares_movement SET used_quantity=".$total_assigned." WHERE move_modelid=".$assigned_modelid." AND engineer_id =".$employee_ID." AND move_productid=".$assinged_productid." AND move_partno ='".$assinged_partno."' AND deletion_flag=0 ";		 
		 $query_uses=$this->db->query($sql_uses);
		 
		 $sql_dist="UPDATE spares_movement SET move_distribute_quantity=".$current_quantity." WHERE move_modelid=".$assigned_modelid." AND engineer_id =".$employee_ID." AND move_productid=".$assinged_productid." AND move_partno ='".$assinged_partno."' AND deletion_flag=0 ";		 
		 $query_dist=$this->db->query($sql_dist);
		 
		 return $current_quantity."_".$total_assigned;

         		 
		 }		 
	  }	

     public function getproductdistributionbyempid($employee_ID){
		 
		 
		 $sql="SELECT MD.model_name, PM.product_name, SD.assigned_sn_number FROM model_master MD, product_master PM, tbl_spares_engineer_relation SD WHERE MD.model_id=SD.assigned_modelid AND PM.product_id=SD.assinged_productid AND SD.assinged_type=0 AND SD.deletion_flag=0 AND SD.engineer_id=".$employee_ID."";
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

     public function updatesparesquantitybyandroid($employee_ID,$serial_no){
		 
		 $serialno=explode(",",$serial_no);
		 
		 for($i=0;$i<count($serialno);$i++){
			 
			$modelres=$this->getmodeldetailsbyserialno($employee_ID,$serialno[$i]);
			
			if(!empty($modelres))
			{
				$assinged_productid=$modelres->assinged_productid;
				$assigned_modelid=$modelres->assigned_modelid;
				$assinged_partno=$modelres->assinged_partno;
				$assigned_sn_number=$modelres->assigned_sn_number;
			#########################UPDATE TABLE ##########################
			$sql="UPDATE tbl_spares_engineer_relation set assinged_type=1 where assinged_productid=".$assinged_productid." AND assigned_modelid=".$assigned_modelid." AND assinged_partno='".$assinged_partno."' AND assigned_sn_number='".$assigned_sn_number."' AND engineer_id=".$employee_ID." AND deletion_flag=0 ";
         $query=$this->db->query($sql);
		 if($query){
			 
			############################## ASSING QUANTITY #############################
           $sqlp="SELECT * FROM tbl_spares_engineer_relation WHERE assinged_type=0  AND assinged_productid=".$assinged_productid." AND assigned_modelid=".$assigned_modelid." AND assinged_partno='".$assinged_partno."'  AND engineer_id=".$employee_ID." AND deletion_flag=0 ";
           $queryp=$this->db->query($sqlp);
           $assinged_quantity=$queryp->num_rows();			
			
			############################## ASSING QUANTITY #############################
			 
			// $current_quantity=$assinged_quantity-1;
			$current_quantity=$assinged_quantity;
			 
		######################################### UPDATE SPARES  MOVEMENT  TABLE ###########
         $sqlp="SELECT * FROM tbl_spares_engineer_relation WHERE assinged_type=1  AND assinged_productid=".$assinged_productid." AND assigned_modelid=".$assigned_modelid." AND assinged_partno='".$assinged_partno."'  AND engineer_id=".$employee_ID." AND deletion_flag=0 ";
         $queryp=$this->db->query($sqlp);
         $total_assigned=$queryp->num_rows();
		

         $sql_uses="UPDATE spares_movement SET used_quantity=".$total_assigned." WHERE move_modelid=".$assigned_modelid." AND engineer_id =".$employee_ID." AND move_productid=".$assinged_productid." AND move_partno ='".$assinged_partno."' AND deletion_flag=0 ";		 
		 $query_uses=$this->db->query($sql_uses);
		 
		 $sql_dist="UPDATE spares_movement SET move_distribute_quantity=".$current_quantity." WHERE move_modelid=".$assigned_modelid." AND engineer_id =".$employee_ID." AND move_productid=".$assinged_productid." AND move_partno ='".$assinged_partno."' AND deletion_flag=0 ";		 
		 $query_dist=$this->db->query($sql_dist);
		 
		 //return $current_quantity."_".$total_assigned;

         		 
		 }
            ######################### UPDATE TABLE END #####################			
				
			}	
		 }
		 
		 
	 }

     public function getmodeldetailsbyserialno($engineer_id,$assigned_sn_number){
		 
		 $sql="SELECT assinged_productid,assigned_modelid,assinged_partno,assigned_sn_number FROM tbl_spares_engineer_relation WHERE engineer_id=".$engineer_id." AND assigned_sn_number='".$assigned_sn_number."' AND deletion_flag=0";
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

     public  function gettotalsparesquanties($engineer_id){
		 $sqlp="SELECT * FROM tbl_spares_engineer_relation WHERE assinged_type=0 AND engineer_id=".$engineer_id." AND deletion_flag=0";
         $queryp=$this->db->query($sqlp);
         $total_assigned=$queryp->num_rows();
         return $total_assigned;		 
		 
	 }

     public  function getusedsparesquanties($engineer_id){
		 $sqlp="SELECT * FROM tbl_spares_engineer_relation WHERE assinged_type=1 AND engineer_id=".$engineer_id." AND deletion_flag=0";
         $queryp=$this->db->query($sqlp);
         $used_quanties=$queryp->num_rows();
         return $used_quanties;		 
		 
	 }	 
    
	
 }	