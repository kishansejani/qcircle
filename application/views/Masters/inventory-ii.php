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
                                            <div class="modal-dialog modal-sm modal-dialog-centered">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title mt-0 font-size-20"></h5>
                                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                            <span aria-hidden="true">&times;</span>
                                                        </button>
                                                    </div>
                                                    <div class="modal-body">
    <?php echo form_open('#', array('class'=>'custom-validation row', 'id'=>'form', 'enctype'=>'multipart/form-data', 'accept-charset'=>'utf-8')); ?>   
        <div class="form-group row col-sm-12 col-md-12 col-lg-12 col-xl-12 ml-1">
            <?php echo form_label('Product', 'i2_product'); ?>
            <input type="text" class="form-control" name="i2_product" id="i2_product" required tabindex="1" > 
            <?php echo form_input(array("name"=>"i2_id", "id"=>"i2_id", "type"=>"hidden")); ?>
        </div> 
        <div class="form-group row col-sm-12 col-md-12 col-lg-12col-xl-12 ml-1">
            <?php echo form_label('Location', 'i2_location'); ?>
            <?php echo form_input(array("name"=>"i2_location", "id"=>"i2_location", "class"=>"form-control", "required"=>"required", "tabindex"=>"2"));?> 
        </div> 
        <div class="form-group row col-sm-12 col-md-12 col-lg-12col-xl-12 ml-1">
            <?php echo form_label('Personnel', 'i2_personnel'); ?>
            <?php echo form_dropdown('i2_personnel', array('' => 'Select Personnel') + $stakeholder_array, '', 'class="form-control" tabindex="3" required id="i2_personnel"'); ?>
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
                                            #data_info_wrapper { width: 70%; }
                                            #data_info tbody tr td:nth-child(1) { width:20%  }
                                            #data_info tbody tr td:nth-child(2) { width:20% }
                                            #data_info tbody tr td:nth-child(3) { width:20% }
                                            #data_info tbody tr td:nth-child(4) { width:10%; }  
                                            #data_info tbody tr td{overflow-wrap: break-word; white-space: normal;} 
                                            #data_info thead tr th:nth-child(1), #data_info tbody tr td:nth-child(1),
                                            #data_info thead tr th:nth-child(3), #data_info tbody tr td:nth-child(3)
                                            { text-align: left; } 
                                        </style> 
                                        <table id="data_info" class="table table-bordered dt-responsive nowrap">
                                            <thead>
                                                <tr>
                                                    <th>Product</th>                                                    
                                                    <th>Location</th>
<?php if(rule_can_view('Administrator')) { /* Q15 - Inventory II: Personnel and Delete are viewed by the Administrator */ ?>
                                                    <th>Personnel</th>  
                                                    <th class="text-center">Action</th>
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
        // Q15 - Inventory II: Add / Edit / Delete by the Administrator; Personnel / Action columns only for the Administrator.
        var INV2_CAN_ADD = <?php echo rule_can_change('Administrator') ? 'true' : 'false'; ?>;
        var INV2_HAS_ACTION = <?php echo rule_can_view('Administrator') ? 'true' : 'false'; ?>;
    </script>
    <?php $this->load->view('include/footer'); ?>  
</body>
</html>
