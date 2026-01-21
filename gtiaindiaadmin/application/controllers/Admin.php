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
        $admin_type = $this->session->userdata('admin_type');
	
        $data['pagetype']="Log In";
       
        if (!empty($admin_uid)&& $admin_uid=='555' && $admin_type=="admin" ) {
            redirect($this->config->item('base_url') . 'admin/dashboard.html');
        }
		if (!empty($admin_uid) && $admin_type=="manager" ) {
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
	
	
	  
	  /*----------  Employee Section End----------------------*/
   
	
	
	
	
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
	
	
	
	
		 public function gtiaindiabrochures_list() 
	    {
		 admin_authenticate();
        $this->load->model('admin/employeemodel');
		//$this->load->model('admin/Statelocationmodel');
        $data['allemployeelist'] = $this->employeemodel->getAllEmployee();
        $getsitename = getsitename();
        $this->layouts->set_title($getsitename . ' | Employee List');
        $this->layouts->render('admin/employee_list', $data, 'admin');
       }




      public  function  apllyformdetails(){
		  
		  
		 admin_authenticate();
        $this->load->model('admin/employeemodel');
		//$this->load->model('admin/Statelocationmodel');
        $data['allemployeelist'] = $this->employeemodel->getAllapplyformdetails();
        $getsitename = getsitename();
        $this->layouts->set_title($getsitename . ' | Employee List');
        $this->layouts->render('admin/applyform_list', $data, 'admin'); 
		  
		  
	  }	



     public function deleteapplyform($id) 

	 {

        $id=base64_decode(urldecode($id));

		$this->load->model('admin/employeemodel');
               
		$flg=$this->employeemodel->deleteapplyform($id);

		

        if (!empty($flg)) {

            $this->session->set_flashdata('successmessage', 'Apply form deleted successfully');

        } else {

            $this->session->set_flashdata('errormessage', 'Oops! something went wrong. Please try again');

        }

        $redirect = $this->config->item('base_url') . 'admin/apllyformdetails';

        redirect($redirect);

    }
	
	
	public function deleteemployee($id) 

	 {

        $id=base64_decode(urldecode($id));

		$this->load->model('admin/employeemodel');
               
		$flg=$this->employeemodel->deleteemployee($id);

		

        if (!empty($flg)) {

            $this->session->set_flashdata('successmessage', 'Brochures deleted successfully');

        } else {

            $this->session->set_flashdata('errormessage', 'Oops! something went wrong. Please try again');

        }

        $redirect = $this->config->item('base_url') . 'admin/gtiaindiabrochures_list';

        redirect($redirect);

    }

		  
			
			
			


 ####################################### EMPATTENDANCE EXCEL END #####################################  
 
 
 ############################################BROCHURES  LIST SEARCH  START ############################################
 
   public function  brochureslistsearch(){
	 $this->load->model('admin/employeemodel');

     $data=array();	 
	  $from_date="";
      $to_date="";
      $from_date=getdob($this->input->post('from_date'));
	  $to_date=getdob($this->input->post('to_date'));
      $data['allemployeelist'] = $this->employeemodel->getAllsearchEmployee($from_date,$to_date);
        $getsitename = getsitename();
        $this->layouts->set_title($getsitename . ' | Employee List');
        $this->layouts->render('admin/employee_list', $data, 'admin');
	   
	   
	   
	   
   }
 
 
 ###########################################BROCHURES LIST SEARCH  END ################################################
		  
}

/* End of file welcome.php */
/* Location: ./application/controllers/welcome.php */
