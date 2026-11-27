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
                                                        <h5 class="modal-title mt-0 font-size-20">Intraocular Pressure</h5>
                                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                            <span aria-hidden="true">&times;</span>
                                                        </button>
                                                    </div>
                                                    <div class="modal-body">
    <?php echo form_open('#', array('class'=>'custom-validation row', 'id'=>'form', 'enctype'=>'multipart/form-data', 'accept-charset'=>'utf-8')); ?>  

        <div class="form-group row col-sm-12 col-md-6 col-lg-6 col-xl-6 ml-1">
            <?php echo form_label('Intraocular Pressure - Left', 'pa_ip_left'); ?> 
            <?php // QA2 - Intraocular Pressure: Left / Right editable by employee 0002 only. ?>
            <?php echo form_dropdown('pa_ip_left', array('' => 'Select') + $intraocular_pressure_array, '', 'class="form-control mr-2" tabindex="2" id="pa_ip_left" '.(!empty($can_edit_ip) ? 'required' : 'disabled')); ?> 
            <?php echo form_input(array("name"=>"ip_id", "id"=>"ip_id", "class"=>"form-control", "type"=>"hidden"))?> 
        </div>  
        <div class="form-group row col-sm-12 col-md-6 col-lg-6 col-xl-6 ml-1">
            <?php echo form_label('Intraocular Pressure - Right', 'pa_ip_right'); ?>
            <?php echo form_dropdown('pa_ip_right', array('' => 'Select') + $intraocular_pressure_array, '', 'class="form-control mr-1" tabindex="2" id="pa_ip_right" '.(!empty($can_edit_ip) ? 'required' : 'disabled')); ?>  
        </div>  

        <div class="form-group row col-sm-12 col-md-6 col-lg-6 col-xl-6 ml-1">
            <?php echo form_label('Manual', 'pa_ip_manual'); ?>
            <?php echo form_dropdown('pa_ip_manual', array('' => 'Select', 'Yes' => 'Yes', 'No' => 'No'), '', 'class="form-control  mr-2" required id="pa_ip_manual" tabindex="4"'); ?>  
        </div>  


        <div class="form-group row col-sm-12 col-md-6 col-lg-6 col-xl-6 ml-1 manual_div">
            <?php echo form_label('Intraocular Pressure - Manual - Left', 'pa_ip_m_left'); ?> 
            <?php echo form_dropdown('pa_ip_m_left', array('' => 'Select') + $intraocular_pressure_array, '', 'class="form-control mr-1" tabindex="2"  id="pa_ip_m_left"'); ?>  
        </div>  
        <div class="form-group row col-sm-12 col-md-6 col-lg-6 col-xl-6 ml-1 manual_div">
            <?php echo form_label('Intraocular Pressure - Manual - Right', 'pa_ip_m_right'); ?>
            <?php echo form_dropdown('pa_ip_m_right', array('' => 'Select') + $intraocular_pressure_array, '', 'class="form-control mr-2" tabindex="2" id="pa_ip_m_right"'); ?>  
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
                                            /*#data_info_wrapper { width: 60%; }*/
                                            .intra-pre tbody tr td a { color: #0016A3 !important; }
                                            .intra-pre tbody tr td a:hover { color: #FF165E !important; }
                                            #data_info_filter { margin-right: 0px !important; }
                                            #data_info tbody tr td:nth-child(1) { width:10%  }
                                            #data_info tbody tr td:nth-child(2) { width:14% }
                                            #data_info tbody tr td:nth-child(3) { width:10% }
                                            #data_info tbody tr td:nth-child(4) { width:14% }
                                            #data_info tbody tr td:nth-child(5) { width:14%; } 
                                            #data_info tbody tr td:nth-child(6) { width:10%; } 
                                            #data_info tbody tr td:nth-child(7) { width:14%; } 
                                            #data_info tbody tr td:nth-child(8) { width:14%; } 
                                            #data_info tbody tr td{overflow-wrap: break-word; white-space: normal;} 
                                            #data_info thead tr th:nth-child(1), #data_info tbody tr td:nth-child(1) { text-align: left; }
                                            #data_info thead tr th:nth-child(4), #data_info tbody tr td:nth-child(4), 
                                            #data_info thead tr th:nth-child(5), #data_info tbody tr td:nth-child(5), 
                                            #data_info thead tr th:nth-child(6), #data_info tbody tr td:nth-child(6), 
                                            #data_info thead tr th:nth-child(7), #data_info tbody tr td:nth-child(7), 
                                            #data_info thead tr th:nth-child(8), #data_info tbody tr td:nth-child(8)

                                            { text-align: center; }
                                        </style>
                                        <table id="data_info" class="table table-bordered dt-responsive nowrap intra-pre">
                                            <thead>
                                                <tr>
                                                    <!-- <th>No.</th> -->
                                                    <th>Date</th>
                                                    <th>Name</th> 
                                                    <th>Identification</th> 
                                                    <th>Intraocular Pressure - Left</th>
                                                    <th>Intraocular Pressure - Right</th> 
                                                    <th>Manual</th>
                                                    <th>Intraocular Pressure - Manual - Left</th>
                                                    <th>Intraocular Pressure - Manual - Right</th> 
                                                    <!-- <th>Remarks</th> -->
                                                    <!-- <th>Status</th> -->
                                                    <!-- <th class="text-center">Action</th> -->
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
