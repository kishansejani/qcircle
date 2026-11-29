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
                                        <div class="modal fade bs-example-modal-md blood-test" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true">
                                            <div class="modal-dialog modal-md  modal-dialog-centered">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title mt-0 font-size-20"></h5>
                                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                            <span aria-hidden="true">&times;</span>
                                                        </button>
                                                    </div>
                                                    <div class="modal-body">
    <?php echo form_open('#', array('class'=>'custom-validation row', 'id'=>'form', 'enctype'=>'multipart/form-data', 'accept-charset'=>'utf-8')); ?>   
        <div class="form-group row col-sm-12 col-md-12 col-lg-12 col-xl-12  ml-1">
            <?php echo form_label('Name', 'pa_id'); ?>    
            <?php echo form_dropdown('pa_id', array('' => 'Select') + $user_array, '', 'class="form-control mr-2" tabindex="1" required id="pa_id"'); ?>    
        </div>
        <div class="form-group row col-sm-12 col-md-12 col-lg-12 col-xl-12  ml-1">
            <?php echo form_label('Product', 'bt_test'); ?>    
            <?php echo form_dropdown('bt_test', array('' => 'Select') + $product_array, '', 'class="form-control mr-2" tabindex="1" required id="bt_test"'); ?>    
            <?php echo form_input(array("name"=>"bt_id", "id"=>"bt_id", "class"=>"form-control", "type"=>"hidden"))?> 
        </div> 
        <div class="form-group row col-sm-12 col-md-6 col-lg-6 col-xl-6 ml-1">
            <?php echo form_label('Rate', 'bt_price'); ?>
            <?php echo form_input(array("name"=>"bt_price", "id"=>"bt_price", "class"=>"form-control", "required"=>"required", "readonly"=>"readonly"));?>
            <?php echo form_input(array("name"=>"bt_gst", "id"=>"bt_gst", "class"=>"form-control", "type"=>"hidden"))?> 
        </div>  
        <div class="form-group row col-sm-12 col-md-6 col-lg-6 col-xl-6  ml-1">
            <?php echo form_label('Accept', 'bt_accept'); ?>
            <?php echo form_dropdown('bt_accept', array('' => 'Select', 'Yes' => 'Yes', 'No' => 'No'), '', 'class="form-control" required id="bt_accept" tabindex="7"'); ?>   
        </div> 
        <div class="form-group row col-sm-12 col-md-12 col-lg-12 col-xl-12  ml-1">
            <?php echo form_label('Report', 'bt_report'); ?> 
            <?php echo form_input(array("name"=>"bt_report[]", "id"=>"bt_report", "class"=>"form-control mr-2", "style"=>"height:43px", "type"=>"file", "required"=>"required", "tabindex"=>"11"))?> 
            <?php echo form_input(array("name"=>"get_bt_report", "id"=>"get_bt_report", "type"=>"hidden"))?>
            <small class="text-muted bt_report_hint" style="display: none;">Report can be uploaded only after the customer accepts.</small>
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
                                            .diagnosis-test-tbl tbody tr td a.add_btn i { font-size: 20px;  margin-left:5px; cursor: pointer;}
                                            .diagnosis-test-tbl tbody tr td a { color: #0016A3 !important; }
                                            .diagnosis-test-tbl tbody tr td a:hover { color: #FF165E !important; }
                                            /*#data_info_filter { margin-right: 0px !important; }*/
                                            #data_info tbody tr td:nth-child(1) { width:10%  }
                                            #view_details_div #view-details-table-2 tr th:nth-child(1), #view_details_div #view-details-table-2 tr td:nth-child(1) { width:20%; text-align:left;  }
                                            #view_details_div #view-details-table-2 tr th:nth-child(2), #view_details_div #view-details-table-2 tr td:nth-child(2) { width:40%; text-align:left;  }
                                            #view_details_div #view-details-table-2 tr th:nth-child(3), #view_details_div #view-details-table-2 tr td:nth-child(3) { width:20%; text-align:right; padding-right:10px !important; }
                                            #view_details_div #view-details-table-2 tr th:nth-child(4), #view_details_div #view-details-table-2 tr td:nth-child(4) { width:20%; text-align:center;  }
                                            
                                            #data_info thead tr th:nth-child(1), #data_info tbody tr td:nth-child(1) { width:10%; text-align: left; }
                                            #data_info thead tr th:nth-child(2), #data_info tbody tr td:nth-child(2) { width:18%; text-align: left;  }
                                            #data_info thead tr th:nth-child(3), #data_info tbody tr td:nth-child(3) { width:10%; text-align: left;  }
                                            #data_info thead tr th:nth-child(4), #data_info tbody tr td:nth-child(4) { width:18%; text-align: left;  }
                                            #data_info thead tr th:nth-child(5), #data_info tbody tr td:nth-child(5) { width:10%; text-align: left;  }
                                            #data_info thead tr th:nth-child(6), #data_info tbody tr td:nth-child(6) { width:8%; text-align: left;  }
                                            #data_info thead tr th:nth-child(7), #data_info tbody tr td:nth-child(7) { width:8%; text-align: left;  }
                                            #data_info thead tr th:nth-child(8), #data_info tbody tr td:nth-child(8) { width:8%; text-align: center;  }
                                            #data_info thead tr th:nth-child(9), #data_info tbody tr td:nth-child(9) { width:8%; text-align: center;  }

                                             
                                            #data_info tbody tr td{overflow-wrap: break-word; white-space: normal;}  

                                            .view_prescription i { width: 30px; font-size: 20px; color: #475F7B; }
                                        </style>
                                        <table id="data_info" class="table table-bordered dt-responsive diagnosis-test-tbl" data-can-add="<?php echo rule_can_change('Doctor - 7 - Administrator') ? 1 : 0; // QA11 - Blood Collection: Add ?>">
                                            <thead>
                                                <tr>
                                                    <th>Date</th>
                                                    <th>Name</th>
                                                    <th>Identification</th>
                                                    <th>Product</th>
                                                    <th>Rate</th>
                                                    <th>Accept</th> 
                                                    <th>Feedback</th> 
                                                    <th>Report</th>  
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

<button id="feedback-btn" data-toggle="modal" data-target=".feedback_modal" style="visibility: hidden;"></button>
<div class="modal fade bs-example-modal-md feedback_modal" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-sm modal-dialog-centered">
        <div class="modal-content"> 
            <div class="modal-body">
                <?php echo form_open('#', array('class'=>'custom-validation row', 'id'=>'form1', 'enctype'=>'multipart/form-data', 'accept-charset'=>'utf-8')); ?>  
                    <div class="form-group row col-sm-12 col-md-12 col-lg-12 col-xl-12 ml-1">
                        <label for="bt_feedback" style="width: 100%;">Give Your Feedback</label>
                        <?php echo form_input(array("name"=>"bt_feedback", "id"=>"bt_feedback", "class"=>"rating-tooltip", "type"=>"hidden", "data-filled"=>"mdi mdi-star text-primary", "data-empty"=>"mdi mdi-star-outline text-muted", "tabindex"=>"5"))?>
                        <?php echo form_input(array("name"=>"bt_id", "id"=>"bt_id", "class"=>"form-control", "type"=>"hidden"))?>             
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
