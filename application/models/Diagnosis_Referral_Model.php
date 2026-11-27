<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Diagnosis_Referral_Model extends CI_Model {
	var $table = TBL_PA; 
	var $table2 = TBL_DIAGNOSIS_REFERRAL; 
	var $order = array('pa_id' => 'desc'); 
	
	public function __construct()
	{
		parent::__construct();
		$this->load->database();
	}

	private function _get_datatables_query($term='')
	{  
		$user_id = $this->session->userdata('user_id'); 
		$u_type = $this->session->userdata('u_type'); 

		$column = array('c.pa_d1_date', 'sh.s_name','sh.s_code','d.d_name','p.s_name','c.pa_id');
		// QA12 - Diagnosis - Referral: Diagnosis column only for viewers allowed by '21' (keep sort columns aligned, no search on it).
		$can_view_diagnosis = rule_can_view('21');
		if(!$can_view_diagnosis) unset($column[3]);
		$column = array_values($column);
		$this->db->select('c.*, sh.s_name as shname, sh.s_code, d.d_name, p.s_name as doctor_name, dr.pa_dr_d_r_id as dr_personnel') 
		->from(TBL_PA . ' c')     
		->join(TBL_DIAGNOSIS_REFERRAL . ' dr', 'dr.pa_id = c.pa_id', 'LEFT') 
		->join(TBL_DIAGNOSIS . ' d', 'd.d_id = dr.pa_dr_d_id', 'LEFT') 
		->join(TBL_STAKEHOLDER . ' p', 'p.s_id = dr.pa_dr_d_r_id', 'LEFT') 
		->join(TBL_STAKEHOLDER . ' sh', 'sh.s_id = c.pa_s_id', 'LEFT') 
		 
		->or_where('c.p_r2_date !=', null)
		->like('c.pa_d1_date', $term)
		 
		->or_where('c.p_r2_date !=', null)
		->like('sh.s_name', $term);
		if($can_view_diagnosis)
		{
			$this->db->or_where('c.p_r2_date !=', null)
			->like('d.d_name', $term);
		}
		$this->db->or_where('c.p_r2_date !=', null)
		->like('c.pa_d1_treatment', $term);	
		 
		
		if(isset($_REQUEST['order'])) // here order processing
		{
		   $this->db->order_by($column[$_REQUEST['order']['0']['column']], $_REQUEST['order']['0']['dir']);
		} 
		else if(isset($this->order))
		{
		   $order = $this->order; 
		   $this->db->order_by("c.pa_id", "desc"); 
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
			$this->db->where('p_r2_date !=', null);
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
	public function save($data)
	{
		$this->db->insert($this->table, $data);
		return $this->db->insert_id();
	}
	public function update($where, $data)
	{
		$this->db->update($this->table2, $data, $where);
		return $this->db->affected_rows();
	}
	public function delete_by_id($id)
	{
		$this->db->where('pa_id', $id);
		$this->db->delete($this->table);
	}
	public function delete_data($where, $data)
	{
		$this->db->update($this->table, $data, $where);
		return $this->db->affected_rows();
	}

	function get_details($id) 
  	{	
		$this->db->select('c.*, sh.s_name, sh.s_code, d.d_name, p.p_name');
		$this->db->where('c.pa_id', $id);  
		
		$this->db->join(TBL_DIAGNOSIS . ' d', 'd.d_id = c.pa_d1_d_id', 'LEFT'); 
		$this->db->join(TBL_PRODUCTS . ' p','p.p_id = c.pa_d1_p_id', 'LEFT'); 
		$this->db->join(TBL_STAKEHOLDER . ' sh', 'sh.s_id = c.pa_s_id', 'LEFT'); 


		$query = $this->db->get(TBL_PA . ' c');
		if ($query->num_rows() > 0) 
		{
			return $query->row();
		}
  	    return FALSE;
  	}

 

 
}