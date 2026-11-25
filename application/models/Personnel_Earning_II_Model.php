<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Personnel_Earning_II_Model extends CI_Model {
	var $table = TBL_INCOME;  
	var $order = array('im_id ' => 'desc'); 
	
	public function __construct()
	{
		parent::__construct();
		$this->load->database();
	}
	private function _get_datatables_query($term='')
	{   
		$column = array('i.add_date');	
		$this->db->select('i.*, v.v_name, v.v_type, s.s_code, s.s_name');
		// $this->db->select_sum('i.im_pa_amount', 'day_total'); 
		// // $this->db->from(TBL_INCOME . ' t');    
		// // $this->db->join(TBL_PRODUCTS . ' sp', 'sp.p_id = t.im_p_id', 'LEFT');  
		// // $this->db->join(TBL_VERTICAL . ' v', 'v.v_id = sp.v_id', 'LEFT');
		// // $this->db->join(TBL_STAKEHOLDER . ' sh', 'sh.s_id = t.add_uid', 'LEFT');  
		// // $this->db->join(TBL_STAKEHOLDER . ' p', 'p.s_code = v.v_code', 'LEFT');
		// // $this->db->or_where("v.v_id", "3");
		// // $this->db->or_where("v.v_id", "4");


		$this->db->from(TBL_INCOME . ' i');
        $this->db->join(TBL_PRODUCTS . ' p', 'p.p_id = i.im_p_id', 'LEFT');  
		$this->db->join(TBL_VERTICAL . ' v', 'v.v_id = p.v_id', 'LEFT');
		$this->db->join(TBL_STAKEHOLDER . ' s', 's.s_type = v.v_type', 'LEFT');
        $this->db->or_where("v.v_id", "4");
        $this->db->or_where("v.v_id", "3");
        $this->db->group_by('v.v_id');
        $this->db->group_by('i.date');

		// $this->db->from(TBL_STAKEHOLDER . ' s');
        // $this->db->join(TBL_VERTICAL . ' v', 'v.v_type = s.s_type', 'LEFT');
        // $this->db->join(TBL_PRODUCTS . ' p', 'p.p_id = v.v_id', 'LEFT');  
        // $this->db->join(TBL_INCOME . ' i', 'i.im_p_id = p.p_id', 'LEFT');  

        // // $this->db->join(TBL_PRODUCTS . ' p', 'p.p_id = i.im_p_id', 'LEFT');  
		// // $this->db->join(TBL_VERTICAL . ' v', 'v.v_id = p.v_id', 'LEFT');
		// // $this->db->join(TBL_STAKEHOLDER . ' s', 's.s_type = v.v_type', 'LEFT');
        // $this->db->or_where("v.v_id", "3");
        // $this->db->or_where("v.v_id", "4");
        
        // // $this->db->group_by('i.date');
        // // $this->db->group_by('v.v_id');
        

 
		
		if(isset($_REQUEST['order'])) // here order processing
		{
		   $this->db->order_by($column[$_REQUEST['order']['0']['column']], $_REQUEST['order']['0']['dir']);
		} 
		else if(isset($this->order))
		{
		   $order = $this->order; 
		   // $this->db->order_by("s.status", "desc"); 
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

		$this->db->from(TBL_INCOME . ' t');    
		$this->db->join(TBL_PRODUCTS . ' sp', 'sp.p_id = t.im_p_id', 'LEFT');  
		$this->db->join(TBL_VERTICAL . ' v', 'v.v_id = sp.v_id', 'LEFT'); 
		$this->db->or_where("v.v_id", "3");
		// $this->db->group_start();  
		$this->db->or_where("v.v_id", "4"); 
		// $this->db->group_end(); 

		if($u_type == "Admin") { }			
		else
		{
			$this->db->where('add_uid', $user_id);
		}
		return $this->db->count_all_results(); 
	} 
	public function save($data)
	{
		$this->db->insert($this->table, $data);
		return $this->db->inserim_id();
	} 
	public function update($where, $data)
	{
		$this->db->update($this->table, $data, $where);
		return $this->db->affected_rows();
	}  
	public function delete_data($where, $data)
	{
		$this->db->update($this->table, $data, $where);
		return $this->db->affected_rows();
	} 
}