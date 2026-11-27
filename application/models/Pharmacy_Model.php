<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Pharmacy_Model extends CI_Model {
	var $table = TBL_PA;
	var $table2 = TBL_PRODUCTS;
	var $table3 = TBL_INCOME;
	var $order = array('pa_date' => 'desc'); 
	
	public function __construct()
	{
		parent::__construct();
		$this->load->database();
	}
	private function _get_datatables_query($term='')
	{  
		$user_id = $this->session->userdata('user_id'); 
		$u_type = $this->session->userdata('u_type'); 

		 
			// Same order as the list columns (QA18 - Pharmacy): Feedback View "Administrator", Conversion View "5".
			$column = array('p.pa_date','sh.s_name','sh.s_code','ph.p_name','p.p_ph_p_amount','p.p_ph_accept','p.p_ph_delivery2');
			if(rule_can_view('Administrator')) { $column[] = 'p.p_ph_feedback'; }
			if(rule_can_view('5')) { $column[] = 'p.pa_id'; }
			$column[] = 'p.pa_id';
			$this->db->select('p.*, sh.s_name, sh.s_code, ph.p_name, d.s_name as doctor') 
			->from(TBL_PA . ' p')     
			->join(TBL_STAKEHOLDER . ' sh', 'sh.s_id = p.pa_s_id', 'LEFT') 
			->join(TBL_STAKEHOLDER . ' d', 'd.s_id = p.p_ph_doctor', 'LEFT') 
			->join(TBL_PRODUCTS . ' ph','ph.p_id = p.p_ph_p_id', 'LEFT') 
			 
			->or_where('p.pa_in_time !=', null)
			->like('p.pa_date', $term) 
			 
			->or_where('p.pa_in_time !=', null)
			->like('sh.s_name', $term)
			 
			->or_where('p.pa_in_time !=', null)
			->like('sh.s_code', $term);	
		 
		
		if(isset($_REQUEST['order'])) // here order processing
		{
		   $this->db->order_by($column[$_REQUEST['order']['0']['column']], $_REQUEST['order']['0']['dir']);
		} 
		else if(isset($this->order))
		{
		   $order = $this->order; 
		   $this->db->order_by("p.pa_date", "desc"); 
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
			$this->db->where('pa_in_time !=', null);
		// }
		return $this->db->count_all_results(); 
	}
	public function get_by_id($id)
	{
		// $this->db->from($this->table);
		// $this->db->from(TBL_PA . ' p');
		// $this->db->join(TBL_PRODUCTS . ' ph','ph.p_id = p.p_ph_p_id', 'LEFT');
		// $this->db->where('pa_id',$id);
		// $query = $this->db->get();
		// return $query->row();


		$this->db->select('p.*, ph.p_name, ph.v_id'); 
		$this->db->join(TBL_PRODUCTS . ' ph','ph.p_id = p.p_ph_p_id', 'LEFT');
		$this->db->where('p.pa_id', $id);  
		$query = $this->db->get(TBL_PA . ' p');
		if ($query->num_rows() > 0) 
		{
			return $query->row();
		}
  	    return FALSE;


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
		$this->db->where('p_id', $id);
		$this->db->delete($this->table);
	}
	public function delete_income_by_id($id)
	{
		$this->db->where('im_sub_vertical', "PY");
		$this->db->where('im_p_id', "8");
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
		$this->db->select('p.*, sh.s_name, sh.s_code, ph.p_name, d.s_name as doctor');
		$this->db->join(TBL_STAKEHOLDER . ' sh', 'sh.s_id = p.pa_s_id', 'LEFT');
		$this->db->join(TBL_STAKEHOLDER . ' d', 'd.s_id = p.p_ph_doctor', 'LEFT');
		$this->db->join(TBL_PRODUCTS . ' ph','ph.p_id = p.p_ph_p_id', 'LEFT');
		$this->db->where('p.pa_id', $id);  
		$query = $this->db->get(TBL_PA . ' p');
		if ($query->num_rows() > 0) 
		{
			return $query->row();
		}
  	    return FALSE;
  	}
}