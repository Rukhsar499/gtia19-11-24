<?php
/************************************************
 * This helper is used for Employee Information *
 ************************************************/
 
 function getnotice()
{
   $CI = & get_instance();
   $CI->load->model('front/Noticemodel');
   $sngdetails=$CI->Noticemodel->getrecentnotice(); 
   return $sngdetails ; 
	
}

function getempbirthday()
{
   $CI = & get_instance();
   $CI->load->model('front/Noticemodel');
   $sngdetails=$CI->Noticemodel->getempbirthdaybydate(); 
   return $sngdetails ; 
	
}

function getempbirthdayMonth()
{
   $CI = & get_instance();
   $CI->load->model('front/Noticemodel');
   $sngdetails=$CI->Noticemodel->getempbirthdaybymonth(); 
   return $sngdetails ; 
	
}

function getnoticeMonth()
{
   $CI = & get_instance();
   $CI->load->model('front/Noticemodel');
   $sngdetails=$CI->Noticemodel->getnoticebymonth(); 
   return $sngdetails ; 
	
}

function getprojetidBymanagerid($id)
{
   $projetid="";
   $CI = & get_instance();
   $CI->load->model('admin/Pmrelationmodel');
   $projetid=$CI->Pmrelationmodel->getprojetIDBYMNGR($id); 
   return $projetid ; 
	
}

function getDistanceBetweenPoints($lat1, $lon1, $lat2, $lon2) {
    $theta = $lon1 - $lon2;
    $miles = (sin(deg2rad($lat1)) * sin(deg2rad($lat2))) + (cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * cos(deg2rad($theta)));
    $miles = acos($miles);
    $miles = rad2deg($miles);
    $miles = $miles * 60 * 1.1515;
    //$feet = $miles * 5280;
    //$yards = $feet / 3;
    $kilometers = $miles * 1.609344;
    //$meters = $kilometers * 1000;
    return $kilometers;
}