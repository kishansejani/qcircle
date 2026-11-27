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

if ( ! function_exists('all_designations'))
{
    // Every Designation the Administrator can give (sign-up choices + roles named in the sheet).
    function all_designations()
    {
        return designation_options() + array('Producer' => 'Producer', 'Lens' => 'Lens', 'Fitter' => 'Fitter', 'Mail' => 'Mail', 'Logistic' => 'Logistic');
    }
}
