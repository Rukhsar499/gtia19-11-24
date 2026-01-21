<?php
/**
 *
 * Main Admin controller 
 * for managing the cms pages. 
 * All the methods containg 
 * all the detailed functionalities 
 * used for managing cms pages.
 *
 * <p>
 *  @author : Dibya Mitra
 *  @package : cms, formcms, cmsupdate, deletecms, statuscms
 *  @copyright : Sketch Web Solutions
 * </p>
 *
 **/
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Admin extends MX_Controller {

    /**
     * This is the Constructor 
     **/
    public function __construct() {
        parent::__construct();
        $this->load->helper('url', 'form');
        $this->load->library('form_validation');
        $this->load->model('admin/employeemodel','employeemodel');
        admin_authenticate();
       
    }

	
	public function employee() {
						
	    $employeedet = $this->employeemodel->loademployee();
        $data['employeedet'] =$employeedet;
        $getsitename = getsitename();
        $this->layouts->set_title($getsitename . ' | Employee Pages');
        $this->layouts->render('admin/employeelist', $data, 'admin');
    }
	
	 public function formemployee($employee_ID = NULL) {
        $name = "";
        $data = array();
        if (!empty($employee_ID)) {
           
            $id = base64_decode(urldecode($employee_ID));
            $employeelist = $this->employeemodel->loademployeesingle($id);
            $data['employeelist'] = $employeelist;
            $name = "Edit Emplolyee";
            
        } else {

            
            $name = "Add Employee";
        }

        $getsitename = getsitename();
        $this->layouts->set_title($getsitename . ' | ' . $name);
        $this->layouts->render('admin/employeeform', $data, 'admin');
    }
	
	
	// For Insert
	public function employeeentry($employee_ID=NULL)
    {
		
	   $this->load->model('admin/employeemodel');
	   $this->load->helper('security');
       
		
		/*$this->form_validation->set_rules('unique_id', 'Unique Id', 'trim|required|is_unique[tbl_mumbai.unique_id]|xss_clean');*/
        $this->form_validation->set_rules('name', 'Name', 'trim|required|xss_clean');
        //$this->form_validation->set_rules('rs', 'Rs', 'trim|required|xss_clean');
     
		
         if ($this->form_validation->run() != FALSE) 
		 {
				
			if(!empty($employee_ID))
			{
			$employee_ID = base64_decode(urldecode($employee_ID));
			}
			else
			{
				$employee_ID ="";
			}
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
			
			$dobfirst=$this->input->post('dob');
			if(!empty($dobfirst))
				{
					$expdob=explode("/",$dobfirst);
					$expdob1=$expdob[0];
					$expdob2=$expdob[1];
					$expdob3=$expdob[2];
					$dob=$expdob3.'-'.$expdob1.'-'.$expdob2;
					//$dob=$expdob3.$expdob2.$expdob1;
					$arr['dob']=$dob;
				}
				if(empty($dobfirst))
				{
					$arr['dob']="";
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
				$join_datefirst=$this->input->post('join_date');
				 if(!empty($join_datefirst))
					{
						$expjoin_date=explode("/",$join_datefirst);
						$expjoin_date1=$expjoin_date[0];   // Month
						$expjoin_date2=$expjoin_date[1];   // Day
						$expjoin_date3=$expjoin_date[2];   // Year
						$join_date=$expjoin_date3.'-'.$expjoin_date1.'-'.$expjoin_date2;
						//$join_date=$expjoin_date3.$expjoin_date2.$expjoin_date1;
						$arr['join_date']=$join_date;
						
					}
				if(empty($join_datefirst))
				{
					$arr['join_date']="";
				}
			if(!empty($this->input->post('bankname')))
				{
				$arr['bankname']=$this->input->post('bankname');
				}
				else
				{
				 $arr['bankname']="";	
				}	
             if(!empty($this->input->post('branch')))
				{
				$arr['branch']=$this->input->post('branch');
				}
				else
				{
				 $arr['branch']="";	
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
             
			 $resignation_datefirst=$this->input->post('resignation_date');
				if(!empty($resignation_datefirst))
				{
					$expresig=explode("/",$resignation_datefirst);
					$expresig1=$expresig[0];
					$expresig2=$expresig[1];
					$expresig3=$expresig[2];
					$resignation_date=$expresig3.'-'.$expresig1.'-'.$expresig2;
					//$resignation_date=$expresig3.$expresig2.$expresig1;
					$arr['resignation_date']=$resignation_date;
				}
				if(empty($resignation_datefirst))
				{
					$arr['resignation_date']="";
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
				//echo "<pre>";
				//print_r($arr);
				//echo "</pre>";
				//die;
			$flg = $this->employeemodel->insertData($arr, $employee_ID);
			//$redirect=site_url('admin/add-employee');
           // redirect($redirect);
		     if (!empty($flg)) 
        {
             if(!empty($employee_ID))
			  {
                $this->session->set_flashdata('successmessage', 'Employee Update successfully');
			  }
			  else
			  {
				$this->session->set_flashdata('successmessage', 'Employee Added successfully');  
			  }
				$redirect=site_url('admin/employeelist');
                redirect($redirect);
            
        } 
        else 
        {
            $this->session->set_flashdata('errormessage', 'Oops! Something went wrong');
			$this->session->flashdata('errormessage');
			$redirect=site_url('admin/employeelist');
            redirect($redirect);
        }
		 }
	

	}
	 public function deleteemployee($id) {

        //$permission=admin_permission('D','cms-pages',$rtype=TRUE);

        $id = base64_decode(urldecode($id));
        $flg = $this->employeemodel->deleteemployee($id);
        if (!empty($flg)) {
            $this->session->set_flashdata('successmessage', 'Employee deleted successfully');
        } else {
            $this->session->set_flashdata('errormessage', 'Oops! something went wrong. Please try again');
        }
        $redirect=site_url('admin/employeelist');
        redirect($redirect);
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
	}