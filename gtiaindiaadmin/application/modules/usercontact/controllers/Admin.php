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
        //$this->load->library('form_validation');
       // $this->load->model('admin/employeemodel','employeemodel');
        admin_authenticate();
       
    }
	 //======================================================================
	  public function ucontactlist()
	  {
		  echo "balm";
		  die;
		  /*$this->load->model('front/userinfomodel','userinfomodel');
		   $data['alluserinfolist'] = $this->userinfomodel->getallUserinfo();
        $getsitename = getsitename();
        $this->layouts->set_title($getsitename . ' | User Info List');
        $this->layouts->render('admin/ucontact_list', $data, 'admin');*/
		  
	  }
	  
	  //=============================================================================
	
}