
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
                                                        <h5 class="modal-title mt-0 font-size-20">Vision</h5>
                                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                            <span aria-hidden="true">&times;</span>
                                                        </button>
                                                    </div>
                                                    <div class="modal-body">
    <?php echo form_open('#', array('class'=>'custom-validation row', 'id'=>'form', 'enctype'=>'multipart/form-data', 'accept-charset'=>'utf-8')); ?>   
        <div class="form-group row col-sm-12 col-md-4 col-lg-4 col-xl-4 ml-1">
            <?php echo form_label('Left - Unaided', 'pa_v_left_unaided'); ?>
            <?php echo form_dropdown('pa_v_left_unaided', array('' => 'Select') + $vision1_array, '', 'class="form-control" tabindex="1" required id="pa_v_left_unaided"'); ?> 
            <?php echo form_input(array("name"=>"pa_id", "id"=>"pa_id", "class"=>"form-control", "type"=>"hidden"))?>
        </div>  

        <div class="form-group row col-sm-12 col-md-4 col-lg-4 col-xl-4 ml-1">
           <?php echo form_label('Left - Aided', 'pa_v_left_aided'); ?>
            <?php echo form_dropdown('pa_v_left_aided', array('' => 'Select') + $vision1_array, '', 'class="form-control" tabindex="2" required id="pa_v_left_aided"'); ?> 
        </div>    
        <div class="form-group row col-sm-12 col-md-4 col-lg-4 col-xl-4 ml-1">
           <?php echo form_label('Left - Near', 'pa_v_left_near'); ?>
            <?php echo form_dropdown('pa_v_left_near', array('' => 'Select') + $vision2_array, '', 'class="form-control" tabindex="3" required id="pa_v_left_near"'); ?> 
        </div>     
        <div class="form-group row col-sm-12 col-md-4 col-lg-4 col-xl-4 ml-1">
            <?php echo form_label('Left - Colour', 'pa_v_left_colour'); ?>
            <?php echo form_dropdown('pa_v_left_colour', ['' => 'Select', 'Yes' => 'Yes', 'No' => 'No'], '', 'class="form-control" tabindex="4" required id="pa_v_left_colour"'); ?>
        </div>  

		<!-- RIGHT EYE FIELDS -->
		<div class="form-group row col-sm-12 col-md-4 col-lg-4 col-xl-4 ml-1">
		    <?php echo form_label('Right - Unaided', 'pa_v_right_unaided'); ?>
		    <?php echo form_dropdown('pa_v_right_unaided', array('' => 'Select') + $vision1_array, '', 'class="form-control" tabindex="5" required id="pa_v_right_unaided"'); ?> 
		</div>

		<div class="form-group row col-sm-12 col-md-4 col-lg-4 col-xl-4 ml-1">
		    <?php echo form_label('Right - Aided', 'pa_v_right_aided'); ?>
		    <?php echo form_dropdown('pa_v_right_aided', array('' => 'Select') + $vision1_array, '', 'class="form-control" tabindex="6" required id="pa_v_right_aided"'); ?> 
		</div>

		<div class="form-group row col-sm-12 col-md-4 col-lg-4 col-xl-4 ml-1">
		    <?php echo form_label('Right - Near', 'pa_v_right_near'); ?>
		    <?php echo form_dropdown('pa_v_right_near', array('' => 'Select') + $vision2_array, '', 'class="form-control" tabindex="7" required id="pa_v_right_near"'); ?> 
		</div>

		<div class="form-group row col-sm-12 col-md-4 col-lg-4 col-xl-4 ml-1">
		    <?php echo form_label('Right - Colour', 'pa_v_right_colour'); ?>
		    <?php echo form_dropdown('pa_v_right_colour', ['' => 'Select', 'Yes' => 'Yes', 'No' => 'No'], '', 'class="form-control" tabindex="8" required id="pa_v_right_colour"'); ?>
		</div>

  <div class="row col-sm-12 col-md-12 col-lg-12 col-xl-12 ml-1 mt-1 mb-2">
            <?php echo form_button(array("type"=>"submit", "id"=>"submit", "class"=>"btn btn-primary waves-effect waves-light", "content"=>"Save", "tabindex"=>"4"));?>  
            <button class="btn btn-danger waves-effect waves-light ml-2" type="button" data-dismiss="modal" id="cancelForm" tabindex="5">Cancel</button>
        </div>
        
    <?php echo form_close(); ?> 
                                                    </div>
                                                </div> 
                                            </div> 
                                        </div>     
                                        <style type="text/css">
                                            .vision tbody tr td a { color: #0016A3 !important; }
                                            .vision tbody tr td a:hover { color: #FF165E !important; }
                                            #data_info_filter { margin-right: 0px !important; }
                                            #data_info tbody tr td:nth-child(1) { width:15%  }
                                            #data_info tbody tr td:nth-child(2) { width:25% }
                                            #data_info tbody tr td:nth-child(3) { width:10% }
                                            #data_info tbody tr td:nth-child(4) { width:10%; } 
                                            #data_info tbody tr td:nth-child(5) { width:10%; } 
                                            #data_info tbody tr td:nth-child(6) { width:10%; } 
                                            #data_info tbody tr td:nth-child(7) { width:10%; } 
                                            #data_info tbody tr td{overflow-wrap: break-word; white-space: normal;} 
                                            #data_info thead tr th:nth-child(1), #data_info tbody tr td:nth-child(1), 
                                            #data_info thead tr th:nth-child(6), #data_info tbody tr td:nth-child(6), 
                                            #data_info thead tr th:nth-child(7), #data_info tbody tr td:nth-child(7) { text-align: left; }
                                        </style>
                                        <table id="data_info" class="table table-bordered dt-responsive nowrap vision">
                                            <thead>
                                                <tr>
                                                    <th>Date</th>
                                                    <th>Name</th> 
                                                    <th>Identification</th> 
                                                    <th>Left - Unaided</th>
                                                    <th>Left - Aided</th> 
                                                    <th>Left - Near</th>
                                                    <th>Left - Colour</th>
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
</body>
</html>
