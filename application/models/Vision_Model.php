

<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Vision_Model extends CI_Model {
    var $table = TBL_PA;
    var $order = array('pa_id' => 'desc'); 

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    private function _get_datatables_query($term='') {  
        $user_id = $this->session->userdata('user_id'); 
        $u_type = $this->session->userdata('u_type'); 

       
        $column = array(
            'a.pa_date', 
            'sh.s_name',
            'sh.s_code',
            // 'v1.pa_v_vim_name',
            // 'v2.pa_v_viim_name',
            // 'v3.pa_v_vim_name',
            // 'v4.pa_v_viim_name',
            'v1.pa_v_vim_name',
            'v2.pa_v_vim_name',
            'v3.pa_v_viim_name',
            'v4.pa_v_vim_name',
            'v5.pa_v_vim_name',
            'v6.pa_v_viim_name',
            'a.left_colour', 
            'a.right_colour'
        );

        $this->db->select('a.*, sh.s_name, sh.s_code, v1.pa_v_vim_name as left_unaided, v2.pa_v_vim_name as left_aided, v3.pa_v_viim_name as left_near, v4.pa_v_vim_name as right_unaided, v5.pa_v_vim_name as right_aided, v6.pa_v_viim_name as right_near') 
            ->from(TBL_PA . ' a')     
            ->join(TBL_V_VISION1 . ' v1', 'v1.pa_v_vim_id = a.pa_v_left_unaided', 'LEFT') 
            ->join(TBL_V_VISION1 . ' v2', 'v2.pa_v_vim_id = a.pa_v_left_aided', 'LEFT')
            ->join(TBL_V_VISION2 . ' v3', 'v3.pa_v_viim_id = a.pa_v_left_near', 'LEFT')
             
            ->join(TBL_V_VISION1 . ' v4', 'v4.pa_v_vim_id = a.pa_v_right_unaided', 'LEFT') 
            ->join(TBL_V_VISION1 . ' v5', 'v5.pa_v_vim_id = a.pa_v_right_aided', 'LEFT')
            ->join(TBL_V_VISION2 . ' v6', 'v6.pa_v_viim_id = a.pa_v_right_near', 'LEFT')


            ->join(TBL_STAKEHOLDER . ' sh', 'sh.s_id = a.pa_s_id', 'LEFT') 
            ->group_start()
                ->like('a.pa_date', $term)
                ->or_like('sh.s_name', $term)
                ->or_like('v1.pa_v_vim_name', $term)
                ->or_like('v2.pa_v_vim_name', $term)
                ->or_like('v3.pa_v_viim_name', $term)
                ->or_like('v4.pa_v_vim_name', $term)
                ->or_like('v5.pa_v_vim_name', $term)
                ->or_like('v6.pa_v_viim_name', $term) 
                ->or_like('a.pa_v_left_colour', $term) 
                ->or_like('a.pa_v_right_colour', $term)
            ->group_end()
            ->where('a.pa_in_time IS NOT NULL');

        if(isset($_REQUEST['order'])) {
            $this->db->order_by($column[$_REQUEST['order']['0']['column']], $_REQUEST['order']['0']['dir']);
        } else if(isset($this->order)) {
            $this->db->order_by("a.pa_id", "desc"); 
        }
    }

    function get_datatables() {
        $term = $_REQUEST['search']['value'];   
        $this->_get_datatables_query($term);
        if($_REQUEST['length'] != -1)
            $this->db->limit($_REQUEST['length'], $_REQUEST['start']); 
        return $this->db->get()->result();  
    }

    function count_filtered() {
        $term = $_REQUEST['search']['value']; 
        $this->_get_datatables_query($term); 
        return $this->db->get()->num_rows();
    }

    public function count_all() { 
        $this->db->from($this->table); 
        $this->db->where('pa_in_time !=', null);
        return $this->db->count_all_results(); 
    }

    public function get_by_id($id) {
        $this->db->from($this->table);
        $this->db->where('pa_id', $id);
        return $this->db->get()->row();
    } 

    public function save($data) {
        $this->db->insert($this->table, $data);
        return $this->db->insert_id();
    }

    public function update($where, $data) {
        $this->db->update($this->table, $data, $where);
        return $this->db->affected_rows();
    }

    public function delete_by_id($id) {
        $this->db->where('pa_id', $id);
        $this->db->delete($this->table);
    }

    public function delete_data($where, $data) {
        $this->db->update($this->table, $data, $where);
        return $this->db->affected_rows();
    }

    function get_details($id) {
        $this->db->select('c.*, sh.s_name, sh.s_code, qp.qp_name, qp.qp_price, qp.qp_details, d.d_r_name, di.d_name, e.e_name');
        $this->db->where('c.pa_id', $id);  
        $this->db->join(TBL_Q_PRODUCT . ' qp', 'qp.qp_id = c.cg_qp_id', 'LEFT');
        $this->db->join(TBL_DOCTORS . ' d', 'd.d_r_id = c.cg_d_r_id', 'LEFT');
        $this->db->join(TBL_DIAGNOSIS . ' di', 'di.d_id = c.cg_dr_id', 'LEFT'); 
        $this->db->join(TBL_EYE . ' e', 'e.e_id = c.cg_eye', 'LEFT'); 
        $this->db->join(TBL_STAKEHOLDER . ' sh', 'sh.s_id = c.add_uid', 'LEFT');
        $query = $this->db->get(TBL_PA . ' c');
        return $query->num_rows() > 0 ? $query->row() : FALSE;
    }
}