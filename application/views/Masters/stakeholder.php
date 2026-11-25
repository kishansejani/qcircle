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
                                    <!-- <a href="<?php echo base_url('manage-stakeholder'); ?>" class="btn btn-secondary waves-effect waves-light" id="cb-add">Manage Stake Holder</a>  -->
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
        <div class="form-group row col-sm-12 col-md-8 col-lg-8 col-xl-8 ml-1">
            <?php echo form_label('Name', 's_name'); ?>
            <?php echo form_input(array("name"=>"s_name", "id"=>"s_name", "class"=>"form-control", "required"=>"required", "tabindex"=>"1"));?> 
            <?php echo form_input(array("name"=>"s_id", "id"=>"s_id", "class"=>"form-control", "type"=>"hidden"))?>    
        </div>   
        <div class="form-group row col-sm-12 col-md-4 col-lg-4 col-xl-4 ml-1 mr-1">
            <?php echo form_label('Designation', 's_type'); ?> 
            <?php echo form_dropdown('s_type', array('Dispenser' => 'Dispenser', 'Delivery' => 'Delivery Person', 'Employee' => 'Employee', 'Transporter' => 'Transporter', 'User' => 'User'), 'Employee', 'class="form-control" tabindex="2" id="s_type"'); ?>    
        </div> 
        <div class="form-group row col-sm-12 col-md-4 col-lg-4 col-xl-4 ml-1">
            <?php echo form_label('Contact I', 's_mobile1'); ?>
            <?php echo form_input(array("name"=>"s_mobile1", "id"=>"s_mobile1", "class"=>"form-control", "required"=>"required", "data-parsley-pattern"=>"[0-9]{10}", "maxlength"=>"10", "tabindex"=>"3"));?>  
        </div> 
        <div class="form-group row col-sm-12 col-md-4 col-lg-4 col-xl-4 ml-1 mr-0 pr-0">
            <?php echo form_label('Contact II', 's_mobile2'); ?>
            <?php echo form_input(array("name"=>"s_mobile2", "id"=>"s_mobile2", "class"=>"form-control", "required"=>"required", "data-parsley-pattern"=>"[0-9]{10}", "maxlength"=>"10", "tabindex"=>"3"));?>  
        </div>  
        <div class="form-group row col-sm-12 col-md-4 col-lg-4 col-xl-4 ml-0 mr-0">
            <?php echo form_label('Birth', 's_dob'); ?> 
            <?php echo form_input(array("name"=>"s_dob", "id"=>"s_dob", "class"=>"form-control", "required"=>"required", "data-date-format"=>"dd M, yyyy", "data-provide"=>"datepicker", "data-date-autoclose"=>"true", "tabindex"=>"3"));?>
        </div>  
        <div class="form-group row col-sm-12 col-md-9 col-lg-9 col-xl-9 ml-1 address_div">
            <?php echo form_label('Address', 's_address'); ?>
            <?php echo form_input(array("name"=>"s_address", "id"=>"s_address", "class"=>"form-control mr-2", "tabindex"=>"7"))?>
        </div>  
        <div class="form-group row col-sm-12 col-md-3 col-lg-3 col-xl-3 ml-0 mr-1 pr-1 pl-2 pincode_div">
            <?php echo form_label('Pincode', 's_pincode'); ?>
            <?php echo form_input(array("name"=>"s_pincode", "id"=>"s_pincode", "class"=>"form-control", "required"=>"required", "data-parsley-pattern"=>"[0-9]{6}", "maxlength"=>"6", "tabindex"=>"7"));?>  
        </div> 
        <div class="form-group row col-sm-12 col-md-6 col-lg-6 col-xl-6 ml-1">
            <?php echo form_label('Identification', 'identification'); ?>
            <?php echo form_input(array("name"=>"identification", "id"=>"identification", "class"=>"form-control", "required"=>"required", "tabindex"=>"7"));?>  
        </div>
        <div class="form-group row col-sm-12 col-md-6 col-lg-6 col-xl-6 ml-1 mr-1 pr-2 pl-2">
            <?php echo form_label('Password', 'pwd'); ?>
            <?php echo form_input(array("name"=>"pwd", "id"=>"pwd", "type"=>"password", "class"=>"form-control", "required"=>"required", "tabindex"=>"7"));?>  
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
                                            #data_info_filter { margin-right: 0px !important; } */   
                                            #data_info tbody tr td{overflow-wrap: break-word; white-space: normal;}
                                            #data_info thead tr th:nth-child(1), #data_info tbody tr td:nth-child(1),
                                            #data_info thead tr th:nth-last-child(2), #data_info tbody tr td:nth-last-child(2),
                                            #data_info thead tr th:last-child, #data_info tbody tr td:last-child { text-align: left } 

                                            #data_info tbody tr td:nth-child(1) { width:5%  }
                                            #data_info tbody tr td:nth-child(2) { width:20% }
                                            #data_info tbody tr td:nth-child(3) { width:15% }
                                            #data_info tbody tr td:nth-child(4) { width:15%; }  
                                            #data_info tbody tr td:nth-child(5) { width:12% }  
                                            #data_info tbody tr td:nth-child(6) { width:15% }  
                                            #data_info tbody tr td:nth-child(7) { width:10% } 
                                            #data_info tbody tr td:nth-child(8) { width:5% } 
                                            #data_info tbody tr td:nth-child(9) { width:5% }  

 
                                        </style> 
                                        <table id="data_info" class="table table-bordered dt-responsive nowrap">
                                            <thead>
                                                <tr> 
                                                        <th class="1">Identification</th> 
                                                        <th class="2">Name</th> 
                                                        <th class="4">Designation</th> 
                                                        <th class="5">Contact</th> 
                                                        <th class="6">Birth Date</th>  
                                                        <th class="9">City</th>  
                                                        <th class="10">Pin</th>  
                                                        <th class="11">Business I</th>  
                                                        <th class="12">Delete</th>  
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
</body>
</html>
