<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Order_Two extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        if ($this->session->userdata('validated') != true)
        {
            redirect('login');
        }
        $this->load->helper('url');
        $this->load->model('Order_Two_Model', 'category');
    }

    public function index()
    {
        $data['extra_js'] = array('order-two');
        $data['controller'] = base_url('order-ii');
        $data['page_title'] = 'Order II - Q Circle';
        $data['heading'] = 'Order II';
        $data['button_title'] = 'Add New';
        $data['agri_product_array'] = $this->Common->agri_product_array(1, 'array');
        $this->load->model('Login_model');
        $data['country_array'] = $this->Login_model->country_array(1, 'array');
        $data['can_view_feedback'] = rule_can_view('Administrator');
        $data['main_content'] = 'Masters/order-two';
        $this->load->view('main_content', $data);
    }

    private function can_manage_row($row)
    {
        if (!$row) return FALSE;
        if (is_admin_user()) return rule_can_change('All');
        return rule_can_change('All') && (int) $row->add_uid === (int) $this->session->userdata('user_id');
    }

    private function collect_payload()
    {
        $country_id = (int) $this->input->post('ao_country_id');
        $state_id = (int) $this->input->post('ao_state_id');
        $city_id = (int) $this->input->post('ao_city_id');
        $lease = trim((string) $this->input->post('ao_lease'));
        $quadrant = trim((string) $this->input->post('ao_quadrant'));

        $w_prod = (int) $this->input->post('ao_winter_product_id');
        $w_inc = trim((string) $this->input->post('ao_winter_income'));
        $s_prod = (int) $this->input->post('ao_summer_product_id');
        $s_inc = trim((string) $this->input->post('ao_summer_income'));
        $m_prod = (int) $this->input->post('ao_monsoon_product_id');
        $m_inc = trim((string) $this->input->post('ao_monsoon_income'));
        $feedback = trim((string) $this->input->post('ao_feedback'));

        if ($country_id <= 0 || $state_id <= 0 || $city_id <= 0)
        {
            deny_json('Please select Country, State, and City.');
        }

        return array(
            'ao_country_id'         => $country_id,
            'ao_state_id'           => $state_id,
            'ao_city_id'            => $city_id,
            'ao_lease'              => $lease,
            'ao_quadrant'           => $quadrant,
            'ao_winter_product_id'  => $w_prod > 0 ? $w_prod : NULL,
            'ao_winter_income'      => is_numeric($w_inc) ? round((float) $w_inc, 2) : 0.00,
            'ao_summer_product_id'  => $s_prod > 0 ? $s_prod : NULL,
            'ao_summer_income'      => is_numeric($s_inc) ? round((float) $s_inc, 2) : 0.00,
            'ao_monsoon_product_id' => $m_prod > 0 ? $m_prod : NULL,
            'ao_monsoon_income'     => is_numeric($m_inc) ? round((float) $m_inc, 2) : 0.00,
            'ao_feedback'           => $feedback,
        );
    }

    private function format_season($prod_name, $income)
    {
        $parts = array();
        if (!empty($prod_name)) $parts[] = html_escape($prod_name);
        if ((float) $income > 0) $parts[] = number_format((float) $income, 2);
        return !empty($parts) ? implode(' - ', $parts) : '-';
    }

    public function ajax_list()
    {
        $list = $this->category->get_datatables();
        $data = array();
        $show_feedback = rule_can_view('Administrator');

        foreach ($list as $item)
        {
            $row = array();
            $row[] = $item->add_date ? date('d-m-Y', strtotime($item->add_date)) : '-';

            $loc_parts = array_filter(array($item->city_name, $item->state_name, $item->country_name));
            $row[] = !empty($loc_parts) ? html_escape(implode(', ', $loc_parts)) : '-';

            $row[] = $item->ao_lease !== '' && $item->ao_lease !== NULL ? html_escape($item->ao_lease) : '-';
            $row[] = $item->ao_quadrant !== '' && $item->ao_quadrant !== NULL ? html_escape($item->ao_quadrant) : '-';
            $row[] = $this->format_season($item->winter_product, $item->ao_winter_income);
            $row[] = $this->format_season($item->summer_product, $item->ao_summer_income);
            $row[] = $this->format_season($item->monsoon_product, $item->ao_monsoon_income);

            if ($show_feedback)
            {
                $row[] = $item->ao_feedback !== '' && $item->ao_feedback !== NULL ? html_escape($item->ao_feedback) : '-';
            }

            $action = '';
            if ($this->can_manage_row($item))
            {
                $action = '<a href="javascript:void(0);" onclick="edit_data(\'' . (int) $item->ao_id . '\')" class="edit_btn" title="Edit"><i class="bx bx-edit"></i></a> '
                        . '<a class="delete_btn" data-id="' . (int) $item->ao_id . '" title="Delete"><i class="bx bx-trash"></i></a>';
            }
            $row[] = $action;

            $data[] = $row;
        }

        $output = array(
            'draw'            => isset($_POST['draw']) ? (int) $_POST['draw'] : 0,
            'recordsTotal'    => $this->category->count_all(),
            'recordsFiltered' => $this->category->count_filtered(),
            'data'            => $data,
        );
        echo json_encode($output);
    }

    public function ajax_report()
    {
        echo json_encode(array('data' => $this->category->get_location_report()));
    }

    public function ajax_add()
    {
        if (!rule_can_change('All'))
        {
            deny_json('You are not allowed to add.');
        }
        date_default_timezone_set('Asia/Calcutta');
        $data = $this->collect_payload();
        $data['add_uid'] = (int) $this->session->userdata('user_id');
        $data['add_date'] = date('Y-m-d H:i:s');
        $data['publish'] = 1;
        $data['status'] = 1;

        $insert = $this->category->save($data);
        echo json_encode(array(
            'status'  => $insert ? 'ok' : 'not',
            'heading' => $insert ? 'Saved' : 'Error',
            'message' => $insert ? 'Order II entry added successfully.' : 'Could not save entry.',
        ));
    }

    public function ajax_edit($id)
    {
        $row = $this->category->get_by_id($id);
        if (!$this->can_manage_row($row))
        {
            deny_json('You are not allowed to edit this record.');
        }
        echo json_encode($row);
    }

    public function ajax_update()
    {
        date_default_timezone_set('Asia/Calcutta');
        $id = (int) $this->input->post('ao_id');
        $existing = $this->category->get_by_id($id);
        if (!$this->can_manage_row($existing))
        {
            deny_json('You are not allowed to update this record.');
        }
        $data = $this->collect_payload();
        $data['update_uid'] = (int) $this->session->userdata('user_id');
        $data['update_date'] = date('Y-m-d H:i:s');

        $this->category->update(array('ao_id' => $id), $data);
        echo json_encode(array(
            'status'  => 'ok',
            'heading' => 'Updated',
            'message' => 'Order II entry updated successfully.',
        ));
    }

    public function ajax_delete($id)
    {
        $row = $this->category->get_by_id($id);
        if (!$this->can_manage_row($row))
        {
            deny_json('You are not allowed to delete this record.');
        }
        $this->category->delete_by_id($id);
        echo json_encode(array('status' => TRUE));
    }
}
