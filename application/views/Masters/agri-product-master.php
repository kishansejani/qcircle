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
            <?php echo form_label('Name', 'sp_name'); ?>
            <input type="text" class="form-control" name="sp_name" id="sp_name" required tabindex="1" > 
            <?php echo form_input(array("name"=>"sp_id", "id"=>"sp_id", "class"=>"form-control", "type"=>"hidden"))?>
        </div> 
        <div class="form-group row col-sm-12 col-md-12 col-lg-12col-xl-12 ml-1">
            <?php echo form_label('Rate', 'sp_price'); ?>
            <?php echo form_input(array("name"=>"sp_price", "id"=>"sp_price", "class"=>"form-control", "required"=>"required", "tabindex"=>"2"));?> 
        </div> 
        <div class="form-group row col-sm-12 col-md-12 col-lg-12col-xl-12 ml-1">
            <?php echo form_label('GST', 'sp_gst'); ?>
            <?php echo form_input(array("name"=>"sp_gst", "id"=>"sp_gst", "class"=>"form-control", "required"=>"required", "tabindex"=>"2"));?> 
        </div> 
        <div class="form-group row col-sm-12 col-md-12 col-lg-12col-xl-12 ml-1">
            <?php echo form_label('Unit', 'sp_unit'); ?>
            <?php echo form_input(array("name"=>"sp_unit", "id"=>"sp_unit", "class"=>"form-control", "required"=>"required", "tabindex"=>"3"));?> 
        </div> 
        <!-- <div class="form-group row col-sm-12 col-md-12 col-lg-12col-xl-12 ml-1">
            <?php echo form_label('Vertical', 'p_type'); ?>
            <?php echo form_input(array("name"=>"p_type", "id"=>"p_type", "class"=>"form-control", "required"=>"required", "tabindex"=>"4"));?> 
        </div>  -->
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
                                            #data_info tbody tr td:nth-child(1) { width:25%  }
                                            #data_info tbody tr td:nth-child(2) { width:10% }
                                            #data_info tbody tr td:nth-child(3) { width:10% }
                                            /*#data_info tbody tr td:nth-child(4) { width:20%; }  */
                                            #data_info tbody tr td:nth-child(4) { width:10% }  
                                            #data_info tbody tr td:nth-child(5) { width:10% }  
                                            #data_info tbody tr td:nth-child(6) { width:10% }  
                                            #data_info tbody tr td{overflow-wrap: break-word; white-space: normal;} 
                                            #data_info thead tr th:nth-child(1), #data_info tbody tr td:nth-child(1)
                                            { text-align: left; } 
                                        </style> 
                                        <table id="data_info" class="table table-bordered dt-responsive nowrap">
                                            <thead>
                                                <tr>
                                                    <th>Name</th>                                                    
                                                    <th>Unit</th>
                                                    <th>Rate</th> 
                                                    <th>GST</th> 
                                                    <!-- <th>Vertical</th>  -->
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
