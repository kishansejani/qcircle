
<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Feedback extends CI_Controller
{ 	 
	public function __construct() 
	{
		parent::__construct();
		if($this->session->userdata('validated') != true) {
			redirect('login');
		}
		$this->load->helper('url');
		$this->load->model('Feedback_model', 'feedback');
	}	

	public function index()
	{
		$data["extra_js"] = array("feedback");
		$data['controller'] = base_url('feedback');
		$data['page_title'] = "Feedback - Q Circle";
		$data['heading'] = "Feedback";
		$data['main_content'] = 'Masters/feedback';
		$this->load->view('main_content', $data); 
	}	
	
public function ajax_list()
{
    $start = $_POST['start'] ?? 0;
    $length = $_POST['length'] ?? 10;
    $search_value = $_POST['search']['value'] ?? '';

    // Helper function to standardize feedback display
    function formatFeedback($value) {
        return (is_null($value) || $value === '' || $value == 0) ? '-' : $value;
    }

    // Get both sets of feedback
    $list_patient = $this->feedback->get_grouped_feedback_list(0, 1000, '');
    $list_agri = $this->feedback->get_grouped_feedback_list_agri(0, 1000, '');

    // Map patient data by date
    $patient_map = [];
    foreach ($list_patient as $row) {
        $date_key = date('d-m-Y', strtotime($row->pa_date));
        $patient_map[$date_key] = $row;
    }

    // Use agri_order dates as base
    $data = [];
    $processed_dates = [];

    foreach ($list_agri as $agri_row) {
        $date_key = date('d-m-Y', strtotime($agri_row->add_date));
        $processed_dates[] = $date_key;

        $p_row = $patient_map[$date_key] ?? null;
      $data[] = array(
    $date_key,
	  $p_row ? formatFeedback($p_row->count_pa_feedback) : '-',    
     $p_row ? formatFeedback($p_row->total_pa_feedback)/($p_row->count_pa_feedback) : '-', 
	 
	 
     $p_row ? formatFeedback($p_row->count_pod_feedback) : '-',
    $p_row ? formatFeedback($p_row->total_pod_feedback)/($p_row->count_pod_feedback)  : '-',    
	
	
	  formatFeedback($agri_row->count_o_p_feedback),
    formatFeedback($agri_row->total_o_p_feedback)/($agri_row->count_o_p_feedback), 
	 $date_key = date('d-m-Y', strtotime($agri_row->add_date)),
	  $date_key = date('d-m-Y', strtotime($agri_row->add_date)),
	   $date_key = date('d-m-Y', strtotime($agri_row->add_date)),

	                      
  
);

    }

    // Add patient rows that were not in agri_order
    foreach ($patient_map as $date_key => $p_row) {
        if (!in_array($date_key, $processed_dates)) {
           $data[] = array(
    $date_key,
	  formatFeedback($p_row->count_pa_feedback),
    formatFeedback($p_row->total_pa_feedback)/($p_row->count_pa_feedback),
  
	 formatFeedback($p_row->count_pod_feedback),
    formatFeedback($p_row->total_pod_feedback)/($p_row->count_pod_feedback),
   
	
    '-',        
    '-',
	  $date_key = date('d-m-Y', strtotime($agri_row->add_date)),
	   $date_key = date('d-m-Y', strtotime($agri_row->add_date)),
	     $date_key = date('d-m-Y', strtotime($agri_row->add_date)),
	
);

        }
    }

    $recordsTotal = count($data);
    $recordsFiltered = $recordsTotal;

    $output = array(
        "draw" => $_POST['draw'] ?? 1,
        "recordsTotal" => $recordsTotal,
        "recordsFiltered" => $recordsFiltered,
        "data" => $data,
    );

    echo json_encode($output);
}



	public function ajax_add()
	{
		$date = DateTime::createFromFormat('d M, Y', $this->input->post('date'))->format('Y-m-d');
		$data = array(
			'pa_date' => $date,
			'f_a_hospital' => $this->input->post('f_a_hospital'),
			'a_f_a_hospital' => $this->input->post('a_f_a_hospital'),
			'f_a_optical' => $this->input->post('f_a_optical'),
			'a_f_a_optical' => $this->input->post('a_f_a_optical'),
			'f_a_pulses' => $this->input->post('f_a_pulses'),
			'a_f_a_pulses' => $this->input->post('a_f_a_pulses'),
			'f_a_milk' => $this->input->post('f_a_milk'),
			'a_f_a_milk' => $this->input->post('a_f_a_milk'),
			'a_qcircle' => $this->input->post('a_qcircle')
		);

		$this->feedback->save($data);
		echo json_encode(array("status" => TRUE));
	}

public function get_latest_feedback()
{
    $this->load->model('Feedback_model');
    $feedback = $this->Feedback_model->get_latest_feedback();

    if ($feedback) {
        echo json_encode($feedback);
    } else {
        echo json_encode([]);
    }
}
public function get_order_feedback()
{
    $this->load->model('Feedback_model');
    $feedbacks = $this->Feedback_model->get_order_feedback();

    if ($feedback) {
        echo json_encode($feedback);
    } else {
        echo json_encode([]);
    }
}

}