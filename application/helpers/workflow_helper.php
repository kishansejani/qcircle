<?php defined('BASEPATH') OR exit('No direct script access allowed');

defined('TBL_WF_SHIPMENT') OR define('TBL_WF_SHIPMENT', 'wf_shipment');
defined('TBL_WF_TASK') OR define('TBL_WF_TASK', 'wf_task');
defined('TBL_WF_FILE') OR define('TBL_WF_FILE', 'wf_task_file');
defined('TBL_WF_LOG') OR define('TBL_WF_LOG', 'wf_log');
defined('TBL_WF_ALERT') OR define('TBL_WF_ALERT', 'wf_alert');

if ( ! function_exists('wf_can_use'))
{
    function wf_can_use()
    {
        $CI =& get_instance();
        if ((int) $CI->session->userdata('user_id') <= 0) return FALSE;
        return is_admin_user() || $CI->session->userdata('u_type') === 'Personnel';
    }
}

if ( ! function_exists('wf_modules'))
{
    function wf_modules()
    {
        $CI =& get_instance();
        $CI->config->load('workflow_steps', FALSE, TRUE);
        return $CI->config->item('wf_modules');
    }
}

if ( ! function_exists('wf_module'))
{
    function wf_module($code)
    {
        $all = wf_modules();
        return isset($all[$code]) ? $all[$code] : NULL;
    }
}

if ( ! function_exists('wf_units'))
{
    function wf_units()
    {
        $CI =& get_instance();
        $CI->config->load('workflow_steps', FALSE, TRUE);
        return $CI->config->item('wf_units');
    }
}

if ( ! function_exists('wf_badge'))
{
    function wf_badge($status)
    {
        $cls = strtolower(str_replace(' ', '-', (string) $status));
        $mark = $status === 'Completed' ? '&#10003; ' : '';
        return '<span class="wf-st wf-st-' . $cls . '">' . $mark . html_escape($status) . '</span>';
    }
}

if ( ! function_exists('wf_dt'))
{
    function wf_dt($value, $time = TRUE)
    {
        if ($value === NULL || $value === '' || strpos((string) $value, '0000') === 0) return '';
        return date($time ? 'd-m-Y h:i A' : 'd-m-Y', strtotime($value));
    }
}

if ( ! function_exists('wf_person_code'))
{
    function wf_person_code($name)
    {
        $map = array(
            'alind'  => '0018',
            'dhaval' => '0019',
            'sanket' => '0020',
        );
        $parts = preg_split('/\s*[,\/&]\s*|\s+and\s+/i', trim((string) $name), -1, PREG_SPLIT_NO_EMPTY);
        $codes = array();
        foreach ($parts as $part)
        {
            $key = strtolower(trim($part));
            if (isset($map[$key]))
            {
                $codes[] = $map[$key];
            }
        }
        return implode(', ', $codes);
    }
}
