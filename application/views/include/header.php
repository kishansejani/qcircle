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
    <?php $this->load->helper('theme'); echo render_theme_css_vars(); ?>
    <script type="text/javascript">
        var BASEURL = "<?php echo base_url(); ?>";
        var CONTROLLER = "<?php echo (isset($controller) ? $controller : ""); ?>";
    </script>
</head>
<body data-topbar="light" data-layout="horizontal" data-layout-size="boxed">
<div id="layout-wrapper">
    <header id="page-topbar">
        <div class="navbar-header">
            <div class="d-flex">
                <div class="navbar-brand-box">
                    <a href="<?php echo base_url(); ?>" class="logo logo-dark">
                    <span class="logo-lg">
                    <img src="<?php echo base_url(); ?>assets/images/qcircle-agriculture-logo.png" alt="QCircle Agriculture" height="56">
                    </span>
                    </a> 
                </div>
                <button type="button" class="btn btn-sm px-3 font-size-16 d-lg-none header-item waves-effect waves-light" data-toggle="collapse" data-target="#topnav-menu-content">
                <i class="fa fa-fw fa-bars"></i>
                </button>  
            </div>
            <div class="d-flex">  
                <div class="dropdown d-inline-block">
                    <button type="button" class="btn header-item noti-icon waves-effect" id="page-header-notifications-dropdown"
                        data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <i class="bx bx-bell bx-tada"></i>
                    <span class="badge badge-danger badge-pill">3</span>
                    </button>
                    <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right p-0"
                        aria-labelledby="page-header-notifications-dropdown">
                        <div class="p-3">
                            <div class="row align-items-center">
                                <div class="col">
                                    <h6 class="m-0" key="t-notifications"> Notifications </h6>
                                </div>
                                <div class="col-auto">
                                    <a href="#!" class="small" key="t-view-all"> View All</a>
                                </div>
                            </div>
                        </div>
                        <div data-simplebar style="max-height: 230px;">
                            <a href="#" class="text-reset notification-item">
                                <div class="media">
                                    <div class="avatar-xs mr-3">
                                        <span class="avatar-title bg-primary rounded-circle font-size-16">
                                        <i class="bx bx-cart"></i>
                                        </span>
                                    </div>
                                    <div class="media-body">
                                        <h6 class="mt-0 mb-1" key="t-your-order">Your order is placed</h6>
                                        <div class="font-size-12 text-muted">
                                            <p class="mb-1" key="t-grammer">If several languages coalesce the grammar</p>
                                            <p class="mb-0"><i class="mdi mdi-clock-outline"></i> <span key="t-min-ago">3 min ago</span></p>
                                        </div>
                                    </div>
                                </div>
                            </a>
                            <a href="#" class="text-reset notification-item">
                                <div class="media">
                                    <img src="<?php echo base_url(); ?>assets/images/users/avatar-1.jpg"
                                        class="mr-3 rounded-circle avatar-xs" alt="user-pic">
                                    <div class="media-body">
                                        <h6 class="mt-0 mb-1">James Lemire</h6>
                                        <div class="font-size-12 text-muted">
                                            <p class="mb-1" key="t-simplified">It will seem like simplified English.</p>
                                            <p class="mb-0"><i class="mdi mdi-clock-outline"></i> <span key="t-hours-ago">1 hours ago</span></p>
                                        </div>
                                    </div>
                                </div>
                            </a>
                            <a href="#" class="text-reset notification-item">
                                <div class="media">
                                    <div class="avatar-xs mr-3">
                                        <span class="avatar-title bg-success rounded-circle font-size-16">
                                        <i class="bx bx-badge-check"></i>
                                        </span>
                                    </div>
                                    <div class="media-body">
                                        <h6 class="mt-0 mb-1" key="t-shipped">Your item is shipped</h6>
                                        <div class="font-size-12 text-muted">
                                            <p class="mb-1" key="t-grammer">If several languages coalesce the grammar</p>
                                            <p class="mb-0"><i class="mdi mdi-clock-outline"></i> <span key="t-min-ago">3 min ago</span></p>
                                        </div>
                                    </div>
                                </div>
                            </a>
                            <a href="#" class="text-reset notification-item">
                                <div class="media">
                                    <img src="<?php echo base_url(); ?>assets/images/users/avatar-1.jpg"
                                        class="mr-3 rounded-circle avatar-xs" alt="user-pic">
                                    <div class="media-body">
                                        <h6 class="mt-0 mb-1">Salena Layfield</h6>
                                        <div class="font-size-12 text-muted">
                                            <p class="mb-1" key="t-occidental">As a skeptical Cambridge friend of mine occidental.</p>
                                            <p class="mb-0"><i class="mdi mdi-clock-outline"></i> <span key="t-hours-ago">1 hours ago</span></p>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <div class="p-2 border-top">
                            <a class="btn btn-sm btn-link font-size-14 btn-block text-center" href="javascript:void(0)">
                            <i class="mdi mdi-arrow-right-circle mr-1"></i> <span key="t-view-more">View More..</span> 
                            </a>
                        </div>
                    </div>
                </div>
                <div class="dropdown d-inline-block">
                    <button type="button" class="btn header-item waves-effect" id="page-header-user-dropdown"
                        data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <img class="rounded-circle header-profile-user" src="<?php echo base_url(); ?>assets/images/users/avatar-1.jpg"
                        alt="Header Avatar">
                    <span class="d-none d-xl-inline-block ml-1" key="t-henry"><?php echo $this->session->userdata('username'); ?></span>
                    <i class="mdi mdi-chevron-down d-none d-xl-inline-block"></i>
                    </button>
                    <style type="text/css">
                        .VIpgJd-ZVi9od-ORHb-OEVmcd, .VIpgJd-ZVi9od-ORHb { visibility: hidden !important; }
                    </style>
                    <div class="dropdown-menu dropdown-menu-right">
                        <a class="dropdown-item" href="<?php echo base_url('profile'); ?>"><i class="bx bx-user font-size-16 align-middle mr-1"></i> <span key="t-profile">Profile</span></a> 
                        <div class="dropdown-divider"></div>
                          
                        <a class="dropdown-item text-danger" href="<?php echo base_url('logout')?>"><i class="bx bx-power-off font-size-16 align-middle mr-1 text-danger"></i> <span key="t-logout">Logout</span></a>
                    </div>
                </div>
            </div>
        </div>
    </header>
    <div class="topnav">
        <div class="container-fluid">
            <nav class="navbar navbar-light navbar-expand-lg topnav-menu">
                <div class="collapse navbar-collapse" id="topnav-menu-content">
                    <ul class="navbar-nav">   
                        <?php if($this->session->userdata('user_id') == "1" && $this->session->userdata('u_type') == "Admin") { ?>    
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle arrow-none" href="#" id="topnav-item" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fas fa-cube mr-2"></i><span key="t-layouts">Qcircle</span> 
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
                                <i class="fas fa-stethoscope mr-2"></i><span key="t-apps">Healthcare</span> <div class="arrow-down"></div>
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
                                <i class="fas fa-leaf mr-2"></i><span key="t-layouts">Agriculture</span> 
                                <div class="arrow-down"></div>
                            </a>
                            <div class="dropdown-menu" aria-labelledby="topnav-item"> 
                                <div class="dropdown">  
                                    <a href="<?php echo base_url('order-master'); ?>" class="dropdown-item">Order</a>  
                                    <a href="<?php echo base_url('pulses-quality'); ?>" class="dropdown-item">Pulses - Quality</a>  
                                    <a href="<?php echo base_url('milk-quality'); ?>" class="dropdown-item">Milk - Quality</a>  
                                    <a href="<?php echo base_url('delivery-master'); ?>" class="dropdown-item">Delivery</a>    
                                </div>  
                            </div>
                        </li> 
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle arrow-none" href="#" id="topnav-item" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fas fa-home mr-2"></i><span key="t-layouts">Space</span> 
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
                                <i class="fas fa-plane mr-2"></i><span key="t-layouts">Travel</span> 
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
                                <i class="fas fa-database mr-2"></i><span key="t-apps">Master</span> <div class="arrow-down"></div>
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
<?php if(can_access_leave()) { /* Q4 - Leave: Personnel and Doctor */ ?>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo base_url('leave-master'); ?>"><i class="bx bx-file mr-2"></i><span key="t-layouts">Leave</span></a>  
                        </li>
<?php } ?>                    
<?php if(rule_can_view('Personnel')) { /* Q5 Task / Q6 Schedule: Personnel (Administrator views everything) */ ?>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo base_url('task-master'); ?>"><i class="bx bx-file mr-2"></i><span key="t-layouts">Task</span></a>  
                        </li>
<?php } ?>                   
<?php if(rule_can_view('Personnel')) { /* Q5 Task / Q6 Schedule: Personnel (Administrator views everything) */ ?>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo base_url('employee-schedule'); ?>"><i class="bx bx-file mr-2"></i><span key="t-layouts">Schedule</span></a>  
                        </li>
<?php } ?>        
                         

                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo base_url('credit-master'); ?>"><i class="bx bx-file mr-2"></i><span key="t-layouts">Credit</span></a>  
                        </li>  
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo base_url('credit-stmt'); ?>"><i class="bx bx-file mr-2"></i><span key="t-layouts">Credit Statement</span></a>  
                        </li>                
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle arrow-none" href="#" id="topnav-pages" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fas fa-stethoscope mr-2"></i><span key="t-apps">Healthcare</span> <div class="arrow-down"></div>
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
<?php if(rule_can_view('7')) { /* QA17 Surgery: View 7 */ ?>
                                <a href="<?php echo base_url('surgery'); ?>" class="dropdown-item">Surgery</a>  
<?php } ?>
                            </div>
                        </li>            
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo base_url('order-master'); ?>"><i class="bx bx-file mr-2"></i><span key="t-layouts">Order</span></a>  
                        </li> 
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle arrow-none" href="#" id="topnav-item" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fas fa-home mr-2"></i><span key="t-layouts">Space</span> 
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
                                <i class="fas fa-plane mr-2"></i><span key="t-layouts">Travel</span> 
                                <div class="arrow-down"></div>
                            </a>
                            <div class="dropdown-menu" aria-labelledby="topnav-item"> 
                                <div class="dropdown"> 
                                    <a href="<?php echo base_url('preference'); ?>" class="dropdown-item">Preference</a>    
                                </div>  
                            </div>
                        </li>
                        <?php } ?>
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