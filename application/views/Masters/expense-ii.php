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
                                                        <h5 class="modal-title mt-0 font-size-20">Expense - I</h5>
                                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                            <span aria-hidden="true">&times;</span>
                                                        </button>
                                                    </div>
                                                    <div class="modal-body">
    <?php // Q10 - Expense II: Vertical ... Amount - Add / Edit: 7 (others see them disabled in the Edit form).
    $rec_dis = !empty($can_edit_record) ? '' : ' disabled'; ?>
    <?php echo form_open('#', array('class'=>'custom-validation row', 'id'=>'form', 'enctype'=>'multipart/form-data', 'accept-charset'=>'utf-8')); ?>    
        <div class="form-group row col-sm-12 col-md-4 col-lg-4 col-xl-4 ml-0 mr-1 pr-0">
            <?php echo form_label('Vertical', 'em2_p_id'); ?>
            <?php echo form_dropdown('em2_p_id', array('' => 'Select Vertical') + $vertical_array, '', 'class="form-control" tabindex="1" required id="em2_p_id"'.$rec_dis); ?>
            <?php echo form_input(array("name"=>"em2_id", "id"=>"em2_id", "class"=>"form-control", "type"=>"hidden"))?>
        </div>   
        <div class="form-group row col-sm-12 col-md-4 col-lg-4 col-xl-4 ml-0 mr-1">
            <?php echo form_label('Head I', 'em2_eh_id'); ?>
            <?php echo form_dropdown('em2_eh_id', array('' => 'Select Head I') + $exp_head_array, '', 'class="form-control" tabindex="2" required id="em2_eh_id"'.$rec_dis); ?>
        </div>  
        <div class="form-group row col-sm-12 col-md-4 col-lg-4 col-xl-4">
            <?php echo form_label('Head II', 'em2_esh_id'); ?> 
            <?php echo form_dropdown('em2_esh_id', array('' => 'Select Head II'), '', 'class="form-control em2_esh_id" required tabindex="3" id="em2_esh_id"'.$rec_dis); ?>
        </div> 
        <div class="form-group row col-sm-12 col-md-4 col-lg-4 col-xl-4 ml-0 mr-1 pr-0">
            <?php echo form_label('Supplier', 'em2_s_id'); ?>
            <?php echo form_dropdown('em2_s_id', array('' => 'Select') + $supplier_array, '', 'class="form-control" tabindex="4" required id="em2_s_id"'.$rec_dis); ?> 
        </div>   
          
        <div class="form-group row col-sm-12 col-md-4 col-lg-4 col-xl-4 ml-0 mr-1">
            <?php echo form_label('Amount', 'em2_amount'); ?> 
            <?php echo form_input(array("name"=>"em2_amount", "id"=>"em2_amount", "class"=>"form-control", "required"=>"required", "data-parsley-type"=>"digits", "tabindex"=>"4") + ($rec_dis ? array("disabled"=>"disabled") : array()));?>
        </div>   
        <div class="form-group row col-sm-12 col-md-4 col-lg-4 col-xl-4">
            <?php echo form_label('Mode', 'em2_p_mode'); ?>
            <?php echo form_dropdown('em2_p_mode', array('Cash' => 'Cash', 'Unified Payments Interface' => 'Unified Payments Interface'), '', 'class="form-control" tabindex="8" required id="em2_p_mode"'.$rec_dis); ?> 
        </div>            
<?php if(!empty($can_edit_verification)) { /* Q10 - Expense II: Verification - Add / Edit: 6 */ ?>
        <div class="form-group row col-sm-12 col-md-4 col-lg-4 col-xl-4 ml-0 mr-1 pr-0">
            <?php echo form_label('Verification', 'em2_verification'); ?>
            <?php echo form_dropdown('em2_verification', array('Yes' => 'Yes', 'No' => 'No'), '', 'class="form-control" tabindex="10" required id="em2_verification"'); ?>
        </div>
<?php } ?>     
        <div class="form-group row col-sm-12 col-md-8 col-lg-8 col-xl-8 ml-0 pr-3">
            <?php echo form_label('Bill', 'em2_bill'); ?> 
            <?php echo form_input(array("name"=>"em2_bill[]", "id"=>"em2_bill", "class"=>"form-control mr-1", "style"=>"height:43px", "type"=>"file", "required"=>"required", "tabindex"=>"11") + ($rec_dis ? array("disabled"=>"disabled") : array()))?> 
            <?php echo form_input(array("name"=>"get_em2_bill", "id"=>"get_em2_bill", "type"=>"hidden"))?> 
        </div>
        <div class="row col-sm-12 col-md-12 col-lg-12 col-xl-12 ml-1 mt-1 mb-2">
            <?php echo form_button(array("type"=>"submit", "id"=>"submit", "class"=>"btn btn-primary waves-effect waves-light", "content"=>"Save", "tabindex"=>"12"));?>  
            <button class="btn btn-danger waves-effect waves-light ml-2" type="button" data-dismiss="modal" id="cancelForm" tabindex="13">Cancel</button>
        </div> 
    <?php echo form_close(); ?> 
                                                    </div>
                                                </div> 
                                            </div> 
                                        </div>     
                                        <style type="text/css">
                                            #data_info tbody tr td:nth-child(1) { width:10%  }
                                            #data_info tbody tr td:nth-child(2) { width:12% }
                                            #data_info tbody tr td:nth-child(3) { width:12% }
                                            #data_info tbody tr td:nth-child(4) { width:12%; }  
                                            #data_info tbody tr td:nth-child(5) { width:12% }  
                                            #data_info tbody tr td:nth-child(6) { width:7% }  
                                            #data_info tbody tr td:nth-child(7) { width:5% } 
                                            #data_info tbody tr td:nth-child(8) { width:12% } 
                                            #data_info tbody tr td:nth-child(9) { width:5% } 
                                            #data_info tbody tr td:nth-child(10) { width:5% } 
                                            #data_info tbody tr td:nth-child(11) { width:5% } 
                                            #data_info tbody tr td{overflow-wrap: break-word; white-space: normal;} 
                                            #data_info thead tr th:nth-child(1), #data_info tbody tr td:nth-child(1), #data_info thead tr th:nth-child(9), #data_info tbody tr td:nth-child(9) 
                                            { text-align: left; }
                                            #data_info thead tr th:nth-child(10), #data_info tbody tr td:nth-child(10) 
                                            { text-align: center; }
                                        </style>
                                        <table id="data_info" class="table table-bordered dt-responsive nowrap">
                                            <thead>
                                                <tr> 
                                                    <th>Date</th>
                                                    <th>Vertical</th>
                                                    <th>Head I</th>
                                                    <th>Head II</th> 
                                                    <th>Supplier</th> 
                                                    <th>Bill</th>  
                                                    <th>Amount</th>  
                                                    <th>Mode</th>  
                                                    <th>Verification</th> 
                                                    <th>Paid</th>  
<?php $last_col = array(); if(!empty($can_edit_record) || !empty($can_edit_verification)) $last_col[] = 'Edit'; if(!empty($can_delete)) $last_col[] = 'Delete'; /* Q10 - Expense II: Delete - View: Administrator */ ?>
<?php if($last_col) { ?>
                                                    <th><?php echo implode(' / ', $last_col); ?></th>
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
    <script>var EXPENSE_II_ACCESS = {add: <?php echo !empty($can_edit_record) ? 'true' : 'false'; ?>};</script>
    <?php $this->load->view('include/footer'); ?>  
</body>
</html>
