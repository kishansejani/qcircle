<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Counselling_Model extends CI_Model {
	var $table = TBL_COUNSELLING;
	var $table2 = TBL_PRODUCTS;
	var $table3 = TBL_INCOME;
	var $order = array('cg_id' => 'desc'); 
	
	public function __construct()
	{
		parent::__construct();
		$this->load->database();
	}

	private function _get_datatables_query($term='')
	{  
		$user_id = $this->session->userdata('user_id'); 
		$u_type = $this->session->userdata('u_type'); 

		// Same order as the list columns (QA16 - Counselling): Conversion View "7", Delete View "Administrator".
		$column = array('c.update_date', 'sh.s_name','sh.s_code','qp.p_name','c.cg_date_2','c.cg_time','d.s_name');
		if(rule_can_view('7')) { $column[] = 'c.cg_id'; }
		$column = array_merge($column, array('qp.p_price','c.cg_accept','c.cg_id'));
		if(rule_can_view('Administrator')) { $column[] = 'c.cg_id'; }
		$this->db->select('c.*, sh.s_name, sh.s_code, qp.p_name, qp.p_price, d.s_name as doctor, di.d_name') 
		->from(TBL_COUNSELLING . ' c')     
		->join(TBL_PRODUCTS . ' qp', 'qp.p_id = c.cg_qp_id', 'LEFT') 
		->join(TBL_STAKEHOLDER . ' d', 'd.s_id = c.cg_d_r_id', 'LEFT') 
		->join(TBL_DIAGNOSIS . ' di', 'di.d_id = c.cg_dr_id', 'LEFT') 
		->join(TBL_STAKEHOLDER . ' sh', 'sh.s_id = c.add_uid', 'LEFT') 
		 
		->or_where('c.publish', "1")
		->like('c.update_date', $term) 
		 
		->or_where('c.publish', "1")
		->like('sh.s_name', $term)
		 
		->or_where('c.publish', "1")
		->like('sh.s_code', $term);	
		 
		
		if(isset($_REQUEST['order'])) // here order processing
		{
		   $this->db->order_by($column[$_REQUEST['order']['0']['column']], $_REQUEST['order']['0']['dir']);
		} 
		else if(isset($this->order))
		{
		   $order = $this->order; 
		   $this->db->order_by("c.add_date", "desc"); 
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
		$this->db->where('publish', "1");
		return $this->db->count_all_results(); 
	}
	public function get_by_id($id)
	{
		$this->db->from($this->table);
		$this->db->where('cg_id',$id);
		$query = $this->db->get();
		return $query->row();
	}
	public function get_product_data($id)
	{
		$this->db->from($this->table2);
		$this->db->where('p_id',$id);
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
	public function update_income($where, $data)
	{
		$this->db->update($this->table3, $data, $where);
		return $this->db->affected_rows();
	}
	public function delete_by_id($id)
	{
		$this->db->where('cg_id', $id);
		$this->db->delete($this->table);
	}
	public function delete_income_by_id($id)
	{
		$this->db->where('im_sub_vertical', "CG");
		$this->db->where('im_p_id', "4");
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
		$this->db->select('c.*, sh.s_name, sh.s_code, qp.p_name, qp.p_price, d.s_name as doctor_name, di.d_name, e.e_name');
		$this->db->where('c.cg_id', $id);  
		$this->db->join(TBL_PRODUCTS . ' qp', 'qp.p_id = c.cg_qp_id', 'LEFT');
			$this->db->join(TBL_STAKEHOLDER . ' d', 'd.s_id = c.cg_d_r_id', 'LEFT');
			$this->db->join(TBL_DIAGNOSIS . ' di', 'di.d_id = c.cg_dr_id', 'LEFT'); 
			$this->db->join(TBL_EYE . ' e', 'e.e_id = c.cg_eye', 'LEFT'); 
			$this->db->join(TBL_STAKEHOLDER . ' sh', 'sh.s_id = c.add_uid', 'LEFT');
		$query = $this->db->get(TBL_COUNSELLING . ' c');
		if ($query->num_rows() > 0) 
		{
			return $query->row();
		}
  	    return FALSE;
  	}
}