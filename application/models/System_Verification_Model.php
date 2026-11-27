<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class System_Verification_Model extends CI_Model {
	var $table = TBL_SYSTEM_VERIFY;
	var $order = array('sv_id' => 'desc'); 
	
	public function __construct()
	{
		parent::__construct();
		$this->load->database();
	}
	private function _get_datatables_query($term='')
	{  
		 
			// Q13 - System Verification: same order as the list (Verification I is calculated, not sortable).
			$column = array('t.sv_date_1','t.sv_date_2','t.sv_credit_1','t.sv_amount','t.sv_id','t.sv_verification','t.sv_id');	
			$this->db->select('t.*') 
			->from(TBL_SYSTEM_VERIFY . ' t')      
			 
			->or_where('t.publish', "1")
			->like('t.sv_credit_1', $term)     
			 
			->or_where('t.publish', "1")
			->like('t.sv_amount', $term)     
			 
			->or_where('t.publish', "1")
			->like('t.sv_verification', $term);	
		 
		
		if(isset($_REQUEST['order'])) // here order processing
		{
		   $this->db->order_by($column[$_REQUEST['order']['0']['column']], $_REQUEST['order']['0']['dir']);
		} 
		else if(isset($this->order))
		{
		   $order = $this->order; 
		   $this->db->order_by("t.sv_id", "desc"); 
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
		$this->db->where('sv_id', $id);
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
		$this->db->where('sv_id', $id);
		$this->db->delete($this->table);
	}
	public function delete_data($where, $data)
	{
		$this->db->update($this->table, $data, $where);
		return $this->db->affected_rows();
	}
}