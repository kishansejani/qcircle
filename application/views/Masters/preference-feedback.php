    <div class="main-content">
        <div class="page-content">
                    <div class="container-fluid">
                        <div class="row">
                            <div class="col-12">
                                <div class="page-title-box d-flex align-items-center justify-content-between">
                                    <h3 class="mb-0 font-size-22"><?php echo (isset($heading) ? $heading : ""); ?></h3> 
                                    <div class="page-title-right">
                                        <ol class="breadcrumb m-0">
                                            <li class="breadcrumb-item"><a href="javascript: void(0);">Dashboard</a></li>
                                            <li class="breadcrumb-item active"><?php echo (isset($heading) ? $heading : ""); ?></li>
                                        </ol>
                                    </div> 
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12">
                                <div class="card">
                                    <div class="card-body"> 
                                    <div class="modal fade bs-example-modal-lg" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true">
                                            <div class="modal-dialog modal-lg modal-dialog-centered">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title mt-0 font-size-20">Preference</h5>
                                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                            <span aria-hidden="true">&times;</span>
                                                        </button>
                                                    </div>
                                                    <div class="modal-body">
    <?php echo form_open('#', array('class'=>'custom-validation row', 'id'=>'form', 'enctype'=>'multipart/form-data', 'accept-charset'=>'utf-8')); ?>   
        <input type="hidden" name="t_id" id="t_id_edit" value="">
        <div class="form-group row col-sm-12 col-md-4 col-lg-4 col-xl-4 ml-1">
            <?php echo form_label('Location', 't_l_id'); ?> 
            <?php echo form_dropdown('t_l_id', array('' => 'Select Location') + $location_array, '', 'class="form-control" tabindex="1" required id="t_l_id"'); ?>
        </div>   
        <div class="form-group row col-sm-12 col-md-8 col-lg-8 col-xl-8 ml-1">
            <label>Select Date</label>            
            <div class="input-daterange input-group" data-date-format="dd M, yyyy"  data-date-autoclose="true"  data-provide="datepicker">  
                <?php echo form_input(array("name"=>"t_date_1", "id"=>"t_date_1", "class"=>"form-control", "required"=>"required", "data-date-format"=>"dd M, yyyy", "data-provide"=>"datepicker", "data-date-autoclose"=>"true", "tabindex"=>"2", "placeholder"=>"Date I"));?>

                <?php echo form_input(array("name"=>"t_date_2", "id"=>"t_date_2", "class"=>"form-control", "required"=>"required", "data-date-format"=>"dd M, yyyy", "data-provide"=>"datepicker", "data-date-autoclose"=>"true", "tabindex"=>"3", "placeholder"=>"Date II"));?>
            </div> 
        </div>
        <div class="form-group row col-sm-12 col-md-4 col-lg-4 col-xl-4 ml-1">
            <?php echo form_label('Flight', 't_f_id'); ?>
            <?php echo form_dropdown('t_f_id', array('' => 'Select Flight') + $flight_array, '', 'class="form-control" tabindex="4" required id="t_f_id"'); ?>
        </div>  
        <div class="form-group row col-sm-12 col-md-4 col-lg-4 col-xl-4 ml-1">
            <?php echo form_label('Drive', 't_d_id'); ?>
            <?php echo form_dropdown('t_d_id', array('' => 'Select Drive') + $drive_array, '', 'class="form-control" tabindex="5" required id="t_d_id"'); ?>
        </div> 
        <div class="form-group row col-sm-12 col-md-4 col-lg-4 col-xl-4 ml-1 mr-1">
            <?php echo form_label('Car', 't_c_id'); ?>
            <?php echo form_dropdown('t_c_id', array('' => 'Select Car') + $car_array, '', 'class="form-control" tabindex="6" required id="t_c_id"'); ?>
        </div>  
        <div class="form-group row col-sm-12 col-md-4 col-lg-4 col-xl-4 ml-1">
            <?php echo form_label('Stay', 't_s_id'); ?>
            <?php echo form_dropdown('t_s_id', array('' => 'Select Stay') + $stay_array, '', 'class="form-control" tabindex="7" required id="t_s_id"'); ?>
        </div>   
        <div class="form-group row col-sm-12 col-md-4 col-lg-4 col-xl-4 ml-1">
            <?php echo form_label('Personnel', 't_personnel'); ?>
            <?php //echo form_input(array("name"=>"t_personnel", "id"=>"t_personnel", "class"=>"form-control", "required"=>"required", "tabindex"=>"8"));?>
            <?php echo form_dropdown('t_personnel', array('' => 'Select', '0' => '0', '1' => '1', '2' => '2', '3' => '3', '4' => '4', '5' => '5', '6' => '6', '7' => '7', '8' => '8', '9' => '9', '10' => '10', '11' => '11', '12' => '12', '13' => '13', '14' => '14', '15' => '15', '16' => '16', '17' => '17', '18' => '18', '19' => '19', '20' => '20'), '', 'class="form-control" required id="t_personnel" tabindex="8"'); ?>
        </div>   
