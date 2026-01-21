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
		  
		 
		if($new_password==$confirm_password){
		
        $flg=$this->Frontmodel->empupdatepass($employee_ID,$confirm_password);

        if(!empty($flg))
	     {
	          $this->session->set_flashdata('successmessage', 'You are successfully Update Your Password');	
	          redirect('empchangepassword');	
	     }		
			
		}

        if($new_password!=$confirm_password)
		 {	

            $this->session->set_flashdata('errormessage', 'Please check your confirmpassword');	
	          redirect('empchangepassword');		 

		 }	 		
		  
		  
	   }
      if(empty($flgm))
		 {	

            $this->session->set_flashdata('errormessage', 'Please check your password');	
	          redirect('empchangepassword');		 

		 }	 		  
		
	}
	
	
	
	public function getuserdetailsapi(){
	   	
	$this->load->model('front/Frontmodel');	
	 $this->load->model('front/Imagesmodel','imagesmodel');
	$dataapi=array();
	$portal_id="";
	$password="";
	$fcm_token="";
	$portal_id=$this->input->post('emp_id');
    $password=$this->input->post('emp_password');
	$fcm_token=$this->input->post('fcm_token');
	//echo json_encode($this->input->post());
	//die;
	$result = $this->Frontmodel->authenticate($portal_id,$password);
	//echo pr($result);
	if (count($result) > 0) {
            $row = $result[0];
            $get_did = $row->employee_ID;

            if(!empty($get_did))
            {
              if($row->employment_status == '1')
              {
				 ##########################################UPDATE FCM TOKEN ###########################
				$T=$this->Frontmodel->empupdatefcmToken($portal_id,$fcm_token);
				
				$rowm=$this->imagesmodel->getempuserimagedetails($get_did);
				$downloadimage="";
				if(!empty($rowm))
				{	
				 
				 if(!empty($rowm->upload_document))
				 {
					 
					 $downloadimage=$rowm->upload_document;
				 }
                 else{
					 
					$downloadimage='download.jpg'; 
				 }
				 
				}

                ###################################################UPDATE EMP TOKEN END #################				 
				 $dataapi['status']="true"; 
				 $dataapi['msg']="user fetched successfully";
                $dataapi['result'] = array(
                'emp_id' => $row->employee_ID,
                'emp_name' => $row->name,
                'emp_email' => $row->email,
                'emp_mobile' => $row->mobile,
				'emp_depertment' => $row->designation,
				'emp_image' => "http://rtnsemployeesolutions.in/rtnsbihar/assets/upload_document/".$downloadimage
				
                 );
		
	          }
			  else{
				  
				  $dataapi['status']="false"; 
				  $dataapi['msg']="user not exists";
				  $dataapi['result'] = array(
                'emp_id' => "",
                'emp_name' => "",
                'emp_email' => "",
                'emp_mobile' => "",
				'emp_depertment' => "",
				'emp_image' => ""
				
                 );
			  }
            }
			else{
				
				$dataapi['status']="false"; 
				  $dataapi['msg']="user not exists";
				  $dataapi['result'] = array(
                'emp_id' => "",
                'emp_name' => "",
                'emp_email' => "",
                'emp_mobile' => "",
				'emp_depertment' => "",
				'emp_image' => ""
				
                 );
				  
			  }
	         
	   }
	   else{
		   
		          $dataapi['status']="false"; 
				  $dataapi['msg']="user not exists";
				  $dataapi['result'] = array(
                'emp_id' => "",
                'emp_name' => "",
                'emp_email' => "",
                'emp_mobile' => "",
				'emp_depertment' => "",
				'emp_image' => ""
				
                 );
				  
			  }
	  echo $datavalue=json_encode($dataapi);
	      // echo pr(json_decode($datavalue,TRUE));
			//die;
	}
	
	#############################################################EMPATTENDENCE API#################################
	
	
	public function insertempattendenceapi(){
	  $attendanceapi=array(); 	
	$this->load->model('front/Frontmodel');	
	$dataapi=array();
	$user_id="";
	$lat="";
	$long="";
	$address="";
	$fcm_token="";
	$datetime="";
	$user_id=$this->input->post('user_id');
	$lat=$this->input->post('lat');
	$long=$this->input->post('long');
	$address=$this->input->post('address');
	$datetime=$this->input->post('datetime');
	$fcm_token=$this->input->post('fcm_token');
	if($user_id=="")
	{
		         $attendanceapi['status']="false"; 
				 $attendanceapi['msg']="Opps valid employee id not exists"; 
				 echo $datavalue=json_encode($attendanceapi);
		
	}
    else if($lat=="")
    {
		         $attendanceapi['status']="false"; 
				 $attendanceapi['msg']="Opps latitude is not exists"; 
				 echo $datavalue=json_encode($attendanceapi);
		
	}
    else if($long=="")
    {
		
		         $attendanceapi['status']="false"; 
				 $attendanceapi['msg']="Opps lognitude is not exists"; 
				 echo $datavalue=json_encode($attendanceapi);
		
	}
    else if($address=="")
	{
		         $attendanceapi['status']="false"; 
				 $attendanceapi['msg']="Opps address is not exists"; 
				 echo $datavalue=json_encode($attendanceapi);
	}
	else if($datetime=="")
    {
		            $attendanceapi['status']="false"; 
				   $attendanceapi['msg']="Opps Date time is not exists"; 
				   echo $datavalue=json_encode($attendanceapi);
		
	}
    else if($fcm_token=="")
    {
		           $attendanceapi['status']="false"; 
				   $attendanceapi['msg']="Opps Fcm token is not exists"; 
				   echo $datavalue=json_encode($attendanceapi);
		
	}		
	else{
	$empdetails=sinempinfo($user_id);
	$dataempattendence=array();
	$dataworkassing=array();
	 $datedata=explode(" ",$datetime);
	$dataempattendence['employee_ID']=$user_id;
	$dataempattendence['latitude']=$lat;
	$dataempattendence['lognitude']=$long;
	$dataempattendence['address']=$address;
	$dataempattendence['arrival_date']=$datedata[0];
	$dataempattendence['arrival_time']=$datedata[1];
	$dataempattendence['logindate']=$datetime;
	$dataempattendence['project_id']=$empdetails->project_id;
	$dataempattendence['manager_id']=$empdetails->manager_id;
	$dataempattendence['name']=$empdetails->name;
	$dataempattendence['project']=$empdetails->project;
	$dataempattendence['project_head']=$empdetails->project_head;
	$dataworkassing['user_id']=$user_id;
	$dataworkassing['latitude']=$lat;
	$dataworkassing['lognitude']=$long;
	$dataworkassing['address']=$address;
	$dataworkassing['workassing']=$datetime;
	$uniqueattendence=$this->Frontmodel->getempattendence($user_id,$datedata[0]);
	if(empty($uniqueattendence))
	{	
	$T=$this->Frontmodel->empattendenceInsert($dataempattendence);
	$A=$this->Frontmodel->empworkattendenceInsert($dataworkassing);
	 if($T){
		 
		 ###################### UPDATE  CURRENT LAT AND LONG ################################
		 $GM=$this->Frontmodel->updatecurrentlatitude($user_id,$datedata[0],$lat,$long);
		 ###################### UPDATE  CURRENT LAT AND LONG END################################
		 $S=$this->Frontmodel->empupdatefcmTokenbyID($user_id,$fcm_token);
		         $attendanceapi['status']="true"; 
				 $attendanceapi['msg']="user inserted successfully";
                 $attendanceapi['result'] = array(
                'emp_id' => $user_id,
                'login_time' => $datetime,
                'logout_time' => ""
				
                 );				 
				 echo $datavalue=json_encode($attendanceapi);
		 
	 }
	}
	else{
		
		$attendanceapi['status']="false"; 
				   $attendanceapi['msg']="Opps You have given your attendence"; 
				   echo $datavalue=json_encode($attendanceapi);
		
	}
	}
	}
	public function emplogoutapi(){
		
		
		 $emplogoutapi=array(); 	
	$this->load->model('front/Frontmodel');	
	$this->load->model('front/Jobassignedmodel','Jobassignedmodel');
	$dataapi=array();
	
	$user_id="";
	$datetime="";
	$lat="";
	$long="";
	$address="";
	$departure_latitude="";
	$departure_lognitude="";
	$departure_address="";
	$user_id=$this->input->post('user_id');
	$datetime=$this->input->post('datetime');
	$lat=$this->input->post('lat');
	$long=$this->input->post('long');
	$address=$this->input->post('address');
	if($user_id=="")
	{
		         $emplogoutapi['status']="false"; 
				 $emplogoutapi['msg']="Opps valid employee id not exists"; 
				 echo $datavalue=json_encode($emplogoutapi);
		
	}
	else if($lat=="")
    {
		         $emplogoutapi['status']="false"; 
				 $emplogoutapi['msg']="Opps latitude is not exists"; 
				 echo $datavalue=json_encode($emplogoutapi);
		
	}
    else if($long=="")
    {
		
		         $emplogoutapi['status']="false"; 
				 $emplogoutapi['msg']="Opps lognitude is not exists"; 
				 echo $datavalue=json_encode($emplogoutapi);
		
	}
    else if($address=="")
	{
		         $emplogoutapi['status']="false"; 
				 $emplogoutapi['msg']="Opps address is not exists"; 
				 echo $datavalue=json_encode($emplogoutapi);
	}
	else if($datetime=="")
    {
		            $emplogoutapi['status']="false"; 
				   $emplogoutapi['msg']="Opps Date time is not exists"; 
				   echo $datavalue=json_encode($emplogoutapi);
		
	}
	else{
	$outdata=explode(" ",$datetime);
	$dataemplog['departure_date']=$outdata[0];
	$dataemplog['departure_time']=$outdata[1];
	$dataemplog['logoutdate']=$datetime;
	$dataemplog['departure_latitude']=$lat;
	$dataemplog['departure_lognitude']=$long;
	$dataemplog['departure_address']=$address;
echo $Z=$this->Frontmodel->getempdepartureaddress($outdata[0],$user_id);
	if(empty($Z))
	{	
	$M=$this->Frontmodel->updatelogoutempattendence($dataemplog,$outdata[0],$user_id);

    if(!empty($M)){
		############################UPDATE  LAST  DISTANCE ####################################
		
		$resultset=$this->Frontmodel->getemplatlongdetails($outdata[0],$user_id);
		
		  if(!empty($resultset))
		  {
			$lat1="";
					 $lon1="";
					 $lat2="";
					 $lon2="";
					 $distanceB="";
					 $total_distance="";
					 $lat1=$resultset->latitude;
					 $lon1=$resultset->lognitude;
					 $lat2=$resultset->current_latitude;
					 $lon2=$resultset->current_lognitude;
					 $total_distance=$resultset->total_distance;
					 $distance = getDistanceBetweenPoints($lat1,$lon1,$lat2,$lon2);    //  Notice Helper
					 //$this->Jobassignedmodel->updatejobdistance($job_id,$user_id,$distance);
					 $distanceB=$total_distance+$distance;
					$distanceB=number_format(round((float)$distanceB,2),2);
					$GU=$this->Jobassignedmodel->updatelastempdistance($user_id,$distanceB,$distance);  
			  
		  }	  
		
		########################### UPDATE LAST  DISTANCE END #################################
		$emplogoutapi['status']="true"; 
				 $emplogoutapi['msg']="user  successfully logout";
                 $emplogoutapi['result'] = array(
                'emp_id' => $user_id,
                'logout_time' => $datetime
                
				
                 );				 
				 echo $datavalue=json_encode($emplogoutapi);
		
		
	}
   if(empty($M)){
		
		$emplogoutapi['status']="false"; 
				 $emplogoutapi['msg']="Opps you do not give your attendance";
                 $emplogoutapi['result'] = array(
                'emp_id' => "",
                'logout_time' => ""
                
				
                 );				 
				 echo $datavalue=json_encode($emplogoutapi);
		
	      }	
		
	   }
	   if(!empty($Z)){
		   
		 $emplogoutapi['status']="false"; 
				 $emplogoutapi['msg']="Opps you do not logout twice";
                 $emplogoutapi['result'] = array(
                'emp_id' => "",
                'logout_time' => ""
                
				
                 );				 
				 echo $datavalue=json_encode($emplogoutapi);  
	   }
	   
	} 
	
	}

     public function sendpushmessage(){
		 
		 
		 
		define( 'FIREBASE_API_KEY', 'AAAA8G3tM6g:APA91bHQnJiQU6LdPLKp_ciadOg6CI__2u7wHJOT4fUG-hrn2DQ2LvwAv_ggkZOW_cuHspxQUfF83ZdZPNQUUF8qFxrqxKRw5baweu6TNzCxXzxEkkut3np8PdiDcJVoS061Gn8exYTu' ); 
		 $message = array
        (
				'message' 	=> 'here is a message. message',
				'title'		=> 'This is a title. title',
				'subtitle'	=> 'This is a subtitle. subtitle',
				'tickerText'	=> 'Ticker text here...Ticker text here...Ticker text here',
				'vibrate'	=> 1,
				'sound'		=> 1,
				'largeIcon'	=> 'large_icon',
				'smallIcon'	=> 'small_icon'
        );
		 
		 $to='eVGLrDHgYFs:APA91bH8jYYjU71yoNlM_c6AuldNvq-EaSa3bfz4GoA1m3LF5LkHiakzeseTVQ8drNI2CsnIXRHbzy7sBlUeFs_8SwXa7jHB4yCmI3SScSpTckXWYBvdqLI9zuUHUVx9cArSiTvwPDew';
		 $fields = array(
            'to' => $to,
            'data' => $message,
        );
		
		$url = 'https://fcm.googleapis.com/fcm/send';
 
        $headers = array(
            'Authorization: key=' . FIREBASE_API_KEY,
            'Content-Type: application/json'
        );
		
		$ch = curl_init();
 
        // Set the url, number of POST vars, POST data
        curl_setopt($ch, CURLOPT_URL, $url);
 
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
 
        // Disabling SSL Certificate support temporarly
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
 
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($fields));
 
        // Execute post
        $result = curl_exec($ch);
        if ($result === FALSE) {
            die('Curl failed: ' . curl_error($ch));
        }
 
        // Close connection
        curl_close($ch);
 
        echo $result;
	 }	
	############################################################# END EMPATTENDENCE API#################################
	
	############################################################# Field work schedulelist #################################
	
	   public  function  fieldworkschedulelistbyempdate(){
		   $this->load->model('front/Frontmodel');	
		   $employee_ID="";
		   $schedule_date="";
		   $arrival_date="";
		    $arrival_date=date('Y-m-d');
			$user_id="";
			$user_id=$this->input->post('user_id');
		   $uniqueattendence=$this->Frontmodel->getempattendence($user_id,$arrival_date);
		   if(!empty($uniqueattendence))
		   {   
		   $employee_ID=$this->input->post('user_id');
		   $schedule_date=$this->input->post('schedule_date');
		   
		   $this->load->model('front/Workschedulemodel');
		   $this->load->model('admin/Fieldworkschedulemanagermodel','Fieldworkschedulemanager');
		   
		  $res= $this->Fieldworkschedulemanager->getfieldworksdetailBYempiddate($employee_ID,$schedule_date);
		  $productdistributedlist=$this->Workschedulemodel->getproductdistributionbyempid($employee_ID);
		  
		  if(!empty($res)){
			  
			  foreach ($res as $row){
				  
				 $dataschedule[]=array("job_id"=>$row->workscheduleunique_ID,"type"=>$row->workschedule_status,"customer_name"=>$row->customer_name,"location"=>$row->location,"work_assing"=>$row->work_assing,"call_log_date"=>$row->call_log_date);
				 
				  
			  }
			  
			  if(!empty($productdistributedlist)){
			  
			  foreach ($productdistributedlist as $row){
				  
				 $product_list[]=array("model_name"=>$row->model_name,"product_name"=>$row->product_name,"serial_no"=>$row->assigned_sn_number,"assinged_quantity"=>"1");
				 
				  
			  }
			  
			     /*$array['status']='true';
			$array['msg']='WOrk schedule list.';
			$array["result"]=$dataschedule;
			$array["product_list"]=$product_list;*/
			  
			  
			  }
			  
			  if(empty($productdistributedlist)){
				  
				  //$product_list["msg"]="Sorry!no product found.please try again later";
				 // $product_list["result"]=array("model_name"=>"","product_name"=>"","serial_no"=>"","assinged_quantity"=>" ");
				    $product_list=array();
			  }
			  
			  $total_quantities=$this->Workschedulemodel->gettotalsparesquanties($employee_ID);
			  $used_quantities=$this->Workschedulemodel->getusedsparesquanties($employee_ID);
			  
			 $array['status']='true';
			$array['msg']='WOrk schedule list.';
			$array["result"]=$dataschedule;
			$array["product_list"]=$product_list;
			$array['total_quantities']=array('total_quantities'=>$total_quantities,'used_quantities'=>$used_quantities);
			  
		  }
		  
		  if(empty($res)){
			  
			 $array["status"] = "false";        
	    	$array["msg"] = "Sorry!no work schedule found.please try again later"; 
		  }
		   
		   echo json_encode($array);
		   
		 }
		 else{
			 
			 $array["status"] = "false";        
	    	 $array["msg"] = "Oops Please give attendance first"; 
			 echo json_encode($array);
		 }
     		   
	   }
	   
	   public function changemobileapi(){
		   
		   $datamobile=array();
		   $employee_ID="";
		   $id="";
		   $mobile="";
		   $employee_ID=$this->input->post('user_id');
		   $mobile=$this->input->post('mobile');
		   $this->load->model('admin/Mobilepasswordmodel','Mobilepasswordmodel');
		   
		   $datamobile['employee_ID']=$employee_ID;
		   $datamobile['mobile']=$mobile;
		   $datamobile['password']="";
		   $datamobile['old_password']="";
		   $datamobile['change_date']=date('Y-m-d');
		   if(empty($mobile))
		   {
			  $array["status"] = "false";        
	    	  $array["msg"] = "mobile is empty"; 
			  echo json_encode($array);
		   }
		   else{
		   $flg=$this->Mobilepasswordmodel->insertData($datamobile,$id);
		   if(!empty($flg))
		   {
			   
			   //$changeData[] = array('user_id'=>$employee_ID,'mobile'=>$mobile,"change_date"=>date('Y-m-d'));
			   
			   
			   
			   $array['status']='true';
			   $array['msg']='Waiting for admin Approval';
			   $array['result']=array('user_id'=>$employee_ID,'mobile'=>$mobile,"change_date"=>date('Y-m-d'));
			//$array['result'] = $changeData;
		   } 
           if(empty($flg)){
			   
			   $array["status"] = "false";        
	    	$array["msg"] = "Sorry!.please try again later";
		   }  		   
		   echo json_encode($array);
		   
		   }
	   }
	   
	   public function changepasswordapi(){
		   
		   $datamobile=array();
		   $employee_ID="";
		   $id="";
		   $password="";
		   $employee_ID=$this->input->post('user_id');
		   $password=$this->input->post('password');
		   $old_password=$this->input->post('old_password');
		   $this->load->model('admin/Mobilepasswordmodel','Mobilepasswordmodel');
		   
		   $datamobile['employee_ID']=$employee_ID;
		   $datamobile['mobile']="";
		   $datamobile['password']=$password;
		   $datamobile['old_password']=$old_password;
		   $datamobile['change_date']=date('Y-m-d');
		   if(empty($password))
		   {
			  $array["status"] = "false";        
	    	  $array["msg"] = "password is empty"; 
			  echo json_encode($array);
		   }
		   else if(empty($old_password))
		   {
			  $array["status"] = "false";        
	    	  $array["msg"] = "old password is empty"; 
			  echo json_encode($array); 
			   
		   }
           else{		   
		   $flg=$this->Mobilepasswordmodel->insertData($datamobile,$id);
		   if(!empty($flg))
		   {
			   
			   //$changeData[] = array('user_id'=>$employee_ID,'password'=>$password,"old_password"=>$old_password,"change_date"=>date('Y-m-d'));
			   
			   $array['status']='true';
			$array['msg']='Waiting for admin Approval';
			$array['result'] = array('user_id'=>$employee_ID,'password'=>$password,"old_password"=>$old_password,"change_date"=>date('Y-m-d'));
		   } 
           if(empty($flg)){
			   
			   $array["status"] = "false";        
	    	$array["msg"] = "Sorry!.please try again later";
		   }  		   
		   echo json_encode($array);
		   } 
	   }
	   
	   public function imageuploadapi(){
		   
		   
		  $this->load->library('upload');
		  $this->load->library('image_lib');
		  $this->load->model('front/Imagesmodel','imagesmodel');
		  
		  $userdetailsID="";
		  $employee_ID="";
		  $portal_id="";
		  if(!empty($this->input->post('user_id'))){
			  
			$userdetailsID=$this->input->post('user_id');  
		  }
		  if(!empty($this->input->post('user_id'))){
			  
			$employee_ID=$this->input->post('user_id');  
		  }
		  $scannedarr=array();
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
						$scannedarr['upload_document']=$signedcontract;
						$scannedarr['employee_ID']=$employee_ID;
						 $flg=$this->imagesmodel->checkuniqueid($employee_ID);
						//echo $employee_ID;
						//pr($scannedarr);
						//die;
				
				if(empty($flg)){
				
			$flgm=$this->imagesmodel->insertscannedimage($scannedarr);
			
			 if(!empty($flgm)){
				 
				 $row=$this->imagesmodel->getempuserimagedetails($employee_ID);
				 
				 if(!empty($row->upload_document))
				 {
					 
					 $downloadimage=$row->upload_document;
				 }
                 else{
					 
					$downloadimage='download.jpg'; 
				 }				 
			 
			 $dataapi['status']="true"; 
				 $dataapi['msg']="Image inserted successfully";
                $dataapi['result'] = array(
                'emp_id' => $row->employee_ID,
                'emp_name' => $row->name,
                'emp_email' => $row->email,
                'emp_mobile' => $row->mobile,
				'emp_depertment' => $row->designation,
				'emp_image' => "http://rtnsemployeesolutions.in/rtnsbihar/assets/upload_document/".$downloadimage
				
                 );
			 
			 }
			
		      echo json_encode($dataapi);
				
				}
				
				if(!empty($flg)){
				$userdetailsID=$this->input->post('user_id');
				$flgm=$this->imagesmodel->updatescannedimagebyapi($scannedarr,$userdetailsID);
				
			
			 if(!empty($flgm)){
			 
			 $row=$this->imagesmodel->getempuserimagedetails($employee_ID);
				 
				 if(!empty($row->upload_document))
				 {
					 
					 $downloadimage=$row->upload_document;
				 }
                 else{
					 
					$downloadimage='download.jpg'; 
				 }				 
			 
			 $dataapi['status']="true"; 
				 $dataapi['msg']="Image updated successfully";
                $dataapi['result'] = array(
                'emp_id' => $row->employee_ID,
                'emp_name' => $row->name,
                'emp_email' => $row->email,
                'emp_mobile' => $row->mobile,
				'emp_depertment' => $row->designation,
				'emp_image' => "http://rtnsemployeesolutions.in/rtnsbihar/assets/upload_document/".$downloadimage
				
                 );
			 
			 
			 }
            
				
				echo json_encode($dataapi);
	 
	   
             }
                    }
					else{
					
					     $dataapi['status']="false"; 
				  $dataapi['msg']="Image must be gif|jpg|png|jpeg";
				  $dataapi['result'] = array(
                'emp_id' => "",
                'emp_name' => "",
                'emp_email' => "",
                'emp_mobile' => "",
				'emp_depertment' => "",
				'emp_image' => ""
				
                 );
				 
				 echo json_encode($dataapi);
					   }
                }

                else{
				
				  $dataapi['status']="false"; 
				  $dataapi['msg']="please upload your image";
				  $dataapi['result'] = array(
                'emp_id' => "",
                'emp_name' => "",
                'emp_email' => "",
                'emp_mobile' => "",
				'emp_depertment' => "",
				'emp_image' => ""
				
                 );
				echo json_encode($dataapi);
				}				
		   
	   }
	   
	   public  function  jobassignedstaus(){
		  $this->load->model('front/Jobassignedmodel','Jobassignedmodel'); 
		  $this->load->model('admin/Fieldworkschedulemanagermodel','Fieldworkschedulemanager'); 
		 $empjobassing=array(); 
         $jobassingdetails=array();		 
		   
	$user_id="";
	$job_start_time="";
	$lat="";
	$long="";
	$address="";
	$job_id="";
	$job_latitude="";
	$job_lognitude="";
	$job_address="";
	$user_id=$this->input->post('user_id');
	$job_start_time=$this->input->post('datetime');
	$lat=$this->input->post('lat');
	$long=$this->input->post('long');
	$address=$this->input->post('address');
	$job_id=$this->input->post('job_id');
	if($user_id=="")
	{
		         $empjobassing['status']="false"; 
				 $empjobassing['msg']="Opps valid employee id not exists"; 
				 echo $datavalue=json_encode($empjobassing);
		
	}
	else if($job_id=="")
	{
		         $empjobassing['status']="false"; 
				 $empjobassing['msg']="Opps  job id not exists"; 
				 echo $datavalue=json_encode($empjobassing);
		
	}
	else if($lat=="")
    {
		         $empjobassing['status']="false"; 
				 $empjobassing['msg']="Opps latitude is not exists"; 
				 echo $datavalue=json_encode($empjobassing);
		
	}
    else if($long=="")
    {
		
		         $empjobassing['status']="false"; 
				 $empjobassing['msg']="Opps lognitude is not exists"; 
				 echo $datavalue=json_encode($empjobassing);
		
	}
    else if($address=="")
	{
		         $empjobassing['status']="false"; 
				 $empjobassing['msg']="Opps address is not exists"; 
				 echo $datavalue=json_encode($empjobassing);
	}
	else if($job_start_time=="")
    {
		            $empjobassing['status']="false"; 
				   $empjobassing['msg']="Opps Date time is not exists"; 
				   echo $datavalue=json_encode($empjobassing);
		
	}
	else{
		$project_id=getprojectIDbyempid($user_id);  //emp_info helper
		$manager_id=getmanagerIDbyempid($user_id);
		$jobassingdetails['job_id']=$job_id;
		$jobassingdetails['employee_ID']=$user_id;
		$jobassingdetails['job_latitude']=$lat;
		$jobassingdetails['job_lognitude']=$long;
		$jobassingdetails['job_address']=$address;
		$jobassingdetails['job_start_time']=$job_start_time;
		$jobassingdetails['project_id']=$project_id;
		$jobassingdetails['manager_id']=$manager_id;
		$outdata=explode(" ",$job_start_time);
	    $schedule_date=$outdata[0];
		$jobassingdetails['job_start_date']=$outdata[0];
		$jobassingdetails['job_start_time_assing']=$outdata[1];
		$flgm=$this->Jobassignedmodel->updateworkstatusstart($job_id,$schedule_date,$user_id);
		
		$flg=$this->Jobassignedmodel->insertjob($jobassingdetails);
		if(!empty($flg)){
			
		$res= $this->Fieldworkschedulemanager->getfieldworksdetailBYempiddate($user_id,$schedule_date);
        if(!empty($res)){
			  
			  foreach ($res as $row){
				  
				 $dataschedule[]=array("job_id"=>$row->workscheduleunique_ID,"type"=>$row->workschedule_status,"customer_name"=>$row->customer_name,"location"=>$row->location,"work_assing"=>$row->work_assing,"call_log_date"=>$row->call_log_date);
				 
				  
			  } 
		}			  
			
			$array['status']='true';
			$array['msg']='Job accepted successfully';
			$array['result'] = $dataschedule;      //array('job_id'=>$job_id,'user_id'=>$user_id,'lat'=>$lat,"long"=>$long,"address"=>$address,"job_start_time"=>$job_start_time);
			
			echo json_encode($array);
			
		}
		if(empty($flg)){
			
			$array["status"] = "false";        
	    	$array["msg"] = "Sorry!.please try again later";
			$array['result']=array("job_id"=>"","type"=>"","customer_name"=>"","location"=>"","work_assing"=>"","call_log_date"=>"");
			echo json_encode($array);
			
		}
		
		
		
	      }
		   
		   
	  
		   
     }
	 
	      public  function  jobassignedstausend(){
		   
		  $this->load->model('front/Jobassignedmodel','Jobassignedmodel');
		  $this->load->model('admin/Fieldworkschedulemanagermodel','Fieldworkschedulemanager');
		  $this->load->model('front/Workschedulemodel');
		  $empjobassing=array();
		  $jobassingdetailsend=array();
		  $user_id="";
	      $job_end_time="";
		  $job_id="";
		  $serial_no="";
		  $comments="";
		  $work_status="";
		  $user_id=$this->input->post('user_id');
	      $job_end_time=$this->input->post('datetime');
		  $job_id=$this->input->post('job_id');
		  $serial_no=$this->input->post('serial_no');
		  $comments=$this->input->post('comments');
		  $work_status=$this->input->post('work_status');
		  if($user_id=="")
	      {
		         $empjobassing['status']="false"; 
				 $empjobassing['msg']="Opps valid employee id not exists"; 
				 echo $datavalue=json_encode($empjobassing);
		
	      }
			else if($job_id=="")
			{
						 $empjobassing['status']="false"; 
						 $empjobassing['msg']="Opps  job id not exists"; 
						 echo $datavalue=json_encode($empjobassing);
				
			}
			else if($job_end_time=="")
              {
		            $empjobassing['status']="false"; 
				   $empjobassing['msg']="Opps Date time is not exists"; 
				   echo $datavalue=json_encode($empjobassing);
		
	         }
			 else if($comments=="")
              {
		            $empjobassing['status']="false"; 
				   $empjobassing['msg']="Opps remark is not exists"; 
				   echo $datavalue=json_encode($empjobassing);
		
	         }
			 else{
				 
				   $project_id=getprojectIDbyempid($user_id);
				   $manager_id=getmanagerIDbyempid($user_id);
				   $outdata=explode(" ",$job_end_time);
	               $schedule_date=$outdata[0];
		           $jobassingdetailsend['job_end_date']=$outdata[0];
		           $jobassingdetailsend['job_end_time_assing']=$outdata[1];
				   $jobassingdetailsend['job_id']=$job_id;
				   $jobassingdetailsend['employee_ID']=$user_id;
				   $jobassingdetailsend['serial_no']=$serial_no;
				   $jobassingdetailsend['job_end_time']=$job_end_time;
				   $jobassingdetailsend['comments']=$comments;
				   $jobassingdetailsend['work_status']=$work_status;
				   $jobassingdetailsend['project_id']=$project_id;
				   $jobassingdetailsend['manager_id']=$manager_id;
				   $flgm=$this->Jobassignedmodel->updateworkstatusend($job_id,$schedule_date,$user_id,$work_status);
		
		           $flg=$this->Jobassignedmodel->updatejob($jobassingdetailsend,$job_id);
				   
				   if(!empty($flg)){
					   
				####################################UPDATE SPARES ######################################
				
				  if(!empty($serial_no))
				  {
					  
					 $this->Workschedulemodel->updatesparesquantitybyandroid($user_id,$serial_no); 
					  
				  }	  

                ######################################UPDATE SPARES END	##################################			
					   
				###################################### JOB LAT  JOB LONG ##########################
				
				$remp=$this->Jobassignedmodel->getjoblatlong($job_id,$user_id);
                $semp=$this->Jobassignedmodel->getemplatlong($user_id);
				if(!empty($remp) && !empty($semp))
				{
					
					$lat1="";
					 $lon1="";
					 $lat2="";
					 $lon2="";
					 $total_distance="";
					 $lat1=$semp->current_latitude;
					 $lon1=$semp->current_lognitude;
					 $lat2=$remp->job_latitude;
					 $lon2=$remp->job_lognitude;
					 $total_distance=$semp->total_distance;
					 $distance = getDistanceBetweenPoints($lat1,$lon1,$lat2,$lon2);    //  Notice Helper
					 $this->Jobassignedmodel->updatejobdistance($job_id,$user_id,$distance);
					 $distanceB=$total_distance+$distance;
					 $distanceB=number_format(round((float)$distanceB,2),2);
					 $this->Jobassignedmodel->updateempdistance($user_id,$distanceB,$lat2,$lon2);
				}	
                ###################################### JOB LAT  JOB LONG END ##########################					
			
		$res= $this->Fieldworkschedulemanager->getfieldworksdetailBYempiddate($user_id,$schedule_date);
        if(!empty($res)){
			  
			  foreach ($res as $row){
				  
				 $dataschedule[]=array("job_id"=>$row->workscheduleunique_ID,"type"=>$row->workschedule_status,"customer_name"=>$row->customer_name,"location"=>$row->location,"work_assing"=>$row->work_assing,"call_log_date"=>$row->call_log_date);
				 
				  
			  } 
		}

         $productdistributedlist=$this->Workschedulemodel->getproductdistributionbyempid($user_id);
         if(!empty($productdistributedlist)){
			  
			  foreach ($productdistributedlist as $row){
				  
				 $product_list[]=array("model_name"=>$row->model_name,"product_name"=>$row->product_name,"serial_no"=>$row->assigned_sn_number,"assinged_quantity"=>"1");
				 
				  
			  }
			  
			     /*$array['status']='true';
			$array['msg']='WOrk schedule list.';
			$array["result"]=$dataschedule;
			$array["product_list"]=$product_list;*/
			  
			  
			  }
			  
			  if(empty($productdistributedlist)){
				  
				  //$product_list["msg"]="Sorry!no product found.please try again later";
				 // $product_list["result"]=array("model_name"=>"","product_name"=>"","serial_no"=>"","assinged_quantity"=>" ");
				    $product_list=array();
			  }
			  
			  $total_quantities=$this->Workschedulemodel->gettotalsparesquanties($user_id);
			  $used_quantities=$this->Workschedulemodel->getusedsparesquanties($user_id);		 
			
			$array['status']='true';
			$array['msg']='Job ended successfully';
			$array['result'] = $dataschedule;      //array('job_id'=>$job_id,'user_id'=>$user_id,'lat'=>$lat,"long"=>$long,"address"=>$address,"job_start_time"=>$job_start_time);
			$array["product_list"]=$product_list;
			$array['total_quantities']=array('total_quantities'=>$total_quantities,'used_quantities'=>$used_quantities);
			echo json_encode($array);
			
		}
		if(empty($flg)){
			$product_list=array();
			$array["status"] = "false";        
	    	$array["msg"] = "Sorry!.please try again later";
			$array['result']=array("job_id"=>"","type"=>"","customer_name"=>"","location"=>"","work_assing"=>"","call_log_date"=>"");
			$array["product_list"]=$product_list;
			$array['total_quantities']=array('total_quantities'=>'','used_quantities'=>'');
			echo json_encode($array);
			
		}
				 
	 }

   }		  
}	