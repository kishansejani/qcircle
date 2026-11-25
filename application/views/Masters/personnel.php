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
                                    <div class="modal fade bs-example-modal-lg edit_modal" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true">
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
            <?php echo form_label('Personnel Ratio', 's_personnel_ratio'); ?>
            <?php echo form_input(array("name"=>"s_personnel_ratio", "id"=>"s_personnel_ratio", "class"=>"form-control mr-2", "required"=>"required", "tabindex"=>"1"));?> 
            <?php echo form_input(array("name"=>"s_id", "id"=>"s_id", "class"=>"form-control", "type"=>"hidden"))?>    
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
                                            #data_info_wrapper { width: 50%; }  
                                            #data_info_filter { margin-right: 0px !important; }  
                                            #data_info tbody tr td{overflow-wrap: break-word; white-space: normal;}
                                            #data_info thead tr th:nth-child(1), #data_info tbody tr td:nth-child(1),
                                            #data_info thead tr th:nth-last-child(2), #data_info tbody tr td:nth-last-child(2),
                                            #data_info thead tr th:last-child, #data_info tbody tr td:last-child { text-align: left } 

                                            #data_info tbody tr td:nth-child(1) { width:10%  }
                                            #data_info tbody tr td:nth-child(2) { width:30% }
                                            #data_info tbody tr td:nth-child(3) { width:20% }
                                            /*#data_info tbody tr td:nth-child(4) { width:15%; }  
                                            #data_info tbody tr td:nth-child(5) { width:13% }  
                                            #data_info tbody tr td:nth-child(6) { width:13% }  
                                            #data_info tbody tr td:nth-child(7) { width:10% }*/ 
                                            #data_info thead tr th:nth-child(4), #data_info tbody tr td:nth-child(4) { width:10%; text-align:center; }  

 
                                        </style> 
                                        <table id="data_info" class="table table-bordered dt-responsive nowrap">
                                            <thead>
                                                <tr> 
                                                    <th>Identification</th> 
                                                    <th>Name</th> 
                                                    <th>Personnel Ratio</th> 
                                                    <!-- <th>Contact</th> 
                                                    <th>Birth Date</th>  
                                                    <th>City</th>  
                                                    <th>Pin</th>   -->
                                                    <th>Edit</th>  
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