<?php if(rule_can_change('Administrator')) { /* QD1 - Preference: Amount, Presentation - Add / Edit "Administrator" */ ?>
        <div class="form-group row col-sm-12 col-md-4 col-lg-4 col-xl-4 ml-1 mr-1">
            <?php echo form_label('Amount', 't_amount'); ?>
            <?php echo form_input(array("name"=>"t_amount", "id"=>"t_amount", "class"=>"form-control", "required"=>"required", "tabindex"=>"9", "data-parsley-type"=>"digits"))?> 
        </div>  
        <div class="form-group row col-sm-12 col-md-8 col-lg-8 col-xl-8 ml-1">
            <?php echo form_label('Presentation ', 'p_img'); ?>
            <div class="custom-control custom-radio  custom-control-right ml-2"> 
                <input type="radio" id="p_img1" name="p_img_doc" class="custom-control-input p_img_doc" value="Old">
                <label class="custom-control-label" for="p_img1">[ Old</label>
            </div>
            <div class="custom-control custom-radio custom-control-right">
                <input type="radio" id="p_img2" name="p_img_doc" class="custom-control-input p_img_doc"  value="New" checked>
                <label class="custom-control-label" for="p_img2">New Document</label> <label>&nbsp;]</label>
            </div>
            <?php echo form_input(array("name"=>"p_img[]", "id"=>"p_img", "class"=>"form-control mr-2", "style"=>"height:43px", "type"=>"file", "tabindex"=>"10"))?> 
        </div>
<?php } ?>    
        <div class="row col-sm-12 col-md-12 col-lg-12 col-xl-12 ml-1 mt-1 mb-2">
            <?php echo form_button(array("type"=>"submit", "id"=>"submit", "class"=>"btn btn-primary waves-effect waves-light", "content"=>"Save", "tabindex"=>"11"));?>  
            <button class="btn btn-danger waves-effect waves-light ml-2" type="button" data-dismiss="modal" id="cancelForm" tabindex="12">Cancel</button>
        </div> 
    <?php echo form_close(); ?> 
                                                    </div>
                                                </div> 
                                            </div> 
                                        </div>    
