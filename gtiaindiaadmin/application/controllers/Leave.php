<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Leave extends CI_Controller {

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
	
	public function fleaveform($id=NULL)
	{
		employee_authenticate();
		$data=array();      
        $getsitename = getsitename();
        $this->layouts->set_title($getsitename . '');
        $this->layouts->render('front/leave_add', $data);
	}
	
	// For insert
	
	public function fleaveCreate()
	{
		
		
		$this->load->model('front/Leavemodel');
		$this->load->model('admin/Specialleavemodel');
	    $this->load->helper('security');
		$this->form_validation->set_rules('leave_des', 'Description', 'trim|required|xss_clean');
		$this->form_validation->set_rules('From_Date', 'From Date', 'trim|required|xss_clean');
		$this->form_validation->set_rules('To_Date', 'To Date', 'trim|required|xss_clean');
		$this->form_validation->set_rules('num_working_day', 'No of Days', 'trim|required|xss_clean');
		
		if ($this->form_validation->run() != FALSE) 
		{
			if($this->input->post('balance_leave')<$this->input->post('num_working_day')&& $this->input->post('special_leave')==0){
				
				$this->session->set_flashdata('errormessage', 'Oops! Your balance leave is less your leave approve day please mail your project manager');
				$this->session->flashdata('errormessage');
				$redirect=site_url('leave');
				redirect($redirect);
				
			}
			if($this->input->post('balance_leave')<$this->input->post('num_working_day')&& $this->input->post('special_leave')==1){
				
			############################Leave FOR LWP ################################################
			
			  $id=$this->input->post('id');
			
			##########################BHIJAY###########################
			if(!empty($this->input->post('leave_des')))
			{
			$arr['leave_des']=$this->input->post('leave_des');
			}
			else
			{
			 $arr['leave_des']="";	
			}
			
			if(!empty($this->input->post('From_Date')))
			{
				$from_date=getdobleave($this->input->post('From_Date'));
			$arr['From_Date']=$from_date;
			}
			else
			{
			 $arr['From_Date']="";	
			}
			
			if(!empty($this->input->post('To_Date')))
			{
				$To_Date=getdobleave($this->input->post('To_Date'));
				
			$arr['To_Date']=$To_Date;
			}
			else
			{
			 $arr['To_Date']="";	
			}
			
			if(!empty($this->input->post('num_working_day')))
			{
			$arr['num_working_day']=$this->input->post('num_working_day');
			}
			else
			{
			 $arr['num_working_day']="";	
			}
			
			if(!empty($this->input->post('employee_ID')))
			{
			$arr['employee_ID']=$this->input->post('employee_ID');
			}
			else
			{
			 $arr['employee_ID']="";	
			}
			
			if(!empty($this->input->post('portal_id')))
			{
			$arr['portal_id']=$this->input->post('portal_id');
			}
			else
			{
			 $arr['portal_id']="";	
			}
			
			if(!empty($this->input->post('project_id')))
			{
			$arr['project_id']=$this->input->post('project_id');
			}
			else
			{
			 $arr['project_id']="";	
			}
			
			if(!empty($this->input->post('manager_id')))
			{
			$arr['manager_id']=$this->input->post('manager_id');
			}
			else
			{
			 $arr['manager_id']="";	
			}
			if(!empty($this->input->post('project')))
					{
					 $arr['project']=$this->input->post('project');
					}
					else
					{
					 $arr['project']="";	
					}
					if(!empty($this->input->post('project_head')))
					{
					 $arr['project_head']=$this->input->post('project_head');
					}
					else
					{
					 $arr['project_head']="";	
					}
					
					if(!empty($this->input->post('name')))
					{
					 $arr['name']=$this->input->post('name');
					}
					else
					{
					 $arr['name']="";	
					}
			
			$arr['apply_date']=date("Y-m-d");
			
			checkleavestatus($arr['employee_ID'],$arr['From_Date'],$arr['To_Date']);
			
			
			$flg=$this->Leavemodel->insertLeave($arr,$id);
			
			if (!empty($flg)) 
			{
				$dataleave=array();
				$dataleave['employee_ID']=$arr['employee_ID'];
				$dataleave['deletion_flag']='1';
				$flgm=$this->Specialleavemodel->updatespecialleave($dataleave,$arr['employee_ID']);
				
				
				################### WERDER #############################
				$empzender=$this->Leavemodel->getzender($arr['employee_ID']);
				$manageremail=get_project_manageremail($arr['manager_id']);
				$title="";
				if(!empty($empzender)){
				 if($empzender=='Male'){
					$title='Mr'; 
				 }
                 else{
					$title='Mrs'; 
				 }				 
				}
				 //$manageremail=get_project_manageremail($arr['manager_id']);
				 $message=" Hi , ";
				 $message.="<p>".$title."  ".$arr['name']." has applied for a special leave . This is pending for your approval";
				 $message.="<p>From ".$arr['From_Date']."  to ".$arr['To_Date']."</p> ";
				 $message .="<p style=\"border: 1px solid #f0f0f0;padding: 12px;background-color: #f0f0f0;\"><strong style=\"display:block;\">For : </strong> " . $arr['leave_des'] . "</p>";
				 $message .="<p style=\"border: 1px solid #f0f0f0;padding: 12px;background-color: #f0f0f0;\"><strong style=\"display:block;\" >Balance Leave : </strong> " . $this->input->post('balance_leave') . "</p>";
				 $message .="<p style=\"border: 1px solid #f0f0f0;padding: 12px;background-color: #f0f0f0;\"><strong style=\"display:block;\" >Num of Working Days : </strong> " . $arr['num_working_day'] . "</p>";
				 $message .="<p> Regards ,</p> ";
			     $message .=" <p> RTNS PORTAL </p>";
				 $maildata['message'] =$message;    
				 $maildata['email'] = $manageremail;
				 $maildata['adminemail'] = get_admin_email();			 
				 $maildata['subject'] ="Leave Application From " .$arr['name'].  " "; 
				 $maildata['heading']="Leave Application ";
				
				##################### HRTER ############################
				empleave_mail($maildata);
				 if(!empty($id))
				  {
					$this->session->set_flashdata('successmessage', 'Leave Update Successfully');
				  }
				  else
				  {
					$this->session->set_flashdata('successmessage', 'Leave Added Successfully');  
				  }
					$redirect=site_url('leave');
					redirect($redirect);
				
			} 
			else 
			{
				$this->session->set_flashdata('errormessage', 'Oops! Something went wrong');
				$this->session->flashdata('errormessage');
				$redirect=site_url('leave');
				redirect($redirect);
			}
            ############################Leave FOR LWP ################################################    			
				
				
				
			}
			
			############### LEAVE WITH  PAY #########################################
			
			if($this->input->post('balance_leave')>=$this->input->post('num_working_day')&& $this->input->post('special_leave')==0){
			
			$id=$this->input->post('id');
			
			##########################BHIJAY###########################
			if(!empty($this->input->post('leave_des')))
			{
			$arr['leave_des']=$this->input->post('leave_des');
			}
			else
			{
			 $arr['leave_des']="";	
			}
			
			if(!empty($this->input->post('From_Date')))
			{
				$from_date=getdobleave($this->input->post('From_Date'));
			$arr['From_Date']=$from_date;
			}
			else
			{
			 $arr['From_Date']="";	
			}
			
			if(!empty($this->input->post('To_Date')))
			{
				$To_Date=getdobleave($this->input->post('To_Date'));
				
			$arr['To_Date']=$To_Date;
			}
			else
			{
			 $arr['To_Date']="";	
			}
			
			if(!empty($this->input->post('num_working_day')))
			{
			$arr['num_working_day']=$this->input->post('num_working_day');
			}
			else
			{
			 $arr['num_working_day']="";	
			}
			
			if(!empty($this->input->post('employee_ID')))
			{
			$arr['employee_ID']=$this->input->post('employee_ID');
			}
			else
			{
			 $arr['employee_ID']="";	
			}
			
			if(!empty($this->input->post('portal_id')))
			{
			$arr['portal_id']=$this->input->post('portal_id');
			}
			else
			{
			 $arr['portal_id']="";	
			}
			
			if(!empty($this->input->post('project_id')))
			{
			$arr['project_id']=$this->input->post('project_id');
			}
			else
			{
			 $arr['project_id']="";	
			}
			
			if(!empty($this->input->post('manager_id')))
			{
			$arr['manager_id']=$this->input->post('manager_id');
			}
			else
			{
			 $arr['manager_id']="";	
			}
			if(!empty($this->input->post('project')))
					{
					 $arr['project']=$this->input->post('project');
					}
					else
					{
					 $arr['project']="";	
					}
					if(!empty($this->input->post('project_head')))
					{
					 $arr['project_head']=$this->input->post('project_head');
					}
					else
					{
					 $arr['project_head']="";	
					}
					
					if(!empty($this->input->post('name')))
					{
					 $arr['name']=$this->input->post('name');
					}
					else
					{
					 $arr['name']="";	
					}
			
			$arr['apply_date']=date("Y-m-d");
			
			checkleavestatus($arr['employee_ID'],$arr['From_Date'],$arr['To_Date']);
			
			
			$flg=$this->Leavemodel->insertLeave($arr,$id);
			
			if (!empty($flg)) 
			{
				$empzender=$this->Leavemodel->getzender($arr['employee_ID']);
				$manageremail=get_project_manageremail($arr['manager_id']);
				$title="";
				if(!empty($empzender)){
				 if($empzender=='Male'){
					$title='Mr'; 
				 }
                 else{
					$title='Mrs'; 
				 }				 
				}
				################### WERDER #############################
				
			 $message=" <p> Hi , </p>";
			 $message.="<p>".$title." ".$arr['name']." has applied for a leave . This is pending for your approval";
             $message.="<p>From ".$arr['From_Date']."  to ".$arr['To_Date']."</p> ";
             $message .="<p style=\"border: 1px solid #f0f0f0;padding: 12px;background-color: #f0f0f0;\"><strong style=\"display:block;\">For : </strong> " . $arr['leave_des'] . "</p>";
             $message .="<p style=\"border: 1px solid #f0f0f0;padding: 12px;background-color: #f0f0f0;\"><strong style=\"display:block;\" >Balance Leave : </strong> " . $this->input->post('balance_leave') . "</p>";
			 $message .="<p style=\"border: 1px solid #f0f0f0;padding: 12px;background-color: #f0f0f0;\"><strong style=\"display:block;\" >Num of Working Days : </strong> " . $arr['num_working_day'] . "</p>";
			 $message .="<p> Regards ,</p> ";
			 $message .=" <p> RTNS PORTAL </p>";
             $maildata['message'] =$message;    
             $maildata['email'] = $manageremail;
             $maildata['adminemail'] = get_admin_email();			 
             $maildata['subject'] ="Leave Application From " .$arr['name'].  " "; 
             $maildata['heading']="Leave Application ";
				
				##################### HRTER ############################
				empleave_mail($maildata);
				 if(!empty($id))
				  {
					$this->session->set_flashdata('successmessage', 'Leave Update Successfully');
				  }
				  else
				  {
					$this->session->set_flashdata('successmessage', 'Leave Added Successfully');  
				  }
					$redirect=site_url('leave');
					redirect($redirect);
				
			} 
			else 
			{
				$this->session->set_flashdata('errormessage', 'Oops! Something went wrong');
				$this->session->flashdata('errormessage');
				$redirect=site_url('leave');
				redirect($redirect);
			}
			
		}	
		}
	}
	
}