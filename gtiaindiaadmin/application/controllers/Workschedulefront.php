<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Workschedulefront extends CI_Controller {

    /**
     * Index Page for this controller.
     *
     * Maps to the following URL
     * 		http://example.com/index.php/welcome
     * 	- or -  
     * 		http://example.com/index.php/welcome/index
     * 	- or -
     * Since this controller is set as the default controller in 
     * config/routes.php, it's displayed at http://example.com/
     *
     * So any other public methods not prefixed with an underscore will
     * map to /index.php/welcome/<method_name>
     * @see http://codeigniter.com/user_guide/general/urls.html
     */
    public function __construct() {
        parent::__construct();
        //siteoffon();
       $this->load->helper('url', 'form');
        $this->load->library('form_validation');
    }
	
	// To show the from
	
	public function index($id=NULL)
	{
		
		employee_authenticate();
		$data=array(); 
		$result = $this->session->userdata('user_logged_in');
		$empid=$result['employee_ID'];
     $this->load->model('front/Workschedulemodel');
     $data['state']=$this->Workschedulemodel->state();
     $data['city']=$this->Workschedulemodel->city();
     $data['allproduct']=$this->Workschedulemodel->getproductbyempID($empid);
     $data['allmodel']=$this->Workschedulemodel->getmodelbyempID($empid);	 
        $getsitename = getsitename();
        $this->layouts->set_title($getsitename . '');
        $this->layouts->render('front/fieldworkschedule', $data);
		
	
	}
	
	public function empworkschedulecreate(){
	$this->load->model('front/Workschedulemodel');
      
		$employee_ID ="";
		$state_name="";
        $branch_name="";
        $employee_name="";
        $employee_code="";
        $schedule_date="";
        $work_assing="";
        $work_finish="";
        $project_id="";
        $manager_id="";
        $project_name="";
        $project_head="";
		$workschedule_ID="";
		$workschedule_ID=$this->input->post('workschedule_ID');

       $data=array();
       /*$data['employee_ID']=$this->input->post('employee_ID');
       $data['state_name']=$this->input->post('state_name');
       $data['branch_name']=$this->input->post('branch_name');
       $data['employee_name']=$this->input->post('employee_name');
       $data['employee_code']=$this->input->post('employee_code');
       $data['schedule_date']=getjoindate($this->input->post('From_Date'));
       $data['work_assing']=$this->input->post('work_assing');
       $data['project_id']=$this->input->post('project_id');
       $data['manager_id']=$this->input->post('manager_id');
       $data['project_name']=$this->input->post('project');
       $data['project_head']=$this->input->post('project_head');*/

       $data['work_finish']=$this->input->post('work_finish');
       $data['workschedule_status']=0;	   
		
	    $flg=$this->Workschedulemodel->insertWorkschedule($data,$workschedule_ID);
		
		if (!empty($flg)) 
			{
				 
					$this->session->set_flashdata('successmessage', 'Work schedule Added Successfully');  
				
					$redirect=site_url('Workschedulefront');
					redirect($redirect);
				
			} 
			else 
			{
				$this->session->set_flashdata('errormessage', 'Oops! Something went wrong');
				$this->session->flashdata('errormessage');
				$redirect=site_url('Workschedulefront');
				redirect($redirect);
			}
		
	}
	
	public function getempworkschedule(){
				
	$workschedule_ID="";
	$schedule_date="";
	$workschedule_ID=$this->input->post('ID');
	$schedule_date=$this->input->post('schedule_date');	
	$this->load->model('front/Workschedulemodel');
    $flg=$this->Workschedulemodel->getempworkscheduledetails($workschedule_ID,$schedule_date);	
	echo $flg;	
	}
	
	public function getproduct(){
	$this->load->model('front/Workschedulemodel');	
	$assigned_modelid="";
	$employee_ID="";
    $assigned_modelid=$this->input->post('assigned_modelid');
    $employee_ID=$this->input->post('employee_ID');	
	$flg=$this->Workschedulemodel->getproductbymodelid($assigned_modelid,$employee_ID);	
	
	echo $flg;
	
	die;
		
	}
	
	public function getpartno(){
		
	$this->load->model('front/Workschedulemodel');	
	 $assigned_modelid="";
     $employee_ID="";
     $assinged_productid="";
     $assigned_modelid=$this->input->post('assigned_modelid');
     $employee_ID=$this->input->post('employee_ID');
     $assinged_productid=$this->input->post('assinged_productid');	 
	 $flg=$this->Workschedulemodel->getpartnobyempid($assigned_modelid,$employee_ID,$assinged_productid);
     echo $flg;
      die;	 
	}
	
	public function getserialno(){
		
	$this->load->model('front/Workschedulemodel');	
	 $assigned_modelid="";
     $employee_ID="";
     $assinged_productid="";
	 $assinged_partno="";
     $assigned_modelid=$this->input->post('assigned_modelid');
     $employee_ID=$this->input->post('employee_ID');
     $assinged_productid=$this->input->post('assinged_productid');
     $assinged_partno=$this->input->post('assinged_partno');	 
	 $flg=$this->Workschedulemodel->getserialnobyempid($assigned_modelid,$employee_ID,$assinged_productid,$assinged_partno);
     echo $flg;
      die;	
		
	}
	
	public function getdistributequantity(){
	$this->load->model('front/Workschedulemodel');	
	 $assigned_modelid="";
     $employee_ID="";
     $assinged_productid="";
	 $assinged_partno="";
     $assigned_modelid=$this->input->post('assigned_modelid');
     $employee_ID=$this->input->post('employee_ID');
     $assinged_productid=$this->input->post('assinged_productid');
     $assinged_partno=$this->input->post('assinged_partno');
	 $flg=$this->Workschedulemodel->getdistributequantitybyempid($assigned_modelid,$employee_ID,$assinged_productid,$assinged_partno);
	 echo $flg;
	 die;
	 
	}
	
	public function getusedquantity(){
		
	 //pr($this->input->post());
      //die;	 
		
	 $this->load->model('front/Workschedulemodel');	
	 $assigned_modelid="";
     $employee_ID="";
     $assinged_productid="";
	 $assinged_partno="";
	 $assinged_quantity="";
     $assigned_modelid=$this->input->post('assigned_modelid');
     $employee_ID=$this->input->post('employee_ID');
     $assinged_productid=$this->input->post('assinged_productid');
     $assinged_partno=$this->input->post('assinged_partno');
	 $assinged_quantity=$this->input->post('assinged_quantity');
	 $assigned_sn_number=$this->input->post('assigned_sn_number');
	 $flg=$this->Workschedulemodel->getusedquantitybyempid($assigned_modelid,$employee_ID,$assinged_productid,$assinged_partno,$assinged_quantity,$assigned_sn_number);
	 echo $flg;
	 die;	
		
		
	}
	
	public function addcallstatus(){
		
		$this->load->model('front/Workschedulemodel');
        $workscheduledata=array();		
		$workschedule_ID="";
		$callstatus="";
		$workschedule_ID=$this->input->post('workschedule_ID');
		$callstatus=$this->input->post('callstatus');
		if($callstatus=="Started"){
		$workscheduledata['work_start']=$callstatus;
		}
		if($callstatus=="Started"){
		$workscheduledata['work_start']=$callstatus;
		$workscheduledata['call_start_action']=date('Y-m-d:h:i:s');
		}
		if($callstatus=="reached at customer site"){
		$workscheduledata['work_customer_site']=$callstatus;
		$workscheduledata['reached_customer_site']=date('Y-m-d:h:i:s');
		}
		if($callstatus=="closed"){
		$workscheduledata['work_close']=$callstatus;
		$workscheduledata['closed_action']=date('Y-m-d:h:i:s');
		}
	    $workscheduledata['workschedule_status']=$callstatus;
		
		$flg=$this->Workschedulemodel->insertWorkschedule($workscheduledata,$workschedule_ID);
	}
	
	public function addmaintenancetype(){
	     $this->load->model('front/Workschedulemodel');
         $workscheduledata=array();		
		 $workschedule_ID="";
		 $maintenancetype="";
         $workschedule_ID=$this->input->post('workschedule_ID');
		 $maintenancetype=$this->input->post('maintenancetype');
         $workscheduledata['maintenancetype']=$maintenancetype;
         $flg=$this->Workschedulemodel->insertWorkschedule($workscheduledata,$workschedule_ID);		 
		
	}
	
	public function addworkfinish(){
		
		
	     $this->load->model('front/Workschedulemodel');
         $workscheduledata=array();		
		 $workschedule_ID="";
		 $work_finish="";
         $workschedule_ID=$this->input->post('workschedule_ID');
		 $work_finish=$this->input->post('work_finish');
         $workscheduledata['work_finish']=$work_finish;
         $flg=$this->Workschedulemodel->insertWorkschedule($workscheduledata,$workschedule_ID);	
		
		
	}
	
	public function addcallproblemtype(){
		
		
		 $this->load->model('front/Workschedulemodel');
         $workscheduledata=array();		
		 $workschedule_ID="";
		 $callproblemtype="";
         $workschedule_ID=$this->input->post('workschedule_ID');
		 $callproblemtype=$this->input->post('callproblemtype');
         $workscheduledata['callproblemtype']=$callproblemtype;
         $flg=$this->Workschedulemodel->insertWorkschedule($workscheduledata,$workschedule_ID);
		
		
	}
	
}