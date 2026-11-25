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
		$user_id = $this->session->userdata('user_id'); 
		$u_type = $this->session->userdata('u_type'); 

		if($u_type == "Admin")
		{ 
			$column = array('s.s_name','s.s_code','v.v_name','c.cm_amount','c.cm_p_mode','c.add_date','c.cm_credit_date_time','c.verified','c.cm_id');	
			$this->db->select('c.*, s.s_name, s.s_code, v.v_name, s2.s_name as credit_by') 
			->from(TBL_CREDIT . ' c')     
			->join(TBL_STAKEHOLDER . ' s', 's.s_id = c.add_uid', 'LEFT') 
			->join(TBL_VERTICAL . ' v', 'v.v_id = c.cm_p_id', 'LEFT') 
			->join(TBL_STAKEHOLDER . ' s2', 's2.s_id = c.cm_credit_id', 'LEFT') 
			 
			->or_where('c.publish', "1")
			->like('s.s_name', $term)
			 
			->or_where('c.publish', "1")
			->like('v.v_name', $term)
			 
			->or_where('c.publish', "1")
			->like('c.cm_amount', $term)
			 
			->or_where('c.publish', "1")
			->like('c.cm_p_mode', $term)
			 
			// ->or_where('c.publish', "1")
			// ->like('s2.s_name', $term) 
			 
			->or_where('c.publish', "1")
			->like('c.add_date', $term)
			 
			->or_where('c.publish', "1")
			->like('c.verified', $term);
		}
		else
		{
			$column = array('s.s_name','s.s_code','v.v_name','c.cm_amount','c.cm_p_mode', 'c.add_date','c.cm_credit_date_time','c.verified','c.cm_id');	
			$this->db->select('c.*, s.s_name, s.s_code, v.v_name, s2.s_name as credit_by ') 
			->from(TBL_CREDIT . ' c')     
			->join(TBL_STAKEHOLDER . ' s', 's.s_id = c.add_uid', 'LEFT') 
			->join(TBL_VERTICAL . ' v', 'v.v_id = c.cm_p_id', 'LEFT') 
			->join(TBL_STAKEHOLDER . ' s2', 's2.s_id = c.cm_credit_id', 'LEFT') 
			 
			->or_where('c.add_uid', $user_id)
			->like('s.s_name', $term)
			 
			->or_where('c.add_uid', $user_id)
			->like('v.v_name', $term)
			 
			->or_where('c.add_uid', $user_id)
			->like('c.cm_amount', $term)
			 
			->or_where('c.add_uid', $user_id)
			->like('c.cm_p_mode', $term)
			 
			// ->or_where('c.add_uid', $user_id)
			// ->like('s2.s_name', $term) 
			 
			->or_where('c.add_uid', $user_id)
			->like('c.add_date', $term)
			 
			->or_where('c.add_uid', $user_id)
			->like('c.verified', $term);
		}

		
		if(isset($_REQUEST['order'])) // here order processing
		{
		   $this->db->order_by($column[$_REQUEST['order']['0']['column']], $_REQUEST['order']['0']['dir']);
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
		$user_id = $this->session->userdata('user_id'); 
		$u_type = $this->session->userdata('u_type'); 
		$this->db->from($this->table); 
		if($u_type == "Admin") { }			
		else
		{
			$this->db->where('add_uid', $user_id);
		}
		return $this->db->count_all_results(); 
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