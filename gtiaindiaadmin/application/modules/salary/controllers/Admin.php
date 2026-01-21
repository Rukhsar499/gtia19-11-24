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
        $this->load->model('admin/salarymodel','salarymodel');
        admin_authenticate();
       
    }

   
    public function salary() {
						
	    $salarydet = $this->salarymodel->loadsalary();
        $data['salarydet'] =$salarydet;
        $getsitename = getsitename();
        $this->layouts->set_title($getsitename . ' | Salary Pages');
        $this->layouts->render('admin/salarylist', $data, 'admin');
    }
	
	 public function formsalary($id = NULL) {
        $name = "";
        $data = array();
        if (!empty($id)) {
           
            $id = base64_decode(urldecode($id));
            $salarylist = $this->salarymodel->loadsalarysingle($id);
            $data['salarylist'] = $salarylist;
            $name = "Edit Salary";
            
        } else {

            
            $name = "Add Salary";
        }

        $getsitename = getsitename();
        $this->layouts->set_title($getsitename . ' | ' . $name);
        $this->layouts->render('admin/salaryform', $data, 'admin');
    }

    // For Insert
	public function salaryentry($id=NULL)
    {
		
	   $this->load->model('admin/salarymodel');
	   $this->load->helper('security');
       
		
		/*$this->form_validation->set_rules('unique_id', 'Unique Id', 'trim|required|is_unique[tbl_mumbai.unique_id]|xss_clean');*/
        $this->form_validation->set_rules('name', 'Name', 'trim|required|xss_clean');
        $this->form_validation->set_rules('rs', 'Rs', 'trim|required|xss_clean');
     
		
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
			
			if(!empty($this->input->post('code')))
			{
			$arr['code']=$this->input->post('code');
			}
			else
			{
			 $arr['code']="";	
			}
			if(!empty($this->input->post('rs')))
			{
			$arr['rs']=$this->input->post('rs');
			}
			else
			{
			 $arr['rs']="";	
			}
			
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
			
			
			if ($_FILES['image']['name'] != "") {
            $config['upload_path'] = './assets/upload/profile_images/';
            //$config['upload_path'] = APPPATH."../upload/profile_images";
            $config['max_size'] = '102400';
            $config['allowed_types'] = 'gif|jpg|jpeg|png';
            $config['file_name'] = $_FILES['image']['name'];  // Image Name store Here
            //echo '<pre>';print_r($config);exit;
            $this->load->library('upload', $config);
            if (!$this->upload->do_upload('image')) {
                echo $this->upload->display_errors();exit;
            } else {
                $this->load->helper('file');
               
				if(!empty($_FILES['image']['name']))
				{
					unlink(('./assets/upload/profile_images') . "/" . $this->input->post('old_image')); // old image delete
				}
                $data = array('upload_data' => $this->upload->data());
                $image_name = $data['upload_data']['file_name'];
				 $arr['image']=$image_name;
                $flg = $this->salarymodel->insertData($arr, $id);
            }
        } else {
            $image_name = $this->input->post('old_image');
			
                $arr['image']=$image_name;
                $flg = $this->salarymodel->insertData($arr, $id);
        }
		   //$flg=$this->salarymodel->insertData($arr,$id);
		   
		   
		   
		   if (!empty($flg)) 
        {
             if(!empty($id))
			  {
                $this->session->set_flashdata('successmessage', 'Salary Update successfully');
			  }
			  else
			  {
				$this->session->set_flashdata('successmessage', 'Salary Added successfully');  
			  }
				$redirect=site_url('admin/salary');
                redirect($redirect);
            
        } 
        else 
        {
            $this->session->set_flashdata('errormessage', 'Oops! Something went wrong');
			$this->session->flashdata('errormessage');
			$redirect=site_url('admin/salary');
            redirect($redirect);
        }
			
        }
			   
		 
	}
	
	 public function deletesalary($id) {

        //$permission=admin_permission('D','cms-pages',$rtype=TRUE);

        $id = base64_decode(urldecode($id));
        $flg = $this->salarymodel->deletesalary($id);
        if (!empty($flg)) {
            $this->session->set_flashdata('successmessage', 'Salary deleted successfully');
        } else {
            $this->session->set_flashdata('errormessage', 'Oops! something went wrong. Please try again');
        }
        $redirect=site_url('admin/salary');
        redirect($redirect);
    }
}