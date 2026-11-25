<?php
if (!defined('BASEPATH')) exit('No direct script access allowed');

class Common extends CI_Model 
{

    public function __construct()
    {
        parent::__construct();
        $this->load->database(); 
    } 

    function personnel_array($type = 'all') 
    {
        $this->db->select("s_id, s_name, s_code");
        $this->db->where('publish', "1");
        $this->db->where('s_type', "Personnel");
        $this->db->order_by("s_name", "asc");
        $data_array = array();
        $query = $this->db->get(TBL_STAKEHOLDER);
        if ($query->num_rows() > 0) 
        {
            if ($type == 'all') { return $query->result(); } 
            else 
            {
                foreach ($query->result() as $row) 
                {
                    $data_array[$row->s_id] = $row->s_name;
                }
            }
        }
        return $data_array;
    }

    function stakeholder_array($type = 'all') 
    {
        $this->db->select("s_id, s_name, s_code");
        $this->db->where('publish', "1");
        $this->db->where('s_type !=', "Admin");
        $this->db->where('s_type', "Personnel");
        $this->db->or_where('s_type', "Employee");
        $this->db->order_by("s_name", "asc");
        $data_array = array();
        $query = $this->db->get(TBL_STAKEHOLDER);
        if ($query->num_rows() > 0) 
        {
            if ($type == 'all') { return $query->result(); } 
            else 
            {
                foreach ($query->result() as $row) 
                {
                    $data_array[$row->s_id] = $row->s_code."-".$row->s_name;
                }
            }
        }
        return $data_array;
    }

     function supplier_array($type = 'all') 
    {
        $this->db->select("s_id, s_name");
        $this->db->where('s_type', "Supplier");
        $this->db->order_by("s_name", "asc");
        $data_array = array();
        $query = $this->db->get(TBL_STAKEHOLDER);
        if ($query->num_rows() > 0) 
        {
            if ($type == 'all') { return $query->result(); } 
            else 
            {
                foreach ($query->result() as $row) 
                {
                    $data_array[$row->s_id] = $row->s_name;
                }
            }
        }
        return $data_array;
    }

    function product_array($type = 'all')
    {
        $this->db->select("p_id, p_name");
        $this->db->where('publish', "1"); 
        $this->db->order_by("p_name", "asc");
        $data_array = array();
        $query = $this->db->get(TBL_PRODUCTS);
        if ($query->num_rows() > 0) 
        {
            if ($type == 'all') { return $query->result(); } 
            else 
            {
                foreach ($query->result() as $row) 
                {
                    $data_array[$row->p_id] = $row->p_name;
                }
            }
        }
        return $data_array;
    }

    function p_e_ii_product_array($type = 'all')
    {
        $this->db->select("p_id, p_name");
        // $this->db->or_where('publish', "1"); 
        $this->db->or_where('v_id', "3"); 
        $this->db->or_where('v_id', "4"); 
        $this->db->order_by("p_name", "asc");
        $data_array = array();
        $query = $this->db->get(TBL_PRODUCTS);
        if ($query->num_rows() > 0) 
        {
            if ($type == 'all') { return $query->result(); } 
            else 
            {
                foreach ($query->result() as $row) 
                {
                    $data_array[$row->p_id] = $row->p_name;
                }
            }
        }
        return $data_array;
    }
    
    function h_product_array($type = 'all')
    {
        $this->db->select("sp_id, sp_name");
        $this->db->where('publish', "1");  
        $this->db->where('sub_vertical', "PA");  
        $this->db->order_by("sp_name", "asc");
        $data_array = array();
        $query = $this->db->get(TBL_SUB_PRODUCT);
        if ($query->num_rows() > 0) 
        {
            if ($type == 'all') { return $query->result(); } 
            else 
            {
                foreach ($query->result() as $row) 
                {
                    $data_array[$row->sp_id] = $row->sp_name;
                }
            }
        }
        return $data_array;
    }

