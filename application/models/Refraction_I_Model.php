<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Refraction_I_Model extends CI_Model {
	var $table = TBL_PA; 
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

		$column = array('c.pa_date', 'sh.s_name','sh.s_code','c.p_r1_leds','c.p_r1_ledc','c.p_r1_leda','c.p_r1_reds','c.p_r1_redc','c.p_r1_reda','c.pa_id');
		$this->db->select('c.*, sh.s_name, sh.s_code') 
		->from(TBL_PA . ' c')     
		// ->join(TBL_H_PRODUCT . ' hp', 'hp.hp_id = c.pa_product', 'LEFT') 
		// ->join(TBL_STAKEHOLDER . ' d', 'd.s_id = c.pa_doctor', 'LEFT')  
		->join(TBL_STAKEHOLDER . ' sh', 'sh.s_id = c.pa_s_id', 'LEFT') 
		 
		->or_where('c.pa_in_time !=', null)
		->like('c.pa_date', $term)
		 
		->or_where('c.pa_in_time !=', null)
		->like('sh.s_name', $term)
		 
		->or_where('c.pa_in_time !=', null)
		->like('c.p_r1_leds', $term)
		 
		->or_where('c.pa_in_time !=', null)
		->like('c.p_r1_ledc', $term);	
		 
		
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
		$this->db->select('c.*, sh.s_name, sh.s_code, v1.pa_v_vim_name as p_r1_rbcvad, v2.pa_v_vim_name as p_r1_lbcvad, v3.pa_v_viim_name as p_r1_rbcvan, v4.pa_v_viim_name as p_r1_lbcvan');
		$this->db->where('c.pa_id', $id);  
		// $this->db->join(TBL_Q_PRODUCT . ' qp', 'qp.qp_id = c.cg_qp_id', 'LEFT');
			// $this->db->join(TBL_STAKEHOLDER . ' d', 'd.s_id = c.cg_d_r_id', 'LEFT');
			// $this->db->join(TBL_DIAGNOSIS . ' di', 'di.d_id = c.cg_dr_id', 'LEFT'); 
			// $this->db->join(TBL_EYE . ' e', 'e.e_id = c.cg_eye', 'LEFT'); 
			$this->db->join(TBL_STAKEHOLDER . ' sh', 'sh.s_id = c.pa_s_id', 'LEFT');

			$this->db->join(TBL_V_VISION1 . ' v1', 'v1.pa_v_vim_id = c.p_r1_rbcvad', 'LEFT');
        $this->db->join(TBL_V_VISION1 . ' v2', 'v2.pa_v_vim_id = c.p_r1_lbcvad', 'LEFT');

        $this->db->join(TBL_V_VISION2 . ' v3', 'v3.pa_v_viim_id = c.p_r1_rbcvan', 'LEFT');
        $this->db->join(TBL_V_VISION2 . ' v4', 'v4.pa_v_viim_id = c.p_r1_lbcvan', 'LEFT');
		$query = $this->db->get(TBL_PA . ' c');
		if ($query->num_rows() > 0) 
		{
			return $query->row();
		}
  	    return FALSE;
  	}
 
}