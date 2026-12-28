<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
| -------------------------------------------------------------------------
| URI ROUTING
| -------------------------------------------------------------------------
| This file lets you re-map URI requests to specific controller functions.
|
| Typically there is a one-to-one relationship between a URL string
| and its corresponding controller class/method. The segments in a
| URL normally follow this pattern:
|
|	example.com/class/method/id/
|
| In some instances, however, you may want to remap this relationship
| so that a different class/function is called than the one
| corresponding to the URL.
|
| Please see the user guide for complete details:
|
|	http://codeigniter.com/user_guide/general/routing.html
|
| -------------------------------------------------------------------------
| RESERVED ROUTES
| -------------------------------------------------------------------------
|
| There are three reserved routes:
|
|	$route['default_controller'] = 'welcome';
|
| This route indicates which controller class should be loaded if the
| URI contains no data. In the above example, the "welcome" class
| would be loaded.
|
|	$route['404_override'] = 'errors/page_missing';
|
| This route will tell the Router which controller/method to use if those
| provided in the URL cannot be matched to a valid route.
|
|	$route['translate_uri_dashes'] = FALSE;
|
| This is not exactly a route, but allows you to automatically route
| controller and method names that contain dashes. '-' isn't a valid
| class or method name character, so it requires translation.
| When you set this option to TRUE, it will replace ALL dashes in the
| controller and method URI segments.
|
| Examples:	my-controller/index	-> my_controller/index
|		my-controller/my-method	-> my_controller/my_method
*/
$route['default_controller'] = 'Login';
$route['404_override'] = '';
$route['translate_uri_dashes'] = TRUE; 

$route['set-schedule'] = 'Set_Schedule';  
$route['welcome'] = 'Welcome';  
$route['login'] = 'Login';  
$route['recover-password'] = 'Login/recover_password';  
$route['sign-up'] = 'Login/sign_up';   
$route['register'] = 'Login/register'; 
$route['getStateList'] = 'Login/getStateList';
$route['getCityList'] = 'Login/getCityList';

$route['check_auth'] = 'Login/check_auth';   
$route['logout'] = 'Login/logout';   

$route['profile'] = 'Profile';
$route['profile/update_data'] = 'Profile/update_data';
$route['profile/update_password'] = 'Profile/update_password';
$route['profile/update_client_data'] = 'Profile/update_client_data';
$route['profile/update_client_password'] = 'Profile/update_client_password';
$route['profile/update_doctor_data'] = 'Profile/update_doctor_data';
$route['profile/update_doctor_password'] = 'Profile/update_doctor_password';

$route['stakeholder'] = 'Stakeholder';
$route['manage-stakeholder'] = 'Stakeholder/Manage_Stakeholder';
$route['stakeholder/update_column'] = 'Stakeholder/update_column';
$route['stakeholder/get_details'] = 'Stakeholder/get_details';
$route['stakeholder/ajax_list'] = 'Stakeholder/ajax_list';
$route['stakeholder/category_deactive/(:any)'] = 'Stakeholder/category_deactive/$1';
$route['stakeholder/category_active/(:any)'] = 'Stakeholder/category_active/$1';
$route['stakeholder/ajax_edit/(:any)'] = 'Stakeholder/ajax_edit/$1';
$route['stakeholder/ajax_add'] = 'Stakeholder/ajax_add';
$route['stakeholder/ajax_update'] = 'Stakeholder/ajax_update';
$route['stakeholder/ajax_delete/(:any)'] = 'Stakeholder/ajax_delete/$1';
$route['stakeholder/business_II_set'] = 'Stakeholder/business_II_set';

$route['personnel'] = 'Personnel';
$route['personnel/ajax_list'] = 'Personnel/ajax_list';
$route['personnel/ajax_edit/(:any)'] = 'Personnel/ajax_edit/$1';
$route['personnel/ajax_update'] = 'Personnel/ajax_update';
$route['personnel/get_details'] = 'Personnel/get_details';

$route['task-master'] = 'Task_Master';
$route['task-master/ajax_list'] = 'Task_Master/ajax_list';
$route['task-master/t_verified_yes/(:any)'] = 'Task_Master/t_verified_yes/$1';
$route['task-master/status_complete/(:any)'] = 'Task_Master/status_complete/$1';
$route['task-master/status_pending/(:any)'] = 'Task_Master/status_pending/$1';
$route['task-master/ajax_edit/(:any)'] = 'Task_Master/ajax_edit/$1';
$route['task-master/ajax_add'] = 'Task_Master/ajax_add';
$route['task-master/ajax_update'] = 'Task_Master/ajax_update';
$route['task-master/ajax_delete/(:any)'] = 'Task_Master/ajax_delete/$1';

$route['schedule-master'] = 'Schedule_Master';
$route['schedule-master/ajax_list'] = 'Schedule_Master/ajax_list'; 
$route['schedule-master/status_complete/(:any)'] = 'Schedule_Master/status_complete/$1';
$route['schedule-master/status_pending/(:any)'] = 'Schedule_Master/status_pending/$1';
$route['schedule-master/ajax_add'] = 'Schedule_Master/ajax_add';
$route['schedule-master/ajax_edit/(:any)'] = 'Schedule_Master/ajax_edit/$1';
$route['schedule-master/ajax_update'] = 'Schedule_Master/ajax_update';
$route['schedule-master/ajax_delete/(:any)'] = 'Schedule_Master/ajax_delete/$1';

$route['opd-schedule'] = 'OPD_Schedule';
$route['opd-schedule/ajax_list'] = 'OPD_Schedule/ajax_list'; 
$route['opd-schedule/status_complete/(:any)'] = 'OPD_Schedule/status_complete/$1';
$route['opd-schedule/status_pending/(:any)'] = 'OPD_Schedule/status_pending/$1';
$route['opd-schedule/ajax_add'] = 'OPD_Schedule/ajax_add';
$route['opd-schedule/ajax_edit/(:any)'] = 'OPD_Schedule/ajax_edit/$1';
$route['opd-schedule/ajax_update'] = 'OPD_Schedule/ajax_update';
$route['opd-schedule/ajax_delete/(:any)'] = 'OPD_Schedule/ajax_delete/$1';
$route['opd-schedule/sm_work_status/(:any)'] = 'OPD_Schedule/sm_work_status/$1';

$route['employee-schedule'] = 'Employee_Schedule';
$route['employee-schedule/ajax_list'] = 'Employee_Schedule/ajax_list'; 
$route['employee-schedule/status_complete/(:any)'] = 'Employee_Schedule/status_complete/$1';
$route['employee-schedule/status_pending/(:any)'] = 'Employee_Schedule/status_pending/$1';
$route['employee-schedule/ajax_add'] = 'Employee_Schedule/ajax_add';
$route['employee-schedule/ajax_edit/(:any)'] = 'Employee_Schedule/ajax_edit/$1';
$route['employee-schedule/ajax_update'] = 'Employee_Schedule/ajax_update';
$route['employee-schedule/ajax_delete/(:any)'] = 'Employee_Schedule/ajax_delete/$1';
$route['employee-schedule/sm_work_status/(:any)'] = 'Employee_Schedule/sm_work_status/$1';



$route['surgery-schedule'] = 'Surgery_Schedule';
$route['surgery-schedule/ajax_list'] = 'Surgery_Schedule/ajax_list'; 
$route['surgery-schedule/status_complete/(:any)'] = 'Surgery_Schedule/status_complete/$1';
$route['surgery-schedule/status_pending/(:any)'] = 'Surgery_Schedule/status_pending/$1';
$route['surgery-schedule/ajax_add'] = 'Surgery_Schedule/ajax_add';
$route['surgery-schedule/ajax_edit/(:any)'] = 'Surgery_Schedule/ajax_edit/$1';
$route['surgery-schedule/ajax_update'] = 'Surgery_Schedule/ajax_update';
$route['surgery-schedule/ajax_delete/(:any)'] = 'Surgery_Schedule/ajax_delete/$1';
$route['surgery-schedule/sm_work_status/(:any)'] = 'Surgery_Schedule/sm_work_status/$1';

$route['leave-master'] = 'Leave_Master';
$route['leave-master/ajax_list'] = 'Leave_Master/ajax_list';
$route['leave-master/l_substitute/(:any)'] = 'Leave_Master/l_substitute/$1';
$route['leave-master/l_warning_1_deactive/(:any)'] = 'Leave_Master/l_warning_1_deactive/$1';
$route['leave-master/l_warning_1_active/(:any)'] = 'Leave_Master/l_warning_1_active/$1';
$route['leave-master/l_warning_2_deactive/(:any)'] = 'Leave_Master/l_warning_2_deactive/$1';
$route['leave-master/l_warning_2_active/(:any)'] = 'Leave_Master/l_warning_2_active/$1';
$route['leave-master/l_warning_3_deactive/(:any)'] = 'Leave_Master/l_warning_3_deactive/$1';
$route['leave-master/l_warning_3_active/(:any)'] = 'Leave_Master/l_warning_3_active/$1';
$route['leave-master/ajax_edit/(:any)'] = 'Leave_Master/ajax_edit/$1';
$route['leave-master/ajax_add'] = 'Leave_Master/ajax_add';
$route['leave-master/ajax_update'] = 'Leave_Master/ajax_update';
$route['leave-master/ajax_delete/(:any)'] = 'Leave_Master/ajax_delete/$1';

