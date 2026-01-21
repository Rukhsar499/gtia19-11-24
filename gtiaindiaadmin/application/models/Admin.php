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
	  
	  // For Listing
	 public function employeelist() 
	 {
		 admin_authenticate();
        $this->load->model('admin/employeemodel');
        $data['allemployeelist'] = $this->employeemodel->getAllEmployee();
        $getsitename = getsitename();
        $this->layouts->set_title($getsitename . ' | Employee List');
        $this->layouts->render('admin/employee_list', $data, 'admin');
     }
	  
	  public function employeeform($id="")
	  {
		 
		 $this->load->model('admin/employeemodel');
          $name = "";
          $data = array(); 
		
        if (!empty($id)) 
		{
            $id = base64_decode(urldecode($id));
			
            $data['sinemployee'] = $this->employeemodel->getEmployee($id);
			
           
            $name = "Edit Employee";
        } 
		else 
		{

            $name = "Add Employee";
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
	
	public function salarylist() 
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
        $data = array();
        $id = base64_decode(urldecode($id));
        $status="Add";
		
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
      admin_authenticate();
      $arr=$this->input->post();
      $id=$this->input->post('manager_id');
		
        array_pop($arr);
        
         
        
         
        if(!empty($id))
        {
            $id=base64_decode(urldecode($id));
            $status="updated";
			
			$flg=$this->Projectmanagermodel->managerupdate($arr,$id);

        if (!empty($flg)) {
            $this->session->set_flashdata('successmessage', 'Project Manager  '.$status.' successfully');
        } else {
            $this->session->set_flashdata('errormessage', 'Oops! something went wrong. Please try again');
        }
        }
		if(empty($id)){
			
			$status="created";
		$flg=$this->Projectmanagermodel->managerupdate($arr,$id=NULL);

        if (!empty($flg)) {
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
						$result=get_attendence_by_emp($currentDate,$empID);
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
                        echo (!empty($result))?'<a href="javascript:;" onclick="getEvents(\''.$result->employeeattend_ID.'\',\''.$result->attendence_status.'\',\''.$result->employee_ID .'\',\''.$result->project_id  .'\',\''.$result->manager_id   .'\');">Change status </a>':'';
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
        
        
        function getEvents(employeeattend_ID,attendence_status,employee_ID,projectID,managerID){
			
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
		  managerID         :managerID
		
			},function(data,status)
			{
               //alert(data);
                if(data){
					
					var datam=data.split("#");
					//alert(datam[0]);
					if(datam[0]==1){
					$("#dt"+employeeattend_ID).parent('li').removeClass('light_red');	
					$("#dt"+employeeattend_ID).parent('li').addClass('light_sky');
					
                    $("#dt"+employeeattend_ID).html('P'); 					
					$("#dm"+employeeattend_ID).html('<a href="javascript:;" onclick="getEvents('+employeeattend_ID+','+datam[0]+','+employee_ID+','+projectID+','+managerID+');">Change status </a>');	
					$("#abc"+employee_ID).find('td:eq(4)').html(datam[1]);
					}
					if(datam[0]==0){
						$("#dt"+employeeattend_ID).parent('li').removeClass('light_sky');
						$("#dt"+employeeattend_ID).parent('li').addClass('light_red');
						$("#dt"+employeeattend_ID).html('A'); 					
					    $("#dm"+employeeattend_ID).html('<a href="javascript:;" onclick="getEvents('+employeeattend_ID+','+datam[0]+','+employee_ID+','+projectID+','+managerID+');">Change status </a>');
						$("#abc"+employee_ID).find('td:eq(4)').html(datam[1]);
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
         $flg=$this->Empattendencemodel->updateempstatusbymngr($employeeattend_ID,$attendence_status); 		
			/*if(!empty($flg)){*/
				
			$flg1=$this->Empattendencemodel->gettotalattendencestatusbyemp($employee_ID,$projectID,$managerID);	
			echo $flg.'#'.$flg1;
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
				   
				   
				   
				echo $flg=$this->Monthlyempattendenceapprovedmodel->updateData($data,$empID);   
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
					
					
					
					$flg=$this->leavemodel->insertLeave($arr,$leaveID);
					if(!empty($flg)){
						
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
		 
		         $lastID=$this->Managerattendencemodel->ManagerattendenceInsert($data);
		 
                 echo $lastID;
            }
			if(!empty($this->input->post('manager_attendenceID')) && $this->input->post('mode')=='departureentry')
   {
	    $empstatus=$this->Managerattendencemodel->managerattendenceStatus($this->input->post('manager_attendenceID'));
		echo $empstatus->attendence_status;
		die;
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
	          return 1;	
	     }
         }
         if($empstatus->attendence_status==1)
		 {	

            return 2;		 

		 }
		   
	   }
	   
	   }
	
	/* =================== Manager ATTENDENCE section END =========================== */
}

/* End of file welcome.php */
/* Location: ./application/controllers/welcome.php */
