<footer class="footer">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-sm-12 col-md-4 col-lg-4 col-xl-4">
                        Copyright © <script>document.write(new Date().getFullYear())</script> | All Rights Reserved.
                    </div>
                    <div class="col-sm-12 col-md-4 col-lg-4 col-xl-4 developed_by">
                        <div class="text-sm-center">
                            Design & Developed By : <a target="_blank" href="http://vinayakwebtech.com/"> Vinayak Webtech</a> 
                        </div>
                    </div>
                    <div class="col-sm-12 col-md-4 col-lg-4 col-xl-4">
                        <div class="text-sm-right">
                            Contact Us : <a href="tel:+91 90336 22526"> +91 90336 22526</a> 
                        </div>
                        <div style="display: none;">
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
            </div>
        </footer>
    </div> 
</div>
<a id="backtoTop"></a>
<script src="<?php echo base_url(); ?>assets/libs/jquery/jquery.min.js"></script>
<script src="<?php echo base_url(); ?>assets/libs/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="<?php echo base_url(); ?>assets/libs/metismenu/metisMenu.min.js"></script>
<script src="<?php echo base_url(); ?>assets/libs/simplebar/simplebar.min.js"></script>
<script src="<?php echo base_url(); ?>assets/libs/node-waves/waves.min.js"></script>
<script src="<?php echo base_url(); ?>assets/libs/owl.carousel/owl.carousel.min.js"></script>
<script src="<?php echo base_url(); ?>assets/js/pages/auth-2-carousel.init.js"></script>
<script src="<?php echo base_url(); ?>assets/libs/datatables.net/js/jquery.dataTables.min.js"></script>
<script src="<?php echo base_url(); ?>assets/libs/datatables.net-bs4/js/dataTables.bootstrap4.min.js"></script>
<script src="<?php echo base_url(); ?>assets/libs/datatables.net-buttons/js/dataTables.buttons.min.js"></script>
<script src="<?php echo base_url(); ?>assets/libs/datatables.net-buttons-bs4/js/buttons.bootstrap4.min.js"></script>
<script src="<?php echo base_url(); ?>assets/libs/jszip/jszip.min.js"></script>
<script src="<?php echo base_url(); ?>assets/libs/pdfmake/build/pdfmake.min.js"></script>
<script src="<?php echo base_url(); ?>assets/libs/pdfmake/build/vfs_fonts.js"></script>
<script src="<?php echo base_url(); ?>assets/libs/datatables.net-buttons/js/buttons.html5.min.js"></script>
<script src="<?php echo base_url(); ?>assets/libs/datatables.net-buttons/js/buttons.print.min.js"></script>
<script src="<?php echo base_url(); ?>assets/libs/datatables.net-buttons/js/buttons.colVis.min.js"></script>
<script src="<?php echo base_url(); ?>assets/libs/datatables.net-responsive/js/dataTables.responsive.min.js"></script>
<script src="<?php echo base_url(); ?>assets/libs/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js"></script>
<script>
if (typeof jQuery !== 'undefined' && jQuery.fn && jQuery.fn.dataTable) {
    jQuery.fn.dataTable.ext.errMode = 'none';
    jQuery(document).on('error.dt', function (e, settings, techNote, message) {
        if (window.console && console.warn) {
            console.warn('DataTables notice:', message);
        }
        jQuery('.dataTables_processing').css('visibility', 'hidden').hide();
        jQuery('#ajax_cust_loading1').fadeOut(0);
    });
}
if (typeof jQuery !== 'undefined' && jQuery.fn && jQuery.fn.dataTable) {
    jQuery(document.body).on('preInit.dt', function (e, settings) {
        if (settings && settings.oInit) { settings.oInit.responsive = false; }
    });
    jQuery(document.body).on('init.dt', function (e, settings) {
        var wrap = jQuery(settings.nTable).closest('.dataTables_wrapper');
        if (!jQuery(settings.nTable).closest('.table-responsive, .dataTables_scroll').length) {
            jQuery(settings.nTable).wrap('<div class="table-responsive qc-table-scroll"></div>');
        }
        wrap.addClass('qc-dt-scroll');
    });
}
jQuery(document).ajaxError(function () {
    jQuery('.dataTables_processing').css('visibility', 'hidden').hide();
    jQuery('#ajax_cust_loading1').fadeOut(0);
});
</script>
<script src="<?php echo base_url(); ?>assets/libs/parsleyjs/parsley.min.js"></script>
<script src="<?php echo base_url(); ?>assets/js/pages/form-validation.init.js"></script>
<script src="<?php echo base_url(); ?>assets/libs/sweetalert2/sweetalert2.min.js"></script> 
<script src="<?php echo base_url(); ?>assets/js/pages/sweet-alerts.init.js"></script>
<script src="<?php echo base_url(); ?>assets/libs/bootstrap-datepicker/js/bootstrap-datepicker.min.js"></script> 
<script src="<?php echo base_url(); ?>assets/libs/bootstrap-timepicker/js/bootstrap-timepicker.min.js"></script>
<script src="<?php echo base_url(); ?>assets/libs/bs-custom-file-input/bs-custom-file-input.min.js"></script>
<script src="<?php echo base_url(); ?>assets/js/pages/form-element.init.js"></script>
<script src="<?php echo base_url(); ?>assets/libs/tinymce/tinymce.min.js"></script> 
<script src="<?php echo base_url(); ?>assets/libs/summernote/summernote-bs4.min.js"></script> 
<script src="<?php echo base_url(); ?>assets/js/pages/form-editor.init.js"></script>
<script src="<?php echo base_url(); ?>assets/libs/jquery.repeater/jquery.repeater.min.js"></script>
<script src="<?php echo base_url(); ?>assets/js/pages/form-repeater.int.js"></script>
<script src="<?php echo base_url(); ?>assets/libs/select2/js/select2.min.js"></script>
<script src="<?php echo base_url(); ?>assets/js/pages/form-advanced.init.js"></script>
<script src="<?php echo base_url(); ?>assets/js/app.js"></script>
<script src="<?php echo base_url(); ?>assets/js/theme-select.js?v=<?php echo @filemtime(FCPATH.'assets/js/theme-select.js'); ?>"></script>
<?php $this->load->view('include/theme_settings_panel'); ?>
<!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.20/summernote-bs4.min.js"></script> -->
<?php
if (isset($extra_js) && is_array($extra_js) && count($extra_js) > 0) {
    foreach ($extra_js as $js) {
        echo '<script src="' . base_url() . 'assets/js/custom/' . $js . '.js" ></script>';
    }
}
?> 