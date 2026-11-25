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
                                            .dataTables_filter label { display: none; }
                                            #data_info_filter { margin-right: 0px !important; }
                                            .daterange-btn { margin-right: -25px; }                      
                                            .search-btn-part { margin-left: 0px; padding-left: 0px;  vertical-align: bottom; }
                                            .filter-search { margin-right: 5px; }
                                            #data_info tbody tr td{overflow-wrap: break-word; white-space: normal;} 
<?php
    $user_id = $this->session->userdata('user_id'); 
    $u_type = $this->session->userdata('u_type'); 
    if($u_type == "Admin") 
    {                                            
?>
#data_info thead tr th:nth-child(1), #data_info tbody tr td:nth-child(1)  {width:10%; text-align: left; }
#data_info thead tr th:nth-child(2), #data_info tbody tr td:nth-child(2)  {width:15%; text-align: left; }
#data_info thead tr th:nth-child(3), #data_info tbody tr td:nth-child(3)  {width:10%; text-align: left; }
#data_info thead tr th:nth-child(4), #data_info tbody tr td:nth-child(4)  {width:17%; text-align: left; }
#data_info thead tr th:nth-child(5), #data_info tbody tr td:nth-child(5)  {width:18%; text-align: left; }
#data_info thead tr th:nth-child(6), #data_info tbody tr td:nth-child(6)  {width:10%; text-align: right; }
#data_info thead tr th:nth-child(7), #data_info tbody tr td:nth-child(7)  {width:10%; text-align: right; }
#data_info thead tr th:nth-child(8), #data_info tbody tr td:nth-child(8)  {width:10%; text-align: right; }
<?php } else { ?>
#data_info thead tr th:nth-child(1), #data_info tbody tr td:nth-child(1)  {width:15%; text-align: left; }
#data_info thead tr th:nth-child(2), #data_info tbody tr td:nth-child(2)  {width:25%; text-align: left; }
#data_info thead tr th:nth-child(3), #data_info tbody tr td:nth-child(3)  {width:25%; text-align: left; }
#data_info thead tr th:nth-child(4), #data_info tbody tr td:nth-child(4)  {width:10%; text-align: right; }
#data_info thead tr th:nth-child(5), #data_info tbody tr td:nth-child(5)  {width:10%; text-align: right; }
#data_info thead tr th:nth-child(6), #data_info tbody tr td:nth-child(6)  {width:10%; text-align: right; }
<?php } ?>    
                                        </style>

                                        <div class="row" style="display: ruby;  ">   
                                        <?php
    $user_id = $this->session->userdata('user_id'); 
    $u_type = $this->session->userdata('u_type'); 

    if($u_type == "Admin") 
    {
?>                                           
                                            <div class="form-group col-sm-12 col-md-2 col-lg-2 col-xl-2 ml-1">
                                                <?php echo form_dropdown('s_name', array('' => 'Select User') + $stakeholder_array, '', 'class="form-control" tabindex="3" required id="s_name"'); ?>
                                            </div>
<?php }  ?>                                            
                                            <div class="form-group col-sm-12 col-md-3 col-lg-3 col-xl-3 mr-1 daterange-btn">
                                                <div class="input-daterange input-group" id="datepicker6" data-date-format="dd M, yyyy" data-date-autoclose="true" data-provide="datepicker" data-date-container="#datepicker6">
                                                    <input type="text" class="form-control" name="from_date" id="from_date" placeholder="Start Date" tabindex="4" />
                                                    <input type="text" class="form-control" name="to_date" id="to_date" placeholder="End Date" tabindex="5" />
                                                </div>
                                            </div>
                                            <div class="form-group col-sm-12 col-md-2 col-lg-2 col-xl-2 search-btn-part">
                                                <a class="filter-search btn btn-primary" tabindex="8"> Search</a>
                                                <button type="button" class="btn btn-danger reset-data" tabindex="9">Clear</button>
                                            </div>
                                        </div>
                                        
                                        <table id="data_info" class="table table-bordered dt-responsive nowrap">
                                            <thead>
                                                <tr>
                                                    <th>Date</th>
<?php
    $user_id = $this->session->userdata('user_id'); 
    $u_type = $this->session->userdata('u_type'); 

    if($u_type == "Admin") 
    {
?>        
                                                    <th>Name</th>
                                                    <th>Identification</th>
<?php }  ?>

                                                    <th>Vertical</th>
                                                    <th>Product</th>
                                                    <th>Credit</th> 
                                                    <th>Debit</th> 
                                                    <th>Balance</th>  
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
