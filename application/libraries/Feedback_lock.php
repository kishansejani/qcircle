<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Feedback_lock
{
    public function __construct()
    {
        if(is_cli()) return;
        $CI =& get_instance();
        if(!isset($CI->session) || $CI->session->userdata('validated') != TRUE || is_admin_user()) return;
        $class = $CI->router->fetch_class();
        if(in_array(strtolower($class), array('login', 'pending_feedback'), TRUE)) return;
        $due = pending_feedback($CI->session->userdata('user_id'));
        if(!$due) return;
        foreach(array_keys($due) as $open)
        {
            if(strtolower($open) === strtolower($class)) return;
        }
        if($CI->input->is_ajax_request())
        {
            deny_json('Please give your pending feedback first.');
        }
        redirect('pending-feedback');
    }
}
