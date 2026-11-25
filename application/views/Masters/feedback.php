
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
                                            #data_info_wrapper { width:50%; }
                                            #data_info_filter { display:none; }
                                            #data_info thead tr th:nth-child(1), #data_info tbody tr td:nth-child(1) { width:70%; text-align:left;  }
                                            #data_info thead tr th:nth-child(2), #data_info tbody tr td:nth-child(2) { width:30%; text-align:center;  } 
                                        </style>
                                        <table id="data_info" class="table table-bordered dt-responsive nowrap text-center">
                                            <thead>
                                                <tr>
                                                    <th>Vertical</th>
                                                    <th>Feedback Average</th>
                                                </tr>
                                            </thead>    
                                            <tbody>
                                            </tbody>
                                        </table>
<div class="modal fade" id="viewDetails" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-dialog-scrollable modal-md modal-xl-n">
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
    <script>
    var base_url = "<?php echo base_url(); ?>";
</script>
<script src="<?php echo base_url('assets/js/custom/feedback.js'); ?>"></script>
</body>
</html>

