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
                                            <div class="modal-dialog modal-lg modal-dialog-centered" style="max-width: 1100px;">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title mt-0 font-size-20">Patient Appointment</h5>
                                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                            <span aria-hidden="true">&times;</span>
                                                        </button>
                                                    </div>
                                                    <div class="modal-body">
    <?php echo form_open('#', array('class'=>'custom-validation row', 'id'=>'form', 'enctype'=>'multipart/form-data', 'accept-charset'=>'utf-8')); ?>  
        <?php echo form_input(array("name"=>"edit_pa_id", "id"=>"edit_pa_id", "type"=>"hidden", "disabled"=>"disabled"))?>
        <div class="form-group row col-sm-12 col-md-4 col-lg-4 col-xl-4 ml-1 pa_main">
            <?php echo form_label('Date', 'pa_date'); ?>
             <?php echo form_input(array("name"=>"pa_date", "id"=>"pa_date", "class"=>"form-control", "required"=>"required", "data-date-format"=>"dd M, yyyy", "data-provide"=>"datepicker", "data-date-autoclose"=>"true", "tabindex"=>"1"));?>
        </div>  
        <!-- <div class="form-group row col-sm-12 col-md-4 col-lg-4 col-xl-4 ml-1">
            <?php echo form_label('Time', 'pa_time'); ?>
            <div class="input-group">
                <input name="pa_time" id="pa_time" type="text" class="form-control" tabindex="2" required data-provide="timepicker">
                <div class="input-group-append">
                    <span class="input-group-text"><i class="mdi mdi-clock-outline"></i></span>
                </div>
            </div>
        </div> -->
        <div class="form-group row col-sm-12 col-md-4 col-lg-4 col-xl-4 ml-1 pa_main">
            <?php echo form_label('Time', 'pa_time'); ?>
            <?php echo form_dropdown('pa_time', array('' => 'Select Date First') + $time_array, '', 'class="form-control" tabindex="3" required id="pa_time"'); ?>
        </div> 
        <div class="form-group row col-sm-12 col-md-4 col-lg-4 col-xl-4 ml-1 pa_main">
            <?php echo form_label('Doctor', 'pa_doctor'); ?>
            <?php echo form_dropdown('pa_doctor', array('' => 'Select Doctor') + $doctor_array, '', 'class="form-control" tabindex="3" required id="pa_doctor"'); ?>
        </div>  
        <div class="form-group row col-sm-12 col-md-4 col-lg-4 col-xl-4 ml-1 pa_main">
            <?php echo form_label('Product', 'pa_product'); ?>
            <?php echo form_dropdown('pa_product', array('' => 'Select Product') + $product_array, '', 'class="form-control" tabindex="4" required id="pa_product"'); ?>
        </div>  
        <div class="form-group row col-sm-12 col-md-4 col-lg-4 col-xl-4 ml-1 pa_main">
            <?php echo form_label('Rate', 'pa_rate'); ?>
            <?php echo form_input(array("name"=>"pa_rate", "id"=>"pa_rate", "class"=>"form-control", "required"=>"required", "readonly"=>"readonly"))?>  
            <?php echo form_input(array("name"=>"pa_gst", "id"=>"pa_gst", "class"=>"form-control", "type"=>"hidden"))?> 
        </div> 
           
        <?php if(!empty($can_presentation)) { // QA1 - Patient Appointment: Presentation - Add / Edit: Administrator ?>
        <div class="form-group row col-sm-12 col-md-4 col-lg-4 col-xl-4 ml-1 pa_main">
            <?php echo form_label('Presentation', 'presentation'); ?>
            <div class="custom-control custom-radio  custom-control-right ml-2"> 
                <input type="radio" id="p_img1" name="p_img_doc" class="custom-control-input p_img_doc" value="Old" checked>
                <label class="custom-control-label" for="p_img1">[ Old</label>
            </div>
            <div class="custom-control custom-radio custom-control-right">
                <input type="radio" id="p_img2" name="p_img_doc" class="custom-control-input p_img_doc"  value="New" >
                <label class="custom-control-label" for="p_img2">New Document</label> <label>&nbsp;]</label>
            </div>
            <?php echo form_input(array("name"=>"presentation[]", "id"=>"presentation", "class"=>"form-control", "disabled"=>"disabled", "required"=>"required", "data-parsley-required-message"=>"Please upload the presentation.", "type"=>"file", "tabindex"=>"5"))?>
        </div>
        <?php } ?>
        <?php if(!empty($can_edit_inout)) { // QA1 - Patient Appointment: In / Out - Edit: 6 (Edit form only) ?>
        <div class="form-group row col-sm-12 col-md-4 col-lg-4 col-xl-4 ml-1 pa_inout" style="display: none;">
            <?php echo form_label('In', 'pa_in_time'); ?>
            <?php echo form_input(array("name"=>"pa_in_time", "id"=>"pa_in_time", "class"=>"form-control", "type"=>"time", "disabled"=>"disabled"))?>
        </div>
        <div class="form-group row col-sm-12 col-md-4 col-lg-4 col-xl-4 ml-1 pa_inout" style="display: none;">
            <?php echo form_label('Out', 'pa_out_time'); ?>
            <?php echo form_input(array("name"=>"pa_out_time", "id"=>"pa_out_time", "class"=>"form-control", "type"=>"time", "disabled"=>"disabled"))?>
        </div>
        <?php } ?>
     
        <div class="row col-sm-12 col-md-12 col-lg-12 col-xl-12 ml-1 mt-1 mb-2">
            <?php echo form_button(array("type"=>"submit", "id"=>"submit", "class"=>"btn btn-primary waves-effect waves-light", "content"=>"Save", "tabindex"=>"6"));?>  
            <button class="btn btn-danger waves-effect waves-light ml-2" type="button" data-dismiss="modal" id="cancelForm" tabindex="7">Cancel</button>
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
                        <?php echo form_input(array("name"=>"pa_id", "id"=>"pa_id", "class"=>"form-control", "type"=>"hidden"))?>             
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
                                            /*#pa_time option[disabled] { color: #ee324d; font-weight: bold; }*/
                                            #pa_time option[disabled] { background-color: #1D89E4; color:#fff;  }
                                            #pa_time option span { float: right;  }
                                            #data_info tbody tr td:nth-child(1) { width:11%  }
                                            #data_info tbody tr td:nth-child(2) { width:15% }
                                            #data_info tbody tr td:nth-child(3) { width:10%; }  
                                            #data_info tbody tr td:nth-child(4) { width:10%; }  
                                            #data_info tbody tr td:nth-child(5) { width:10% }  
                                            #data_info tbody tr td:nth-child(6) { width:10% }  
                                            #data_info tbody tr td:nth-child(7) { width:10% } 
                                            #data_info tbody tr td:nth-child(8) { width:10% } 
                                            #data_info tbody tr td:nth-child(9) { width:10% } 
                                            #data_info tbody tr td:nth-child(10) { width:10% } 
                                            #data_info tbody tr td{overflow-wrap: break-word; white-space: normal;} 
                                            #data_info thead tr th:nth-child(1), #data_info tbody tr td:nth-child(1)
                                            { text-align: left; }
                                            .btn-sm { font-size: 12px !important; }
                                            .dic { padding: 5px 15px !important; font-size: 13px !important; }
                                        </style>
                                        <table id="data_info" class="table table-bordered dt-responsive nowrap">
                                            <thead>
                                                <tr>
                                                    <th>Date</th>
                                                    <th>Name</th> 
                                                    <th>Identification</th> 
                                                    <!-- <th>Doctor</th> --> 
                                                    <th>Time</th>  
                                                    <th>In</th>  
                                                    <th>Out</th>  
                                                    <?php if(!empty($can_view_feedback)) { // QA1: Feedback - View: Administrator ?>
                                                    <th>Feedback</th>
                                                    <?php } ?>
                                                    <th>Presentation</th>
                                                    <?php if(!empty($can_view_forward)) { // QA1: Forward - View: 6 ?>
                                                    <th>Forward</th>
                                                    <?php } ?>
                                                    <th>Action</th>   
                                                </tr>
                                            </thead>
                                            <tbody>
                                            </tbody>
                                        </table>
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
