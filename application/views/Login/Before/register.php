<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <title><?php echo (isset($page_title) ? ucwords($page_title) : ""); ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="<?php echo base_url(); ?>assets/images/favicon.png">
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/libs/owl.carousel/assets/owl.carousel.min.css">
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/libs/owl.carousel/assets/owl.theme.default.min.css">
    <link href="<?php echo base_url(); ?>assets/css/bootstrap.min.css" id="bootstrap-style" rel="stylesheet" type="text/css" />
    <link href="<?php echo base_url(); ?>assets/css/icons.min.css" rel="stylesheet" type="text/css" />
    <link href="<?php echo base_url(); ?>assets/libs/bootstrap-datepicker/css/bootstrap-datepicker.min.css" rel="stylesheet" type="text/css"> 
    <link href="<?php echo base_url(); ?>assets/css/app.min.css" id="app-style" rel="stylesheet" type="text/css" />
    <link href="<?php echo base_url(); ?>assets/css/themes/quiet-luxury.css?v=<?php echo @filemtime(FCPATH.'assets/css/themes/quiet-luxury.css'); ?>" id="theme-style" rel="stylesheet" type="text/css" />
    <link href="<?php echo base_url(); ?>assets/css/responsive.css?v=<?php echo @filemtime(FCPATH.'assets/css/responsive.css'); ?>" rel="stylesheet" type="text/css" />
    <link href="<?php echo base_url(); ?>assets/css/auth.css?v=<?php echo @filemtime(FCPATH.'assets/css/auth.css'); ?>" rel="stylesheet" type="text/css" />
    <?php $this->load->helper('theme'); echo render_theme_css_vars(); ?>
    <script type="text/javascript">
        var BASEURL = "<?php echo base_url(); ?>";
        var CONTROLLER = "<?php echo (isset($controller) ? $controller : ""); ?>";
    </script>
