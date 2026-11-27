<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class History_Model extends CI_Model {
	var $table = TBL_PA;
	var $table_history = TBL_HISTORY;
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

		$column = array('a.pa_date', 'sh.s_name','sh.s_code','d.pa_h_d_name','s.pa_h_s_name','a.pa_id');
		$this->db->select('a.*, sh.s_name, sh.s_code,    d.pa_h_d_name, s.pa_h_s_name') 
		->from(TBL_PA . ' a')     
		
		// ->join(TBL_H_PRESENT . ' hp', 'hp.pa_h_pm_id = a.pa_h_present', 'LEFT') 
		// ->join(TBL_H_HISTORY1 . ' h1', 'h1.pa_h_him_id = a.pa_h_history1', 'LEFT')  
		// ->join(TBL_H_HISTORY2 . ' h2', 'h2.pa_h_hiim_id = a.pa_h_history2', 'LEFT')  
		// ->join(TBL_H_HISTORY3 . ' h3', 'h3.pa_h_hiiim_id = a.pa_h_history3', 'LEFT')  
		->join(TBL_H_DIASTOLIC . ' d', 'd.pa_h_d_id = a.pa_h_diastolic', 'LEFT')  
		->join(TBL_H_SYSTOLIC . ' s', 's.pa_h_s_id = a.pa_h_systolic', 'LEFT')  

		->join(TBL_STAKEHOLDER . ' sh', 'sh.s_id = a.pa_s_id', 'LEFT') 
		 
		->or_where('a.pa_in_time !=', null)
		->like('a.pa_date', $term)
		 
		->or_where('a.pa_in_time !=', null)
		->like('sh.s_name', $term)
		 
		// ->or_where('a.pa_in_time !=', null)
		// ->like('hp.pa_h_pm_name', $term)
		 
		// ->or_where('a.pa_in_time !=', null)
		// ->like('h1.pa_h_him_name', $term)
		 
		// ->or_where('a.pa_in_time !=', null)
		// ->like('h2.pa_h_hiim_name', $term)
		 
		// ->or_where('a.pa_in_time !=', null)
		// ->like('h3.pa_h_hiiim_name', $term)
		 
		->or_where('a.pa_in_time !=', null)
		->like('d.pa_h_d_name', $term)
		 
		->or_where('a.pa_in_time !=', null)
		->like('s.pa_h_s_name', $term);	
		 
		
		if(isset($_REQUEST['order'])) // here order processing
		{
		   $this->db->order_by($column[$_REQUEST['order']['0']['column']], $_REQUEST['order']['0']['dir']);
		} 
		else if(isset($this->order))
		{
		   $order = $this->order; 
		   $this->db->order_by("a.pa_id", "desc"); 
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
		$this->db->update($this->table, $data, $where);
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
  		$this->db->select('c.*, sh.s_name, sh.s_code, d.pa_h_d_name, s.pa_h_s_name') ;
		$this->db->where('c.pa_id', $id);   
		$this->db->join(TBL_H_SYSTOLIC . ' s', 's.pa_h_s_id = c.pa_h_systolic', 'LEFT'); 
		$this->db->join(TBL_H_DIASTOLIC . ' d', 'd.pa_h_d_id = c.pa_h_diastolic', 'LEFT'); 
		$this->db->join(TBL_STAKEHOLDER . ' sh', 'sh.s_id = c.pa_s_id', 'LEFT');
		$query = $this->db->get(TBL_PA . ' c');
		if ($query->num_rows() > 0) 
		{
			return $query->row();
		}
  	    return FALSE;
  	}

  	public function save_complain($data)
	{
		$this->db->insert($this->table_history, $data);
		return $this->db->insert_id();
	}

	public function delete_complain_data($id)
	{
		$this->db->where('pa_id', $id);
		$this->db->delete($this->table_history);
	}
}