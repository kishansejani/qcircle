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
                                                        <h5 class="modal-title mt-0 font-size-20">Pharmacy</h5>
                                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                            <span aria-hidden="true">&times;</span>
                                                        </button>
                                                    </div>
                                                    <div class="modal-body">
    <?php echo form_open('#', array('class'=>'custom-validation row', 'id'=>'form', 'enctype'=>'multipart/form-data', 'accept-charset'=>'utf-8')); ?>    
        <div class="form-group row col-sm-12 col-md-4 col-lg-4 col-xl-4 ml-1">
            <?php echo form_label('Product', 'p_ph_p_id'); ?> 
            <?php echo form_dropdown('p_ph_p_id', array('' => 'Select Product') + $pharmacy_product_array, '', 'class="form-control" tabindex="1" required id="p_ph_p_id"'); ?>
            <?php echo form_input(array("name"=>"pa_id", "id"=>"pa_id", "class"=>"form-control", "type"=>"hidden"))?>  
        </div>  
        <div class="form-group row col-sm-12 col-md-4 col-lg-4 col-xl-4 ml-1">
            <?php echo form_label('Rate', 'p_ph_p_rate'); ?>
            <?php echo form_input(array("name"=>"p_ph_p_rate", "id"=>"p_ph_p_rate", "class"=>"form-control", "required"=>"required",  "readonly"=>"readonly"))?>   
            <?php echo form_input(array("name"=>"p_ph_p_gst", "id"=>"p_ph_p_gst", "class"=>"form-control", "type"=>"hidden"))?> 
            <?php echo form_input(array("name"=>"v_id", "id"=>"v_id", "class"=>"form-control", "type"=>"hidden"))?> 
        </div>  
        <div class="form-group row col-sm-12 col-md-4 col-lg-4 col-xl-4 ml-1">
            <?php echo form_label('Quantity', 'p_ph_p_qty'); ?> <small id="p_ph_available" class="text-muted ml-2"></small>
            <?php echo form_input(array("name"=>"p_ph_p_qty", "id"=>"p_ph_p_qty", "class"=>"form-control", "required"=>"required", "data-parsley-type"=>"digits", "tabindex"=>"3"))?>   
        </div>  
        <div class="form-group row col-sm-12 col-md-4 col-lg-4 col-xl-4 ml-1">
            <?php echo form_label('Amount', 'p_ph_p_amount'); ?>
            <?php echo form_input(array("name"=>"p_ph_p_amount", "id"=>"p_ph_p_amount", "class"=>"form-control", "required"=>"required", "readonly"=>"readonly"))?>   
        </div>
        <div class="form-group row col-sm-12 col-md-4 col-lg-4 col-xl-4 ml-1">
            <?php echo form_label('Frequency', 'p_ph_freq'); ?>
            <?php echo form_dropdown('p_ph_freq', array('' => 'Select', '1' => '1', '2' => '2', '3' => '3', '4' => '4', '5' => '5', '6' => '6'), '', 'class="form-control" required id="p_ph_freq" tabindex="5"'); ?>
        </div>  
        <div class="form-group row col-sm-12 col-md-4 col-lg-4 col-xl-4 ml-1">
            <?php echo form_label('Day', 'p_ph_day'); ?>
            <?php echo form_dropdown('p_ph_day', array('' => 'Select', '1' => '1', '2' => '2', '3' => '3', '4' => '4', '5' => '5', '6' => '6', '7' => '7', '8' => '8', '9' => '9', '10' => '10', '11' => '11', '12' => '12', '13' => '13', '14' => '14', '15' => '15', '16' => '16', '17' => '17', '18' => '18', '19' => '19', '20' => '20', '21' => '21', '22' => '22', '23' => '23', '24' => '24', '25' => '25', '26' => '26', '27' => '27', '28' => '28', '29' => '29', '30' => '30', '31' => '31', '32' => '32', '33' => '33', '34' => '34', '35' => '35', '36' => '36', '37' => '37', '38' => '38', '39' => '39', '40' => '40', '41' => '41', '42' => '42', '43' => '43', '44' => '44', '45' => '45', '46' => '46', '47' => '47', '48' => '48', '49' => '49', '50' => '50', '51' => '51', '52' => '52', '53' => '53', '54' => '54', '55' => '55', '56' => '56', '57' => '57', '58' => '58', '59' => '59', '60' => '60', '61' => '61', '62' => '62', '63' => '63', '64' => '64', '65' => '65', '66' => '66', '67' => '67', '68' => '68', '69' => '69', '70' => '70', '71' => '71', '72' => '72', '73' => '73', '74' => '74', '75' => '75', '76' => '76', '77' => '77', '78' => '78', '79' => '79', '80' => '80', '81' => '81', '82' => '82', '83' => '83', '84' => '84', '85' => '85', '86' => '86', '87' => '87', '88' => '88', '89' => '89', '90' => '90'), '', 'class="form-control" required id="p_ph_day" tabindex="6"'); ?>
        </div> 
        <div class="form-group row col-sm-12 col-md-4 col-lg-4 col-xl-4 ml-1" id="p_ph_pei_div">
            <?php echo form_label('Product - Eye - Instil', 'p_ph_pei'); ?>
            <?php echo form_dropdown('p_ph_pei', array('' => 'Select', 'Yes' => 'Yes', 'No' => 'No'), '', 'class="form-control" required id="p_ph_pei" tabindex="7"'); ?>   
        </div>  
        <div class="form-group row col-sm-12 col-md-4 col-lg-4 col-xl-4 ml-1 eye_div">
            <?php echo form_label('Eye', 'p_ph_eye'); ?>
            <?php echo form_dropdown('p_ph_eye', array('' => 'Select', 'Left' => 'Left', 'Right' => 'Right', 'Both Eyes' => 'Both Eyes'), '', 'class="form-control" required id="p_ph_eye" tabindex="7"'); ?> 
        </div>      
        <div class="form-group row col-sm-12 col-md-4 col-lg-4 col-xl-4 ml-1">
            <?php echo form_label('Subscribe', 'p_ph_subscribe'); ?>
            <?php echo form_dropdown('p_ph_subscribe', array('No' => 'No', 'Daily' => 'Daily', 'Weekly' => 'Weekly', 'Monthly' => 'Monthly', 'Quarterly' => 'Quarterly', 'Semiannually' => 'Semiannually', 'Annually' => 'Annually'), '', 'class="form-control" required id="p_ph_subscribe" tabindex="8"'); ?>  
        </div>  
        <div class="form-group row col-sm-12 col-md-4 col-lg-4 col-xl-4 ml-1" id="p_ph_reminder_div">
            <?php echo form_label('Reminder', 'p_ph_reminder'); ?>
            <?php echo form_input(array("name"=>"p_ph_reminder", "id"=>"p_ph_reminder", "class"=>"form-control", "data-date-format"=>"dd M, yyyy", "data-provide"=>"datepicker", "data-date-autoclose"=>"true", "tabindex"=>"9"));?>  
        </div> 
        <div class="form-group row col-sm-12 col-md-4 col-lg-4 col-xl-4 ml-1" id="p_ph_check_div">
            <?php echo form_label('Check', 'p_ph_check'); ?>
            <?php echo form_dropdown('p_ph_check', array('' => 'Select', 'Yes' => 'Yes', 'No' => 'No'), '', 'class="form-control" required id="p_ph_check" tabindex="10"'); ?>   
        </div>     
        <div class="form-group row col-sm-12 col-md-4 col-lg-4 col-xl-4 ml-1">
            <?php echo form_label('Doctor', 'p_ph_doctor'); ?>
            <?php echo form_dropdown('p_ph_doctor', array('' => 'Select Doctor') + $doctor_array, '', 'class="form-control" tabindex="11" required id="p_ph_doctor"'); ?>   
        </div>  
        <div class="form-group row col-sm-12 col-md-4 col-lg-4 col-xl-4 ml-1">
            <?php echo form_label('Mail I', 'p_ph_mail1'); ?>
            <?php echo form_dropdown('p_ph_mail1', array('' => 'Select', 'Yes' => 'Yes', 'No' => 'No'), '', 'class="form-control" required id="p_ph_mail1" tabindex="12"'); ?>     
        </div>  
        <div class="form-group row col-sm-12 col-md-4 col-lg-4 col-xl-4 ml-1 mail_div">
            <?php echo form_label('Mail II [Rate]', 'p_ph_mail2'); ?>
            <?php echo form_input(array("name"=>"p_ph_mail2", "id"=>"p_ph_mail2", "class"=>"form-control", "data-parsley-type"=>"digits", "required"=>"required", "tabindex"=>"13"))?>   
        </div>    
        <div class="form-group row col-sm-12 col-md-4 col-lg-4 col-xl-4 ml-1 ">
            <?php echo form_label('Accept', 'p_ph_accept'); ?>
            <?php echo form_dropdown('p_ph_accept', array('' => 'Select', 'Yes' => 'Yes', 'No' => 'No'), '', 'class="form-control" required id="p_ph_accept" tabindex="15"'); ?>  
        </div>   
          
        <div class="form-group row col-sm-12 col-md-4 col-lg-4 col-xl-4 ml-1 mail_div">
            <?php echo form_label('Logistic', 'p_ph_logistic'); ?>
            <?php echo form_dropdown('p_ph_logistic', array('' => 'Select', 'Yes' => 'Yes', 'No' => 'No'), '', 'class="form-control" required id="p_ph_logistic" tabindex="15"'); ?>
        </div>  
         
        <div class="row col-sm-12 col-md-12 col-lg-12 col-xl-12 ml-1 mt-1 mb-2">
            <?php echo form_button(array("type"=>"submit", "id"=>"submit", "class"=>"btn btn-primary waves-effect waves-light", "content"=>"Save", "tabindex"=>"16"));?>  
            <button class="btn btn-danger waves-effect waves-light ml-2" type="button" data-dismiss="modal" id="cancelForm" tabindex="17">Cancel</button>
        </div> 
    <?php echo form_close(); ?> 
                                                    </div>
                                                </div> 
                                            </div> 
                                        </div>    
