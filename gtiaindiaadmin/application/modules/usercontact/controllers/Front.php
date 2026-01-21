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

class Front extends MX_Controller {

    /**
     * This is the Constructor 
     **/
    public function __construct() {
        parent::__construct();
        $this->load->helper('url', 'form');
        $this->load->library('form_validation');
        $this->load->model('front/userinfomodel','userinfomodel');
        admin_authenticate();
		//$this->layouts->render('front/add_femployee',$data);
      
    }
	
	public function index(){
		
		echo "ggggggg";
		die;
		
	}
	
	 //=================== User info Contact start ===================================
	public function fcontactform()
	{
		echo "ggggggg";
		die;
	   //$this->load->model('front/userinfomodel','userinfomodel');
	   //$this->load->helper('security');
	   //$this->layouts->render('front/add_contact');
	   
	        $data=array();      
			$getsitename = getsitename();
			$this->layouts->set_title($getsitename . '');
			
			$this->layouts->render('usercontact/front/add_contact',$data);
	   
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
			$redirect=site_url('front/add_contact');
                redirect($redirect);
				$this->session->set_flashdata('successmessage', 'User Info Added successfully');
		
		
	}
	
}