<?php

class Users extends CI_Model {

    function __construct() {
        // Call the Model constructor
        parent::__construct();

        $this->load->database();
    }

    function authenticate($unique_id , $mobile_num) {
        
        $this->db->from('tbl_mumbai');
        $this->db->where('unique_id', $unique_id);
        $this->db->where('mobile_num', $mobile_num);
        $this->db->limit(1);
        $query = $this->db->get();
        return $query->result();
    }
	
	
	
}	
    