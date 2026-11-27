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
                                                        <h5 class="modal-title mt-0 font-size-20">Optical Delivery</h5>
                                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                            <span aria-hidden="true">&times;</span>
                                                        </button>
                                                    </div>
                                                    <div class="modal-body">
    <?php echo form_open('#', array('class'=>'custom-validation row', 'id'=>'form', 'enctype'=>'multipart/form-data', 'accept-charset'=>'utf-8')); ?>   
        <div class="form-group row col-sm-12 col-md-3 col-lg-3 col-xl-3 ml-1">
            <?php echo form_label('Frame', 'p_od_frame'); ?>
            <?php echo form_dropdown('p_od_frame', array('' => 'Select', 'Yes' => 'Yes', 'No' => 'No'), '', 'class="form-control" required id="p_od_frame" tabindex="1"'); ?> 
            <?php echo form_input(array("name"=>"pa_id", "id"=>"pa_id", "class"=>"form-control", "type"=>"hidden"))?>  
        </div>  
        <div class="form-group row col-sm-12 col-md-3 col-lg-3 col-xl-3 ml-1">
            <?php echo form_label('Lens I', 'p_od_lens1'); ?>
            <?php echo form_dropdown('p_od_lens1', array('' => 'Select', 'Yes' => 'Yes', 'No' => 'No'), '', 'class="form-control" required id="p_od_lens1" tabindex="2"'); ?> 
        </div> 
        <div class="form-group row col-sm-12 col-md-3 col-lg-3 col-xl-3 ml-1">
            <?php echo form_label('Lens II', 'p_od_lens2'); ?>
            <?php echo form_dropdown('p_od_lens2', array('' => 'Select', 'Yes' => 'Yes', 'No' => 'No'), '', 'class="form-control" required id="p_od_lens2" tabindex="3"'); ?>
        </div>   
        <div class="form-group row col-sm-12 col-md-3 col-lg-3 col-xl-3 ml-1">
            <?php echo form_label('Fitting', 'p_od_fitting'); ?>
            <?php echo form_dropdown('p_od_fitting', array('' => 'Select', 'Yes' => 'Yes', 'No' => 'No'), '', 'class="form-control" required id="p_od_fitting" tabindex="4"'); ?>
        </div>    
        <div class="form-group row col-sm-12 col-md-3 col-lg-3 col-xl-3 ml-1">
            <?php echo form_label('Quality', 'p_od_quality'); ?>
            <?php echo form_dropdown('p_od_quality', array('' => 'Select', 'Yes' => 'Yes', 'No' => 'No'), '', 'class="form-control" required id="p_od_quality" tabindex="5"'); ?> 
        </div>    
        <div class="form-group row col-sm-12 col-md-3 col-lg-3 col-xl-3 ml-1">
            <?php echo form_label('Mail I', 'p_od_mail1'); ?>
            <?php echo form_dropdown('p_od_mail1', array('' => 'Select', 'Yes' => 'Yes', 'No' => 'No'), '', 'class="form-control" required id="p_od_mail1" tabindex="6"'); ?>
        </div>    
        <div class="form-group row col-sm-12 col-md-3 col-lg-3 col-xl-3 ml-1 mail_div">
            <?php echo form_label('Mail II [Rate]', 'p_od_mail2'); ?>
            <?php echo form_input(array("name"=>"p_od_mail2", "id"=>"p_od_mail2", "class"=>"form-control", "required"=>"required", "data-parsley-type"=>"digits", "tabindex"=>"7"))?> 
        </div>    
        <div class="form-group row col-sm-12 col-md-3 col-lg-3 col-xl-3 ml-1">
            <?php echo form_label('Accept', 'p_od_accept'); ?>
            <?php echo form_dropdown('p_od_accept', array('' => 'Select', 'Yes' => 'Yes', 'No' => 'No'), '', 'class="form-control" required id="p_od_accept" tabindex="8"'); ?>
        </div>   
        <div class="form-group row col-sm-12 col-md-3 col-lg-3 col-xl-3 ml-1" style="display: none;">
            <?php echo form_label('Delivery I', 'p_od_delivery1'); ?>
            <?php echo form_dropdown('p_od_delivery1', array('' => 'Select', 'Yes' => 'Yes', 'No' => 'No'), '', 'class="form-control" id="p_od_delivery1" '); ?>
        </div>   
        <div class="form-group row col-sm-12 col-md-3 col-lg-3 col-xl-3 ml-1 mail_div">
            <?php echo form_label('Logistic', 'p_od_logistic'); ?>
            <?php echo form_dropdown('p_od_logistic', array('' => 'Select', 'Yes' => 'Yes', 'No' => 'No'), '', 'class="form-control" required id="p_od_logistic" tabindex="10"'); ?>
        </div>  

        <div class="row col-sm-12 col-md-12 col-lg-12 col-xl-12 ml-1 mt-1 mb-2">
            <?php echo form_button(array("type"=>"submit", "id"=>"submit", "class"=>"btn btn-primary waves-effect waves-light", "content"=>"Save", "tabindex"=>"12"));?>  
            <button class="btn btn-danger waves-effect waves-light ml-2" type="button" data-dismiss="modal" id="cancelForm" tabindex="13">Cancel</button>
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
                                            #data_info tbody tr td:nth-child(2) { width:15% }
                                            #data_info tbody tr td:nth-child(3) { width:10% }
                                            #data_info tbody tr td:nth-child(4) { width:15%; }  
                                            #data_info tbody tr td:nth-child(5) { width:7% }  
                                            #data_info tbody tr td:nth-child(6) { width:8% }  
                                            #data_info tbody tr td:nth-child(7) { width:10% } 
                                            #data_info tbody tr td:nth-child(8) { width:10% } 
                                            #data_info tbody tr td:nth-child(9) { width:10% } 
                                            #data_info tbody tr td:nth-child(10) { width:5% } 
                                            #data_info tbody tr td{overflow-wrap: break-word; white-space: normal;} 
                                            #data_info thead tr th:nth-child(1), #data_info tbody tr td:nth-child(1), #data_info thead tr th:nth-child(9), #data_info tbody tr td:nth-child(9) { text-align: left; }
                                        </style>
                                        <table id="data_info" class="table table-bordered dt-responsive nowrap">
                                            <thead>
                                                <tr> 
                                                    <th>Date</th>
                                                    <th>Name</th>
                                                    <th>Identification</th>
                                                    <?php if(rule_can_view('5')) { // Contact: View "5" (QA15 - Optical Delivery) ?><th>Contact</th><?php } ?>
                                                    <th>Frame</th>
                                                    <!-- <th>Mail II</th>  -->
                                                    <th>Accept</th>
                                                    <th>Delivery II</th>
                                                    <?php if(rule_can_view('Administrator')) { // Feedback: View "Administrator" ?><th>Feedback</th><?php } ?>
                                                    <?php if(rule_can_view('5')) { // Conversion: View "5" ?><th>Conversion</th><?php } ?>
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
