<?php defined('BASEPATH') OR exit('No direct script access allowed');


if ( ! function_exists('current_user_code'))
{
    function current_user_code()
    {
        static $code = NULL;
        if ($code !== NULL) return $code;

        $CI =& get_instance();
        $user_id = (int) $CI->session->userdata('user_id');
        $code = '';
        if ($user_id > 0)
        {
            $row = $CI->db->query('SELECT s_code FROM ' . TBL_STAKEHOLDER . ' WHERE s_id = ?', array($user_id))->row();
            if ($row) $code = (string) $row->s_code;
        }
        return $code;
    }
}

if ( ! function_exists('is_admin_user'))
{
    function is_admin_user()
    {
        $CI =& get_instance();
        return $CI->session->userdata('u_type') === 'Admin';
    }
}

if ( ! function_exists('can_view_business_i'))
{
    function can_view_business_i()
    {
        return is_admin_user() || current_user_code() === Q1_BUSINESS_VIEWER;
    }
}

if ( ! function_exists('can_view_business_ii'))
{
    function can_view_business_ii()
    {
        return is_admin_user() || current_user_code() === Q1_BUSINESS_VIEWER;
    }
}

if ( ! function_exists('can_edit_business_ii'))
{
    function can_edit_business_ii()
    {
        return is_admin_user();
    }
}

if ( ! function_exists('business_i_sql'))
{
    function business_i_sql($s_id_column)
    {
        return "(CASE WHEN EXISTS (SELECT 1 FROM " . TBL_COUNSELLING . " cg"
            . " JOIN " . TBL_PA . " pa ON pa.pa_id = cg.pa_id"
            . " JOIN " . TBL_PRODUCTS . " p ON p.p_id = cg.cg_qp_id"
            . " JOIN " . TBL_VERTICAL . " v ON v.v_id = p.v_id"
            . " WHERE pa.pa_s_id = " . $s_id_column
            . " AND cg.cg_accept = 'Yes' AND cg.publish = '1' AND v.v_name = 'Eye Surgery')"
            . " THEN 'Yes' ELSE 'No' END)";
    }
}

if ( ! function_exists('business_i_value'))
{
    function business_i_value($s_id)
    {
        $CI =& get_instance();
        return $CI->db->query("SELECT " . business_i_sql((int) $s_id) . " AS business1")->row()->business1;
    }
}

if ( ! function_exists('stakeholder_business_rows'))
{
    function stakeholder_business_rows($info)
    {
        $cells = array();
        if (can_view_business_i())
        {
            $cells[] = '<th>Business I</th><td>:</td><td>' . html_escape(business_i_value($info->s_id)) . '</td>';
        }
        if (can_view_business_ii())
        {
            $cells[] = '<th>Business II</th><td>:</td><td>' . html_escape($info->s_business2) . '</td>';
        }
        if (empty($cells)) return '';
        if (count($cells) == 1) $cells[] = '<th></th><td></td><td></td>';
        return '<tr>' . implode('', $cells) . '</tr>';
    }
}

if ( ! function_exists('designation_options'))
{
    function designation_options()
    {
        return array('Personnel' => 'Personnel', 'Customer' => 'Customer', 'Supplier' => 'Supplier', 'Doctor' => 'Doctor');
    }
}

if ( ! function_exists('can_change_designation'))
{
    function can_change_designation($current_type)
    {
        return $current_type !== 'Admin';
    }
}

if ( ! function_exists('is_supplier_type'))
{
    function is_supplier_type($s_type)
    {
        return $s_type === 'Supplier';
    }
}

if ( ! function_exists('is_credit_team'))
{
    function is_credit_team()
    {
        return in_array(current_user_code(), explode(',', Q2_CREDIT_TEAM), TRUE);
    }
}

if ( ! function_exists('can_see_all_credits'))
{
    function can_see_all_credits()
    {
        return is_admin_user() || is_credit_team();
    }
}

if ( ! function_exists('can_edit_credit'))
{
    function can_edit_credit($credit)
    {
        if ( ! $credit) return FALSE;
        if (is_admin_user()) return TRUE;
        $CI =& get_instance();
        return (int) $credit->add_uid === (int) $CI->session->userdata('user_id') && $credit->verified !== 'Yes';
    }
}

if ( ! function_exists('is_personnel_or_doctor'))
{
    function is_personnel_or_doctor()
    {
        $CI =& get_instance();
        return in_array($CI->session->userdata('u_type'), array('Personnel', 'Doctor'), TRUE);
    }
}

if ( ! function_exists('can_access_leave'))
{
    function can_access_leave()
    {
        return is_admin_user() || is_personnel_or_doctor();
    }
}

if ( ! function_exists('is_upcoming_leave'))
{
    function is_upcoming_leave($leave)
    {
        date_default_timezone_set('Asia/Calcutta');
        return $leave && strtotime($leave->l_dt) > strtotime(date('Y-m-d'));
    }
}

if ( ! function_exists('can_change_own_leave'))
{
    function can_change_own_leave($leave)
    {
        $CI =& get_instance();
        return $leave && is_personnel_or_doctor()
            && (int) $leave->l_s_id === (int) $CI->session->userdata('user_id')
            && is_upcoming_leave($leave);
    }
}

if ( ! function_exists('rule_allows'))
{
    function rule_allows($rule)
    {
        $CI =& get_instance();
        if ((int) $CI->session->userdata('user_id') <= 0) return FALSE;
        foreach (preg_split('/\s+-\s+/', trim((string) $rule)) as $part)
        {
            $part = trim($part);
            if ($part === 'All' || $part === 'User') return TRUE;
            if ($part === 'Administrator') { if (is_admin_user()) return TRUE; continue; }
            if ($part === 'Application' || $part === '') continue;
            if (ctype_digit($part)) { if (current_user_code() === sprintf('%04d', (int) $part)) return TRUE; continue; }
            if ($CI->session->userdata('u_type') === $part) return TRUE;
        }
        return FALSE;
    }
}

