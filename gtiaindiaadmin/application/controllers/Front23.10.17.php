<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Front extends CI_Controller {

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
       
    }

    public function index() {
       // $this->output->cache(10);

        $data=array();      
        $getsitename = getsitename();
        $this->layouts->set_title($getsitename . '');
        $this->layouts->render('front/userlogin', $data);
    }
	
	
	public function userlogin(){
		
		$data=array();      
        $getsitename = getsitename();
        $this->layouts->set_title($getsitename . '');
        $this->layouts->render('front/userlogin', $data);
		
		
	}
	
	

   public function userlogincheck()
   {
	   
	  $this->load->model('front/users','customer');  // define here
	  
	  $unique_id=$this->input->post('ecode');
	  $mobile_num=$this->input->post('phone_num');
	 $result=$this->customer->authenticate($unique_id , $mobile_num);
	 
	 $sess_array = array();

        if (count($result) > 0) {
            $row = $result[0];
            $sess_array = array(
                'id' => $row->id,
                'unique_id' => $row->unique_id,
                'username' => $row->name,
                'is_user_logged_in' => true
            );
            $data=array();
            $this->session->set_userdata('user_logged_in', $sess_array);
            $this->session->set_flashdata('successmessage', 'You are successfully logged in');
            
            redirect('front/userdetail');
          
        } else {

            $this->session->set_flashdata('errormessage', 'Invalid Ecode or Mobile Number');
            redirect(base_url());
        }
	   
   }
   
   /*-------------------- For Logout code Start------------------------------*/
   public function userSignout() { // Sign out
        $this->session->unset_userdata('id');
        $this->session->unset_userdata('unique_id');
        $this->session->unset_userdata('username');
        $this->session->unset_userdata('is_user_logged_in');
        session_destroy();
        $this->session->sess_destroy();
        redirect(base_url());
    }
	/*-------------------- For Logout code End------------------------------*/
	
	
	/* ---------------------Skolay code start Here-----------------------------*/
	
	    public function femployeeform()
		{
			$data=array();      
			$getsitename = getsitename();
			$this->layouts->set_title($getsitename . '');
			//$this->layouts->render('front/home', $data);
			$this->layouts->render('front/add_femployee',$data);
		}
		
		 // For Insert
	public function femployeeCreate($id=NULL)
    {
	   $this->load->model('admin/employeemodel');
	   $this->load->helper('security');
	   
	   $this->form_validation->set_rules('name', 'Name', 'trim|required|xss_clean');
       $this->form_validation->set_rules('fname', 'Father Name', 'trim|required|xss_clean');
	   $this->form_validation->set_rules('gender', 'Gender', 'trim|required|xss_clean');
       $this->form_validation->set_rules('mobile', 'Mobile No.', 'trim|required|xss_clean');
	   
	    if ($this->form_validation->run() != FALSE) 
		{
			
			$id=$this->input->post('id');
			
			##########################BHIJAY###########################
			if(!empty($this->input->post('name')))
			{
			$arr['name']=$this->input->post('name');
			}
			else
			{
			 $arr['name']="";	
			}
			if(!empty($this->input->post('fname')))
			{
			$arr['fname']=$this->input->post('fname');
			}
			else
			{
			 $arr['fname']="";	
			}
			
			if(!empty($this->input->post('gender')))
			{
			$arr['gender']=$this->input->post('gender');
			}
			else
			{
			 $arr['gender']="";	
			}
			if(!empty($this->input->post('marital_status')))
			{
			$arr['marital_status']=$this->input->post('marital_status');
			}
			else
			{
			 $arr['marital_status']="";	
			}
			
			if(!empty($this->input->post('address1')))
			{
			$arr['address1']=$this->input->post('address1');
			}
			else
			{
			 $arr['address1']="";	
			}
			if(!empty($this->input->post('address2')))
			{
			$arr['address2']=$this->input->post('address2');
			}
			else
			{
			 $arr['address2']="";	
			}
			
		  if(!empty($this->input->post('dob')))
			{
						
			$dobfirstf=getdobf($this->input->post('dob'));  // Comes from helper
			
			
			$arr['dob']=$dobfirstf;
			}
			else
			{
			 $arr['dob']="";	
			}
			
			
			if(!empty($this->input->post('mobile')))
			{
			$arr['mobile']=$this->input->post('mobile');
			}
			else
			{
			 $arr['mobile']="";	
			}
			if(!empty($this->input->post('email')))
			{
			$arr['email']=$this->input->post('email');
			}
			else
			{
			 $arr['email']="";	
			}
			if(!empty($this->input->post('pan')))
			{
			$arr['pan']=$this->input->post('pan');
			}
			else
			{
			 $arr['pan']="";	
			}
			
			if(!empty($this->input->post('adhaar')))
			{
			$arr['adhaar']=$this->input->post('adhaar');
			}
			else
			{
			 $arr['adhaar']="";	
			}
			if(!empty($this->input->post('project')))
			{
			$arr['project']=$this->input->post('project');
			}
			else
			{
			 $arr['project']="";	
			}
			if(!empty($this->input->post('designation')))
			{
			$arr['designation']=$this->input->post('designation');
			}
			else
			{
			 $arr['designation']="";	
			}
			if(!empty($this->input->post('location')))
			{
			$arr['location']=$this->input->post('location');
			}
			else
			{
			 $arr['location']="";	
			}
			if(!empty($this->input->post('project_head')))
			{
			$arr['project_head']=$this->input->post('project_head');
			}
			else
			{
			 $arr['project_head']="";	
			}
			
			if(!empty($this->input->post('join_date')))
			{
			$join_datefirstf=getjoindatef($this->input->post('join_date'));  // comes from helper
			$arr['join_date']=$join_datefirstf;
			}
			else
			{
			 $arr['join_date']="";	
			}
			if(!empty($this->input->post('resignation_date')))
			{
			$regidatef=getreginedatef($this->input->post('resignation_date'));
			$arr['resignation_date']=$regidatef;
			}
			else
			{
			 $arr['resignation_date']="";	
			}
			if(!empty($this->input->post('bankname')))
			{
			$arr['bankname']=$this->input->post('bankname');
			}
			else
			{
			 $arr['bankname']="";	
			}
			if(!empty($this->input->post('account_number')))
			{
			$arr['account_number']=$this->input->post('account_number');
			}
			else
			{
			 $arr['account_number']="";	
			}
			if(!empty($this->input->post('ifsc')))
			{
			$arr['ifsc']=$this->input->post('ifsc');
			}
			else
			{
			 $arr['ifsc']="";	
			}
			
			if(!empty($this->input->post('branch')))
			{
			$arr['branch']=$this->input->post('branch');
			}
			else
			{
			 $arr['branch']="";	
			}
			if(!empty($this->input->post('esinumber')))
			{
			$arr['esinumber']=$this->input->post('esinumber');
			}
			else
			{
			 $arr['esinumber']="";	
			}
			
			if(!empty($this->input->post('uan')))
			{
			$arr['uan']=$this->input->post('uan');
			}
			else
			{
			 $arr['uan']="";	
			}
			if(!empty($this->input->post('pfacc_number')))
			{
			$arr['pfacc_number']=$this->input->post('pfacc_number');
			}
			else
			{
			 $arr['pfacc_number']="";	
			}
			if(!empty($this->input->post('insurance_policy')))
			{
			$arr['insurance_policy']=$this->input->post('insurance_policy');
			}
			else
			{
			 $arr['insurance_policy']="";	
			}
			if(!empty($this->input->post('nominee')))
			{
			$arr['nominee']=$this->input->post('nominee');
			}
			else
			{
			 $arr['nominee']="";	
			}
			if(!empty($this->input->post('account_holder_name')))
			{
			$arr['account_holder_name']=$this->input->post('account_holder_name');
			}
			else
			{
			 $arr['account_holder_name']="";	
			}
			if(!empty($this->input->post('basic')))
			{
			$arr['basic']=$this->input->post('basic');
			}
			else
			{
			 $arr['basic']="";	
			}
			if(!empty($this->input->post('hra')))
			{
			$arr['hra']=$this->input->post('hra');
			}
			else
			{
			 $arr['hra']="";	
			}
			if(!empty($this->input->post('medical')))
			{
			$arr['medical']=$this->input->post('medical');
			}
			else
			{
			 $arr['medical']="";	
			}
			if(!empty($this->input->post('conveyance')))
			{
			$arr['conveyance']=$this->input->post('conveyance');
			}
			else
			{
			 $arr['conveyance']="";	
			}
			if(!empty($this->input->post('special_allowance')))
			{
			$arr['special_allowance']=$this->input->post('special_allowance');
			}
			else
			{
			 $arr['special_allowance']="";	
			}
			if(!empty($this->input->post('gross_pm')))
			{
			$arr['gross_pm']=$this->input->post('gross_pm');
			}
			else
			{
			 $arr['gross_pm']="";	
			}
			if(!empty($this->input->post('employment_status')))
			{
			$arr['employment_status']=$this->input->post('employment_status');
			}
			else
			{
			 $arr['employment_status']="";	
			}
			$arr['created_on']=date("Y-m-d");
			
		     $flg=$this->employeemodel->insertData($arr,$id);
			
        if (!empty($flg)) 
        {
             if(!empty($id))
			  {
                $this->session->set_flashdata('successmessage', 'Employee Update successfully');
			  }
			  else
			  {
				$this->session->set_flashdata('successmessage', 'Employee Added successfully');  
			  }
				$redirect=site_url('add_femployee');
                redirect($redirect);
            
        } 
        else 
        {
            $this->session->set_flashdata('errormessage', 'Oops! Something went wrong');
			$this->session->flashdata('errormessage');
			$redirect=site_url('add_femployee');
            redirect($redirect);
        }

	    } //if close
		else
		{
			
			$data=array();
			 if (!empty($id))
				 {
                $id = base64_decode(urldecode($id));
                $data['sinemployee'] = $this->employeemodel->getEmployee($id);
               
                $name = "Edit Employee";
               // $data['name']=
                 }
            $name = "Add Employee";
			$this->layouts->set_title($getsitename . ' | ' . $name);
			$this->layouts->render('admin/add_employee', $data, 'admin');
			
		}
		
	} //function if close
	
    //=================== User info Contact start ===================================
	public function fcontactform()
	{
	   $this->load->model('front/userinfomodel','userinfomodel');
	   $this->load->helper('security');
	   $this->layouts->render('front/add_contact');
	}
	public function fcontactCreate($id=NULL)
	{
		$this->load->model('front/userinfomodel','userinfomodel');
	    if(!empty($this->input->post('u_to')))
		   {
		     $arr['u_to']=$this->input->post('u_to');
		   }
		   else
		   {
			 $arr['u_to']="";	
		   }
		   if(!empty($this->input->post('sub')))
		   {
		     $arr['sub']=$this->input->post('sub');
		   }
		   else
		   {
			 $arr['sub']="";	
		   }
		   if(!empty($this->input->post('des')))
		   {
		     $arr['des']=$this->input->post('des');
		   }
		   else
		   {
			 $arr['des']="";	
		   }
		    $flg=$this->userinfomodel->insertData($arr,$id);
			$redirect=site_url('front/fcontactform');
                redirect($redirect);
				$this->session->set_flashdata('successmessage', 'User Info Added successfully');
		
		
	}
	
	
	
	/*-----------------------Skolay code End Here -------------------------*/

   
   
}
/* End of file welcome.php */
/* Location: ./application/controllers/welcome.php */
