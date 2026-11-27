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
                                        <style type="text/css">
                                            #data_info_filter { margin-right: 0px !important; }
                                            #data_info tbody tr td:nth-child(1) { width:10%  }
                                            #data_info tbody tr td:nth-child(2) { width:15% }
                                            #data_info tbody tr td:nth-child(3) { width:10% }
                                            #data_info tbody tr td:nth-child(4) { width:20%; }  
                                            #data_info tbody tr td:nth-child(5) { width:20% }  
                                            #data_info tbody tr td:nth-child(6) { width:10% }  
                                            #data_info tbody tr td:nth-child(7) { width:10% } 
                                            #data_info tbody tr td:nth-child(8) { width:10% }   
                                            /*#data_info tbody tr td:nth-child(10) { width:10% } */
                                            #data_info tbody tr td{overflow-wrap: break-word; white-space: normal;} 
                                            #data_info thead tr th:nth-child(1), #data_info tbody tr td:nth-child(1)  { text-align: left; }
                                            #data_info thead tr th:nth-child(8), #data_info tbody tr td:nth-child(8)  { text-align: center; }
                                        </style>
                                        <table id="data_info" class="table table-bordered dt-responsive nowrap">
                                            <thead>
                                                <tr> 
<?php if(rule_can_view('Administrator')) { /* Q11 - Income: Date ... Amount - View: Administrator */ ?>
                                                    <th>Date</th>
                                                    <th>Name</th>
                                                    <th>Identification</th>
                                                    <th>Vertical</th>
                                                    <th>Product</th>
                                                    <!-- <th>Qty</th>  -->
                                                    <!-- <th>Rate</th>
                                                    <th>GST</th>  -->
                                                    <th>Amount</th>
<?php } ?>
<?php if(rule_can_view('3 - 5 - 6 - 7')) { /* Q11 - Income: Bill - View: 3 - 5 - 6 - 7 */ ?>
                                                    <th>Bill</th>
<?php } ?>
<?php if(rule_can_view('Administrator')) { /* Q11 - Income: Verification - View: Administrator */ ?>
                                                    <th>Verification</th>
<?php } ?>  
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