    function q_product_array($type = 'all')
    {
        $this->db->select("sp_id, sp_name");
        $this->db->where('publish', "1"); 
        $this->db->where('sub_vertical', "CG"); 
        $this->db->order_by("sp_name", "asc");
        $data_array = array();
        $query = $this->db->get(TBL_SUB_PRODUCT);
        if ($query->num_rows() > 0) 
        {
            if ($type == 'all') { return $query->result(); } 
            else 
            {
                foreach ($query->result() as $row) 
                {
                    $data_array[$row->sp_id] = $row->sp_name;
                }
            }
        }
        return $data_array;
    }

    function eye_array($type = 'all')
    {
        $this->db->select("e_id, e_name");
        $this->db->where('publish', "1"); 
        $this->db->order_by("e_name", "asc");
        $data_array = array();
        $query = $this->db->get(TBL_EYE);
        if ($query->num_rows() > 0) 
        {
            if ($type == 'all') { return $query->result(); } 
            else 
            {
                foreach ($query->result() as $row) 
                {
                    $data_array[$row->e_id] = $row->e_name;
                }
            }
        }
        return $data_array;
    }

    function eye_sc_array($type = 'all')
    {
        $this->db->select("esc_id, esc_name");
        $this->db->where('publish', "1"); 
        $this->db->order_by("esc_name", "asc");
        $data_array = array();
        $query = $this->db->get(TBL_EYE_SC);
        if ($query->num_rows() > 0) 
        {
            if ($type == 'all') { return $query->result(); } 
            else 
            {
                foreach ($query->result() as $row) 
                {
                    $data_array[$row->esc_name] = $row->esc_name;
                }
            }
        }
        return $data_array;
    }

    function eye_a_array($type = 'all')
    {
        $this->db->select("ea_id, ea_name");
        $this->db->where('publish', "1"); 
        $this->db->order_by("ea_name", "asc");
        $data_array = array();
        $query = $this->db->get(TBL_EYE_A);
        if ($query->num_rows() > 0) 
        {
            if ($type == 'all') { return $query->result(); } 
            else 
            {
                foreach ($query->result() as $row) 
                {
                    $data_array[$row->ea_name] = $row->ea_name;
                }
            }
        }
        return $data_array;
    }

    

    

    function flight_array($type = 'all')
    {
        $this->db->select("f_id, f_name");
        $this->db->where('publish', "1"); 
        $this->db->order_by("f_name", "asc");
        $data_array = array();
        $query = $this->db->get(TBL_T_FLIGHT);
        if ($query->num_rows() > 0) 
        {
            if ($type == 'all') { return $query->result(); } 
            else 
            {
                foreach ($query->result() as $row) 
                {
                    $data_array[$row->f_id] = $row->f_name;
                }
            }
        }
        return $data_array;
    }

    function drive_array($type = 'all')
    {
        $this->db->select("d_id, d_name");
        $this->db->where('publish', "1"); 
        $this->db->order_by("d_name", "asc");
        $data_array = array();
        $query = $this->db->get(TBL_T_DRIVE);
        if ($query->num_rows() > 0) 
        {
            if ($type == 'all') { return $query->result(); } 
            else 
            {
                foreach ($query->result() as $row) 
                {
                    $data_array[$row->d_id] = $row->d_name;
                }
            }
        }
        return $data_array;
    }

    function car_array($type = 'all')
    {
        $this->db->select("c_id, c_name");
        $this->db->where('publish', "1"); 
        $this->db->order_by("c_name", "asc");
        $data_array = array();
        $query = $this->db->get(TBL_T_CAR);
        if ($query->num_rows() > 0) 
        {
            if ($type == 'all') { return $query->result(); } 
            else 
            {
                foreach ($query->result() as $row) 
                {
                    $data_array[$row->c_id] = $row->c_name;
                }
            }
        }
        return $data_array;
    }