<button id="feedback-btn" data-toggle="modal" data-target=".bs-example-modal-md" style="visibility: hidden;"></button>
<div class="modal fade bs-example-modal-md" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-sm modal-dialog-centered">
        <div class="modal-content"> 
            <div class="modal-body">
                <?php echo form_open('#', array('class'=>'custom-validation row', 'id'=>'form1', 'enctype'=>'multipart/form-data', 'accept-charset'=>'utf-8')); ?>  
                    <div class="form-group row col-sm-12 col-md-12 col-lg-12 col-xl-12 ml-1">
                        <label for="pa_feedback" style="width: 100%;">Give Your Feedback</label>
                        <?php echo form_input(array("name"=>"pa_feedback", "id"=>"pa_feedback", "class"=>"rating-tooltip", "type"=>"hidden", "data-filled"=>"mdi mdi-star text-primary", "data-empty"=>"mdi mdi-star-outline text-muted", "tabindex"=>"5"))?>
                        <?php echo form_input(array("name"=>"pa_id_2", "id"=>"pa_id_2", "class"=>"form-control", "type"=>"hidden"))?>             
                    </div>   
                    <div class="row col-sm-12 col-md-12 col-lg-12 col-xl-12 ml-1 mt-1 mb-2">
                        <?php echo form_button(array("type"=>"submit", "id"=>"submit", "class"=>"btn btn-primary waves-effect waves-light", "content"=>"Save", "tabindex"=>"6"));?>  
                        <button class="btn btn-danger waves-effect waves-light ml-2" type="button" data-dismiss="modal" id="cancelForm" tabindex="7">Cancel</button>
                    </div> 
                <?php echo form_close(); ?>  
            </div>
        </div> 
    </div> 
