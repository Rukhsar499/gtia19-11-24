<?php
/*********************************************************
 * This helper is used for display list of users as JSON *
 *********************************************************/

/*function getusers()
{
    $CI = & get_instance();
    $CI->load->model('admin/usersmodel');
    $userslist=$CI->usersmodel->loadusersactive();
    if(!empty($userslist))
    {
        $getarr=array();
        $mainarr=array();
        foreach($userslist as $userdet)
        {
            $id=$userdet->id;
            $name=stripslashes($userdet->fname)." ".stripslashes($userdet->lname)." (".stripslashes($userdet->email).")";
            $getarr['id']=$id;
            $getarr['name']=$name;
            $mainarr[]=$getarr;
        }
        return json_encode($mainarr);
    }
    else
    {
        return "";
    }
}


function getLoginUser($code)
{
    $ci= & get_instance();
   
     $res=$ci->session->userdata('user_logged_in');
    if(!empty($res))
    {
      return $res[$code];
    }
    else
    {
        return "";
    }
}


function getusersnadmins()
{
    $CI = & get_instance();
    $CI->load->model('admin/usersmodel');
    $userslist=$CI->usersmodel->loadusersadminsactive();
    if(!empty($userslist))
    {
        $getarr=array();
        $mainarr=array();
        foreach($userslist as $key=>$userdet)
        {
            if(!empty($userdet))
            {
                foreach($userdet as $userdetlist)
                {
                    $id=$userdetlist->id;
                    if($key=="admin")
                    {
                        $adminstat=" - (admin)";
                    }
                    else
                    {
                        $adminstat="";
                    }
                    $name=stripslashes($userdetlist->fname)." ".stripslashes($userdetlist->lname).$adminstat." (".stripslashes($userdetlist->email).")";
                    $getarr['id']=$id.$adminstat;
                    $getarr['name']=$name;
                    $mainarr[]=$getarr;
                }
            }
        }
        return json_encode($mainarr);
    }
    else
    {
        return "";
    }
}

function getadmininboxnumber($adminuid)
{
    $CI = & get_instance();
    $CI->load->model('admin/messagemodel');
    $numberinbox=$CI->messagemodel->admininboxnumber($adminuid);
    if(!empty($numberinbox))
    {
        return '<span class="label label-primary pull-right">'.$numberinbox.'</span>';
    }
    else
    {
        return "";
    }
}

function newmessages($adminuid)
{
    $CI = & get_instance();
    $CI->load->model('admin/messagemodel');
    $numberinbox=$CI->messagemodel->admininboxnumber($adminuid);
    if(!empty($numberinbox))
    {
        return $numberinbox;
    }
    else
    {
        return "";
    }
}

function getadminsentnumber($adminuid)
{
    $CI = & get_instance();
    $CI->load->model('admin/messagemodel');
    $numbersent=$CI->messagemodel->adminsentnumber($adminuid);
    if(!empty($numbersent))
    {
        return '<span class="label label-primary pull-right">'.$numbersent.'</span>';
    }
    else
    {
        return "";
    }
}

function getadmintrashnumber($adminuid)
{
    $CI = & get_instance();
    $CI->load->model('admin/messagemodel');
    $numbertrash=$CI->messagemodel->admintrashnumber($adminuid);
    if(!empty($numbertrash))
    {
        return '<span class="label label-primary pull-right">'.$numbertrash.'</span>';
    }
    else
    {
        return "";
    }
}

function getuserinboxnumber($uid)
{
    $CI = & get_instance();
    $CI->load->model('front/messagemodel');
    $numberinbox=$CI->messagemodel->userinboxnumber($uid);
    if(!empty($numberinbox))
    {
        return '<span>'.$numberinbox.'</span>';
    }
    else
    {
        return "";
    }
}

function newmessagesuser($uid)
{
    $CI = & get_instance();
    $CI->load->model('front/messagemodel');
    $numberinbox=$CI->messagemodel->userinboxnumber($uid);
    if(!empty($numberinbox))
    {
        return $numberinbox;
    }
    else
    {
        return "";
    }
}

function getusersentnumber($uid)
{
    $CI = & get_instance();
    $CI->load->model('front/messagemodel');
    $numbersent=$CI->messagemodel->usersentnumber($uid);
    if(!empty($numbersent))
    {
        return '<span>'.$numbersent.'</span>';
    }
    else
    {
        return "";
    }
}

function getusertrashnumber($uid)
{
    $CI = & get_instance();
    $CI->load->model('front/messagemodel');
    $numbertrash=$CI->messagemodel->usertrashnumber($uid);
    if(!empty($numbertrash))
    {
        return '<span>'.$numbertrash.'</span>';
    }
    else
    {
        return "";
    }
}

function getticketnumber($arg)
{
    $CI = & get_instance();
    $CI->load->model('admin/ticketsupportmodel','ts');
    $states = get_ticket_states();

       foreach ($states as $state) {
           if($arg == $state->name)
           {
            $list = $CI->ts->get_where(array('a.state'=>$state->id));
           }
       }


    return count($list);
}

function get_ticket_topics()
{
     $CI = & get_instance();
     $CI->load->model('admin/ticketsupporttopicmodel','tst');
     return $CI->tst->getAll();
}

function get_ticket_states()
{
     $CI = & get_instance();
     $CI->load->model('admin/ticketsupportstatemodel','tss');
     return $CI->tss->getAll();
}

function check_ticket_state($arg)
{
    $states = get_ticket_states();
    $state_names = array();
    foreach($states as $state)
    {
      $state_names[] = $state->name;
    }
    
    if(in_array($arg,$state_names))
    {
      return true;
    }

    return false;
}

function get_user_tickets($id,$arg)
{
         $CI = & get_instance();
         $CI->load->model('admin/ticketsupportmodel','ts');
         $CI->load->library('pagination');
         $a['per_page'] = 5;
         $a['offset'] = empty($arg) ? 0 : $arg;

            $total = $CI->ts->getAll($id);
            $config['per_page'] =  $a['per_page']; 
            $config['base_url'] = base_url().'ticket-support.html/';
            $config['total_rows'] = count($total);
            $config['uri_segment'] = 2;
            $config['cur_page'] = $a['offset'];
            $config['full_tag_open'] = '<nav><ul class="pagination">';
            $config['full_tag_close'] = '</ul></nav>';
            $config['next_link'] = '&raquo;';
            $config['next_tag_open'] = '<li>';
            $config['next_tag_close'] = '</li>';
            $config['prev_link'] = '&laquo;';
            $config['prev_tag_open'] = '<li>';
            $config['prev_tag_close'] = '</li>';
            $config['last_link'] = '&rarr;';
            $config['last_tag_open'] = '<li>';
            $config['last_tag_close'] = '</li>';
            $config['first_link'] = '&larr;';
            $config['first_tag_open'] = '<li>';
            $config['first_tag_close'] = '</li>';
            $config['num_tag_open'] = '<li>';
            $config['num_tag_close'] = '</li>';
            $config['cur_tag_open'] = '<li class="active"><a href="#">';
            $config['cur_tag_close'] = '</a></li>';

        $CI->pagination->initialize($config); 
        $data['pagination'] = $CI->pagination->create_links();   
        $data['tickets'] = $CI->ts->getAll($id,$a);
         return $data;
}*/

