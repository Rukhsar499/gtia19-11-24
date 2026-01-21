<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Stockupdate  extends CI_Controller {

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
	
	public function stock_update()
	{
		$msg = "THERE IS NO BHALOBASA";

// use wordwrap() if lines are longer than 70 characters
$msg = wordwrap($msg,70);

// send email
mail("rtnsbithin@gmail.com","My subject",$msg);

mail("ashish.kumar@rtns.in","My subject",$msg);
	}
	
	
	
}	