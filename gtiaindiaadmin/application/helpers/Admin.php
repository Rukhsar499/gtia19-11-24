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
         $this->load->model('admin/sitesettingsmodel','ss');
        if($this->input->post())
        {
            $name = $this->input->post('m_name');
            $url = $this->input->post('m_url');
            $icon = $this->input->post('m_icon');
            $active = $this->input->post('m_active');
            $group = $this->input->post('m_group');

            $menu_arr = array(
                'icon' => $icon,
                'url'  =>$url,
                'label'=>$name,
                'active'=>$active,
                'status' => '1'
                );
            $flg = $this->ss->addmenu($menu_arr,$group);
            if (!empty($flg)) {
                $this->session->set_flashdata('successmessage', 'Menu added successfully');
            } else {
                $this->session->set_flashdata('errormessage', 'Oops! something went wrong. Please try again');
            }
            $redirect = $this->config->item('base_url') . 'admin/listMenu';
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
        $this->load->model('admin/sitesettingsmodel','ss');
        $data['menues'] =get_menu_from_setting('admin_sidebar');
        $getsitename = getsitename();
        $this->layouts->set_title($getsitename . ' |Site Settings');
        $this->layouts->render('admin/menulist', $data, 'admin');

    }

    public function editmenu($id)
    {
        $this->load->model('admin/sitesettingsmodel','ss');

        if($this->input->post())
        {
            $name = $this->input->post('m_name');
            $url = $this->input->post('m_url');
            $icon = $this->input->post('m_icon');
            $active = $this->input->post('m_active');
            $status = $this->input->post('m_status');
            $id = $this->input->post('id');

            $menu_arr = array(
                'icon' => $icon,
                'url'  =>$url,
                'label'=>$name,
                'active'=>$active,
                'status' =>$status
                );

            $flag = $this->ss->updatemenuitem($id,$menu_arr);
            if (!empty($flag)) {
                $this->session->set_flashdata('successmessage', 'Menu updated successfully');
            } else {
                $this->session->set_flashdata('errormessage', 'Oops! something went wrong. Please try again');
            }
            $redirect = $this->config->item('base_url') . 'admin/listMenu';
            redirect($redirect);
        }
        $id = base64_decode(urldecode($id));
        
        $data['menu'] = $this->ss->getmenuitem($id);
        $data['id'] = $id;
        $getsitename = getsitename();
        $this->layouts->set_title($getsitename . ' |Site Settings');
        $this->layouts->render('admin/editmenu', $data, 'admin');
    }

    public function menustatus($id)
    {
        $id = base64_decode(urldecode($id));
        $m =get_menu_from_setting('admin_sidebar');
        $menu = &$m;
        if(!empty($menu))
        {
            $c = $menu[$id];
             
            if($c->status == 0)
            {
                $s = 1;
            }
            else
            {
                $s = 0;
            }

           $c->status = $s; 
        }

            $flag = $this->ss->updatemenuitem($id,$c);
            if (!empty($flag)) {
                $this->session->set_flashdata('successmessage', 'Status changed successfully');
            } else {
                $this->session->set_flashdata('errormessage', 'Oops! something went wrong. Please try again');
            }
            $redirect = $this->config->item('base_url') . 'admin/listMenu';
            redirect($redirect);

    }

    public function deletemenu($id)
    {
        $id = base64_decode(urldecode($id));
        $m =get_menu_from_setting('admin_sidebar');
        $newmenu = array();
        $menu = &$m;
        if(!empty($menu))
        {
            foreach ($menu as $key => $value) {
               if($key != $id) 
                 $newmenu[] = $value;
             } 
        }

            $flag = $this->ss->updatemenu($newmenu,'admin_sidebar');
            if (!empty($flag)) {
                $this->session->set_flashdata('successmessage', 'Menu deleted successfully');
            } else {
                $this->session->set_flashdata('errormessage', 'Oops! something went wrong. Please try again');
            }
            $redirect = $this->config->item('base_url') . 'admin/listMenu';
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
		 //$data['empattendence']=$this->Empattendencemodel->getallempattendence();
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
                        if(strtotime($currentDate) == strtotime(date("Y-m-d"))){
                            echo '<li date="'.$currentDate.'" class="grey date_cell">';
                        }elseif(!empty($result)){
                            echo '<li date="'.$currentDate.'" class="light_sky date_cell">';
							echo '<span id="dt".$dayCount>'.$result->project.'</span><br/>';
							echo '<span> IN 12:09:08</span>';
							echo '<span>OUT 12:09:08</span>';
                        }else{
                            echo '<li date="'.$currentDate.'" class="date_cell">';
							echo '<span id="dt".$dayCount>P</span><br/>';
							echo '<span> IN 12:09:08</span>';
							echo '<span>OUT 12:09:08</span>';
							
                        }
                        //Date cell
                        echo '<span>';
                        echo $dayCount;
                        echo '</span>';
                        
                        //Hover event popup
                        echo '<div id="date_popup_'.$currentDate.'" class="date_popup_wrap none">';
                        echo '<div class="date_window">';
                        echo '<div class="popup_event">Events ('.$eventNum.')</div>';
                        echo ($eventNum > 0)?'<a href="javascript:;" onclick="getEvents(\''.$currentDate.'\');">view events</a>':'';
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
        
        
        function getEvents(date){
            $.ajax({
                type:'POST',
                url:'functions.php',
                data:'func=getEvents&date='+date,
                success:function(html){
                    $('#event_list').html(html);
                    $('#event_list').slideDown('slow');
                }
            });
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
             $this->form_validation->set_rules('city_name', 'City Name', 'trim|required|xss_clean');
			 
			 $db_value=$this->Statelocationmodel->getparentstate();
			 
			 ##################################CHECK UNIQUE NESS ###################################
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
				if(!empty($this->input->post('city_name')))
				{
				 $arr['city_name']=$this->input->post('city_name');
				}
				else
				{
				 $arr['city_name']="";	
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
}

/* End of file welcome.php */
/* Location: ./application/controllers/welcome.php */
