<?php
class Imagesmodel extends CI_Model
{
    public function __construct()
	{
        parent::__construct();
        $this->load->database();
	}
    
	
	 public function getimagesAll()
		{
			$sql="select * from tbl_images";
			$query=$this->db->query($sql);
			$result=$query->result();
			if(!empty($result))
			{
				return $result;
			}
			else
			{
				return "";
			}
		}
	
	    public function checkuniqueid($unique_id){

       

          $sql="select * from  tbl_images where employee_ID=".$unique_id."";

           

            $query=$this->db->query($sql);

            $row=$query->row();

            if(!empty($row))

            {

                return 1;

            }

            else

            {

                return "";

            }

       

        }

       

        public function insertscannedimage($arr)

        {

           

           

                $chk=$this->db->insert('tbl_images', $arr);

                if(!empty($chk))

                {

                    $cid=$this->db->insert_id();

                    return $cid;

                   

                }

               

           

           

        }

       

        public function updatescannedimage($arr,$id)

        {

           

           

                $this->db->where('id', $id);

                $query = $this->db->update('tbl_images', $arr);

                if(!empty($query))

                {           

                   return 1;

                }

               

           

           

        }
		
		public function updatescannedimagebyapi($arr,$id)

        {

           

           

                $this->db->where('employee_ID', $id);

                $query = $this->db->update('tbl_images', $arr);

                if(!empty($query))

                {           

                   return 1;

                }

               

           

           

        }
		
		/*public function insertImages($arr,$id)
        {
			
			if(empty($id))
			{
        		$chk=$this->db->insert('tbl_images', $arr); 
        		if(!empty($chk))
        		{
        			$cid=$this->db->insert_id();
					return $cid;
        			
        		}
				
			}
			if(!empty($id))
		   {
        		$this->db->where('id', $id);
        		$query = $this->db->update('tbl_images', $arr);
        		if(!empty($query))
        		{			
        	       return 1;
				}
				
		   }	
          
        }*/
		
		public function getImagesID($id)
		{
			$sql="select * from  tbl_images where id='".$id."'";
			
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
		
		public function getimginemp($id,$empid)
		{
			$sql="select * from  tbl_images where id=".$id." and employee_ID=".$empid." and 
			      	deletion_flag=0";
			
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
		
		public function deleteImgmodel($id)
		{
			$sql="delete from tbl_images where id='".$id."'";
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
		
		public function scanimageDetails($empid)
		{
			$sql="select * from  tbl_images where employee_ID=".$empid." and 
			      	deletion_flag=0";
			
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
		
		public function getempuserimagedetails($empid){
			
		$sql="SELECT UM.employee_ID,UM.name,UM.email,UM.mobile,UM.designation,VM.employee_ID,VM.upload_document FROM employee_information UM,tbl_images VM  WHERE UM.employee_ID=VM.employee_ID AND UM.employee_ID=".$empid."";	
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
		
		
		
}