$route['credit-master'] = 'Credit_Master';
$route['credit-master/ajax_list'] = 'Credit_Master/ajax_list';
$route['credit-master/category_deactive/(:any)'] = 'Credit_Master/category_deactive/$1';
$route['credit-master/category_active/(:any)'] = 'Credit_Master/category_active/$1';
$route['credit-master/ajax_edit/(:any)'] = 'Credit_Master/ajax_edit/$1';
$route['credit-master/ajax_add'] = 'Credit_Master/ajax_add';
$route['credit-master/ajax_update'] = 'Credit_Master/ajax_update';
$route['credit-master/ajax_delete/(:any)'] = 'Credit_Master/ajax_delete/$1';
$route['credit-master/verified_yes/(:any)'] = 'Credit_Master/verified_yes/$1';
$route['credit-master/credit_by/(:any)'] = 'Credit_Master/credit_by/$1';

 

$route['leave'] = 'Leave_Master';
$route['leave/ajax_list'] = 'Leave_Master/ajax_list';
$route['leave/category_deactive/(:any)'] = 'Leave_Master/category_deactive/$1';
$route['leave/category_active/(:any)'] = 'Leave_Master/category_active/$1';
$route['leave/ajax_edit/(:any)'] = 'Leave_Master/ajax_edit/$1';
$route['leave/ajax_add'] = 'Leave_Master/ajax_add';
$route['leave/ajax_update'] = 'Leave_Master/ajax_update';
$route['leave/ajax_delete/(:any)'] = 'Leave_Master/ajax_delete/$1';

$route['task'] = 'Task_Master';
$route['task/ajax_list'] = 'Task_Master/ajax_list';
$route['task/status_pending/(:any)'] = 'Task_Master/status_pending/$1';
$route['task/status_complete/(:any)'] = 'Task_Master/status_complete/$1';
$route['task/ajax_edit/(:any)'] = 'Task_Master/ajax_edit/$1';
$route['task/ajax_add'] = 'Task_Master/ajax_add';
$route['task/ajax_update'] = 'Task_Master/ajax_update';
$route['task/ajax_delete/(:any)'] = 'Task_Master/ajax_delete/$1';

$route['agri-product-master'] = 'Agri_Product_Master';
$route['agri-product-master/ajax_list'] = 'Agri_Product_Master/ajax_list';
$route['agri-product-master/status_deactive/(:any)'] = 'Agri_Product_Master/status_deactive/$1';
$route['agri-product-master/status_active/(:any)'] = 'Agri_Product_Master/status_active/$1';
$route['agri-product-master/ajax_edit/(:any)'] = 'Agri_Product_Master/ajax_edit/$1';
$route['agri-product-master/ajax_add'] = 'Agri_Product_Master/ajax_add';
$route['agri-product-master/ajax_update'] = 'Agri_Product_Master/ajax_update';
$route['agri-product-master/ajax_delete/(:any)'] = 'Agri_Product_Master/ajax_delete/$1';


$route['personnel-earning-i'] = 'Personnel_Earning_I';
$route['personnel-earning-i/ajax_list'] = 'Personnel_Earning_I/ajax_list';
$route['personnel-earning-i/datatable_list_filterlist'] = 'Personnel_Earning_I/datatable_list_filterlist';
$route['personnel-earning-i/category_deactive/(:any)'] = 'Personnel_Earning_I/category_deactive/$1';
$route['personnel-earning-i/category_active/(:any)'] = 'Personnel_Earning_I/category_active/$1';
$route['personnel-earning-i/ajax_edit/(:any)'] = 'Personnel_Earning_I/ajax_edit/$1';
$route['personnel-earning-i/ajax_add'] = 'Personnel_Earning_I/ajax_add';
$route['personnel-earning-i/ajax_update'] = 'Personnel_Earning_I/ajax_update';
$route['personnel-earning-i/ajax_delete/(:any)'] = 'Personnel_Earning_I/ajax_delete/$1';


$route['personnel-earning-ii'] = 'Personnel_Earning_II';
$route['personnel-earning-ii/ajax_list'] = 'Personnel_Earning_II/ajax_list';
$route['personnel-earning-ii/get_details'] = 'Personnel_Earning_II/get_details';
$route['personnel-earning-ii/ajax_list_new'] = 'Personnel_Earning_II/ajax_list_new';
$route['personnel-earning-ii/datatable_list_filterlist'] = 'Personnel_Earning_II/datatable_list_filterlist';

// $route['expense-i'] = 'Expense_I';
// $route['expense-i/ajax_list'] = 'Expense_I/ajax_list';
// $route['expense-i/category_deactive/(:any)'] = 'Expense_I/category_deactive/$1';
// $route['expense-i/category_active/(:any)'] = 'Expense_I/category_active/$1';
// $route['expense-i/ajax_edit/(:any)'] = 'Expense_I/ajax_edit/$1';
// $route['expense-i/ajax_add'] = 'Expense_I/ajax_add';
// $route['expense-i/ajax_update'] = 'Expense_I/ajax_update';
// $route['expense-i/ajax_delete/(:any)'] = 'Expense_I/ajax_delete/$1';

$route['expense-i'] = 'Expense_I';
$route['expense-i/ajax_list'] = 'Expense_I/ajax_list';
$route['expense-i/getProduct'] = 'Expense_I/getProduct';
$route['expense-i/getSubHead'] = 'Expense_I/getSubHead';
$route['expense-i/ajax_add'] = 'Expense_I/ajax_add';
$route['expense-i/ajax_delete/(:any)'] = 'Expense_I/ajax_delete/$1';
$route['expense-i/paid/(:any)'] = 'Expense_I/paid/$1';
$route['expense-i/get_data/(:any)'] = 'Expense_I/get_data/$1';
$route['expense-i/get_details'] = 'Expense_I/get_details';

$route['expense-ii'] = 'Expense_II';
$route['expense-ii/ajax_list'] = 'Expense_II/ajax_list';
$route['expense-ii/getSubHead'] = 'Expense_II/getSubHead';
$route['expense-ii/ajax_add'] = 'Expense_II/ajax_add';
$route['expense-ii/ajax_delete/(:any)'] = 'Expense_II/ajax_delete/$1';
$route['expense-ii/paid/(:any)'] = 'Expense_II/paid/$1';


$route['income'] = 'Income';
$route['income/ajax_list'] = 'Income/ajax_list';
$route['income/verification/(:any)'] = 'Income/verification/$1';
$route['income/get_details'] = 'Income/get_details';
// $route['income/category_deactive/(:any)'] = 'Income/category_deactive/$1';
// $route['income/category_active/(:any)'] = 'Income/category_active/$1';
// $route['income/ajax_edit/(:any)'] = 'Income/ajax_edit/$1';
// $route['income/ajax_add'] = 'Income/ajax_add';
// $route['income/ajax_update'] = 'Income/ajax_update';
// $route['income/ajax_delete/(:any)'] = 'Income/ajax_delete/$1';

$route['profit'] = 'Profit';
$route['profit/ajax_list'] = 'Profit/ajax_list';
$route['profit/category_deactive/(:any)'] = 'Profit/category_deactive/$1';
$route['profit/category_active/(:any)'] = 'Profit/category_active/$1';
$route['profit/ajax_edit/(:any)'] = 'Profit/ajax_edit/$1';
$route['profit/ajax_add'] = 'Profit/ajax_add';
$route['profit/ajax_update'] = 'Profit/ajax_update';
$route['profit/ajax_delete/(:any)'] = 'Profit/ajax_delete/$1';

$route['system-verification'] = 'System_Verification';
$route['system-verification/get_credit_data'] = 'System_Verification/get_credit_data';
$route['system-verification/ajax_list'] = 'System_Verification/ajax_list';
$route['system-verification/category_deactive/(:any)'] = 'System_Verification/category_deactive/$1';
$route['system-verification/category_active/(:any)'] = 'System_Verification/category_active/$1';
$route['system-verification/ajax_edit/(:any)'] = 'System_Verification/ajax_edit/$1';
$route['system-verification/ajax_add'] = 'System_Verification/ajax_add';
$route['system-verification/ajax_update'] = 'System_Verification/ajax_update';
$route['system-verification/ajax_delete/(:any)'] = 'System_Verification/ajax_delete/$1';

$route['inventory-i'] = 'Inventory_I';
$route['inventory-i/ajax_list'] = 'Inventory_I/ajax_list';

$route['credit-stmt'] = 'Credit_Stmt';
$route['credit-stmt/ajax_list'] = 'Credit_Stmt/ajax_list';
 