    function stay_array($type = 'all')
    {
        $this->db->select("s_id, s_name");
        $this->db->where('publish', "1"); 
        $this->db->order_by("s_name", "asc");
        $data_array = array();
        $query = $this->db->get(TBL_T_STAY);
        if ($query->num_rows() > 0) 
        {
            if ($type == 'all') { return $query->result(); } 
            else 
            {
                foreach ($query->result() as $row) 
                {
                    $data_array[$row->s_id] = $row->s_name;
                }
            }
        }
        return $data_array;
    }

    function diagnosis_array($type = 'all') 
    {
        $this->db->select("d_id, d_name");
        $this->db->where('publish', "1");
        $this->db->order_by("d_name", "asc");
        $data_array = array();
        $query = $this->db->get(TBL_DIAGNOSIS);
        if ($query->num_rows() > 0) 
        {
            if ($type == 'all') { return $query->result(); } 
            else 
            {
                foreach ($query->result() as $row) 
                {
                    $data_array[$row->d_id] = $row->d_name;
                }
            }
        }
        return $data_array;
    } 
 

    function doctor_array($type = 'all') 
    {
        $this->db->select("s_id , s_name");
        $this->db->where('s_type !=', "Admin"); 
        $this->db->where('s_type !=', "Dispenser"); 
        $this->db->where('s_type !=', "Delivery"); 
        $this->db->order_by("s_name", "asc");
        $data_array = array();
        $query = $this->db->get(TBL_STAKEHOLDER);
        if ($query->num_rows() > 0) 
        {
            if ($type == 'all') { return $query->result(); } 
            else 
            {
                foreach ($query->result() as $row) 
                {
                    $data_array[$row->s_id] = $row->s_name;
                }
            }
        }
        return $data_array;
    }   

    function present_array($type = 'all') 
    {
        $this->db->select("pa_h_pm_id , pa_h_pm_name");
        $this->db->where('publish', "1");  
        $this->db->order_by("pa_h_pm_name", "asc");
        $data_array = array();
        $query = $this->db->get(TBL_H_PRESENT);
        if ($query->num_rows() > 0) 
        {
            if ($type == 'all') { return $query->result(); } 
            else 
            {
                foreach ($query->result() as $row) 
                {
                    $data_array[$row->pa_h_pm_id] = $row->pa_h_pm_name;
                }
            }
        }
        return $data_array;
    }   

    function history1_array($type = 'all') 
    {
        $this->db->select("pa_h_him_id , pa_h_him_name");
        $this->db->where('publish', "1");  
        $this->db->order_by("pa_h_him_name", "asc");
        $data_array = array();
        $query = $this->db->get(TBL_H_HISTORY1);
        if ($query->num_rows() > 0) 
        {
            if ($type == 'all') { return $query->result(); } 
            else 
            {
                foreach ($query->result() as $row) 
                {
                    $data_array[$row->pa_h_him_id] = $row->pa_h_him_name;
                }
            }
        }
        return $data_array;
    }   

    function history2_array($type = 'all') 
    {
        $this->db->select("pa_h_hiim_id , pa_h_hiim_name");
        $this->db->where('publish', "1");  
        $this->db->order_by("pa_h_hiim_name", "asc");
        $data_array = array();
        $query = $this->db->get(TBL_H_HISTORY2);
        if ($query->num_rows() > 0) 
        {
            if ($type == 'all') { return $query->result(); } 
            else 
            {
                foreach ($query->result() as $row) 
                {
                    $data_array[$row->pa_h_hiim_id] = $row->pa_h_hiim_name;
                }
            }
        }
        return $data_array;
    } 

    function history3_array($type = 'all') 
    {
        $this->db->select("pa_h_hiiim_id , pa_h_hiiim_name");
        $this->db->where('publish', "1");  
        $this->db->order_by("pa_h_hiiim_name", "asc");
        $data_array = array();
        $query = $this->db->get(TBL_H_HISTORY3);
        if ($query->num_rows() > 0) 
        {
            if ($type == 'all') { return $query->result(); } 
            else 
            {
                foreach ($query->result() as $row) 
                {
                    $data_array[$row->pa_h_hiiim_id] = $row->pa_h_hiiim_name;
                }
            }
        }
        return $data_array;
    } 

