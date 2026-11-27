<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Optical_Delivery_Model extends CI_Model {
	var $table = TBL_PA;
	var $table2 = TBL_PRODUCTS;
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

		 
			// Same order as the list columns (QA15 - Optical Delivery): Contact View "5", Feedback View "Administrator", Conversion View "5".
			$column = array('p.pa_date','sh.s_name','sh.s_code');
			if(rule_can_view('5')) { $column[] = 'sh.s_mobile1'; }
			$column = array_merge($column, array('p.p_od_frame','p.p_od_accept','p.p_od_delivery2'));
			if(rule_can_view('Administrator')) { $column[] = 'p.p_od_feedback'; }
			if(rule_can_view('5')) { $column[] = 'p.pa_id'; }
			$column[] = 'p.pa_id';
			$this->db->select('p.*, sh.s_name, sh.s_code, sh.s_mobile1, co.phonecode as phonecode, of.p_name')
			->from(TBL_PA . ' p')     
			->join(TBL_STAKEHOLDER . ' sh', 'sh.s_id = p.pa_s_id', 'LEFT') 
			->join(TBL_COUNTRIES . ' co', 'co.id = sh.s_country', 'LEFT')
			->join(TBL_PRODUCTS . ' of','of.p_id = p.p_of_p_id', 'LEFT') 
			->where('p.p_of_p_id', NULL)
			 
// 			->or_where('p.p_of_contact_i !=', null)
// 			->like('p.pa_date', $term) 
			 
// 			->or_where('p.p_of_contact_i !=', null)
// 			->like('sh.s_name', $term)
			 
// 			->or_where('p.p_of_contact_i !=', null)
// 			->like('sh.s_code', $term);	

	        ->or_where('p.p_ol_p_id', NULL)
			->like('p.pa_date', $term) ;	
		 
		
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
			$this->db->where('pa_s_id !=', "1");
		// }
		return $this->db->count_all_results(); 
	}
	public function get_by_id($id)
	{
		$this->db->from($this->table);
		$this->db->where('pa_id',$id);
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
		$this->db->where('p_id', $id);
		$this->db->delete($this->table);
	}
	public function delete_data($where, $data)
	{
		$this->db->update($this->table, $data, $where);
		return $this->db->affected_rows();
	}

	function get_details($id) 
  	{	  
		$this->db->select('c.*, sh.s_name, sh.s_code, sh.s_mobile1, co.phonecode as phonecode');
		$this->db->where('c.pa_id', $id);  
			$this->db->join(TBL_STAKEHOLDER . ' sh', 'sh.s_id = c.pa_s_id', 'LEFT');
			// $this->db->join(TBL_STAKEHOLDER . ' c1', 'c1.s_id = c.p_of_contact_i', 'LEFT'); 
			$this->db->join(TBL_COUNTRIES . ' co', 'co.id = sh.s_country', 'LEFT');
		$query = $this->db->get(TBL_PA . ' c');
		if ($query->num_rows() > 0) 
		{
			return $query->row();
		}
  	    return FALSE;
  	}
}