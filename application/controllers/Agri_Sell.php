<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Agri_Sell extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        if ($this->session->userdata('validated') != true)
        {
            redirect('login');
        }
        $this->load->helper('url');
        $this->load->model('Agri_Sell_Model', 'category');
    }

    public function index()
    {
        $data['extra_js'] = array('agri-sell');
        $data['controller'] = base_url('agri-sell');
        $data['page_title'] = 'Sell - Q Circle';
        $data['heading'] = 'Sell';
        $data['button_title'] = 'Add New';
        $data['agri_product_array'] = $this->Common->agri_product_array(1, 'array');
        $this->load->model('Login_model');
        $data['country_array'] = $this->Login_model->country_array(1, 'array');
        $data['main_content'] = 'Masters/agri-sell';
        $this->load->view('main_content', $data);
    }

    private function can_manage_row($row)
    {
        if (!$row) return FALSE;
        if (is_admin_user()) return TRUE;
        return (int) $row->add_uid === (int) $this->session->userdata('user_id');
    }

    private function upload_media($field_name, $allowed_types, &$error_msg)
    {
        if (empty($_FILES[$field_name]['name']))
        {
            return NULL;
        }
        $dir = FCPATH . DOC_PATH . '/';
        if (!is_dir($dir))
        {
            @mkdir($dir, 0775, TRUE);
        }
        $config = array(
            'upload_path'   => $dir,
            'allowed_types' => $allowed_types,
            'max_size'      => 0,
            'encrypt_name'  => TRUE,
        );
        $this->load->library('upload');
        $this->upload->initialize($config);
        if (!$this->upload->do_upload($field_name))
        {
            $error_msg = strip_tags($this->upload->display_errors('', ' '));
            return FALSE;
        }
        $info = $this->upload->data();
        return $info['file_name'];
    }

    private function collect_payload($existing = NULL)
    {
        $product_id = (int) $this->input->post('as_product_id');
        $qty = trim((string) $this->input->post('as_qty'));
        $spec_payload = array(
            'moisture'     => trim((string) $this->input->post('as_spec_moisture')),
            'decoloration' => trim((string) $this->input->post('as_spec_decoloration')),
            'broken'       => trim((string) $this->input->post('as_spec_broken')),
            'impurity'     => trim((string) $this->input->post('as_spec_impurity')),
            'size'         => trim((string) $this->input->post('as_spec_size')),
        );
        $has_spec = implode('', $spec_payload) !== '';
        $spec = $has_spec ? json_encode($spec_payload) : trim((string) $this->input->post('as_specification'));
        $rate = trim((string) $this->input->post('as_rate'));
        $country_id = (int) $this->input->post('as_country_id');
        $state_id = (int) $this->input->post('as_state_id');
        $city_id = (int) $this->input->post('as_city_id');

        $products = $this->Common->agri_product_array(1, 'array');
        if (!isset($products[$product_id]))
        {
            deny_json('Please select a valid Product.');
        }
        if ($qty === '')
        {
            deny_json('Quantity is required.');
        }
        if ($rate === '' || !is_numeric($rate) || (float) $rate < 25 || (float) $rate > 300)
        {
            deny_json('Please select a valid Rate (25 to 300).');
        }
        if ($country_id <= 0 || $state_id <= 0 || $city_id <= 0)
        {
            deny_json('Please select Country, State, and City.');
        }

        $err = '';
        $report_pdf = $this->upload_media('as_report', 'pdf', $err);
        if ($report_pdf === FALSE) deny_json('Report PDF: ' . $err);

        $img1 = $this->upload_media('as_image1', 'jpg|jpeg|png|gif|webp', $err);
        if ($img1 === FALSE) deny_json('Image I: ' . $err);

        $img2 = $this->upload_media('as_image2', 'jpg|jpeg|png|gif|webp', $err);
        if ($img2 === FALSE) deny_json('Image II: ' . $err);

        $video = $this->upload_media('as_video', 'mp4|webm|mov|avi|mkv|m4v', $err);
        if ($video === FALSE) deny_json('Video: ' . $err);

        $data = array(
            'as_product_id'    => $product_id,
            'as_qty'           => $qty,
            'as_specification' => $spec,
            'as_rate'          => round((float) $rate, 2),
            'as_country_id'    => $country_id,
            'as_state_id'      => $state_id,
            'as_city_id'       => $city_id,
        );

        if ($report_pdf !== NULL) $data['as_report'] = $report_pdf;
        elseif ($existing) $data['as_report'] = $existing->as_report;

        if ($img1 !== NULL) $data['as_image1'] = $img1;
        elseif ($existing) $data['as_image1'] = $existing->as_image1;

        if ($img2 !== NULL) $data['as_image2'] = $img2;
        elseif ($existing) $data['as_image2'] = $existing->as_image2;

        if ($video !== NULL) $data['as_video'] = $video;
        elseif ($existing) $data['as_video'] = $existing->as_video;

        return $data;
    }

    public function ajax_list()
    {
        $list = $this->category->get_datatables();
        $data = array();
        $base = base_url(DOC_PATH . '/');

        foreach ($list as $item)
        {
            $row = array();
            $row[] = $item->add_date ? date('d-m-Y', strtotime($item->add_date)) : '-';
            $row[] = html_escape($item->p_name);
            $row[] = html_escape($item->as_qty);
            $row[] = html_escape(rtrim(rtrim(number_format((float) $item->as_rate, 2, '.', ''), '0'), '.'));

            $row[] = !empty($item->as_image1)
                ? '<a href="' . $base . rawurlencode($item->as_image1) . '" target="_blank" title="View Image I"><img src="' . $base . rawurlencode($item->as_image1) . '" alt="Image I" style="height:36px;width:36px;object-fit:cover;border-radius:4px;border:1px solid #d6c9b8;" /></a>'
                : '-';

            $row[] = !empty($item->as_image2)
                ? '<a href="' . $base . rawurlencode($item->as_image2) . '" target="_blank" title="View Image II"><img src="' . $base . rawurlencode($item->as_image2) . '" alt="Image II" style="height:36px;width:36px;object-fit:cover;border-radius:4px;border:1px solid #d6c9b8;" /></a>'
                : '-';

            $is_yes = ($item->as_confirm === 'Yes');
            $can_confirm = is_admin_user() || $this->can_manage_row($item);
            if ($can_confirm)
            {
                $row[] = '<div class="square-switch"><input type="checkbox" id="sellConfirm' . (int) $item->as_id . '" switch="bool"' . ($is_yes ? ' checked' : '') . ' onclick="confirm_sell(' . (int) $item->as_id . ')" /><label for="sellConfirm' . (int) $item->as_id . '" data-on-label="Yes" data-off-label="No"></label></div>';
            }
            else
            {
                $row[] = '<div class="disable_div"><div class="square-switch"><input type="checkbox" id="sellConfirm' . (int) $item->as_id . '" switch="bool"' . ($is_yes ? ' checked' : '') . ' disabled /><label for="sellConfirm' . (int) $item->as_id . '" data-on-label="Yes" data-off-label="No"></label></div></div>';
            }

            $action = '';
            if ($this->can_manage_row($item))
            {
                $action = '<a href="javascript:void(0);" onclick="edit_data(\'' . (int) $item->as_id . '\')" class="edit_btn" title="Edit"><i class="bx bx-edit"></i></a> '
                        . '<a class="delete_btn" data-id="' . (int) $item->as_id . '" title="Delete"><i class="bx bx-trash"></i></a>';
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

    public function ajax_add()
    {
        date_default_timezone_set('Asia/Calcutta');
        $data = $this->collect_payload(NULL);
        $data['as_confirm'] = 'No';
        $data['add_uid'] = (int) $this->session->userdata('user_id');
        $data['add_date'] = date('Y-m-d H:i:s');
        $data['publish'] = 1;
        $data['status'] = 1;

        $insert = $this->category->save($data);
        echo json_encode(array(
            'status'  => $insert ? 'ok' : 'not',
            'heading' => $insert ? 'Saved' : 'Error',
            'message' => $insert ? 'Sell entry added successfully.' : 'Could not save entry.',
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
        $id = (int) $this->input->post('as_id');
        $existing = $this->category->get_by_id($id);
        if (!$this->can_manage_row($existing))
        {
            deny_json('You are not allowed to update this record.');
        }
        $data = $this->collect_payload($existing);
        $data['update_uid'] = (int) $this->session->userdata('user_id');
        $data['update_date'] = date('Y-m-d H:i:s');

        $this->category->update(array('as_id' => $id), $data);
        echo json_encode(array(
            'status'  => 'ok',
            'heading' => 'Updated',
            'message' => 'Sell entry updated successfully.',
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

    public function confirm_sell($id)
    {
        date_default_timezone_set('Asia/Calcutta');
        $row = $this->category->get_by_id($id);
        if (!$row || (!is_admin_user() && !$this->can_manage_row($row)))
        {
            deny_json('You are not allowed to change Confirm Sell.');
        }
        $next = ($row->as_confirm === 'Yes') ? 'No' : 'Yes';
        $this->category->update(
            array('as_id' => (int) $id),
            array(
                'as_confirm'  => $next,
                'update_uid'  => (int) $this->session->userdata('user_id'),
                'update_date' => date('Y-m-d H:i:s'),
            )
        );
        echo json_encode(array(
            'status'  => 'ok',
            'confirm' => $next,
            'message' => 'Confirm Sell updated to ' . $next . '.',
        ));
    }
}
