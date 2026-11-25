<?php
if (!defined('BASEPATH')) exit('No direct script access allowed');

class Common extends CI_Model 
{

    public function __construct()
    {
        parent::__construct();
        $this->load->database(); 
    }

    function bank_array($type = 'all') 
    {
        $this->db->select("id, bank_name");
        $this->db->where('publish', "1");
        $this->db->order_by("bank_name", "asc");
        $data_array = array();
        $query = $this->db->get(TBL_BANK);
        if ($query->num_rows() > 0) 
        {
            if ($type == 'all') { return $query->result(); } 
            else 
            {
                foreach ($query->result() as $row) 
                {
                    $data_array[$row->id] = $row->bank_name;
                }
            }
        }
        return $data_array;
    } 

    // function company_array($type = 'all') 
    // {
    //     $this->db->select("c_id, c_name");
    //     $this->db->where('publish', "1");
    //     $this->db->order_by("c_name", "asc");
    //     $data_array = array();
    //     $query = $this->db->get(TBL_COMPANY);
    //     if ($query->num_rows() > 0) 
    //     {
    //         if ($type == 'all') { return $query->result(); } 
    //         else 
    //         {
    //             foreach ($query->result() as $row) 
    //             {
    //                 $data_array[$row->c_id] = $row->c_name;
    //             }
    //         }
    //     }
    //     return $data_array;
    // }

    function stakeholder_array($type = 'all') 
    {
        $this->db->select("s_id, s_name");
        $this->db->where('publish', "1");
        $this->db->where('s_type !=', "Admin");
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

    function product_array($type = 'all')
    {
        $this->db->select("p_id, pname");
        $this->db->where('publish', "1"); 
        $this->db->order_by("pname", "asc");
        $data_array = array();
        $query = $this->db->get(TBL_PRODUCT);
        if ($query->num_rows() > 0) 
        {
            if ($type == 'all') { return $query->result(); } 
            else 
            {
                foreach ($query->result() as $row) 
                {
                    $data_array[$row->p_id] = $row->pname;
                }
            }
        }
        return $data_array;
    }

    function agri_product_array($type = 'all')
    {
        $this->db->select("p_id, p_name");
        $this->db->where('publish', "1"); 
        $this->db->order_by("p_name", "asc");
        $data_array = array();
        $query = $this->db->get(TBL_AGRI_PRODUCT);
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
        $this->db->select("l_id, l_name");
        $this->db->where('publish', "1"); 
        $this->db->order_by("l_name", "asc");
        $data_array = array();
        $query = $this->db->get(TBL_T_LOCATION);
        if ($query->num_rows() > 0) 
        {
            if ($type == 'all') { return $query->result(); } 
            else 
            {
                foreach ($query->result() as $row) 
                {
                    $data_array[$row->l_id] = $row->l_name;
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

    function pro_cat_array($type = 'all') 
    {
        $this->db->select("c_id, c_name");
        $this->db->where('publish', "1");
        $this->db->order_by("c_name", "asc");
        $data_array = array();
        $query = $this->db->get(TBL_PRO_CAT);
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

    function sub_category_array($params = array())
    {
        $this->db->select('s.s_id, s.s_c_id, s.s_name');
        $this->db->order_by("s.s_name", "asc"); 
        if(array_key_exists("conditions",$params))
        {
            foreach ($params['conditions'] as $key => $value) 
            {
                if(strpos($key,'.') !== false){ $this->db->where($key,$value); }
                else { $this->db->where('s.'.$key,$value); }
            }
        }
        $query = $this->db->get(TBL_PRO_SUB_CAT . ' s');
        $result = ($query->num_rows() > 0)?$query->result_array():FALSE;
        return $result;
    }

    function pro_type_array($type = 'all') 
    {
        $this->db->select("pt_id, pt_name");
        $this->db->where('publish', "1");
        $this->db->order_by("pt_name", "asc");
        $data_array = array();
        $query = $this->db->get(TBL_PRO_TYPE);
        if ($query->num_rows() > 0) 
        {
            if ($type == 'all') { return $query->result(); } 
            else 
            {
                foreach ($query->result() as $row) 
                {
                    $data_array[$row->pt_id] = $row->pt_name;
                }
            }
        }
        return $data_array;
    }
}
