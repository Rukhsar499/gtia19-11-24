<?php
/************************************************
 * This helper is used for spares manage engineer Information *
 ************************************************/
 
function getengineername($employee_ID){
 $fl="";
 $CI = & get_instance();
 $CI->load->model('admin/Spareshelpmastermodel','spareshelpmastermodel');
 $name=$CI->spareshelpmastermodel->get_engineer_name_id($employee_ID);
 if(!empty($name) ){
	
 return $name;
 
 }
 else{
	 return "";
 }
}

function getproductname($productid){
 $fl="";
 $CI = & get_instance();
 $CI->load->model('admin/Spareshelpmastermodel','spareshelpmastermodel');
 $productname=$CI->spareshelpmastermodel->get_product_name_id($productid);
 if(!empty($productname)){
	
 return $productname;
 
 }
 else{
	 return "";
 }
}

function getmodelname($modelid){
 $fl="";
 $CI = & get_instance();
 $CI->load->model('admin/Spareshelpmastermodel','spareshelpmastermodel');
 $modelname=$CI->spareshelpmastermodel->get_model_name_id($modelid);
 if(!empty($modelname)){
	
 return $modelname;
 
 }
 else{
	 return "";
 }
}