    function diastolic_array($type = 'all') 
    {
        $this->db->select("pa_h_d_id , pa_h_d_name");
        $this->db->where('publish', "1");  
        $this->db->order_by("pa_h_d_name", "asc");
        $data_array = array();
        $query = $this->db->get(TBL_H_DIASTOLIC);
        if ($query->num_rows() > 0) 
        {
            if ($type == 'all') { return $query->result(); } 
            else 
            {
                foreach ($query->result() as $row) 
                {
                    $data_array[$row->pa_h_d_id] = $row->pa_h_d_name;
                }
            }
        }
        return $data_array;
    } 

    function systolic_array($type = 'all') 
    {
        $this->db->select("pa_h_s_id , pa_h_s_name");
        $this->db->where('publish', "1");  
        $this->db->order_by("pa_h_s_name", "asc");
        $data_array = array();
        $query = $this->db->get(TBL_H_SYSTOLIC);
        if ($query->num_rows() > 0) 
        {
            if ($type == 'all') { return $query->result(); } 
            else 
            {
                foreach ($query->result() as $row) 
                {
                    $data_array[$row->pa_h_s_id] = $row->pa_h_s_name;
                }
            }
        }
        return $data_array;
    } 

    function vision1_array($type = 'all') 
    {
        $this->db->select("pa_v_vim_id , pa_v_vim_name");
        $this->db->where('publish', "1");  
        $this->db->order_by("pa_v_vim_name", "asc");
        $data_array = array();
        $query = $this->db->get(TBL_V_VISION1);
        if ($query->num_rows() > 0) 
        {
            if ($type == 'all') { return $query->result(); } 
            else 
            {
                foreach ($query->result() as $row) 
                {
                    $data_array[$row->pa_v_vim_id] = $row->pa_v_vim_name;
                }
            }
        }
        return $data_array;
    } 

    function vision2_array($type = 'all') 
    {
        $this->db->select("pa_v_viim_id , pa_v_viim_name");
        $this->db->where('publish', "1");  
        $this->db->order_by("pa_v_viim_name", "asc");
        $data_array = array();
        $query = $this->db->get(TBL_V_VISION2);
        if ($query->num_rows() > 0) 
        {
            if ($type == 'all') { return $query->result(); } 
            else 
            {
                foreach ($query->result() as $row) 
                {
                    $data_array[$row->pa_v_viim_id] = $row->pa_v_viim_name;
                }
            }
        }
        return $data_array;
    } 

    function intraocular_pressure_array($type = 'all') 
    {
        $this->db->select("ip_id , ip_name");
        $this->db->where('publish', "1");  
        $this->db->order_by("ip_id", "asc");
        $data_array = array();
        $query = $this->db->get(TBL_IPV);
        if ($query->num_rows() > 0) 
        {
            if ($type == 'all') { return $query->result(); } 
            else 
            {
                foreach ($query->result() as $row) 
                {
                    $data_array[$row->ip_name] = $row->ip_name;
                }
            }
        }
        return $data_array;
    }

    function counselling_rc_array($type = 'all') 
    {
        $this->db->select("crc_id , crc_name");
        $this->db->where('publish', "1");  
        $this->db->order_by("crc_id", "asc");
        $data_array = array();
        $query = $this->db->get(TBL_RC);
        if ($query->num_rows() > 0) 
        {
            if ($type == 'all') { return $query->result(); } 
            else 
            {
                foreach ($query->result() as $row) 
                {
                    $data_array[$row->crc_name] = $row->crc_name;
                }
            }
        }
        return $data_array;
    } 