$route['inventory-2'] = 'Inventory_2';
$route['inventory-2/ajax_list'] = 'Inventory_2/ajax_list';
$route['inventory-2/category_deactive/(:any)'] = 'Inventory_2/category_deactive/$1';
$route['inventory-2/category_active/(:any)'] = 'Inventory_2/category_active/$1';
$route['inventory-2/ajax_edit/(:any)'] = 'Inventory_2/ajax_edit/$1';
$route['inventory-2/ajax_add'] = 'Inventory_2/ajax_add';
$route['inventory-2/ajax_update'] = 'Inventory_2/ajax_update';
$route['inventory-2/ajax_delete/(:any)'] = 'Inventory_2/ajax_delete/$1';

$route['feedback'] = 'Feedback';
$route['pending-feedback'] = 'Pending_Feedback';
$route['notification'] = 'Notification';
$route['notification/(:any)'] = 'Notification/index/$1';
$route['new-customers'] = 'Notification/legacy';
$route['feedback/ajax_list'] = 'Feedback/ajax_list';
$route['feedback/category_deactive/(:any)'] = 'Feedback/category_deactive/$1';
$route['feedback/category_active/(:any)'] = 'Feedback/category_active/$1';
$route['feedback/ajax_edit/(:any)'] = 'Feedback/ajax_edit/$1';
$route['feedback/ajax_add'] = 'Feedback/ajax_add';
$route['feedback/ajax_update'] = 'Feedback/ajax_update';
$route['feedback/ajax_delete/(:any)'] = 'Feedback/ajax_delete/$1';

$route['patient-appointment'] = 'Patient_Appointment';
$route['patient-appointment/ajax_list'] = 'Patient_Appointment/ajax_list';
$route['patient-appointment/category_deactive/(:any)'] = 'Patient_Appointment/category_deactive/$1';
$route['patient-appointment/category_active/(:any)'] = 'Patient_Appointment/category_active/$1';
$route['patient-appointment/ajax_edit/(:any)'] = 'Patient_Appointment/ajax_edit/$1';
$route['patient-appointment/ajax_add'] = 'Patient_Appointment/ajax_add';
$route['patient-appointment/ajax_update'] = 'Patient_Appointment/ajax_update';
$route['patient-appointment/ajax_delete/(:any)'] = 'Patient_Appointment/ajax_delete/$1';
$route['patient-appointment/get_data/(:any)'] = 'Patient_Appointment/get_data/$1';
$route['patient-appointment/patient_in/(:any)'] = 'Patient_Appointment/patient_in/$1';
$route['patient-appointment/patient_out/(:any)'] = 'Patient_Appointment/patient_out/$1';
$route['patient-appointment/iop/(:any)'] = 'Patient_Appointment/iop/$1';
$route['patient-appointment/counselling/(:any)'] = 'Patient_Appointment/counselling/$1';
$route['patient-appointment/refraction/(:any)'] = 'Patient_Appointment/refraction/$1';
$route['patient-appointment/history/(:any)'] = 'Patient_Appointment/history/$1';
$route['patient-appointment/diagnostic_test/(:any)'] = 'Patient_Appointment/diagnostic_test/$1';
$route['pa/getPAdata'] = 'Patient_Appointment/getPAdata';


$route['check-in-check-out'] = 'Check_in_Check_out';
$route['check-in-check-out/ajax_list'] = 'Check_in_Check_out/ajax_list';
$route['check-in-check-out/category_deactive/(:any)'] = 'Check_in_Check_out/category_deactive/$1';
$route['check-in-check-out/category_active/(:any)'] = 'Check_in_Check_out/category_active/$1';
$route['check-in-check-out/ajax_edit/(:any)'] = 'Check_in_Check_out/ajax_edit/$1';
$route['check-in-check-out/ajax_add'] = 'Check_in_Check_out/ajax_add';
$route['check-in-check-out/ajax_update'] = 'Check_in_Check_out/ajax_update';
$route['check-in-check-out/ajax_delete/(:any)'] = 'Check_in_Check_out/ajax_delete/$1';



$route['vision'] = 'Vision';
$route['vision/ajax_list'] = 'Vision/ajax_list';
$route['vision/category_deactive/(:any)'] = 'Vision/category_deactive/$1';
$route['vision/category_active/(:any)'] = 'Vision/category_active/$1';
$route['vision/ajax_edit/(:any)'] = 'Vision/ajax_edit/$1';
$route['vision/ajax_add'] = 'Vision/ajax_add';
$route['vision/ajax_update'] = 'Vision/ajax_update';
$route['vision/ajax_delete/(:any)'] = 'Vision/ajax_delete/$1';

$route['history'] = 'History';
$route['history/ajax_list'] = 'History/ajax_list';
$route['history/category_deactive/(:any)'] = 'History/category_deactive/$1';
$route['history/category_active/(:any)'] = 'History/category_active/$1';
$route['history/ajax_edit/(:any)'] = 'History/ajax_edit/$1';
$route['history/ajax_add'] = 'History/ajax_add';
$route['history/ajax_update'] = 'History/ajax_update';
$route['history/ajax_delete/(:any)'] = 'History/ajax_delete/$1';
$route['history/get_details'] = 'History/get_details';
$route['history-edit/(:any)'] = 'History/edit_history/$1';




$route['dilation'] = 'Dilation';
$route['dilation/ajax_list'] = 'Dilation/ajax_list';
$route['dilation/category_deactive/(:any)'] = 'Dilation/category_deactive/$1';
$route['dilation/category_active/(:any)'] = 'Dilation/category_active/$1';
$route['dilation/ajax_edit/(:any)'] = 'Dilation/ajax_edit/$1';
$route['dilation/ajax_add'] = 'Dilation/ajax_add';
$route['dilation/ajax_update'] = 'Dilation/ajax_update';
$route['dilation/ajax_delete/(:any)'] = 'Dilation/ajax_delete/$1';

$route['optical-lens'] = 'Optical_Lens';
$route['optical-lens/ajax_list'] = 'Optical_Lens/ajax_list';
$route['optical-lens/category_deactive/(:any)'] = 'Optical_Lens/category_deactive/$1';
$route['optical-lens/category_active/(:any)'] = 'Optical_Lens/category_active/$1';
$route['optical-lens/ajax_edit/(:any)'] = 'Optical_Lens/ajax_edit/$1';
$route['optical-lens/ajax_add'] = 'Optical_Lens/ajax_add';
$route['optical-lens/ajax_update'] = 'Optical_Lens/ajax_update';
$route['optical-lens/ajax_delete/(:any)'] = 'Optical_Lens/ajax_delete/$1';
$route['optical-lens/get_data/(:any)'] = 'Optical_Lens/get_data/$1';
$route['optical-lens/get_details'] = 'Optical_Lens/get_details';

$route['optical-frame'] = 'Optical_Frame';
$route['optical-frame/ajax_list'] = 'Optical_Frame/ajax_list';
$route['optical-frame/category_deactive/(:any)'] = 'Optical_Frame/category_deactive/$1';
$route['optical-frame/category_active/(:any)'] = 'Optical_Frame/category_active/$1';
$route['optical-frame/ajax_edit/(:any)'] = 'Optical_Frame/ajax_edit/$1';
$route['optical-frame/ajax_add'] = 'Optical_Frame/ajax_add';
$route['optical-frame/ajax_update'] = 'Optical_Frame/ajax_update';
$route['optical-frame/ajax_delete/(:any)'] = 'Optical_Frame/ajax_delete/$1';
$route['optical-frame/get_data/(:any)'] = 'Optical_Frame/get_data/$1';
$route['optical-frame/get_details'] = 'Optical_Frame/get_details';

$route['optical-delivery'] = 'Optical_Delivery';
$route['optical-delivery/ajax_list'] = 'Optical_Delivery/ajax_list';
$route['optical-delivery/category_deactive/(:any)'] = 'Optical_Delivery/category_deactive/$1';
$route['optical-delivery/category_active/(:any)'] = 'Optical_Delivery/category_active/$1';
$route['optical-delivery/ajax_edit/(:any)'] = 'Optical_Delivery/ajax_edit/$1';
$route['optical-delivery/ajax_add'] = 'Optical_Delivery/ajax_add';
$route['optical-delivery/ajax_update'] = 'Optical_Delivery/ajax_update';
$route['optical-delivery/ajax_delete/(:any)'] = 'Optical_Delivery/ajax_delete/$1';
$route['optical-delivery/feedback'] = 'Optical_Delivery/feedback';
$route['optical-delivery/p_od_delivery2/(:any)'] = 'Optical_Delivery/p_od_delivery2/$1';
$route['optical-delivery/get_details'] = 'Optical_Delivery/get_details';

$route['pharmacy'] = 'Pharmacy';
$route['pharmacy/ajax_list'] = 'Pharmacy/ajax_list';
$route['pharmacy/category_deactive/(:any)'] = 'Pharmacy/category_deactive/$1';
$route['pharmacy/category_active/(:any)'] = 'Pharmacy/category_active/$1';
$route['pharmacy/ajax_edit/(:any)'] = 'Pharmacy/ajax_edit/$1';
$route['pharmacy/ajax_add'] = 'Pharmacy/ajax_add';
$route['pharmacy/ajax_update'] = 'Pharmacy/ajax_update';
$route['pharmacy/ajax_delete/(:any)'] = 'Pharmacy/ajax_delete/$1';
$route['pharmacy/get_data/(:any)'] = 'Pharmacy/get_data/$1';
$route['pharmacy/feedback'] = 'Pharmacy/feedback';
$route['pharmacy/p_ph_delivery2/(:any)'] = 'Pharmacy/p_ph_delivery2/$1';