</div>                                          
                                        <style type="text/css">
                                            #data_info_filter { margin-right: 0px !important; }
                                            #data_info tbody tr td:nth-child(1) { width:10%  }
                                            #data_info tbody tr td:nth-child(2) { width:20% }
                                            #data_info tbody tr td:nth-child(3) { width:5% }
                                            #data_info tbody tr td:nth-child(4) { width:20%; }  
                                            #data_info tbody tr td:nth-child(5) { width:10% }  
                                            #data_info tbody tr td:nth-child(6) { width:5% }  
                                            #data_info tbody tr td:nth-child(7) { width:5% } 
                                            #data_info tbody tr td:nth-child(8) { width:10% } 
                                            #data_info tbody tr td:nth-child(9) { width:10% } 
                                            #data_info tbody tr td:nth-child(10) { width:5% } 
                                            /*#data_info tbody tr td:nth-child(11) { width:5% } */
                                            #data_info tbody tr td{overflow-wrap: break-word; white-space: normal;} 
                                            #data_info thead tr th:nth-child(1), #data_info tbody tr td:nth-child(1), 
                                            #data_info thead tr th:nth-child(9), #data_info tbody tr td:nth-child(9) 
                                            { text-align: left; }
                                        </style>
                                        <table id="data_info" class="table table-bordered dt-responsive nowrap">
                                            <thead>
                                                <tr>
                                                    <th>Date</th>
                                                    <th>Name</th>
                                                    <th>Identification</th>
                                                    <th>Product</th>                                                    
                                                    <th>Amount</th>  
                                                    <th>Accept</th>  
                                                    <th>Delivery II</th>  
                                                    <?php if(rule_can_view('Administrator')) { // Feedback: View "Administrator" (QA18 - Pharmacy) ?><th>Feedback</th><?php } ?>
                                                    <?php if(rule_can_view('5')) { // Conversion: View "5" (QA18 - Pharmacy) ?><th>Conversion</th><?php } ?>
                                                    <th>Edit</th>  
                                                </tr>
                                            </thead>
                                            <tbody>
                                            </tbody>
                                        </table>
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