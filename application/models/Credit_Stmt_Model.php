<?php
class Credit_Stmt_Model extends CI_Model {
    public function __construct() {
        parent::__construct();
    }

    public function get_list($start = 0, $length = 10, $search = '', $start_date = null, $end_date = null, $s_name = null) 
    {
        $user_id = $this->session->userdata('user_id'); 
        $u_type = $this->session->userdata('u_type'); 

        if($u_type == "Admin") 
        { 
            $this->db->select("i.date, i.time, i.im_p_id, i.im_pa_amount, p.p_name, v.v_name, sh.s_name, sh.s_code");
            $this->db->from(TBL_INCOME . ' i');
            $this->db->join(TBL_PRODUCTS . ' p', 'p.p_id = i.im_p_id', 'LEFT');
            $this->db->join(TBL_VERTICAL . ' v', 'v.v_id = p.v_id', 'LEFT');
            $this->db->join(TBL_STAKEHOLDER . ' sh', 'sh.s_id = i.add_uid', 'LEFT');
        }    
        else
        {
            $this->db->select("i.date, i.time, i.im_p_id, i.im_pa_amount, p.p_name, v.v_name, sh.s_name, sh.s_code");
            $this->db->from(TBL_INCOME . ' i');
            $this->db->join(TBL_PRODUCTS . ' p', 'p.p_id = i.im_p_id', 'LEFT');
            $this->db->join(TBL_VERTICAL . ' v', 'v.v_id = p.v_id', 'LEFT');
            $this->db->join(TBL_STAKEHOLDER . ' sh', 'sh.s_id = i.add_uid', 'LEFT');
            $this->db->or_where('i.add_uid', $user_id);
        }        

        if (!empty($search)) {
            $this->db->group_start();
            $this->db->like('i.date', $search);
            $this->db->or_like('i.im_pa_amount', $search);
            $this->db->or_like('i.add_uid', $search);
            $this->db->group_end();
        }

        if ($start_date && $end_date && $s_name) {
            $this->db->where('i.add_uid', $s_name);
            $this->db->where('i.date >=', $start_date);
            $this->db->where('i.date <=', $end_date);
        }

        $this->db->order_by('i.time', 'DESC');

        if ($length != -1) {
            $this->db->limit($length, $start);
        }

        return $this->db->get()->result();
    }

    public function get_credit_list($start = 0, $length = 10, $search = '', $start_date = null, $end_date = null, $s_name = null) 
    {
        $user_id = $this->session->userdata('user_id'); 
        $u_type = $this->session->userdata('u_type'); 

        if($u_type == "Admin") 
        { 
            $this->db->select("e.date, e.time, e.cm_p_id, e.cm_amount,  v.v_name, sh.s_name, sh.s_code");
            $this->db->from(TBL_CREDIT . ' e');
            // $this->db->join(TBL_PRODUCTS . ' p', 'p.p_id = e.cm_p_id', 'LEFT');
            $this->db->join(TBL_VERTICAL . ' v', 'v.v_id = e.cm_p_id', 'LEFT');
            $this->db->join(TBL_STAKEHOLDER . ' sh', 'sh.s_id = e.add_uid', 'LEFT');
        }    
        else
        {
            $this->db->select("e.date, e.time, e.cm_p_id, e.cm_amount, v.v_name, sh.s_name, sh.s_code");
            $this->db->from(TBL_CREDIT . ' e');
            // $this->db->join(TBL_PRODUCTS . ' p', 'p.p_id = e.cm_p_id', 'LEFT');
            $this->db->join(TBL_VERTICAL . ' v', 'v.v_id = e.cm_p_id', 'LEFT');
            $this->db->join(TBL_STAKEHOLDER . ' sh', 'sh.s_id = e.add_uid', 'LEFT');
            $this->db->or_where('e.add_uid', $user_id);
        }        

        if (!empty($search)) {
            $this->db->group_start();
            $this->db->like('e.date', $search);
            $this->db->or_like('e.cm_amount', $search);
            $this->db->or_like('e.add_uid', $search);
            $this->db->group_end();
        }

        if ($start_date && $end_date && $s_name) {
            $this->db->where('e.add_uid', $s_name);
            $this->db->where('e.date >=', $start_date);
            $this->db->where('e.date <=', $end_date);
        }

        $this->db->order_by('e.time', 'DESC');

        if ($length != -1) {
            $this->db->limit($length, $start);
        }

        return $this->db->get()->result();
    } 
}
