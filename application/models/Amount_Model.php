<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Amount_Model extends CI_Model {
	var $table = TBL_SPACE; 
	var $table3 = TBL_INCOME;  
	var $order = array('s_id ' => 'desc'); 
	
	public function __construct()
	{
		parent::__construct();
		$this->load->database();
	}
	private function _get_datatables_query($term='')
	{  
		$user_id = $this->session->userdata('user_id'); 
		$u_type = $this->session->userdata('u_type'); 
		 
		// Same order as the list columns (QC1 - Profit); Feedback is a column for the Administrator only.
		$column = array('t.add_date','sh.s_name','sh.s_code','l.p_name','t.s_amount_1_cust','t.s_amount_1_comp','t.s_id','t.s_id','t.s_amount_2_comp','t.s_id','t.s_date_2','t.s_presentation');
		if(rule_can_view('Administrator')) $column[] = 't.s_feedback';
		$column[] = 't.s_id';	
		$this->db->select('t.*, l.p_name, sh.s_name, sh.s_code') 
		->from(TBL_SPACE . ' t')     
		->join(TBL_PRODUCTS . ' l', 'l.p_id = t.s_company_name', 'LEFT')  
		->join(TBL_STAKEHOLDER . ' sh', 'sh.s_id = t.add_uid', 'LEFT')  
		 
		->or_where('t.publish', "1")
		->like('t.add_date', $term) 
		 
		->or_where('t.publish', "1")
		->like('sh.s_name', $term) 
		 
		->or_where('t.publish', "1")
		->like('t.s_amount_1_cust', $term);	
		 
		
		if(isset($_REQUEST['order'])) // here order processing
		{
		   $order_col = (int) $_REQUEST['order']['0']['column'];
		   $this->db->order_by(isset($column[$order_col]) ? $column[$order_col] : 't.s_id', $_REQUEST['order']['0']['dir'] === 'asc' ? 'asc' : 'desc');
		} 
		else if(isset($this->order))
		{
		   $order = $this->order; 
		   $this->db->order_by("t.s_id", "desc"); 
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
		$this->db->where('s_id',$id);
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
		$this->db->where('s_id', $id);
		$this->db->delete($this->table);
	}
	public function delete_data($where, $data)
	{
		$this->db->update($this->table, $data, $where);
		return $this->db->affected_rows();
	}

	public function save_income($data)
	{
		$this->db->insert($this->table3, $data);
		return $this->db->insert_id();
	}

	// Income entry written by Amount::ajax_add for this record (vertical SE).
	public function update_income($s_id, $data)
	{
		$this->db->where('im_vertical_short_code', "SE");
		$this->db->where('im_unique_id', $s_id);
		$this->db->update($this->table3, $data);
		return $this->db->affected_rows();
	}

	public function delete_income_by_id($id)
	{
		$this->db->where('im_vertical_short_code', "SE"); 
		$this->db->where('im_unique_id', $id);
		$this->db->delete($this->table3);
	}
}