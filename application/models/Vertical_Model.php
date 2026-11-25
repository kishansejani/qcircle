<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Vertical_Model extends CI_Model {
    var $table = TBL_VERTICAL;
    var $order = array('v_id' => 'desc'); 

    public function __construct() {
        parent::__construct();
        $this->load->database();
    } 

    private function _get_datatables_query($term='')
    {  
        

        $column = array('v.v_id','v.v_name','v.v_code','v.v_id');
        $this->db->select('v.*') 
        ->from(TBL_VERTICAL . ' v') 
         
        ->or_where('v.publish', "1")
        ->like('v.v_name', $term) 
         
        ->or_where('v.publish', "1")
        ->like('v.v_code', $term) ; 
         
        
        if(isset($_REQUEST['order'])) // here order processing
        {
           $this->db->order_by($column[$_REQUEST['order']['0']['column']], $_REQUEST['order']['0']['dir']);
        } 
        else if(isset($this->order))
        {
           $order = $this->order; 
           $this->db->order_by("v.v_id", "desc"); 
        } 
    
    }


    function get_datatables() {
        $term = $_REQUEST['search']['value'];   
        $this->_get_datatables_query($term);
        if($_REQUEST['length'] != -1)
            $this->db->limit($_REQUEST['length'], $_REQUEST['start']); 
        return $this->db->get()->result();  
    }

    function count_filtered() {
        $term = $_REQUEST['search']['value']; 
        $this->_get_datatables_query($term); 
        return $this->db->get()->num_rows();
    }

    public function count_all() { 
        $this->db->from($this->table); 
        $this->db->where('publish', "1");
        return $this->db->count_all_results(); 
    }

    public function get_by_id($id) {
        $this->db->from($this->table);
        $this->db->where('v_id', $id);
        return $this->db->get()->row();
    } 

    public function save($data) {
        $this->db->insert($this->table, $data);
        return $this->db->insert_id();
    }

    public function update($where, $data) {
        $this->db->update($this->table, $data, $where);
        return $this->db->affected_rows();
    }

    public function delete_by_id($id) {
        $this->db->where('v_id', $id);
        $this->db->delete($this->table);
    }

    public function delete_data($where, $data) {
        $this->db->update($this->table, $data, $where);
        return $this->db->affected_rows();
    }

    function get_details($id) {
        $this->db->select('v.*');
        $this->db->where('v.v_id', $id);  
        $query = $this->db->get(TBL_VERTICAL . ' v');
        return $query->num_rows() > 0 ? $query->row() : FALSE;
    }
}