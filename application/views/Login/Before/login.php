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
    <link href="<?php echo base_url(); ?>assets/css/app.min.css" id="app-style" rel="stylesheet" type="text/css" />
    <link href="<?php echo base_url(); ?>assets/css/themes/quiet-luxury.css?v=<?php echo @filemtime(FCPATH.'assets/css/themes/quiet-luxury.css'); ?>" id="theme-style" rel="stylesheet" type="text/css" />
    <link href="<?php echo base_url(); ?>assets/css/responsive.css?v=<?php echo @filemtime(FCPATH.'assets/css/responsive.css'); ?>" rel="stylesheet" type="text/css" />
    <?php $this->load->helper('theme'); echo render_theme_css_vars(); ?>
    <script type="text/javascript">
        var BASEURL = "<?php echo base_url(); ?>";
        var CONTROLLER = "<?php echo (isset($controller) ? $controller : ""); ?>";
    </script>
</head>
<body class="auth-body-bg">
<div>
    <div class="container-fluid p-0">
        <div class="row no-gutters">
            <div class="col-xl-9 bg-1"></div>
            <div class="col-xl-3">
                <div class="auth-full-page-content p-md-5 p-4">
                    <div class="w-100">
                        <div class="d-flex flex-column h-100">
                            <div class="mt-5 pt-3 mb-2">
                                <a href="<?php echo base_url(''); ?>" class="d-block auth-logo">
                                <img src="<?php echo base_url(); ?>assets/images/qcircle-logo.png" alt="QCircle" height="95" class="auth-logo-dark">
                                <img src="<?php echo base_url(); ?>assets/images/qcircle-logo.png" alt="QCircle" height="95" class="auth-logo-light">
                                </a>
                            </div>
                            <div class="my-auto">
                                <div> 
                                    <h5 class="text-primary">Welcome Back!</h5>
                                    <p class="text-muted">Sign in to your account to continue.</p>
                                </div>
                                <div class="mt-4">
                                    <form class="custom-validation" action="" method="post" id="login_form">
                                        <div class="form-group">
                                            <label for="username">Username</label>
                                            <input type="text" class="form-control" name="username" placeholder="Enter username" tabindex="1" required style="text-transform: none !important;">        
                                        </div>
                                        <div class="form-group">
                                            <!-- <div class="float-right">
                                                <a href="<?php echo base_url('recover-password'); ?>" class="text-muted">Forgot Password?</a>
                                            </div> -->
                                            <label for="password">Password</label>
                                            <input type="password" class="form-control" name="password" id="password" placeholder="Enter password" tabindex="2" required>  
                                        </div>
                                        <!-- <div class="custom-control custom-checkbox">
                                            <input type="checkbox" class="custom-control-input" id="auth-remember-check">
                                            <label class="custom-control-label" for="auth-remember-check">Remember me</label>
                                        </div> -->
                                        <div class="mt-3">
                                            <button class="btn btn-primary  waves-effect waves-light" type="submit" id="submit" tabindex="3">Sign In</button>
                                        </div> 
                                    </form>
                                    <div class="mt-2">
                                        <div class="alert alert-success alert-dismissible fade show mt-1" role="alert">
                                            <i class="mdi mdi-check-all mr-2"></i>
                                            <span class="alert-success-msg"></span>
                                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                                <span aria-hidden="true">×</span>
                                            </button>
                                        </div>
                                        <div class="alert alert-danger alert-dismissible fade show mt-1" role="alert">
                                            <i class="mdi mdi-block-helper mr-2"></i>
                                            <span class="alert-danger-msg"></span>
                                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                                <span aria-hidden="true">×</span>
                                            </button>
                                        </div> 
                                    </div>
                                    <div class="mt-3 text-center">
                                        <p>Don't have an account ? <a href="<?php echo base_url('sign-up'); ?>" class="font-weight-medium text-primary"> Signup Now </a> </p> 
                                        <style type="text/css">
                                            .indicator {display: none;}
                                        </style>
                                        <div id="google_translate_element"></div> 
                                        <script type="text/javascript">
                                        function googleTranslateElementInit() {
                                          new google.translate.TranslateElement({pageLanguage: 'en', includedLanguages: 'gu', layout: google.translate.TranslateElement.InlineLayout.SIMPLE, autoDisplay: false}, 'google_translate_element');
                                        } 
                                        </script> 
                                        <script type="text/javascript" src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script> 
                                    </div>
                                </div>
                            </div>
                            <div class="mt-2 mt-md-2 text-center">
                                <p class="mb-0">
                                    Copyright © <script>document.write(new Date().getFullYear())</script>. All rights reserved by Vinayak Webtech
                                </p>
                            </div>
                        </div>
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
<script src="<?php echo base_url(); ?>assets/libs/parsleyjs/parsley.min.js"></script>
<script src="<?php echo base_url(); ?>assets/js/pages/form-validation.init.js"></script>
<?php
if (isset($extra_js) && is_array($extra_js) && count($extra_js) > 0) {
    foreach ($extra_js as $js) {
        echo '<script src="' . base_url() . 'assets/js/custom/' . $js . '.js" ></script>';
    }
}
?> 
</body>
</html>
