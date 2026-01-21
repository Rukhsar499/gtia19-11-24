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
        $this->load->model('admin/Contactmodel','contactmodel');
        admin_authenticate();
       
    }

   
    public function contact() {
						
	    $contactdet = $this->contactmodel->loadcontact();
        $data['contactdet'] =$contactdet;
        $getsitename = getsitename();
        $this->layouts->set_title($getsitename . ' | Contact Pages');
        $this->layouts->render('admin/contactlist', $data, 'admin');
    }
	
	 public function formcontact($id = NULL) {
        $name = "";
        $data = array();
        if (!empty($id)) {
           
            $id = base64_decode(urldecode($id));
            $contactlist = $this->contactmodel->contactsingle($id);
            $data['contactlist'] = $contactlist;
            $name = "Edit Contact";
            
        } else {

            
            $name = "Add Contact";
        }

        $getsitename = getsitename();
        $this->layouts->set_title($getsitename . ' | ' . $name);
        $this->layouts->render('admin/contactform', $data, 'admin');
    }

    // For Insert
	public function contactentry($id=NULL)
    {
		
	   $this->load->model('admin/contactmodel');
	   $this->load->helper('security');
       
		
		/*$this->form_validation->set_rules('unique_id', 'Unique Id', 'trim|required|is_unique[tbl_mumbai.unique_id]|xss_clean');*/
        $this->form_validation->set_rules('name', 'Name', 'trim|required|xss_clean');
        $this->form_validation->set_rules('email', 'Email', 'trim|required|xss_clean');
     
		
         if ($this->form_validation->run() != FALSE) 
		 {
				
			if(!empty($id))
			{
			$id = base64_decode(urldecode($id));
			}
			else
			{
				$id ="";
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
			
			if(!empty($this->input->post('email')))
			{
			$arr['email']=$this->input->post('email');
			}
			else
			{
			 $arr['email']="";	
			}
			if(!empty($this->input->post('address')))
			{
			$arr['address']=$this->input->post('address');
			}
			else
			{
			 $arr['address']="";	
			}
			$flg = $this->contactmodel->insertData($arr, $id);
			
		   /* if ($_FILES['user_image']['name'] != "") {
            $config['upload_path'] = './assets/upload/profile_images/';
            //$config['upload_path'] = APPPATH."../upload/profile_images";
            $config['max_size'] = '102400';
            $config['allowed_types'] = 'gif|jpg|jpeg|png';
            $config['file_name'] = time();
            //echo '<pre>';print_r($config);exit;
            $this->load->library('uploads', $config);
            if (!$this->upload->do_upload('user_image')) {
                echo $this->upload->display_errors();exit;
            } else {
                $this->load->helper('file');
                delete_files(base_url('upload/profile_images') . "/" . $this->input->post('user_image'));
                $data = array('upload_data' => $this->upload->data());
                $image_name = $data['upload_data']['file_name'];
                $flg = $flg=$this->salarymodel->insertData($arr,$id);
            }
        } else {
            $image_name = $this->input->post('user_image');
            $flg = $flg=$this->salarymodel->insertData($arr,$id);
        }
        */
			//echo $id;
			//echo "<pre>";
			//print_r($arr);
			//echo "</pre>";
			
			//die;
			
		
		   
		   
		  
             if(!empty($id))
			  {
                $this->session->set_flashdata('successmessage', 'Contact Update successfully');
			  }
			  else
			  {
				$this->session->set_flashdata('successmessage', 'Contact Added successfully');  
			  }
				$redirect=site_url('admin/contactlist');
                redirect($redirect);
            
        } 
        else 
        {
            $this->session->set_flashdata('errormessage', 'Oops! Something went wrong');
			$this->session->flashdata('errormessage');
			$redirect=site_url('admin/contactlist');
            redirect($redirect);
        }
			
        
			   
		 
	}
	
	 public function deletecontact($id) {

        //$permission=admin_permission('D','cms-pages',$rtype=TRUE);

        $id = base64_decode(urldecode($id));
        $flg = $this->contactmodel->deletecontact($id);
        if (!empty($flg)) {
            $this->session->set_flashdata('successmessage', 'Contact deleted successfully');
        } else {
            $this->session->set_flashdata('errormessage', 'Oops! something went wrong. Please try again');
        }
        $redirect=site_url('admin/contactlist');
        redirect($redirect);
    }
}