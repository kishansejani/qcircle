<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Products_Model extends CI_Model {
	var $table = TBL_PRODUCTS;
	var $order = array('p_id' => 'desc'); 
	
	public function __construct()
	{
		parent::__construct();
		$this->load->database();
	}
	private function _get_datatables_query($term='')
	{  
		 
			$column = array('v.v_name','p.p_name','p.p_price','p.p_price2','p.p_unit','p.p_gst','p.p_qty','p.status','p.p_id');	
			$this->db->select('p.*, v.v_name as vertical') 
			->from(TBL_PRODUCTS . ' p') 
			->join(TBL_VERTICAL . ' v', 'v.v_id = p.v_id', 'LEFT')      
			 
			->or_where('p.publish', "1")
			->like('v.v_name', $term)
			 
			->or_where('p.publish', "1")
			->like('p.p_name', $term)
			 
			->or_where('p.publish', "1")
			->like('p.p_price', $term)
			 
			->or_where('p.publish', "1")
			->like('p.p_price2', $term)
			 
			->or_where('p.publish', "1")
			->like('p.p_unit', $term)
			 
			->or_where('p.publish', "1")
			->like('p.p_gst', $term)
			 
			->or_where('p.publish', "1")
			->like('p.p_qty', $term);	
		 
		
		if(isset($_REQUEST['order'])) // here order processing
		{
		   $this->db->order_by($column[$_REQUEST['order']['0']['column']], $_REQUEST['order']['0']['dir']);
		} 
		else if(isset($this->order))
		{
		   $order = $this->order; 
		   $this->db->order_by("p.p_id", "desc"); 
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
		$this->db->where('p_id',$id);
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
		$this->db->where('p_id', $id);
		$this->db->delete($this->table);
	}
	public function delete_data($where, $data)
	{
		$this->db->update($this->table, $data, $where);
		return $this->db->affected_rows();
	}
}