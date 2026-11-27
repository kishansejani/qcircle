<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Pulses_Quality_Model extends CI_Model {
	var $table = TBL_PULSES_QUALITY;
	var $order = array('pq_id' => 'desc'); 
	
	public function __construct()
	{
		parent::__construct();
		$this->load->database();
	}
	private function _get_datatables_query($term='')
	{  
		$user_id = $this->session->userdata('user_id'); 
		$u_type = $this->session->userdata('u_type'); 

		 
			// Sortable column for each list column, in the order the list shows them (QB2 - Pulses - Quality).
			$column = array('t.add_date','t.pq_clean','t.pq_seal','t.pq_colour');
			if(rule_can_view('4')) $column[] = 't.pq_verification';	
			$this->db->select('t.*') 
			->from(TBL_PULSES_QUALITY . ' t')     
			 
			->or_where('t.publish', "1")
			->like('t.add_date', $term)
			 
			->or_where('t.publish', "1")
			->like('t.pq_clean', $term)
			 
			->or_where('t.publish', "1")
			->like('t.pq_seal', $term)
			 
			->or_where('t.publish', "1")
			->like('t.pq_colour', $term);
			// Verification is searched only by those who see it (QB2 - Pulses - Quality: View 4).
			if(rule_can_view('4'))
			{
				$this->db->or_where('t.publish', "1")
				->like('t.pq_verification', $term);
			}	
		 
		
		if(isset($_REQUEST['order']) && isset($column[$_REQUEST['order']['0']['column']])) // here order processing
		{
		   $this->db->order_by($column[$_REQUEST['order']['0']['column']], ($_REQUEST['order']['0']['dir'] === 'asc') ? 'asc' : 'desc');
		} 
		else if(isset($this->order))
		{
		   $order = $this->order; 
		   $this->db->order_by("t.pq_id", "desc"); 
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
		$this->db->where('pq_id',$id);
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
		$this->db->where('pq_id', $id);
		$this->db->delete($this->table);
	}
	public function delete_data($where, $data)
	{
		$this->db->update($this->table, $data, $where);
		return $this->db->affected_rows();
	}
}