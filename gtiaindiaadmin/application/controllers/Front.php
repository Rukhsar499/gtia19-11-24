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
			//employee_authenticate();
			$data=array();      
			$getsitename = getsitename();
			$this->layouts->set_title($getsitename . '');
			//$this->layouts->render('front/home', $data);
			$this->layouts->render('front/add_femployee',$data);
		}
		
		 // For Insert
	public function femployeeCreate($id=NULL)
    {
	   $this->load->model('front/Employeefrontmodel');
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
			
		     $flg=$this->Employeefrontmodel->insertData($arr,$id);
			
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
	
	
	
	/*=========================employee details start ================================ */
		
		public function fempprofile()
		{
			employee_authenticate();
			$data=array();      
			$getsitename = getsitename();
			$this->layouts->set_title($getsitename . '');
			//$this->layouts->render('front/home', $data);
			$this->layouts->render('front/empfprofile',$data);
		}
		
	 /* ---------------- Images upload section Start ----------------------- */
	  
	  public function imagesinsert($id=NULL)
	  {
		  
		  $this->load->library('upload');
		  $this->load->library('image_lib');
		  $this->load->model('front/Imagesmodel','imagesmodel');
		  
		  $userdetailsID="";
		  $employee_ID="";
		  $portal_id="";
		  if(!empty($this->input->post('userdetailsID'))){
			  
			$userdetailsID=$this->input->post('userdetailsID');  
		  }
		  if(!empty($this->input->post('employee_ID'))){
			  
			$employee_ID=$this->input->post('employee_ID');  
		  }
		  if(!empty($this->input->post('portal_id'))){
			  
			$portal_id=$this->input->post('portal_id');  
		  }
		  
		###################################################ADD USER ######################################## 
            if(!empty($this->input->post('name')))
			{
			$arr['name']=$this->input->post('name');
			}
			else
			{
			// $arr['name']="";	
			}
			if(!empty($this->input->post('fname')))
			{
			$arr['fname']=$this->input->post('fname');
			}
			else
			{
			// $arr['fname']="";	
			}
			
			if(!empty($this->input->post('gender')))
			{
			$arr['gender']=$this->input->post('gender');
			}
			else
			{
			 //$arr['gender']="";	
			}
			if(!empty($this->input->post('marital_status')))
			{
			$arr['marital_status']=$this->input->post('marital_status');
			}
			else
			{
			// $arr['marital_status']="";	
			}
			
			if(!empty($this->input->post('address1')))
			{
			$arr['address1']=$this->input->post('address1');
			}
			else
			{
			// $arr['address1']="";	
			}
			if(!empty($this->input->post('address2')))
			{
			$arr['address2']=$this->input->post('address2');
			}
			else
			{
			// $arr['address2']="";	
			}
			
		  if(!empty($this->input->post('dob')))
			{
						
			$dobfirstf=getdobf($this->input->post('dob'));  // Comes from helper
			
			
			$arr['dob']=$dobfirstf;
			}
			else
			{
			 //$arr['dob']="";	
			}
			
			
			if(!empty($this->input->post('mobile')))
			{
			$arr['mobile']=$this->input->post('mobile');
			}
			else
			{
			 //$arr['mobile']="";	
			}
			if(!empty($this->input->post('email')))
			{
			$arr['email']=$this->input->post('email');
			}
			else
			{
			 //$arr['email']="";	
			}
			if(!empty($this->input->post('pan')))
			{
			$arr['pan']=$this->input->post('pan');
			}
			else
			{
			 //$arr['pan']="";	
			}
			
			if(!empty($this->input->post('adhaar')))
			{
			$arr['adhaar']=$this->input->post('adhaar');
			}
			else
			{
			// $arr['adhaar']="";	
			}
            if(!empty($this->input->post('bankname')))
			{
			$arr['bankname']=$this->input->post('bankname');
			}
			else
			{
			// $arr['bankname']="";	
			}
			if(!empty($this->input->post('account_number')))
			{
			$arr['account_number']=$this->input->post('account_number');
			}
			else
			{
			 //$arr['account_number']="";	
			}
			if(!empty($this->input->post('ifsc')))
			{
			$arr['ifsc']=$this->input->post('ifsc');
			}
			else
			{
			 //$arr['ifsc']="";	
			}
			
			if(!empty($this->input->post('branch')))
			{
			$arr['branch']=$this->input->post('branch');
			}
			else
			{
			// $arr['branch']="";	
			}
			if(!empty($this->input->post('esinumber')))
			{
			$arr['esinumber']=$this->input->post('esinumber');
			}
			else
			{
			 //$arr['esinumber']="";	
			}
			
			if(!empty($this->input->post('uan')))
			{
			$arr['uan']=$this->input->post('uan');
			}
			else
			{
			 //$arr['uan']="";	
			}
			if(!empty($this->input->post('pfacc_number')))
			{
			$arr['pfacc_number']=$this->input->post('pfacc_number');
			}
			else
			{
			 //$arr['pfacc_number']="";	
			}
			if(!empty($this->input->post('insurance_policy')))
			{
			$arr['insurance_policy']=$this->input->post('insurance_policy');
			}
			else
			{
			 //$arr['insurance_policy']="";	
			}
			if(!empty($this->input->post('nominee')))
			{
			$arr['nominee']=$this->input->post('nominee');
			}
			else
			{
			 //$arr['nominee']="";	
			}
			if(!empty($this->input->post('account_holder_name')))
			{
			$arr['account_holder_name']=$this->input->post('account_holder_name');
			}
			else
			{
			// $arr['account_holder_name']="";	
			}
			if($this->input->post('checked_by_user')==1) {
            if(!empty($arr)){
			
			$this->load->model('front/Employeefrontmodel');	
			//$arr['checked_by_user']="1";	
			$flgemp=$this->Employeefrontmodel->insertData($arr,$employee_ID);	
			
			}
				
				
				
				
						
		  
		#################################################UPDATE USER #########################################
		if(!empty($_FILES['upload_document']['name']))
                {
                    $config['upload_path'] = './assets/upload_document';
                    $config['allowed_types'] = 'gif|jpg|png|jpeg';
                    $randname = round(microtime(true) * 1000);
                    $config['file_name'] = time().'_'.$_FILES['upload_document']['name'];
                    $this->upload->initialize($config);
                    if ($this->upload->do_upload('upload_document')) 
                    {
                        $data = $this->upload->data();
                        $signedcontract = $data['file_name'];
                        $config1['image_library'] = 'gd2';
                        $config1['source_image'] = './assets/upload_document/' . $signedcontract;
                        $this->image_lib->clear();
                        $this->image_lib->initialize($config1);
                        $this->image_lib->resize();
                    }
					else{
					
					     $this->session->set_flashdata('errormessage', 'Uploaded Profile Image must be jpg,png or gif format');
	                     redirect('empfprofile');
					   }
                }
				else{
				
				        $signedcontract=$this->input->post('backup_upload_document');
				
				     }
					 
				if(!empty($_FILES['cheque_cancel']['name']))
                {
                    $config['upload_path'] = './assets/upload_document';
                    $config['allowed_types'] = 'pdf';
                    $randname = round(microtime(true) * 1000);
                    $config['file_name'] = time().'_'.$_FILES['cheque_cancel']['name'];
                    $this->upload->initialize($config);
                    if ($this->upload->do_upload('cheque_cancel')) 
                    {
                        $chequedata = $this->upload->data();
                        $cheque_cancel = $chequedata['file_name'];
                        $config1['image_library'] = 'gd2';
                        $config1['source_image'] = './assets/upload_document/' . $cheque_cancel;
                        $this->image_lib->clear();
                        $this->image_lib->initialize($config1);
                        $this->image_lib->resize();
                    }
					else{
					
					     $this->session->set_flashdata('errormessage', 'Upload Cheque Cancel must be pdf');
	                     redirect('empfprofile');
					   }
                }
				else{
				
				        $cheque_cancel=$this->input->post('backup_cheque_cancel');
				
				     }
				if(!empty($_FILES['cheque_pan']['name']))
                {
                    $config['upload_path'] = './assets/upload_document';
                    $config['allowed_types'] = 'pdf';
                    $randname = round(microtime(true) * 1000);
                    $config['file_name'] = time().'_'.$_FILES['cheque_pan']['name'];
                    $this->upload->initialize($config);
                    if ($this->upload->do_upload('cheque_pan')) 
                    {
                        $pandata = $this->upload->data();
                        $cheque_pan = $pandata['file_name'];
                        $config1['image_library'] = 'gd2';
                        $config1['source_image'] = './assets/upload_document/' . $cheque_pan;
                        $this->image_lib->clear();
                        $this->image_lib->initialize($config1);
                        $this->image_lib->resize();
                    }
					else{
					
					     $this->session->set_flashdata('errormessage', 'Uploaded Scanned PAN Card must be pdf');
	                     redirect('empfprofile');
					   }
                }
				else{
				
				        $cheque_pan=$this->input->post('backup_cheque_pan');
				
				     } 	  	    
	 
	           if(!empty($_FILES['address_proof']['name']))
                {
                    $config['upload_path'] = './assets/upload_document';
                    $config['allowed_types'] = 'pdf';
                    $randname = round(microtime(true) * 1000);
                    $config['file_name'] = time().'_'.$_FILES['address_proof']['name'];
                    $this->upload->initialize($config);
                    if ($this->upload->do_upload('address_proof')) 
                    {
                        $addressdata = $this->upload->data();
                        $address_proof = $addressdata['file_name'];
                        $config1['image_library'] = 'gd2';
                        $config1['source_image'] = './assets/upload_document/' . $address_proof;
                        $this->image_lib->clear();
                        $this->image_lib->initialize($config1);
                        $this->image_lib->resize();
                    }
					else{
					
					     $this->session->set_flashdata('errormessage', 'Uploaded Scanned ID Proof must be pdf');
	                     redirect('empfprofile');
					   }
                }
				else{
				
				        $address_proof=$this->input->post('backup_address_proof');
				
				     }
					 
					 
				if(!empty($_FILES['signature']['name']))
                    {
                    $config['upload_path'] = './assets/upload_document';
                    $config['allowed_types'] = 'docx|doc|pdf';
                    $randname = round(microtime(true) * 1000);
                    $config['file_name'] = time().'_'.$_FILES['signature']['name'];
                    $this->upload->initialize($config);
                    if ($this->upload->do_upload('signature')) 
                    {
                        $signaturedata = $this->upload->data();
                        $signature = $signaturedata['file_name'];
                        $config1['image_library'] = 'gd2';
                        $config1['source_image'] = './assets/upload_document/' . $signature;
                        //$config1['new_image'] = './assets/upload_document/thumb/' . $signature;
                        $config1['create_thumb'] = FALSE;
                        $config1['maintain_ratio'] = FALSE;
                        $config1['width'] = 150;
                        $config1['height'] = 60;
                        $this->image_lib->clear();
                        $this->image_lib->initialize($config1);
                        $this->image_lib->resize();
                    }
					else{
					
					     $this->session->set_flashdata('errormessage', 'Uploaded cv must be docx,doc or pdf format ');
	                     redirect('empfprofile');
					   }
					
                }
				else{
				
				   $signature=$this->input->post('backup_signature');
				}
				/*if(empty($signedcontract)||empty($cheque_cancel)||empty($signature)){
				
				$this->session->set_flashdata('errormessage', 'You will must  Upload  your Profile Image,Cancelled Cheque,cv');
	                     redirect('empfprofile');
				
				}*/
				$scannedarr['upload_document']=$signedcontract;
				$scannedarr['cheque_cancel']=$cheque_cancel;
				$scannedarr['cheque_pan']=$cheque_pan;
				$scannedarr['address_proof']=$address_proof;
				$scannedarr['signature']=$signature;
				$scannedarr['employee_ID']=$employee_ID;
				$scannedarr['portal_id']=$portal_id;
				$scannedarr['created_on']=date('Y-m-d');
	
	        #####################check  By BITHIN##########################
			
			if(!empty($scannedarr['upload_document']) ||!empty($scannedarr['cheque_cancel']) || !empty($scannedarr['cheque_pan']) || !empty($scannedarr['address_proof'])|| !empty($scannedarr['signature']))
			{	
				$flg=$this->imagesmodel->checkuniqueid($employee_ID);
				
				if(empty($flg)){
				
			$flgm=$this->imagesmodel->insertscannedimage($scannedarr);
			
			 if(!empty($flgm)){
			 
			 $this->session->set_flashdata('successmessage', 'You are successfully uploaded your document');
			 redirect('empfprofile');
			 
			 }
			
		
				
				}
				
				if(!empty($flg)){
				
				$flgm=$this->imagesmodel->updatescannedimage($scannedarr,$userdetailsID);
				
			
			 if(!empty($flgm)){
			 
			 $this->session->set_flashdata('successmessage', 'You are successfully uploaded your document');
			 
			 
			 }
            redirect('empfprofile');
				
				
	 
	   
   }
   
   }
   if(!empty($flgemp)){
	   
	$this->session->set_flashdata('successmessage', 'You are successfully update your document'); 
    redirect('empfprofile');	
   }
	}
   else{
	   
	 $this->session->set_flashdata('errormessage', 'please check term and condition');
	  redirect('empfprofile');  
	   
   }
				
	  }
	 
	 
	 // images name show in form start
	 
	 public function editimages()
	 {
		 employee_authenticate();
		 $data=array();    
		 $this->load->model('front/Imagesmodel','imagesmodel');
		 //$data['imginemp'] = $this->imagesmodel->getimginemp($id,$empid);
		 $data['imginemp'] = $this->imagesmodel->getimginemp(2,2);
		 echo "<pre>";
		 print_r($data);
		 echo "</pre>";
		 die;
		   
		 $getsitename = getsitename();
		 $this->layouts->set_title($getsitename . '');
		 $this->layouts->render('front/empfprofile',$data);	
		 
	 }
	 
	  
	 
	 /* ---------------- Images upload section End ------------------ */
	
    //=================== User info Contact start ===================================
	public function fcontactform()
	{
		employee_authenticate();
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
