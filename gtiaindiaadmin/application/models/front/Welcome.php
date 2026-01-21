<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Welcome extends CI_Controller {

	/**
	 * Index Page for this controller.
	 *
	 * Maps to the following URL
	 * 		http://example.com/index.php/welcome
	 *	- or -
	 * 		http://example.com/index.php/welcome/index
	 *	- or -
	 * Since this controller is set as the default controller in
	 * config/routes.php, it's displayed at http://example.com/
	 *
	 * So any other public methods not prefixed with an underscore will
	 * map to /index.php/welcome/<method_name>
	 * @see https://codeigniter.com/user_guide/general/urls.html
	 */
	 
	 public function __construct() {
        parent::__construct();
        //siteoffon();
		$this->load->helper('captcha');
        //session_start();
       
    }
	public function index()
	{
		    $data=array();      
			$getsitename = getsitename();
			$this->layouts->set_title($getsitename . '');
			//$this->layouts->render('front/home', $data);
			$this->layouts->render('front/home',$data);
	}
	public function userlogin()
	{
		if(empty($this->input->post()))
		{
			
			$this->captcha_setting();
		}
		
		
		
	}
	public function userlogincheck()
	{
		$this->load->model('front/Frontmodel');
		if(!empty($this->input->post()))
		{
			
			$inputCaptcha = $this->input->post('captcha');
            $sessCaptcha = $this->session->userdata('captchaCode');
             if($inputCaptcha === $sessCaptcha){
                 $portal_id = $this->input->post('portal_id');
                 $password = $this->input->post('password');
                 $result = $this->Frontmodel->authenticate($portal_id,$password);
                 $sess_array = array();

        if (count($result) > 0) {
            $row = $result[0];
            $get_did = $row->employee_ID;

            if(!empty($get_did))
            {
              if($row->employment_status == '1')
              {
                $sess_array = array(
                'employee_ID' => $row->employee_ID,
                'name' => $row->name,
                'email' => $row->email,
                'portal_id' => $row->portal_id,
				'project_id' => $row->project_id,
				'manager_id' => $row->manager_id,
				'project' => $row->project,
				'project_head' => $row->project_head,
                'is_user_logged_in' => true
            );
            $data=array();
            $this->session->set_userdata('user_logged_in', $sess_array);
            //$this->session->set_userdata('image', $row->user_image);
            $this->session->set_flashdata('successmessage', 'You are successfully logged in');	
            redirect('welcome/employee_attendance');			
            }else{
				$this->session->set_flashdata('errormessage', 'Please Check your login credential.');
               redirect('welcome/userlogin');
            }
		}
		else{
				$this->session->set_flashdata('errormessage', 'Please Check your login credential.');
               redirect('welcome/userlogin');
            }
		
		
	}
	else{
				$this->session->set_flashdata('errormessage', 'Please Check your login credential.');
               redirect('welcome/userlogin');
        }
	}
	else{
				$this->session->set_flashdata('errormessage', 'Captcha code was not match, please try again.');
               redirect('welcome/userlogin');
            }
	}
	}	
	public function captcha_setting()
	{
		$data=array();
		$values = array(
		'word' => '',
		'word_length' => 5,
		'img_path' => './images/',
		'img_url' => base_url() .'images/',
		'font_path' => base_url() . 'system/fonts/texb.ttf',
		'img_width' => '150',
		'img_height' => 50,
		'expiration' => 3600
		);
		$captcha=create_captcha($values);
		
		
		$data['captchaimage'] = $captcha['image'];
		//$_SESSION['captchaWord'] = $data['word'];
		$this->session->unset_userdata('captchaCode');
        $this->session->set_userdata('captchaCode',$captcha['word']);

		// image will store in "$data['image']" index and its send on view page
		//$this->load->view('captcha_view', $data);
		
		$getsitename = getsitename();
        $this->layouts->set_title($getsitename . '');
        $this->layouts->render('front/userlogin', $data);
	}
	public function captcha_refresh()
	{
		$values = array(
		'word' => '',
		'word_length' => 5,
		'img_path' => './images/',
		'img_url' => base_url() .'images/',
		'font_path' => base_url() . 'system/fonts/texb.ttf',
		'img_width' => '150',
		'img_height' => 50,
		'expiration' => 3600
		);
		
		
		$captcha=create_captcha($values);
		
		$data=array();
		$data['captchaimage'] = $captcha['image'];
		//$_SESSION['captchaWord'] = $data['word'];
		$this->session->unset_userdata('captchaCode');
        $this->session->set_userdata('captchaCode',$captcha['word']);
		echo $data['captchaimage'];

    }
	public function user_logout() {
        $this->session->sess_destroy();
        $this->session->set_flashdata('successmessage', 'Successfully Log Out');
        redirect(base_url());

    }
	public function employee_attendance(){
		employee_authenticate();
		    $data=array();      
			$getsitename = getsitename();
			$this->layouts->set_title($getsitename . '');
			//$this->layouts->render('front/home', $data);
			$this->layouts->render('front/employee_attendance',$data);
		
		
	}
	
	public function empattendence(){
	$this->load->model('front/Frontmodel');	
	$data=array();
	if($this->input->post('mode')=='arrivalentry')
   {
		 $data['portal_id']=$this->input->post('portal_id');
		 $data['employee_ID']=$this->input->post('employee_ID');
		 $data['name']=$this->input->post('name');
		 $data['arrival_time']=$this->input->post('arrival_time');
		 $data['departure_time']=$this->input->post('departure_time');
		 $data['client_ip_address']=$this->input->post('client_ip_address');
		 $data['project']=$this->session->userdata['user_logged_in']['project'];
		 $data['project_head']=$this->session->userdata['user_logged_in']['project_head'];
		 $data['project_id']=$this->session->userdata['user_logged_in']['project_id'];
		 $data['manager_id']=$this->session->userdata['user_logged_in']['manager_id'];
		 $data['arrival_date']=date('Y-m-d');
         $data['created_on']=date('Y-m-d');
		 
		$lastID=$this->Frontmodel->empattendenceInsert($data);
	if(!empty($lastID))
	{
	$this->session->set_flashdata('successmessage', 'You are successfully attended');	
	redirect('welcome/employee_attendance');	
	}	 
 
   }
   if(!empty($this->input->post('employeeattend_ID')) && $this->input->post('mode')=='departureentry')
   {
	    $empstatus=$this->Frontmodel->empattendenceStatus($this->input->post('employeeattend_ID'));
		 if($empstatus->attendence_status!=1)
		 {	 
         $data['portal_id']=$this->input->post('portal_id');
		 $data['employee_ID']=$this->input->post('employee_ID');
		 $data['employeeattend_ID']=$this->input->post('employeeattend_ID');
		 $data['name']=$this->input->post('name');
		 $data['departure_time']=$this->input->post('departure_time');
		 $data['client_ip_address']=$this->input->post('client_ip_address');
		 $data['attendence_status']='1';
		 $data['departure_date']=date('Y-m-d');	
         $lastID=$this->Frontmodel->empattendenceUpdate($data,$this->input->post('employeeattend_ID'));	

         if(!empty($lastID))
	     {
	          $this->session->set_flashdata('successmessage', 'You are successfully departure');	
	          redirect('welcome/employee_attendance');	
	     }
         }
         if($empstatus->attendence_status==1)
		 {	

            $this->session->set_flashdata('errormessage', 'You do not attempt twice');	
	          redirect('welcome/employee_attendance');		 

		 }	 
	   
   }   
	
	}
	
	public function empchangepassword(){
		
		
		 employee_authenticate();
		    $data=array();      
			$getsitename = getsitename();
			$this->layouts->set_title($getsitename . '');
			//$this->layouts->render('front/home', $data);
			$this->layouts->render('front/changepassword',$data);
		
		
	}
	
	public function checkpassword(){
		
		
	
    $password="";	
	$employee_ID="";
	$password=$this->input->post('vald');
    $employee_ID=$this->input->post('employee_ID');	
	
    $this->load->model('front/Frontmodel');

  echo $flg=$this->Frontmodel->empcheckpass($employee_ID,$password);	
		
		
	}
	
	public function changeconfirmpassword(){
	$this->load->model('front/Frontmodel');
	
	$employee_ID="";
	$password="";
	$new_password="";
	$confirm_password="";
      $employee_ID=$this->input->post('employee_ID');
	  $password=$this->input->post('password');
      $new_password=$this->input->post('new_password');
      $confirm_password=$this->input->post('confirm_password');
       $flgm=$this->Frontmodel->empcheckpass($employee_ID,$password); 
     
      if(!empty($flgm)){
		  
		  echo $confirm_password;
		  die;
		if($new_password==$confirm_password){
		
        $flg=$this->Frontmodel->empupdatepass($employee_ID,$confirm_password);

        if(!empty($flg))
	     {
	          $this->session->set_flashdata('successmessage', 'You are successfully Update Your Password');	
	          redirect('empchangepassword');	
	     }		
			
		}

        else
		 {	

            $this->session->set_flashdata('errormessage', 'Please check your password');	
	          redirect('empchangepassword');		 

		 }	 		
		  
		  
	   }
       else
		 {	

            $this->session->set_flashdata('errormessage', 'Please check your bal');	
	          redirect('empchangepassword');		 

		 }	 		  
		
	}
}
