<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Intraocular_Pressure_Model extends CI_Model {
	var $table = TBL_IP; 
	var $order = array('ip_id' => 'desc'); 
	
	public function __construct()
	{
		parent::__construct();
		$this->load->database();
	}

	private function _get_datatables_query($term='')
	{  
		$user_id = $this->session->userdata('user_id'); 
		$u_type = $this->session->userdata('u_type'); 

		$column = array('c.update_date', 'sh.s_name','c.pa_ip_left','c.pa_ip_right','c.pa_ip_manual','c.pa_ip_m_left','c.pa_ip_m_right');
		$this->db->select('c.*, sh.s_name, sh.s_code') 
		->from(TBL_IP . ' c')     
		// ->join(TBL_H_PRODUCT . ' hp', 'hp.hp_id = c.pa_product', 'LEFT') 
		// ->join(TBL_STAKEHOLDER . ' d', 'd.s_id = c.pa_doctor', 'LEFT')  
		->join(TBL_PA . ' p', 'p.pa_id = c.pa_id', 'LEFT') 
		->join(TBL_STAKEHOLDER . ' sh', 'sh.s_id = p.pa_s_id', 'LEFT') 
		 
		->or_where('c.publish', "1")
		->like('c.update_date', $term)
		 
		->or_where('c.publish', "1")
		->like('sh.s_name', $term)
		 
		->or_where('c.publish', "1")
		->like('c.pa_ip_manual', $term)
		 
		->or_where('c.publish', "1")
		->like('c.pa_ip_m_left', $term)
		 
		->or_where('c.publish', "1")
		->like('c.pa_ip_m_right', $term)
		 
		->or_where('c.publish', "1")
		->like('c.pa_ip_left', $term)
		 
		->or_where('c.publish', "1")
		->like('c.pa_ip_right', $term);	
		 
		
		if(isset($_REQUEST['order'])) // here order processing
		{
		   $this->db->order_by($column[$_REQUEST['order']['0']['column']], $_REQUEST['order']['0']['dir']);
		} 
		else if(isset($this->order))
		{
		   $order = $this->order; 
		   $this->db->order_by("c.ip_id", "desc"); 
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
			// $this->db->where('pa_in_time !=', null);
		// }
		return $this->db->count_all_results(); 
	}
	public function get_by_id($id)
	{
		$this->db->from($this->table);
		$this->db->where('ip_id',$id);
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
		$this->db->where('ip_id', $id);
		$this->db->delete($this->table);
	}
	public function delete_data($where, $data)
	{
		$this->db->update($this->table, $data, $where);
		return $this->db->affected_rows();
	} 
}