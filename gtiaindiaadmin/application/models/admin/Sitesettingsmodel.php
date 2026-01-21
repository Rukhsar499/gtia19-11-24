<?php
class sitesettingsmodel extends CI_Model
{
    public function __construct()
	{
        parent::__construct();
        $this->load->database();
	}
    
	public function loadsitesettings()
	{
		$sql="select * from tbl_site_settings where id='1'";
		$query=$this->db->query($sql);
		$row=$query->row();
		if(!empty($row))
		{
			return $row;
		}
		else
		{
			return "";
		}
	}
	
	public function updsitesettings()
	{
		$sitename=$this->input->post('sitename');
		$prod_mess=$this->input->post('prod_mess');//add on 20.06.2016 saumya
		$fb_link=$this->input->post('fb_link');
		$tw_link=$this->input->post('tw_link');
		$gp_link=$this->input->post('gp_link');
		$li_link=$this->input->post('li_link');
		$ins_link=$this->input->post('ins_link');
		$pin_link=$this->input->post('pin_link');
		$online_status=$this->input->post('online_status');
		$sql="update tbl_site_settings set sitename='".$sitename."',prod_mess='".$prod_mess."',fb_link='".$fb_link."',tw_link='".$tw_link."',gp_link='".$gp_link."',li_link='".$li_link."',ins_link='".$ins_link."',pin_link='".$pin_link."',online_status='".$online_status."' where id='1'";
		$query=$this->db->query($sql);
		if(!empty($query))
		{
			return 1;
		}
		else
		{
			return "";
		}
	}

	public function getsociallinks()
	{
		$sql="select fb_link,tw_link,gp_link,li_link,ins_link,pin_link from tbl_site_settings where id='1'";
		$query=$this->db->query($sql);
		$row=$query->row();
		if(!empty($row))
		{
			return $row;
		}
		else
		{
			return "";
		}
	}
     
    
	

	public function getmenu($name)
	{
		return $this->db->where('name',$name)->get('tbl_menu_settings')->result();
	}

	public function getallmenu()
	{
		return $this->db->get('tbl_menu_settings')->result();
	}

public function addmenu($data,$where,$pid=null,$sub)
	{
		$menu = (array)get_menu_from_setting($where);
		$c = count($menu);
		if($pid != null)
		{
		   if(!empty($sub))
		   {
		   	$menu[$sub]['submenu'][$pid] = $data;
		   }
		   else
		   { 	
			$menu[$pid] = $data;
		   }
		}
		else
		{
		   if(!empty($sub))
		   {
		   	$c = count($menu[$sub]->submenu);	
		   	$k = 'sm'.($c+1);
		   	$menu[$sub]->submenu->$k = $data;
		   }
		   else
		   { 	
			$menu['p'.$c] = $data;
		   }
			
		}

		$update['menu'] = json_encode($menu);

		return $this->db->where('name',$where)->update('tbl_menu_settings',$update);

	}

	public function updatemenu($data,$where)
	{

		$update['menu'] = json_encode($data);

		return $this->db->where('name',$where)->update('tbl_menu_settings',$update);

	}

   public function getmenuitem($id)
   {
   		$menu = get_menu_from_setting('admin_sidebar');
   		if(!empty($menu))
   		{

   			return is_object($menu) ? $menu->$id : $menu[$id];
   		}

   		return array();

   }

public function updatemenuitem($id,$data,$pid=null,$sub='')
  {	
  		$where = 'admin_sidebar';
  		$m = get_menu_from_setting($where);
  		$menu = &$m;

   		if(!empty($menu))
   		{
   			if($pid != null)
   			{
   				$menu[$pid] = $data;
   			}
   			else
   			{
   			 if(!empty($sub))
   			 {
   			 	$menu->$id->submenu->$sub = $data;
   			 }
   			 else
   			 {
   			 	$menu->$id = $data;
   			 }
   			}
   		}
		
		
		$update['menu'] = json_encode($menu);

		return $this->db->where('name',$where)->update('tbl_menu_settings',$update);

  }


	/*public function getmenu($name)
	{
		return $this->db->where('name',$name)->get('tbl_menu_settings')->result();
	}

	public function getallmenu()
	{
		return $this->db->get('tbl_menu_settings')->result();
	}
    
	public function addmenu($data,$where)
	{
		$menu = get_menu_from_setting($where);

		$menu[] = $data;

		$update['menu'] = json_encode($menu);

		return $this->db->where('name',$where)->update('tbl_menu_settings',$update);

	}

	public function updatemenu($data,$where)
	{

		$update['menu'] = json_encode($data);

		return $this->db->where('name',$where)->update('tbl_menu_settings',$update);

	}

   public function getmenuitem($id)
   {
   		$menu = get_menu_from_setting('admin_sidebar');
   		if(!empty($menu))
   		{
   			return $menu[$id];
   		}

   		return array();

   }

  public function updatemenuitem($id,$data)
  {	
  		$where = 'admin_sidebar';
  		$m = get_menu_from_setting($where);
  		$menu = &$m;
   		if(!empty($menu))
   		{
   			 $menu[$id] = $data;
   		}
		
		$update['menu'] = json_encode($menu);

		return $this->db->where('name',$where)->update('tbl_menu_settings',$update);

  }*/

}
