<?php
class Projectmanagermodel extends CI_Model
{
    public function __construct()
	{
		
        	parent::__construct();
          	$this->load->database();
	}
	
	
    public function getAllData()
    {
        
         //$sql="select * FROM project_managers WHERE deletion_flag=0";
		 
		 $sql="select UM.manager_id as managerid,UM.name as managername,UM.email as manageremail,UM.address  as address,UM.status as status,UM.employee_ID as employeeID,UM.password as propassword, VM.* FROM project_managers UM,employee_information VM WHERE UM.employee_ID=VM.employee_ID AND UM.deletion_flag=0";


       /*  if(!empty($id))
         {

         $sql="select mng.id,mng.name,cat.name as catname,mng.email,mng.status from ".tablename('managers')." mng,".tablename('services')." cat where mng.service_id = cat.id and cat.id=".$id."";

         }
		 */

         $query=$this->db->query($sql);
         return $query->result();

    }
	
	public function managerupdate($data,$id)
    {
		
        $maildata=array();
           
 
        if(!empty($id))
        {
			
            if($this->input->post('password')!="")
               {
                  $data['password']=sha1($data['password'].":project");
               }
               else
               {

                  $result=$this->getData($id);
                  $data['password']=$result->password;
               }
            $data['modified_date']=date("Y-m-d H:i:s");
  
            $this->db->where('manager_id', $id); 
            $this->db->update('project_managers', $data); 
              if($this->input->post('password')!="")
                {
					   $message=" Hi ".$data['name']." Please check your login details";
                       $message.="<p>Login details of Rtns Project Manager</p> ";
                       $message .="<p style=\"border: 1px solid #f0f0f0;padding: 12px;background-color: #f0f0f0;\"><strong style=\"display:block;\">Email : </strong> " . $this->input->post('email') . "</p>";
                       $message .="<p style=\"border: 1px solid #f0f0f0;padding: 12px;background-color: #f0f0f0;\"><strong style=\"display:block;\" >Password : </strong> " . $this->input->post('password') . "</p>";
                        $maildata['message'] =$message;    
                         $maildata['email'] = $this->input->post('email');   
                       $maildata['subject'] ="Web Portal Service Manager "; 
                       $maildata['heading']="Web Portal Service Manager ";  

                         projectmanager_mail($maildata);

                  }
            return 1;
        }
        else
        {
            $data['password']=sha1($data['password'].":project");

            $data['created_date']=date("Y-m-d H:i:s");
            $data['status']=1;
            $data['modified_date']=date("Y-m-d H:i:s");

           $this->db->insert('project_managers', $data); 

            $idx=$this->db->insert_id();
             $message=" Hi ".$data['name']." Please check your login details";
             $message.="<p>Login details of Rtns Project Manager</p> ";
             $message .="<p style=\"border: 1px solid #f0f0f0;padding: 12px;background-color: #f0f0f0;\"><strong style=\"display:block;\">Email : </strong> " . $this->input->post('email') . "</p>";
             $message .="<p style=\"border: 1px solid #f0f0f0;padding: 12px;background-color: #f0f0f0;\"><strong style=\"display:block;\" >Password : </strong> " . $this->input->post('password') . "</p>";
             $maildata['message'] =$message;    
             $maildata['email'] = $this->input->post('email');   
             $maildata['subject'] ="Web Portal Service Manager "; 
             $maildata['heading']="Web Portal Service Manager ";  

             projectmanager_mail($maildata);



            return $idx;
        }
    }
	
	public function getData($id)
    {
       
        //$results= $this->db->get_where('project_managers', array('manager_id' => $id))->row();

                
            //return $results;
			
			$sql="select UM.manager_id as managerid,UM.name as managername,UM.email as manageremail,UM.address  as address,UM.status as status,UM.employee_ID as employeeID,VM.* FROM project_managers UM,employee_information VM WHERE UM.employee_ID=VM.employee_ID AND UM.deletion_flag=0 AND UM.manager_id=".$id."";
	        $query=$this->db->query($sql);
            return $query->row(); 
        
    }
	
	 public function isunique($where)
    {
        $c = $this->db->where($where)->count_all_results('project_managers');
        return $c === 0 ? TRUE : FALSE;


    }
	
	public function deletemanager($id)
    {
        $sql="UPDATE   project_managers SET deletion_flag=1 where manager_id=".$id;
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
	
	public function statusmanager($id)
    {
        $sql="select status from project_managers where manager_id=".$id;
        $query=$this->db->query($sql);
        $r=$query->row();
                
        $status=$r->status;
                
        if($status==1)
        {
            $ssql="update project_managers set status='0' where manager_id=".$id;
        }
        if($status==0)
        {
            $ssql="update project_managers set status='1' where manager_id=".$id;
        }
        $qquery=$this->db->query($ssql);
        if(!empty($qquery))
        {
            return 1;
        }
        else
        {
            return "";
        }
    }
	
	public function getprojectmanagerEmployeeID($managerid){
		
		$sql="select employee_ID from project_managers where manager_id=".$managerid;
        $query=$this->db->query($sql);
        $r=$query->row();
		return $r->employee_ID;
		
	}
	
	
}	