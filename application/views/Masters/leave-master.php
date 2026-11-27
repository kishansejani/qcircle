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
            <?php echo form_label('Leave', 'l_dt'); ?>
            <input type="text" class="form-control" name="l_dt" id="l_dt" data-date-format="dd M, yyyy" data-provide="datepicker" data-date-autoclose="true" placeholder="Leave Date" required tabindex="1" autocomplete="none" onfocus="this.setAttribute('autocomplete', 'none');"> 
            <?php echo form_input(array("name"=>"l_id", "id"=>"l_id", "class"=>"form-control", "type"=>"hidden"))?>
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
                                            #data_info tbody tr td:nth-child(1) { width:12%  }
                                            #data_info tbody tr td:nth-child(2) { width:25% }
                                            #data_info tbody tr td:nth-child(3) { width:25% }
                                            #data_info tbody tr td:nth-child(4) { width:10%; }  
                                            #data_info tbody tr td:nth-child(5) { width:10% }  
                                            #data_info tbody tr td:nth-child(6) { width:10% }  
                                            #data_info tbody tr td:nth-child(7) { width:10% }  
                                            /*#data_info tbody tr td:nth-child(7) { width:10% }  */
                                            /*#data_info tbody tr td:nth-child(8) { width:8% }  */
                                            #data_info tbody tr td{overflow-wrap: break-word; white-space: normal;} 
                                            #data_info thead tr th:nth-child(1), #data_info tbody tr td:nth-child(1)
                                            { text-align: left; }
                                            #data_info thead tr th:nth-child(4), #data_info tbody tr td:nth-child(4), 
                                            #data_info thead tr th:nth-child(5), #data_info tbody tr td:nth-child(5), 
                                            #data_info thead tr th:nth-child(6), #data_info tbody tr td:nth-child(6) { text-align: center; }
                                        </style> 
                                        <table id="data_info" class="table table-bordered dt-responsive nowrap">
                                            <thead>
                                                <tr>
                                                    <th>Date</th>
                                                    <th>Name</th>                                                    
                                                    <th>Substitute</th>
                                                    <th>Warning I</th> 
                                                    <th>Warning II</th> 
                                                    <th>Warning III</th> 
                                                    <th class="text-center">Action</th>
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
