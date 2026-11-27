<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Inventory_II_Model extends CI_Model {
	var $table = TBL_INV_II;
	var $order = array('i2_id' => 'desc'); 
	
	public function __construct()
	{
		parent::__construct();
		$this->load->database();
	}
	private function _get_datatables_query($term='')
	{  
		// Sortable column for each list column, in the order Inventory_II::ajax_list shows them (Q15 - Inventory II).
		$column = array('l.i2_product','l.i2_location');
		if(rule_can_view('Administrator')) $column[] = 's.s_name';
		$this->db->select('l.*, s.s_name') 
		->from(TBL_INV_II . ' l')     
		->join(TBL_STAKEHOLDER . ' s', 's.s_id = l.i2_personnel', 'LEFT') 
		// ->join(TBL_STAKEHOLDER . ' s1', 's1.s_id = l.l_substitute_id', 'LEFT') 
		 
		->or_where('l.publish', "1")
		->like('l.i2_product', $term);
		// Personnel is searched only by those who see it (Q15 - Inventory II: View Administrator).
		if(rule_can_view('Administrator'))
		{
			$this->db->or_where('l.publish', "1")
			->like('s.s_name', $term);
		}
		$this->db->or_where('l.publish', "1")
		->like('l.i2_location', $term);		
		
		if(isset($_REQUEST['order']) && isset($column[$_REQUEST['order']['0']['column']])) // here order processing
		{
		   $this->db->order_by($column[$_REQUEST['order']['0']['column']], ($_REQUEST['order']['0']['dir'] === 'asc') ? 'asc' : 'desc');
		} 
		else if(isset($this->order))
		{
		   $order = $this->order; 
		   $this->db->order_by("l.i2_id", "desc"); 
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
		$this->db->where('i2_id',$id);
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
		$this->db->where('i2_id', $id);
		$this->db->delete($this->table);
	}
	public function delete_data($where, $data)
	{
		$this->db->update($this->table, $data, $where);
		return $this->db->affected_rows();
	}
}