<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Q_Product_Model extends CI_Model {
	var $table = TBL_SUB_PRODUCT;
	var $order = array('sp_id' => 'desc'); 
	
	public function __construct()
	{
		parent::__construct();
		$this->load->database();
	}
	private function _get_datatables_query($term='')
	{  
		 
			$column = array('t.sp_name','t.sp_price','t.sp_gst','t.sp_details','t.status','t.sp_id');	
			$this->db->select('t.*') 
			->from(TBL_SUB_PRODUCT . ' t')      
			 
			->or_where('t.sub_vertical', "CG")
			->like('t.sp_name', $term)      
			 
			->or_where('t.sub_vertical', "CG")
			->like('t.sp_price', $term)      
			    
			 
			->or_where('t.sub_vertical', "CG")
			->like('t.sp_gst', $term)      
			 
			->or_where('t.sub_vertical', "CG")
			->like('t.sp_details', $term) 

			->or_where('t.sub_vertical', "CG")
			->like('t.status', $term);	
		 
		
		if(isset($_REQUEST['order'])) // here order processing
		{
		   $this->db->order_by($column[$_REQUEST['order']['0']['column']], $_REQUEST['order']['0']['dir']);
		} 
		else if(isset($this->order))
		{
		   $order = $this->order; 
		   $this->db->order_by("t.sp_id", "desc"); 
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
		$this->db->where('sub_vertical', "CG");
		return $this->db->count_all_results(); 
	}
	public function get_by_id($id)
	{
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
		$this->db->where('sp_id', $id);
		$this->db->delete($this->table);
	}
	public function delete_data($where, $data)
	{
		$this->db->update($this->table, $data, $where);
		return $this->db->affected_rows();
	}
}