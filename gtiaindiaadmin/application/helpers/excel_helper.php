<?php
/************************************************
 * This helper is used for Excel Authentication *
 ************************************************/



function exceluniquecheck($name)
{
	
    $CI = & get_instance();
    $CI->load->model('admin/excelmodel');
    $excelname=$CI->excelmodel->getExcelName($name);
    return $excelname;
}