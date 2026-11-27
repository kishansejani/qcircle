<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Stakeholder_Model extends CI_Model {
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
		$column = array('s.s_code','s.s_name','s.s_type','s.s_mobile1','s.s_dob','ci.city_name','s.s_pincode','business1_auto','s.s_p_v','s.s_gst',);	
		$this->db->select('s.*, co.name as country, co.phonecode as phonecode, st.state_name as state, ci.city_name as city')
		->select(business_i_sql('s.s_id') . ' AS business1_auto', FALSE)
		->from(TBL_STAKEHOLDER . ' s')     
		->join(TBL_COUNTRIES . ' co', 'co.id = s.s_country', 'LEFT')
		->join(TBL_STATES . ' st', 'st.id = s.s_state', 'LEFT')
		->join(TBL_CITY . ' ci', 'ci.id = s.s_city', 'LEFT')

		 
		->or_where('s.s_type !=', "Admin")
		->like('s.s_code', $term) 
		 
		->or_where('s.s_type !=', "Admin")
		->like('s.s_name', $term) 
		 
		->or_where('s.s_type !=', "Admin")
		->like('s.s_type', $term)  
		 
		->or_where('s.s_type !=', "Admin")
		->like('s.s_mobile1', $term)  
		 
		->or_where('s.s_type !=', "Admin")
		->like('s.s_mobile2', $term)  
		 
		->or_where('s.s_type !=', "Admin")
		->like('co.name', $term)  
		 
		->or_where('s.s_type !=', "Admin")
		->like('st.state_name', $term)  
		 
		->or_where('s.s_type !=', "Admin")
		->like('ci.city_name', $term)  
		 
		->or_where('s.s_type !=', "Admin")
		->like('s.s_dob', $term)  
		 
		->or_where('s.s_type !=', "Admin")
		->like('s.s_pincode', $term)  ;
		// Good Service Tax is not searchable here: it is visible to Suppliers only (Q1 - Stakeholder).
		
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
		// ->or_where('s.s_type !=', "Admin")
		$this->db->where('s_type !=','Admin');
		$this->_get_datatables_query($term); 
		$query = $this->db->get();
		return $query->num_rows();
	}
	public function count_all()
	{ 
		$this->db->from($this->table); 
		$this->db->where('s_type !=','Admin');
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

	// Next Identification in the numeric sequence (0001, 0002, ...). Non-numeric codes such as "Qcircle" are ignored.
	public function next_s_code()
	{
		$row = $this->db->query("SELECT MAX(CAST(s_code AS UNSIGNED)) AS last_code FROM ". TBL_STAKEHOLDER ." WHERE s_code REGEXP '^[0-9]+$'")->row();
		$last = ($row && $row->last_code) ? (int) $row->last_code : 0;
		return sprintf('%04u', $last + 1);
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