$route['order-master'] = 'Order_Master';
$route['order-master/ajax_list'] = 'Order_Master/ajax_list';
$route['order-master/category_deactive/(:any)'] = 'Order_Master/category_deactive/$1';
$route['order-master/category_active/(:any)'] = 'Order_Master/category_active/$1';
$route['order-master/get_data/(:any)'] = 'Order_Master/get_data/$1';
$route['order-master/ajax_edit/(:any)'] = 'Order_Master/ajax_edit/$1';
$route['order-master/ajax_add'] = 'Order_Master/ajax_add';
$route['order-master/ajax_update'] = 'Order_Master/ajax_update';
$route['order-master/ajax_delete/(:any)'] = 'Order_Master/ajax_delete/$1';
$route['order-master/o_p_accept/(:any)'] = 'Order_Master/o_p_accept/$1';

$route['order-master/report-data'] = 'Order_Master/report_data'; 


$route['delivery-master'] = 'Delivery_Master';
$route['delivery-master/ajax_list'] = 'Delivery_Master/ajax_list';
$route['delivery-master/category_deactive/(:any)'] = 'Delivery_Master/category_deactive/$1';
$route['delivery-master/category_active/(:any)'] = 'Delivery_Master/category_active/$1';
$route['delivery-master/get_data/(:any)'] = 'Delivery_Master/get_data/$1';
$route['delivery-master/ajax_edit/(:any)'] = 'Delivery_Master/ajax_edit/$1';
$route['delivery-master/ajax_add'] = 'Delivery_Master/ajax_add';
$route['delivery-master/ajax_update'] = 'Delivery_Master/ajax_update';
$route['delivery-master/ajax_delete/(:any)'] = 'Delivery_Master/ajax_delete/$1';
$route['delivery-master/o_p_accept/(:any)'] = 'Delivery_Master/o_p_accept/$1';
$route['delivery-master/o_p_delivered_accept/(:any)'] = 'Delivery_Master/o_p_delivered_accept/$1';
$route['delivery-master/o_p_delivered/(:any)'] = 'Delivery_Master/o_p_delivered/$1';

$route['pulses-quality'] = 'Pulses_Quality';
$route['pulses-quality/ajax_list'] = 'Pulses_Quality/ajax_list';
$route['pulses-quality/category_deactive/(:any)'] = 'Pulses_Quality/category_deactive/$1';
$route['pulses-quality/category_active/(:any)'] = 'Pulses_Quality/category_active/$1';
$route['pulses-quality/ajax_edit/(:any)'] = 'Pulses_Quality/ajax_edit/$1';
$route['pulses-quality/pq_verification/(:any)'] = 'Pulses_Quality/pq_verification/$1';
$route['pulses-quality/ajax_add'] = 'Pulses_Quality/ajax_add';
$route['pulses-quality/ajax_update'] = 'Pulses_Quality/ajax_update';
$route['pulses-quality/ajax_delete/(:any)'] = 'Pulses_Quality/ajax_delete/$1';

$route['milk-quality'] = 'Milk_Quality';
$route['milk-quality/ajax_list'] = 'Milk_Quality/ajax_list';
$route['milk-quality/category_deactive/(:any)'] = 'Milk_Quality/category_deactive/$1';
$route['milk-quality/category_active/(:any)'] = 'Milk_Quality/category_active/$1';
$route['milk-quality/ajax_edit/(:any)'] = 'Milk_Quality/ajax_edit/$1';
$route['milk-quality/mq_verification/(:any)'] = 'Milk_Quality/mq_verification/$1';
$route['milk-quality/ajax_add'] = 'Milk_Quality/ajax_add';
$route['milk-quality/ajax_update'] = 'Milk_Quality/ajax_update';
$route['milk-quality/ajax_delete/(:any)'] = 'Milk_Quality/ajax_delete/$1';

$route['delivery'] = 'Delivery';
$route['delivery/ajax_list'] = 'Delivery/ajax_list';
$route['delivery/category_deactive/(:any)'] = 'Delivery/category_deactive/$1';
$route['delivery/category_active/(:any)'] = 'Delivery/category_active/$1';
$route['delivery/ajax_edit/(:any)'] = 'Delivery/ajax_edit/$1';
$route['delivery/ajax_add'] = 'Delivery/ajax_add';
$route['delivery/ajax_update'] = 'Delivery/ajax_update';
$route['delivery/ajax_delete/(:any)'] = 'Delivery/ajax_delete/$1';

$route['amount'] = 'Amount';
$route['amount/ajax_list'] = 'Amount/ajax_list';
$route['amount/feedback'] = 'Amount/feedback';
$route['amount/category_deactive/(:any)'] = 'Amount/category_deactive/$1';
$route['amount/category_active/(:any)'] = 'Amount/category_active/$1';
$route['amount/ajax_edit/(:any)'] = 'Amount/ajax_edit/$1';
$route['amount/ajax_add'] = 'Amount/ajax_add';
$route['amount/ajax_update'] = 'Amount/ajax_update';
$route['amount/ajax_delete/(:any)'] = 'Amount/ajax_delete/$1';

$route['travel-location-master'] = 'Travel_Location_Master';
$route['travel-location-master/ajax_list'] = 'Travel_Location_Master/ajax_list';
$route['travel-location-master/category_deactive/(:any)'] = 'Travel_Location_Master/category_deactive/$1';
$route['travel-location-master/category_active/(:any)'] = 'Travel_Location_Master/category_active/$1';
$route['travel-location-master/ajax_edit/(:any)'] = 'Travel_Location_Master/ajax_edit/$1';
$route['travel-location-master/ajax_add'] = 'Travel_Location_Master/ajax_add';
$route['travel-location-master/ajax_update'] = 'Travel_Location_Master/ajax_update';
$route['travel-location-master/ajax_delete/(:any)'] = 'Travel_Location_Master/ajax_delete/$1';

$route['travel-flight-master'] = 'Travel_Flight_Master';
$route['travel-flight-master/ajax_list'] = 'Travel_Flight_Master/ajax_list';
$route['travel-flight-master/category_deactive/(:any)'] = 'Travel_Flight_Master/category_deactive/$1';
$route['travel-flight-master/category_active/(:any)'] = 'Travel_Flight_Master/category_active/$1';
$route['travel-flight-master/ajax_edit/(:any)'] = 'Travel_Flight_Master/ajax_edit/$1';
$route['travel-flight-master/ajax_add'] = 'Travel_Flight_Master/ajax_add';
$route['travel-flight-master/ajax_update'] = 'Travel_Flight_Master/ajax_update';
$route['travel-flight-master/ajax_delete/(:any)'] = 'Travel_Flight_Master/ajax_delete/$1';

$route['travel-drive-master'] = 'Travel_Drive_Master';
$route['travel-drive-master/ajax_list'] = 'Travel_Drive_Master/ajax_list';
$route['travel-drive-master/category_deactive/(:any)'] = 'Travel_Drive_Master/category_deactive/$1';
$route['travel-drive-master/category_active/(:any)'] = 'Travel_Drive_Master/category_active/$1';
$route['travel-drive-master/ajax_edit/(:any)'] = 'Travel_Drive_Master/ajax_edit/$1';
$route['travel-drive-master/ajax_add'] = 'Travel_Drive_Master/ajax_add';
$route['travel-drive-master/ajax_update'] = 'Travel_Drive_Master/ajax_update';
$route['travel-drive-master/ajax_delete/(:any)'] = 'Travel_Drive_Master/ajax_delete/$1';

$route['travel-car-master'] = 'Travel_Car_Master';
$route['travel-car-master/ajax_list'] = 'Travel_Car_Master/ajax_list';
$route['travel-car-master/category_deactive/(:any)'] = 'Travel_Car_Master/category_deactive/$1';
$route['travel-car-master/category_active/(:any)'] = 'Travel_Car_Master/category_active/$1';
$route['travel-car-master/ajax_edit/(:any)'] = 'Travel_Car_Master/ajax_edit/$1';
$route['travel-car-master/ajax_add'] = 'Travel_Car_Master/ajax_add';
$route['travel-car-master/ajax_update'] = 'Travel_Car_Master/ajax_update';
$route['travel-car-master/ajax_delete/(:any)'] = 'Travel_Car_Master/ajax_delete/$1';

