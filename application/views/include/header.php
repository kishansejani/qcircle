<?php $u_type_id = $this->session->userdata('u_type_id'); ?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <title><?php echo (isset($page_title) ? $page_title : ""); ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="<?php echo base_url(); ?>assets/images/favicon.png">
    <link href="<?php echo base_url(); ?>assets/libs/owl.carousel/assets/owl.carousel.min.css" rel="stylesheet" type="text/css">
    <link href="<?php echo base_url(); ?>assets/libs/owl.carousel/assets/owl.theme.default.min.css" rel="stylesheet" type="text/css">    
    <link href="<?php echo base_url(); ?>assets/libs/datatables.net-bs4/css/dataTables.bootstrap4.min.css" rel="stylesheet" type="text/css" />
    <link href="<?php echo base_url(); ?>assets/libs/datatables.net-buttons-bs4/css/buttons.bootstrap4.min.css" rel="stylesheet" type="text/css" />
    <link href="<?php echo base_url(); ?>assets/libs/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css" rel="stylesheet" type="text/css" /> 
    <link href="<?php echo base_url(); ?>assets/libs/sweetalert2/sweetalert2.min.css" rel="stylesheet" type="text/css" />
    <link href="<?php echo base_url(); ?>assets/libs/bootstrap-datepicker/css/bootstrap-datepicker.min.css" rel="stylesheet" type="text/css"> 
    <link href="<?php echo base_url(); ?>assets/libs/%40chenfengyuan/datepicker/datepicker.min.css" rel="stylesheet" type="text/css">
    <link href="<?php echo base_url(); ?>assets/libs/bootstrap-timepicker/css/bootstrap-timepicker.min.css" rel="stylesheet" type="text/css">
    <link href="<?php echo base_url(); ?>assets/libs/summernote/summernote-bs4.min.css" rel="stylesheet" type="text/css" />
    <link href="<?php echo base_url(); ?>assets/libs/bootstrap-rating/bootstrap-rating.css" id="bootstrap-style" rel="stylesheet" type="text/css" />
    <link href="<?php echo base_url(); ?>assets/css/bootstrap.min.css" id="bootstrap-style" rel="stylesheet" type="text/css" />
    <link href="<?php echo base_url(); ?>assets/css/icons.min.css" rel="stylesheet" type="text/css" />
    <link href="<?php echo base_url(); ?>assets/css/app.min.css" id="app-style" rel="stylesheet" type="text/css" />
    <link href="<?php echo base_url(); ?>assets/libs/select2/css/select2.min.css" rel="stylesheet" type="text/css" />
    <link href="<?php echo base_url(); ?>assets/libs/magnific-popup/magnific-popup.css" rel="stylesheet" type="text/css">
    <link href="<?php echo base_url(); ?>assets/css/themes/quiet-luxury.css?v=<?php echo @filemtime(FCPATH.'assets/css/themes/quiet-luxury.css'); ?>" id="theme-style" rel="stylesheet" type="text/css" />
    <link href="<?php echo base_url(); ?>assets/css/responsive.css?v=<?php echo @filemtime(FCPATH.'assets/css/responsive.css'); ?>" rel="stylesheet" type="text/css" />
    <?php $this->load->helper('theme'); echo render_theme_css_vars(); ?>
    <script type="text/javascript">
        var BASEURL = "<?php echo base_url(); ?>";
        var CONTROLLER = "<?php echo (isset($controller) ? $controller : ""); ?>";
    </script>
