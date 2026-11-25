<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Personnel_Model extends CI_Model {
	var $table = TBL_STAKEHOLDER;
	var $manage_table = TBL_STAKEHOLDER_MANAGE;
	var $order = array('s_id' => 'desc'); 
	
	public function __construct()
	{
		parent::__construct();
		$this->load->database();
	}
	private function _get_datatables_query($term='')
	{  
		$column = array('s.s_code','s.s_name','s.s_personnel_ratio','s.s_mobile1','s.s_dob','ci.city_name','s.s_pincode','s.s_id',);	
		$this->db->select('s.*, co.name as country, co.phonecode as phonecode, st.state_name as state, ci.city_name as city') 
		->from(TBL_STAKEHOLDER . ' s')     
		->join(TBL_COUNTRIES . ' co', 'co.id = s.s_country', 'LEFT')
		->join(TBL_STATES . ' st', 'st.id = s.s_state', 'LEFT')
		->join(TBL_CITY . ' ci', 'ci.id = s.s_city', 'LEFT')
		 
		->or_where('s.s_type', "Personnel")
		->like('s.s_code', $term) 
		 
		->or_where('s.s_type', "Personnel")
		->like('s.s_name', $term) 
		 
		->or_where('s.s_type', "Personnel")
		->like('s.s_personnel_ratio', $term)  
		 
		->or_where('s.s_type', "Personnel")
		->like('s.s_mobile1', $term)  
		 
		->or_where('s.s_type', "Personnel")
		->like('s.s_mobile2', $term)  
		 
		->or_where('s.s_type', "Personnel")
		->like('co.name', $term)  
		 
		->or_where('s.s_type', "Personnel")
		->like('st.state_name', $term)  
		 
		->or_where('s.s_type', "Personnel")
		->like('ci.city_name', $term)  
		 
		->or_where('s.s_type', "Personnel")
		->like('s.s_dob', $term)  
		 
		->or_where('s.s_type', "Personnel")
		->like('s.s_pincode', $term)  
		 
		->or_where('s.s_type', "Personnel")
		->like('s.s_gst', $term)  ;		
		
		if(isset($_REQUEST['order'])) // here order processing
		{
		   $this->db->order_by($column[$_REQUEST['order']['0']['column']], $_REQUEST['order']['0']['dir']);
		} 
		else if(isset($this->order))
		{
		   $order = $this->order; 
		   $this->db->order_by("s.s_id", "desc"); 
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
		$this->db->where('s_type !=','Admin');
		$this->db->where('s_type','Personnel');
		$this->_get_datatables_query($term); 
		$query = $this->db->get();
		return $query->num_rows();
	}
	public function count_all()
	{ 
		$this->db->from($this->table); 
		$this->db->where('s_type !=','Admin');
		$this->db->where('s_type','Personnel');
		return $this->db->count_all_results(); 
	}
	public function get_by_id($id)
	{
		$this->db->from($this->table);
		$this->db->where('s_id',$id);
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
	public function manage_update($where, $data)
	{
		$this->db->update($this->manage_table, $data, $where);
		return $this->db->affected_rows();
	}
	public function delete_by_id($id)
	{
		$this->db->where('s_id', $id);
		$this->db->delete($this->table);
	}
	public function delete_data($where, $data)
	{
		$this->db->update($this->table, $data, $where);
		return $this->db->affected_rows();
	}

	function get_details($id) 
  	{	
      	$this->db->select("s.*, co.name as country, st.state_name as state, ci.city_name as city");
		$this->db->where('s.s_id', $id);  
		$this->db->join(TBL_COUNTRIES . ' co', 'co.id = s.s_country', 'LEFT');
		$this->db->join(TBL_STATES . ' st', 'st.id = s.s_state', 'LEFT');
		$this->db->join(TBL_CITY . ' ci', 'ci.id = s.s_city', 'LEFT');
		$query = $this->db->get(TBL_STAKEHOLDER . ' s');
		if ($query->num_rows() > 0) 
		{
			return $query->row();
		}
  	    return FALSE;
  	}

}