    function counselling_d_array($type = 'all') 
    {
        $this->db->select("cd_id , cd_name");
        $this->db->where('publish', "1");  
        $this->db->order_by("cd_id", "asc");
        $data_array = array();
        $query = $this->db->get(TBL_DIOPTER);
        if ($query->num_rows() > 0) 
        {
            if ($type == 'all') { return $query->result(); } 
            else 
            {
                foreach ($query->result() as $row) 
                {
                    $data_array[$row->cd_name] = $row->cd_name;
                }
            }
        }
        return $data_array;
    } 

    function counselling_bs_array($type = 'all') 
    {
        $this->db->select("cbs_id , cbs_name");
        $this->db->where('publish', "1");  
        $this->db->order_by("cbs_id", "asc");
        $data_array = array();
        $query = $this->db->get(TBL_CBS);
        if ($query->num_rows() > 0) 
        {
            if ($type == 'all') { return $query->result(); } 
            else 
            {
                foreach ($query->result() as $row) 
                {
                    $data_array[$row->cbs_name] = $row->cbs_name;
                }
            }
        }
        return $data_array;
    }

    function pa_time_array($type = 'all') 
    {
        date_default_timezone_set('Asia/Calcutta');
        $get_date = date("Y-m-d");

        $this->db->select("pat_id , pat_title");
        $this->db->where('publish', "1");  
        $this->db->order_by("pat_id", "asc");
        $data_array = array();
        $query = $this->db->get(TBL_PA_TIME);
        if ($query->num_rows() > 0) 
        {
            if ($type == 'all') { return $query->result(); } 
            else 
            {
                foreach ($query->result() as $row) 
                {
                    $data_array[$row->pat_id] = $row->pat_title;
                }
            }
        }
        return $data_array;
    } 

    function optical_lens_product_array($type = 'all') 
    {
        $this->db->select("sp_id , sp_name");
        $this->db->where('publish', "1");  
        $this->db->where('sub_vertical', "OL");  
        $this->db->order_by("sp_name", "asc");
        $data_array = array();
        $query = $this->db->get(TBL_SUB_PRODUCT);
        if ($query->num_rows() > 0) 
        {
            if ($type == 'all') { return $query->result(); } 
            else 
            {
                foreach ($query->result() as $row) 
                {
                    $data_array[$row->sp_id] = $row->sp_name;
                }
            }
        }
        return $data_array;
    }

    function optical_frame_product_array($type = 'all') 
    {
        $this->db->select("sp_id , sp_name");
        $this->db->where('publish', "1");  
        $this->db->where('sub_vertical', "OF");  
        $this->db->order_by("sp_name", "asc");
        $data_array = array();
        $query = $this->db->get(TBL_SUB_PRODUCT);
        if ($query->num_rows() > 0) 
        {
            if ($type == 'all') { return $query->result(); } 
            else 
            {
                foreach ($query->result() as $row) 
                {
                    $data_array[$row->sp_id] = $row->sp_name;
                }
            }
        }
        return $data_array;
    }

    function pharmacy_product_array($type = 'all') 
    {
        $this->db->select("sp_id , sp_name");
        $this->db->where('publish', "1");  
        $this->db->where('sub_vertical', "PY");  
        $this->db->order_by("sp_name", "asc");
        $data_array = array();
        $query = $this->db->get(TBL_SUB_PRODUCT);
        if ($query->num_rows() > 0) 
        {
            if ($type == 'all') { return $query->result(); } 
            else 
            {
                foreach ($query->result() as $row) 
                {
                    $data_array[$row->sp_id] = $row->sp_name;
                }
            }
        }
        return $data_array;
    }

