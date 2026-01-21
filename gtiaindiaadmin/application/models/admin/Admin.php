 <?php
 
if (!defined('BASEPATH'))  exit('No direct script access allowed');
  
class Admin extends CI_Controller {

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
        $this->load->helper('url', 'form');
        $this->load->library('form_validation');
		
		
        //$this->load->model('admin/productmodel', 'product');
	
    }

    public function index() {
	
	  
        //cookie_authenticate();
        $admin_uid = $this->session->userdata('admin_uid');
        $data['pagetype']="Log In";
       
        if (!empty($admin_uid)) {
            redirect($this->config->item('base_url') . 'admin/dashboard.html');
        }
        $getsitename = getsitename();
        $this->layouts->set_title($getsitename . ' | Log in');
        $this->layouts->render('admin/login', $data, 'admin_login');
    }

    public function forgetpass() {
        
        $admin_uid = $this->session->userdata('admin_uid');

        if (!empty($admin_uid)) {
            redirect($this->config->item('base_url') . 'admin/dashboard.html');
        }

        $getsitename = getsitename();
        $this->layouts->set_title($getsitename . ' | Forget Password');
        $this->layouts->render('admin/forgetpass', array(), 'admin_login');
    }

    public function dashboard() {
        //admin_authenticate();
        $data['pagetype'] = "Dashboard";
        $getsitename = getsitename();
        $this->layouts->set_title($getsitename . ' | Dashboard');
        $this->layouts->render('admin/home', $data, 'admin');
        
    }

    public function userview($id) {
        $this->load->model('admin/usersmodel');
        $id = base64_decode(urldecode($id));
        $data['usersdet'] = $this->usersmodel->get($id);
         $data['products'] = $this->usersmodel->getUserProduct($id);
        
        $getsitename = getsitename();
        $this->layouts->set_title($getsitename . ' | Users');

        $this->layouts->render('admin/userview', $data, 'admin');
    }

    public function checklogin() {
        $email = $this->input->post('email');
        $password = $this->input->post('password');
        $checkon = $this->input->post('checkon');
        admin_login($email, $password);
    }

    public function checkemail() {
        $email = $this->input->post('email');
        $this->load->model('admin/authmodel');
        $emailchk = $this->authmodel->emailcheck($email);
        if (empty($emailchk)) {
            $this->session->set_flashdata('errormessage', 'Invalid email entered');
        } else {
            $this->session->set_flashdata('successmessage', 'An activation link has been sent to your Email');
        }
        $redirect = $this->config->item('base_url') . 'admin/forget-password.html';
        redirect($redirect);
    }

    public function newpass($activationcode) {
        $data['pagetype'] = "New Password";
        $data['activationcode'] = $activationcode;
        //$this->load->view('admin/newpass',$data);

        $getsitename = getsitename();
        $this->layouts->set_title($getsitename . ' | New Password');
        $this->layouts->render('admin/newpass', $data, 'admin_login');
    }

    public function updatepass() {
        $newpass = $this->input->post('password');
        $confpass = $this->input->post('confirm_password');
        $activationcode = $this->input->post('activationcode');
        if ($newpass != $confpass) {
            $this->session->set_flashdata('errormessage', 'Password and confirm Password not matches');
            $redirect = $this->config->item('base_url') . 'admin/new-password.html/' . $activationcode;
            redirect($redirect);
        } else {
            $this->load->model('admin/authmodel');
            $chk = $this->authmodel->passwdupd($newpass, $activationcode);
            if (!empty($chk)) {
                $this->session->set_flashdata('successmessage', 'Password updated successfully');
                $redirect = $this->config->item('base_url') . 'admin';
                redirect($redirect);
            } else {
                $this->session->set_flashdata('errormessage', 'Wrong activation code');
                $redirect = $this->config->item('base_url') . 'admin/new-password.html/' . $activationcode;
                redirect($redirect);
            }
        }
    }

    public function profile() {
        //$data['pagetype']="Profile";
        //$this->load->view('admin/admin-profile',$data);

        $getsitename = getsitename();
        $this->layouts->set_title($getsitename . ' | Profile');
        $this->layouts->render('admin/admin-profile', array(), 'admin');
    }

    public function profupdate() {

        
        if($this->session->userdata('admin_type') == 'manager')
        {
            $this->load->model('admin/Projectmanagermodel');

            $name = $this->input->post('name');
            $id = $this->input->post('id');

            $mobile = $this->input->post('mobile');
            //$alt_mobile = $this->input->post('alt_mobile');
            $address = $this->input->post('address');
            
            $data['name'] = $name;
            $data['mobile'] = $mobile;
            //$data['alt_mobile'] = $alt_mobile;
            $data['address'] = $address;
            if (!empty($_FILES['profile_pic']['name'])) {
                $profile_pic = json_encode($_FILES);
                $profilepic=json_decode($profile_pic);
			
			$this->load->library('upload');
			
			$filename=$profilepic->profile_pic->name;
					
			$imarr=explode(".",$filename);
					
			$ext=end($imarr);
			
			$_FILES['profile_pic']['name']=$profilepic->profile_pic->name;
			$_FILES['profile_pic']['type']=$profilepic->profile_pic->type;
			$_FILES['profile_pic']['tmp_name']=$profilepic->profile_pic->tmp_name;
			$_FILES['profile_pic']['error']=$profilepic->profile_pic->error;
			$_FILES['profile_pic']['size']=$profilepic->profile_pic->size;
			
			$config = array(
				'file_name' => str_replace(".","",microtime(true)).".".$ext,
				'allowed_types' => 'gif|png|jpg|jpeg',
				'upload_path' => APPPATH.'../assets/uploads',
				'max_size' => 2000
			);
			
			$this->upload->initialize($config);
			
			if (!$this->upload->do_upload('profile_pic'))
			{
				$errormsg=$this->upload->display_errors();
				$arr=array('error'=>1,'success'=>'','errormsg'=>strip_tags($errormsg));
				return json_encode($arr);
			}
			else
			{
				$image_data = $this->upload->data();
				$upName=$image_data['file_name'];
				$viewdet['status']=1;
			
				$config = array(
					'source_image' => $image_data['full_path'],
					'new_image' => APPPATH.'../assets/uploads/thumbs',
					'maintain_ration' => true,
					'width' => 200,
					'height' => 150
				);
			
				$this->load->library('image_lib', $config);
				$this->image_lib->resize();
				
				$imagename=$image_data['file_name'];
				
				$data['image'] = $imagename;
				
				$adminimage=get_from_session('image');
				
				@unlink(APPPATH.'../assets/uploads/'.$adminimage);
				@unlink(APPPATH.'../assets/uploads/thumbs/'.$adminimage);
			}

            } 
            $f = $this->Projectmanagermodel->managerupdate($data,$id);
            if (!$f) {
               
                $this->session->set_flashdata('errormessage', 'Ops !! something went wrong ');
            }else {

                            $sql="select * from project_managers where manager_id=".$id;
                            $query=$this->db->query($sql);
                            $adminrow=$query->row();

                            $userarr=(array)$adminrow;
                            $js_userarray=json_encode($userarr);
                            $this->session->set_userdata('admin_uid',$id);
                            $this->session->set_userdata('admin_detail',$js_userarray);
                            $this->session->set_userdata('admin_type','manager');

                $this->session->set_flashdata('successmessage', 'Profile updated successfully');
            }
        }
        else
        {
           $this->load->model('admin/adminsmodel');
            $fname = $this->input->post('fname');
            $lname = $this->input->post('lname');
            $username = $this->input->post('username');
            $email = $this->input->post('email');
            if (!empty($_FILES['profile_pic']['name'])) {
                $profile_pic = json_encode($_FILES);
            } else {
                $profile_pic = "";
            }
            $returnval = $this->adminsmodel->updateadmin($fname, $lname, $email, $profile_pic, $username);
            $returnval = (array) json_decode($returnval);
            if ($returnval['error'] == 1) {
                $errormsg = $returnval['errormsg'];
                $this->session->set_flashdata('errormessage', $errormsg);
            }
            if ($returnval['success'] == 1) {
                $this->session->set_flashdata('successmessage', 'Profile updated successfully');
            }
        }
        $redirect=site_url('admin/profile');
        redirect($redirect);
    }

    public function logout() {
        admin_logout();
    }

    public function siteoffline() {
        $this->load->view('admin/websitedown');
    }

    public function sitesettings() {
        //$data['pagetype']="Site Settings";
        $this->load->model('admin/sitesettingsmodel');
        $data['sitesettings'] = $this->sitesettingsmodel->loadsitesettings();
        //$this->load->view('admin/sitesettings',$data);


        $getsitename = getsitename();
        $this->layouts->set_title($getsitename . ' |Site Settings');
        $this->layouts->render('admin/sitesettings', $data, 'admin');
    }

    public function siteupdate() {
        $this->load->model('admin/sitesettingsmodel');
        $flg = $this->sitesettingsmodel->updsitesettings();
        if (!empty($flg)) {
            $this->session->set_flashdata('successmessage', 'Settings updated successfully');
        } else {
            $this->session->set_flashdata('errormessage', 'Oops! Something went wrong. Please try again');
        }
        $redirect = $this->config->item('base_url') . 'admin/sitesettings.html';
        redirect($redirect);
    }

    public function changePassword() {
        admin_authenticate();

        $this->load->helper('form', 'url');

        $admin_id = $this->session->userdata('admin_uid');
        $this->load->model('admin/authmodel');

        $details = $this->authmodel->checkAdmin($admin_id);

        $data = array();
        if ($details) {
            $data['details'] = $details;
        }

        if (!empty($_POST)) {
            $newpass = $this->input->post('password');
            $confpass = $this->input->post('passconf');

            $oldpassword = $this->input->post('oldpassword');
            $oldpass_actual = $this->input->post('oldpass_actual');

            $res = sha1($oldpassword . ":tcrmember");

            if($this->session->userdata('admin_type') == 'manager')
            {
                $res = sha1($oldpassword.":project");
            }

            if (empty($newpass) || empty($confpass) || empty($oldpassword)) {

                $this->session->set_flashdata('errormessage', 'Old password ,New Password and confirm Password are required');
                $redirect=site_url('admin/change-password');
                redirect($redirect);
            } else if ($oldpass_actual != $res) {


                $this->session->set_flashdata('errormessage', 'Old password is not macth');
                $redirect=site_url('admin/change-password');
                redirect($redirect);
            } else if ($newpass != $confpass) {
                $this->session->set_flashdata('errormessage', 'New Password and confirm Password not matches');
                $redirect=site_url('admin/change-password');
                redirect($redirect);
            } else {

                if($this->session->userdata('admin_type') == 'manager')
                {

                $this->load->model('admin/Projectmanagermodel');
                $data = array();
                $id = $this->input->post('id');
                $data['password'] = $newpass;

                $f = $this->Projectmanagermodel->managerupdate($data,$id);
                if (!$f) {
                   
                    $this->session->set_flashdata('errormessage', 'Ops !! something went wrong ');
                }else {

                                $sql="select * from project_managers where manager_id=".$id;
                                $query=$this->db->query($sql);
                                $adminrow=$query->row();

                                $userarr=(array)$adminrow;
                                $js_userarray=json_encode($userarr);
                                $this->session->set_userdata('admin_uid',$id);
                                $this->session->set_userdata('admin_detail',$js_userarray);
                                $this->session->set_userdata('admin_type','manager');

                    $this->session->set_flashdata('successmessage', 'Password Changed successfully');
                    $redirect=site_url('admin/change-password');
                    redirect($redirect);
                }

                }else{
                $this->load->model('admin/authmodel');
                $uid = $this->session->userdata('admin_uid');
                $chk = $this->authmodel->changePwd($newpass, $uid);
                if (!empty($chk)) {
                    $this->session->set_flashdata('successmessage', 'Password updated successfully');
                    $redirect=site_url('admin/change-password');
                    redirect($redirect);
                } else {
                    $this->session->set_flashdata('errormessage', '');
                    $redirect=site_url('admin/change-password');
                    redirect($redirect);
                }
              }
            }
        } else {
            $this->layouts->set_title(getsitename() . ' | Change Password');
            $this->layouts->render('admin/change-password', $data, 'admin');
        }
    }

    
