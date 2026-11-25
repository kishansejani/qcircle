<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Expense_I_Model extends CI_Model {
	var $table = TBL_EXPENSE_1; 	
	var $table2 = TBL_PRODUCTS; 	
	var $order = array('em1_id ' => 'desc'); 
	
	public function __construct()
	{
		parent::__construct();
		$this->load->database();
	}
	private function _get_datatables_query($term='')
	{  
		$user_id = $this->session->userdata('user_id'); 
		$u_type = $this->session->userdata('u_type'); 

			$column = array('t.add_date','v.v_name','h.eh_name','sh.esh_name', 'sup.s_name','t.em1_bill','t.em1_amount','t.em1_verification','t.em1_paid','t.em1_id');	
			$this->db->select('t.*, v.v_name, h.eh_name, sh.esh_name, sup.s_name') 
			->from(TBL_EXPENSE_1 . ' t')  
			->join(TBL_VERTICAL . ' v', 'v.v_id = t.em1_p_id', 'LEFT')  
			->join(TBL_EXP_HEAD . ' h', 'h.eh_id = t.em1_eh_id', 'LEFT')  
			->join(TBL_EXP_SUB_HEAD . ' sh', 'sh.esh_id = t.em1_esh_id', 'LEFT')  
			->join(TBL_STAKEHOLDER . ' sup', 'sup.s_id = t.em1_s_id', 'LEFT')   
			 
			->or_where('t.publish', "1")
			->like('t.add_date', $term) 
			 
			->or_where('t.publish', "1")
			->like('v.v_name', $term) 
			 
			->or_where('t.publish', "1")
			->like('h.eh_name', $term) 
			 
			->or_where('t.publish', "1")
			->like('sh.esh_name', $term) 
			 
			->or_where('t.publish', "1")
			->like('t.em1_p_mode', $term) 
			 
			->or_where('t.publish', "1")
			->like('sup.s_name', $term) 
			 
			->or_where('t.publish', "1")
			->like('t.em1_amount', $term) 
			 
			->or_where('t.publish', "1")
			->like('t.em1_verification', $term) 
			 
			->or_where('t.publish', "1")
			->like('t.em1_paid', $term);	
		 
		
		if(isset($_REQUEST['order'])) // here order processing
		{
		   $this->db->order_by($column[$_REQUEST['order']['0']['column']], $_REQUEST['order']['0']['dir']);
		} 
		else if(isset($this->order))
		{
		   $order = $this->order; 
		   $this->db->order_by("t.em1_id", "desc"); 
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
		return $this->db->count_all_results(); 
	}
	public function get_by_id($id)
	{
		$this->db->from($this->table);
		$this->db->where('em1_id',$id);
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
	public function update($where, $data)
	{
		$this->db->update($this->table, $data, $where);
		return $this->db->affected_rows();
	}
	public function delete_by_id($id)
	{
		$this->db->where('em1_id', $id);
		$this->db->delete($this->table);
	} 
	public function delete_data($where, $data)
	{
		$this->db->update($this->table, $data, $where);
		return $this->db->affected_rows();
	}

	function getProduct($params = array())
    {
        $this->db->select('s.p_id, s.p_name');
        $this->db->order_by("s.p_name", "ASC"); 
        if(array_key_exists("conditions",$params)){
            foreach ($params['conditions'] as $key => $value) {
                if(strpos($key,'.') !== false){
                    $this->db->where($key,$value);
                }else{
                    $this->db->where('s.'.$key,$value);
                }
            }
        }
        $query = $this->db->get(TBL_PRODUCTS . ' s');
        $result = ($query->num_rows() > 0)?$query->result_array():FALSE; 
        return $result;
    }

	function getSubHead($params = array())
    {
        $this->db->select('s.esh_id, s.esh_name');
        $this->db->order_by("s.esh_name", "ASC"); 
        if(array_key_exists("conditions",$params)){
            foreach ($params['conditions'] as $key => $value) {
                if(strpos($key,'.') !== false){
                    $this->db->where($key,$value);
                }else{
                    $this->db->where('s.'.$key,$value);
                }
            }
        }
        $query = $this->db->get(TBL_EXP_SUB_HEAD . ' s');
        $result = ($query->num_rows() > 0)?$query->result_array():FALSE; 
        return $result;
    }

	function get_details($id) 
  	{	
      	//$this->db->select('t.*, l.l_name, f.f_name, d.d_name, c.c_name,  s.s_name, sh.s_name as shname, sh.s_code');
      	
      	$this->db->select('t.*, v.v_name, h.eh_name, sh.esh_name, sup.s_name, sp.p_name');


		$this->db->where('t.em1_id', $id);

		$this->db->join(TBL_VERTICAL . ' v', 'v.v_id = t.em1_p_id', 'LEFT');
		$this->db->join(TBL_EXP_HEAD . ' h', 'h.eh_id = t.em1_eh_id', 'LEFT');
		$this->db->join(TBL_EXP_SUB_HEAD . ' sh', 'sh.esh_id = t.em1_esh_id', 'LEFT');
		$this->db->join(TBL_STAKEHOLDER . ' sup', 'sup.s_id = t.em1_s_id', 'LEFT');
		$this->db->join(TBL_PRODUCTS . ' sp', 'sp.p_id = t.em1_sp_id', 'LEFT');


		// $this->db->join(TBL_VERTICAL . ' l', 'l.l_id = t.t_l_id', 'LEFT'); 
		// $this->db->join(TBL_T_FLIGHT . ' f', 'f.f_id = t.t_f_id', 'LEFT');
		// $this->db->join(TBL_T_DRIVE . ' d', 'd.d_id = t.t_d_id', 'LEFT');
		// $this->db->join(TBL_T_CAR . ' c', 'c.c_id = t.t_c_id', 'LEFT');
		// $this->db->join(TBL_T_STAY . ' s', 's.s_id = t.t_s_id', 'LEFT');
		// $this->db->join(TBL_STAKEHOLDER . ' sh', 'sh.s_id = t.add_uid', 'LEFT');
		$query = $this->db->get(TBL_EXPENSE_1 . ' t');
		if ($query->num_rows() > 0) 
		{
			return $query->row();
		}
  	    return FALSE;
  	}


}