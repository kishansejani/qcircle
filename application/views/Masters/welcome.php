
    <div class="main-content">
        <div class="page-content">
                    <div class="container-fluid">
                        <div class="row">
                            <div class="col-12"> 
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12">
                                <div class="card">
                                    <div class="card-body" style="min-height: 380px;">
                                        <div class="qc-home-empty">
                                            <img src="<?php echo base_url(); ?>assets/images/qcircle-logo-icon.png?v=<?php echo @filemtime(FCPATH.'assets/images/qcircle-logo-icon.png'); ?>" alt="" class="qc-home-logo qc-home-logo-icon">
                                            <img src="<?php echo base_url(); ?>assets/images/qcircle-logo-text.png?v=<?php echo @filemtime(FCPATH.'assets/images/qcircle-logo-text.png'); ?>" alt="Qcircle" class="qc-home-logo qc-home-logo-text">
                                            <?php $qc_user_name = trim((string) $this->session->userdata('username')); ?>
                                            <div class="qc-home-greeting">
                                                <div class="qc-home-greeting-name">Welcome<?php echo ($qc_user_name !== '') ? ', ' . html_escape($qc_user_name) : ''; ?></div>
                                                <div class="qc-home-greeting-date"><?php echo date('l, d F Y'); ?></div>
                                            </div>
                                        </div>

<?php  
/***** OPD/Surgery Schedule Start *****/   
    // $current_date = date("Y-m-d");

    // $cons_date = "";
    // $cons_data = $this->db->query("select * from counselling where status='1' GROUP BY cg_date_2 order by cg_id DESC")->row();
    // if (isset($cons_data)) 
    // {
    //     $cons_date =  $cons_data->cg_date_2;   
    // }


    // $sql_schedule = "select * from emp_schedule_master where t_type='Surgery' AND status='Active' order by t_id ASC"; 
    // $res_schedule = $this->db->query($sql_schedule);
    // foreach ($res_schedule->result_array() as $schedule_data)
    // {        
    //     if($cons_date == $current_date)
    //     {
    //         $t_s_id = $schedule_data['t_s_id'];
    //         $t_name = $schedule_data['t_name'];
    //         $t_time_start = $schedule_data['t_time_start'];
    //         $t_time_end = $schedule_data['t_time_end'];

    //         $surgery_data = array( 
    //             'sm_date' => date("Y-m-d"),
    //             'sm_s_id' => $t_s_id,
    //             'sm_name' => $t_name,
    //             'sm_time_start' => $t_time_start,
    //             'sm_time_end' => $t_time_end,
    //             'sm_type' => "Surgery",
    //             'add_uid' => "1",
    //             'add_date' => date("Y-m-d H:i:s"), 
    //             'date' => date("Y-m-d"), 
    //             'time' => date("H:i:s"), 
    //         );
    //         $this->db->insert('schedule_master', $surgery_data);
    //     }     
    // } 

    // $sql_schedule = "select * from emp_schedule_master where t_type='OPD' AND status='Active' order by t_id ASC"; 
    // $res_schedule = $this->db->query($sql_schedule);
    // foreach ($res_schedule->result_array() as $schedule_data)
    // {        
    //     if($cons_date != $current_date)
    //     {
    //         $t_s_id = $schedule_data['t_s_id'];
    //         $t_name = $schedule_data['t_name'];
    //         $t_time_start = $schedule_data['t_time_start'];
    //         $t_time_end = $schedule_data['t_time_end'];

    //         $opd_data = array( 
    //             'sm_date' => date("Y-m-d"),
    //             'sm_s_id' => $t_s_id,
    //             'sm_name' => $t_name,
    //             'sm_time_start' => $t_time_start,
    //             'sm_time_end' => $t_time_end,
    //             'sm_type' => "OPD",
    //             'add_uid' => "1",
    //             'add_date' => date("Y-m-d H:i:s"), 
    //             'date' => date("Y-m-d"), 
    //             'time' => date("H:i:s"), 
    //         );
    //         $this->db->insert('schedule_master', $opd_data);
    //     }    
    // }
/***** OPD/Surgery Schedule End *****/   
?>
                                    </div>
                                </div>

                            </div> 
                        </div> 
                    </div> 
                </div>                
    <?php $this->load->view('include/footer'); ?>   
</body>
</html>