public function activemembers() {
        $this->load->model('admin/usersmodel');
        $usersdet = $this->usersmodel->loadusersactive();
        $data['usersdet'] = $usersdet;
         /*active user count*/
        $activeuser = $this->usersmodel->activeusercount();
        $data['activeuser'] = $activeuser;
        
        /*active*/
        /*inactive user count*/
        $inactiveuser = $this->usersmodel->inactiveusercount();
        $data['inactiveuser'] = $inactiveuser;
        //echo $data['inactiveuser'];die;
        /*inactive user*/
        $getsitename = getsitename();
        $this->layouts->set_title($getsitename . ' | Users');
        $this->layouts->render('admin/userslist', $data, 'admin');
    }
      public function inactivemembers() {
        $this->load->model('admin/usersmodel');
        $usersdet = $this->usersmodel->loadusersinactive();
        $data['usersdet'] = $usersdet;
         /*active user count*/
        $activeuser = $this->usersmodel->activeusercount();
        $data['activeuser'] = $activeuser;
        
        /*active*/
        /*inactive user count*/
        $inactiveuser = $this->usersmodel->inactiveusercount();
        $data['inactiveuser'] = $inactiveuser;
        //echo $data['inactiveuser'];die;
        /*inactive user*/
        $getsitename = getsitename();
        $this->layouts->set_title($getsitename . ' | Users');
        $this->layouts->render('admin/userslist', $data, 'admin');
    }
     public function members() {
        $this->load->model('admin/usersmodel');
        $usersdet = $this->usersmodel->loadusers();
        $data['usersdet'] = $usersdet;
         /*active user count*/
        $activeuser = $this->usersmodel->activeusercount();
        $data['activeuser'] = $activeuser;
        
        /*active*/
        /*inactive user count*/
        $inactiveuser = $this->usersmodel->inactiveusercount();
        $data['inactiveuser'] = $inactiveuser;
        //echo $data['inactiveuser'];die;
        /*inactive user*/
        $getsitename = getsitename();
        $this->layouts->set_title($getsitename . ' | Users');
        $this->layouts->render('admin/userslist', $data, 'admin');
    }

   
    /*menu management start*/
    public function addMenu()
    {
                admin_authenticate();
         $this->load->model('admin/Sitesettingsmodel','ss');
        if($this->input->post())
        {
            $name = $this->input->post('m_name');
            $url = $this->input->post('m_url');
            $icon = $this->input->post('m_icon');
            $active = $this->input->post('m_active');
            $group = $this->input->post('m_group');
            $pid = $this->input->post('m_pid');
            $sub = $this->input->post('m_submenu');
			
			############################################BITHIN##################
			
			/*echo "<pre>";
			print_r($this->input->post());
			echo "</pre>";
			die;*/
			##############################################END BITHIN###############

            $menu_arr = array(
                'icon' => $icon,
                'url'  =>$url,
                'label'=>$name,
                'active'=>$active,
                'status' => '1'
                );
            $flg = $this->ss->addmenu($menu_arr,$group,$pid,$sub);
            if (!empty($flg)) {
                $this->session->set_flashdata('successmessage', 'Menu added successfully');
            } else {
                $this->session->set_flashdata('errormessage', 'Oops! something went wrong. Please try again');
            }
            $redirect=site_url('admin/menu-manager');
            redirect($redirect);
        }
        $data = array();
       
        $data['menues'] =$this->ss->getallmenu();
        $getsitename = getsitename();
        $this->layouts->set_title($getsitename . ' |Site Settings');
        $this->layouts->render('admin/addmenu', $data, 'admin');
    }

    public function listMenu()
    {
                admin_authenticate();
 
        $this->load->model('admin/Sitesettingsmodel','ss');
        $data['menues'] =get_menu_from_setting('admin_sidebar');

        $getsitename = getsitename();
        $this->layouts->set_title($getsitename . ' |Site Settings');
        $this->layouts->render('admin/menulist', $data, 'admin');

    }

    public function editmenu($id,$sub='')
    {
		
		
        admin_authenticate();
        $this->load->model('admin/Sitesettingsmodel','ss');

        if($this->input->post())
        {
            $name = $this->input->post('m_name');
            $url = $this->input->post('m_url');
            $icon = $this->input->post('m_icon');
            $active = $this->input->post('m_active');
            $pid = $this->input->post('m_pid');
            $status = $this->input->post('m_status');
            $id = $this->input->post('id');
            $sub = $this->input->post('m_sub');
			
			############################################BITHIN##################
			/*echo "<pre>";
			print_r($this->input->post());
			echo "</pre>";
			die;*/
			
			
			##############################################END BITHIN###############

            $menu_arr = array(
                'icon' => $icon,
                'url'  =>$url,
                'label'=>$name,
                'active'=>$active,
                'status' =>$status
                );

            $flag = $this->ss->updatemenuitem($id,$menu_arr,$pid,$sub);
            if (!empty($flag)) {
                $this->session->set_flashdata('successmessage', 'Menu updated successfully');
            } else {
                $this->session->set_flashdata('errormessage', 'Oops! something went wrong. Please try again');
            }
            $redirect=site_url('admin/menu-manager');
            redirect($redirect);
        }
        $id = base64_decode(urldecode($id));
		 
        
        $menu = $this->ss->getmenuitem($id);
		/*echo "<pre>";
		print_r($menu);
		echo "</pre>";
		exit;*/
       
        if(!empty($sub))
        {
            $sub = urldecode($sub);
            $data['menu'] = $menu->submenu->$sub;
			
			
			
        }
        else
        {
           $data['menu'] = $menu; 
		   
		   
        }
        $data['id'] = $id;
        $data['sub'] = $sub;
		//$data['m_sub_bal'] = array($menu->submenu);
        $getsitename = getsitename();
		//$data['menues'] =get_menu_from_setting('admin_sidebar');
        $this->layouts->set_title($getsitename . ' |Site Settings');
        $this->layouts->render('admin/editmenu', $data, 'admin');
    }

    public function menustatus($id,$sub='')
    {
                admin_authenticate();
        $id = base64_decode(urldecode($id));
        $m =get_menu_from_setting('admin_sidebar');
        $menu = &$m;
        if(!empty($menu))
        {
             $c = $menu->$id;
            
           if(!empty($sub))
           {  
            $sub = urldecode($sub);

           

            if($c->submenu->$sub->status == 0)
            {
                $s = 1;
            }
            else
            {
                $s = 0;
            }

           $c->submenu->$sub->status = $s;
          }
          else
          {
           if($c->status == 0)
            {
                $s = 1;
            }
            else
            {
                $s = 0;
            }

           $c->status = $s;
           if(!empty($c->submenu))
           {
            foreach ($c->submenu as $key => $smenu) {
                $c->submenu->$key->status = $s;
            }
           } 
          } 
        }

            $flag = $this->ss->updatemenuitem($id,$c);
            if (!empty($flag)) {
                $this->session->set_flashdata('successmessage', 'Status changed successfully');
            } else {
                $this->session->set_flashdata('errormessage', 'Oops! something went wrong. Please try again');
            }
            $redirect=site_url('admin/menu-manager');
            redirect($redirect);

    }

    public function deletemenu($id,$sub='')
    {
                admin_authenticate();
        $id = base64_decode(urldecode($id));
        $m =get_menu_from_setting('admin_sidebar');
        $newmenu = array();
        $menu = &$m;
        if(!empty($menu))
        {
            foreach ($menu as $key => $value) {
              if(!empty($sub))
              {
                unset($menu->$id->submenu->$sub);
               $submenucount = count((array)$menu->$id->submenu);
                
                if($submenucount <= 0)
                {
                    
                    unset($menu->$id->submenu);
                }
              }
              else
              {
               if($key != $id)
               { 
                 unset($menu->$id);
               }
              }
             } 
        }


            $flag = $this->ss->updatemenu($menu,'admin_sidebar');
            if (!empty($flag)) {
                $this->session->set_flashdata('successmessage', 'Menu deleted successfully');
            } else {
                $this->session->set_flashdata('errormessage', 'Oops! something went wrong. Please try again');
            }
            $redirect=site_url('admin/menu-manager');
            redirect($redirect);
    }
    /*menu management end*/
    
	
	/*---------------------Project code start hare by Skolay---------------------------
	  ----------------Employee Section Start-------------------
	  --------Form section show this code---------- */
	  
	  //for get city by state code
	  
	  public function getcitybystate(){
	
      $state_code=$this->input->post('vald');	
	  $this->load->model('admin/Statelocationmodel');	  
	  $flg=$this->Statelocationmodel->getcitybystatecode($state_code);	  
		echo $flg;  
		  
	  }
	  
	  // For Listing
	 public function employeelist() 
	 {
		 admin_authenticate();
        $this->load->model('admin/employeemodel');
		$this->load->model('admin/Statelocationmodel');
        $data['allemployeelist'] = $this->employeemodel->getAllEmployee();
        $getsitename = getsitename();
        $this->layouts->set_title($getsitename . ' | Employee List');
        $this->layouts->render('admin/employee_list', $data, 'admin');
     }
	  
	  public function employeeform($id="")
	  {
		 
		 $this->load->model('admin/employeemodel');
		 $this->load->model('admin/Statelocationmodel');
		 $this->load->model('admin/Projectmastermodel','Projectmastermodel');
		 $this->load->model('admin/Projectmanagermodel','Projectmanagermodel');
          $name = "";
          $data = array(); 
		
        if (!empty($id)) 
		{
            $id = base64_decode(urldecode($id));
			
            $data['sinemployee'] = $this->employeemodel->getEmployee($id);
			$data['statelocation']=$this->Statelocationmodel->getallstate();  // For state,city,department
            $data['eprelation']=$this->Projectmastermodel->getallProject();  // To get project name
			
			$projectmng = $this->Projectmanagermodel->getAllData();
			$data['eprelationmng'] = $projectmng;
            $name = "Edit Employee";
        } 
		else 
		{

            $name = "Add Employee";
			$data['statelocation']=$this->Statelocationmodel->getallstate();  // For state,city,department
			$data['eprelation']=$this->Projectmastermodel->getallProject();  // To get project name
			
			$projectmng = $this->Projectmanagermodel->getAllData();
			$data['eprelationmng'] = $projectmng;
        } 
		  
		$getsitename = getsitename();
        $this->layouts->set_title($getsitename . ' | ' . $name);
        $this->layouts->render('admin/add_employee', $data, 'admin'); 
	  }
	  
	  // For Insert
	public function employeeCreate($id=NULL)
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
						
			 $dobfirst=getjoindate($this->input->post('dob'));  // Comes from helper
			
			
			$arr['dob']=$dobfirst;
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
			/*if(!empty($this->input->post('ecode')))
			{
			$arr['ecode']=$this->input->post('ecode');
			}
			else
			{
			 $arr['ecode']="";	
			}
			*/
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
			$join_datefirst=getjoindate($this->input->post('join_date'));  // comes from helper
			$arr['join_date']=$join_datefirst;
			}
			else
			{
			 $arr['join_date']="";	
			}
			if(!empty($this->input->post('leave_date')))
			{
						
			$leave_date=getjoindate($this->input->post('leave_date'));  // Comes from helper
			
			
			$arr['leave_date']=$leave_date;
			}
			else
			{
			 $arr['leave_date']="";	
			}
			if(!empty($this->input->post('resignation_date')))
			{
			$regidate=getreginedate($this->input->post('resignation_date'));
			$arr['resignation_date']=$regidate;
			}
			else
			{
			 $arr['resignation_date']="";	
			}
			if(!empty($this->input->post('state_code')))
			{
			$state_code=$this->input->post('state_code');  
			$arr['state_code']=$state_code;
			}
			else
			{
			 $arr['state_code']="";	
			}
			if(!empty($this->input->post('city_code')))
			{
			$city_code=$this->input->post('city_code');  
			$arr['city_code']=$city_code;
			}
			else
			{
			 $arr['city_code']="";	
			}
			if(!empty($this->input->post('department_code')))
			{
			$department_code=$this->input->post('department_code');  
			$arr['department_code']=$department_code;
			}
			else
			{
			 $arr['department_code']="";	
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
			
			if(!empty($this->input->post('checked_by_user')))
			{
			$arr['checked_by_user']=$this->input->post('checked_by_user');
			}
			
			$arr['created_on']=date("Y-m-d");
			
			#########ADD SALRY DETAILS ##############################
			
			$pf_employee="";
			$esic_employee="";
			$p_tax="";
			$tds="";
			$pf_employer="";
			$total_deduction="";
			$esic_employer="";
			$statutory_bonus="";
			$total_empcontribution="";
			$net_hand="";
			$ctc_pm="";
			$ptaxstatus="0";
			$statubonusstatus="0";
			$portal_id="";
            $password="";			
			$pf_employee=$this->input->post('pf_employee');
			$esic_employee=$this->input->post('esic_employee');
			$p_tax=$this->input->post('p_tax');
			$tds=$this->input->post('tds');
			$total_deduction=$this->input->post('total_deduction');
			$pf_employer=$this->input->post('pf_employer');
			$esic_employer=$this->input->post('esic_employer');
			$statutory_bonus=$this->input->post('statutory_bonus');
			$total_empcontribution=$this->input->post('total_empcontribution');
			$net_hand=$this->input->post('net_hand');
			$ctc_pm=$this->input->post('ctc_pm');
			$ptaxstatus=$this->input->post('wbptsx');
			$statubonusstatus=$this->input->post('stbonusyes');
			$portal_id=$this->input->post('portal_id');
			$password=$this->input->post('password');
			
			$arr['pf_employee']=$pf_employee;
			$arr['esic_employee']=$esic_employee;
			$arr['p_tax']=$p_tax;
			$arr['tds']=$tds;
			$arr['total_deduction']=$total_deduction;
			$arr['pf_employer']=$pf_employer;
			$arr['esic_employer']=$esic_employer;
			$arr['statutory_bonus']=$statutory_bonus;
			$arr['total_empcontribution']=$total_empcontribution;
			$arr['net_hand']=$net_hand;
			$arr['ctc_pm']=$ctc_pm;
			$arr['ptaxstatus']=$ptaxstatus;
			$arr['statubonusstatus']=$statubonusstatus;
			$arr['portal_id']=$portal_id;
			$arr['password']=$password;
			
			################ADD SALARY END #########################
			
			//echo pr($this->input->post());
			//die;
			
		   $flg=$this->employeemodel->insertData($arr,$id);
			 
			 
        if (!empty($flg)) 
        {
			############################## ADD BITHIN ###########################
			$arrt=array();
			
			$arrt['ecode']=strtoupper($arr['state_code']).'-'.strtoupper($arr['city_code']).'-'.strtoupper($arr['department_code']).'-'. strtoupper(substr($arr['name'], 0, 3))."-".'000'.$flg;
			//$arrt['password']=strtoupper($arr['state_code']).'-'.strtoupper($arr['city_code']).'-'.strtoupper($arr['department_code']).'-'. strtoupper(substr($arr['name'], 0, 3))."-".'000'.$flg;
			 //$cyt=$this->employeemodel->insertData($arrt,$flg);
			 ################################END BITHIN ###########################
			 if(!empty($this->input->post('employment_notimail'))){
				 
				 ################Create PORTAL ID  AND  Password ####################
			           $stn=strlen($flg);
		   
					   if($stn==1)
					   {
						 $y='000';
					   }
						if($stn==2)
					   {
						 $y='00';
					   }
						if($stn==3)
					   {
						 $y='0';
					   }
					   
					   $namex=substr($arr['name'],0,2);
					   $name=strtoupper($namex);
					  //$arr['portal_id']=$name.$y.$cid;
					    $arrm=array();
						$arrm['portal_id']=strtoupper($arr['state_code']).'-'.strtoupper($arr['city_code']).'-'.strtoupper($arr['department_code']).'-'. strtoupper(substr($arr['name'], 0, 3))."-".'000'.$flg;
					   $namey=substr($arr['name'],0,4);
					   $namet=strtoupper($namey);
						$arrm['password']=$namet.$y.$flg;
						//if(!empty($this->input->post('employment_notimail'))){
				$cytm=$this->employeemodel->insertData($arrm,$flg);		
                          $mail['email'] = $arr['email'];
          //$mail['subject'] = "New Engineer Info : ".$this->input->post('pws_service') . " for partner with us";
         $mail['subject'] = "Hi ".$arr['name']. "  Please check your login details";
          $msg = '';

          $msg .= '<table>';
          $msg .= '<tr>';
          $msg .= '<td colspan="2" align="center"><strong>Login Info</strong></td>';
          $msg .= '</tr>';
          
          $msg .= '<tr>';
          $msg .= '<td><strong>Portal id : </strong></td><td>'.$arrm['portal_id'].'</td>';
          $msg .= '</tr>';
          $msg .= '<tr>';
          $msg .= '<td><strong>Password : </strong></td><td>'.$arrm['password'].'</td>';
          $msg .= '</tr>';
          
          $msg .= '</table>';
          $mail['message'] = $msg;
          project_mail($mail);						
							
							
						//}
			   #################### END  PORTAL ID AND PASSWORD ################
				 
			 }
			 
############################################ ADD LEAVE ###############
   if(!empty($this->input->post('add_leave'))){
	   
	   //echo $this->input->post('add_leave');
	   //die;
	$joindate=explode("-",$arr['join_date']);
	 if(date('Y')==$joindate[0] && date('m')==$joindate[1] && $joindate[2]<='15'){
		 //echo pr($joindate);
		 //die;
		 $empleavestatus="";
		 $this->load->model('admin/Manageleavemodel','manageleavemodel');
		$empleavestatus=$this->manageleavemodel->getempleavestatus($flg);
		 if(empty($empleavestatus)){
			 $leavedata=array();
			 $leavedata['project_id'] =$this->input->post('project_id');
             $leavedata['manager_id'] =$this->input->post('manager_id');
			 $leavedata['employee_ID']=$flg;
			 $leavedata['portal_id']=strtoupper($arr['state_code']).'-'.strtoupper($arr['city_code']).'-'.strtoupper($arr['department_code']).'-'. strtoupper(substr($arr['name'], 0, 3))."-".'000'.$flg;
			 $leavedata['name']=$arr['name'];
			 $leavedata['balance_live']='1.5';
			 $leavedata['leave_adddate']=$arr['join_date'];
			 $this->manageleavemodel->insertManageLeave($leavedata); 
			 //echo pr($leavedata);
			 //die;
		 }
	 } 
   } 
############################################# LEAVE END ##############  
			###########################EMP RELATION ########
			   $this->load->model('admin/Epinforelationmodel','Epinforelationmodel');
			   //$employeeID=$this->Epinforelationmodel->getemplyeeID($arrt['ecode']);
			   $change_project_id="";
			   $change_manager_id="";
			    $data['name'] =$this->input->post('name');
                $data['project_id'] =$this->input->post('project_id');
                $data['manager_id'] =$this->input->post('manager_id');
                $data['employee_ID'] =$flg;
                $data['portal_id'] =$arrt['ecode'];
                $data['project'] =$this->input->post('project');
                $data['project_head'] =$this->input->post('project_head');
                $data['emp_status'] =$this->input->post('emp_status');
                $change_project_id=$this->input->post('change_project_id');
                $change_manager_id =$this->input->post('change_manager_id');				
				$idt=$flg;
				$epmrelationid="";
				if(!empty($change_project_id)&& !empty($change_manager_id)){
				 $epmrelationid=$this->Epinforelationmodel->getempmnid($change_project_id,$change_manager_id,$data['employee_ID']);
				}
				
				if(empty($epmrelationid)){
				$flgm=$this->Epinforelationmodel->updateData($data,$idt);
				}
				if(!empty($epmrelationid)){
				
                if( $this->input->post('project_id')!=$this->input->post('change_project_id') || $this->input->post('manager_id')!=$this->input->post('change_manager_id')  ){
					 
					$this->Epinforelationmodel->updaterelationData($epmrelationid);

                    $flgx=$this->Epinforelationmodel->updateData($data,$idt);
                									
				 }
                if($this->input->post('project_id')==$this->input->post('change_project_id') && $this->input->post('manager_id')==$this->input->post('change_manager_id') ){
					 
					$this->Epinforelationmodel->updaterelationsameData($data,$epmrelationid); 
					$flgz=$this->Epinforelationmodel->updateinfosameData($data,$idt);
					} 				 
					
					
			    }		
			########################### EMP RELATION END ######
			
			
			
			
             if(!empty($id))
			  {
                $this->session->set_flashdata('successmessage', 'Employee Update successfully');
			  }
			  else
			  {
				$this->session->set_flashdata('successmessage', 'Employee Added successfully');  
			  }
				$redirect=site_url('admin/employee');
                redirect($redirect);
            
        } 
        else 
        {
            $this->session->set_flashdata('errormessage', 'Oops! Something went wrong');
			$this->session->flashdata('errormessage');
			$redirect=site_url('admin/employeeform');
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
	  //======================================================================
	  public function ucontactlist()
	  {
		  $this->load->model('front/userinfomodel','userinfomodel');
		   $data['alluserinfolist'] = $this->userinfomodel->getallUserinfo();
        $getsitename = getsitename();
        $this->layouts->set_title($getsitename . ' | User Info List');
        $this->layouts->render('admin/ucontact_list', $data, 'admin');
		  
	  }
	  
	  //=============================================================================
	  // for delete
	 public function deleteEmployee($id) 
	 {
        $id=base64_decode(urldecode($id));
		$this->load->model('admin/employeemodel');
        $this->load->model('admin/Epinforelationmodel','Epinforelationmodel');
		$this->Epinforelationmodel->deleteEmployeemnrel($id);
		$flg=$this->employeemodel->deleteEmployee($id);
		
        if (!empty($flg)) {
            $this->session->set_flashdata('successmessage', 'Employee deleted successfully');
        } else {
            $this->session->set_flashdata('errormessage', 'Oops! something went wrong. Please try again');
        }
        $redirect = $this->config->item('base_url') . 'admin/employee';
        redirect($redirect);
    }
	
	  
	  /*----------  Employee Section End----------------------*/
   
	/*___________ BITHIN SALARY LIST ______________________________________*/
	
	public function salarylistm() 
	 {
		 admin_authenticate();
		 $data=array();
        //$this->load->model('admin/employeemodel');
        //$data['allemployeelist'] = $this->employeemodel->getAllEmployee();
        $getsitename = getsitename();
        $this->layouts->set_title($getsitename . ' | Salary List');
        $this->layouts->render('admin/list-salary', $data, 'admin');
     }
	 
	 public function salaryform(){
		 
		 $data=array();
        //$this->load->model('admin/employeemodel');
        //$data['allemployeelist'] = $this->employeemodel->getAllEmployee();
        $getsitename = getsitename();
        $this->layouts->set_title($getsitename . ' | Salary Add');
        $this->layouts->render('admin/add-salary', $data, 'admin');
		 
	 }
	
	
	
	/*-----------------------------For Dashboard Member Count Ajax Start------------------------*/
	   public function member_count()
	  {
		  $this->load->model('admin/biharempmodel');
		  $member_count = $this->biharempmodel->dashboardpage_mumbai_member();
		  $this->layouts->render('admin/home', $data, 'admin');
	  }
	  
	
	/*----------------------------FOR PROJECT MANAGER LIST--------------------------*/
	
	   public function projectmanagerlist()
     {
      admin_authenticate();
	  $this->load->model('admin/Projectmanagermodel');
        $projectmng = $this->Projectmanagermodel->getAllData();
        $data['projectmng'] = $projectmng;
        $getsitename = getsitename();
        $this->layouts->set_title($getsitename . ' | Project Manager');
        $this->layouts->render('admin/projectmangagerlist', $data, 'admin');
     }
	 
	 public function formmanagers($id = NULL)
    {
      admin_authenticate();
	  $this->load->model('admin/Projectmanagermodel');
	  $this->load->model('admin/Statelocationmodel');
        $data = array();
        $id = base64_decode(urldecode($id));
        $status="Add";
		$data['statelocation']=$this->Statelocationmodel->getallstate();  // For state,city,department
        if(!empty($id))
        {
         $status="Edit";
         $data['manager']=$this->Projectmanagermodel->getData($id);
        }
        $getsitename = getsitename();
        $this->layouts->set_title($getsitename . ' | '.$status.' Project Manager');
        $this->layouts->render('admin/formmanager', $data, 'admin');
    }
	
	 public function projectmngupdate()
    {
      $this->load->model('admin/Projectmanagermodel'); 
      $this->load->model('admin/Projectemployeemodel');	  
      admin_authenticate();
      $arr=$this->input->post();
      $id=$this->input->post('manager_id');
	  $empid=$this->input->post('employee_ID');
	  
	 $data=array();
      $arr=array();	
#####################################################################
      $data['name']=$this->input->post('name');
      $data['address']=$this->input->post('address');	
      $data['email']=$this->input->post('email');
       if(!empty($this->input->post('password'))){	  
       $data['password']=$this->input->post('password');
	   $data['passwordmng']=$this->input->post('password');
	   }
       else{
		   
		$data['password']=$this->input->post('propassword');   
	   }	   
      $data['mobile']=$this->input->post('mobile');
	################################################################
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
			
			if(!empty($this->input->post('address')))
			{
			$arr['address1']=$this->input->post('address');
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
						
			$dobfirst=getdob($this->input->post('dob'));  // Comes from helper
			
			
			$arr['dob']=$dobfirst;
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
			if(!empty($this->input->post('ecode')))
			{
			$arr['ecode']=$this->input->post('ecode');
			}
			else
			{
			 $arr['ecode']="";	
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
			$join_datefirst=getjoindate($this->input->post('join_date'));  // comes from helper
			$arr['join_date']=$join_datefirst;
			}
			else
			{
			 $arr['join_date']="";	
			}
			if(!empty($this->input->post('resignation_date')))
			{
			$regidate=getreginedate($this->input->post('resignation_date'));
			$arr['resignation_date']=$regidate;
			}
			else
			{
			 $arr['resignation_date']="";	
			}
			if(!empty($this->input->post('state_code')))
			{
			$state_code=$this->input->post('state_code');  
			$arr['state_code']=$state_code;
			}
			else
			{
			 $arr['state_code']="";	
			}
			if(!empty($this->input->post('city_code')))
			{
			$city_code=$this->input->post('city_code');  
			$arr['city_code']=$city_code;
			}
			else
			{
			 $arr['city_code']="";	
			}
			if(!empty($this->input->post('department_code')))
			{
			$department_code=$this->input->post('department_code');  
			$arr['department_code']=$department_code;
			}
			else
			{
			 $arr['department_code']="";	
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



#######################################################################
		
        //array_pop($arr);
        
         
        
         
        if(!empty($id))
        {
			$id=base64_decode(urldecode($id));
            $empid=base64_decode(urldecode($empid));
            $status="updated";
			
			/*echo "<pre>";
			print_r($data);
			echo "</pre>";
			die;*/
			
			$flg=$this->Projectmanagermodel->managerupdate($data,$id);
             $flg2=$this->Projectemployeemodel->insertData($arr,$empid);
        if (!empty($flg)) {
            $this->session->set_flashdata('successmessage', 'Project Manager  '.$status.' successfully');
        } else {
            $this->session->set_flashdata('errormessage', 'Oops! something went wrong. Please try again');
        }
        }
		if(empty($id)){
			
		$status="created";
		$flg=$this->Projectmanagermodel->managerupdate($data,$id=NULL);

        if (!empty($flg)) {
			################ADD BY BITHIN #############################
			 $flg2=$this->Projectemployeemodel->insertData($arr,$id);
			 $updatedata=array();
			 $updatedataemp=array();
			 $updatedata['employee_ID']=$flg2;
			 $updatedataemp['manager_id']=$flg;
			$this->Projectmanagermodel->managerupdatebyemp($updatedata,$flg);
			$this->Projectemployeemodel->insertData($updatedataemp,$flg2);
			################ ADD BY BITHIN END ########################
            $this->session->set_flashdata('successmessage', 'Project Manager  '.$status.' successfully');
        } else {
            $this->session->set_flashdata('errormessage', 'Oops! something went wrong. Please try again');
        }	
			 
		}

       

        
		//$this->projectmanagerlist();
        $redirect = site_url('admin/projectmanagerlist');
        redirect($redirect);

    }
	
	public function deletemanager($id) {
	$this->load->model('admin/Projectmanagermodel'); 
  admin_authenticate();
        $id = base64_decode(urldecode($id));
        $flg = $this->Projectmanagermodel->deletemanager($id);
        if (!empty($flg)) {
            $this->session->set_flashdata('successmessage', 'Project Manager  deleted successfully');
        } else {
            $this->session->set_flashdata('errormessage', 'Oops! something went wrong. Please try again');
        }
        $redirect = site_url('admin/projectmanagerlist');
        redirect($redirect);
    }
	
	public function managersstatuschange($id) {
      admin_authenticate();
	  $this->load->model('admin/Projectmanagermodel');
        $id = base64_decode(urldecode($id));
         $flg = $this->Projectmanagermodel->statusmanager($id);
            if (!empty($flg)) {
                $this->session->set_flashdata('successmessage', 'Status changed successfully');
            } else {
                $this->session->set_flashdata('errormessage', 'Oops! something went wrong. Please try again');
            }
        //$redirect = site_url('admin/projectmanagerlist');
		        $redirect = $this->config->item('base_url') .'admin/projectmanagerlist';
        redirect($redirect);
    }
	
	public function checkUnique()
   {
	   $this->load->model('admin/Projectmanagermodel');
        $field = $this->input->post('field');
        $value = $this->input->post('value');

        $where[$field] = $value;

        echo $this->Projectmanagermodel->isunique($where) ? "true" : "false";


    }
	
	/*----------------------------FOR PROJECT MANAGER LIST--------------------------*/
	/* ====================== Project Master Start (Sk)==========================  */
	
	    // To show the form
	    public function projmasterform($id="")
		  {
			 
			 $this->load->model('admin/Projectmastermodel','projectmastermodel');
			  $name = "";
			  $data = array(); 
			
			if (!empty($id)) 
			{
				$id = base64_decode(urldecode($id));
				
				$data['sinproject'] = $this->projectmastermodel->getsingleProject($id);
				
			   
				$name = "Edit Project";
			} 
			else 
			{

				$name = "Add Project";
			} 
			  
			$getsitename = getsitename();
			$this->layouts->set_title($getsitename . ' | ' . $name);
			$this->layouts->render('admin/projectmaster_add', $data, 'admin'); 
		  }
		  
	      // For Insert
	      public function projectmasterCreate($id=NULL)
           {
			 $this->load->model('admin/Projectmastermodel','projectmastermodel');
			 $this->load->helper('security');
			   
			 $this->form_validation->set_rules('project_name', 'Project Name', 'trim|required|xss_clean');
			 
			 ################CHECK UNIQUE NESS#############################################################
			   if ($this->input->post('projectname') !== $this->input->post('project_name')) {

            $type_name1 = str_replace(' ', '', strtolower($this->input->post('project_name')));
            $original_value = $this->projectmastermodel->getallProject();



            $arrm = array();
            if (count($original_value) > 0) {
                foreach ($original_value as $key => $tax_name2) {
                    $arrm[$key] = str_replace(' ', '', strtolower($tax_name2->project_name));
                }
            }
            $is_unique = '';
            if (!empty($arrm)) {
                if (in_array($type_name1, $arrm)) {


                    $is_unique = '|is_unique[project_master.project_name]';
                } else {

                    $is_unique = '';
                }
            }

            $this->form_validation->set_rules('project_name', 'Project Name', 'required' . $is_unique);
        }
		
		 $this->form_validation->set_message('required', 'Please enter %s');
         $this->form_validation->set_message('is_unique', '%s already added');
			  
			  ################ CHECK UNIQUE NESS END #######################################################
		  
	   
			 if ($this->form_validation->run() != FALSE) 
			  {
				$id=$this->input->post('id');
				if(!empty($this->input->post('project_name')))
					{
					 $arr['project_name']=$this->input->post('project_name');
					}
					else
					{
					 $arr['project_name']="";	
					}
					
				$flg=$this->projectmastermodel->insertData($arr,$id);
			
				if (!empty($flg)) 
				{
					 if(!empty($id))
					  {
						$this->session->set_flashdata('successmessage', 'Project Update successfully');
					  }
					  else
					  {
						$this->session->set_flashdata('successmessage', 'Project Added successfully');  
					  }
						$redirect=site_url('admin/projectmaster_list');
						redirect($redirect);
					
				} 
				else 
				{
					$this->session->set_flashdata('errormessage', 'Oops! Something went wrong');
					$this->session->flashdata('errormessage');
					$redirect=site_url('admin/projectmaster_add');
					redirect($redirect);
				}

	         } //if close
				
			 else
				{
					
					$data=array();
					 if (!empty($id))
						 {
						$id = base64_decode(urldecode($id));
						$data['sinproject'] = $this->projectmastermodel->getsingleProject($id);
					   
						$name = "Project Edit";
					   // $data['name']=
						 }
						 $getsitename=getsitename();
					$name = "Project Add";
					$this->layouts->set_title($getsitename . ' | ' . $name);
					$this->layouts->render('admin/projectmaster_add', $data, 'admin');
				}
				
	        } 
			  
			// List Page
			 public function projmasterlist()
			 {
				 $name = "";
			     $data = array(); 
				 $this->load->model('admin/Projectmastermodel','projectmastermodel');
				 $data['allproject'] = $this->projectmastermodel->getallProject();
				 $name = "Project List";
				 $getsitename=getsitename();
				 $this->layouts->set_title($getsitename . ' | ' . $name);
				 $this->layouts->render('admin/projectmaster_list', $data, 'admin');
			 }	
              
			  // for delete
            public function projectmasterdelete($id)
			{
				$id=base64_decode(urldecode($id));
				$this->load->model('admin/Projectmastermodel','projectmastermodel');
		   
				$flg=$this->projectmastermodel->deleteproject($id);
				
			
				if (!empty($flg)) 
				{
					$this->session->set_flashdata('successmessage', 'Project deleted successfully');
				} else 
				{
					$this->session->set_flashdata('errormessage', 'Oops! something went wrong. Please try again');
				}
				$redirect = $this->config->item('base_url') . 'admin/projectmaster_list';
				redirect($redirect);	
		
			}			
		  
	/* ====================== Project Master End ==========================  */
	
	/* ================Project Manager Relation Start (sk) =================== */
	 // To show the form
	    public function pmrelationform($id="")
		  {
			 
			 $this->load->model('admin/Pmrelationmodel','Pmrelationmodel');
			 $this->load->model('admin/Projectmastermodel','Projectmastermodel');
			 $this->load->model('admin/Projectmanagermodel','Projectmanagermodel');
			 $this->load->model('admin/Statelocationmodel','Statelocationmodel');
			  $name = "";
			  $data = array(); 
			//$id=$this->input->post('id');
			if (!empty($id)) 
			{
				$id = base64_decode(urldecode($id));
				
				$data['sinpmrelation'] = $this->Pmrelationmodel->getsinglePmrelation($id);
							   
				$name = "Edit Project Relation";
				
				$data['pmrelation']=$this->Projectmastermodel->getallProject();  // To get project name
			    $data['sinpmrel']=$this->Pmrelationmodel->getsinglePmrelation($id);
				
				$data['pmrstate'] = $this->Statelocationmodel->getparentstate(); // To call state name
				$data['pmrcity']=$this->Statelocationmodel->getallstate(); // To call city
			           $projectmng = $this->Projectmanagermodel->getAllData();
					   
			            $data['pmrelationmng'] = $projectmng;  // To get project manager name
			            $getsitename = getsitename();
			             $this->layouts->set_title($getsitename . ' | ' . $name);
			             $this->layouts->render('admin/pmrelation_add', $data, 'admin'); 
			} 
			else 
			{

				$name = "Add Project Relation";
				$data['pmrelation']=$this->Projectmastermodel->getallProject();  // To get project name
			    $data['sinpmrelation'] = $this->Pmrelationmodel->getsinglePmrelation($id);
				$data['pmrstate'] = $this->Statelocationmodel->getparentstate(); // To call state name
				$data['pmrcity']=$this->Statelocationmodel->getallstate(); // To call city
				$projectmng = $this->Projectmanagermodel->getAllData();
				$data['pmrelationmng'] = $projectmng;  // To get project manager name
				$getsitename = getsitename();
				$this->layouts->set_title($getsitename . ' | ' . $name);
				$this->layouts->render('admin/pmrelation_add', $data, 'admin'); 
			}
            $pmrelation=""; 			
			
            	 
			
		  }
		  
		  // List Page
			 public function pmrelationlist()
			 {
				admin_authenticate(); 
				 $name = "";

			     $data = array(); 
				 $this->load->model('admin/Pmrelationmodel','Pmrelationmodel');
				 //$data['allpmrelation'] = $this->Pmrelationmodel->getallPmrelation();
				 $data['pmrealionpjt']=$this->Pmrelationmodel->getprojectrel();
				
				  
				 $name = "Project Manager Relation";
				 $getsitename=getsitename();
				 $this->layouts->set_title($getsitename . ' | ' . $name);
				 $this->layouts->render('admin/pmrelation_list', $data, 'admin');
			 }	
			 
			// For insert
			
		   public function pmrelationCreate($id=NULL)
		   {
			   $this->load->model('admin/Pmrelationmodel','Pmrelationmodel');
			   $this->load->model('admin/Statelocationmodel','Statelocationmodel');
			   
			   $this->load->helper('security');
			   $id=$this->input->post('id');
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
					
					if(!empty($this->input->post('state')))
					{
					 $arr['state']=$this->input->post('state');
					}
					else
					{
					 $arr['state']="";	
					}
					if(!empty($this->input->post('city')))
					{
					 $arr['city']=$this->input->post('city');
					}
					else
					{
					 $arr['city']="";	
					}
					$arr['creation_date']=date('Y-m-d');
					
				 $flg=$this->Pmrelationmodel->insertData($arr,$id);
			
				if (!empty($flg)) 
				{
					 if(!empty($id))
					  {
						$this->session->set_flashdata('successmessage', 'Project manager relation Update successfully');
					  }
					  else
					  {
						$this->session->set_flashdata('successmessage', 'Project manager relation Added successfully');  
					  }
						$redirect=site_url('admin/pmrelation_list');
						redirect($redirect);
					
				} 
				else 
				{
					$this->session->set_flashdata('errormessage', 'Oops! Something went wrong');
					$this->session->flashdata('errormessage');
					$redirect=site_url('admin/pmrelation_list');
					redirect($redirect);
				}

	         } //if close
			
             
			  // for delete
            public function pmrelationdelete($id)
			{
				$id=base64_decode(urldecode($id));
				$this->load->model('admin/Pmrelationmodel','Pmrelationmodel');
		   
				$flg=$this->Pmrelationmodel->deletepmrelation($id);
				
			
				if (!empty($flg)) 
				{
					$this->session->set_flashdata('successmessage', ' Deleted successfully');
				} else 
				{
					$this->session->set_flashdata('errormessage', 'Oops! something went wrong. Please try again');
				}
				$redirect = $this->config->item('base_url') . 'admin/pmrelation_list';
				redirect($redirect);	
		
			}	

             public function getcitybyemp()
			 {
				 $state_id=$this->input->post('val');
				 $this->load->model('admin/Pmrelationmodel','Pmrelationmodel');
				 $flg=$this->Pmrelationmodel->getcity($state_id);
				 echo $flg;
			 }

             public function checkUniqueproject()
		{
		$this->load->model('admin/Pmrelationmodel','Pmrelationmodel');
        $field = $this->input->post('field');
        $value = $this->input->post('value');

        $where[$field] = $value;

        echo $this->Pmrelationmodel->isunique($where) ? "true" : "false";


		} 
        public function checkUniqueprojectEdit()
		{
			/*echo "<pre>";
			print_r($_POST);
			echo "</pre>";
			die;*/
			$where="";
			$this->load->model('admin/Pmrelationmodel','Pmrelationmodel');
			$field = $this->input->post('field');
			$value = $this->input->post('value');

			//$where[$field] = $value;
              $where=$value;
			echo $this->Pmrelationmodel->isuniqueEdit($where) ? "true" : "false";


		}		
		 
	  /* ================Project Manager Relation End =================== */
	  /* ==================== EPRI Start ============================== */
	
	   // List Page
			 public function epinforellist()
			 {
				 
				 $name = "";

			     $data = array(); 
				 $this->load->model('admin/Epinforelationmodel','Epinforelationmodel');
				 //$data['allpmrelation'] = $this->Pmrelationmodel->getallPmrelation();
				 $data['epinforel']=$this->Epinforelationmodel->getallinfoEmployee();
				  
				 $name = "Emp project info relation";
				 $getsitename=getsitename();
				 $this->layouts->set_title($getsitename . ' | ' . $name);
				 $this->layouts->render('admin/epr_list', $data, 'admin');
			 }

           // To show the form
	    public function epinforelform($id="")
		  {
			 
			 $this->load->model('admin/Pmrelationmodel','Pmrelationmodel');
			 $this->load->model('admin/Projectmastermodel','Projectmastermodel');
			 $this->load->model('admin/Epinforelationmodel','Epinforelationmodel');
			  $this->load->model('admin/Projectmanagermodel','Projectmanagermodel');
			  $name = "";
			  $data = array(); 
			
			if (!empty($id)) 
			{
				$id = base64_decode(urldecode($id));
				
				$data['sinepinforel'] = $this->Epinforelationmodel->getsingleepinforel($id);
				$data['empmnid']= $this->Epinforelationmodel->getsingleemprelation($id);
				
			   
				$name = "Edit Project Relation";
			} 
			else 
			{

				$name = "Add Project Relation";
			}
            $pmrelation=""; 			
			$data['eprelation']=$this->Projectmastermodel->getallProject();  // To get project name
			
			$projectmng = $this->Projectmanagermodel->getAllData();
			$data['eprelationmng'] = $projectmng;  // To get project manager name
			$getsitename = getsitename();
			$this->layouts->set_title($getsitename . ' | ' . $name);
			$this->layouts->render('admin/epr_add', $data, 'admin'); 
            	 
			
		  }
		  
		  public function epinforelCreate(){
			  
			$this->load->model('admin/Epinforelationmodel','Epinforelationmodel');
			  
			  $data = array();
			 if ($this->input->post('relationstatus')=='Add')
			 {
				 
				 
				 
				$data['name'] =$this->input->post('name');
                $data['project_id'] =$this->input->post('project_id');
                $data['manager_id'] =$this->input->post('manager_id');
                $data['employee_ID'] =$this->input->post('employee_ID');
                $data['portal_id'] =$this->input->post('portal_id');
                $data['project'] =$this->input->post('project');
                $data['project_head'] =$this->input->post('project_head');
                $data['emp_status'] =$this->input->post('emp_status');				
				 $id=$this->input->post('employee_ID');
				$flg=$this->Epinforelationmodel->updateData($data,$id);
                if (!empty($flg)) 
				{
					
						$this->session->set_flashdata('successmessage', ' Employee Project manager relation Added successfully');  
					  
						$redirect=site_url('admin/epr_list');
						redirect($redirect);
					
				} 
				else 
				{
					$this->session->set_flashdata('errormessage', 'Oops! Something went wrong');
					$this->session->flashdata('errormessage');
					$redirect=site_url('admin/epr_list');
					redirect($redirect);
				}				
				 
			 }
             if ($this->input->post('relationstatus')=='Change')
			 {
				$data['name'] =$this->input->post('name');
                $data['project_id'] =$this->input->post('project_id');
                $data['manager_id'] =$this->input->post('manager_id');
                $data['employee_ID'] =$this->input->post('employee_ID');
                $data['portal_id'] =$this->input->post('portal_id');
                $data['project'] =$this->input->post('project');
                 $data['project_head'] =$this->input->post('project_head');
                 $data['emp_status'] =$this->input->post('emp_status');				 
				 $id=$this->input->post('employee_ID');
				 $epmrelationid=$this->input->post('empmnid');
				 if(!empty($epmrelationid)){
					 
				 if(!empty($epmrelationid) && $this->input->post('project_id')!=$this->input->post('change_project_id') && $this->input->post('manager_id')!=$this->input->post('change_manager_id') || $this->input->post('manager_id')==$this->input->post('change_manager_id') ){
					 
					$this->Epinforelationmodel->updaterelationData($epmrelationid);

                    $flg=$this->Epinforelationmodel->updateData($data,$id);
                if (!empty($flg)) 
				{
					
						$this->session->set_flashdata('successmessage', ' Employee Project manager relation Added successfully');  
					  
						$redirect=site_url('admin/epr_list');
						redirect($redirect);
					
				} 
				else 
				{
					$this->session->set_flashdata('errormessage', 'Oops! Something went wrong');
					$this->session->flashdata('errormessage');
					$redirect=site_url('admin/epr_list');
					redirect($redirect);
				}									
				 }
				 if(!empty($epmrelationid) && $this->input->post('project_id')==$this->input->post('change_project_id') && $this->input->post('manager_id')==$this->input->post('change_manager_id') ){
					 
					$this->Epinforelationmodel->updaterelationsameData($data,$epmrelationid); 
					$flg=$this->Epinforelationmodel->updateinfosameData($data,$id);
					if (!empty($flg)) 
				{
					
						$this->session->set_flashdata('successmessage', 'Project manager relation Added successfully');  
					  
						$redirect=site_url('admin/epr_list');
						redirect($redirect);
					
				} 
				else 
				{
					$this->session->set_flashdata('errormessage', 'Oops! Something went wrong');
					$this->session->flashdata('errormessage');
					$redirect=site_url('admin/epr_list');
					redirect($redirect);
				}						
					
					
				 }
				 
				 }
				 else{
					$this->session->set_flashdata('errormessage', 'Oops! your primary id is NULL');
					$this->session->flashdata('errormessage');
					$redirect=site_url('admin/epr_list');
					redirect($redirect); 
					 
				 }
				
				 
			 }	 			 
			  
			  
		  }
		  
		  public function getEprproject(){
			  $mnrid="";
			  $mnrid=$this->input->post('val');
			  $this->load->model('admin/Epinforelationmodel','Epinforelationmodel');
			  $flg=$this->Epinforelationmodel->getmnproject($mnrid);
			  echo $flg; 
		  }
		  
		  public function epreldelete($id) // For delete
		  {
			  $id=base64_decode(urldecode($id));
				$this->load->model('admin/Epinforelationmodel','Epinforelationmodel');
		   
				$flg=$this->Epinforelationmodel->deleteEmployee($id);
				
			
				if (!empty($flg)) 
				{
					$this->session->set_flashdata('successmessage', ' Deleted successfully');
				} else 
				{
					$this->session->set_flashdata('errormessage', 'Oops! something went wrong. Please try again');
				}
				$redirect = $this->config->item('base_url') . 'admin/epr_list';
				redirect($redirect);	
		
			  
		  }
		  
       /* ==================== EPRI End ============================== */ 
	    /* ================== Emp Attendence start ======================== */
	    public function empattendencelist()
		{
			admin_authenticate();
			    $name = "";

			     $data = array(); 
				 $this->load->model('admin/Empattendencemodel','Empattendencemodel');
				 $this->load->model('admin/Phrmangmodel','Phrmangmodel');
				 $data['empattendence']=$this->Empattendencemodel->getallempattendence();
				 $data['advancedmng']=$this->Phrmangmodel->getAllhrManagers();
				 $data['advancedproj']=$this->Phrmangmodel->gethrProjects();
				 $data['advancedemp']=$this->Phrmangmodel->gethrEmployees();
				 $name = "Employee Attendence";
				 $getsitename=getsitename();
				 $this->layouts->set_title($getsitename . ' | ' . $name);
				 $this->layouts->render('admin/empattendence_list', $data, 'admin');
				 
			
		}
		
		// For insert
		public function empattendenceCreate()
		{
		 $this->load->model('admin/Empattendencemodel','Empattendencemodel');
		if(!empty($_POST['employee_ID']))
        {
			
			for($i=0;$i<count($_POST['employee_ID']); $i++)
			{
			
             $flg[$i]=$this->Empattendencemodel->updateempattendence($_POST['employee_ID'][$i]);	
				
				
			}
			
			if (!empty($flg)) 
				{
					
						$this->session->set_flashdata('successmessage', 'Approved By Project manager is successfully');  
					  
						$redirect=site_url('admin/empattendence_list');
						redirect($redirect);
					
				} 
				else 
				{
					$this->session->set_flashdata('errormessage', 'Oops! Something went wrong');
					$this->session->flashdata('errormessage');
					$redirect=site_url('admin/empattendence_list');
					redirect($redirect);
				}						
			
		}	
		 
		}
		
		public function checkUniquestatus(){
		$empID="";
		$statID="";
        $this->load->model('admin/Empattendencemodel','Empattendencemodel');
		$empID=$this->input->post('empID');
        $statID=$this->input->post('statID'); 
         $flg=$this->Empattendencemodel->updateempstatus($empID,$statID); 		
			echo $flg;
			die;
			
		}
		
		public function empattendenceResult(){
			$name ="";
			$manager_id="";
			$project_id="";
			$from="";
			$to="";
			$fromdate="";
			$todate="";
			$employee_ID="";
			$manager_id=$this->input->post('mngrID');
			$employee_ID=$this->input->post('empprojmod');
			$project_id=$this->input->post('projhrmngr');
			$from=$this->input->post('join_date');
			$to=$this->input->post('join_date2');
			if(!empty($from)){
			$fromdate=getdob($from);
			}
			if(!empty($to)){
			$todate= getdob($to);
			}
			$this->load->model('admin/Empattendencemodel','Empattendencemodel');
			$this->load->model('admin/Phrmangmodel','Phrmangmodel');
		    $data['empattendence']=$this->Empattendencemodel->getallempattendence();
		    $data['advancedmng']=$this->Phrmangmodel->getAllhrManagers();
		    $data['advancedproj']=$this->Phrmangmodel->gethrProjects();
		    $data['advancedemp']=$this->Phrmangmodel->gethrEmployees();
			$data['empattendence']=$this->Empattendencemodel->empattendenceResultbyhr($manager_id,$employee_ID,$project_id,$fromdate,$todate);
			     $getsitename=getsitename();
				 $name = "Employee Attendence";
				 $this->layouts->set_title($getsitename . ' | ' . $name);
				 $this->layouts->render('admin/empattendence_list', $data, 'admin');
			
			
		}
		
		public function gethrManagersByprojectid(){
			
		$project_id=0;	
		$project_id=$this->input->post('val');
        $this->load->model('admin/Phrmangmodel','Phrmangmodel');
        $flg=$this->Phrmangmodel->gethrManagersByprojectidemp($project_id);	
         echo $flg;		
		}
		
		public function gethrproject(){
		$manager_id=0;	
		$manager_id=$this->input->post('val');	
		$this->load->model('admin/Phrmangmodel','Phrmangmodel');
		$flg=$this->Phrmangmodel->getmngrbyproject($manager_id);
        echo $flg;		
		}
		public function gethrmngremployee(){
			$projid="";
			$mngrID="";
			$projid=$this->input->post('projid');
			$mngrID=$this->input->post('mngrID');
			$this->load->model('admin/Phrmangmodel','Phrmangmodel');
		    $flg=$this->Phrmangmodel->getmngrbyemp($projid,$mngrID);
			echo $flg;
		}
		
		public function empattendenceApprovebymngr(){
		 $this->load->model('admin/Empattendencemodel','Empattendencemodel');
		 $this->load->model('admin/Phrmangmodel','Phrmangmodel');
		 $data['empattendence']=$this->Empattendencemodel->groupgetallempattendence();
		 $data['advancedmng']=$this->Phrmangmodel->getAllhrManagers();
		 $data['advancedproj']=$this->Phrmangmodel->gethrProjects();
		 $data['advancedemp']=$this->Phrmangmodel->gethrEmployees();
		 $getsitename=getsitename();
		 $name = "Employee Attendence";
		 $this->layouts->set_title($getsitename . ' | ' . $name);
		 $this->layouts->render('admin/managerApprove_list', $data, 'admin');
			
			
		}
		
		public function managerApproveattendenceResult(){
			
			
			
			$name ="";
			$manager_id="";
			$project_id="";
			$from="";
			$to="";
			$fromdate="";
			$todate="";
			$employee_ID="";
			$manager_id=$this->input->post('mngrID');
			$employee_ID=$this->input->post('empprojmod');
			$project_id=$this->input->post('projhrmngr');
			$from=$this->input->post('join_date');
			$to=$this->input->post('join_date2');
			if(!empty($from)){
			$fromdate=getdob($from);
			}
			if(!empty($to)){
			$todate= getdob($to);
			}
			$this->load->model('admin/Empattendencemodel','Empattendencemodel');
			$this->load->model('admin/Phrmangmodel','Phrmangmodel');
			$data['empattendence']=$this->Empattendencemodel->ManagerattendenceResultbyhr($manager_id,$employee_ID,$project_id,$fromdate,$todate);
			$data['advancedmng']=$this->Phrmangmodel->getAllhrManagers();
			 $data['advancedproj']=$this->Phrmangmodel->gethrProjects();
			 $data['advancedemp']=$this->Phrmangmodel->gethrEmployees();
			     $getsitename=getsitename();
				 $name = "Employee Attendence";
				 $this->layouts->set_title($getsitename . ' | ' . $name);
				 $this->layouts->render('admin/managerApprove_list', $data, 'admin');
		}
		
		public	function getCalender()
       {
	   
	   $year="";
	   $month="";
	   $empID="";
	   $project_id="";
	   $manager_id="";
	   $year=$this->input->post('year');
	   $month=$this->input->post('month');
	   $empID=$this->input->post('empid');
	   $project_id=$this->input->post('projectid');
	   $manager_id=$this->input->post('managerid');
    $dateYear = ($year != '')?$year:date("Y");
    $dateMonth = ($month != '')?$month:date("m");
    $date = $dateYear.'-'.$dateMonth.'-01';
    $currentMonthFirstDay = date("N",strtotime($date));
    $totalDaysOfMonth = cal_days_in_month(CAL_GREGORIAN,$dateMonth,$dateYear);
    $totalDaysOfMonthDisplay = ($currentMonthFirstDay == 7)?($totalDaysOfMonth):($totalDaysOfMonth + $currentMonthFirstDay);
    $boxDisplay = ($totalDaysOfMonthDisplay <= 35)?35:42;
?>
    <div id="calender_section">
	<input type="text" name="empID" id="empID" value="<?php echo $empID ;?>" />
        <h2>
            <a href="javascript:void(0);" onclick="getCalendar('calendar_div','<?php echo date("Y",strtotime($date.' - 1 Month')); ?>','<?php echo date("m",strtotime($date.' - 1 Month')); ?>','<?php echo $empID ?>','<?php echo $project_id ?>','<?php echo $manager_id ?>');">&lt;&lt;</a>
            <select name="month_dropdown" class="month_dropdown dropdown"><?php echo getAllMonths($dateMonth); ?></select>
            <select name="year_dropdown" class="year_dropdown dropdown"><?php echo getYearList($dateYear); ?></select>
            <a href="javascript:void(0);" onclick="getCalendar('calendar_div','<?php echo date("Y",strtotime($date.' + 1 Month')); ?>','<?php echo date("m",strtotime($date.' + 1 Month')); ?>','<?php echo $empID ?>','<?php echo $project_id ?>','<?php echo $manager_id ?>');">&gt;&gt;</a>
        </h2>
        <div id="event_list" class="none"></div>
        <div id="calender_section_top">
            <ul>
                <li>Sun</li>
                <li>Mon</li>
                <li>Tue</li>
                <li>Wed</li>
                <li>Thu</li>
                <li>Fri</li>
                <li>Sat</li>
            </ul>
        </div>
        <div id="calender_section_bot">
            <ul>
            <?php 
                $dayCount = 1; 
                for($cb=1;$cb<=$boxDisplay;$cb++){
                    if(($cb >= $currentMonthFirstDay+1 || $currentMonthFirstDay == 7) && $cb <= ($totalDaysOfMonthDisplay)){
                        //Current date
                        $currentDate = $dateYear.'-'.$dateMonth.'-'.$dayCount;
                        $eventNum = 0;
						$result=get_attendence_by_emp($currentDate,$empID,$project_id,$manager_id);
                        //Include db configuration file
                      
                        //Get number of events based on the current date
                        
                        //Define date cell color
                        if(!empty($result)){
							if($result->attendence_status==1){
                            echo '<li date="'.$currentDate.'" class="light_sky date_cell">';
							echo '<span id="dt'.$result->employeeattend_ID.'">P</span><br/>';
							}
							if($result->attendence_status==0){
								
							echo '<li date="'.$currentDate.'" class="light_red date_cell">';
							echo '<span id="dt'.$result->employeeattend_ID.'">A</span><br/>';	
							}
							if($result->arrival_time!='LEAVE' && $result->arrival_time!='LWP' ){
							echo '<span> IN:' .$result->arrival_time. '</span>';
							echo '<span>OUT:'.$result->departure_time .'</span>';
						   }
						   if($result->arrival_time=='LEAVE' || $result->arrival_time=='LWP' ){
							echo '<span> Staus:' .$result->arrival_time. '</span>';
							echo '<span>&nbsp;</span>';
						   }
                        }else{
                            echo '<li date="'.$currentDate.'" class="date_cell">';
							
							
                        }
                        //Date cell
                        echo '<span>';
                        echo $dayCount;
                        echo '</span>';
                        
                        //Hover event popup
                        echo '<div id="date_popup_'.$currentDate.'" class="date_popup_wrap none">';
                        echo '<div class="date_window">';
                        echo '<div class="popup_event">Manager</div>';
						if(!empty($result)){
						echo '<p id="dm'.$result->employeeattend_ID.'">';
                        echo (!empty($result))?'<a href="javascript:;" onclick="getEvents(\''.$result->employeeattend_ID.'\',\''.$result->attendence_status.'\',\''.$result->employee_ID .'\',\''.$result->project_id  .'\',\''.$result->manager_id   .'\',\''.$result->arrival_date   .'\');">Change status </a>':'';
						echo '</p>';
						}
                        echo '</div></div>';
                        
                        echo '</li>';
                        $dayCount++;
            ?>
            <?php }else{ ?>
                <li><span>&nbsp;</span></li>
            <?php } } ?>
            </ul>
        </div>
    </div>
    <script type="text/javascript">
        
        
        function getEvents(employeeattend_ID,attendence_status,employee_ID,projectID,managerID,arrivaldate){
			
			//alert(attendence_status);
			//alert(employee_ID);
			//alert(projectID);
			//alert(managerID);
			
			$.post('<?php echo base_url().'admin/checkUniquestatusbymsngr' ?>',
			{
	      employeeattend_ID : employeeattend_ID,
	      attendence_status : attendence_status,
		  employee_ID       :employee_ID, 
		  projectID         :projectID,
		  managerID         :managerID,
		  arrivaldate       :arrivaldate
		
			},function(data,status)
			{
               //alert(data);
                if(data){
					
					var datam=data.split("#");
					//alert(datam);
					if(datam[0]==1){
					$("#dt"+employeeattend_ID).parent('li').removeClass('light_red');	
					$("#dt"+employeeattend_ID).parent('li').addClass('light_sky');
					
                    $("#dt"+employeeattend_ID).html('P'); 					
					$("#dm"+employeeattend_ID).html('<a href="javascript:;" onclick="getEvents('+employeeattend_ID+','+datam[0]+','+employee_ID+','+projectID+','+managerID+');">Change status </a>');	
					$("#abc"+employee_ID).find('td:eq(4)').html(datam[1]);
					$("#abc"+employee_ID).find('td:eq(6)').html(datam[2]);
					}
					if(datam[0]==0){
						$("#dt"+employeeattend_ID).parent('li').removeClass('light_sky');
						$("#dt"+employeeattend_ID).parent('li').addClass('light_red');
						$("#dt"+employeeattend_ID).html('A'); 					
					    $("#dm"+employeeattend_ID).html('<a href="javascript:;" onclick="getEvents('+employeeattend_ID+','+datam[0]+','+employee_ID+','+projectID+','+managerID+');">Change status </a>');
						$("#abc"+employee_ID).find('td:eq(4)').html(datam[1]);
						$("#abc"+employee_ID).find('td:eq(6)').html(datam[2]);
					}
					
					
	
                 }
					else
					{
					alert('Property Not Inserted Into The System');	
					}
				});
            /*$.ajax({
                type:'POST',
                url:'functions.php',
                data:'func=getEvents&date='+date,
                success:function(html){
                    $('#event_list').html(html);
                    $('#event_list').slideDown('slow');
                }
            });*/
        }
        
        
        
        $(document).ready(function(){
            $('.date_cell').mouseenter(function(){
                date = $(this).attr('date');
                $(".date_popup_wrap").fadeOut();
                $("#date_popup_"+date).fadeIn();    
            });
            $('.date_cell').mouseleave(function(){
                $(".date_popup_wrap").fadeOut();        
            });
            $('.month_dropdown').on('change',function(){
				//alert('hi');
                getCalendar('calendar_div',$('.year_dropdown').val(),$('.month_dropdown').val());
            });
            $('.year_dropdown').on('change',function(){
                getCalendar('calendar_div',$('.year_dropdown').val(),$('.month_dropdown').val());
            });
            $(document).click(function(){
                $('#event_list').slideUp('slow');
            });
        });
    </script>
    
<?php
}

public function checkUniquestatusbymsngr(){
		$employeeattend_ID="";
		$attendence_status="";
		$employee_ID="";
		$projectID="";
		$managerID="";
        $this->load->model('admin/Empattendencemodel','Empattendencemodel');
		$employeeattend_ID=$this->input->post('employeeattend_ID');
        $attendence_status=$this->input->post('attendence_status');
        $employee_ID=$this->input->post('employee_ID');
        $projectID=$this->input->post('projectID');
        $managerID=$this->input->post('managerID');
        $arrivaldate=$this->input->post('arrivaldate'); 		
         $flg=$this->Empattendencemodel->updateempstatusbymngr($employeeattend_ID,$attendence_status); 		
			/*if(!empty($flg)){*/
				
			$flg1=$this->Empattendencemodel->gettotalattendencestatusbyemp($employee_ID,$projectID,$managerID,$arrivaldate);
			$this->load->model('admin/Monthlyempattendenceapprovedmodel','Monthlyempattendenceapprovedmodel');
			   
			   $ans=$this->Monthlyempattendenceapprovedmodel->checkapprove($employee_ID,$arrivaldate);
			   if(!empty($ans)){
				 
               $flg2=$this->Monthlyempattendenceapprovedmodel->checkmanagerapprove_status($ans);				 
			   }
			   else{
			   $approved_manager=0;	   
               $flg2='<button type="button" class="btn btn-danger" onclick="approvedattendence(\''.$employee_ID.'\',\''.$approved_manager.'\',\''.$arrivaldate.'\')">Pending</button>';
			   } 			
			echo $flg.'#'.$flg1.'#'.$flg2;
			/*}*/			
		die;	
		}
		public function empattendencecreatedbymanager(){
			$data=array();
		   $this->load->model('admin/Empattendencemodel','Empattendencemodel');
			$this->load->model('admin/Phrmangmodel','Phrmangmodel');
			$data['empattendence']=$this->Empattendencemodel->getallempattendencebymanager();
			$data['advancedmng']=$this->Phrmangmodel->getAllhrManagers();
			 $data['advancedproj']=$this->Phrmangmodel->gethrProjects();
			 $data['advancedemp']=$this->Phrmangmodel->gethrEmployees();
         $name = "Employee Attendence by manager";
				 $getsitename=getsitename();
				 $this->layouts->set_title($getsitename . ' | ' . $name);
				 $this->layouts->render('admin/attendencecreatebymanager', $data, 'admin');		 
			
		}
		
		public function createempattendencebymanager(){
			
			
			
			$name ="";
			$portal_id="";
			$manager_id="";
			$project_id="";
			$from="";
			$to="";
			$arrival_date ="";
			$departure_date="";
			$employee_ID="";
			$arrival_time="";
            $departure_time="";	
            $project="";
            $project_head="";
            $client_ip_address=get_client_ip_server();			
			$manager_id=$this->input->post('mngrID');
			$employee_ID=$this->input->post('empprojmod');
			$project_id=$this->input->post('projhrmngr');
			$from=$this->input->post('join_date');
			$to=$this->input->post('join_date2');
			$arrival_time=$this->input->post('arrival_time');
			$departure_time=$this->input->post('departure_time');
			if(!empty($from)){
			$arrival_date=getdob($from);
			}
			if(!empty($to)){
			$departure_date= getdob($to);
			}
			$portal_id=get_emp_portalID($employee_ID);
			$name=get_employee_name($employee_ID);
			$project=get_project_name($project_id);
			$project_head=get_project_head_name($manager_id);
			 $data['employee_ID']=$employee_ID;
			 $data['portal_id']=$portal_id;
			 $data['name']=$name;
			 $data['arrival_date']=$arrival_date;
			 $data['arrival_time']=$arrival_time;
			 $data['departure_date']=$departure_date;
			 $data['departure_time']=$departure_time;
			 $data['client_ip_address']=$client_ip_address;
			 $data['attendence_status']='1';
			 $data['project_id']=$project_id;
			 $data['manager_id']=$manager_id;
			 $data['project']=$project;
			 $data['project_head']=$project_head;
			 $data['created_on']=date('Y-m-d');
			 if($this->session->userdata('admin_type') == 'manager'){
				 $data['attendence_created_by']=$manager_id;
			 }
			 else{
				 
				$data['attendence_created_by']='999'; 
			 }
			 $this->load->model('admin/Empattendencemodel','Empattendencemodel');
			 $lastID=$this->Empattendencemodel->empattendenceInsert($data);
				if(!empty($lastID))
				{
				 $this->session->set_flashdata('successmessage', 'You are successfully attended');	
				  redirect('admin/empattendencecreatedbymanager');	
				}	 
			
		}
		
		public function attendencecreatebymanagerdelete($id)
			{
				$id=base64_decode(urldecode($id));
				$this->load->model('admin/Empattendencemodel','Empattendencemodel');
		   
				$flg=$this->Empattendencemodel->deletecreatemanagerattendance($id);
				
			
				if (!empty($flg)) 
				{
					$this->session->set_flashdata('successmessage', ' Deleted successfully');
				} else 
				{
					$this->session->set_flashdata('errormessage', 'Oops! something went wrong. Please try again');
				}
				$redirect = $this->config->item('base_url') . 'admin/empattendencecreatedbymanager';
				redirect($redirect);	
		
			}

           public function adminapprovedempattendence(){
			   $data=array();		   
			   $empID="";
			   $statID="";
			   $project_id="";
			   $manager_id="";
			   $total_attendence="";
			   $remark="";
			   $arrivalDate="";
			  $empID=$this->input->post('empID');
			  $statID=$this->input->post('statID');
			  $project_id=$this->input->post('project_id');
			  $manager_id=$this->input->post('manager_id');
			  $total_attendence=$this->input->post('total_attendence');
			  $remark=$this->input->post('remark');
			  $arrivalDate=$this->input->post('arrivalDate');
			   $data['employee_ID']=$empID;
			   $data['project_id']=$project_id;
			   $data['manager_id']=$manager_id;
			   $data['total_attendence']=$total_attendence;
			   $data['remark']=$remark;
			   $data['approved_manager']=$statID;
			   $data['approve_date']=$this->input->post('arrivalDate');
			   $this->load->model('admin/Monthlyempattendenceapprovedmodel','Monthlyempattendenceapprovedmodel');
			   
			   $ans=$this->Monthlyempattendenceapprovedmodel->checkapprove($empID,$arrivalDate);
			 
			 
			   if(!empty($ans)){
				   
				   
				   
				echo $flg=$this->Monthlyempattendenceapprovedmodel->updateData($data,$ans);   
			   }
			   else{
				   
				echo $flg=$this->Monthlyempattendenceapprovedmodel->insertData($data);   
			   }
		   }			
	   
	   /* ================== Emp Attendence End ======================== */
	   /* ================== Employee Manager Details Start (sk) ========== */
	   
	   public function empmndetaillist()
	   {
		         $name = "";
			     $data = array(); 
				 $this->load->model('admin/Empmndtmodel','Empmndtmodel');
				 $this->load->model('admin/Phrmangmodel','Phrmangmodel');
				 $data['empmndt']=$this->Empmndtmodel->getEmpmndt();
				 $data['advancedmng']=$this->Phrmangmodel->getAllhrManagers();
				 $data['advancedproj']=$this->Phrmangmodel->gethrProjects();
				 $data['advancedemp']=$this->Phrmangmodel->gethrEmployees();
				 $name = "Employee Manager Details";
				 $getsitename=getsitename();
				 $this->layouts->set_title($getsitename . ' | ' . $name);
				 $this->layouts->render('admin/empmndetail_list', $data, 'admin');
		        

		   
	   }
	   public function empdetailsearchResult(){
		    $manager_id="";
			$project_id="";
			$employee_ID="";
			$manager_id=$this->input->post('mngrID');
			$employee_ID=$this->input->post('empprojmod');
			$project_id=$this->input->post('projhrmngr');
			$this->load->model('admin/Empmndtmodel','Empmndtmodel');
			$this->load->model('admin/Phrmangmodel','Phrmangmodel');
			$data['empmndt']=$this->Empmndtmodel->empdetailssearchResultbyhr($manager_id,$employee_ID,$project_id);
			    $data['advancedmng']=$this->Phrmangmodel->getAllhrManagers();
				 $data['advancedproj']=$this->Phrmangmodel->gethrProjects();
				 $data['advancedemp']=$this->Phrmangmodel->gethrEmployees();
				 $name = "Employee Manager Details";
				 $getsitename=getsitename();
				 $this->layouts->set_title($getsitename . ' | ' . $name);
				 $this->layouts->render('admin/empmndetail_list', $data, 'admin');
		   
	   }
	   
	   /* ================== Employee Manager Details End ========== */
	   
	     /* ================State Location section start(sk) ============= */
	   
	     // To show the form
	    public function locationform($id="")
		  {
			 
			 $this->load->model('admin/Statelocationmodel','Statelocationmodel');
			  $name = "";
			  $data = array(); 
			
			if (!empty($id)) 
			{
				$id = base64_decode(urldecode($id));
				
				$data['singlestate'] = $this->Statelocationmodel->getsinglestate($id);
				
			   
				$name = "Edit Location";
			} 
			else 
			{

				$name = "Add Location";
			} 
			$data['parentstate'] = $this->Statelocationmodel->getparentstate();
			$data['parentstatecode'] = $this->Statelocationmodel->getparentstatecode();
			$data['parentbranchname'] = $this->Statelocationmodel->getparentbranchname();
			$data['parentbranchcode'] = $this->Statelocationmodel->getparentbranchcode();
			$data['parentdeptname'] = $this->Statelocationmodel->getparentdeptname();
			$data['parentdeptcode'] = $this->Statelocationmodel->getparentdeptcode();
			$getsitename = getsitename();
			$this->layouts->set_title($getsitename . ' | ' . $name);
			$this->layouts->render('admin/location_add', $data, 'admin'); 
		  }
	     
		 // For insert
		 
		 public function locationCreate()
		 {
			 $this->load->model('admin/Statelocationmodel','Statelocationmodel');
			 $this->load->helper('security');
			 //$this->form_validation->set_rules('state_name', 'State Name', 'trim|required|xss_clean');
             //$this->form_validation->set_rules('city_name', 'City Name', 'trim|required|xss_clean');
			 
			 $db_value=$this->Statelocationmodel->getparentstate();
			
			 ##################################CHECK UNIQUE NESS STATE###################################
			 if ($this->input->post('unique_idcms') !== $this->input->post('state_name')) {
			 $type_name1 = str_replace(' ', '', strtolower($this->input->post('state_name'))); // form value
			 
			
			 $arrbalam = array();
            if (count($db_value) > 0) 
			{
                foreach ($db_value as $key => $tax_name2)
				{
                    $arrbalam[$key] = str_replace(' ', '', strtolower($tax_name2->state_name));
					
                }
            }
			
			 $is_unique = '';
            if (!empty($arrbalam))
				{
					if (in_array($type_name1, $arrbalam)) 
					{

						$is_unique = '|is_unique[state_location.state_name]';
					} 
					else 
					{

						$is_unique = '';
					}
                }
				
			$this->form_validation->set_rules('state_name', 'State Name', 'required' .  $is_unique);
			 }
			$this->form_validation->set_message('required', 'Please enter %s');
            $this->form_validation->set_message('is_unique', '%s already registered');
			######################################CHECK UNIQUE NESS END ############################ 
			###########################CHECK UNIQUE NESS STATE code###################################
			$db_value=$this->Statelocationmodel->getstatecode();
			
			 if ($this->input->post('unique_state_code') !== $this->input->post('state_code')) {
				// echo "gddg";
				// die;
			  $type_name1 = str_replace(' ', '', strtolower($this->input->post('state_code'))); // form value
			 
		
			 $arrbalam = array();
            if (count($db_value) > 0) 
			{
                foreach ($db_value as $key => $tax_name2)
				{
                    $arrbalam[$key] = str_replace(' ', '', strtolower($tax_name2->state_code));
					
                }
            }
			
			
			 $is_unique1 = '';
			
            if (!empty($arrbalam))
				{
					if (in_array($type_name1, $arrbalam)) 
					{

						$is_unique1 = '|is_unique[state_location.state_code]';
					} 
					else 
					{

						$is_unique1 = '';
					}
					
                }
				
			$this->form_validation->set_rules('state_code', 'State Code', 'required' .  $is_unique1);
			$this->form_validation->set_message('required', 'Please enter %s');
            $this->form_validation->set_message('is_unique', '%s already registered');
			 }
			
			
			######################################CHECK UNIQUE NESS END ############################ 
			
			###########################CHECK UNIQUE NESS Branch Name Start###################################
			$db_value=$this->Statelocationmodel->getbranchname();
			
			 if ($this->input->post('unique_city_name') !== $this->input->post('city_name')) {
				// echo "gddg";
				// die;
			  $type_name1 = str_replace(' ', '', strtolower($this->input->post('city_name'))); // form value
			 
		
			 $arrbalam = array();
            if (count($db_value) > 0) 
			{
                foreach ($db_value as $key => $tax_name2)
				{
                    $arrbalam[$key] = str_replace(' ', '', strtolower($tax_name2->city_name));
					
                }
            }
			
			
			 $is_unique2 = '';
			
            if (!empty($arrbalam))
				{
					if (in_array($type_name1, $arrbalam)) 
					{

						$is_unique2 = '|is_unique[state_location.city_name]';
					} 
					else 
					{

						$is_unique2= '';
					}
					
                }
				
			$this->form_validation->set_rules('city_name', 'Branch Name', 'required' .  $is_unique2);
			$this->form_validation->set_message('required', 'Please enter %s');
            $this->form_validation->set_message('is_unique2', '%s already registered');
			 }
			
			
			######################################CHECK UNIQUE NESS Branch Name END ############################   
			
			###########################CHECK UNIQUE NESS Branch Code Start###################################
			$db_value=$this->Statelocationmodel->getbranchcode();
			
			 if ($this->input->post('unique_branch_code') !== $this->input->post('branch_code')) {
				// echo "gddg";
				// die;
			  $type_name1 = str_replace(' ', '', strtolower($this->input->post('branch_code'))); // form value
			 
		
			 $arrbalam = array();
            if (count($db_value) > 0) 
			{
                foreach ($db_value as $key => $tax_name2)
				{
                    $arrbalam[$key] = str_replace(' ', '', strtolower($tax_name2->branch_code));
					
                }
            }
			
			
			 $is_unique3= '';
			
            if (!empty($arrbalam))
				{
					if (in_array($type_name1, $arrbalam)) 
					{

						$is_unique3= '|is_unique[state_location.branch_code]';
					} 
					else 
					{

						$is_unique3= '';
					}
					
                }
				
			$this->form_validation->set_rules('branch_code', 'Branch Code', 'required' .  $is_unique3);
			$this->form_validation->set_message('required', 'Please enter %s');
            $this->form_validation->set_message('is_unique3', '%s already registered');
			 }
			
			
			######################################CHECK UNIQUE NESS Branch Code END ############################
			
			###########################CHECK UNIQUE NESS Department Name Start###################################
			$db_value=$this->Statelocationmodel->getdeptname();
			
			 if ($this->input->post('unique_department_name') !== $this->input->post('department_name')) {
				// echo "gddg";
				// die;
			  $type_name1 = str_replace(' ', '', strtolower($this->input->post('department_name'))); // form value
			 
		
			 $arrbalam = array();
            if (count($db_value) > 0) 
			{
                foreach ($db_value as $key => $tax_name2)
				{
                    $arrbalam[$key] = str_replace(' ', '', strtolower($tax_name2->department_name));
					
                }
            }
			
			
			 $is_unique4= '';
			
            if (!empty($arrbalam))
				{
					if (in_array($type_name1, $arrbalam)) 
					{

						$is_unique4= '|is_unique[state_location.department_name]';
					} 
					else 
					{

						$is_unique4= '';
					}
					
                }
				
			$this->form_validation->set_rules('department_name', 'Department Name', 'required' .  $is_unique4);
			$this->form_validation->set_message('required', 'Please enter %s');
            $this->form_validation->set_message('is_unique4', '%s already registered');
			 }
			
			
			######################################CHECK UNIQUE NESS Department Names END ############################
			
			###########################CHECK UNIQUE NESS Department Code Start###################################
			$db_value=$this->Statelocationmodel->getdeptcode();
			
			 if ($this->input->post('unique_department_code') !== $this->input->post('department_code')) {
				// echo "gddg";
				// die;
			  $type_name1 = str_replace(' ', '', strtolower($this->input->post('department_code'))); // form value
			 
		
			 $arrbalam = array();
            if (count($db_value) > 0) 
			{
                foreach ($db_value as $key => $tax_name2)
				{
                    $arrbalam[$key] = str_replace(' ', '', strtolower($tax_name2->department_code));
					
                }
            }
			
			
			 $is_unique5= '';
			
            if (!empty($arrbalam))
				{
					if (in_array($type_name1, $arrbalam)) 
					{

						$is_unique5= '|is_unique[state_location.department_code]';
					} 
					else 
					{

						$is_unique5= '';
					}
					
                }
				
			$this->form_validation->set_rules('department_code', 'Department Code', 'required' .  $is_unique5);
			$this->form_validation->set_message('required', 'Please enter %s');
            $this->form_validation->set_message('is_unique5', '%s already registered');
			 }
			
			
			######################################CHECK UNIQUE NESS Department Code END ############################
			
			if ($this->form_validation->run() != FALSE) 
			{
				
				 
			 $id=$this->input->post('id');
		
				if(!empty($this->input->post('state_parent_id')))
				{
				 $arr['state_parent_id']=$this->input->post('state_parent_id');
				}
				else
				{
				 $arr['state_parent_id']="";	
				}
				if(!empty($this->input->post('state_name')))
				{
				 $arr['state_name']=$this->input->post('state_name');
				}
				else
				{
				 $arr['state_name']=$this->input->post('change_state_name');	
				}
				if(!empty($this->input->post('state_code')))
				{
				 $arr['state_code']=$this->input->post('state_code');
				}
				else
				{
				 $arr['state_code']=$this->input->post('change_state_code');	
				}
				
				if(!empty($this->input->post('city_name')))
				{
				 $arr['city_name']=$this->input->post('city_name');
				}
				else
				{
				 $arr['city_name']=$this->input->post('change_city_name');	
				}
				if(!empty($this->input->post('branch_code')))
				{
				 $arr['branch_code']=$this->input->post('branch_code');
				}
				else
				{
				 $arr['branch_code']=$this->input->post('change_branch_code');
				}
				if(!empty($this->input->post('department_name')))
				{
				 $arr['department_name']=$this->input->post('department_name');
				}
				else
				{
				 $arr['department_name']=$this->input->post('change_department_name');	
				}
				if(!empty($this->input->post('department_code')))
				{
				 $arr['department_code']=$this->input->post('department_code');
				}
				else
				{
				 $arr['department_code']=$this->input->post('change_department_code');	
				}
			
				$flg=$this->Statelocationmodel->insertState($arr,$id);
		   
			 if (!empty($flg)) 
				{
					
						$this->session->set_flashdata('successmessage', 'Location Added Successfully');  
					  
						$redirect=site_url('admin/location_list');
						redirect($redirect);
					
				} 
				else 
				{
					$this->session->set_flashdata('errormessage', 'Oops! Something went wrong');
					$this->session->flashdata('errormessage');
					$redirect=site_url('admin/location_list');
					redirect($redirect);
				}
            }
            else{
				$data=array();
				$id="";
				$id=$this->input->post('id');
				if (!empty($id)) 
			{
				$id = base64_decode(urldecode($id));
				
				$data['singlestate'] = $this->Statelocationmodel->getsinglestate($id);
				
			   
				$name = "Edit Location";
			}
            else{			
				
				$name = "Add Location";
			}
            $data['parentstate'] = $this->Statelocationmodel->getparentstate(); 
			$getsitename = getsitename();
			$this->layouts->set_title($getsitename . ' | ' . $name);
			$this->layouts->render('admin/location_add', $data, 'admin'); 
			}			
	     }
		 
		 //List Page
		 
		  public function locationlist()
		   {
					 $name = "";
					 $data = array(); 
					 $this->load->model('admin/Statelocationmodel','Statelocationmodel');
					 $data['locationlist']=$this->Statelocationmodel->getallstate();
					 $name = "State Location List";
					 $getsitename=getsitename();
					 $this->layouts->set_title($getsitename . ' | ' . $name);
					 $this->layouts->render('admin/location_list', $data, 'admin');
				 
		   }
		 
		  // delete
		
		 public function locationdelete($id)
			{
				$id=base64_decode(urldecode($id));
				$this->load->model('admin/Statelocationmodel','Statelocationmodel');
		   
				$flg=$this->Statelocationmodel->statedelete($id);
				
			
				if (!empty($flg)) 
				{
					$this->session->set_flashdata('successmessage', ' Deleted successfully');
				} else 
				{
					$this->session->set_flashdata('errormessage', 'Oops! something went wrong. Please try again');
				}
				$redirect = $this->config->item('base_url') . 'admin/location_list';
				redirect($redirect);	
		
			}			
	   /* ================ State Location section End  ============= */
	   
	   /*=================== Leave Approve section Start(Sk) ================ */
	   
	   
	    public function leavecontentcreateform($id=1)  // To show the from
		{
			  //$id=$this->input->post('id');
			     $name = "";
			     $data = array(); 
				 $this->load->model('admin/Leavecontentmodel','leavecontentmodel');
				 
		 if (!empty($id)) 
			{
				//$id = base64_decode(urldecode($id));
				
				
				$data['sinleavecontent'] = $this->leavecontentmodel->getLeavecontentID($id);
				
				
			   
				$name = "Edit Leave Content";
			} 
			else 
			{

				$name = "Add Leave Content";
			} 
			
			$getsitename = getsitename();
			$this->layouts->set_title($getsitename . ' | ' . $name);
			$this->layouts->render('admin/leavecontentform', $data, 'admin'); 
				 
				 
			
		}
		
		public function leavecontentCreateadmin($id=NULL)
           {
			 $this->load->model('admin/Leavecontentmodel','leavecontentmodel');
			 $this->load->helper('security');
			  		  
				$id=$this->input->post('id');
				if(!empty($this->input->post('title')))
				{
					 $arr['title']=$this->input->post('title');
				}
					else
					{
					 $arr['title']="";	
					}
					
					if(!empty($this->input->post('content')))
					{
					 $arr['content']=$this->input->post('content');
					}
					else
					{
					 $arr['content']="";	
					}
					
				$flg=$this->leavecontentmodel->insertData($arr,$id);
			
				if (!empty($flg)) 
				{
					
					$name = "";
			     $data = array(); 
				$data['sinleavecontent'] = $this->leavecontentmodel->getLeavecontentID($id);
				
					 if(!empty($id))
					  {
						$this->session->set_flashdata('successmessage', 'Project Update successfully');
					  }
					  else
					  {
						$this->session->set_flashdata('successmessage', 'Project Added successfully');  
					  }
						//$redirect=site_url('admin/leavecontentform');
						//redirect($redirect);
						
						$getsitename = getsitename();
			           $this->layouts->set_title($getsitename . ' | ' . $name);
			           $this->layouts->render('admin/leavecontentform', $data, 'admin');
					
				} 
				else 
				{
					$this->session->set_flashdata('errormessage', 'Oops! Something went wrong');
					$this->session->flashdata('errormessage');
					$redirect=site_url('admin/leavecontentform');
					redirect($redirect);
				}

	       
				
			 
				
	        }
	   
	    public function leaveappfrom($id=NULL)  // To show the from
		{
			  
			     $name = "";
			     $data = array(); 
				 $this->load->model('front/Leavemodel','leavemodel');
				 
		 if (!empty($id)) 
			{
				$id = base64_decode(urldecode($id));
				
				
				$data['sinleavepolicy'] = $this->leavemodel->getLeaveID($id);
				
			   
				$name = "Edit Leave Approve";
			} 
			else 
			{

				$name = "Leave Approve";
			} 
			
			$getsitename = getsitename();
			$this->layouts->set_title($getsitename . ' | ' . $name);
			$this->layouts->render('admin/leave_approve', $data, 'admin'); 
				 
				 
			
		}
		
		public function leaveapplylist() // list page for leave apply
		{
			$name = "";
			$data = array();
			$this->load->model('front/Leavemodel','leavemodel');
			$this->load->model('admin/Phrmangmodel','Phrmangmodel');
			$data['leaveapplylist']=$this->leavemodel->getleaveAll();
			$data['advancedmng']=$this->Phrmangmodel->getAllhrManagers();
			$data['advancedproj']=$this->Phrmangmodel->gethrProjects();
			$data['advancedemp']=$this->Phrmangmodel->gethrEmployees();
			$name = "Leave Apply List";
			$getsitename=getsitename();
			$this->layouts->set_title($getsitename . ' | ' . $name);
		    $this->layouts->render('admin/leaveapply_list', $data, 'admin');
		}
		
		public function leaveapplyCreate($id=NULL) // for create and edit
		{
			$leaveID=$this->input->post('leaveID');
			
			$this->load->model('front/Leavemodel','leavemodel');
			   
			   $this->load->helper('security');
			   $id=$this->input->post('id');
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
					if(!empty($this->input->post('num_recommend_day')))
					{
					 $arr['num_recommend_day']=$this->input->post('num_recommend_day');
					}
					else
					{
					 $arr['num_recommend_day']="";	
					}
					if(!empty($this->input->post('num_approved_day')))
					{
					 $arr['num_approved_day']=$this->input->post('num_approved_day');
					}
					else
					{
					 $arr['num_approved_day']="";	
					}
					if(!empty($this->input->post('approved_status')))
					{
					 $arr['approved_status']=$this->input->post('approved_status');
					}
					else
					{
					 $arr['approved_status']="";	
					}
					
					if(!empty($this->input->post('employee_ID')))
					{
					 $arr['employee_ID']=$this->input->post('employee_ID');
					}
					else
					{
					 $arr['employee_ID']="";	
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
					if(!empty($this->input->post('portal_id')))
					{
					 $arr['portal_id']=$this->input->post('portal_id');
					}
					else
					{
					 $arr['portal_id']="";	
					}
					
					checkapprovedstatusempleave($arr['approved_status'],$leaveID);
					
					$flg=$this->leavemodel->insertLeave($arr,$leaveID);
					if(!empty($flg)){
					###################### SEND MAIL LEAVE STATUS EMPLOYEE #######################
					$approved_status="";
					if($arr['approved_status']==2){
					  $approved_status='Canceled';	
					}
					if($arr['approved_status']==1){
					  $approved_status='Approved';	
					}
					if($arr['approved_status']==3){
					  $approved_status='Rejected';	
					}
					   $leavebalance=leaveBlance( $arr['employee_ID']);
						$employeemail=get_project_employeemail($arr['employee_ID']);
						if($arr['approved_status']==1){
						 $message=" Hi ".$arr['name']." your leave has been approved ";
						}
						if($arr['approved_status']==2){
						
                           $message=" Hi ".$arr['name']." your leave has been Canceled ";						
						}
						if($arr['approved_status']==3){
						 $message=" Hi ".$arr['name']." your leave has not been approved .Please contact Your Project Manager For details ";
						}
						 $message.="<p>From ".$arr['From_Date']."  to ".$arr['To_Date']."</p> ";
						 $message .="<p style=\"border: 1px solid #f0f0f0;padding: 12px;background-color: #f0f0f0;\"><strong style=\"display:block;\">For : </strong> " . $arr['leave_des'] . "</p>";
						 $message .="<p style=\"border: 1px solid #f0f0f0;padding: 12px;background-color: #f0f0f0;\"><strong style=\"display:block;\" >Balance Leave : </strong> " . $leavebalance . "</p>";
						 $message .="<p style=\"border: 1px solid #f0f0f0;padding: 12px;background-color: #f0f0f0;\"><strong style=\"display:block;\" >Num of Applied Leave : </strong> " . $arr['num_working_day'] . "</p>";
						 $message .="<p style=\"border: 1px solid #f0f0f0;padding: 12px;background-color: #f0f0f0;\"><strong style=\"display:block;\" >Num of Approved Leave : </strong> " . $arr['num_approved_day'] . "</p>";
						 $message .="<p style=\"border: 1px solid #f0f0f0;padding: 12px;background-color: #f0f0f0;\"><strong style=\"display:block;\" >Num of Leave without Pay : </strong> " . $arr['num_recommend_day'] . "</p>";
						 $message .="<p> Regards ,</p> ";
			             $message .=" <p> RTNS PORTAL </p>";
						 $maildata['message'] =$message;    
						 $maildata['email'] = $employeemail;
						 $maildata['adminemail'] = get_admin_email();			 
						 $maildata['subject'] ="Leave Application Reply From " .$arr['project_head'].  " "; 
						 $maildata['heading']="Leave Application Approved Status ";
						 empleave_mail($maildata);
                    ###################### SEND MAIL LEAVE STATUS EMPLOYEE END #######################					
						
					$this->session->set_flashdata('successmessage', ' Leave status change successfully');
					$redirect = $this->config->item('base_url') . 'admin/leaveapplylist';
				    redirect($redirect);
					}
			
		}
		
		public function empleaveapproveResultbymngr(){
			$this->load->model('front/Leavemodel','leavemodel');
			$this->load->model('admin/Phrmangmodel','Phrmangmodel');
			$manager_id="";
			$project_id="";
			$employee_ID="";
			$from="";
			$to="";
			$leavefromdate="";
			$leavetodate="";
			$manager_id=$this->input->post('mngrID');
			$employee_ID=$this->input->post('empprojmod');
			$project_id=$this->input->post('projhrmngr');
			$from=$this->input->post('join_date');
			$to=$this->input->post('join_date2');
			if(!empty($from)){
			$leavefromdate=getdob($from);
			}
			if(!empty($to)){
			$leavetodate= getdob($to);
			}
			$data['advancedmng']=$this->Phrmangmodel->getAllhrManagers();
			$data['advancedproj']=$this->Phrmangmodel->gethrProjects();
			$data['advancedemp']=$this->Phrmangmodel->gethrEmployees();
			$data['leaveapplylist']=$this->leavemodel->ManagerapproveleaveResultbyhr($manager_id,$employee_ID,$project_id,$leavefromdate,$leavetodate);
			$name = "Leave Apply List";
			$getsitename=getsitename();
			$this->layouts->set_title($getsitename . ' | ' . $name);
		    $this->layouts->render('admin/leaveapply_list', $data, 'admin');
			
			
		}
	   
	  /*=================== Leave Approve section End ================ */ 
	  
	   /* ================ Another leave section(Manage Leave start)============== */
	  public function manageleave()  // for list page
		{
			
			         $name = "";
					 $data = array(); 
					 $this->load->model('admin/Manageleavemodel','manageleavemodel');
					 $data['manageleavelist']=$this->manageleavemodel->getManageleaveAll();
					 $name = "Manage Leave List";
					 $getsitename=getsitename();
					 $this->layouts->set_title($getsitename . ' | ' . $name);
					 $this->layouts->render('admin/manageleave', $data, 'admin');
			
		}
		
		public function manageleave_add()
		{
			checkmanageleaveaddstatus();
			$data = array(); 
			$this->load->model('admin/Manageleavemodel','manageleavemodel');
			$this->manageleavemodel->getManageleaveAdd();
			 $data['manageleavelist']=$this->manageleavemodel->getManageleaveAll();
			 $this->session->set_flashdata('successmessage', 'Monthly leave Added Successfully');
			 $redirect=site_url('admin/manageleave');
			 redirect($redirect);
		}
		
	  /* ================ Another leave section(Manage Leave End)============== */
	  /* ================== Notice section start(sk) ====================== */
	  
	   public function noticeform($id=NULL)  // To show the from
		{
			admin_authenticate();  
			     $name = "";
			     $data = array(); 
				$this->load->model('admin/Noticemodel','noticemodel');
				 
		 if (!empty($id)) 
			{
				$id = base64_decode(urldecode($id));
				
				
				$data['singlenotice'] = $this->noticemodel->getsingleNotice($id);
				
			   
				$name = "Edit Notice";
			} 
			else 
			{

				$name = "Add Notice";
			} 
			
			$getsitename = getsitename();
			$this->layouts->set_title($getsitename . ' | ' . $name);
			$this->layouts->render('admin/notice_add', $data, 'admin'); 
				 
				 
			
		}
		
		public function noticeCreate($id=NULL)  // for insert and edit
		{
			admin_authenticate();
			$leaveID=$this->input->post('leaveID');
			
			$this->load->model('admin/Noticemodel','noticemodel');
			   
			   $this->load->helper('security');
			   $id=$this->input->post('id');
				 if(!empty($this->input->post('notice_name')))
					{
					 $arr['notice_name']=$this->input->post('notice_name');
					}
					else
					{
					 $arr['notice_name']="";	
					}
				 if(!empty($this->input->post('notice_des')))
					{
					 $arr['notice_des']=$this->input->post('notice_des');
					}
					else
					{
					 $arr['notice_des']="";	
					}
                 if(!empty($this->input->post('notice_date')))
					{
					 $arr['notice_date']=getjoindate($this->input->post('notice_date')); //function comes from dateaccount helper
					}
					else
					{
					 $arr['notice_date']="";	
					}
                 if(!empty($this->input->post('notice_status')))
					{
					 $arr['notice_status']=$this->input->post('notice_status');
					}
					else
					{
					 $arr['notice_status']="";	
					}
                  $arr['created_on']=date('Y-m-d');	
				  
				  
                 $flg=$this->noticemodel->insertData($arr,$id);
		   
			 if (!empty($flg)) 
				{
					
						$this->session->set_flashdata('successmessage', 'Notice Added Successfully');  
					  
						$redirect=site_url('admin/notice_list');
						redirect($redirect);
					
				} 
				else 
				{
					$this->session->set_flashdata('errormessage', 'Oops! Something went wrong');
					$this->session->flashdata('errormessage');
					$redirect=site_url('admin/notice_list');
					redirect($redirect);
				}				  
			     
		}
		
		public function noticelist()   // for list page
		{
			
			          admin_authenticate();
			         $name = "";
					 $data = array(); 
					 $this->load->model('admin/Noticemodel','noticemodel');
					 $data['allNoticelist']=$this->noticemodel->getallNotice();
					 $name = "Manage Notice List";
					 $getsitename=getsitename();
					 $this->layouts->set_title($getsitename . ' | ' . $name);
					 $this->layouts->render('admin/notice_list', $data, 'admin');
			
		}
		
		public function noticedelete($id)
		{
			$id=base64_decode(urldecode($id));
				$this->load->model('admin/Noticemodel','noticemodel');
		   
				$flg=$this->noticemodel->deleteNotice($id);
				
			
				if (!empty($flg)) 
				{
					$this->session->set_flashdata('successmessage', ' Notice Deleted successfully');
				} else 
				{
					$this->session->set_flashdata('errormessage', 'Oops! something went wrong. Please try again');
				}
				$redirect = $this->config->item('base_url') . 'admin/notice_list';
				redirect($redirect);	
			
		}
	  
	  /* =================== Notice section End =========================== */
	
	/* =================== Manager ATTENDENCE section START =========================== */
	   public function createmanagerattendence(){
		   
		   		   
		   $this->load->model('admin/Managerattendencemodel','Managerattendencemodel');	
	       $data=array();
		   if($this->input->post('mode')=='arrivalentry')
           {
	   
	   
				 $data['manager_id']=$this->input->post('manager_id');
				 $data['employee_ID']=$this->input->post('employee_ID');
				 $data['manager_name']=$this->input->post('manager_name');
				 $data['arrival_time']=$this->input->post('arrival_time');
				 $data['departure_time']=$this->input->post('departure_time');
				 $data['client_ip_address']=$this->input->post('client_ip_address');
				 $data['arrival_date']=date('Y-m-d');
				 $data['created_on']=date('Y-m-d');
		 
		         $lastmngID=$this->Managerattendencemodel->ManagerattendenceInsert($data);
		 
                  if(!empty($lastmngID))
	              {
	                   echo 1;	
	              }
            }
			if(!empty($this->input->post('manager_attendenceID')) && $this->input->post('mode')=='departureentry')
   {
	    $empstatus=$this->Managerattendencemodel->managerattendenceStatus($this->input->post('manager_attendenceID'));
		
		 if($empstatus->attendence_status!=1)
		 {	 
         $data['manager_id']=$this->input->post('manager_id');
		 $data['employee_ID']=$this->input->post('employee_ID');
		 $data['manager_attendenceID']=$this->input->post('manager_attendenceID');
		 $data['manager_name']=$this->input->post('manager_name');
		 $data['departure_time']=$this->input->post('departure_time');
		 $data['attendence_status']='1';
		 $data['departure_date']=date('Y-m-d');	
         $lastID=$this->Managerattendencemodel->managerattendenceUpdate($data,$this->input->post('manager_attendenceID'));	

         if(!empty($lastID))
	     {
	           echo 1;	
	     }
         }
         if($empstatus->attendence_status==1)
		 {	

            echo 2;		 

		 }
		   
	   }
	   
	   }
	   
	   
	   
	   public function managerattendencelist()
		{
			admin_authenticate();
			
			$this->load->model('admin/Managerattendencemodel','Managerattendencemodel');
			    $name = "";

			     $data = array(); 
				 $this->load->model('admin/Managerattendencemodel','Managerattendencemodel');
				 $this->load->model('admin/Phrmangmodel','Phrmangmodel');
				 $data['managerattendence']=$this->Managerattendencemodel->getallmanagerattendence();
				 $data['advancedmng']=$this->Phrmangmodel->getAllhrManagers();
				 $data['advancedproj']=$this->Phrmangmodel->gethrProjects();
				 $data['advancedemp']=$this->Phrmangmodel->gethrEmployees();
				 $name = "Manager Attendence";
				 $getsitename=getsitename();
				 $this->layouts->set_title($getsitename . ' | ' . $name);
				 $this->layouts->render('admin/managerattendence_list', $data, 'admin');
				 
			
		}
		
		public function checkmanagerUniquestatus(){
			
		$managerID="";
		$statID="";
        $this->load->model('admin/Managerattendencemodel','Managerattendencemodel');
		$managerID=$this->input->post('managerID');
        $statID=$this->input->post('statID'); 
         $flg=$this->Managerattendencemodel->updatemanagerstatus($managerID,$statID); 		
			echo $flg;
			die;
			
		}
		
		public function checkUniquestatusbymsngradmin(){
		$manager_attendenceID="";
		$attendence_status="";
		$employee_ID="";
		$managerID="";
		$arrivaldate="";
        $this->load->model('admin/Managerattendencemodel','Managerattendencemodel');
		$manager_attendenceID=$this->input->post('manager_attendenceID');
        $attendence_status=$this->input->post('attendence_status');
        $employee_ID=$this->input->post('employee_ID');
        $managerID=$this->input->post('managerID'); 
        $arrivaldate=$this->input->post('arrivaldate');		
         $flg=$this->Managerattendencemodel->updateempstatusbymngradmin($manager_attendenceID,$attendence_status); 		
			/*if(!empty($flg)){*/
				
			$flg1=$this->Managerattendencemodel->gettotalattendencestatusbymanager($employee_ID,$managerID,$arrivaldate);	
			echo $flg.'#'.$flg1;
			/*}*/			
		die;	
		}							
		
		public function managerattendenceApprovebyadmin(){
		 $this->load->model('admin/Managerattendencemodel','Managerattendencemodel');
		 $this->load->model('admin/Phrmangmodel','Phrmangmodel');
		 $data['managerattendence']=$this->Managerattendencemodel->groupgetallmanagerattendence();
		 $data['advancedmng']=$this->Phrmangmodel->getAllhrManagers();
		 $data['advancedproj']=$this->Phrmangmodel->gethrProjects();
		 $data['advancedemp']=$this->Phrmangmodel->gethrEmployees();
		 $getsitename=getsitename();
		 $name = "Manager Attendence";
		 $this->layouts->set_title($getsitename . ' | ' . $name);
		 $this->layouts->render('admin/adminapprove_list', $data, 'admin');
			
			
		}
		
		public	function getCalendermanager()
       {
	   
	   $year="";
	   $month="";
	   $empID="";
	   $year=$this->input->post('year');
	   $month=$this->input->post('month');
	   $empID=$this->input->post('empid');
       $dateYear = ($year != '')?$year:date("Y");
       $dateMonth = ($month != '')?$month:date("m");
       $date = $dateYear.'-'.$dateMonth.'-01';
       $currentMonthFirstDay = date("N",strtotime($date));
       $totalDaysOfMonth = cal_days_in_month(CAL_GREGORIAN,$dateMonth,$dateYear);
       $totalDaysOfMonthDisplay = ($currentMonthFirstDay == 7)?($totalDaysOfMonth):($totalDaysOfMonth + $currentMonthFirstDay);
       $boxDisplay = ($totalDaysOfMonthDisplay <= 35)?35:42;
?>
    <div id="calender_section">
	<input type="text" name="empID" id="empID" value="<?php echo $empID ;?>" />
        <h2>
            <a href="javascript:void(0);" onclick="getCalendar('calendar_div','<?php echo date("Y",strtotime($date.' - 1 Month')); ?>','<?php echo date("m",strtotime($date.' - 1 Month')); ?>');">&lt;&lt;</a>
            <select name="month_dropdown" class="month_dropdown dropdown"><?php echo getAllMonths($dateMonth); ?></select>
            <select name="year_dropdown" class="year_dropdown dropdown"><?php echo getYearList($dateYear); ?></select>
            <a href="javascript:void(0);" onclick="getCalendar('calendar_div','<?php echo date("Y",strtotime($date.' + 1 Month')); ?>','<?php echo date("m",strtotime($date.' + 1 Month')); ?>');">&gt;&gt;</a>
        </h2>
        <div id="event_list" class="none"></div>
        <div id="calender_section_top">
            <ul>
                <li>Sun</li>
                <li>Mon</li>
                <li>Tue</li>
                <li>Wed</li>
                <li>Thu</li>
                <li>Fri</li>
                <li>Sat</li>
            </ul>
        </div>
        <div id="calender_section_bot">
            <ul>
            <?php 
                $dayCount = 1; 
                for($cb=1;$cb<=$boxDisplay;$cb++){
                    if(($cb >= $currentMonthFirstDay+1 || $currentMonthFirstDay == 7) && $cb <= ($totalDaysOfMonthDisplay)){
                        //Current date
                        $currentDate = $dateYear.'-'.$dateMonth.'-'.$dayCount;
                        $eventNum = 0;
						$result=get_attendence_by_manager($currentDate,$empID);
                        //Include db configuration file
                      
                        //Get number of events based on the current date
                        
                        //Define date cell color
                        if(!empty($result)){
							if($result->attendence_status==1){
                            echo '<li date="'.$currentDate.'" class="light_sky date_cell">';
							echo '<span id="dt'.$result->manager_attendenceID.'">P</span><br/>';
							}
							if($result->attendence_status==0){
								
							echo '<li date="'.$currentDate.'" class="light_red date_cell">';
							echo '<span id="dt'.$result->manager_attendenceID.'">A</span><br/>';	
							}
							if($result->arrival_time!='LEAVE' && $result->arrival_time!='LWP' ){
							echo '<span> IN:' .$result->arrival_time. '</span>';
							echo '<span>OUT:'.$result->departure_time .'</span>';
						   }
						   if($result->arrival_time=='LEAVE' || $result->arrival_time=='LWP' ){
							echo '<span> Staus:' .$result->arrival_time. '</span>';
							echo '<span>&nbsp;</span>';
						   }
                        }else{
                            echo '<li date="'.$currentDate.'" class="date_cell">';
							
							
                        }
                        //Date cell
                        echo '<span>';
                        echo $dayCount;
                        echo '</span>';
                        
                        //Hover event popup
                        echo '<div id="date_popup_'.$currentDate.'" class="date_popup_wrap none">';
                        echo '<div class="date_window">';
                        echo '<div class="popup_event">Manager</div>';
						if(!empty($result)){
						echo '<p id="dm'.$result->manager_attendenceID.'">';
                        echo (!empty($result))?'<a href="javascript:;" onclick="getEventsmanageradmin(\''.$result->manager_attendenceID.'\',\''.$result->attendence_status.'\',\''.$result->employee_ID .'\',\''.$result->manager_id   .'\',\''.$result->arrival_date   .'\');">Change status </a>':'';
						echo '</p>';
						}
                        echo '</div></div>';
                        
                        echo '</li>';
                        $dayCount++;
            ?>
            <?php }else{ ?>
                <li><span>&nbsp;</span></li>
            <?php } } ?>
            </ul>
        </div>
    </div>
    <script type="text/javascript">
        
        
        function getEventsmanageradmin(manager_attendenceID,attendence_status,employee_ID,managerID,arrivaldate){
			
			//alert(attendence_status);
			//alert(employee_ID);
			//alert(projectID);
			//alert(managerID);
			
			$.post('<?php echo base_url().'admin/checkUniquestatusbymsngradmin' ?>',
			{
	      manager_attendenceID : manager_attendenceID,
	      attendence_status : attendence_status,
		  employee_ID       :employee_ID, 
		  managerID         :managerID,
		  arrivaldate         :arrivaldate
		
			},function(data,status)
			{
               //alert(data);
                if(data){
					
					var datam=data.split("#");
					//alert(datam[0]);
					if(datam[0]==1){
					$("#dt"+manager_attendenceID).parent('li').removeClass('light_red');	
					$("#dt"+manager_attendenceID).parent('li').addClass('light_sky');
					
                    $("#dt"+manager_attendenceID).html('P'); 					
					$("#dm"+manager_attendenceID).html('<a href="javascript:;" onclick="getEventsmanageradmin('+manager_attendenceID+','+datam[0]+','+employee_ID+','+managerID+','+arrivaldate+');">Change status </a>');	
					$("#abc"+managerID).find('td:eq(4)').html(datam[1]);
					}
					if(datam[0]==0){
						$("#dt"+manager_attendenceID).parent('li').removeClass('light_sky');
						$("#dt"+manager_attendenceID).parent('li').addClass('light_red');
						$("#dt"+manager_attendenceID).html('A'); 					
					    $("#dm"+manager_attendenceID).html('<a href="javascript:;" onclick="getEventsmanageradmin('+manager_attendenceID+','+datam[0]+','+employee_ID+','+managerID+','+arrivaldate+');">Change status </a>');
						$("#abc"+managerID).find('td:eq(4)').html(datam[1]);
					}
					
					
	
                 }
					else
					{
					alert('Property Not Inserted Into The System');	
					}
				});
            /*$.ajax({
                type:'POST',
                url:'functions.php',
                data:'func=getEvents&date='+date,
                success:function(html){
                    $('#event_list').html(html);
                    $('#event_list').slideDown('slow');
                }
            });*/
        }
        
        
        
        $(document).ready(function(){
            $('.date_cell').mouseenter(function(){
                date = $(this).attr('date');
                $(".date_popup_wrap").fadeOut();
                $("#date_popup_"+date).fadeIn();    
            });
            $('.date_cell').mouseleave(function(){
                $(".date_popup_wrap").fadeOut();        
            });
            $('.month_dropdown').on('change',function(){
                getCalendar('calendar_div',$('.year_dropdown').val(),$('.month_dropdown').val());
            });
            $('.year_dropdown').on('change',function(){
                getCalendar('calendar_div',$('.year_dropdown').val(),$('.month_dropdown').val());
            });
            $(document).click(function(){
                $('#event_list').slideUp('slow');
            });
        });
    </script>
    
<?php
}

public function adminapprovedmanagerattendence(){
			   $data=array();		   
			   $empID="";
			   $statID="";
			   $project_id="";
			   $manager_id="";
			   $total_attendence="";
			   $remark="";
			   $arrivalDate="";
			  $empID=$this->input->post('empID');
			  $statID=$this->input->post('statID');
			  $project_id=$this->input->post('project_id');
			  $manager_id=$this->input->post('manager_id');
			  $total_attendence=$this->input->post('total_attendence');
			  $remark=$this->input->post('remark');
			  $arrivalDate=$this->input->post('arrivalDate');
			   $data['employee_ID']=$empID;
			   $data['project_id']=$project_id;
			   $data['manager_id']=$manager_id;
			   $data['total_attendence']=$total_attendence;
			   $data['remark']=$remark;
			   $data['approved_manager']=$statID;
			   $data['approve_date']=$this->input->post('arrivalDate');
			   $this->load->model('admin/Monthlyempattendenceapprovedmodel','Monthlyempattendenceapprovedmodel');
			   
			   $ans=$this->Monthlyempattendenceapprovedmodel->checkapprove($empID,$arrivalDate);
			 
			 
			   if(!empty($ans)){
				   
				   
				   
				echo $flg=$this->Monthlyempattendenceapprovedmodel->updateDatamanager($data,$empID);   
			   }
			   else{
				   
				echo $flg=$this->Monthlyempattendenceapprovedmodel->insertDatamanager($data);   
			   }
		   }
	
	/* =================== Manager ATTENDENCE section END =========================== */
	
	/* =================== Manager Leave section START =========================== */
	      public function createmanagerleave(){
		  $this->load->model('admin/Managerleavemodel','Managerleavemodel');	
	       $arr=array();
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
						
			if(!empty($this->input->post('manager_id')))
			{
			$arr['manager_id']=$this->input->post('manager_id');
			}
			else
			{
			 $arr['manager_id']="";	
			}
			
					
					if(!empty($this->input->post('manager_name')))
					{
					 $arr['manager_name']=$this->input->post('manager_name');
					}
					else
					{
					 $arr['manager_name']="";	
					}
			
			$arr['apply_date']=date("Y-m-d");
			
			$flg=$this->Managerleavemodel->insertmanagerLeave($arr);
			if (!empty($flg)){
				
				echo 1;
			} 
		  }
		  
		  public function projectmanagerlistleave(){
			  
			$this->load->model('admin/Managerleavemodel','Managerleavemodel');
            $this->load->model('admin/Phrmangmodel','Phrmangmodel');
                 $data['managerleave']=$this->Managerleavemodel->getmanagerAllleave();
				 $data['advancedmng']=$this->Phrmangmodel->getAllhrManagers();
				 $data['advancedproj']=$this->Phrmangmodel->gethrProjects();
				 $data['advancedemp']=$this->Phrmangmodel->gethrEmployees();
				 $name = "Manager LEAVE";
				 $getsitename=getsitename();
				 $this->layouts->set_title($getsitename . ' | ' . $name);
				 $this->layouts->render('admin/leaveapplymanager_list', $data, 'admin');			
			  
		  }
		  
		   public function managerleaveappfrom($id=NULL)  // To show the from
		{
			  
			     $name = "";
			     $data = array(); 
				 $this->load->model('admin/Managerleavemodel','Managerleavemodel');
				 
		 if (!empty($id)) 
			{
				$id = base64_decode(urldecode($id));
				
				
				$data['sinleavepolicy'] = $this->Managerleavemodel->getmanagerLeaveID($id);
				
			   
				$name = "Edit Manager Leave Approve";
			} 
			else 
			{

				$name = "Manager Leave Approve";
			} 
			
			$getsitename = getsitename();
			$this->layouts->set_title($getsitename . ' | ' . $name);
			$this->layouts->render('admin/managerleave_approve', $data, 'admin'); 
				 
				 
			
		}
		
		public function managerleaveapplyCreate($id=NULL) // for create and edit
		{
			$managerleave_ID=$this->input->post('managerleave_ID');
			
			$this->load->model('admin/Managerleavemodel','Managerleavemodel');
			   
			   $this->load->helper('security');
			   $id=$this->input->post('id');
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
					if(!empty($this->input->post('num_recommend_day')))
					{
					 $arr['num_recommend_day']=$this->input->post('num_recommend_day');
					}
					else
					{
					 $arr['num_recommend_day']="";	
					}
					if(!empty($this->input->post('num_approved_day')))
					{
					 $arr['num_approved_day']=$this->input->post('num_approved_day');
					}
					else
					{
					 $arr['num_approved_day']="";	
					}
					if(!empty($this->input->post('approved_status')))
					{
					 $arr['approved_status']=$this->input->post('approved_status');
					}
					else
					{
					 $arr['approved_status']="";	
					}
					
					if(!empty($this->input->post('employee_ID')))
					{
					 $arr['employee_ID']=$this->input->post('employee_ID');
					}
					else
					{
					 $arr['employee_ID']="";	
					}
					
					if(!empty($this->input->post('manager_id')))
					{
					 $arr['manager_id']=$this->input->post('manager_id');
					}
					else
					{
					 $arr['manager_id']="";	
					}
					
					
					if(!empty($this->input->post('manager_name')))
					{
					 $arr['manager_name']=$this->input->post('manager_name');
					}
					else
					{
					 $arr['manager_name']="";	
					}
						
					
					
					$flg=$this->Managerleavemodel->insertLeave($arr,$managerleave_ID);
					if(!empty($flg)){
						
					$this->session->set_flashdata('successmessage', ' Leave status change successfully');
					$redirect = $this->config->item('base_url') . 'admin/projectmanagerlistleave';
				    redirect($redirect);
					}
			
		}
	/* =================== Manager Leave section END =========================== */
	
	/* =================== FIELD WORK SCHEDULE  section START =========================== */
	
	   public function fieldworkassingcreate(){
		   
		$this->load->model('admin/Fieldworkschedulemanagermodel','Fieldworkschedulemanager');
        $this->load->model('admin/employeemodel');		
		   //echo pr($this->input->post());
		   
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
        $workschedule_status="";
       $data=array();
	   $sinempinfo="";
	   $sinempinfo=sinempinfo($this->input->post('employee_ID'));
	   $data['employee_ID']=$this->input->post('employee_ID');
       $data['state_name']=$this->input->post('state');
       $data['branch_name']=$this->input->post('city');
       $data['employee_name']=$sinempinfo->name;
       $data['employee_code']=$sinempinfo->ecode;
       $data['project_id']=$this->input->post('project_id');
       $data['manager_id']=$this->input->post('manager_id');
       $data['project_name']=$this->input->post('project_name');
       $data['project_head']=$this->input->post('project_head');
       $data['workschedule_status']='3';
	   
	     if(!empty($this->input->post('schedule_date'))){
			 $schedule_date="";
			 $schedule_date=$this->input->post('schedule_date');
			 $work_assing="";
			 $work_assing=$this->input->post('work_assing');
			 for($i=0;$i<count($schedule_date);$i++){
				if(!empty($schedule_date[$i])&& !empty($work_assing[$i]))
                {
				 $data['schedule_date']=getdob($schedule_date[$i]);
                 $data['work_assing']=$work_assing[$i];				 
			   $flm[]=$this->Fieldworkschedulemanager->insertWorkschedule($data);	
				}					
				 
			 }
			 if (!empty($flm)) 
				{
					
						$this->session->set_flashdata('successmessage', 'Work Assing Added Successfully');  
					  
						$redirect=site_url('admin/fieldworks_assing');
						redirect($redirect);
					
				} 
			 
		 }
		 else 
				{
					$this->session->set_flashdata('errormessage', 'Oops! Something went wrong');
					$this->session->flashdata('errormessage');
					$redirect=site_url('admin/fieldworks_assing');
					redirect($redirect);
				}			
        		
	   //$flg=$this->Fieldworkschedulemanager->updateWorkschedule($data,$workschedule_ID);
		   
		   
	   }
	
	  public function fieldworks_assing() // list page for leave apply
		{
			$this->load->model('admin/Phrmangmodel','Phrmangmodel');
			$this->load->model('admin/Fieldworkschedulemanagermodel','Fieldworkschedulemanager');
			$data=array();
			$data['advancedmng']=$this->Phrmangmodel->getAllhrManagers();
			$data['advancedproj']=$this->Phrmangmodel->gethrProjects();
			$data['advancedemp']=$this->Phrmangmodel->gethrEmployees();
			$this->load->model('front/Workschedulemodel');
            $data['state']=$this->Workschedulemodel->state();
            $data['city']=$this->Workschedulemodel->city();
			$data['fieldworkschedulelist']=$this->Fieldworkschedulemanager->getfieldworkscheduleAll();
			$name = "FIELD WORK Assing";
			$getsitename=getsitename();
			$this->layouts->set_title($getsitename . ' | ' . $name);
		    $this->layouts->render('admin/fieldwork_assing', $data, 'admin'); 
			
			
		}
        public function getfieldworkschedulefieldform(){
			
			$this->load->model('admin/Fieldworkschedulemanagermodel','Fieldworkschedulemanager');
			 $fromdate="";
			 $todate="";
			  $fromdate=getdob($this->input->post('join_date'));
			 $todate=getdob($this->input->post('join_date2'));
			 $flg=$this->Fieldworkschedulemanager->getfieldform($fromdate,$todate);
			 echo $flg;
		}		
	
	   public function fieldworkschedulelist() // list page for leave apply
		{
			$name = "";
			$data = array();
			$this->load->model('admin/Fieldworkschedulemanagermodel','Fieldworkschedulemanager');
			$this->load->model('admin/Phrmangmodel','Phrmangmodel');
			$this->load->model('front/Workschedulemodel');
            $data['state']=$this->Workschedulemodel->state();
            $data['city']=$this->Workschedulemodel->city();	
			$data['fieldworkschedulelist']=$this->Fieldworkschedulemanager->getfieldworkscheduleAll();
			$data['advancedmng']=$this->Phrmangmodel->getAllhrManagers();
			$data['advancedproj']=$this->Phrmangmodel->gethrProjects();
			$data['advancedemp']=$this->Phrmangmodel->gethrEmployees();
			$name = "FIELD WORK SCHEDULE";
			$getsitename=getsitename();
			$this->layouts->set_title($getsitename . ' | ' . $name);
		    $this->layouts->render('admin/fieldworkschedule_list', $data, 'admin');
		}
		
		public function getempfiledworkdetails(){
		$this->load->model('admin/Fieldworkschedulemanagermodel','Fieldworkschedulemanager');	
			$ID="";
			
			$ID=$this->input->post('ID');
			
			
			
		  $result=$this->Fieldworkschedulemanager->getfieldworksdetailBYempid($ID);
		  echo $result;
			
			die;
		}
		
		public function getempfiledworkupdate(){
			
		$this->load->model('admin/Fieldworkschedulemanagermodel','Fieldworkschedulemanager');	
		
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
		$workschedule_status="";
       $data=array();
	   $workschedule_ID=$this->input->post('workschedule_ID');
       $data['employee_ID']=$this->input->post('employee_ID');
       $data['state_name']=$this->input->post('state_name');
       $data['branch_name']=$this->input->post('branch_name');
       $data['employee_name']=$this->input->post('employee_name');
       $data['employee_code']=$this->input->post('employee_code');
       $data['schedule_date']=getdob($this->input->post('From_Date'));
       $data['work_assing']=$this->input->post('work_assing');
       $data['work_finish']=$this->input->post('work_finish');
       $data['project_id']=$this->input->post('project_id');
       $data['manager_id']=$this->input->post('manager_id');
       $data['project_name']=$this->input->post('project_name');
       $data['project_head']=$this->input->post('project_head');
       $data['workschedule_status']=$this->input->post('workschedule_status');
        		
	   $flg=$this->Fieldworkschedulemanager->updateWorkschedule($data,$workschedule_ID);		
			
		echo $flg;	
			
			
			
		}
		
		public function fieldworkscheduleResultbymngr(){
		
        $this->load->model('admin/Fieldworkschedulemanagermodel','Fieldworkschedulemanager');
        $this->load->model('admin/Phrmangmodel','Phrmangmodel');
        
			$data['advancedmng']=$this->Phrmangmodel->getAllhrManagers();
			$data['advancedproj']=$this->Phrmangmodel->gethrProjects();
			$data['advancedemp']=$this->Phrmangmodel->gethrEmployees();
			$manager_id="";
			$project_id="";
			$employee_ID="";
			$from="";
			$to="";
			$workfromdate="";
			$worktodate="";
			$manager_id=$this->input->post('mngrID');
			$employee_ID=$this->input->post('empprojmod');
			$project_id=$this->input->post('projhrmngr');
			$from=$this->input->post('join_date');
			$to=$this->input->post('join_date2');
			if(!empty($from)){
			$workfromdate=getdob($from);
			}
			if(!empty($to)){
			$worktodate= getdob($to);
			}
			$data['fieldworkschedulelist']=$this->Fieldworkschedulemanager->getfieldworkschedulesearchBymanager($project_id,$manager_id,$employee_ID,$workfromdate,$worktodate);
			$name = "FIELD WORK SCHEDULE";
			$getsitename=getsitename();
			$this->layouts->set_title($getsitename . ' | ' . $name);
		    $this->layouts->render('admin/fieldworkschedule_list', $data, 'admin'); 		
			
			
			
			
		}
		
		
		/* =================== FIELD WORK SCHEDULE  section END =========================== */
		
		/* =================== EMPLOYEE SALARY LIST CREATE =========================== */
		
		 public function salarylist(){
			 
			     $project_id="";
			     $from_date="";
			      $to_date="";
		         $data = array(); 
				 $this->load->model('admin/Employeesalarymodel','Employeesalarymodel');
				 $this->load->model('admin/Phrmangmodel','Phrmangmodel');
				 //$data['empsalarydetails']=$this->Employeesalarymodel->getEmployeesalary($from_date,$to_date,$project_id);
				 $data['advancedmng']=$this->Phrmangmodel->getAllhrManagers();
				 $data['advancedproj']=$this->Phrmangmodel->gethrProjects();
				 $data['advancedemp']=$this->Phrmangmodel->gethrEmployees();
				 $name = "Employee Monthly Salary";
				 $getsitename=getsitename();
				 $this->layouts->set_title($getsitename . ' | ' . $name);
				 $this->layouts->render('admin/employeesalary_list', $data, 'admin');
				 
				 
		 }


         public function empsalaryapprovesearchResult(){
			 
			 $manager_id="";
			 $project_id="";
			 $from_date="";
			 $to_date="";
			 $fromdate="";
			 $todate="";
			 $project_id=$this->input->post('projhrmngr');
             $manager_id=$this->input->post('mngrID'); 
             $fromdate=$this->input->post('join_date');
             $todate=$this->input->post('join_date2');
             if(!empty($fromdate)){
               $from_date=getdob($fromdate);
			 }
             if(!empty($todate)){
               $to_date=getdob($todate);
			 }			 
			 $this->load->model('admin/Employeesalarymodel','Employeesalarymodel');
			 $data['empsalarydetails']=$this->Employeesalarymodel->getEmployeesalary($from_date,$to_date,$project_id,$manager_id);
			 $name = "Employee Monthly Salary";
				 $getsitename=getsitename();
				 $this->layouts->set_title($getsitename . ' | ' . $name);
				 $this->layouts->render('admin/employeesalary_list', $data, 'admin');
		 }
		 
		 public function getsalarydetails(){
			 
		$empid="";
        $totaldays="";
        $payabledays="";
		$salary_ID="";
        
        $empid=$this->input->post('empID');
        $totaldays=$this->input->post('totalwday');
        $payabledays=$this->input->post('payableday');
        $salary_ID=$this->input->post('salaryID');   		
		$this->load->model('admin/Employeesalarymodel','Employeesalarymodel');	
        if(!empty($salary_ID)){
			
		$result=$this->Employeesalarymodel->getEmployeesalaryDetailsBY_salaryID($salary_ID);	
		}
       if(empty($salary_ID)){	
		$result=$this->Employeesalarymodel->getEmployeesalaryDetails($empid,$totaldays,$payabledays); 
		}		
		  echo $result;	
              die;		  
			 
		 }
		 
		 public function updatesalarydetails(){
			$this->load->model('admin/Employeesalarymodel','Employeesalarymodel'); 
			 $employee_ID="";
			 $project_id="";
			 $salary_ID="";
			 $portal_id=""; 
			 $name="";
			 $approve_date="";
			 $total_working_day="";
			 $days_payable="";
			 $basic="";
			 $hra="";
			 $medical="";
			 $conveyance="";
			 $special_allowance="0.00";
			 $earned_basic="";
			 $earned_hra="";
			 $earned_medical="";
			 $earned_special_allowance="0.00";
			 $total_earns="";
			 $pf="";
			 $esic="";
			 $ptax="";
			 $tds="";
			 $total_deduction="";
			 $net_salary="";
			 $incentive="";
			 $project_allow="";
			 $other_allow="";
			 $arrear="";
			 $advanced_paid="";
			 $deduction_recover="";
			 $net_payable_salary="";
			 $epf_company="0.00";
			 $esicco_company="0.00";
			 $ctc_pm="";
			 $ctc_pa="";
			 $gross_pm="";
			 $statutory_bonus="0.00";
			 $total_emp_contributn="0.00";
			 $ptaxstatus="";
			 $statubonusstatus="";
			 $employee_ID=$this->input->post('employee_ID');
			 $project_id=$this->input->post('project_id');
			 $approve_date=$this->input->post('approve_date');
			 $total_working_day=$this->input->post('total_working_day');
			 $days_payable=$this->input->post('days_payable');
			 $basic=$this->input->post('basic');
			 $hra=$this->input->post('hra');
			 $medical=$this->input->post('medical');
			 $conveyance=$this->input->post('conveyance');
			 $special_allowance=$this->input->post('special_allowance');
			 $earned_basic=$this->input->post('earned_basic');
			 $earned_hra=$this->input->post('earned_hra');
			 $earned_medical=$this->input->post('earned_medical');
			 $earned_conveyance=$this->input->post('earned_conveyance');
			 $earned_special_allowance=$this->input->post('earned_special_allowance');
			 $total_earns=$this->input->post('total_earns');
			 $pf=$this->input->post('pf');
			 $esic=$this->input->post('esic');
			 $ptax=$this->input->post('ptax');
			 $tds=$this->input->post('tds');
			 $total_deduction=$this->input->post('total_deduction');
			 $net_salary=$this->input->post('net_salary');
			 $incentive=$this->input->post('incentive');
			 $project_allow=$this->input->post('project_allow');
			 $other_allow=$this->input->post('other_allow');
			 $arrear=$this->input->post('arrear');
			 $advanced_paid=$this->input->post('advanced_paid');
			 $deduction_recover=$this->input->post('deduction_recover');
			 $net_payable_salary=$this->input->post('net_payable_salary');
			 $epf_company=$this->input->post('epf_company');
			 $esicco_company=$this->input->post('esicco_company');
			 $statutory_bonus=$this->input->post('statutory_bonus');
			 $total_emp_contributn=$this->input->post('total_emp_contributn');
			 $ctc_pm=$this->input->post('ctc_pm');
			 $ctc_pa=$this->input->post('ctc_pa');
			 $gross_pm=$this->input->post('gross_pm');
			 $portal_id=$this->input->post('portal_id');
			 $name=$this->input->post('name');
			 $salary_ID=$this->input->post('salary_ID');
			 $ptaxstatus=$this->input->post('ptaxstatus');
			 $statubonusstatus=$this->input->post('statubonusstatus');
			 $data=array();
			 $data['employee_ID']=$employee_ID;
			 $data['project_id']=$project_id;
			 $data['portal_id']=$portal_id;
			 $data['name']=$name;
			 //$data['approve_date']=$approve_date;
			 $data['total_working_day']=$total_working_day;
			 $data['days_payable']=$days_payable;
			 $data['basic']=$basic;
			 $data['hra']=$hra;
			 $data['medical']=$medical;
			 $data['conveyance']=$conveyance;
			 $data['special_allowance']=$special_allowance;
			 $data['earned_basic']=$earned_basic;
			 $data['earned_hra']=$earned_hra;
			 $data['earned_medical']=$earned_medical;
			 $data['earned_conveyance']=$earned_conveyance;
			 $data['earned_special_allowance']=$earned_special_allowance;
			 $data['total_earns']=$total_earns;
			 $data['pf']=$pf;
			 $data['esic']=$esic;
			 $data['ptax']=$ptax;
			 $data['tds']=$tds;
			 $data['total_deduction']=$total_deduction;
			 $data['net_salary']=$net_salary;
			 $data['incentive']=$incentive;
			 $data['project_allow']=$project_allow;
			 $data['other_allow']=$other_allow;
			 $data['arrear']=$arrear;
			 $data['advanced_paid']=$advanced_paid;
			 $data['deduction_recover']=$deduction_recover;
			 $data['net_payable_salary']=$net_payable_salary;
			 $data['epf_company']=$epf_company;
			 $data['esicco_company']=$esicco_company;
			 $data['ctc_pm']=$ctc_pm;
			 $data['ctc_pa']=$ctc_pa;
			 $data['salary_date']=$approve_date;
			 $data['created_on']=date('Y-m-d');
			 $data['gross_pm']=$gross_pm;
			 $data['statutory_bonus']=$statutory_bonus;
			 $data['total_emp_contributn']=$total_emp_contributn;
			 $data['statubonusstatus']=$statubonusstatus;
			 $data['ptaxstatus']=$ptaxstatus;
							 
			echo $flg=$this->Employeesalarymodel->insertempsalarymasterdata($data,$salary_ID);
			 
			 
			 die;
			 
			 
		 }	

        public function salaryexcelgenarate(){
			
			
		     $name = "";
			$data = array();
			//$this->load->model('admin/Fieldworkschedulemanagermodel','Fieldworkschedulemanager');
			$this->load->model('admin/Phrmangmodel','Phrmangmodel');
			//$this->load->model('front/Workschedulemodel');
            
			$data['advancedmng']=$this->Phrmangmodel->getAllhrManagers();
			$data['advancedproj']=$this->Phrmangmodel->gethrProjects();
			$data['advancedemp']=$this->Phrmangmodel->gethrEmployees();
			$name = "Pay Slips";
			$getsitename=getsitename();
			$this->layouts->set_title($getsitename . ' | ' . $name);
		    $this->layouts->render('admin/salaryexcel', $data, 'admin');	
			
			
			
		}	


       public function searchresultbysalaryexcel(){
	    	   
		$this->load->model('admin/Employeesalarymodel','Employeesalarymodel'); 
		$this->load->model('admin/Phrmangmodel','Phrmangmodel');
        $data=array();
         $project_id="";
		 $employee_ID="";
         $portal_id="";
         $year="";
         $month=""; 
         $project_id=$this->input->post('projhrmngr');
         $employee_ID=$this->input->post('empprojmod');
         $portal_id=$this->input->post('empprojmod');
         $payyear=$this->input->post('payyear');
         $paymonth=$this->input->post('paymonth');		 
    	$this->load->model('admin/Employeepayslipmodel','Employeepayslipmodel');
        $data['salaryexcellist']=$this->Employeesalarymodel->getgenerateexceldetails($project_id,$employee_ID,$portal_id,$payyear,$paymonth);
        $data['advancedmng']=$this->Phrmangmodel->getAllhrManagers();
		$data['advancedproj']=$this->Phrmangmodel->gethrProjects();
		$data['advancedemp']=$this->Phrmangmodel->gethrEmployees(); 		
		 
            $name = "Pay Slips";
			$getsitename=getsitename();
			$this->layouts->set_title($getsitename . ' | ' . $name);
		    $this->layouts->render('admin/salaryexcel', $data, 'admin');
		   
	   }		
         		 
	
	  /* =================== EMPLOYEE SALARY LIST END =========================== */
	  
	  /* =================== EMPLOYEE Pay Lip LIST Start =========================== */
	  
	   public function payslips(){
	  
	         $name = "";
			$data = array();
			//$this->load->model('admin/Fieldworkschedulemanagermodel','Fieldworkschedulemanager');
			$this->load->model('admin/Phrmangmodel','Phrmangmodel');
			//$this->load->model('front/Workschedulemodel');
            
			$data['advancedmng']=$this->Phrmangmodel->getAllhrManagers();
			$data['advancedproj']=$this->Phrmangmodel->gethrProjects();
			$data['advancedemp']=$this->Phrmangmodel->gethrEmployees();
			$name = "Pay Slips";
			$getsitename=getsitename();
			$this->layouts->set_title($getsitename . ' | ' . $name);
		    $this->layouts->render('admin/payslips', $data, 'admin');
	  
	   }
	   public function searchresultbypayslip(){
		 $data=array();
         $project_id="";
		 $employee_ID="";
         $portal_id="";
         $year="";
         $month=""; 
		 $payyear="";
		 $paymonth="";
		 $payslipmonthname1="";
		 $this->load->model('admin/Phrmangmodel','Phrmangmodel');
			//$this->load->model('front/Workschedulemodel');
            
			$data['advancedmng']=$this->Phrmangmodel->getAllhrManagers();
			$data['advancedproj']=$this->Phrmangmodel->gethrProjects();
			$data['advancedemp']=$this->Phrmangmodel->gethrEmployees();
         $project_id=$this->input->post('projhrmngr');
         $employee_ID=$this->input->post('empprojmod');
         $portal_id=$this->input->post('empprojmod');
         $payyear=$this->input->post('payyear');
         $paymonth=$this->input->post('paymonth');
         $payslipmonthname=$this->input->post('payslipmonthname1');		 
    	$this->load->model('admin/Employeepayslipmodel','Employeepayslipmodel');
        $data['paysliplist']=$this->Employeepayslipmodel->getpayslipdetails($project_id,$employee_ID,$portal_id,$payyear,$paymonth);		
		 $data['project_id']=$project_id;
		 $data['payyear']=$payyear;
		 $data['paymonth']=$paymonth;
		 $data['payslipmonthname']=$payslipmonthname;
            $name = "Pay Slips";
			$getsitename=getsitename();
			$this->layouts->set_title($getsitename . ' | ' . $name);
		    $this->layouts->render('admin/payslips', $data, 'admin');
		   
	   }
	   public function getempByprojectid(){
		$this->load->model('admin/Phrmangmodel','Phrmangmodel');   
		$project_id="";   
		   
		$project_id=$this->input->post('val'); 

       $flg=$this->Phrmangmodel->getpayslipempByprojectid($project_id);
       echo  $flg;	
          die;	   
		   
	   }
	   public function getemployeeEcode(){
		$this->load->model('admin/Phrmangmodel','Phrmangmodel');   
		$employee_ID="";   
		$employee_ID=$this->input->post('val'); 
        $flg=$this->Phrmangmodel->getemployeeEcodeByempid($employee_ID);
        echo  $flg;		
	   }
	   
	   public function getemployeeEcodebyempid(){
		   
		   $this->load->model('admin/Phrmangmodel','Phrmangmodel');   
		$employee_ID="";   
		$employee_ID=$this->input->post('val'); 
        $flg=$this->Phrmangmodel->getemployeepayslipEcodeByempid($employee_ID);
        echo  $flg;		
		   
		   
	   }
	   
	   function payslip()
        {
			$data=array();
			$payslipempID="";
			$projectid="";
			$payslipyear="";
			$payslipmonth="";
			$portal_id="";
			$payslipmonthname="";
			$payslipempID=$this->input->post('payslipempID');
			$projectid=$this->input->post('projectid');
			$payslipyear=$this->input->post('payslipyear');
			$payslipmonth=$this->input->post('payslipmonth');
			$portal_id=$this->input->post('payslipempID');
			$payslipmonthname=$this->input->post('payslipmonthname');
			$data['payslipyear']=$payslipyear;
			$data['payslipmonthname']=$payslipmonthname;
			$this->load->model('admin/Employeepayslipmodel','Employeepayslipmodel');
        $data['paysliplistpdf']=$this->Employeepayslipmodel->getpayslipdetailsbypdf($projectid,$payslipempID,$portal_id,$payslipyear,$payslipmonth);
            $this->load->library('Dompdf_gen');
			//die;
           //$productid = base64_decode(urldecode($productid));
	
           // $this->load->model('admin/productmodel');
	    //$data_order['order_info']=$this->productmodel->get_rowsMod($productid);
           
               $this->load->view('admin/ddm',$data);
		// Get output html
		$html = $this->output->get_output();
		
		// Load library
		
		
		// Convert to PDF
                //pdf_create($html, 'filename', TRUE, 'landscape');
                $dompdf = new DOMPDF();
		$this->dompdf->load_html($html,'D');
                
		$this->dompdf->render();
                //$this->dompdf->stream("welcome.pdf");
		$this->dompdf->stream("welcome.pdf", array("Attachment" => 0));
                
                
                 
                  
                  
        }
		
		
		public function get_payslipsearchaccountpdf(){
        $data=array();
		
			$payslipempID="";
			$projectid="";
			$payslipyear="";
			$payslipmonth="";
			$portal_id="";
			$payslipmonthname="";
			$payslipempID=$this->input->post('payslipempID');
			$projectid=$this->input->post('projectid');
			$payslipyear=$this->input->post('payslipyear');
			$payslipmonth=$this->input->post('payslipmonth');
			$portal_id=$this->input->post('payslipempID');
			$payslipmonthname=$this->input->post('payslipmonthname');
			$data['payslipyear']=$payslipyear;
			$data['payslipmonthname']=$payslipmonthname;
			$this->load->model('admin/Employeepayslipmodel','Employeepayslipmodel');
        $data['paysliplistpdf']=$this->Employeepayslipmodel->getpayslipdetailsbypdf($projectid,$payslipempID,$portal_id,$payslipyear,$payslipmonth);

	//load mPDF library
		$this->load->library('m_pdf');
		//load mPDF library
 		//$this->load->model('admin/accountsearchmodel');
		
		
		//now pass the data//
		
				$html=$this->load->view('admin/ddm',$data, true); //load the pdf_output.php by passing our data and get all data in $html varriable.
 	 
		//this the the PDF filename that user will get to download
		$pdfFilePath ="mypdfName-".time()."-download.pdf";
 
		
		//actually, you can pass mPDF parameter on this load() function
		$pdf = $this->m_pdf->load();
		//generate the PDF!
		$pdf->WriteHTML($html,2);
		//offer it to user via browser download! (The PDF won't be saved on your server HDD)
		$pdf->Output($pdfFilePath, "I");
		
		 
	
	
	}
	   
	   /* =================== EMPLOYEE Pay Lip LIST End =========================== */
	   
	    /* =================== APPROVE SPECIAL LEAVE BY ADMIN=========================== */
		 public function empspecialleave(){
			 
			 $data=array();
			 $this->load->model('admin/Phrmangmodel','Phrmangmodel');
			 $this->load->model('admin/Specialleavemodel','Specialleavemodel');
			 
				 $data['specialLeavedetails']=$this->Specialleavemodel->getallSpecialLeave();
				 $data['advancedmng']=$this->Phrmangmodel->getAllhrManagers();
				 $data['advancedproj']=$this->Phrmangmodel->gethrProjects();
				 $data['advancedemp']=$this->Phrmangmodel->gethrEmployees();
			 $name = "Employee Special Leave";
			$getsitename=getsitename();
			$this->layouts->set_title($getsitename . ' | ' . $name);
		    $this->layouts->render('admin/specialempleave', $data, 'admin');
			 
			 
		 }
		 
		 public function specialleaveempapprove(){
			 
			 $data=array();
			 $this->load->model('admin/Specialleavemodel','Specialleavemodel');
			 
			 $project_id="";
			 $manager_id="";
			 $employee_ID=""; 
			 $project_id=$this->input->post('projhrmngr');
			 $manager_id=$this->input->post('mngrID');
			 $employee_ID=$this->input->post('empprojmod');
			 $special_leave_status=$this->input->post('special_leave_status');
			 $data['project_id']=$project_id;
			 $data['manager_id']=$manager_id;
			 $data['employee_ID']=$employee_ID;
			 $data['special_leave_status']=$special_leave_status;
			 $data['creation_date']=date('Y-m-d');
			$flg=$this->Specialleavemodel->specialleaveinsertData($data);
			if(!empty($flg)){
						
					$this->session->set_flashdata('successmessage', ' Special Leave status change successfully');
					$redirect = $this->config->item('base_url') . 'admin/empspecialleave_list';
				    redirect($redirect);
					}
			 
		 }
		 
		 public function getsinglespecialleave(){
			 
		$this->load->model('admin/Specialleavemodel','Specialleavemodel');	 
          $special_leave_id="";

       	$special_leave_id=$this->input->post('specialID');	  
			
	   echo	$flg=$this->Specialleavemodel->getsingleempspecialLeave($special_leave_id);	 
			 
		 }
		 
		 public function updateempspecialleave(){
			 
			 $data=array();
			 $this->load->model('admin/Specialleavemodel','Specialleavemodel');
			 
			 $special_leave_id="";
			 $project_id="";
			 $manager_id="";
			 $employee_ID="";
			 $special_leave_status="";
			 $special_leave_id=$this->input->post('special_leave_id');
			 $project_id=$this->input->post('project_id');
			 $manager_id=$this->input->post('manager_id');
			 $employee_ID=$this->input->post('employee_ID');
			 $special_leave_status=$this->input->post('special_leave_status');
			 $data['project_id']=$project_id;
			 $data['manager_id']=$manager_id;
			 $data['employee_ID']=$employee_ID;
			 $data['special_leave_status']=$special_leave_status;
			echo $flg=$this->Specialleavemodel->specialleaveupdateData($data,$special_leave_id);
		 }
		
		 /* =================== APPROVE SPECIAL LEAVE BY ADMIN End =========================== */
		 
		 /* =================== Public Function Offer Letter =========================== */
		    public function offerletter($id=""){
				
				$name = "";
				
			$this->load->model('admin/Offerlettermodel','Offerlettermodel');	
				$data=array();
				
				if (!empty($id)) 
		       {
                  $id = base64_decode(urldecode($id));
			
                  $data['singleofferletter'] = $this->Offerlettermodel->getsingleOfferletter($id);
			
                  $name = "Edit Offer Letter";
        } 
		else 
		{

            $name = "Add Offer Letter";
			
        } 
		  
					 
				
					  
						 $getsitename=getsitename();
					$name = "Offer Letter";
					$this->layouts->set_title($getsitename . ' | ' . $name);
					$this->layouts->render('admin/offerletter', $data, 'admin');
				
				
			}
			
			public function offerletter_list(){
				
			$this->load->model('admin/Offerlettermodel','Offerlettermodel');	
				$data=array();
			$data['allOfferletter']=$this->Offerlettermodel->getallOfferletter();		 
				    $name = "Offer Letter";
				    $getsitename=getsitename();
					$name = "Offer Letter";
					$this->layouts->set_title($getsitename . ' | ' . $name);
					$this->layouts->render('admin/offerletter_list', $data, 'admin');
				
				
			}
			
			public function insertofferletter(){
			$this->load->model('admin/Offerlettermodel','Offerlettermodel');
			$id=""; 			
			$name="";
            $fname="";
            $dob="";
            $gender="";
            $marital_status="";
            $address1="";
            $address2="";
            $mobile="";
            $email="";
            $designation="";
            $location="";
            $expected_date="";
            $basic="";
            $hra="";
            $medical="";
            $conveyance="";
            $special_allowance="";
            $gross_pm="";
            $pf_employee="";
            $esic_employee="";
            $p_tax="";
			$tds="";
            $pf_employer="";
            $esic_employer="";
            $statutory_bonus="";
			$ptaxstatus=""; 
			$statubonusstatus="";
			$name=$this->input->post('name');
			$fname=$this->input->post('fname');
			$gender=$this->input->post('gender');
			$marital_status=$this->input->post('marital_status');
			$address1=$this->input->post('address1');
			$address2=$this->input->post('address2');
			$dob=getdob($this->input->post('dob'));
			$mobile=$this->input->post('mobile');
			$email=$this->input->post('email');
			$designation=$this->input->post('designation');
			$location=$this->input->post('location');
			$expect_joining=getdob($this->input->post('expect_joining'));
			$basic=$this->input->post('basic');
			$hra=$this->input->post('hra');
			$medical=$this->input->post('medical');
			$conveyance=$this->input->post('conveyance');
			$special_allowance=$this->input->post('special_allowance');
			$gross_pm=$this->input->post('gross_pm');
			$pf_employee=$this->input->post('pf_employee');
			$esic_employee=$this->input->post('esic_employee');
			$p_tax=$this->input->post('p_tax');
			$tds=$this->input->post('tds');
			$total_deduction=$this->input->post('total_deduction');
			$pf_employer=$this->input->post('pf_employer');
			$esic_employer=$this->input->post('esic_employer');
			$statutory_bonus=$this->input->post('statutory_bonus');
			$total_empcontribution=$this->input->post('total_empcontribution');
			$net_hand=$this->input->post('net_hand');
			$ctc_pm=$this->input->post('ctc_pm');
			$id=$this->input->post('id');
			$ptaxstatus=$this->input->post('wbptsx');
			$statubonusstatus=$this->input->post('stbonusyes'); 
			$data=array();
			$data['name']=$name;
			$data['fname']=$fname;
			$data['gender']=$gender;
			$data['marital_status']=$marital_status;
			$data['address1']=$address1;
			$data['address2']=$address2;
			$data['dob']=$dob;
			$data['mobile']=$mobile;
			$data['email']=$email;
			$data['designation']=$designation;
			$data['location']=$location;
			$data['expected_date']=$expect_joining;
			$data['basic']=$basic;
			$data['hra']=$hra;
			$data['medical']=$medical;
			$data['conveyance']=$conveyance;
			$data['special_allowance']=$special_allowance;
			$data['gross_pm']=$gross_pm;
			$data['pf_employee']=$pf_employee;
			$data['esic_employee']=$esic_employee;
			$data['p_tax']=$p_tax;
			$data['tds']=$tds;
			$data['total_deduction']=$total_deduction;
			$data['pf_employer']=$pf_employer;
			$data['esic_employer']=$esic_employer;
			$data['statutory_bonus']=$statutory_bonus;
			$data['total_empcontribution']=$total_empcontribution;
			$data['net_hand']=$net_hand;
			$data['ctc_pm']=$ctc_pm;
			$data['ptaxstatus']=$ptaxstatus;
			$data['statubonusstatus']=$statubonusstatus;
			$data['created_date']=date('Y-m-d');
			$flg=$this->Offerlettermodel->insertData($data,$id);
			if(!empty($flg)){
						
					$this->session->set_flashdata('successmessage', ' Offer leter insertd  successfully ');
					$redirect = $this->config->item('base_url') . 'admin/offerletter_list';
				    redirect($redirect);
					}
            //echo pr($this->input->post());   			
				
				
				
		    }

            public function offerletter_joinemployee($id=""){
				
			 $this->load->model('admin/Offerlettermodel','Offerlettermodel');
             $this->load->model('front/Employeefrontmodel','Employeefrontmodel');			 
				$data=array();
				
				if (!empty($id)) 
		       {
                  $id = base64_decode(urldecode($id));
			
                  $singleofferletterdetails = $this->Offerlettermodel->getsingleOfferletter($id);
				   if($singleofferletterdetails->employee_join==0){
					$data['name']=$singleofferletterdetails->name;
					$data['fname']=$singleofferletterdetails->fname;
					$data['gender']=$singleofferletterdetails->gender;
					$data['marital_status']=$singleofferletterdetails->marital_status;
					$data['address1']=$singleofferletterdetails->address1;
					$data['address2']=$singleofferletterdetails->address2;
					$data['dob']=$singleofferletterdetails->dob;
					$data['mobile']=$singleofferletterdetails->mobile;
					$data['email']=$singleofferletterdetails->email;
					$data['designation']=$singleofferletterdetails->designation;
					$data['location']=$singleofferletterdetails->location;
					$data['join_date']=$singleofferletterdetails->expected_date;
					$data['basic']=$singleofferletterdetails->basic;
					$data['hra']=$singleofferletterdetails->hra;
					$data['medical']=$singleofferletterdetails->medical;
					$data['conveyance']=$singleofferletterdetails->conveyance;
					$data['special_allowance']=$singleofferletterdetails->special_allowance;
					$data['ptaxstatus']=$singleofferletterdetails->ptaxstatus;
			        $data['statubonusstatus']=$singleofferletterdetails->statubonusstatus;
					$data['gross_pm']=$singleofferletterdetails->gross_pm;
			        $data['pf_employee']=$singleofferletterdetails->pf_employee;
			        $data['esic_employee']=$singleofferletterdetails->esic_employee;
			        $data['p_tax']=$singleofferletterdetails->p_tax;
			        $data['tds']=$singleofferletterdetails->tds;
			        $data['total_deduction']=$singleofferletterdetails->total_deduction;
			        $data['pf_employer']=$singleofferletterdetails->pf_employer;
			        $data['esic_employer']=$singleofferletterdetails->esic_employer;
			        $data['statutory_bonus']=$singleofferletterdetails->statutory_bonus;
			        $data['total_empcontribution']=$singleofferletterdetails->total_empcontribution;
					$data['net_hand']=$singleofferletterdetails->net_hand;
					$data['ctc_pm']=$singleofferletterdetails->ctc_pm ;
					$data['employment_status']='1';
					 
					$idm="";
					$flg=$this->Employeefrontmodel->insertData($data,$idm);
					if(!empty($flg)){
					$arr=array();
                    $arr['employee_join']=1;					
					$this->Offerlettermodel->insertData($arr,$id);	
					$this->session->set_flashdata('successmessage', ' New Employ insertd  successfully ');
					$redirect = $this->config->item('base_url') . 'admin/offerletter_list';
				    redirect($redirect);
					}
					else{
						
					   $this->session->set_flashdata('errormessage', 'Oops! something went wrong. Please try again');
					$redirect = $this->config->item('base_url') . 'admin/offerletter_list';
				    redirect($redirect);	
						
					}
				 }
                 else{
					
                  $this->session->set_flashdata('errormessage', 'Oops! New Employ do not join twice');
					$redirect = $this->config->item('base_url') . 'admin/offerletter_list';
				    redirect($redirect);					
					 
				 }				 
			
                  
        } 
		else 
		{

            $this->session->set_flashdata('errormessage', 'Oops! something went wrong. Please try again');
					$redirect = $this->config->item('base_url') . 'admin/offerletter_list';
				    redirect($redirect);
			
        } 
		  	
				
				
				
			}

    public function delete_offerletter($id) {
	$this->load->model('admin/Offerlettermodel','Offerlettermodel');
  admin_authenticate();
        $id = base64_decode(urldecode($id));
        $flg = $this->Offerlettermodel->deleteofferletter($id);
        if (!empty($flg)) {
            $this->session->set_flashdata('successmessage', 'Offer letter  deleted successfully');
        } else {
            $this->session->set_flashdata('errormessage', 'Oops! something went wrong. Please try again');
        }
        $redirect = site_url('admin/offerletter_list');
        redirect($redirect);
    }			
			
			public function createofferletter($id){
			$this->load->model('admin/Offerlettermodel','Offerlettermodel');	
			if (!empty($id)) 
		       {
                  $id = base64_decode(urldecode($id));
			
                  $data['singleofferletterdetails'] = $this->Offerlettermodel->getsingleOfferletter($id);	
			   }
				//load mPDF library
		$this->load->library('m_pdf');
		//load mPDF library
 		//$this->load->model('admin/accountsearchmodel');
		
		
		//now pass the data//
		
				$html=$this->load->view('admin/offerletterpdf',$data, true); //load the pdf_output.php by passing our data and get all data in $html varriable.
 	 
		//this the the PDF filename that user will get to download
		$pdfFilePath ="mypdfName-".time()."-download.pdf";
 
		
		//actually, you can pass mPDF parameter on this load() function
		$pdf = $this->m_pdf->load();
		//generate the PDF!
		$pdf->WriteHTML($html,2);
		//offer it to user via browser download! (The PDF won't be saved on your server HDD)
		$pdf->Output($pdfFilePath, "I");
		
				
				
				
			}
		 
		 /* =================== Public Function Offer Letter =========================== */
}

/* End of file welcome.php */
/* Location: ./application/controllers/welcome.php */