    function exp_head_array($type = 'all') 
    {
        $this->db->select("eh_id , eh_name");
        $this->db->where('publish', "1");  
        $this->db->order_by("eh_name", "asc");
        $data_array = array();
        $query = $this->db->get(TBL_EXP_HEAD);
        if ($query->num_rows() > 0) 
        {
            if ($type == 'all') { return $query->result(); } 
            else 
            {
                foreach ($query->result() as $row) 
                {
                    $data_array[$row->eh_id] = $row->eh_name;
                }
            }
        }
        return $data_array;
    }
















     
    function vertical_array($type = 'all') 
    {
        $this->db->select("v_id , v_name");
        $this->db->where('publish', "1");  
        $this->db->order_by("v_name", "asc");
        $data_array = array();
        $query = $this->db->get(TBL_VERTICAL);
        if ($query->num_rows() > 0) 
        {
            if ($type == 'all') { return $query->result(); } 
            else 
            {
                foreach ($query->result() as $row) 
                {
                    $data_array[$row->v_id] = $row->v_name;
                }
            }
        }
        return $data_array;
    } 

    function personnel_vertical_array($type = 'all') 
    {
        $this->db->select("v_id , v_name");
        $this->db->or_where("v_id", "3");
        $this->db->or_where("v_id", "4");
        $this->db->where('publish', "1");  
        $this->db->order_by("v_name", "asc");
        $data_array = array();
        $query = $this->db->get(TBL_VERTICAL);
        if ($query->num_rows() > 0) 
        {
            if ($type == 'all') { return $query->result(); } 
            else 
            {
                foreach ($query->result() as $row) 
                {
                    $data_array[$row->v_id] = $row->v_name;
                }
            }
        }
        return $data_array;
    }

    function pa_product_array($type = 'all')
    {
        $this->db->select("p_id, p_name");
        $this->db->where('publish', "1");  
        $this->db->where('v_id', "3");  
        $this->db->order_by("p_name", "asc");
        $data_array = array();
        $query = $this->db->get(TBL_PRODUCTS);
        if ($query->num_rows() > 0) 
        {
            if ($type == 'all') { return $query->result(); } 
            else 
            {
                foreach ($query->result() as $row) 
                {
                    $data_array[$row->p_id] = $row->p_name;
                }
            }
        }
        return $data_array;
    }

    function ol_product_array($type = 'all')
    {
        $this->db->select("p_id, p_name");        
        $this->db->or_where('v_id', "7");  
        $this->db->or_where('v_id', "2");  
        $this->db->where('status', "1");  
        $this->db->where('publish', "1");  
        $this->db->order_by("p_name", "asc");
        $data_array = array();
        $query = $this->db->get(TBL_PRODUCTS);
        if ($query->num_rows() > 0) 
        {
            if ($type == 'all') { return $query->result(); } 
            else 
            {
                foreach ($query->result() as $row) 
                {
                    $data_array[$row->p_id] = $row->p_name;
                }
            }
        }
        return $data_array;
    } 

    function cg_product_array($type = 'all')
    {
        $this->db->select("p_id, p_name");
        $this->db->where('publish', "1");  
        $this->db->where('v_id', "4");  
        $this->db->order_by("p_name", "asc");
        $data_array = array();
        $query = $this->db->get(TBL_PRODUCTS);
        if ($query->num_rows() > 0) 
        {
            if ($type == 'all') { return $query->result(); } 
            else 
            {
                foreach ($query->result() as $row) 
                {
                    $data_array[$row->p_id] = $row->p_name;
                }
            }
        }
        return $data_array;
    } 

    function ph_product_array($type = 'all')
    {
        $this->db->select("p_id, p_name");
        $this->db->or_where('v_id', "5");  
        $this->db->or_where('v_id', "8");  
        $this->db->where('publish', "1");  
        // $this->db->where('v_id', "8");  
        $this->db->order_by("p_name", "asc");
        $data_array = array();
        $query = $this->db->get(TBL_PRODUCTS);
        if ($query->num_rows() > 0) 
        {
            if ($type == 'all') { return $query->result(); } 
            else 
            {
                foreach ($query->result() as $row) 
                {
                    $data_array[$row->p_id] = $row->p_name;
                }
            }
        }
        return $data_array;
    } 