$route['travel-stay-master'] = 'Travel_Stay_Master';
$route['travel-stay-master/ajax_list'] = 'Travel_Stay_Master/ajax_list';
$route['travel-stay-master/category_deactive/(:any)'] = 'Travel_Stay_Master/category_deactive/$1';
$route['travel-stay-master/category_active/(:any)'] = 'Travel_Stay_Master/category_active/$1';
$route['travel-stay-master/ajax_edit/(:any)'] = 'Travel_Stay_Master/ajax_edit/$1';
$route['travel-stay-master/ajax_add'] = 'Travel_Stay_Master/ajax_add';
$route['travel-stay-master/ajax_update'] = 'Travel_Stay_Master/ajax_update';
$route['travel-stay-master/ajax_delete/(:any)'] = 'Travel_Stay_Master/ajax_delete/$1';

$route['preference'] = 'Preference';
$route['preference/ajax_list'] = 'Preference/ajax_list';
$route['preference/category_deactive/(:any)'] = 'Preference/category_deactive/$1';
$route['preference/category_active/(:any)'] = 'Preference/category_active/$1';
$route['preference/ajax_edit/(:any)'] = 'Preference/ajax_edit/$1';
$route['preference/ajax_add'] = 'Preference/ajax_add';
$route['preference/ajax_update'] = 'Preference/ajax_update';
$route['preference/ajax_delete/(:any)'] = 'Preference/ajax_delete/$1';
$route['preference/get_details'] = 'Preference/get_details';

$route['doctor'] = 'Doctor';
$route['doctor/ajax_list'] = 'Doctor/ajax_list';
$route['doctor/category_deactive/(:any)'] = 'Doctor/category_deactive/$1';
$route['doctor/category_active/(:any)'] = 'Doctor/category_active/$1';
$route['doctor/ajax_edit/(:any)'] = 'Doctor/ajax_edit/$1';
$route['doctor/ajax_add'] = 'Doctor/ajax_add';
$route['doctor/ajax_update'] = 'Doctor/ajax_update';
$route['doctor/ajax_delete/(:any)'] = 'Doctor/ajax_delete/$1';

$route['diagnosis-type'] = 'Diagnosis_Type';
$route['diagnosis-type/ajax_list'] = 'Diagnosis_Type/ajax_list';
$route['diagnosis-type/category_deactive/(:any)'] = 'Diagnosis_Type/category_deactive/$1';
$route['diagnosis-type/category_active/(:any)'] = 'Diagnosis_Type/category_active/$1';
$route['diagnosis-type/ajax_edit/(:any)'] = 'Diagnosis_Type/ajax_edit/$1';
$route['diagnosis-type/ajax_add'] = 'Diagnosis_Type/ajax_add';
$route['diagnosis-type/ajax_update'] = 'Diagnosis_Type/ajax_update';
$route['diagnosis-type/ajax_delete/(:any)'] = 'Diagnosis_Type/ajax_delete/$1';

$route['diagnosis-i'] = 'Diagnosis_I';
$route['diagnosis-i/ajax_list'] = 'Diagnosis_I/ajax_list'; 
$route['diagnosis-i/ajax_edit/(:any)'] = 'Diagnosis_I/ajax_edit/$1'; 
$route['diagnosis-i/ajax_update'] = 'Diagnosis_I/ajax_update'; 
$route['diagnosis-i/get_details/(:any)'] = 'Diagnosis_I/get_details/$1'; 



$route['diagnosis-ii'] = 'Diagnosis_II';
$route['diagnosis-ii/ajax_list'] = 'Diagnosis_II/ajax_list';
$route['diagnosis-ii/category_deactive/(:any)'] = 'Diagnosis_II/category_deactive/$1';
$route['diagnosis-ii/category_active/(:any)'] = 'Diagnosis_II/category_active/$1';
$route['diagnosis-ii/ajax_edit/(:any)'] = 'Diagnosis_II/ajax_edit/$1';
$route['diagnosis-ii/ajax_add'] = 'Diagnosis_II/ajax_add';
$route['diagnosis-ii/ajax_update'] = 'Diagnosis_II/ajax_update';
$route['diagnosis-ii/ajax_delete/(:any)'] = 'Diagnosis_II/ajax_delete/$1';
$route['diagnosis-ii/get_details'] = 'Diagnosis_II/get_details';


$route['diagnosis-test'] = 'Dignosis_Test';
$route['diagnosis-test/ajax_list'] = 'Dignosis_Test/ajax_list'; 
$route['diagnosis-test/get_details'] = 'Dignosis_Test/get_details'; 
$route['diagnosis-test/ajax_edit/(:any)'] = 'Dignosis_Test/ajax_edit/$1'; 
$route['diagnosis-test/get_data/(:any)'] = 'Dignosis_Test/get_data/$1'; 
$route['diagnosis-test/submit'] = 'Dignosis_Test/submit';
$route['diagnosis-test/ajax_update'] = 'Dignosis_Test/ajax_update';
$route['diagnosis-test/ajax_delete/(:any)'] = 'Dignosis_Test/ajax_delete/$1';
 
$route['blood-test'] = 'Blood_Test';
$route['blood-test/ajax_list'] = 'Blood_Test/ajax_list'; 
$route['blood-test/get_details'] = 'Blood_Test/get_details'; 
$route['blood-test/ajax_edit/(:any)'] = 'Blood_Test/ajax_edit/$1'; 
$route['blood-test/get_data/(:any)'] = 'Blood_Test/get_data/$1'; 
$route['blood-test/submit'] = 'Blood_Test/submit';
$route['blood-test/ajax_update'] = 'Blood_Test/ajax_update';
$route['blood-test/feedback'] = 'Blood_Test/feedback';
$route['blood-test/ajax_delete/(:any)'] = 'Blood_Test/ajax_delete/$1';


$route['q-product'] = 'Q_Product';
$route['q-product/ajax_list'] = 'Q_Product/ajax_list';
$route['q-product/status_deactive/(:any)'] = 'Q_Product/status_deactive/$1';
$route['q-product/status_active/(:any)'] = 'Q_Product/status_active/$1';
$route['q-product/ajax_edit/(:any)'] = 'Q_Product/ajax_edit/$1';
$route['q-product/ajax_add'] = 'Q_Product/ajax_add';
$route['q-product/ajax_update'] = 'Q_Product/ajax_update';
$route['q-product/ajax_delete/(:any)'] = 'Q_Product/ajax_delete/$1';

$route['diagnosis-referral'] = 'Diagnosis_Referral';
$route['diagnosis-referral/ajax_list'] = 'Diagnosis_Referral/ajax_list';
$route['diagnosis-referral/category_deactive/(:any)'] = 'Diagnosis_Referral/category_deactive/$1';
$route['diagnosis-referral/category_active/(:any)'] = 'Diagnosis_Referral/category_active/$1';
$route['diagnosis-referral/ajax_edit/(:any)'] = 'Diagnosis_Referral/ajax_edit/$1';
$route['diagnosis-referral/ajax_add'] = 'Diagnosis_Referral/ajax_add';
$route['diagnosis-referral/ajax_update'] = 'Diagnosis_Referral/ajax_update';
$route['diagnosis-referral/ajax_delete/(:any)'] = 'Diagnosis_Referral/ajax_delete/$1';

$route['counselling'] = 'Counselling';
$route['counselling/ajax_list'] = 'Counselling/ajax_list';
$route['counselling/category_deactive/(:any)'] = 'Counselling/category_deactive/$1';
$route['counselling/category_active/(:any)'] = 'Counselling/category_active/$1';
$route['counselling/ajax_edit/(:any)'] = 'Counselling/ajax_edit/$1';
$route['counselling/ajax_add'] = 'Counselling/ajax_add';
$route['counselling/ajax_update'] = 'Counselling/ajax_update';
$route['counselling/ajax_delete/(:any)'] = 'Counselling/ajax_delete/$1';
$route['counselling/get_data/(:any)'] = 'Counselling/get_data/$1';
$route['counselling/get_details'] = 'Counselling/get_details';

$route['surgery'] = 'Surgery';
$route['surgery/ajax_list'] = 'Surgery/ajax_list';
$route['surgery/ajax_edit/(:any)'] = 'Surgery/ajax_edit/$1';
$route['surgery/ajax_update'] = 'Surgery/ajax_update';
$route['surgery/get_data/(:any)'] = 'Surgery/get_data/$1';
$route['surgery/get_details'] = 'Surgery/get_details';


// $route['bank-master'] = 'Bank_Master';
// $route['bank-master/ajax_list'] = 'Bank_Master/ajax_list';
// $route['bank-master/category_deactive/(:any)'] = 'Bank_Master/category_deactive/$1';
// $route['bank-master/category_active/(:any)'] = 'Bank_Master/category_active/$1';
// $route['bank-master/ajax_edit/(:any)'] = 'Bank_Master/ajax_edit/$1';
// $route['bank-master/ajax_add'] = 'Bank_Master/ajax_add';
// $route['bank-master/ajax_update'] = 'Bank_Master/ajax_update';
// $route['bank-master/ajax_delete/(:any)'] = 'Bank_Master/ajax_delete/$1'; 

