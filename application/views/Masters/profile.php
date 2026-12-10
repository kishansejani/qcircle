<link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>assets/css/vinayak.select.css">  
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
                                        <?php 
                                            $s_id = $this->session->userdata('user_id');
                                            $this->db->select("u.*");
                                            $this->db->where('u.s_id', $s_id);  
                                            $u_query = $this->db->get(TBL_STAKEHOLDER . ' u');
                                            $u_data = ($u_query->num_rows() > 0)?$u_query->result_array():FALSE;
                                        ?>  
                                        <div class="row">
                                        <div class="col-12">
    <form class="custom-validation form1 qc-profile-grid" action="#" id="form1" enctype="multipart/form-data">
        <div class="form-group qc-profile-cell">
            <input type="text" class="form-control" value="<?php echo $u_data[0]["s_code"]; ?>" placeholder="Identification" disabled="" >
        </div> 
        <div class="form-group qc-profile-cell">
            <input type="text" class="form-control" value="<?php echo html_escape($u_data[0]["s_name"]); ?>" name="um_name" placeholder="Enter Name" required tabindex="1">    
             <input type="hidden" value="<?php echo $u_data[0]["s_id"]; ?>" name="um_id"/>  
             <input type="hidden" value="<?php echo $u_data[0]["s_country"]; ?>" name="get_u_country" id="get_u_country"/>  
             <input type="hidden" value="<?php echo $u_data[0]["s_state"]; ?>" name="get_u_state" id="get_u_state"/>  
             <input type="hidden" value="<?php echo $u_data[0]["s_city"]; ?>" name="get_u_city" id="get_u_city"/>  
        </div>  
        <div class="form-group qc-profile-cell">
            <input type="text" class="form-control" value="<?php echo html_escape($u_data[0]["s_mobile1"]); ?>" name="um_mobile1" placeholder="Enter Contact" required data-parsley-pattern="[0-9]{10}" maxlength="10"  tabindex="2">                
        </div>
        <div class="form-group qc-profile-cell" style="display: none;">
            <input type="text" class="form-control" name="um_mobile2" id="um_mobile2" placeholder="Enter Mobile No." data-parsley-pattern="[0-9]{10}" maxlength="10" tabindex="3" value="<?php echo $u_data[0]["s_mobile2"]; ?>">               
        </div>   
        <div class="form-group qc-profile-cell">
<?php if(can_change_designation($u_data[0]["s_type"])) { ?>
            <?php echo form_dropdown('s_type', designation_options() + array($u_data[0]["s_type"] => $u_data[0]["s_type"]), $u_data[0]["s_type"], 'class="form-control" required tabindex="1" id="s_type"'); ?>
<?php } else { ?>
            <input type="text" class="form-control" readonly value="<?php echo html_escape($u_data[0]["s_type"]); ?>" placeholder="Designation" tabindex="1">
<?php } ?>
        </div>
<?php if(can_change_designation($u_data[0]["s_type"])) { ?>

        <div class="form-group qc-profile-cell s_gst_div"<?php echo is_supplier_type($u_data[0]["s_type"]) ? '' : ' style="display: none;"'; ?>>
            <input type="text" class="form-control" value="<?php echo html_escape($u_data[0]["s_gst"]); ?>" name="s_gst" id="s_gst" placeholder="Enter Good Service Tax"<?php echo is_supplier_type($u_data[0]["s_type"]) ? ' required' : ''; ?> tabindex="1">
        </div>
<?php } ?>
        <div class="form-group qc-profile-cell">
            <?php echo form_dropdown('s_country', array('' => 'Select Country') + $country_array, $u_data[0]["s_country"], 'class="form-control" required tabindex="7" id="s_country"'); ?> 
        </div> 
        <div class="form-group qc-profile-cell">
            <?php echo form_dropdown('s_state', array('' => 'Select State'), '', 'class="form-control s_state" required tabindex="8" id="s_state"'); ?>
        </div>
        <div class="form-group qc-profile-cell">
            <?php echo form_dropdown('s_city', array('' => 'Select City'), '', 'class="form-control s_city" required tabindex="9" id="s_city"'); ?>
        </div> 
        <div class="form-group qc-profile-cell">
            <input type="text" class="form-control" name="s_pincode" id="s_pincode" placeholder="Enter Pincode" tabindex="10" value="<?php echo html_escape($u_data[0]["s_pincode"]); ?>" required maxlength="6" data-parsley-pattern="[0-9]{6}">
        </div>  
        <div class="form-group qc-profile-cell">
            <input type="text" class="form-control" name="s_dob" id="s_dob" data-date-format="dd M, yyyy" data-provide="datepicker" data-date-autoclose="true" placeholder="Enter Birth Date" required tabindex="5" autocomplete="none" onfocus="this.setAttribute('autocomplete', 'none');" value="<?php echo date("d M, Y", strtotime($u_data[0]["s_dob"])); ?>"> 

        </div> 
        <div class="qc-profile-actions">
            <button class="btn btn-primary waves-effect waves-light" type="submit" id="submit" tabindex="8">Update</button>
            <button class="btn btn-danger waves-effect waves-light" type="button" id="resetForm" tabindex="9">Cancel</button>
        </div>
    </form>
                                        </div>
                                        <div class="col-12 qc-profile-password">
                                            <!-- Password Change Function -->
                                            <div class="page-title-box d-flex align-items-center justify-content-between">
                                                <h3 class="mb-0 font-size-22">Change Password</h3>
                                            </div>
                                            <form class="custom-validation qc-profile-grid" action="#" id="form3">
                                                <div class="form-group qc-profile-cell">
                                                    <div>
                                                        <input name="current_password" id="current_password" required type="password" class="form-control" placeholder="Current Password" tabindex="10"/> 
                                                    </div>
                                                </div>
                                                <div class="form-group qc-profile-cell">
                                                    <div>
                                                        <input type="password" class="form-control" name="password" id="password" placeholder="New Password" tabindex="11" required data-parsley-minlength="8" data-parsley-required-message="This value is required." data-parsley-uppercase="1" data-parsley-lowercase="1" data-parsley-number="1" data-parsley-special="1" data-parsley-required> 
                                                    </div>
                                                </div> 
                                                <div class="form-group qc-profile-cell">
                                                    <div>
                                                        <input type="password" class="form-control" name="retypepassword" id="retypepassword" placeholder="Confirm Password" required data-parsley-equalto="#password" tabindex="12">        
                                                    </div>
                                                </div> 
                                                <div class="qc-profile-actions">
                                                    <button type="submit" class="btn btn-primary waves-effect waves-light" id="btn-submit3" tabindex="13">Change Password</button>
                                                    <button class="btn btn-danger waves-effect" type="reset" tabindex="14">Cancel</button>
                                                </div>
                                            </form>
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
