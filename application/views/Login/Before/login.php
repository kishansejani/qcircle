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
    <link href="<?php echo base_url(); ?>assets/css/auth.css?v=<?php echo @filemtime(FCPATH.'assets/css/auth.css'); ?>" rel="stylesheet" type="text/css" />
    <?php $this->load->helper('theme'); echo render_theme_css_vars(); ?>
    <script type="text/javascript">
        var BASEURL = "<?php echo base_url(); ?>";
        var CONTROLLER = "<?php echo (isset($controller) ? $controller : ""); ?>";
    </script>
</head>
<body class="auth-body-bg qc-auth-fixed">
<div class="qc-login-page">
    <img src="<?php echo base_url(); ?>assets/images/qcircle-logo-icon.png?v=<?php echo @filemtime(FCPATH.'assets/images/qcircle-logo-icon.png'); ?>" alt="" class="qc-login-icon">
    <img src="<?php echo base_url(); ?>assets/images/qcircle-logo-text.png?v=<?php echo @filemtime(FCPATH.'assets/images/qcircle-logo-text.png'); ?>" alt="Qcircle" class="qc-login-text">
    <div class="qc-login-form-wrap">
        <form class="custom-validation qc-login-row" action="" method="post" id="login_form">
            <div class="qc-login-field">
                <input type="text" class="form-control" name="username" placeholder="Username" aria-label="Username" tabindex="1" required style="text-transform: none !important;">
            </div>
            <div class="qc-login-field">
                <input type="password" class="form-control" name="password" id="password" placeholder="Password" aria-label="Password" tabindex="2" required>
            </div>
            <button class="btn btn-primary waves-effect waves-light" type="submit" id="submit" tabindex="3">Enter Qcircle</button>
            <p class="qc-login-signup"><a href="<?php echo base_url('sign-up'); ?>" class="font-weight-medium text-primary">New Member</a></p>
        </form>
        <div class="qc-login-alerts">
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="mdi mdi-check-all mr-2"></i>
                <span class="alert-success-msg"></span>
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="mdi mdi-block-helper mr-2"></i>
                <span class="alert-danger-msg"></span>
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
        </div>
    </div>
    <p class="qc-login-phone"><a href="tel:+919081877771">+91 90818 77771</a></p>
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
