<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Notice extends CI_Controller {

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
        //siteoffon();
       $this->load->helper('url', 'form');
        $this->load->library('form_validation');
    }
	
	// To show the from
	
	public function noticeboard($id=NULL)
	{
		employee_authenticate();
		$this->load->model('front/Noticemodel');
		$data=array();
        $data['noticedetails']=$this->Noticemodel->getnoticeAll();		
        $getsitename = getsitename();
        $this->layouts->set_title($getsitename . '');
        $this->layouts->render('front/noticeboard', $data);
	}
	public function getnoticedetails(){
		$this->load->model('front/Noticemodel');
		$notice_id="";
		 $notice_id=$this->input->post('noticeID');
		
		$flg=$this->Noticemodel->getnoticebyID($notice_id);
		echo $flg;
	}
	
	
	
}	