<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Login_model extends CI_Model 
{
	var $user_master = TBL_USER;  
	var $emp_master = TBL_STAKEHOLDER;  
	var $ula_table = TBL_USER_LOGIN_ATTEMPS; 

	public function update_user_data($where, $data)
	{
		$this->db->update($this->emp_master, $data, $where);
		return $this->db->affected_rows();
	}  
	public function save_user_data($data)
	{
		$this->db->insert($this->user_master, $data);
		return $this->db->insert_id();
	} 
	public function save_ula_data($data)
	{
		$this->db->insert($this->ula_table, $data);
		return $this->db->insert_id();
	} 


	public function save_emp_data($data)
	{
		$this->db->insert($this->emp_master, $data);
		return $this->db->insert_id();
	}

	function country_array($type = 'all') 
    {
        $this->db->select("id, name"); 
        $this->db->order_by("name", "asc");
        $data_array = array();
        $query = $this->db->get(TBL_COUNTRIES);
        if ($query->num_rows() > 0) 
        {
            if ($type == 'all') 
            {
                return $query->result();
            }
            else 
            {
                foreach ($query->result() as $row) 
                {
                    $data_array[$row->id] = $row->name;
                }
            }
        }
        return $data_array;
    } 

    function getStates($params = array())
    {
        $this->db->select('s.id, s.state_name');
        $this->db->order_by("s.state_name", "asc"); 
        if(array_key_exists("conditions",$params)){
            foreach ($params['conditions'] as $key => $value) {
                if(strpos($key,'.') !== false){
                    $this->db->where($key,$value);
                }else{
                    $this->db->where('s.'.$key,$value);
                }
            }
        }
        $query = $this->db->get(TBL_STATES . ' s');
        $result = ($query->num_rows() > 0)?$query->result_array():FALSE; 
        return $result;
    }

   function getCities($params = array())
    {
        $this->db->select('c.id, c.city_name');
        $this->db->order_by("c.city_name", "asc"); 
        if(array_key_exists("conditions",$params)){
            foreach ($params['conditions'] as $key => $value) {
                if(strpos($key,'.') !== false){
                    $this->db->where($key,$value);
                }else{
                    $this->db->where('c.'.$key,$value);
                }
            }
        }
        $query = $this->db->get(TBL_CITY . ' c');
        $result = ($query->num_rows() > 0)?$query->result_array():FALSE;
        return $result;
    } 

    function get_by_id($id) 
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