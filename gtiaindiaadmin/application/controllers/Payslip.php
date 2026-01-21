<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Payslip extends CI_Controller {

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
	
	public function payslipform($id=NULL)
	{
		employee_authenticate();
		$data=array();      
        $getsitename = getsitename();
        $this->layouts->set_title($getsitename . '');
        $this->layouts->render('front/add_payslip', $data);
	}
	
	public function payslipcreate(){
		
        $data=array();
		
			$payslipempID="";
			$projectid="";
			$payslipyear="";
			$payslipmonth="";
			$portal_id="";
			$payslipmonthname="";
			$payslipempID=$this->input->post('payslipempID');
			$projectid=$this->input->post('projectid');
			$payslipyear=$this->input->post('payslipyear');
			$payslipmonth=$this->input->post('payslipmonth');
			$portal_id=$this->input->post('portal_id');
			$payslipmonthname=$this->input->post('payslipmonthname');
			$data['payslipyear']=$payslipyear;
			$data['payslipmonthname']=$payslipmonthname;
			$this->load->model('front/Userpayslipmodel','Employeepayslipmodel');
            $data['paysliplistpdf']=$this->Employeepayslipmodel->usergetpayslipdetailsbypdf($projectid,$payslipempID,$portal_id,$payslipyear,$payslipmonth);

	//load mPDF library
		$this->load->library('m_pdf');
		//load mPDF library
 		//$this->load->model('admin/accountsearchmodel');
		
		
		//now pass the data//
		
				$html=$this->load->view('front/payslipdf',$data, true); //load the pdf_output.php by passing our data and get all data in $html varriable.
 	 
		//this the the PDF filename that user will get to download
		$pdfFilePath ="payslip".time()."-download.pdf";
 
		
		//actually, you can pass mPDF parameter on this load() function
		$pdf = $this->m_pdf->load();
		//generate the PDF!
		$pdf->WriteHTML($html,2);
		//offer it to user via browser download! (The PDF won't be saved on your server HDD)
		$pdf->Output($pdfFilePath, "D");
		 
	
	
	}
	
}	