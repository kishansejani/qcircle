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
                                            <div class="modal-dialog modal-md modal-dialog-centered">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title mt-0 font-size-20">Pulses - Quality</h5>
                                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                            <span aria-hidden="true">&times;</span>
                                                        </button>
                                                    </div>
                                                    <div class="modal-body">
    <?php echo form_open('#', array('class'=>'custom-validation row', 'id'=>'form', 'enctype'=>'multipart/form-data', 'accept-charset'=>'utf-8')); ?>
        <?php echo form_input(array("name"=>"pq_id", "id"=>"pq_id", "type"=>"hidden")); ?>     
        <div class="form-group row col-sm-12 col-md-4 col-lg-4 col-xl-4 ml-1">
            <?php echo form_label('Clean', 'pq_clean'); ?>
            <?php echo form_dropdown('pq_clean', array('Yes' => 'Yes', 'No' => 'No'), '', 'class="form-control" required id="pq_clean", "tabindex"=>"1"'); ?>
        </div>  
        <div class="form-group row col-sm-12 col-md-4 col-lg-4 col-xl-4 ml-1">
            <?php echo form_label('Seal', 'pq_seal'); ?>
            <?php echo form_dropdown('pq_seal', array('Yes' => 'Yes', 'No' => 'No'), '', 'class="form-control" required id="pq_seal", "tabindex"=>"2"'); ?>
        </div> 

        <div class="form-group row col-sm-12 col-md-4 col-lg-4 col-xl-4 ml-1">
            <?php echo form_label('Colour', 'pq_colour'); ?> 
            <?php echo form_dropdown('pq_colour', array('Yes' => 'Yes', 'No' => 'No'), '', 'class="form-control" required id="pq_colour", "tabindex"=>"3"'); ?>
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
                                            #data_info tbody tr td:nth-child(1) { width:10%  }
                                            #data_info tbody tr td:nth-child(2) { width:10% }
                                            #data_info tbody tr td:nth-child(3) { width:10% }
                                            #data_info tbody tr td:nth-child(4) { width:10%; }  
                                            #data_info tbody tr td:nth-child(5) { width:20% }  
                                            #data_info tbody tr td:nth-child(6) { width:10% }  
                                            #data_info tbody tr td{overflow-wrap: break-word; white-space: normal;} 
                                            #data_info thead tr th:nth-child(1), #data_info tbody tr td:nth-child(1), #data_info thead tr th:nth-child(5), #data_info tbody tr td:nth-child(5) { text-align: left; }
                                        </style>
                                        <table id="data_info" class="table table-bordered dt-responsive nowrap">
                                            <thead>
                                                <tr>
                                                    <!-- <th>No.</th> -->
                                                    <th>Date</th>
                                                    <th>Clean</th>
                                                    <th>Seal</th>
                                                    <th>Colour</th>
<?php if(rule_can_view('4')) { /* QB2 - Pulses - Quality: Verification is viewed by employee 4 (and the Administrator) */ ?>
                                                    <th>Verification</th>
<?php } ?>
<?php if(rule_can_change('31') || rule_can_view('Administrator')) { /* Edit: employee 31; Delete: Administrator */ ?>
                                                    <th>Action</th>
<?php } ?>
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
        // QB2 - Pulses - Quality: Add by a Producer; Action column (Edit by employee 31, Delete by the Administrator).
        var QUALITY_CAN_ADD = <?php echo rule_can_change('Producer - Administrator') ? 'true' : 'false'; ?>;
        var QUALITY_HAS_ACTION = <?php echo (rule_can_change('31') || rule_can_view('Administrator')) ? 'true' : 'false'; ?>;
    </script>
    <?php $this->load->view('include/footer'); ?>
</body>
</html>
