<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Delivery_Master_Model extends CI_Model {
	var $table = TBL_AGRI_ORDER;
	var $table2 = TBL_PRODUCTS;
	var $order = array('o_id' => 'desc'); 
	
	public function __construct()
	{
		parent::__construct();
		$this->load->database();
	}
	private function _get_datatables_query($term='')
	{  
		$user_id = $this->session->userdata('user_id'); 
		$u_type = $this->session->userdata('u_type'); 

		 
			// Sortable column for each list column, in the order Delivery_Master::ajax_list shows them (QB4 - Delivery).
			$column = array('t.add_date','sh.s_name','sh.s_code','s.p_name','t.o_p_qty','t.o_p_delivered_accept','t.o_p_delivered');	
			$this->db->select('t.*, sh.s_name, sh.s_code, s.p_name, s.p_unit') 
			->from(TBL_AGRI_ORDER . ' t')     
			->join(TBL_STAKEHOLDER . ' sh', 'sh.s_id = t.add_uid', 'LEFT') 
			->join(TBL_PRODUCTS . ' s', 's.p_id = t.o_p_id', 'LEFT') 
			 
			->or_where('t.o_p_accept', "Yes")
			->like('t.add_date', $term)
			 
			->or_where('t.o_p_accept', "Yes")
			->like('s.p_name', $term)
			 
			->or_where('t.o_p_accept', "Yes")
			->like('sh.s_name', $term)
			 
			->or_where('t.o_p_accept', "Yes")
			->like('sh.s_code', $term)
			 
			->or_where('t.o_p_accept', "Yes")
			->like('s.p_unit', $term)
			 
			->or_where('t.o_p_accept', "Yes")
			->like('t.o_p_price', $term)
			 
			->or_where('t.o_p_accept', "Yes")
			->like('t.o_p_qty', $term)
			 
			->or_where('t.o_p_accept', "Yes")
			->like('t.o_p_amount', $term)
			 
			->or_where('t.o_p_accept', "Yes")
			->like('t.o_p_subscribe', $term);	
		 
		
		if(isset($_REQUEST['order']) && isset($column[$_REQUEST['order']['0']['column']])) // here order processing
		{
		   $this->db->order_by($column[$_REQUEST['order']['0']['column']], ($_REQUEST['order']['0']['dir'] === 'asc') ? 'asc' : 'desc');
		} 
		else if(isset($this->order))
		{
		   $order = $this->order; 
		   $this->db->order_by("t.o_id", "desc"); 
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
		// if($u_type == "Admin") { }			
		// else
		// {
		// 	$this->db->where('o_p_accept', "Yes");
		// }
		$this->db->where('o_p_accept', "Yes");
		return $this->db->count_all_results(); 
	}
	public function get_by_id($id)
	{
		$this->db->from($this->table);
		$this->db->where('t_id',$id);
		$query = $this->db->get();
		return $query->row();
	}
	public function get_product_data($id)
	{
		$this->db->from($this->table2);
		$this->db->where('sp_id',$id);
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