function sociallinks($mediatype)
{
    $CI = & get_instance();
    $CI->load->model('admin/sitesettingsmodel','ss');
    $socialdet=$CI->ss->getsociallinks();
    if($mediatype=="facebook")
    {
        return $socialdet->fb_link;
    }
    if($mediatype=="twitter")
    {
        return $socialdet->tw_link;
    }
    if($mediatype=="googleplus")
    {
        return $socialdet->gp_link;
    }
    if($mediatype=="linkedin")
    {
        return $socialdet->li_link;
    }
    if($mediatype=="instagram")
    {
        return $socialdet->ins_link;
    }
    if($mediatype=="pininterest")
    {
        return $socialdet->pin_link;
    }
}

function get_menu_from_setting($name)
{
    $CI = & get_instance();
    $CI->load->model('admin/sitesettingsmodel','ss');
    $a = $socialdet=$CI->ss->getmenu($name);
	if(!empty($a))
	{	
    return json_decode($a[0]->menu);
	}
	else{
		
		return "";
	}

}


/*function getUnreadMessages()
{
        $CI = & get_instance();
        $CI->load->model('front/messagemodel');
        $r = $CI->messagemodel->userinboxnumber(get_from_session_front('id'));
        return ($r != 0) ? $r : 0 ; 
}

function getTicketReplyCount()
{
        $CI = & get_instance();
        $CI->load->model('admin/ticketsupportreplymodel');
        $r = $CI->ticketsupportreplymodel->unreplycount(get_from_session_front('id'));
        return !empty($r) ? $r : 0 ; 
}

function checkTicketReply($tid)
{
        $CI = & get_instance();
        $CI->load->model('admin/ticketsupportreplymodel');
        $r = $CI->ticketsupportreplymodel->checkReply($tid);
        return $r; 
}

function getUserProduct($pid,$field=null)
{
        $CI = & get_instance();
        $CI->load->model('admin/productmodel');
        return $CI->productmodel->getUserProduct($pid,$field);
}

function loaduserssingle($id)
{
    $CI = & get_instance();
    $CI->load->model('front/users', 'customer');
    $userdet = $CI->customer->loaduserssingle($id);
    if(!empty($userdet))
    {
        return $userdet;
    }
    else
    {
        return "";
    }
}
*/
