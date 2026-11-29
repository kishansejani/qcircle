<?php defined('BASEPATH') OR exit('No direct script access allowed');

// Lock (client answer, Feedback): list of the modules where the logged-in user still has to give a feedback.
class Pending_Feedback extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        if($this->session->userdata('validated') != true)
        {
            redirect('login');
        }
    }

    public function index()
    {
        $data['due'] = is_admin_user() ? array() : pending_feedback($this->session->userdata('user_id'));
        if(!$data['due'])
        {
            redirect('welcome');
        }
        $data['page_title'] = "Pending Feedback - Q Circle";
        $data['heading'] = "Pending Feedback";
        $data['main_content'] = 'Masters/pending-feedback';
        $this->load->view('main_content', $data);
    }
}
