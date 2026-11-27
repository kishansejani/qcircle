<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Task_Master_Model extends CI_Model {
	var $table = TBL_TASK;
	var $order = array('t_id' => 'desc'); 
	
	public function __construct()
	{
		parent::__construct();
		$this->load->database();
	}
	private function _get_datatables_query($term='')
	{  
		$user_id = $this->session->userdata('user_id'); 
		$u_type = $this->session->userdata('u_type'); 

		if($u_type == "Admin")
		{
			$column = array('t.t_name','s.s_name','t.frequency','t.t_start_dt','t.t_end_dt','t.status','t.verified','t.t_id');	

			$this->db->select('t.*, s.s_name') 
			->from(TBL_TASK . ' t')     
			->join(TBL_STAKEHOLDER . ' s', 's.s_id = t.t_s_id', 'LEFT') 
			 
			->or_where('t.publish', "1")
			->like('t.t_name', $term)
			 
			->or_where('t.publish', "1")
			->like('s.s_name', $term)
			 
			->or_where('t.publish', "1")
			->like('t.frequency', $term)
			 
			->or_where('t.publish', "1")
			->like('t.t_start_dt', $term)
			 
			->or_where('t.publish', "1")
			->like('t.t_end_dt', $term)
			 
			->or_where('t.publish', "1")
			->like('t.status', $term)
			 
			->or_where('t.publish', "1")
			->like('t.verified', $term);
		}
		else
		{
			$this->db->select('t.*, s.s_name') 
			->from(TBL_TASK . ' t')     
			->join(TBL_STAKEHOLDER . ' s', 's.s_id = t.t_s_id', 'LEFT') 
			 
			->or_where('t.t_s_id', $user_id)
			->like('t.t_name', $term)
			 
			->or_where('t.t_s_id', $user_id)
			->like('s.s_name', $term)
			 
			->or_where('t.t_s_id', $user_id)
			->like('t.frequency', $term)
			 
			->or_where('t.t_s_id', $user_id)
			->like('t.t_start_dt', $term)
			 
			->or_where('t.t_s_id', $user_id)
			->like('t.t_end_dt', $term)
			 
			->or_where('t.t_s_id', $user_id)
			->like('t.status', $term)
			 
			->or_where('t.t_s_id', $user_id)
			->like('t.verified', $term);
		}
				
		
		$column = $this->sort_columns();
		if(isset($_REQUEST['order']) && isset($column[$_REQUEST['order']['0']['column']])) // here order processing
		{
		   $this->db->order_by($column[$_REQUEST['order']['0']['column']], ($_REQUEST['order']['0']['dir'] === 'asc') ? 'asc' : 'desc');
		} 
		else if(isset($this->order))
		{
		   $order = $this->order; 
		   $this->db->order_by("t.t_id", "desc"); 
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
		$user_id = $this->session->userdata('user_id'); 
		$u_type = $this->session->userdata('u_type');  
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
			$this->db->where('t_s_id', $user_id);
		}
		return $this->db->count_all_results(); 
		
	}
	// Sort column of every visible list column, same order as Task_Master::ajax_list (Q5 - Task).
	private function sort_columns()
	{
		$column = array();
		if(rule_can_view('Personnel')) $column[] = 't.t_name';
		if(rule_can_view('Personnel')) $column[] = 's.s_name';
		if(rule_can_view('Personnel')) $column[] = 't.frequency';
		if(rule_can_view('Personnel')) $column[] = 't.t_start_dt';
		if(rule_can_view('Personnel')) $column[] = 't.t_end_dt';
		if(rule_can_view('Personnel')) $column[] = 't.status';
		if(rule_can_view('Personnel')) $column[] = 't.verified';
		return $column;
	}
	public function get_by_id($id)
	{
		$this->db->from($this->table);
		$this->db->where('t_id',$id);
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
		$this->db->where('t_id', $id);
		$this->db->delete($this->table);
	}
	public function delete_data($where, $data)
	{
		$this->db->update($this->table, $data, $where);
		return $this->db->affected_rows();
	}
}