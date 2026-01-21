<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Navigation {

    private $_pages = array();

    public function __construct() {
        //$this->CI = & get_instance();
       // $this->CI->load->model('front/cms', 'cms');
       // $this->_pages = $this->CI->cms->getCMSPages();
    }

    public function topmenu($selected = '') {

       /* $currenturl=trim(str_replace("http://www.trueconsumeralliance.com/"," ",base_url(uri_string())));

        $res = $this->_pages;

        $out = '';
        if (count($res) > 0) {


            $out = '<ul class="nav navbar-nav nav_menu">';
            

            foreach ($res as $row) {


                (strcasecmp($row->id, $selected) == 0 ) ? $class = "class=active" : $class = "";

                $name = ucwords(strtolower($row->title));
                
                                  $arr=array('my-profile','edit-profile','user-review','user-product','add-product');
                                  $found=false;
                                  
                                      if(!empty($arr))
                                                {
                                                    foreach($arr as $r)
                                                    {
                                                        echo strpos($r,$currenturl);
                                                        if((strpos($r,$currenturl)!=false))
                                                        {
                                                            $found=true; break;
                                                        }
                                                    }
                                                }
                                       
                                                

              if ($found) {
             
                    if ($row->alias == "home") {
                        $out .= '<li ' . $class . '> <a href="' . base_url() . '">' . $name . '</a> </li>';
                    } else {
                        //$out .= '<li '.$class.'> <a href="'.site_url($row->alias).'">'.$name.'</a> </li>';	
                        continue;
                    }
                } else {
                    if (!in_array($row->alias, $this->CI->config->item('auth_pages'))) {
                        if ($row->alias == "home") {
                            $out .= '<li ' . $class . '> <a href="' . base_url() . '">' . $name . '</a> </li>';
                        } else {
                            $out .= '<li ' . $class . '> <a href="' . site_url($row->alias) . '">' . $name . '</a> </li>';
                        }
                    }
                }
            }
            
        }
        $out .= '</ul>';
        return $out;*/
        
        
             $currenturl=trim(str_replace(base_url()," ",base_url(uri_string())));
      $arr=array('my-profile','edit-profile','user-review','user-product','add-product','message-inbox','message-sent','message-trash','compose-message','ticket-support','product');
                                  $found=0;
                                  
                                      if(!empty($arr))
                                                {
                                                    foreach($arr as $r)
                                                    { 
                                                        if((strpos($currenturl,$r) !== false))
                                                        {
                                                            $found=1; break;
                                                        }

                                                    }
                                                    
                                                    
                                                    

                                                }
                                       


        $res = $this->_pages;

        $out = '';
        $class = '';
        if (count($res) > 0) {

            $out = '<ul class="nav navbar-nav nav_menu">';
            
           if($found==1)
             {
						    $out .= '<li ' . $class . '> <a href="' . base_url() . '">Home</a> </li>';
             }
		else{
				    foreach ($res as $row) {


					(strcasecmp($row->id, $selected) == 0 ) ? $class = "class=active" : $class = "";

					//$name = ucwords(strtolower($row->title));
				
					if (!in_array($row->alias, $this->CI->config->item('auth_pages'))) {
						if ($row->alias == "home") {
						    $out .= '<li ' . $class . '> <a href="' . base_url() . '">' . $row->title . '</a> </li>';
						} else {
						    $out .= '<li ' . $class . '> <a href="' . site_url($row->alias) . '">' .$row->title . '</a> </li>';
						}
					    }
				    }
                    $a=$_SERVER['PHP_SELF'];
                  (strpos($a,'article.html') !== false) ? $class = "class=active" : $class = "";

                   $out .= '<li ' . $class . '> <a href="' . site_url('article') . '">Aricles & Reports</a> </li>';




                    (strpos($a,'latest-news.html') !== false) ? $class = "class=active" : $class = "";

                   $out .= '<li ' . $class . '> <a href="' . site_url('latest-news') . '">Latest News</a> </li>';

                }
            
        }
        $out .= '</ul>';
        return $out;
    }
     
    public function bottommenu() {
        $res = $this->CI->cms->getBootom();

        $out = '';
        if (count($res) > 0) {

            foreach ($res as $row) {
                $name = ucwords(strtolower($row->title));
                if ($row->alias == "home") {
                    $out .= '<a href="' . base_url() . '">' . $name . '</a>';
                } else {
                    if ($row->alias == "ticket-support") {

                        if (front_auth()) {
                            $out .= '<a href="' . site_url($row->alias) . '">' . $name . '</a>';
                        }
                    } else {

                        $out .= '<a href="' . site_url($row->alias) . '">' . $name . '</a>';
                    }
                }
            }
        }

        return $out;
    }
  function generate_top_menu()
{
	$CI = & get_instance();
    	$db =& DB();
	
	
    	$db->where('status', 1);
	
	$db->where('parentid', '0');
       
	//$db->order_by('productCategoryName', 'ASC');
	$result = $db->get('tbl_cat_subcat')->result();
	$menu = array();

	foreach($result as $cat)
    	{
		$featured = array(); 
		$subcat1 = array();

		$where=array(
			'tbl_cat_subcat.status'=>1,
                        
			'tbl_cat_subcat.parentid'=>$cat->id
                  );
		$db->where($where);
		
             	$db->select('tbl_cat_subcat.*');
		
		$f_result=$db->get('tbl_cat_subcat')->result();
	 
		foreach($f_result as $subcat)
    	{
                    $subcat1[]=array(
                                    'subcatid'      => $subcat->id,
                                    'subcatname'           => $subcat->name,
				    'subcatslug'=> $subcat->alias,


                                    );
        }
		$menu[]=array(
                    'catName'  => $cat->name,
                    'catId'  => $cat->id,
                    'subcatName'  => $subcat1,
                    
                    );

		 
        
	}

	return $menu;

	//echo "<pre>";
	//print_r($menu);
	//exit();
}
    function myaccountmenu() {
        
    }

}
