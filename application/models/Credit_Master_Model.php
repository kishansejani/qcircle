<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Credit_Master_Model extends CI_Model {
	var $table = TBL_CREDIT;
	var $order = array('cm_id' => 'desc'); 
	
	public function __construct()
	{
		parent::__construct();
		$this->load->database();
	}
	private function _get_datatables_query($term='')
	{  
		$this->db->select('c.*, s.s_name, s.s_code, v.v_name, s2.s_name as credit_by')
		->from(TBL_CREDIT . ' c')
		->join(TBL_STAKEHOLDER . ' s', 's.s_id = c.add_uid', 'LEFT')
		->join(TBL_VERTICAL . ' v', 'v.v_id = c.cm_p_id', 'LEFT')
		->join(TBL_STAKEHOLDER . ' s2', 's2.s_id = c.cm_credit_id', 'LEFT');
		$this->scope('c.');

		if($term !== '' && $term !== NULL)
		{
			$this->db->group_start()
			->like('s.s_name', $term)
			->or_like('s.s_code', $term)
			->or_like('v.v_name', $term)
			->or_like('c.cm_amount', $term)
			->or_like('c.cm_p_mode', $term)
			->or_like('c.add_date', $term);
			if(is_admin_user())
			{
				$this->db->or_like('c.verified', $term);
			}
			$this->db->group_end();
		}

		$column = $this->sort_columns();
		if(isset($_REQUEST['order']) && isset($column[$_REQUEST['order']['0']['column']])) // here order processing
		{
		   $this->db->order_by($column[$_REQUEST['order']['0']['column']], ($_REQUEST['order']['0']['dir'] === 'asc') ? 'asc' : 'desc');
		}
		else if(isset($this->order))
		{
		   $order = $this->order; 
		   $this->db->order_by("c.cm_id", "desc"); 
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
		$this->scope('');
		return $this->db->count_all_results();
	}

	// Q2 - Credit: the Administrator and the Credit employees see every credit, everyone else only their own.
	private function scope($prefix)
	{
		if( ! can_see_all_credits())
		{
			$this->db->where($prefix . 'add_uid', (int) $this->session->userdata('user_id'));
		}
	}

	// Sortable database column for each list column, in the order the list shows them (see Credit_Master::ajax_list).
	private function sort_columns()
	{
		$column = array('s.s_name','s.s_code','v.v_name','c.cm_amount','c.cm_p_mode','c.add_date');
		if(is_credit_team() || is_admin_user()) $column[] = 'c.cm_credit_date_time';
		if(is_admin_user()) $column[] = 'c.verified';
		return $column;
	}
	public function get_by_id($id)
	{
		$this->db->from($this->table);
		$this->db->where('cm_id',$id);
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
		$this->db->where('cm_id', $id);
		$this->db->delete($this->table);
	}
	public function delete_data($where, $data)
	{
		$this->db->update($this->table, $data, $where);
		return $this->db->affected_rows();
	}
}