// $route['company'] = 'Company_Master';
// $route['company/add'] = 'Company_Master/add';
// $route['company/ajax_add'] = 'Company_Master/ajax_add';
// $route['edit-company/(:any)'] = 'Company_Master/edit_company/$1';
// $route['company/ajax_update'] = 'Company_Master/ajax_update';
// $route['company/ajax_list'] = 'Company_Master/ajax_list';
// $route['company/category_deactive/(:any)'] = 'Company_Master/category_deactive/$1';
// $route['company/category_active/(:any)'] = 'Company_Master/category_active/$1';
// $route['company/ajax_delete/(:any)'] = 'Company_Master/ajax_delete/$1';

// $route['category-master'] = 'Category_Master';
// $route['category-master/ajax_list'] = 'Category_Master/ajax_list';
// $route['category-master/category_deactive/(:any)'] = 'Category_Master/category_deactive/$1';
// $route['category-master/category_active/(:any)'] = 'Category_Master/category_active/$1';
// $route['category-master/ajax_edit/(:any)'] = 'Category_Master/ajax_edit/$1';
// $route['category-master/ajax_add'] = 'Category_Master/ajax_add';
// $route['category-master/ajax_update'] = 'Category_Master/ajax_update';
// $route['category-master/ajax_delete/(:any)'] = 'Category_Master/ajax_delete/$1';

// $route['sub-category-master'] = 'Sub_Category_Master';
// $route['sub-category-master/ajax_list'] = 'Sub_Category_Master/ajax_list';
// $route['sub-category-master/category_deactive/(:any)'] = 'Sub_Category_Master/category_deactive/$1';
// $route['sub-category-master/category_active/(:any)'] = 'Sub_Category_Master/category_active/$1';
// $route['sub-category-master/ajax_edit/(:any)'] = 'Sub_Category_Master/ajax_edit/$1';
// $route['sub-category-master/ajax_add'] = 'Sub_Category_Master/ajax_add';
// $route['sub-category-master/ajax_update'] = 'Sub_Category_Master/ajax_update';
// $route['sub-category-master/ajax_delete/(:any)'] = 'Sub_Category_Master/ajax_delete/$1';

// $route['product-type'] = 'Product_Type_Master';
// $route['product-type/ajax_list'] = 'Product_Type_Master/ajax_list';
// $route['product-type/category_deactive/(:any)'] = 'Product_Type_Master/category_deactive/$1';
// $route['product-type/category_active/(:any)'] = 'Product_Type_Master/category_active/$1';
// $route['product-type/ajax_edit/(:any)'] = 'Product_Type_Master/ajax_edit/$1';
// $route['product-type/ajax_add'] = 'Product_Type_Master/ajax_add';
// $route['product-type/ajax_update'] = 'Product_Type_Master/ajax_update';
// $route['product-type/ajax_delete/(:any)'] = 'Product_Type_Master/ajax_delete/$1';

// $route['product-master'] = 'Product_Master';
// $route['product-master/get-sub-categories'] = 'Product_Master/getSubCategories';
// $route['product-master/ajax_list'] = 'Product_Master/ajax_list';
// $route['product-master/category_deactive/(:any)'] = 'Product_Master/category_deactive/$1';
// $route['product-master/category_active/(:any)'] = 'Product_Master/category_active/$1';
// $route['product-master/ajax_edit/(:any)'] = 'Product_Master/ajax_edit/$1';
// $route['product-master/ajax_add'] = 'Product_Master/ajax_add';
// $route['product-master/ajax_update'] = 'Product_Master/ajax_update';
// $route['product-master/ajax_delete/(:any)'] = 'Product_Master/ajax_delete/$1';

// $route['pages'] = 'Page_Master';
// $route['pages/ajax_list'] = 'Page_Master/ajax_list';
// $route['pages/category_deactive/(:any)'] = 'Page_Master/category_deactive/$1';
// $route['pages/category_active/(:any)'] = 'Page_Master/category_active/$1';
// $route['pages/ajax_edit/(:any)'] = 'Page_Master/ajax_edit/$1';
// $route['pages/ajax_add'] = 'Page_Master/ajax_add';
// $route['pages/ajax_update'] = 'Page_Master/ajax_update';
// $route['pages/ajax_delete/(:any)'] = 'Page_Master/ajax_delete/$1';

// $route['quality-testing'] = 'Quality_Testing';
// $route['quality-testing/ajax_list'] = 'Quality_Testing/ajax_list';
// $route['quality-testing/category_deactive/(:any)'] = 'Quality_Testing/category_deactive/$1';
// $route['quality-testing/category_active/(:any)'] = 'Quality_Testing/category_active/$1';
// $route['quality-testing/ajax_edit/(:any)'] = 'Quality_Testing/ajax_edit/$1';
// $route['quality-testing/ajax_add'] = 'Quality_Testing/ajax_add';
// $route['quality-testing/ajax_update'] = 'Quality_Testing/ajax_update';
// $route['quality-testing/ajax_delete/(:any)'] = 'Quality_Testing/ajax_delete/$1';

// $route['dispatch'] = 'Dispatch';
// $route['dispatch/ajax_list'] = 'Dispatch/ajax_list';
// $route['dispatch/category_deactive/(:any)'] = 'Dispatch/category_deactive/$1';
// $route['dispatch/category_active/(:any)'] = 'Dispatch/category_active/$1';
// $route['dispatch/ajax_edit/(:any)'] = 'Dispatch/ajax_edit/$1';
// $route['dispatch/ajax_add'] = 'Dispatch/ajax_add';
// $route['dispatch/ajax_update'] = 'Dispatch/ajax_update';
// $route['dispatch/ajax_delete/(:any)'] = 'Dispatch/ajax_delete/$1';

// $route['tenth'] = 'Tenth';
// $route['tenth/ajax_list'] = 'Tenth/ajax_list';
// $route['tenth/category_deactive/(:any)'] = 'Tenth/category_deactive/$1';
// $route['tenth/category_active/(:any)'] = 'Tenth/category_active/$1';
// $route['tenth/ajax_edit/(:any)'] = 'Tenth/ajax_edit/$1';
// $route['tenth/ajax_add'] = 'Tenth/ajax_add';
// $route['tenth/ajax_update'] = 'Tenth/ajax_update';
// $route['tenth/ajax_delete/(:any)'] = 'Tenth/ajax_delete/$1';

// $route['twelve'] = 'Twelve';
// $route['twelve/ajax_list'] = 'Twelve/ajax_list';
// $route['twelve/get-address-details/(:any)'] = 'Twelve/get_address_details/$1';
// $route['twelve/category_deactive/(:any)'] = 'Twelve/category_deactive/$1';
// $route['twelve/category_active/(:any)'] = 'Twelve/category_active/$1';
// $route['twelve/ajax_edit/(:any)'] = 'Twelve/ajax_edit/$1';
// $route['twelve/ajax_add'] = 'Twelve/ajax_add';
// $route['twelve/ajax_update'] = 'Twelve/ajax_update';
// $route['twelve/ajax_delete/(:any)'] = 'Twelve/ajax_delete/$1';

// $route['thirteen'] = 'Thirteen';
// $route['thirteen/ajax_list'] = 'Thirteen/ajax_list';
// $route['thirteen/get-address-details/(:any)'] = 'Thirteen/get_address_details/$1';
// $route['thirteen/category_deactive/(:any)'] = 'Thirteen/category_deactive/$1';
// $route['thirteen/category_active/(:any)'] = 'Thirteen/category_active/$1';
// $route['thirteen/ajax_edit/(:any)'] = 'Thirteen/ajax_edit/$1';
// $route['thirteen/ajax_add'] = 'Thirteen/ajax_add';
// $route['thirteen/ajax_update'] = 'Thirteen/ajax_update';
// $route['thirteen/ajax_delete/(:any)'] = 'Thirteen/ajax_delete/$1';

// $route['fifteen'] = 'Fifteen';
// $route['fifteen/ajax_list'] = 'Fifteen/ajax_list';
// $route['fifteen/get-address-details/(:any)'] = 'Fifteen/get_address_details/$1';
// $route['fifteen/category_deactive/(:any)'] = 'Fifteen/category_deactive/$1';
// $route['fifteen/category_active/(:any)'] = 'Fifteen/category_active/$1';
// $route['fifteen/ajax_edit/(:any)'] = 'Fifteen/ajax_edit/$1';
// $route['fifteen/ajax_add'] = 'Fifteen/ajax_add';
// $route['fifteen/ajax_update'] = 'Fifteen/ajax_update';
// $route['fifteen/ajax_delete/(:any)'] = 'Fifteen/ajax_delete/$1';

// $route['sixteen'] = 'Sixteen';
// $route['sixteen/ajax_list'] = 'Sixteen/ajax_list';
// $route['sixteen/get-address-details/(:any)'] = 'Sixteen/get_address_details/$1';
// $route['sixteen/category_deactive/(:any)'] = 'Sixteen/category_deactive/$1';
// $route['sixteen/category_active/(:any)'] = 'Sixteen/category_active/$1';
// $route['sixteen/ajax_edit/(:any)'] = 'Sixteen/ajax_edit/$1';
// $route['sixteen/ajax_add'] = 'Sixteen/ajax_add';
// $route['sixteen/ajax_update'] = 'Sixteen/ajax_update';
// $route['sixteen/ajax_delete/(:any)'] = 'Sixteen/ajax_delete/$1';