    function agri_product_array($type = 'all')
    {
        $this->db->select("p_id, p_name");
        $this->db->where('v_id', "15");  
        $this->db->or_where('v_id', "16");  
        $this->db->or_where('v_id', "17");  
        $this->db->or_where('v_id', "18");  
        $this->db->order_by("p_name", "asc");
        $data_array = array();
        $query = $this->db->get(TBL_PRODUCTS);
        if ($query->num_rows() > 0) 
        {
            if ($type == 'all') { return $query->result(); } 
            else 
            {
                foreach ($query->result() as $row) 
                {
                    $data_array[$row->p_id] = $row->p_name;
                }
            }
        }
        return $data_array;
    }

    function location_array($type = 'all')
    {
        $this->db->select("p_id, p_name");
        $this->db->where('publish', "1");  
        $this->db->where('v_id', "11");  
        $this->db->order_by("p_name", "asc");
        $data_array = array();
        $query = $this->db->get(TBL_PRODUCTS);
        if ($query->num_rows() > 0) 
        {
            if ($type == 'all') { return $query->result(); } 
            else 
            {
                foreach ($query->result() as $row) 
                {
                    $data_array[$row->p_id] = $row->p_name;
                }
            }
        }
        return $data_array;
    }

    function space_array($type = 'all')
    {
        $this->db->select("p_id, p_name");
        $this->db->where('publish', "1");  
        $this->db->where('v_id', "12");  
        $this->db->or_where('v_id', "13");  
        $this->db->or_where('v_id', "14");  
        $this->db->order_by("p_name", "asc");
        $data_array = array();
        $query = $this->db->get(TBL_PRODUCTS);
        if ($query->num_rows() > 0) 
        {
            if ($type == 'all') { return $query->result(); } 
            else 
            {
                foreach ($query->result() as $row) 
                {
                    $data_array[$row->p_id] = $row->p_name;
                }
            }
        }
        return $data_array;
    }

    function blood_array($type = 'all')
    {
        $this->db->select("p_id, p_name");
        $this->db->where('publish', "1");  
        $this->db->where('v_id', "1");   
        $this->db->order_by("p_name", "asc");
        $data_array = array();
        $query = $this->db->get(TBL_PRODUCTS);
        if ($query->num_rows() > 0) 
        {
            if ($type == 'all') { return $query->result(); } 
            else 
            {
                foreach ($query->result() as $row) 
                {
                    $data_array[$row->p_id] = $row->p_name;
                }
            }
        }
        return $data_array;
    }

    function new_doctor_array($type = 'all') 
    {
        $this->db->select("s_id , s_name");
        $this->db->where('s_type', "Doctor"); 
        $this->db->order_by("s_name", "asc");
        $data_array = array();
        $query = $this->db->get(TBL_STAKEHOLDER);
        if ($query->num_rows() > 0) 
        {
            if ($type == 'all') { return $query->result(); } 
            else 
            {
                foreach ($query->result() as $row) 
                {
                    $data_array[$row->s_id] = $row->s_name;
                }
            }
        }
        return $data_array;
    }

    function pa_in_patient($type = 'all') 
    {
        $this->db->select("pa_id , pa_s_id, pa_in_time, pa_date");
        $this->db->where('publish', "1");  
        $this->db->where('pa_in_time !=', NULL);  
        $this->db->where('pa_out_time', NULL);  
        $this->db->order_by("pa_id", "desc");
        $data_array = array();
        $query = $this->db->get(TBL_PA);
        if ($query->num_rows() > 0) 
        {
            if ($type == 'all') { return $query->result(); } 
            else 
            {
                foreach ($query->result() as $row) 
                { 
                    $pa_date = date("d-m-Y", strtotime($row->pa_date));
                    $s_name = $this->db->query("SELECT s_id, s_name from ". TBL_STAKEHOLDER ." where s_id='$row->pa_s_id'")->row()->s_name;  
                    $data_array[$row->pa_id] = $s_name." [".$pa_date."]";
                }
            }
        }
        return $data_array;
    } 

}    
  