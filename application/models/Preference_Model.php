<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Preference_Model extends CI_Model {
	var $table = TBL_TRAVEL; 
	var $table3 = TBL_INCOME; 
	var $order = array('t_id ' => 'desc'); 
	
	public function __construct()
	{
		parent::__construct();
		$this->load->database();
	}
	private function _get_datatables_query($term='')
	{  
		$user_id = $this->session->userdata('user_id'); 
		$u_type = $this->session->userdata('u_type'); 

		 
			// $column = array('t.add_date','sh.s_name','l.l_name','t.t_date_1','t.t_date_2','f.f_name','d.d_name','c.c_name', 's.s_name', 't.t_present','t.t_personnel','t.t_amount','t.t_quantity','t.t_id');	
			// Same order as the list columns (QD1 - Preference); Feedback is a column for the Administrator only.
			$column = array('t.add_date','sh.s_name','sh.s_code','l.p_name','t.t_date_1','t.t_date_2','t.t_present','t.t_personnel','t.t_amount');
			if(rule_can_view('Administrator')) $column[] = 't.t_feedback';
			$column[] = 't.t_id';	
			$this->db->select('t.*, l.p_name, f.f_name, d.d_name, c.c_name,  s.s_name, sh.s_name as shname, sh.s_code') 
			->from(TBL_TRAVEL . ' t')     
			->join(TBL_PRODUCTS . ' l', 'l.p_id = t.t_l_id', 'LEFT')  
			->join(TBL_T_FLIGHT . ' f', 'f.f_id = t.t_f_id', 'LEFT')  
			->join(TBL_T_DRIVE . ' d', 'd.d_id = t.t_d_id', 'LEFT')  
			->join(TBL_T_CAR . ' c', 'c.c_id = t.t_c_id', 'LEFT')  
			->join(TBL_T_STAY . ' s', 's.s_id = t.t_s_id', 'LEFT')  
			->join(TBL_STAKEHOLDER . ' sh', 'sh.s_id = t.add_uid', 'LEFT')  
			 
			->or_where('t.publish', "1")
			->like('t.add_date', $term) 
			 
			->or_where('t.publish', "1")
			->like('sh.s_name', $term)  
			 
			->or_where('t.publish', "1")
			->like('l.p_name', $term) 
			 
			->or_where('t.publish', "1")
			->like('f.f_name', $term)
			 
			->or_where('t.publish', "1")
			->like('c.c_name', $term) 
			 
			// ->or_where('t.publish', "1")
			// ->like('s.stay_name', $term)
			 
			->or_where('t.publish', "1")
			->like('t.t_personnel', $term) 
			 
			->or_where('t.publish', "1")
			->like('t.t_amount', $term) 
			 
			->or_where('t.publish', "1")
			->like('t.t_quantity', $term);	
		 
		
		if(isset($_REQUEST['order'])) // here order processing
		{
		   $order_col = (int) $_REQUEST['order']['0']['column'];
		   $this->db->order_by(isset($column[$order_col]) ? $column[$order_col] : 't.t_id', $_REQUEST['order']['0']['dir'] === 'asc' ? 'asc' : 'desc');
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
		$this->db->where('t_id',$id);
		$query = $this->db->get();
		return $query->row();
	} 
	public function save($data)
	{
		$this->db->insert($this->table, $data);
		return $this->db->insert_id();
	}
	public function save_income($data)
	{
		$this->db->insert($this->table3, $data);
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
	// Income entry written by Preference::ajax_add for this record (vertical TL).
	public function update_income($t_id, $data)
	{
		$this->db->where('im_vertical_short_code', "TL");
		$this->db->where('im_unique_id', $t_id);
		$this->db->update($this->table3, $data);
		return $this->db->affected_rows();
	}

	public function delete_income_by_id($id)
	{
		$this->db->where('im_vertical_short_code', "TL");
		// $this->db->where('im_p_id', "11");
		$this->db->where('im_unique_id', $id);
		$this->db->delete($this->table3);
	}
	public function delete_data($where, $data)
	{
		$this->db->update($this->table, $data, $where);
		return $this->db->affected_rows();
	}

	function get_details($id) 
  	{	
      	$this->db->select('t.*, l.p_name, f.f_name, d.d_name, c.c_name,  s.s_name, sh.s_name as shname, sh.s_code');
		$this->db->where('t.t_id', $id);  
		$this->db->join(TBL_PRODUCTS . ' l', 'l.p_id = t.t_l_id', 'LEFT'); 
		$this->db->join(TBL_T_FLIGHT . ' f', 'f.f_id = t.t_f_id', 'LEFT');
		$this->db->join(TBL_T_DRIVE . ' d', 'd.d_id = t.t_d_id', 'LEFT');
		$this->db->join(TBL_T_CAR . ' c', 'c.c_id = t.t_c_id', 'LEFT');
		$this->db->join(TBL_T_STAY . ' s', 's.s_id = t.t_s_id', 'LEFT');
		$this->db->join(TBL_STAKEHOLDER . ' sh', 'sh.s_id = t.add_uid', 'LEFT');
		$query = $this->db->get(TBL_TRAVEL . ' t');
		if ($query->num_rows() > 0) 
		{
			return $query->row();
		}
  	    return FALSE;
  	}
}