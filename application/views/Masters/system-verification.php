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
                                                        <h5 class="modal-title mt-0 font-size-20">System Verification</h5>
                                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                            <span aria-hidden="true">&times;</span>
                                                        </button>
                                                    </div>
                                                    <div class="modal-body">
    <?php echo form_open('#', array('class'=>'custom-validation row', 'id'=>'form', 'enctype'=>'multipart/form-data', 'accept-charset'=>'utf-8', 'autocomplete'=>'off')); ?>   
        <div class="form-group row col-sm-12 col-md-12 col-lg-12 col-xl-12 ml-1">
            <label>Select Date</label>            
            <div class="input-daterange input-group" data-date-format="dd M, yyyy"  data-date-autoclose="true"  data-provide="datepicker">  
                <?php echo form_input(array("name"=>"sv_date_1", "id"=>"sv_date_1", "class"=>"form-control", "required"=>"required", "data-date-format"=>"dd M, yyyy", "data-provide"=>"datepicker", "data-date-autoclose"=>"true", "tabindex"=>"1", "placeholder"=>"Date 1", "autocomplete"=>"off"));?>

                <?php echo form_input(array("name"=>"sv_date_2", "id"=>"sv_date_2", "class"=>"form-control", "required"=>"required", "data-date-format"=>"dd M, yyyy", "data-provide"=>"datepicker", "data-date-autoclose"=>"true", "tabindex"=>"2", "placeholder"=>"Date 2", "autocomplete"=>"off"));?>
            </div> 
        </div> 
        <div class="form-group row col-sm-12 col-md-6 col-lg-6 col-xl-6  ml-1">
            <?php echo form_label('Credit I', 'sv_credit_1'); ?>
            <?php echo form_input(array("name"=>"sv_credit_1", "id"=>"sv_credit_1", "class"=>"form-control", "required"=>"required", "readonly"=>"readonly"))?>
            <?php echo form_input(array("name"=>"sv_id", "id"=>"sv_id", "type"=>"hidden"))?> 
        </div>  
         
        <div class="form-group row col-sm-12 col-md-6 col-lg-6 col-xl-6  ml-1">
            <?php echo form_label('Amount', 'sv_amount'); ?> 
            <?php echo form_input(array("name"=>"sv_amount", "id"=>"sv_amount", "class"=>"form-control", "required"=>"required", "tabindex"=>"4", "autocomplete"=>"off"));?>
        </div>    
            
        <div class="form-group row col-sm-12 col-md-6 col-lg-6 col-xl-6  ml-1">
            <?php echo form_label('Verification II', 'sv_verification'); ?>
            <?php echo form_dropdown('sv_verification', array('' => 'Select', 'Yes' => 'Yes', 'No' => 'No'), '', 'class="form-control" required id="sv_verification" tabindex="5"'); ?>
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
                                            #data_info thead tr th:nth-child(1), #data_info tbody tr td:nth-child(1) { width:15%;  text-align: left;}   
                                            #data_info thead tr th:nth-child(2), #data_info tbody tr td:nth-child(2) { width:15%;  text-align: left;}   
                                            #data_info thead tr th:nth-child(3), #data_info tbody tr td:nth-child(3) { width:15%;  text-align: left;}   
                                            #data_info thead tr th:nth-child(4), #data_info tbody tr td:nth-child(4) { width:15%;  text-align: left;}   
                                            #data_info thead tr th:nth-child(5), #data_info tbody tr td:nth-child(5) { width:10%;  text-align: left;}
                                            #data_info thead tr th:nth-child(6), #data_info tbody tr td:nth-child(6) { width:20%;  text-align: left;}
                                            #data_info thead tr th:nth-child(7), #data_info tbody tr td:nth-child(7) { width:10%;  text-align: center;}   
                                        </style>
                                        <table id="data_info" class="table table-bordered dt-responsive nowrap">
                                            <thead>
                                                <tr>
                                                    <th>Date 1</th>
                                                    <th>Date 2</th>
                                                    <th>Credit</th>
                                                    <th>Amount</th> 
                                                    <th>Verification I</th>
                                                    <th>Verification II</th>
                                                    <th>Edit / Delete</th>  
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
