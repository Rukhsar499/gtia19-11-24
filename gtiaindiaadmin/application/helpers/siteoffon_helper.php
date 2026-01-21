<?php
/************************************************
 * This helper is used for Site offline-Online Authentication *
 ************************************************/

function siteoffon()
{
   /* $CI = & get_instance();
    $CI->load->model('front/offlineonlinemodel');
    $onlinestatus=$CI->offlineonlinemodel->admindetail();
    if($onlinestatus==0)
    {
        $redirect=$CI->config->item('base_url')."site-offline.html";
        $fullurl='http://'.$_SERVER['HTTP_HOST'].$_SERVER['REQUEST_URI'];
        if($redirect!=$fullurl)
        {
            redirect($redirect);
        }
    }*/
}

function getsitename()
{
    $CI = & get_instance();
    $CI->load->model('admin/sitesettingsmodel');
    $detail=$CI->sitesettingsmodel->loadsitesettings();
    $sitename=$detail->sitename;
    return $sitename;
}

function changecreditdate($date){
   $CI = & get_instance();
   $datem=explode("/",$date);
   $newcredate=$datem[2].'-'.$datem[1].'-'.$datem[0];   
	return $newcredate;
}

function changepostdate($dateF){
	
$CI = & get_instance();
   $datem=explode("/",$dateF);
   $newcredatem=$datem[2].'-'.$datem[1].'-'.$datem[0];   
	return $newcredatem;	
}

function convert_number_to_words($number) {

//$number = 190908100.25;
   $no = round($number);
   $point = round($number - $no, 2) * 100;
   $hundred = null;
   $digits_1 = strlen($no);
   $i = 0;
   $str = array();
   $words = array('0' => '', '1' => 'One', '2' => 'Two',
    '3' => 'Three', '4' => 'Four', '5' => 'Five', '6' => 'Six',
    '7' => 'Seven', '8' => 'Eight', '9' => 'Nine',
    '10' => 'Ten', '11' => 'Eleven', '12' => 'Twelve',
    '13' => 'Thirteen', '14' => 'Fourteen',
    '15' => 'Fifteen', '16' => 'Sixteen', '17' => 'Seventeen',
    '18' => 'Eighteen', '19' =>'Nineteen', '20' => 'Twenty',
    '30' => 'Thirty', '40' => 'Forty', '50' => 'Fifty',
    '60' => 'Sixty', '70' => 'Seventy',
    '80' => 'Eighty', '90' => 'Ninety');
   $digits = array('', 'Hundred', 'Thousand', 'Lakh', 'Crore');
   while ($i < $digits_1) {
     $divider = ($i == 2) ? 10 : 100;
     $number = floor($no % $divider);
     $no = floor($no / $divider);
     $i += ($divider == 10) ? 1 : 2;
     if ($number) {
        $plural = (($counter = count($str)) && $number > 9) ? 's' : null;
        $hundred = ($counter == 1 && $str[0]) ? ' and ' : null;
        $str [] = ($number < 21) ? $words[$number] .
            " " . $digits[$counter] . $plural . " " . $hundred
            :
            $words[floor($number / 10) * 10]
            . " " . $words[$number % 10] . " "
            . $digits[$counter] . $plural . " " . $hundred;
     } else $str[] = null;
  }
  $str = array_reverse($str);
  $result = implode('', $str);
  $points = ($point) ?
    "." . $words[$point / 10] . " " . 
          $words[$point = $point % 10] : '';
		  if($points){
		  
 // $convertPrise= "Rupees  " . $result .  $points . " Paise   Only";
   $convertPrise= "Rupees  " . $result .  "    Only";
  } 
  else{
  
  $convertPrise= "Rupees  " . $result . "Only  " ;
  }
  
  return $convertPrise;

}

function checkgetyear($invoice_date){

$t=explode("-", $invoice_date) ;

//$year=$t[2].'-'.$t[1].'-'.$t[0];
				
				
				if(is_array($t)){
				
				if($t[1]=='01')
				{
				 $y='Jan';
				}
				else if($t[1]=='02')
				{
				
				$y='Feb';
				}
				else if($t[1]=='03')
				{
				
				$y='Mar';
				}
				else if($t[1]=='04')
				{
				
				$y='April';
				}
				else if($t[1]=='05')
				{
				
				$y='May';
				}
				else if($t[1]=='06')
				{
				
				$y='Jun';
				}
				else if($t[1]=='07')
				{
				
				$y='Jul';
				}
				else if($t[1]=='08')
				{
				
				$y='Aug';
				}
				 else if($t[1]=='09')
				{
				
				  $y='Sep';
				}
				else if($t[1]=='10')
				{
				
				$y='Oct';
				}
				else if($t[1]=='11')
				{
				
				$y='Nov';
				}
				else if($t[1]=='12')
				{
				
				$y='Dec';
				}
				
		}
		
		
		
		
		###################################MITRUNJOY BALAM ############################################################
		  if($y=='Dec'){

$month="December";
}
if($y=='Jan'){

$month="January";
}
if($y=='Feb'){

$month="February";
}
if($y=='Mar'){

$month="March";
}
if($y=='Apr'){

$month="April";
}
if($y=='May'){

$month="May";
}
if($y=='Jun'){

$month="June";
}
if($y=='Jul'){

$month="July";
}
if($y=='Sep'){

$month="September";
}
if($y=='Oct'){

$month="October";
}
if($y=='Nov'){

$month="November";
}

return $month.'/'.$t[2];

}
// Below these function for Dashboard
/*
function getmumbaiuser()
{
    $CI = & get_instance();
    $CI->load->model('admin/biharempmodel');
    $usertotal=$CI->biharempmodel->dashboardpage_mumbai_member();
    //$totaluser=$usertotal->TMcount;
	
    return $usertotal;
}
function get_totalimages_upload()
{
    $CI = & get_instance();
    $CI->load->model('admin/biharempmodel');
    $imagestotal=$CI->biharempmodel->total_images_upload();
     return $imagestotal;
	
   
}
function get_upload_document()
{
	$CI = & get_instance();
    $CI->load->model('admin/biharempmodel');
    $documenttotal=$CI->biharempmodel->total_upload_document();
     return $documenttotal;
	
}
function get_cancelled_cheque()
{
	$CI = & get_instance();
    $CI->load->model('admin/biharempmodel');
    $chequetotal=$CI->biharempmodel->total_cancelled_cheque();
     return $chequetotal;
}
function get_cheque_pan()
{
	$CI = & get_instance();
    $CI->load->model('admin/biharempmodel');
    $pantotal=$CI->biharempmodel->total_cheque_pan();
     return $pantotal;
}
function get_address_proof()
{
	$CI = & get_instance();
    $CI->load->model('admin/biharempmodel');
    $addresstotal=$CI->biharempmodel->total_address_proof();
     return $addresstotal;
}
function get_signature()
{
	$CI = & get_instance();
    $CI->load->model('admin/biharempmodel');
    $signaturetotal=$CI->biharempmodel->total_signature();
     return $signaturetotal;
}
*/
