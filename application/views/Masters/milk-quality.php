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
                                                        <h5 class="modal-title mt-0 font-size-20">Milk - Quality</h5>
                                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                            <span aria-hidden="true">&times;</span>
                                                        </button>
                                                    </div>
                                                    <div class="modal-body">
    <?php echo form_open('#', array('class'=>'custom-validation row', 'id'=>'form', 'enctype'=>'multipart/form-data', 'accept-charset'=>'utf-8')); ?>
        <?php echo form_input(array("name"=>"mq_id", "id"=>"mq_id", "type"=>"hidden")); ?>  
        <div class="form-group row col-sm-12 col-md-4 col-lg-4 col-xl-4 ml-0 mr-1 pr-0">
            <?php echo form_label('Fat', 'mq_fat'); ?>
            <?php echo form_input(array("name"=>"mq_fat", "id"=>"mq_fat", "class"=>"form-control", "required"=>"required", "data-parsley-type"=>"number", "tabindex"=>"1"))?> 
        </div>  
        <div class="form-group row col-sm-12 col-md-4 col-lg-4 col-xl-4 ml-0 mr-1">
            <?php echo form_label('Taste', 'mq_taste'); ?>
            <?php echo form_dropdown('mq_taste', array('Yes' => 'Yes', 'No' => 'No'), '', 'class="form-control" required id="mq_taste", "tabindex"=>"2"'); ?>
        </div> 

        <div class="form-group row col-sm-12 col-md-4 col-lg-4 col-xl-4 ml-1">
            <?php echo form_label('Smell', 'mq_smell'); ?> 
            <?php echo form_dropdown('mq_smell', array('Yes' => 'Yes', 'No' => 'No'), '', 'class="form-control" required id="mq_smell", "tabindex"=>"3"'); ?>
        </div>  
        <div class="form-group row col-sm-12 col-md-4 col-lg-4 col-xl-4 ml-0 mr-1 pr-0">
            <?php echo form_label('Colour', 'mq_colour'); ?>
            <?php echo form_dropdown('mq_colour', array('Yes' => 'Yes', 'No' => 'No'), '', 'class="form-control" required id="mq_colour", "tabindex"=>"4"'); ?>
        </div>  
        <div class="form-group row col-sm-12 col-md-4 col-lg-4 col-xl-4 ml-0 mr-1">
            <?php echo form_label('Viscosity', 'mq_viscosity'); ?>
            <?php echo form_dropdown('mq_viscosity', array('Yes' => 'Yes', 'No' => 'No'), '', 'class="form-control" required id="mq_viscosity", "tabindex"=>"5"'); ?>
        </div> 
        <div class="form-group row col-sm-12 col-md-4 col-lg-4 col-xl-4 ml-1">
            <?php echo form_label('Clean', 'mq_clean'); ?>
            <?php echo form_dropdown('mq_clean', array('Yes' => 'Yes', 'No' => 'No'), '', 'class="form-control" required id="mq_clean", "tabindex"=>"6"'); ?>
        </div>  
        <div class="form-group row col-sm-12 col-md-4 col-lg-4 col-xl-4 ml-0 mr-1 pr-0">
            <?php echo form_label('Seal', 'mq_seal'); ?>
            <?php echo form_dropdown('mq_seal', array('Yes' => 'Yes', 'No' => 'No'), '', 'class="form-control" required id="mq_seal", "tabindex"=>"7"'); ?>
        </div>   
        <div class="row col-sm-12 col-md-12 col-lg-12 col-xl-12 ml-1 mt-1 mb-2">
            <?php echo form_button(array("type"=>"submit", "id"=>"submit", "class"=>"btn btn-primary waves-effect waves-light", "content"=>"Save", "tabindex"=>"8"));?>  
            <button class="btn btn-danger waves-effect waves-light ml-2" type="button" data-dismiss="modal" id="cancelForm" tabindex="5">Cancel</button>
        </div> 
    <?php echo form_close(); ?> 
                                                    </div>
                                                </div> 
                                            </div> 
                                        </div>     
                                        <style type="text/css">
                                            #data_info tbody tr td:nth-child(1) { width:10%  }
                                            #data_info tbody tr td:nth-child(2) { width:8% }
                                            #data_info tbody tr td:nth-child(3) { width:8% }
                                            #data_info tbody tr td:nth-child(4) { width:8%; }  
                                            #data_info tbody tr td:nth-child(5) { width:8% }  
                                            #data_info tbody tr td:nth-child(6) { width:8% }  
                                            #data_info tbody tr td:nth-child(7) { width:8% } 
                                            #data_info tbody tr td:nth-child(8) { width:8% } 
                                            #data_info tbody tr td:nth-child(9) { width:22% } 
                                            #data_info tbody tr td:nth-child(10){ width:8% } 
                                            #data_info tbody tr td{overflow-wrap: break-word; white-space: normal;} 
                                            #data_info thead tr th:nth-child(1), #data_info tbody tr td:nth-child(1), #data_info thead tr th:nth-child(9), #data_info tbody tr td:nth-child(9) { text-align: left; }
                                        </style>
                                        <table id="data_info" class="table table-bordered dt-responsive nowrap">
                                            <thead>
                                                <tr>
                                                    <!-- <th>No.</th> -->
                                                    <th>Date</th>
                                                    <th>Fat</th>
                                                    <th>Taste</th>
                                                    <th>Smell</th>
                                                    <th>Colour</th>
                                                    <th>Viscosity</th> 
                                                    <th>Clean</th> 
                                                    <th>Seal</th>  
<?php if(rule_can_view('4')) { /* QB3 - Milk - Quality: Verification is viewed by employee 4 (and the Administrator) */ ?>
                                                    <th>Verification</th>
<?php } ?>
<?php if(rule_can_change('30') || rule_can_view('Administrator')) { /* Edit: employee 30; Delete: Administrator */ ?>
                                                    <th>Action</th>
<?php } ?>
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
    <script>
        // QB3 - Milk - Quality: Add by a Producer; Action column (Edit by employee 30, Delete by the Administrator).
        var QUALITY_CAN_ADD = <?php echo rule_can_change('Producer - Administrator') ? 'true' : 'false'; ?>;
        var QUALITY_HAS_ACTION = <?php echo (rule_can_change('30') || rule_can_view('Administrator')) ? 'true' : 'false'; ?>;
    </script>
    <?php $this->load->view('include/footer'); ?>
</body>
</html>
