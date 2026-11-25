<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Leave_Master_Model extends CI_Model {
	var $table = TBL_LEAVE;
	var $order = array('l_id' => 'desc'); 
	
	public function __construct()
	{
		parent::__construct();
		$this->load->database();
	}
	private function _get_datatables_query($term='')
	{  
		$column = array('l.l_dt','s.s_name','l_substitute_status','l.l_warning_1','l.l_warning_2','l.l_warning_3',);	
		$this->db->select('l.*, s.s_name') 
		->from(TBL_LEAVE . ' l')     
		->join(TBL_STAKEHOLDER . ' s', 's.s_id = l.l_s_id', 'LEFT') 
		// ->join(TBL_STAKEHOLDER . ' s1', 's1.s_id = l.l_substitute_id', 'LEFT') 
		 
		->or_where('l.publish', "1")
		->like('l.l_dt', $term)
		 
		->or_where('l.publish', "1")
		->like('s.s_name', $term)
		 
		->or_where('l.publish', "1")
		->like('l.l_substitute_status', $term)
		 
		->or_where('l.publish', "1")
		->like('l.l_warning_1', $term)
		 
		->or_where('l.publish', "1")
		->like('l.l_warning_2', $term)
		 
		->or_where('l.publish', "1")
		->like('l.l_warning_3', $term);		
		
		if(isset($_REQUEST['order'])) // here order processing
		{
		   $this->db->order_by($column[$_REQUEST['order']['0']['column']], $_REQUEST['order']['0']['dir']);
		} 
		else if(isset($this->order))
		{
		   $order = $this->order; 
		   $this->db->order_by("l.l_id", "desc"); 
		} 
	
	}
	
	function get_datatables()
	{  
		$term = $_REQUEST['search']['value'];   
		$this->_get_datatables_query($term);
		if($_REQUEST['length'] != -1)
		$this->db->limit($_REQUEST['length'], $_REQUEST['start']); 
		$query = $this->db->get();
		return $query->result();  
	}
	function count_filtered()
	{
		$term = $_REQUEST['search']['value']; 
		$this->_get_datatables_query($term); 
		$query = $this->db->get();
		return $query->num_rows();
	}
	public function count_all()
	{ 
		$this->db->from($this->table); 
		return $this->db->count_all_results(); 
	}
	public function get_by_id($id)
	{
		$this->db->from($this->table);
		$this->db->where('l_id',$id);
		$query = $this->db->get();
		return $query->row();
	}
	public function save($data)
	{
		$this->db->insert($this->table, $data);
		return $this->db->insert_id();
	}
	public function update($where, $data)
	{
		$this->db->update($this->table, $data, $where);
		return $this->db->affected_rows();
	}
	public function delete_by_id($id)
	{
		$this->db->where('l_id', $id);
		$this->db->delete($this->table);
	}
	public function delete_data($where, $data)
	{
		$this->db->update($this->table, $data, $where);
		return $this->db->affected_rows();
	}
}