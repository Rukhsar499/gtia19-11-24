<?php
class accountsearchmodel extends CI_Model
{
    public function __construct()
	{
		
        	parent::__construct();
          	$this->load->database();
	}
	
	
	
	public function listaccountsearch($form_date,$to_date,$paymode_id,$unique_id,$rtns_id,$status_id)
	
	{
	 
	  
	   $select = "SELECT OM.*,GM.* ";

	

	 $from = " FROM `tbl_mumbai` OM, `payment_master` GM ";

	

	$where = "WHERE OM.deletion_flag = 0 AND OM.unique_id=GM.unique_ID";

	

	$order = " ORDER BY GM.unique_ID DESC";
	
	
/*echo $query = $select.$from.$where.$order;

die;*/
	
	
		

		$from_date = $form_date;

		

		$to_date = $to_date;

		

		$status_id = $status_id;

		

		//$lisp_id = $_POST['lisp_id'];
		
		$paymode_id=$paymode_id;
		
		$unique_id=$unique_id;
		$rtns_id=$rtns_id;

		

		if(!empty($from_date))

		{

			$datef = explode("-", $from_date);

			$datepickerfrom = $datef[2].'-'.$datef[1].'-'.$datef[0];

		}
		
		if(!empty($to_date))

		{

			$datet = explode("-", $to_date);

			$datepickerto = $datet[2].'-'.$datet[1].'-'.$datet[0];

		} 
		
		
		
		if(!empty($datepickerfrom) && empty($datepickerto) && !empty($status_id) && $status_id=="post_date" )

	   {

		$where .= " AND date(GM.post_date) = '".($datepickerfrom)."'";

	

	  }
	  
	  if(!empty($datepickerfrom) && empty($datepickerto) && !empty($status_id) && $status_id=="credit_date" )

	   {

		$where .= " AND date(GM.credit_date) = '".($datepickerfrom)."'";

	

	  }
	  
	  if(!empty($datepickerto) && empty($datepickerfrom) && !empty($status_id) && $status_id=="post_date")

	{

		$where .= "  AND date(GM.post_date) = '".($datepickerto)."' ";

	

	}
	
	 if(!empty($datepickerto) && empty($datepickerfrom) && !empty($status_id) && $status_id=="credit_date")

	{

		$where .= " AND date(GM.credit_date) = '".($datepickerto)."' ";

	

	}
	if(!empty($datepickerto) && !empty($datepickerfrom) && !empty($status_id) && $status_id=="post_date")
	{
	
	  $where .= " AND  date(GM.post_date) >= '".($datepickerfrom)."' AND date(GM.post_date) <= '".($datepickerto)."'";

              			 
	
	
	}
	if(!empty($datepickerto) && !empty($datepickerfrom) && !empty($status_id) && $status_id=="credit_date")
	{
	
	  $where .= " AND  date(GM.credit_date) >= '".($datepickerfrom)."' AND date(GM.credit_date) <= '".($datepickerto)."'";

              			 
	
	
	}
	
	
	
	if(!empty($unique_id) || !empty($rtns_id))

	{
	
	 
		

		$where .= "  AND OM.unique_id='".($unique_id)."'";

		

	}
	
	
	
	if(!empty($paymode_id))

	{
	
	 
		

		$where .= "  AND GM.remarks='".($paymode_id)."'";

		

	}
	
	
	 $query = $select.$from.$where.$order;

	
    
	
	
		
	 $sql = $select.$from.$where.$order;
	

	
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
	
	
 public	function geuniqueID(){
			 
			 $sql="SELECT unique_id  FROM `tbl_mumbai` WHERE  document_status=1 AND deletion_flag=0 order by unique_id ASC";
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
			 
			 
		public	 function getorderstatustabelset(){
			 
			 $sql="SELECT distinct(name) as nameinvigilator,unique_id  FROM `tbl_mumbai` WHERE   deletion_flag=0 AND document_status=1  order by name ASC";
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
			 
			 
			 public function  listaccountamount($form_date,$to_date,$paymode_id,$unique_id,$rtns_id){
			 
			 $selectm = "SELECT OM.*,GM.* , sum(GM.amount) as tsum ";

	 $fromb = " FROM `tbl_mumbai` OM, `payment_master` GM ";
      
	$whered = "WHERE OM.deletion_flag = 0 AND OM.unique_id=GM.unique_ID   ";
    $order = " ORDER BY GM.unique_ID DESC Limit 0,1";



      $from_date = $form_date;
      $to_date = $to_date;
	  $rtns_id=$rtns_id;
	  //$status_id=$_GET['status_id'];
	  $paymode_id=$paymode_id;
		if(!empty($from_date))

		{

			$datef = explode("-", $from_date);

			$datepickerfrom = $datef[2].'-'.$datef[1].'-'.$datef[0];

		}
		
		if(!empty($to_date))

		{

			$datet = explode("-", $to_date);

			$datepickerto = $datet[2].'-'.$datet[1].'-'.$datet[0];

		}
		
		if(!empty($datepickerto) && !empty($datepickerfrom) && !empty($status_id) && $status_id=="credit_date")
	    {
	
	        $whered .= "AND  date(GM.credit_date) >= '".($datepickerfrom)."' AND date(GM.credit_date) <= '".($datepickerto)."'";

      
	    }
		
		if(!empty($datepickerto) && !empty($datepickerfrom) && !empty($status_id) && $status_id=="post_date")
	{
	
	  $whered .= "AND  date(GM.post_date) >= '".($datepickerfrom)."' AND date(GM.post_date) <= '".($datepickerto)."'";

              			 
	
	
	}
		
		if(!empty($rtns_id))

	   {
	
	 
		

		$whered .= "  AND OM.unique_id='".($rtns_id)."'";

		

	    }
		if(!empty($paymode_id))

	{
	
	 
		

		$whered .= "  AND GM.remarks='".($paymode_id)."'";

		

	}
		
		$sql = $selectm.$fromb.$whered.$order;
		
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
			 
	public function listpersonaccountamount($form_date,$to_date,$paymode_id,$unique_id,$rtns_id){
	
	       $select = "SELECT OM.*,GM.*  ";

	

	 $from = " FROM `tbl_mumbai` OM, `payment_master` GM ";

	

	$where = "WHERE OM.deletion_flag = 0 AND OM.unique_id=GM.unique_ID   ";

	

	$order = " ORDER BY GM.unique_ID DESC";



      $from_date = $form_date;
      $to_date = $to_date;
	  $rtns_id=$rtns_id;
	 
	  //$status_id=$_GET['status_id'];
		if(!empty($from_date))

		{

			$datef = explode("-", $from_date);

			$datepickerfrom = $datef[2].'-'.$datef[1].'-'.$datef[0];

		}
		
		if(!empty($to_date))

		{

			$datet = explode("-", $to_date);

			$datepickerto = $datet[2].'-'.$datet[1].'-'.$datet[0];

		}
		
		if(!empty($datepickerto) && !empty($datepickerfrom) && !empty($status_id) && $status_id=="credit_date")
	    {
	
	        $where .= "AND  date(GM.credit_date) >= '".($datepickerfrom)."' AND date(GM.credit_date) <= '".($datepickerto)."'";

      
	    }
		
		if(!empty($datepickerto) && !empty($datepickerfrom) && !empty($status_id) && $status_id=="post_date")
	{
	
	  $where .= "AND  date(GM.post_date) >= '".($datepickerfrom)."' AND date(GM.post_date) <= '".($datepickerto)."'";

              			 
	
	
	}
		
		if(!empty($rtns_id))

	   {
	
	 
		

		$where .= "  AND OM.unique_id='".($rtns_id)."'";

		

	    }
		if(!empty($paymode_id))

	{
	
	 
		

		$where .= "  AND GM.remarks='".($paymode_id)."'";

		

	}
		
		$sql = $select.$from.$where.$order;
	

		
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
	
	public function getrtnsid($uniqueid){
	$sql="SELECT unique_id FROM tbl_mumbai WHERE unique_id='".$uniqueid."'";
	$query=$this->db->query($sql);
	$result=$query->row();
	if(!empty($result))
		{
			return $uniqueid;
		}
		else
		{
			return "";
		}
	
	}	 
    
  

}
