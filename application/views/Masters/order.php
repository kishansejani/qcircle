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
                                                        <h5 class="modal-title mt-0 font-size-20">Order</h5>
                                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                            <span aria-hidden="true">&times;</span>
                                                        </button>
                                                    </div>
                                                    <div class="modal-body">
    <?php echo form_open('#', array('class'=>'custom-validation row', 'id'=>'form', 'enctype'=>'multipart/form-data', 'accept-charset'=>'utf-8')); ?>   
        <div class="form-group row col-sm-12 col-md-4 col-lg-4 col-xl-4 ml-1">
            <?php echo form_label('Date', 'date'); ?> 
            <?php echo form_input(array("name"=>"date", "id"=>"date", "class"=>"form-control", "required"=>"required", "data-date-format"=>"dd M, yyyy", "data-provide"=>"datepicker", "data-date-autoclose"=>"true", "tabindex"=>"1"));?>
        </div>  
        <div class="form-group row col-sm-12 col-md-4 col-lg-4 col-xl-4 ml-0 mr-1 pr-0">
            <?php echo form_label('Product', 'product'); ?>
            <?php echo form_input(array("name"=>"product", "id"=>"product", "class"=>"form-control", "required"=>"required", "tabindex"=>"2"))?> 
        </div>  
        <div class="form-group row col-sm-12 col-md-4 col-lg-4 col-xl-4 ml-0 mr-1">
            <?php echo form_label('Quantity', 'quantity'); ?>
            <?php echo form_input(array("name"=>"quantity", "id"=>"quantity", "class"=>"form-control", "required"=>"required", "tabindex"=>"2"))?>  
        </div> 

        <div class="form-group row col-sm-12 col-md-4 col-lg-4 col-xl-4 ml-1">
            <?php echo form_label('Rate [Qcircle]', 'rate'); ?> 
            <?php echo form_input(array("name"=>"rate", "id"=>"rate", "class"=>"form-control", "required"=>"required", "tabindex"=>"1"));?>
        </div>  
        <div class="form-group row col-sm-12 col-md-4 col-lg-4 col-xl-4 ml-0 mr-1 pr-0">
            <?php echo form_label('Amount', 'amount'); ?>
            <?php echo form_input(array("name"=>"amount", "id"=>"amount", "class"=>"form-control", "required"=>"required", "tabindex"=>"2"))?> 
        </div>  
        <div class="form-group row col-sm-12 col-md-4 col-lg-4 col-xl-4 ml-0 mr-1">
            <?php echo form_label('Subscribe', 'subscribe'); ?>
            <?php echo form_input(array("name"=>"subscribe", "id"=>"subscribe", "class"=>"form-control", "required"=>"required", "tabindex"=>"2"))?>    
        </div> 
        <div class="form-group row col-sm-12 col-md-4 col-lg-4 col-xl-4 ml-1">
            <?php echo form_label('Accept', 'accept'); ?>
            <?php echo form_input(array("name"=>"accept", "id"=>"accept", "class"=>"form-control", "required"=>"required", "tabindex"=>"2"))?>   
        </div>  
        <div class="form-group row col-sm-12 col-md-4 col-lg-4 col-xl-4 ml-0 mr-1 pr-0">
            <?php echo form_label('Feedback', 'feedback'); ?>
            <?php echo form_input(array("name"=>"feedback", "id"=>"feedback", "class"=>"form-control", "required"=>"required", "tabindex"=>"2"))?> 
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
                                            /*#data_info tbody tr td:nth-child(1) { width:5%  }
                                            #data_info tbody tr td:nth-child(2) { width:15% }
                                            #data_info tbody tr td:nth-child(3) { width:15% }
                                            #data_info tbody tr td:nth-child(4) { width:15%; }  
                                            #data_info tbody tr td:nth-child(5) { width:15% }  
                                            #data_info tbody tr td:nth-child(6) { width:15% }  
                                            #data_info tbody tr td:nth-child(7) { width:15% } */
                                            #data_info tbody tr td{overflow-wrap: break-word; white-space: normal;} 
                                            #data_info thead tr th:nth-child(9), #data_info tbody tr td:nth-child(9), #data_info thead tr th:nth-child(8), #data_info tbody tr td:nth-child(8) { text-align: left; }
                                        </style>
                                        <table id="data_info" class="table table-bordered dt-responsive nowrap">
                                            <thead>
                                                <tr>
                                                    <!-- <th>No.</th> -->
                                                    <th>Date</th>
                                                    <th>Product</th>
                                                    <th>Quantity</th>
                                                    <th>Rate [Qcircle]</th>
                                                    <th>Amount</th>
                                                    <th>Subscribe</th> 
                                                    <th>Accept</th> 
                                                    <th>Feedback</th>  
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