</head>
<body class="qc-auth-fixed">
<div class="account-pages my-2 pt-sm-4">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-8 col-xl-8">
                <div class="card overflow-hidden">
                    <div class="bg-soft-primary">
                        <div class="row">
                            <div class="col-sm-12 col-md-12 col-lg-7 col-xl-7">
                                <div class="p-4"> 
                                    <h4 class="text-primary">Register</h4>
                                    <h6 class="text-secondary">Get your QCircle account now.</h6>
                                </div>
                            </div>
                            <div class="col-sm-12 col-md-12 col-lg-5 col-xl-5">
                                <img src="<?php echo base_url(); ?>assets/images/qcircle-logo.png" alt="QCircle" class="img-fluid" style="padding: 15px 1.5rem 10px 10px; height:85px; float: right;">
                            </div>
                        </div>
                    </div>
                    <div class="card-body pt-0"> 
                        <div class="p-2 mt-3">
                            <form class="custom-validation" action="" method="post" id="register_form" autocomplete="off" autocomplete="false" >
                                <div class="row"> 
                                    <div class="col-lg-4">
                                        <div class="form-group"> 
                                            <label for="s_name">Name</label>
                                            <input type="text" class="form-control" name="s_name" id="s_name" placeholder="Enter Name" required data-parsley-minlength="5" tabindex="1" onfocus="this.setAttribute('autocomplete', 'none');">
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                            <label for="s_type">Designation</label>
                                            <select name="s_type" class="form-control" tabindex="2" required="" id="s_type">
                                                <option value="" selected="selected">Select Designation</option> 
                                                <option value="Personnel">Personnel</option>
                                                <option value="Customer">Customer</option>
                                                <option value="Supplier">Supplier</option>
                                                <option value="Doctor">Doctor</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 s_gst_div">
                                        <div class="form-group">
                                            <label for="s_gst">Good Service Tax</label>
                                            <input type="text" class="form-control" name="s_gst" id="s_gst" placeholder="Enter Good Service Tax" tabindex="3" onfocus="this.setAttribute('autocomplete', 'none');">
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                            <label for="s_mobile1">Contact</label>
                                            <input type="text" class="form-control" name="s_mobile1" id="s_mobile1" placeholder="Enter Contact" required data-parsley-pattern="[0-9]{10}" maxlength="10" tabindex="3" onfocus="this.setAttribute('autocomplete', 'none');">
                                        </div>
                                    </div>
                                    <!-- <div class="col-lg-4">
                                        <div class="form-group">
                                            <label for="s_mobile2">Contact II</label>
                                            <input type="text" class="form-control" name="s_mobile2" id="s_mobile2" placeholder="Enter Contact II" required data-parsley-pattern="[0-9]{10}"  maxlength="10" tabindex="4" onfocus="this.setAttribute('autocomplete', 'none');">
                                        </div>
                                    </div> -->
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                            <label for="s_dob">Birth Date</label>
                                            <input type="text" class="form-control" name="s_dob" id="s_dob" data-date-format="dd M, yyyy" data-provide="datepicker" data-date-autoclose="true" placeholder="Enter Birth Date" required tabindex="5" autocomplete="none" onfocus="this.setAttribute('autocomplete', 'none');"> 
                                        </div>
                                    </div> 
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                            <label for="Country">Country</label>
                                            <?php echo form_dropdown('u_country', array('' => 'Select Country') + $country_array, '', 'class="form-control" required tabindex="6" id="u_country"'); ?>
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                            <label for="u_state">State</label>
                                            <?php echo form_dropdown('u_state', array('' => 'Select State'), '', 'class="form-control u_state" required tabindex="7" id="u_state"'); ?>
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                            <label for="u_city">City</label>
                                            <?php echo form_dropdown('u_city', array('' => 'Select City'), '', 'class="form-control u_city" required tabindex="8" id="u_city"'); ?>
                                        </div>
                                    </div> 
                                    <div class="col-sm-12 col-md-4 col-lg-4">
                                        <div class="form-group">
                                            <label for="s_pincode">Pincode</label>
                                            <input type="text" class="form-control" name="s_pincode" id="s_pincode" placeholder="Enter Pincode" required data-parsley-pattern="[0-9]{6}"  maxlength="6" tabindex="9" onfocus="this.setAttribute('autocomplete', 'none');">
                                        </div>
                                    </div>
                                    <div class="col-sm-12 col-md-4 col-lg-4">
                                        <div class="form-group">
                                            <label for="password">Password</label>
                                            <input type="password" class="form-control" name="password" id="password"  placeholder="Enter Password" tabindex="10" required data-parsley-minlength="8"     data-parsley-required-message="This value is required." data-parsley-uppercase="1" data-parsley-lowercase="1"    data-parsley-number="1" data-parsley-special="1"  data-parsley-required >
                                        </div>
                                    </div>  
                                    <div class="col-sm-12 col-md-4 col-lg-4">
                                        <div class="form-group">
                                            <label for="retypepassword">Re-type Password</label>
                                            <input type="password" class="form-control" name="retypepassword" id="retypepassword"  placeholder="Re-type Password" required data-parsley-equalto="#password" tabindex="11" onfocus="this.setAttribute('autocomplete', 'none');">        
                                        </div>
                                    </div> 
                                    <div class="col-lg-12">
                                        <button class="btn btn-primary waves-effect waves-light" type="submit" id="submit" tabindex="12">Register Now</button> 
                                        <button class="btn btn-danger waves-effect waves-light" type="button" id="resetForm" tabindex="13">Reset</button>  
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
                                            <i class="mdi mdi-check-all mr-2"></i>
                                            <span class="alert-success-msg"></span>
                                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                                <span aria-hidden="true">×</span>
                                            </button>
                                        </div>
                                        <div class="alert alert-danger alert-dismissible fade show mt-3" role="alert">
                                            <i class="mdi mdi-block-helper mr-2"></i>
                                            <span class="alert-danger-msg"></span>
                                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                                <span aria-hidden="true">×</span>
                                            </button>
                                        </div> 
                                    </div>
                                </div> 
                            </form>
                        </div>
                    </div>
                </div>
                <div class="mt-3 text-center">
                    <div>
                        <p>Already have an account ? <a href="<?php echo base_url('login'); ?>" class="font-weight-medium text-primary"> Sign In here</a> </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="<?php echo base_url(); ?>assets/libs/jquery/jquery.min.js"></script>
<script src="<?php echo base_url(); ?>assets/libs/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="<?php echo base_url(); ?>assets/libs/metismenu/metisMenu.min.js"></script>
<script src="<?php echo base_url(); ?>assets/libs/simplebar/simplebar.min.js"></script>
<script src="<?php echo base_url(); ?>assets/libs/node-waves/waves.min.js"></script>
<script src="<?php echo base_url(); ?>assets/libs/owl.carousel/owl.carousel.min.js"></script>
<script src="<?php echo base_url(); ?>assets/js/pages/auth-2-carousel.init.js"></script>
<script src="<?php echo base_url(); ?>assets/js/app.js"></script>
<script src="<?php echo base_url(); ?>assets/js/theme-select.js"></script>
<script src="<?php echo base_url(); ?>assets/libs/parsleyjs/parsley.min.js"></script>
<script src="<?php echo base_url(); ?>assets/js/pages/form-validation.init.js"></script>
<script src="<?php echo base_url(); ?>assets/libs/bootstrap-datepicker/js/bootstrap-datepicker.min.js"></script> 


<?php
if (isset($extra_js) && is_array($extra_js) && count($extra_js) > 0) {
    foreach ($extra_js as $js) {
        echo '<script src="' . base_url() . 'assets/js/custom/' . $js . '.js" ></script>';
    }
}
?>  
</body>
</html>