<?php  
    $user_id = $this->session->userdata('user_id'); 
    $u_type = $this->session->userdata('u_type');
      
        $current_date = strtotime(date("Y-m-d"));   

        $sql_t = "select t_id, t_date_2, t_feedback, add_uid from ". TBL_TRAVEL ." where t_date_2 IS NOT NULL and t_feedback IS NULL and add_uid='".$user_id."' order by t_date_2 ASC limit 1"; 
        $t_query = $this->db->query($sql_t);
        if($t_query->num_rows() > 0)
        {
            foreach($t_query->result_array() as $t_data)
            {           
                $t_id = $t_data['t_id']; 
                $t_date_2 = strtotime($t_data['t_date_2']); 
                if($current_date >= $t_date_2)
                {
?>    
<?php echo form_open('#', array('class'=>'custom-validation row', 'id'=>'form1', 'enctype'=>'multipart/form-data', 'accept-charset'=>'utf-8')); ?>  
    <div class="form-group row col-sm-12 col-md-12 col-lg-12 col-xl-12 ml-1">
        <label for="t_feedback" style="width: 100%;">Give Your Feedback</label>
        <?php echo form_input(array("name"=>"t_feedback", "id"=>"t_feedback", "class"=>"rating-tooltip", "type"=>"hidden", "data-filled"=>"mdi mdi-star text-primary", "data-empty"=>"mdi mdi-star-outline text-muted", "tabindex"=>"5"))?>
        <?php echo form_input(array("name"=>"t_id", "id"=>"t_id", "class"=>"form-control", "type"=>"hidden", "value"=>"".$t_id.""))?>             
    </div>   
    <div class="row col-sm-12 col-md-12 col-lg-12 col-xl-12 ml-1 mt-1 mb-2">
        <?php echo form_button(array("type"=>"submit", "id"=>"submit", "class"=>"btn btn-primary waves-effect waves-light", "content"=>"Save", "tabindex"=>"6"));?>  
        <button class="btn btn-danger waves-effect waves-light ml-2" type="button" data-dismiss="modal" id="cancelForm" tabindex="7">Cancel</button>
    </div> 
<?php echo form_close(); 
                } 

?>

<?php            
            } 
        }
    else {
       
?>                                        
                    <style type="text/css">
                                            #data_info tbody tr td:nth-child(1) { width:10%  }
                                            #data_info tbody tr td:nth-child(2) { width:17% }
                                            #data_info tbody tr td:nth-child(3) { width:5% }
                                            #data_info tbody tr td:nth-child(4) { width:20%; }  
                                            #data_info tbody tr td:nth-child(5) { width:10% }  
                                            #data_info tbody tr td:nth-child(6) { width:10% }  
                                            #data_info tbody tr td:nth-child(7) { width:5% } 
                                            #data_info tbody tr td:nth-child(8) { width:5% } 
                                            #data_info tbody tr td:nth-child(9) { width:8% } 
                                            #data_info tbody tr td:nth-child(10) { width:5% } 
                                            #data_info tbody tr td:nth-child(11) { width:5% } 
                                            #data_info tbody tr td{overflow-wrap: break-word; white-space: normal;} 
                                            #data_info thead tr th:nth-child(1), #data_info tbody tr td:nth-child(1), #data_info thead tr th:nth-child(10), #data_info tbody tr td:nth-child(10) { text-align: left; }
                                        </style>
                                        <table id="data_info" class="table table-bordered dt-responsive nowrap">
                                            <thead>
                                                <tr>
                                                    <th>Date</th>
                                                    <th>Name</th>
                                                    <th>Identification</th>
                                                    <th>Location</th>
                                                    <th>Date I</th>
                                                    <th>Date II</th> 
                                                    <th>Presentation</th>  
                                                    <th>Personnel</th>  
                                                    <th>Amount</th>   
<?php if(rule_can_view('Administrator')) { /* QD1 - Preference: Feedback - View "Administrator" */ ?>
                                                    <th>Feedback</th>   
<?php } ?>
                                                    <th>Action</th>  
                                                </tr>
                                            </thead>
                                            <tbody>
                                            </tbody>
                                        </table>                    
<?php }  
?>
                                    </div>
                                </div>
                            </div> 
                        </div> 
                    </div> 
                </div>                
    <?php $this->load->view('include/footer'); ?>  
    <script src="<?php echo base_url(); ?>assets/libs/bootstrap-rating/bootstrap-rating.min.js"></script>
    <script src="<?php echo base_url(); ?>assets/js/pages/rating-init.js"></script>
</body>
</html>
