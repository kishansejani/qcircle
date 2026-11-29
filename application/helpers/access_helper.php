<?php defined('BASEPATH') OR exit('No direct script access allowed');

/*
| Field access rules from the client's "App" sheet.
|
| Q1 - Stakeholder
|   Business I   : worked out by the system from Counselling (Eye Surgery product, accepted), nobody edits, visible to employee Q1_BUSINESS_VIEWER only
|   Business II  : set and edited by the Administrator, visible to the Administrator and Q1_BUSINESS_VIEWER
|   Good Service Tax : edited and shown for Supplier records only
*/

if ( ! function_exists('current_user_code'))
{
    // Identification (s_code) of the logged-in user, e.g. "0006". Looked up once per request.
    function current_user_code()
    {
        static $code = NULL;
        if ($code !== NULL) return $code;

        $CI =& get_instance();
        $user_id = (int) $CI->session->userdata('user_id');
        $code = '';
        if ($user_id > 0)
        {
            // Plain query (not the query builder), so it is safe to call while a model is building its own query.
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
        // The Administrator views everything (user's decision); employee Q1_BUSINESS_VIEWER per the sheet.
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
    // Business I - "Application [Counselling: Lens]": Yes when the stakeholder (as the patient of an appointment)
    // has an accepted Counselling whose product is from the Eye Surgery vertical (lens / surgery package).
    // Worked out from Counselling every time, so it stays correct when a Counselling is added, accepted or deleted.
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
    // Business I / Business II rows of a stakeholder details popup, filtered by who is looking.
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
    // Q1 - Stakeholder: Designation is chosen by the user (sign-up) and can be edited by everyone (Profile).
    // Same choices as the sign-up form. "Admin" is not a choice and an Admin account keeps its designation.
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
    // Good Service Tax applies to Supplier records only.
    function is_supplier_type($s_type)
    {
        return $s_type === 'Supplier';
    }
}

/*
| Q2 - Credit
|   Identification, Name : the user who added the credit (system), nobody edits, everyone sees
|   Product, Amount, Mode : added by the user; the owner edits until the Administrator verifies; Administrator edits any
|   Credit               : added / seen by employees Q2_CREDIT_TEAM only (they see every user's credits)
|   Verification, Delete : Administrator only
*/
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
    // $credit: row of credit_master.
    function can_edit_credit($credit)
    {
        if ( ! $credit) return FALSE;
        if (is_admin_user()) return TRUE;
        $CI =& get_instance();
        return (int) $credit->add_uid === (int) $CI->session->userdata('user_id') && $credit->verified !== 'Yes';
    }
}

/*
| Q4 - Leave
|   Date        : added by the user; Personnel / Doctor edit their own upcoming leave
|   Name        : the user who took the leave (system)
|   Substitute  : added by another user (Coming) on an upcoming leave
|   Delete      : Personnel / Doctor delete their own upcoming leave
|   Warning I-III : set by the Administrator
|   View        : Personnel and Doctor (and the Administrator, who sets the warnings)
*/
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
    // A leave can be changed only before its day (same rule the module already used: leave date after today).
    function is_upcoming_leave($leave)
    {
        date_default_timezone_set('Asia/Calcutta');
        return $leave && strtotime($leave->l_dt) > strtotime(date('Y-m-d'));
    }
}

if ( ! function_exists('can_change_own_leave'))
{
    // Edit Date / Delete: Personnel or Doctor, own leave, still upcoming.
    function can_change_own_leave($leave)
    {
        $CI =& get_instance();
        return $leave && is_personnel_or_doctor()
            && (int) $leave->l_s_id === (int) $CI->session->userdata('user_id')
            && is_upcoming_leave($leave);
    }
}

/*
| Generic rules from the client's "App" sheet (Add / Edit / View rows).
| A rule is the text of one cell, e.g. "All", "User", "Administrator", "Application", "Personnel - Doctor",
| "3 - 5 - 6 - 7", "Doctor - 7", "Producer". Parts are joined with " - "; the user needs to match one part.
|   All, User       : any logged-in user (whose record it is, is decided by the module)
|   Administrator   : the Administrator
|   Application     : nobody, the system fills it
|   a Designation   : users with that Designation (Personnel, Doctor, Supplier, Customer, Producer, Lens, Fitter, Mail, Logistic)
|   a number        : the employee with that Identification (7 = 0007)
| The Administrator can view everything (user's decision); Add / Edit only where the rule allows the Administrator.
*/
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
            if ($CI->session->userdata('u_type') === $part) return TRUE; // a Designation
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
    // Add / Edit permission (no Administrator override).
    function rule_can_change($rule)
    {
        return rule_allows($rule);
    }
}

if ( ! function_exists('deny_json'))
{
    // Stops an AJAX endpoint with 403 and a JSON message the module's JavaScript can show.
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
    // Lock (client answer): Credit balance of a stakeholder, same as the Credit Statement: all Credit - all Income of that user.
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
    // Lock (client answer): available quantity of a product = Inventory I balance (Expense I quantity in - Income quantity out).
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
    // Lock (client answer, Masters): every field of the form is mandatory. $fields = posted name => label.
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
    /*
    | Lock (client answer, Feedback): "Until feedback is rolled, one cannot go ahead" - in the whole app.
    | A feedback is due when the service is finished and the user (the customer of the record) has not rated it yet.
    | Returns the modules with a due feedback: controller class => array(label, url, count).
    */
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
