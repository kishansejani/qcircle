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
                                                        <h5 class="modal-title mt-0 font-size-20">Refraction II</h5>
                                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                            <span aria-hidden="true">&times;</span>
                                                        </button>
                                                    </div>
                                                    <div class="modal-body">
    <?php echo form_open('#', array('class'=>'custom-validation row', 'id'=>'form', 'enctype'=>'multipart/form-data', 'accept-charset'=>'utf-8')); ?>   
        <div class="form-group row col-sm-12 col-md-3 col-lg-3 col-xl-3  ml-1">
            <?php echo form_label('Diagnosis', 'pa_d1_d_id'); ?>    
            <?php echo form_dropdown('pa_d1_d_id', array('' => 'Select') + $diagnosis_array, '', 'class="form-control" tabindex="1" required id="pa_d1_d_id"'); ?>    
            <?php echo form_input(array("name"=>"pa_id", "id"=>"pa_id", "class"=>"form-control", "type"=>"hidden"))?> 
        </div> 
        <div class="form-group row col-sm-12 col-md-3 col-lg-3 col-xl-3  ml-1">
            <?php echo form_label('Treatment', 'pa_d1_treatment'); ?>
            <?php echo form_dropdown('pa_d1_treatment', array('' => 'Select', 'Yes' => 'Yes', 'No' => 'No'), '', 'class="form-control" required id="pa_d1_treatment", "tabindex"=>"2"'); ?> 
        </div>  
        <div class="form-group row col-sm-12 col-md-3 col-lg-3 col-xl-3  ml-1 part_1">
            <?php echo form_label('Product', 'pa_d1_p_id'); ?>
            <?php echo form_dropdown('pa_d1_p_id', array('' => 'Select Product') + $pharmacy_product_array, '', 'class="form-control" tabindex="3" required id="pa_d1_p_id"'); ?>  
        </div> 
        <div class="form-group row col-sm-12 col-md-3 col-lg-3 col-xl-3  ml-1 part_1">
            <?php echo form_label('Rate', 'pa_d1_p_rate'); ?>
            <?php echo form_input(array("name"=>"pa_d1_p_rate", "id"=>"pa_d1_p_rate", "class"=>"form-control", "required"=>"required",  "readonly"=>"readonly"))?>   
            <?php echo form_input(array("name"=>"pa_d1_p_gst", "id"=>"pa_d1_p_gst", "class"=>"form-control", "type"=>"hidden"))?> 
        </div>  
        <div class="form-group row col-sm-12 col-md-3 col-lg-3 col-xl-3  ml-1 part_1">
            <?php echo form_label('Quantity', 'pa_d1_p_qty'); ?>
            <?php echo form_input(array("name"=>"pa_d1_p_qty", "id"=>"pa_d1_p_qty", "class"=>"form-control", "required"=>"required", "data-parsley-type"=>"digits", "tabindex"=>"4"))?>   
        </div>  
        <div class="form-group row col-sm-12 col-md-3 col-lg-3 col-xl-3  ml-1 part_1">
            <?php echo form_label('Amount', 'pa_d1_p_amount'); ?>
            <?php echo form_input(array("name"=>"pa_d1_p_amount", "id"=>"pa_d1_p_amount", "class"=>"form-control",  "readonly"=>"readonly"))?>   
        </div>
        <div class="form-group row col-sm-12 col-md-3 col-lg-3 col-xl-3  ml-1 part_1">
            <?php echo form_label('Frequency', 'pa_d1_p_freq'); ?>
            <?php echo form_dropdown('pa_d1_p_freq', array('' => 'Select', '1' => '1', '2' => '2', '3' => '3', '4' => '4', '5' => '5', '6' => '6'), '', 'class="form-control" required id="pa_d1_p_freq" tabindex="5"'); ?>
        </div>  
        <div class="form-group row col-sm-12 col-md-3 col-lg-3 col-xl-3  ml-1 part_1">
            <?php echo form_label('Day', 'pa_d1_p_day'); ?>
            <?php echo form_dropdown('pa_d1_p_day', array('' => 'Select', '1' => '1', '2' => '2', '3' => '3', '4' => '4', '5' => '5', '6' => '6', '7' => '7', '8' => '8', '9' => '9', '10' => '10', '11' => '11', '12' => '12', '13' => '13', '14' => '14', '15' => '15', '16' => '16', '17' => '17', '18' => '18', '19' => '19', '20' => '20', '21' => '21', '22' => '22', '23' => '23', '24' => '24', '25' => '25', '26' => '26', '27' => '27', '28' => '28', '29' => '29', '30' => '30'), '', 'class="form-control" required id="pa_d1_p_day" tabindex="6"'); ?>
        </div> 
        <div class="form-group row col-sm-12 col-md-3 col-lg-3 col-xl-3  ml-1 part_1">
            <?php echo form_label('Product - Eye - Instil', 'pa_d1_p_pei'); ?>
            <?php echo form_dropdown('pa_d1_p_pei', array('' => 'Select', 'Yes' => 'Yes', 'No' => 'No'), '', 'class="form-control" required id="pa_d1_p_pei" tabindex="7"'); ?>   
        </div>  
        <div class="form-group row col-sm-12 col-md-3 col-lg-3 col-xl-3  ml-1 eye_div">
            <?php echo form_label('Eye', 'pa_d1_p_eye'); ?>
            <?php echo form_dropdown('pa_d1_p_eye', array('' => 'Select', 'Left' => 'Left', 'Right' => 'Right', 'Both Eyes' => 'Both Eyes'), '', 'class="form-control" required id="pa_d1_p_eye" tabindex="8"'); ?> 
        </div> 

        <div class="form-group row col-sm-12 col-md-3 col-lg-3 col-xl-3  ml-1 part_1">
            <?php echo form_label('Consultation 2', 'pa_d1_const_date_2'); ?> 
            <?php echo form_input(array("name"=>"pa_d1_const_date_2", "id"=>"pa_d1_const_date_2", "class"=>"form-control", "required"=>"required", "data-date-format"=>"dd M, yyyy", "data-provide"=>"datepicker", "data-date-autoclose"=>"true", "tabindex"=>"9"));?>
        </div>
        <div class="form-group row col-sm-12 col-md-3 col-lg-3 col-xl-3  ml-1 part_1">
            <?php echo form_label('Consultation 3', 'pa_d1_const_date_3'); ?> 
            <?php echo form_input(array("name"=>"pa_d1_const_date_3", "id"=>"pa_d1_const_date_3", "class"=>"form-control", "required"=>"required", "data-date-format"=>"dd M, yyyy", "data-provide"=>"datepicker", "data-date-autoclose"=>"true", "tabindex"=>"10"));?>
        </div> 
        <div class="form-group row col-sm-12 col-md-12 col-lg-12 col-xl-12  ml-1 mb-2">
            <?php echo form_button(array("type"=>"submit", "id"=>"submit", "class"=>"btn btn-primary waves-effect waves-light", "content"=>"Save", "tabindex"=>"11"));?>  
            <button class="btn btn-danger waves-effect waves-light ml-2" type="button" data-dismiss="modal" id="cancelForm" tabindex="12">Cancel</button>
        </div> 
    <?php echo form_close(); ?> 
                                                    </div>
                                                </div> 
                                            </div> 
                                        </div>     
                                        <style type="text/css">
                                            #data_info_filter { margin-right: 0px !important; }
                                            #data_info tbody tr td:nth-child(1) { width:10%  }
                                            #data_info tbody tr td:nth-child(2) { width:17% }
                                            #data_info tbody tr td:nth-child(3) { width:10% }
                                            #data_info tbody tr td:nth-child(4) { width:15%; }  
                                            #data_info tbody tr td:nth-child(5) { width:10% }  
                                            #data_info tbody tr td:nth-child(6) { width:15% }  
                                            #data_info tbody tr td:nth-child(7) { width:15% } 
                                            #data_info tbody tr td:nth-child(8) { width:8% }  
                                            #data_info tbody tr td{overflow-wrap: break-word; white-space: normal;} 
                                            #data_info thead tr th:nth-child(1), #data_info tbody tr td:nth-child(1), 
                                            #data_info thead tr th:nth-child(7), #data_info tbody tr td:nth-child(7) { text-align: left; }

                                            .view_prescription i { width: 30px; font-size: 20px; color: #475F7B; }
                                        </style>
                                        <table id="data_info" class="table table-bordered dt-responsive">
                                            <thead>
                                                <tr>
                                                    <th>Date</th>
                                                    <th>Name</th>
                                                    <th>Identification</th>
                                                    <th>Diagnosis</th>
                                                    <?php if(rule_can_view('21')) { // QA8 - Diagnosis I: Treatment viewed by 21 ?><th>Treatment</th><?php } ?>
                                                    <th>Consultation 2</th> 
                                                    <th>Consultation 3</th>  
                                                    <th>Action</th>  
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
</body>
</html>
