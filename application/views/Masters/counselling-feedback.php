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
                                            <div class="modal-dialog modal-lg modal-dialog-centered" style="max-width: 90%">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title mt-0 font-size-20">Counselling</h5>
                                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                            <span aria-hidden="true">&times;</span>
                                                        </button>
                                                    </div>
                                                    <div class="modal-body">
    <?php echo form_open('#', array('class'=>'custom-validation row', 'id'=>'form', 'enctype'=>'multipart/form-data', 'accept-charset'=>'utf-8')); ?>   
        <div class="form-group row col-sm-12 col-md-3 col-lg-3 col-xl-3  ml-1">
            <?php echo form_label('Product', 'cg_qp_id'); ?>  
            <?php echo form_dropdown('cg_qp_id', array('' => 'Select Product') + $product_array, '', 'class="form-control" tabindex="1" required id="cg_qp_id"'); ?>    
            <?php echo form_input(array("name"=>"cg_id", "id"=>"cg_id", "class"=>"form-control", "type"=>"hidden"))?> 
        </div> 
       <div class="form-group row col-sm-12 col-md-3 col-lg-3 col-xl-3 ml-1">
            <?php echo form_label('Date II', 'cg_date_2'); ?> 
            <?php echo form_input(array("name"=>"cg_date_2", "id"=>"cg_date_2", "class"=>"form-control", "required"=>"required", "data-date-format"=>"dd M, yyyy", "data-provide"=>"datepicker", "data-date-autoclose"=>"true", "tabindex"=>"2"));?>
        </div> 
       <div class="form-group row col-sm-12 col-md-3 col-lg-3 col-xl-3 ml-1">
            <?php echo form_label('Time', 'cg_time'); ?> 
            <div class="input-group">
                <input name="cg_time" id="cg_time" type="text" class="form-control" tabindex="3" required data-provide="timepicker">
                <div class="input-group-append">
                    <span class="input-group-text"><i class="mdi mdi-clock-outline"></i></span>
                </div>
            </div> 
        </div> 
        <div class="form-group row col-sm-12 col-md-3 col-lg-3 col-xl-3 ml-1">
            <?php echo form_label('Residual Cylinder - Left', 'cg_rcl'); ?>    
            <?php echo form_dropdown('cg_rcl', array('' => 'Select') + $residual_cylinder_array, '', 'class="form-control" tabindex="4" required id="cg_rcl"'); ?> 
        </div>  
        <div class="form-group row col-sm-12 col-md-3 col-lg-3 col-xl-3 ml-1">
            <?php echo form_label('Residual Cylinder - Right', 'cg_rcr'); ?> 
            <?php echo form_dropdown('cg_rcr', array('' => 'Select') + $residual_cylinder_array, '', 'class="form-control" tabindex="5" required id="cg_rcr"'); ?> 
        </div>
        <div class="form-group row col-sm-12 col-md-3 col-lg-3 col-xl-3 ml-1" id="diopter_div">
            <?php echo form_label('Diopter', 'cg_diopter'); ?>
            <?php echo form_dropdown('cg_diopter', array('' => 'Select') + $diopter_array, '', 'class="form-control" tabindex="6" required id="cg_diopter"'); ?> 
        </div>    
        <div class="form-group row col-sm-12 col-md-3 col-lg-3 col-xl-3 ml-1">
            <?php echo form_label('Eye', 'cg_eye'); ?> 
            <?php echo form_dropdown('cg_eye', array('' => 'Select') + $eye_array, '', 'class="form-control" tabindex="7" required id="cg_eye"'); ?>
        </div>  
        <div class="form-group row col-sm-12 col-md-3 col-lg-3 col-xl-3 ml-1">
            <?php echo form_label('Doctor', 'cg_d_r_id'); ?>
            <?php echo form_dropdown('cg_d_r_id', array('' => 'Select Doctor') + $doctor_array, '', 'class="form-control" tabindex="8" required id="cg_d_r_id"'); ?>
        </div>    
        <div class="form-group row col-sm-12 col-md-3 col-lg-3 col-xl-3 ml-1">
            <?php echo form_label('Australia Antigen', 'cg_aust_anti'); ?>
            <?php echo form_dropdown('cg_aust_anti', array('Yes' => 'Yes', 'No' => 'No'), '', 'class="form-control" required id="cg_aust_anti", "tabindex"=>"10"'); ?> 
        </div>  
        <div class="form-group row col-sm-12 col-md-3 col-lg-3 col-xl-3 ml-1">
            <?php echo form_label('Human Immunodeficiency Virus', 'cg_hiv'); ?>
            <?php echo form_dropdown('cg_hiv', array('Yes' => 'Yes', 'No' => 'No'), '', 'class="form-control" required id="cg_hiv", "tabindex"=>"11"'); ?> 
        </div> 
        <div class="form-group row col-sm-12 col-md-3 col-lg-3 col-xl-3 ml-1">
            <?php echo form_label('Fasting Blood Sugar', 'cg_fbs'); ?> 
            <?php echo form_dropdown('cg_fbs', array('' => 'Select') + $blood_sugar_array, '', 'class="form-control" tabindex="12" required id="cg_fbs"'); ?> 

        </div>  
        <div class="form-group row col-sm-12 col-md-3 col-lg-3 col-xl-3 ml-1">
            <?php echo form_label('Post Prandial Blood Sugar', 'cg_ppbs'); ?>
            <?php echo form_dropdown('cg_ppbs', array('' => 'Select') + $blood_sugar_array, '', 'class="form-control" tabindex="13" required id="cg_ppbs"'); ?> 
        </div>  
        <div class="form-group row col-sm-12 col-md-3 col-lg-3 col-xl-3 ml-1">
            <?php echo form_label('Topography', 'cg_topography'); ?>
            <?php echo form_dropdown('cg_topography', array('Positive' => 'Positive', 'Negative' => 'Negative'), '', 'class="form-control" required id="cg_topography", "tabindex"=>"14"'); ?>    
        </div>  
        <div class="form-group row col-sm-12 col-md-3 col-lg-3 col-xl-3 ml-1">
            <?php echo form_label('Optical Coherence Tomography', 'cg_oct'); ?>
            <?php echo form_dropdown('cg_oct', array('Positive' => 'Positive', 'Negative' => 'Negative'), '', 'class="form-control" required id="cg_oct", "tabindex"=>"15"'); ?> 
        </div> 
          
        <div class="form-group row col-sm-12 col-md-3 col-lg-3 col-xl-3 ml-1">
            <?php echo form_label('Arthritis', 'cg_arthritis'); ?>
            <?php echo form_dropdown('cg_arthritis', array('Yes' => 'Yes', 'No' => 'No'), '', 'class="form-control" required id="cg_arthritis", "tabindex"=>"16"'); ?>    
        </div>    
        <div class="form-group row col-sm-12 col-md-3 col-lg-3 col-xl-3 ml-1">
            <?php echo form_label('Rate', 'cg_rate'); ?>
            <?php echo form_input(array("name"=>"cg_rate", "id"=>"cg_rate", "class"=>"form-control", "readonly"=>"readonly", "tabindex"=>"17"))?>    
            <?php echo form_input(array("name"=>"cg_gst", "id"=>"cg_gst", "class"=>"form-control", "type"=>"hidden"))?> 
        </div>    
        <div class="form-group row col-sm-12 col-md-3 col-lg-3 col-xl-3 ml-1">
            <?php echo form_label('Accept', 'cg_accept'); ?>
            <?php echo form_dropdown('cg_accept', array('Yes' => 'Yes', 'No' => 'No'), '', 'class="form-control" required id="cg_accept", "tabindex"=>"18"'); ?>    
        </div>
        <div class="form-group row col-sm-12 col-md-3 col-lg-3 col-xl-3 ml-1" id="consent_div">
            <?php echo form_label('Consent', 'cg_consent'); ?>
            <?php echo form_input(array("name"=>"cg_consent[]", "id"=>"cg_consent", "class"=>"form-control", "style"=>"height:43px", "type"=>"file", "tabindex"=>"19"))?>    
            <?php echo form_input(array("name"=>"get_cg_consent", "id"=>"get_cg_consent", "type"=>"hidden"))?> 
        </div>

        <div class="form-group row col-sm-12 col-md-6 col-lg-6 col-xl-6 ml-1" id="presentation_div">
            <?php echo form_label('Presentation', 'presentation'); ?>
            <div class="custom-control custom-radio  custom-control-right ml-2"> 
                <input type="radio" id="p_img1" name="p_img_doc" class="custom-control-input p_img_doc" value="Old">
                <label class="custom-control-label" for="p_img1">[ Old</label>
            </div>
            <div class="custom-control custom-radio custom-control-right">
                <input type="radio" id="p_img2" name="p_img_doc" class="custom-control-input p_img_doc"  value="New" checked>
                <label class="custom-control-label" for="p_img2">New Document</label> <label>&nbsp;]</label>
            </div>
            <?php echo form_input(array("name"=>"presentation[]", "id"=>"presentation", "class"=>"form-control", "style"=>"height:43px", "type"=>"file", "tabindex"=>"20"))?> 
            <?php echo form_input(array("name"=>"get_cg_presentation", "id"=>"get_cg_presentation", "type"=>"hidden"))?> 
        </div>  
        <div class="row col-sm-12 col-md-12 col-lg-12 col-xl-12 ml-1 mt-1 mb-2">
            <?php echo form_button(array("type"=>"submit", "id"=>"submit", "class"=>"btn btn-primary waves-effect waves-light", "content"=>"Save", "tabindex"=>"21"));?>  
            <button class="btn btn-danger waves-effect waves-light ml-2" type="button" data-dismiss="modal" id="cancelForm" tabindex="22">Cancel</button>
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

        $sql_sy = "select counselling.cg_id, counselling.pa_id, counselling.cg_date_2, counselling.sy_feedback, patient_appointment.pa_s_id from ". TBL_COUNSELLING ." LEFT JOIN ". TBL_PA ." ON counselling.pa_id = patient_appointment.pa_id where cg_date_2 IS NOT NULL and sy_feedback IS NULL and pa_s_id='".$user_id."' limit 1"; 
        $sy_query = $this->db->query($sql_sy);
        if($sy_query->num_rows() > 0)
        {
            foreach($sy_query->result_array() as $sy_data)
            {           
                $cg_id = $sy_data['cg_id']; 
                $cg_date_2 = strtotime($sy_data['cg_date_2']); 
                if($current_date >= $cg_date_2)
                {
?>    
<?php echo form_open('#', array('class'=>'custom-validation row', 'id'=>'form1', 'enctype'=>'multipart/form-data', 'accept-charset'=>'utf-8')); ?>  
    <div class="form-group row col-sm-12 col-md-12 col-lg-12 col-xl-12 ml-1">
        <label for="sy_feedback" style="width: 100%;">Give Your Feedback</label>
        <?php echo form_input(array("name"=>"sy_feedback", "id"=>"sy_feedback", "class"=>"rating-tooltip", "type"=>"hidden", "data-filled"=>"mdi mdi-star text-primary", "data-empty"=>"mdi mdi-star-outline text-muted", "tabindex"=>"5"))?>
        <?php echo form_input(array("name"=>"cg_id", "id"=>"cg_id", "class"=>"form-control", "type"=>"hidden", "value"=>"".$cg_id.""))?>             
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
                                            #data_info_filter { margin-right: 0px !important; }
                                            #data_info tbody tr td:nth-child(1) { width:10%  }
                                            #data_info tbody tr td:nth-child(2) { width:15% }
                                            #data_info tbody tr td:nth-child(3) { width:8% }
                                            #data_info tbody tr td:nth-child(4) { width:10%; }  
                                            #data_info tbody tr td:nth-child(5) { width:10% }  
                                            #data_info tbody tr td:nth-child(6) { width:8% }  
                                            #data_info tbody tr td:nth-child(7) { width:10% } 
                                            #data_info tbody tr td:nth-child(8) { width:8% } 
                                            #data_info tbody tr td:nth-child(9) { width:8% } 
                                            #data_info tbody tr td:nth-child(10) { width:5% } 
                                            #data_info tbody tr td:nth-child(11) { width:5% } 
                                            #data_info tbody tr td:nth-child(12) { width:5% } 
                                            #data_info tbody tr td{overflow-wrap: break-word; white-space: normal;} 
                                            #data_info thead tr th:nth-child(1), #data_info tbody tr td:nth-child(1)
                                             { text-align: left; }
                                        </style> 
                                        <table id="data_info" class="table table-bordered dt-responsive nowrap">
                                            <thead>
                                                <tr>
                                                    <!-- <th>No.</th> -->
                                                    <th>Date</th>
                                                    <th>Name</th> 
                                                    <th>Identification</th> 
                                                    <th>Product</th>
                                                    <th>Date II</th>   
                                                    <th>Time</th>   
                                                    <th>Doctor</th> 
                                                    <?php if(rule_can_view('7')) { // Conversion: View "7" (QA16 - Counselling) ?><th>Conversion</th><?php } ?>
                                                    <th>Rate</th> 
                                                    <th>Accept</th>  
                                                    <th>Edit</th>  
                                                    <?php if(rule_can_view('Administrator')) { // Delete: View "Administrator" (QA16 - Counselling) ?><th>Delete</th><?php } ?>
                                                    <!-- <th>Remarks</th> -->
                                                    <!-- <th>Status</th> -->
                                                    <!-- <th class="text-center">Action</th> -->
                                                </tr>
                                            </thead>
                                            <tbody>
                                            </tbody>
                                        </table>
<?php }  
?>                                            
<div class="modal fade" id="viewDetails" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-dialog-scrollable modal-lg modal-xl-n">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title mt-0" id="viewDetailsTitle"></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" id="view_details_div"></div> 
        </div> 
    </div> 
</div>                                         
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