if ( ! function_exists('rule_can_view'))
{
    function rule_can_view($rule)
    {
        return is_admin_user() || rule_allows($rule);
    }
}

if ( ! function_exists('rule_can_change'))
{
    function rule_can_change($rule)
    {
        return rule_allows($rule);
    }
}

if ( ! function_exists('deny_json'))
{
    function deny_json($message = 'You are not allowed to do this.')
    {
        $CI =& get_instance();
        $CI->output->set_status_header(403);
        header('Content-Type: application/json');
        echo json_encode(array('status' => 'not', 'heading' => 'Not allowed', 'message' => $message));
        exit;
    }
}

if ( ! function_exists('credit_balance'))
{
    function credit_balance($s_id)
    {
        $CI =& get_instance();
        $credit = $CI->db->query('SELECT COALESCE(SUM(cm_amount), 0) AS t FROM ' . TBL_CREDIT . ' WHERE add_uid = ?', array((int) $s_id))->row()->t;
        $debit = $CI->db->query('SELECT COALESCE(SUM(im_pa_amount), 0) AS t FROM ' . TBL_INCOME . ' WHERE add_uid = ?', array((int) $s_id))->row()->t;
        return round((float) $credit - (float) $debit, 2);
    }
}

if ( ! function_exists('inventory_available'))
{
    function inventory_available($p_id)
    {
        $CI =& get_instance();
        $in = $CI->db->query('SELECT COALESCE(SUM(em1_qty), 0) AS t FROM ' . TBL_EXPENSE_1 . ' WHERE em1_sp_id = ?', array((int) $p_id))->row()->t;
        $out = $CI->db->query('SELECT COALESCE(SUM(im_pa_qty), 0) AS t FROM ' . TBL_INCOME . ' WHERE im_p_id = ?', array((int) $p_id))->row()->t;
        return (float) $in - (float) $out;
    }
}

if ( ! function_exists('require_fields'))
{
    function require_fields($fields, $heading = 'Not Saved')
    {
        $CI =& get_instance();
        $missing = array();
        foreach($fields as $name => $label)
        {
            $v = $CI->input->post($name);
            if($v === NULL || trim((string) $v) === '') $missing[] = $label;
        }
        if($missing)
        {
            echo json_encode(array('status' => 'not', 'heading' => $heading, 'message' => 'Please fill all fields: ' . implode(', ', $missing) . '.'));
            exit;
        }
    }
}

if ( ! function_exists('pending_feedback'))
{
    function pending_feedback($s_id)
    {
        $CI =& get_instance();
        $s_id = (int) $s_id;
        $empty = function ($col) { return "($col IS NULL OR $col = '')"; };
        $pa = TBL_PA;
        $checks = array(
            'Patient_Appointment' => array('Patient Appointment', 'patient-appointment',
                "SELECT COUNT(*) AS n FROM $pa WHERE pa_s_id = ? AND pa_out_time IS NOT NULL AND " . $empty('pa_feedback')),
            'Optical_Delivery' => array('Optical Delivery', 'optical-delivery',
                "SELECT COUNT(*) AS n FROM $pa WHERE pa_s_id = ? AND p_od_delivery2 = 'Yes' AND " . $empty('p_od_feedback')),
            'Pharmacy' => array('Pharmacy', 'pharmacy',
                "SELECT COUNT(*) AS n FROM $pa WHERE pa_s_id = ? AND p_ph_delivery2 = 'Yes' AND " . $empty('p_ph_feedback')),
            'Blood_Test' => array('Blood Collection', 'blood-test',
                "SELECT COUNT(*) AS n FROM " . TBL_BLOOD_TEST . " b JOIN $pa p ON p.pa_id = b.pa_id WHERE p.pa_s_id = ? AND b.bt_accept = 'Yes' AND b.bt_report IS NOT NULL AND b.bt_report <> '' AND " . $empty('b.bt_feedback')),
            'Surgery' => array('Surgery', 'surgery',
                "SELECT COUNT(*) AS n FROM " . TBL_COUNSELLING . " c JOIN $pa p ON p.pa_id = c.pa_id WHERE p.pa_s_id = ? AND c.sy_verification = 'Yes' AND " . $empty('c.sy_feedback')),
            'Preference' => array('Preference', 'preference',
                "SELECT COUNT(*) AS n FROM " . TBL_TRAVEL . " WHERE add_uid = ? AND t_accept = 'Yes' AND t_date_2 IS NOT NULL AND t_date_2 > '1000-01-01' AND t_date_2 < CURDATE() AND " . $empty('t_feedback')),
            'Amount' => array('Profit', 'amount',
                "SELECT COUNT(*) AS n FROM " . TBL_SPACE . " WHERE add_uid = ? AND publish = '1' AND s_date_2 IS NOT NULL AND s_date_2 > '1000-01-01' AND s_date_2 < CURDATE() AND " . $empty('s_feedback')),
            'Order_Master' => array('Order', 'order-master',
                "SELECT COUNT(*) AS n FROM " . TBL_AGRI_ORDER . " WHERE add_uid = ? AND publish = '1' AND o_p_delivered = 'Yes' AND " . $empty('o_p_feedback')),
        );
        $due = array();
        foreach($checks as $class => $c)
        {
            $n = (int) $CI->db->query($c[2], array($s_id))->row()->n;
            if($n > 0) $due[$class] = array('label' => $c[0], 'url' => $c[1], 'count' => $n);
        }
        return $due;
    }
}