// $route['seventeen'] = 'Seventeen';
// $route['seventeen/ajax_list'] = 'Seventeen/ajax_list';
// $route['seventeen/get-address-details/(:any)'] = 'Seventeen/get_address_details/$1';
// $route['seventeen/category_deactive/(:any)'] = 'Seventeen/category_deactive/$1';
// $route['seventeen/category_active/(:any)'] = 'Seventeen/category_active/$1';
// $route['seventeen/ajax_edit/(:any)'] = 'Seventeen/ajax_edit/$1';
// $route['seventeen/ajax_add'] = 'Seventeen/ajax_add';
// $route['seventeen/ajax_update'] = 'Seventeen/ajax_update';
// $route['seventeen/ajax_delete/(:any)'] = 'Seventeen/ajax_delete/$1';

// $route['eighteen'] = 'Eighteen';
// $route['eighteen/ajax_list'] = 'Eighteen/ajax_list';
// $route['eighteen/get-address-details/(:any)'] = 'Eighteen/get_address_details/$1';
// $route['eighteen/category_deactive/(:any)'] = 'Eighteen/category_deactive/$1';
// $route['eighteen/category_active/(:any)'] = 'Eighteen/category_active/$1';
// $route['eighteen/ajax_edit/(:any)'] = 'Eighteen/ajax_edit/$1';
// $route['eighteen/ajax_add'] = 'Eighteen/ajax_add';
// $route['eighteen/ajax_update'] = 'Eighteen/ajax_update';
// $route['eighteen/ajax_delete/(:any)'] = 'Eighteen/ajax_delete/$1';

// $route['nineteen'] = 'Nineteen';
// $route['nineteen/ajax_list'] = 'Nineteen/ajax_list';
// $route['nineteen/get-address-details/(:any)'] = 'Nineteen/get_address_details/$1';
// $route['nineteen/category_deactive/(:any)'] = 'Nineteen/category_deactive/$1';
// $route['nineteen/category_active/(:any)'] = 'Nineteen/category_active/$1';
// $route['nineteen/ajax_edit/(:any)'] = 'Nineteen/ajax_edit/$1';
// $route['nineteen/ajax_add'] = 'Nineteen/ajax_add';
// $route['nineteen/ajax_update'] = 'Nineteen/ajax_update';
// $route['nineteen/ajax_delete/(:any)'] = 'Nineteen/ajax_delete/$1';

// $route['twenty_one'] = 'Twenty_One';
// $route['twenty_one/ajax_list'] = 'Twenty_One/ajax_list';
// $route['twenty_one/get-address-details/(:any)'] = 'Twenty_One/get_address_details/$1';
// $route['twenty_one/category_deactive/(:any)'] = 'Twenty_One/category_deactive/$1';
// $route['twenty_one/category_active/(:any)'] = 'Twenty_One/category_active/$1';
// $route['twenty_one/ajax_edit/(:any)'] = 'Twenty_One/ajax_edit/$1';
// $route['twenty_one/ajax_add'] = 'Twenty_One/ajax_add';
// $route['twenty_one/ajax_update'] = 'Twenty_One/ajax_update';
// $route['twenty_one/ajax_delete/(:any)'] = 'Twenty_One/ajax_delete/$1';

// $route['twenty_three'] = 'Twenty_Three';
// $route['twenty_three/ajax_list'] = 'Twenty_Three/ajax_list';
// $route['twenty_three/get-address-details/(:any)'] = 'Twenty_Three/get_address_details/$1';
// $route['twenty_three/category_deactive/(:any)'] = 'Twenty_Three/category_deactive/$1';
// $route['twenty_three/category_active/(:any)'] = 'Twenty_Three/category_active/$1';
// $route['twenty_three/ajax_edit/(:any)'] = 'Twenty_Three/ajax_edit/$1';
// $route['twenty_three/ajax_add'] = 'Twenty_Three/ajax_add';
// $route['twenty_three/ajax_update'] = 'Twenty_Three/ajax_update';
// $route['twenty_three/ajax_delete/(:any)'] = 'Twenty_Three/ajax_delete/$1';

$route['inventory-ii'] = 'Inventory_II';
$route['inventory-ii/ajax_list'] = 'Inventory_II/ajax_list';
$route['inventory-ii/ajax_add'] = 'Inventory_II/ajax_add';
$route['inventory-ii/ajax_delete/(:any)'] = 'Inventory_II/ajax_delete/$1';

$route['product'] = 'H_Product';
$route['product/ajax_list'] = 'H_Product/ajax_list';
$route['product/status_deactive/(:any)'] = 'H_Product/status_deactive/$1';
$route['product/status_active/(:any)'] = 'H_Product/status_active/$1';
$route['product/ajax_edit/(:any)'] = 'H_Product/ajax_edit/$1';
$route['product/ajax_add'] = 'H_Product/ajax_add';
$route['product/ajax_update'] = 'H_Product/ajax_update';
$route['product/ajax_delete/(:any)'] = 'H_Product/ajax_delete/$1';

$route['intraocular-pressure'] = 'Intraocular_Pressure';
$route['intraocular-pressure/ajax_list'] = 'Intraocular_Pressure/ajax_list';
$route['intraocular-pressure/category_deactive/(:any)'] = 'Intraocular_Pressure/category_deactive/$1';
$route['intraocular-pressure/category_active/(:any)'] = 'Intraocular_Pressure/category_active/$1';
$route['intraocular-pressure/ajax_edit/(:any)'] = 'Intraocular_Pressure/ajax_edit/$1';
$route['intraocular-pressure/ajax_add'] = 'Intraocular_Pressure/ajax_add';
$route['intraocular-pressure/ajax_update'] = 'Intraocular_Pressure/ajax_update';
$route['intraocular-pressure/ajax_delete/(:any)'] = 'Intraocular_Pressure/ajax_delete/$1';

$route['complaint'] = 'History_Present';
$route['complaint/ajax_list'] = 'History_Present/ajax_list';
$route['complaint/category_deactive/(:any)'] = 'History_Present/category_deactive/$1';
$route['complaint/category_active/(:any)'] = 'History_Present/category_active/$1';
$route['complaint/ajax_edit/(:any)'] = 'History_Present/ajax_edit/$1';
$route['complaint/ajax_add'] = 'History_Present/ajax_add';
$route['complaint/ajax_update'] = 'History_Present/ajax_update';
$route['complaint/ajax_delete/(:any)'] = 'History_Present/ajax_delete/$1';

$route['history1'] = 'History_History1';
$route['history1/ajax_list'] = 'History_History1/ajax_list';
$route['history1/category_deactive/(:any)'] = 'History_History1/category_deactive/$1';
$route['history1/category_active/(:any)'] = 'History_History1/category_active/$1';
$route['history1/ajax_edit/(:any)'] = 'History_History1/ajax_edit/$1';
$route['history1/ajax_add'] = 'History_History1/ajax_add';
$route['history1/ajax_update'] = 'History_History1/ajax_update';
$route['history1/ajax_delete/(:any)'] = 'History_History1/ajax_delete/$1';

$route['history2'] = 'History_History2';
$route['history2/ajax_list'] = 'History_History2/ajax_list';
$route['history2/category_deactive/(:any)'] = 'History_History2/category_deactive/$1';
$route['history2/category_active/(:any)'] = 'History_History2/category_active/$1';
$route['history2/ajax_edit/(:any)'] = 'History_History2/ajax_edit/$1';
$route['history2/ajax_add'] = 'History_History2/ajax_add';
$route['history2/ajax_update'] = 'History_History2/ajax_update';
$route['history2/ajax_delete/(:any)'] = 'History_History2/ajax_delete/$1';

$route['history3'] = 'History_History3';
$route['history3/ajax_list'] = 'History_History3/ajax_list';
$route['history3/category_deactive/(:any)'] = 'History_History3/category_deactive/$1';
$route['history3/category_active/(:any)'] = 'History_History3/category_active/$1';
$route['history3/ajax_edit/(:any)'] = 'History_History3/ajax_edit/$1';
$route['history3/ajax_add'] = 'History_History3/ajax_add';
$route['history3/ajax_update'] = 'History_History3/ajax_update';
$route['history3/ajax_delete/(:any)'] = 'History_History3/ajax_delete/$1';

$route['diastolic'] = 'History_Diastolic';
$route['diastolic/ajax_list'] = 'History_Diastolic/ajax_list';
$route['diastolic/category_deactive/(:any)'] = 'History_Diastolic/category_deactive/$1';
$route['diastolic/category_active/(:any)'] = 'History_Diastolic/category_active/$1';
$route['diastolic/ajax_edit/(:any)'] = 'History_Diastolic/ajax_edit/$1';
$route['diastolic/ajax_add'] = 'History_Diastolic/ajax_add';
$route['diastolic/ajax_update'] = 'History_Diastolic/ajax_update';
$route['diastolic/ajax_delete/(:any)'] = 'History_Diastolic/ajax_delete/$1';

