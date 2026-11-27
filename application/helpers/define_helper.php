<?php 
	define("TBL_USER", "user_master"); 
	define("TBL_USER_LOGIN_ATTEMPS", "user_login_attempt");
	define("TBL_STAKEHOLDER", "stakeholder"); 
	define("TBL_STAKEHOLDER_MANAGE", "stakeholder_setting"); 
	define("TBL_TASK", "task_master"); 
	define("TBL_SCHEDULE", "emp_schedule_master"); 
	define("TBL_QCIRCLE_SCHEDULE", "schedule_master"); 
	define("TBL_CREDIT", "credit_master"); 
	define("TBL_PRODUCT", "product"); 
	
	define("TBL_VERTICAL", "vertical"); 
	define("TBL_PRODUCTS", "products"); 

	
	define("TBL_SUB_PRODUCT", "sub_product"); 

												define("TBL_AGRI_PRODUCT", "agri_product"); 
	define("TBL_AGRI_ORDER", "agri_order"); 
	define("TBL_PULSES_QUALITY", "pulses_quality"); 
	define("TBL_MILK_QUALITY", "milk_quality"); 
	define("TBL_SPACE", "space"); 

	define("TBL_T_LOCATION", "travel_location"); 
	define("TBL_T_FLIGHT", "travel_flight"); 
	define("TBL_T_DRIVE", "travel_drive"); 
	define("TBL_T_CAR", "travel_car"); 
	define("TBL_T_STAY", "travel_stay"); 
	define("TBL_TRAVEL", "travel"); 

	define("TBL_DOCTORS", "doctors"); 
	define("TBL_DIAGNOSIS", "diagnosis_type"); 
	define("TBL_DIAGNOSIS_II", "diagnosis_2"); 
	define("TBL_DIAGNOSIS_TEST", "diagnosis_test"); 
	define("TBL_BLOOD_TEST", "blood_test"); 
	define("TBL_EYE", "eye"); 
												define("TBL_Q_PRODUCT", "q_product"); 
	define("TBL_DIAGNOSIS_REFERRAL", "diagnosis_referral"); 
	define("TBL_COUNSELLING", "counselling"); 

	define("TBL_PA", "patient_appointment"); 
	define("TBL_HISTORY", "patient_complain"); 
	define("TBL_INV_II", "inventory_2"); 
												define("TBL_PA_PRODUCT", "pa_product"); 
	define("TBL_PA_TIME", "pa_time"); 

	define("TBL_H_PRESENT", "pa_h_pm"); 
	define("TBL_H_HISTORY1", "pa_h_him"); 
	define("TBL_H_HISTORY2", "pa_h_hiim"); 
	define("TBL_H_HISTORY3", "pa_h_hiiim"); 
	define("TBL_H_DIASTOLIC", "pa_h_diastolic"); 
	define("TBL_H_SYSTOLIC", "pa_h_systolic"); 
	define("TBL_V_VISION1", "pa_v_vim"); 
	define("TBL_V_VISION2", "pa_v_viim"); 

	define("TBL_CBS", "counselling_bs"); 
	define("TBL_DIOPTER", "counselling_d"); 
	define("TBL_RC", "counselling_rc"); 
	define("TBL_IP", "intraocular_pressure"); 
	define("TBL_IPV", "intr_pre_value"); 
	define("TBL_EYE_SC", "eye_sc"); 
	define("TBL_EYE_A", "eye_a"); 
												define("TBL_OL_PRODUCT", "ol_product"); 
												define("TBL_OF_PRODUCT", "of_product"); 
												define("TBL_PH_PRODUCT", "ph_product"); 

	define("TBL_LEAVE", "leave_master");  

	define("TBL_COUNTRIES", "countries");
	define("TBL_STATES", "states");
	define("TBL_CITY", "cities");


	define("TBL_EXP_HEAD", "exp_head");  
	define("TBL_EXP_SUB_HEAD", "exp_sub_head");  
	

	define("TBL_EXPENSE_1", "expense1");  
	define("TBL_EXPENSE_2", "expense2");  
	define("TBL_INCOME", "income_master");




	define("TBL_SYSTEM_VERIFY", "system_verification");  

 

define("DOC_PATH", "assets/docs");

// Q1 - Stakeholder: the only employee (Identification code) who may see Business I / Business II.
define("Q1_BUSINESS_VIEWER", "0006");
// Q2 - Credit: employees (Identification) who add / edit / view the Credit column.
define("Q2_CREDIT_TEAM", "0003,0005,0006,0007");
?>