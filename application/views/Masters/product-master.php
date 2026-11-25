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
                                                        <h5 class="modal-title mt-0 font-size-20"></h5>
                                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                            <span aria-hidden="true">&times;</span>
                                                        </button>
                                                    </div>
                                                    <div class="modal-body">
    <?php echo form_open('#', array('class'=>'custom-validation row', 'id'=>'form', 'enctype'=>'multipart/form-data', 'accept-charset'=>'utf-8')); ?>   
        <div class="form-group row col-sm-12 col-md-6 col-lg-6 col-xl-6 ml-1">
            <?php echo form_label('Vertical', 'v_id'); ?> 
            <?php echo form_dropdown('v_id', array('' => 'Select') + $vertical_array, '', 'class="form-control mr-2" tabindex="1" required id="v_id"'); ?> 
            <?php echo form_input(array("name"=>"p_id", "id"=>"p_id", "class"=>"form-control", "type"=>"hidden"))?> 
        </div> 
        <div class="form-group row col-sm-12 col-md-6 col-lg-6 col-xl-6 ml-1">
            <?php echo form_label('Name', 'p_name'); ?>
            <input type="text" class="form-control" name="p_name" id="p_name" required tabindex="2" > 
            <?php echo form_input(array("name"=>"sp_id", "id"=>"sp_id", "class"=>"form-control", "type"=>"hidden"))?>
        </div> 
        <div class="form-group row col-sm-12 col-md-6 col-lg-6 col-xl-6 ml-1">
            <?php echo form_label('Rate', 'p_price'); ?>
            <?php echo form_input(array("name"=>"p_price", "id"=>"p_price", "class"=>"form-control", "required"=>"required",  "data-parsley-type"=>"digits","tabindex"=>"3"));?> 
        </div> 
        <div class="form-group row col-sm-12 col-md-6 col-lg-6 col-xl-6 ml-1">
            <?php echo form_label('GST', 'p_gst'); ?>
            <?php echo form_input(array("name"=>"p_gst", "id"=>"p_gst", "class"=>"form-control", "required"=>"required",  "data-parsley-type"=>"digits","tabindex"=>"4"));?> 
        </div> 
        <div class="form-group row col-sm-12 col-md-6 col-lg-6 col-xl-6 ml-1">
            <?php echo form_label('Unit', 'p_unit'); ?>
            <?php echo form_input(array("name"=>"p_unit", "id"=>"p_unit", "class"=>"form-control", "required"=>"required", "tabindex"=>"5"));?> 
        </div>  
        <div class="form-group row col-sm-12 col-md-6 col-lg-6 col-xl-6 ml-1">
            <?php echo form_label('Order', 'p_qty'); ?>
            <?php echo form_input(array("name"=>"p_qty", "id"=>"p_qty", "class"=>"form-control", "required"=>"required",  "data-parsley-type"=>"digits","tabindex"=>"6"));?> 
        </div>
        <div class="form-group row col-sm-12 col-md-6 col-lg-6 col-xl-6 ml-1">
            <?php echo form_label('Personnel Rate', 'p_price2'); ?>
            <?php echo form_input(array("name"=>"p_price2", "id"=>"p_price2", "class"=>"form-control", "required"=>"required",  "data-parsley-type"=>"digits","tabindex"=>"7"));?> 
        </div>   
        <div class="row col-sm-12 col-md-12 col-lg-12 col-xl-12 ml-1 mt-1 mb-2">
            <?php echo form_button(array("type"=>"submit", "id"=>"submit", "class"=>"btn btn-primary waves-effect waves-light", "content"=>"Save", "tabindex"=>"8"));?>  
            <button class="btn btn-danger waves-effect waves-light ml-2" type="button" data-dismiss="modal" id="cancelForm" tabindex="9">Cancel</button>
        </div> 
    <?php echo form_close(); ?> 
                                                    </div>
                                                </div> 
                                            </div> 
                                        </div>     
                                        <style type="text/css">
                                            #data_info tbody tr td:nth-child(1) { width:20%  }
                                            #data_info tbody tr td:nth-child(2) { width:22% }
                                            #data_info tbody tr td:nth-child(3) { width:10% }
                                            #data_info tbody tr td:nth-child(4) { width:10% }  
                                            #data_info tbody tr td:nth-child(5) { width:7% }  
                                            #data_info tbody tr td:nth-child(6) { width:7% }  
                                            #data_info tbody tr td:nth-child(7) { width:10% }  
                                            #data_info tbody tr td:nth-child(8) { width:7% }  
                                            #data_info tbody tr td:nth-child(9) { width:5% }  
                                            #data_info tbody tr td{overflow-wrap: break-word; white-space: normal;} 
                                            #data_info thead tr th:nth-child(1), #data_info tbody tr td:nth-child(1)
                                            { text-align: left; } 
                                        </style> 
                                        <table id="data_info" class="table table-bordered dt-responsive nowrap">
                                            <thead>
                                                <tr>
                                                    <th>Vertical</th>                                                    
                                                    <th>Name</th>                                                    
                                                    <th>Personnel Rate</th> 
                                                    <th>Rate</th> 
                                                    <th>Unit</th>                                                    
                                                    <th>GST</th> 
                                                    <th>Order</th> 
                                                    <th>Status</th> 
                                                    <th class="text-center">Delete</th>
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