$route['systolic'] = 'History_Systolic';
$route['systolic/ajax_list'] = 'History_Systolic/ajax_list';
$route['systolic/category_deactive/(:any)'] = 'History_Systolic/category_deactive/$1';
$route['systolic/category_active/(:any)'] = 'History_Systolic/category_active/$1';
$route['systolic/ajax_edit/(:any)'] = 'History_Systolic/ajax_edit/$1';
$route['systolic/ajax_add'] = 'History_Systolic/ajax_add';
$route['systolic/ajax_update'] = 'History_Systolic/ajax_update';
$route['systolic/ajax_delete/(:any)'] = 'History_Systolic/ajax_delete/$1';

$route['vision1'] = 'Vision1';
$route['vision1/ajax_list'] = 'Vision1/ajax_list';
$route['vision1/category_deactive/(:any)'] = 'Vision1/category_deactive/$1';
$route['vision1/category_active/(:any)'] = 'Vision1/category_active/$1';
$route['vision1/ajax_edit/(:any)'] = 'Vision1/ajax_edit/$1';
$route['vision1/ajax_add'] = 'Vision1/ajax_add';
$route['vision1/ajax_update'] = 'Vision1/ajax_update';
$route['vision1/ajax_delete/(:any)'] = 'Vision1/ajax_delete/$1';

$route['vision2'] = 'Vision2';
$route['vision2/ajax_list'] = 'Vision2/ajax_list';
$route['vision2/category_deactive/(:any)'] = 'Vision2/category_deactive/$1';
$route['vision2/category_active/(:any)'] = 'Vision2/category_active/$1';
$route['vision2/ajax_edit/(:any)'] = 'Vision2/ajax_edit/$1';
$route['vision2/ajax_add'] = 'Vision2/ajax_add';
$route['vision2/ajax_update'] = 'Vision2/ajax_update';
$route['vision2/ajax_delete/(:any)'] = 'Vision2/ajax_delete/$1';

$route['history'] = 'History';
$route['history/ajax_list'] = 'History/ajax_list'; 
$route['history/ajax_edit/(:any)'] = 'History/ajax_edit/$1'; 
$route['history/ajax_update'] = 'History/ajax_update'; 

$route['vision'] = 'Vision';
$route['vision/ajax_list'] = 'Vision/ajax_list'; 
$route['vision/ajax_edit/(:any)'] = 'Vision/ajax_edit/$1'; 
$route['vision/ajax_update'] = 'Vision/ajax_update'; 

$route['dilation'] = 'Dilation';
$route['dilation/ajax_list'] = 'Dilation/ajax_list'; 
$route['dilation/ajax_edit/(:any)'] = 'Dilation/ajax_edit/$1'; 
$route['dilation/ajax_update'] = 'Dilation/ajax_update'; 
$route['dilation/pa_dilation1/(:any)'] = 'Dilation/pa_dilation1/$1';
$route['dilation/pa_dilation2/(:any)'] = 'Dilation/pa_dilation2/$1';
$route['dilation/pa_dilation3/(:any)'] = 'Dilation/pa_dilation3/$1';

$route['refraction-i'] = 'Refraction_I';
$route['refraction-i/ajax_list'] = 'Refraction_I/ajax_list'; 
$route['refraction-i/ajax_edit/(:any)'] = 'Refraction_I/ajax_edit/$1'; 
$route['refraction-i/ajax_update'] = 'Refraction_I/ajax_update'; 
$route['refraction-i/get_details'] = 'Refraction_I/get_details';

$route['refraction-ii'] = 'Refraction_II';
$route['refraction-ii/ajax_list'] = 'Refraction_II/ajax_list'; 
$route['refraction-ii/ajax_edit/(:any)'] = 'Refraction_II/ajax_edit/$1'; 
$route['refraction-ii/ajax_update'] = 'Refraction_II/ajax_update'; 
$route['refraction-ii/get_details'] = 'Refraction_II/get_details';

$route['refraction-ii/get_prescription_details'] = 'Refraction_II/get_prescription_details';


$route['ol-product'] = 'OL_Product';
$route['ol-product/ajax_list'] = 'OL_Product/ajax_list';
$route['ol-product/category_deactive/(:any)'] = 'OL_Product/category_deactive/$1';
$route['ol-product/category_active/(:any)'] = 'OL_Product/category_active/$1';
$route['ol-product/ajax_edit/(:any)'] = 'OL_Product/ajax_edit/$1';
$route['ol-product/ajax_add'] = 'OL_Product/ajax_add';
$route['ol-product/ajax_update'] = 'OL_Product/ajax_update';
$route['ol-product/ajax_delete/(:any)'] = 'OL_Product/ajax_delete/$1';

$route['of-product'] = 'OF_Product';
$route['of-product/ajax_list'] = 'OF_Product/ajax_list';
$route['of-product/category_deactive/(:any)'] = 'OF_Product/category_deactive/$1';
$route['of-product/category_active/(:any)'] = 'OF_Product/category_active/$1';
$route['of-product/ajax_edit/(:any)'] = 'OF_Product/ajax_edit/$1';
$route['of-product/ajax_add'] = 'OF_Product/ajax_add';
$route['of-product/ajax_update'] = 'OF_Product/ajax_update';
$route['of-product/ajax_delete/(:any)'] = 'OF_Product/ajax_delete/$1';

$route['ph-product'] = 'PH_Product';
$route['ph-product/ajax_list'] = 'PH_Product/ajax_list';
$route['ph-product/category_deactive/(:any)'] = 'PH_Product/category_deactive/$1';
$route['ph-product/category_active/(:any)'] = 'PH_Product/category_active/$1';
$route['ph-product/ajax_edit/(:any)'] = 'PH_Product/ajax_edit/$1';
$route['ph-product/ajax_add'] = 'PH_Product/ajax_add';
$route['ph-product/ajax_update'] = 'PH_Product/ajax_update';
$route['ph-product/ajax_delete/(:any)'] = 'PH_Product/ajax_delete/$1';

$route['vertical-master'] = 'Vertical';
$route['vertical-master/ajax_list'] = 'Vertical/ajax_list';
$route['vertical-master/category_deactive/(:any)'] = 'Vertical/category_deactive/$1';
$route['vertical-master/category_active/(:any)'] = 'Vertical/category_active/$1';
$route['vertical-master/ajax_edit/(:any)'] = 'Vertical/ajax_edit/$1';
$route['vertical-master/ajax_add'] = 'Vertical/ajax_add';
$route['vertical-master/ajax_update'] = 'Vertical/ajax_update';
$route['vertical-master/ajax_delete/(:any)'] = 'Vertical/ajax_delete/$1';

$route['product-master'] = 'Products';
$route['product-master/ajax_list'] = 'Products/ajax_list';
$route['product-master/status_deactive/(:any)'] = 'Products/status_deactive/$1';
$route['product-master/status_active/(:any)'] = 'Products/status_active/$1';
$route['product-master/ajax_edit/(:any)'] = 'Products/ajax_edit/$1';
$route['product-master/ajax_add'] = 'Products/ajax_add';
$route['product-master/ajax_update'] = 'Products/ajax_update';
$route['product-master/ajax_delete/(:any)'] = 'Products/ajax_delete/$1';
$route['inventory-ii/ajax_edit/(:any)'] = 'Inventory_II/ajax_edit/$1';
$route['inventory-ii/ajax_update'] = 'Inventory_II/ajax_update';
$route['order-master/ajax_update_order'] = 'Order_Master/ajax_update_order';
$route['expense-ii/ajax_edit/(:any)'] = 'Expense_II/ajax_edit/$1';
$route['expense-ii/ajax_update'] = 'Expense_II/ajax_update';
$route['expense-i/ajax_edit/(:any)'] = 'Expense_I/ajax_edit/$1';
$route['expense-i/ajax_update'] = 'Expense_I/ajax_update';

$route['theme_settings/get'] = 'Theme_Settings/get';
$route['theme_settings/save'] = 'Theme_Settings/save';
$route['theme_settings/reset'] = 'Theme_Settings/reset';
$route['email-settings'] = 'Workflow_Mail/index';
$route['email-settings/(:any)'] = 'Workflow_Mail/$1';

foreach (array('RL' => 'retail-pack-local', 'BL' => 'bulk-pack-local', 'RE' => 'retail-pack-export', 'BE' => 'bulk-pack-export', 'IM' => 'import') as $wf_code => $wf_slug)
{
    $route[$wf_slug] = 'Workflow/index/' . $wf_code;
    $route[$wf_slug . '/(:any)/(:num)'] = 'Workflow/$1/' . $wf_code . '/$2';
    $route[$wf_slug . '/(:any)'] = 'Workflow/$1/' . $wf_code;
}

$route['agri-sell'] = 'Agri_Sell/index';
$route['agri-sell/(:any)/(:any)'] = 'Agri_Sell/$1/$2';
$route['agri-sell/(:any)'] = 'Agri_Sell/$1';

$route['order-ii'] = 'Order_Two/index';
$route['order-ii/(:any)/(:any)'] = 'Order_Two/$1/$2';
$route['order-ii/(:any)'] = 'Order_Two/$1';