</head>
<body data-topbar="light" data-layout="horizontal" data-layout-size="boxed">
<div id="layout-wrapper">
    <div class="topnav">
        <div class="container-fluid">
            <nav class="navbar navbar-light navbar-expand-lg topnav-menu">
                <button type="button" class="btn qc-menu-toggle d-lg-none" data-toggle="collapse" data-target="#topnav-menu-content">
                    <i class="fa fa-fw fa-bars"></i>
                </button>
                <div class="collapse navbar-collapse" id="topnav-menu-content">
                    <ul class="navbar-nav">   
                        <?php if($this->session->userdata('user_id') == "1" && $this->session->userdata('u_type') == "Admin") { ?>    
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle arrow-none" href="#" id="topnav-item" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <span key="t-layouts">Qcircle</span> 
                                <div class="arrow-down"></div>
                            </a>
                            <div class="dropdown-menu" aria-labelledby="topnav-item">                                 
                                <div class="dropdown">
                                    <a href="<?php echo base_url('stakeholder'); ?>" class="dropdown-item">Stakeholder</a> 
                                    <a href="<?php echo base_url('credit-master'); ?>" class="dropdown-item">Credit</a> 
                                    <a href="<?php echo base_url('credit-stmt'); ?>" class="dropdown-item">Credit Statement</a> 
                                    <a href="<?php echo base_url('leave-master'); ?>" class="dropdown-item">Leave</a> 
                                    <a href="<?php echo base_url('task-master'); ?>" class="dropdown-item">Task</a>
                                    <a href="<?php echo base_url('employee-schedule'); ?>" class="dropdown-item">Schedule</a>
                                    <a href="<?php echo base_url('personnel-earning-i'); ?>" class="dropdown-item">Personnel Earning I</a> 
                                    <a href="<?php echo base_url('personnel-earning-ii'); ?>" class="dropdown-item">Personnel Earning II</a> 
                                    <a href="<?php echo base_url('expense-i'); ?>" class="dropdown-item">Expense I</a> 
                                    <a href="<?php echo base_url('expense-ii'); ?>" class="dropdown-item">Expense II</a> 
                                    <a href="<?php echo base_url('income'); ?>" class="dropdown-item">Income</a> 
                                    <a href="<?php echo base_url('profit'); ?>" class="dropdown-item">Profit</a> 
                                    <a href="<?php echo base_url('system-verification'); ?>" class="dropdown-item">System Verification</a> 
                                    <a href="<?php echo base_url('inventory-i'); ?>" class="dropdown-item">Inventory I</a> 
                                    <a href="<?php echo base_url('inventory-ii'); ?>" class="dropdown-item">Inventory II</a> 
                                    <a href="<?php echo base_url('feedback'); ?>" class="dropdown-item">Feedback</a>
                                    <a href="<?php echo base_url('notification'); ?>" class="dropdown-item">Notification</a> 
                                </div>  
                            </div>
                        </li>  

                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle arrow-none" href="#" id="topnav-pages" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <span key="t-apps">Healthcare</span> <div class="arrow-down"></div>
                            </a>
                            <div class="dropdown-menu" aria-labelledby="topnav-pages">
                                 
                                <a href="<?php echo base_url('patient-appointment'); ?>" class="dropdown-item">Patient Appointment</a> 
                                <a href="<?php echo base_url('intraocular-pressure'); ?>" class="dropdown-item">Intraocular Pressure</a>                                     
                                <a href="<?php echo base_url('history'); ?>" class="dropdown-item">History</a>                                     
                                <a href="<?php echo base_url('vision'); ?>" class="dropdown-item">Vision</a>   
                                <a href="<?php echo base_url('refraction-i'); ?>" class="dropdown-item">Refraction I</a> 
                                <a href="<?php echo base_url('dilation'); ?>" class="dropdown-item">Dilation</a> 
                                <a href="<?php echo base_url('refraction-ii'); ?>" class="dropdown-item">Refraction II</a> 

                                <a href="<?php echo base_url('diagnosis-i'); ?>" class="dropdown-item">Diagnosis I</a>  
                                <a href="<?php echo base_url('diagnosis-ii'); ?>" class="dropdown-item">Diagnosis II</a>  
                                <a href="<?php echo base_url('diagnosis-test'); ?>" class="dropdown-item">Diagnostic Test</a>  
                                <a href="<?php echo base_url('blood-test'); ?>" class="dropdown-item">Blood Test</a>  
                                <a href="<?php echo base_url('diagnosis-referral'); ?>" class="dropdown-item">Diagnosis Referral</a>
                                 

                                <a href="<?php echo base_url('optical-lens'); ?>" class="dropdown-item">Optical Lens</a> 
                                <a href="<?php echo base_url('optical-frame'); ?>" class="dropdown-item">Optical Frame</a> 

                               
                                <a href="<?php echo base_url('optical-delivery'); ?>" class="dropdown-item">Optical Delivery</a> 
                                <a href="<?php echo base_url('counselling'); ?>" class="dropdown-item">Counselling</a>  
                                <a href="<?php echo base_url('surgery'); ?>" class="dropdown-item">Surgery</a> 
                                <a href="<?php echo base_url('pharmacy'); ?>" class="dropdown-item">Pharmacy</a> 
                            </div>
                        </li> 
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle arrow-none" href="#" id="topnav-item" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <span key="t-layouts">Agriculture</span> 
                                <div class="arrow-down"></div>
                            </a>
                            <div class="dropdown-menu" aria-labelledby="topnav-item"> 
                                <div class="dropdown">  
                                    <a href="<?php echo base_url('order-master'); ?>" class="dropdown-item">Order</a>  
                                    <a href="<?php echo base_url('order-ii'); ?>" class="dropdown-item">Order II</a>
                                    <a href="<?php echo base_url('agri-sell'); ?>" class="dropdown-item">Sell</a>
                                    <a href="<?php echo base_url('pulses-quality'); ?>" class="dropdown-item">Pulses - Quality</a>  
                                    <a href="<?php echo base_url('milk-quality'); ?>" class="dropdown-item">Milk - Quality</a>  
                                    <a href="<?php echo base_url('delivery-master'); ?>" class="dropdown-item">Delivery</a>    
                                    <a href="<?php echo base_url('retail-pack-local'); ?>" class="dropdown-item">Retail Pack - Local</a>
                                    <a href="<?php echo base_url('bulk-pack-local'); ?>" class="dropdown-item">Bulk Pack - Local</a>
                                    <a href="<?php echo base_url('retail-pack-export'); ?>" class="dropdown-item">Retail Pack - Export</a>
                                    <a href="<?php echo base_url('bulk-pack-export'); ?>" class="dropdown-item">Bulk Pack - Export</a>
                                    <a href="<?php echo base_url('import'); ?>" class="dropdown-item">Import</a>
                                </div>  
                            </div>
                        </li> 
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle arrow-none" href="#" id="topnav-item" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <span key="t-layouts">Space</span> 
                                <div class="arrow-down"></div>
                            </a>
                            <div class="dropdown-menu" aria-labelledby="topnav-item"> 
                                <div class="dropdown">  
                                    <a href="<?php echo base_url('amount'); ?>" class="dropdown-item">Profit</a>    
                                </div>  
                            </div>
                        </li>


                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle arrow-none" href="#" id="topnav-item" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <span key="t-layouts">Travel</span> 
                                <div class="arrow-down"></div>
                            </a>
                            <div class="dropdown-menu" aria-labelledby="topnav-item"> 
                                <div class="dropdown"> 
                                    <a href="<?php echo base_url('preference'); ?>" class="dropdown-item">Preference</a>    
                                </div>  
                            </div>
                        </li>  

                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle arrow-none" href="#" id="topnav-pages" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <span key="t-apps">Master</span> <div class="arrow-down"></div>
                            </a>
                            <div class="dropdown-menu" aria-labelledby="topnav-pages">
                                <a href="<?php echo base_url('diagnosis-type'); ?>" class="dropdown-item">Diagnosis</a>  
                                <a href="<?php echo base_url('personnel'); ?>" class="dropdown-item">Personnel </a>                                      
                                <a href="<?php echo base_url('product-master'); ?>" class="dropdown-item">Product</a>                                      
                                <div class="dropdown">
                                    <a class="dropdown-item dropdown-toggle arrow-none" href="#" 
                                        role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        <span key="t-h">History</span> <div class="arrow-down"></div>
                                    </a>
                                    <div class="dropdown-menu" aria-labelledby="topnav-h">
                                        <a href="<?php echo base_url('complaint'); ?>" class="dropdown-item">Complaint</a> 
                                        <a href="<?php echo base_url('diastolic'); ?>" class="dropdown-item">Diastolic</a>   
                                        <a href="<?php echo base_url('systolic'); ?>" class="dropdown-item">Systolic</a> 
                                    </div>
                                </div> 
                                <div class="dropdown">
                                    <a class="dropdown-item dropdown-toggle arrow-none" href="#" 
                                        role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        <span key="t-v">Vision</span> <div class="arrow-down"></div>
                                    </a>
                                    <div class="dropdown-menu" aria-labelledby="topnav-v">
                                        <a href="<?php echo base_url('vision1'); ?>" class="dropdown-item">Vision 1</a>   
                                        <a href="<?php echo base_url('vision2'); ?>" class="dropdown-item">Vision 2</a>  
                                    </div>
                                </div>  
                                <a href="<?php echo base_url('schedule-master'); ?>" class="dropdown-item">Schedule</a>    
                            </div>
                        </li> 



                        <?php } else { ?>                      
<?php if(can_access_leave()) { ?>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo base_url('leave-master'); ?>"><span key="t-layouts">Leave</span></a>  
                        </li>
<?php } ?>                    
<?php if(rule_can_view('Personnel')) { ?>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo base_url('task-master'); ?>"><span key="t-layouts">Task</span></a>  
                        </li>
<?php } ?>                   
<?php if(rule_can_view('Personnel')) { ?>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo base_url('employee-schedule'); ?>"><span key="t-layouts">Schedule</span></a>  
                        </li>
<?php } ?>        
                         

                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo base_url('credit-master'); ?>"><span key="t-layouts">Credit</span></a>  
                        </li>  
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo base_url('credit-stmt'); ?>"><span key="t-layouts">Credit Statement</span></a>  
                        </li>                
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle arrow-none" href="#" id="topnav-pages" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <span key="t-apps">Healthcare</span> <div class="arrow-down"></div>
                            </a>
                            <div class="dropdown-menu" aria-labelledby="topnav-pages">
                                                                      
                                 

                                <a href="<?php echo base_url('patient-appointment'); ?>" class="dropdown-item">Patient Appointment</a>   
                                <div class="dropdown">
                                    <a class="dropdown-item dropdown-toggle arrow-none" href="#" 
                                        role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        <span key="t-counselling">Counselling</span> <div class="arrow-down"></div>
                                    </a>
                                    <div class="dropdown-menu" aria-labelledby="topnav-counselling">
                                        <a href="<?php echo base_url('diagnosis-type'); ?>" class="dropdown-item">Diagnosis</a>  
                                        <a href="<?php echo base_url('diagnosis-referral'); ?>" class="dropdown-item">Diagnosis Referral</a>
                                        <a href="<?php echo base_url('counselling'); ?>" class="dropdown-item">Counselling</a>
                                    </div>
                                </div> 
<?php if(rule_can_view('7')) { ?>
                                <a href="<?php echo base_url('surgery'); ?>" class="dropdown-item">Surgery</a>  
<?php } ?>
                            </div>
                        </li>            
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo base_url('order-master'); ?>"><span key="t-layouts">Order</span></a>  
                        </li> 
<?php if($this->session->userdata('u_type') == 'Personnel') { ?>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle arrow-none" href="#" id="topnav-agri" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <span key="t-layouts">Agriculture</span>
                                <div class="arrow-down"></div>
                            </a>
                            <div class="dropdown-menu" aria-labelledby="topnav-agri">
                                <a href="<?php echo base_url('order-ii'); ?>" class="dropdown-item">Order II</a>
                                <a href="<?php echo base_url('agri-sell'); ?>" class="dropdown-item">Sell</a>
                                <a href="<?php echo base_url('retail-pack-local'); ?>" class="dropdown-item">Retail Pack - Local</a>
                                <a href="<?php echo base_url('bulk-pack-local'); ?>" class="dropdown-item">Bulk Pack - Local</a>
                                <a href="<?php echo base_url('retail-pack-export'); ?>" class="dropdown-item">Retail Pack - Export</a>
                                <a href="<?php echo base_url('bulk-pack-export'); ?>" class="dropdown-item">Bulk Pack - Export</a>
                                <a href="<?php echo base_url('import'); ?>" class="dropdown-item">Import</a>
                            </div>
                        </li>
<?php } ?>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle arrow-none" href="#" id="topnav-item" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <span key="t-layouts">Space</span> 
                                <div class="arrow-down"></div>
                            </a>
                            <div class="dropdown-menu" aria-labelledby="topnav-item"> 
                                <div class="dropdown">  
                                    <a href="<?php echo base_url('amount'); ?>" class="dropdown-item">Profit</a>    
                                </div>  
                            </div>
                        </li>


                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle arrow-none" href="#" id="topnav-item" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <span key="t-layouts">Travel</span> 
                                <div class="arrow-down"></div>
                            </a>
                            <div class="dropdown-menu" aria-labelledby="topnav-item"> 
                                <div class="dropdown"> 
                                    <a href="<?php echo base_url('preference'); ?>" class="dropdown-item">Preference</a>    
                                </div>  
                            </div>
                        </li>
                        <?php } ?>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle arrow-none" href="#" id="page-header-user-dropdown" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <span key="t-henry"><?php echo $this->session->userdata('username'); ?></span>
                                <div class="arrow-down"></div>
                            </a>
                            <div class="dropdown-menu" aria-labelledby="page-header-user-dropdown">
                                <a class="dropdown-item" href="<?php echo base_url('profile'); ?>"><span key="t-profile">Profile</span></a>
<?php if(is_admin_user()) { ?>
                                <a class="dropdown-item" href="<?php echo base_url('email-settings'); ?>"><span>Email Settings</span></a>
<?php } ?>
                                <a class="dropdown-item text-danger" href="<?php echo base_url('logout')?>"><span key="t-logout">Logout</span></a>
                            </div>
                        </li>
                    </ul>
                </div>
            </nav>
        </div>
    </div>  
    <div id="alert_div">
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="mdi mdi-check-all mr-2"></i>
            <span class="alert-success-msg"></span>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">×</span>
            </button>
        </div>
        <div class="alert alert-danger alert-dismissible fade show" role="alert" >
            <i class="mdi mdi-block-helper mr-2"></i>
            <span class="alert-danger-msg"></span>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">×</span>
            </button>
        </div>  
    </div>