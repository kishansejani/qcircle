<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Milk_Quality_Model extends CI_Model {
	var $table = TBL_MILK_QUALITY;
	var $order = array('mq_id' => 'desc'); 
	
	public function __construct()
	{
		parent::__construct();
		$this->load->database();
	}
	private function _get_datatables_query($term='')
	{  
		$user_id = $this->session->userdata('user_id'); 
		$u_type = $this->session->userdata('u_type'); 
		 
			// Sortable column for each list column, in the order the list shows them (QB3 - Milk - Quality).
			$column = array('t.add_date','t.mq_fat','t.mq_taste','t.mq_smell','t.mq_colour','t.mq_viscosity','t.mq_clean','t.mq_seal');
			if(rule_can_view('4')) $column[] = 't.mq_verification';	
			$this->db->select('t.*') 
			->from(TBL_MILK_QUALITY . ' t')     
			 
			->or_where('t.publish', "1")
			->like('t.add_date', $term)
			 
			->or_where('t.publish', "1")
			->like('t.mq_fat', $term)
			 
			->or_where('t.publish', "1")
			->like('t.mq_taste', $term)
			 
			->or_where('t.publish', "1")
			->like('t.mq_smell', $term)
			 
			->or_where('t.publish', "1")
			->like('t.mq_colour', $term)
			 
			->or_where('t.publish', "1")
			->like('t.mq_viscosity', $term)
			 
			->or_where('t.publish', "1")
			->like('t.mq_clean', $term)
			 
			->or_where('t.publish', "1")
			->like('t.mq_seal', $term);	
		 
		
		if(isset($_REQUEST['order']) && isset($column[$_REQUEST['order']['0']['column']])) // here order processing
		{
		   $this->db->order_by($column[$_REQUEST['order']['0']['column']], ($_REQUEST['order']['0']['dir'] === 'asc') ? 'asc' : 'desc');
		} 
		else if(isset($this->order))
		{
		   $order = $this->order; 
		   $this->db->order_by("t.mq_id", "desc"); 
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
		$user_id = $this->session->userdata('user_id'); 
		$u_type = $this->session->userdata('u_type'); 
		$this->db->from($this->table); 
		if($u_type == "Admin") { }			
		else
		{
			//$this->db->where('t_s_id', $user_id);
		}
		return $this->db->count_all_results(); 
	}
	public function get_by_id($id)
	{
		$this->db->from($this->table);
		$this->db->where('mq_id',$id);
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
		$this->db->where('mq_id', $id);
		$this->db->delete($this->table);
	}
	public function delete_data($where, $data)
	{
		$this->db->update($this->table, $data, $where);
		return $this->db->affected_rows();
	}
}