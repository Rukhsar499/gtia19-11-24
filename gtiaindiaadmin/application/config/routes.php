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
|	https://codeigniter.com/user_guide/general/routing.html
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

$route['admin/index'] = "admin/index";
$route['admin/forget-password'] = "admin/forgetpass";
$route['admin/new-password.html/(:any)'] = "admin/newpass/$1";
$route['admin/site-settings'] = "admin/sitesettings";
$route['admin/change-password'] = "admin/changePassword";




// Admin Employee
$route['admin/employee'] = "admin/employeelist";
$route['admin/inactiveemployee'] = "admin/inactiveemployeelist";
$route['admin/add_employee.php'] = "admin/employeeform";
$route['admin/edit-employee.html/(:any)'] = "admin/employeeform/$1";
$route['admin/delete-applyform.html/(:any)'] = "admin/deleteapplyform/$1";
$route['admin/delete-employee.html/(:any)'] = "admin/deleteemployee/$1";
$route['admin/clientexcel'] = "admin/clientexcel";




//Admin Project Manger


$route['admin/add-managers'] = "admin/formmanagers";
$route['admin/edit-managers.html/(:any)'] = "admin/formmanagers/$1";

$route['admin/projectmanagerlist'] = "admin/projectmanagerlist";


 // Project master(project)
 $route['admin/projectmaster_add'] = "admin/projmasterform";
 $route['admin/projectmaster_list'] = "admin/projmasterlist";
 $route['admin/projectmaster_edit.html/(:any)'] = "admin/projmasterform/$1";
 $route['admin/projectmaster_delete.html/(:any)'] = "admin/projectmasterdelete/$1";
 
 // Project Manager Relation
 $route['admin/pmrelation_add'] = "admin/pmrelationform";
 $route['admin/pmrelation_list'] = "admin/pmrelationlist";
 $route['admin/pmrelation_edit.html/(:any)'] = "admin/pmrelationform/$1";
 $route['admin/pmrelation_delete.html/(:any)'] = "admin/pmrelationdelete/$1";
 
 
 //epinforel
 
 //$route['admin/epr_list'] = "admin/epinforellist";
 $route['admin/dailyreport_list'] = "admin/dailyreportexcel_list";
 $route['admin/epr_add'] = "admin/epinforelform";
 $route['admin/epr_edit.html/(:any)'] = "admin/epinforelform/$1";
 $route['admin/epr_delete.html/(:any)'] = "admin/epreldelete/$1";
 
 //employee attendence
 $route['admin/empattendence_list'] = "admin/empattendencelist";
 $route['admin/managerApprove_list'] = "admin/empattendenceApprovebymngr";
 // employee manager details
  $route['admin/empmndetail_list'] = "admin/empmndetaillist";
  
  // Location
  $route['admin/location_add'] = "admin/locationform";
  $route['admin/location_list'] = "admin/locationlist";
  $route['admin/location_edit.html/(:any)'] = "admin/locationform/$1";
  $route['admin/location_delete.html/(:any)'] = "admin/locationdelete/$1";
  
  //CREATE EMP ATTENDENCE BY APPROVE
  
  $route['admin/attendencecreatebymanager'] = "admin/empattendencecreatedbymanager";
 $route['admin/attendencecreatebymanager_delete.html/(:any)'] = "admin/attendencecreatebymanagerdelete/$1";
// Front Employee
 $route['default_controller'] = 'welcome';
 $route['add_femployee'] = "front/femployeeform";
 $route['empfprofile'] = "Front/fempprofile";
 
  // Front Leave section
 $route['leave'] = "Leave/fleaveform";
 // Admin Leave Section
 $route['admin/leaveapply'] = "admin/leavecontentcreateform";
 $route['admin/leave_approve'] = "admin/leaveappfrom";
 $route['admin/leaveapply_list'] = "admin/leaveapplylist";
 $route['admin/leaveapply_edit.html/(:any)'] = "admin/leaveappfrom/$1";
 
  // Another leave section for admin
 $route['admin/manageleave'] = "admin/manageleave";
 
 
 // ADMIN MENU
 
 $route['admin/add-menu'] = "admin/addMenu";
$route['admin/edit-menu.html/(:any)'] = "admin/editmenu/$1";
$route['admin/edit-menu.html/(:any)/(:any)'] = "admin/editmenu/$1/$2";
$route['admin/delete-menu.html/(:any)'] = "admin/deletemenu/$1";
$route['admin/delete-menu.html/(:any)/(:any)'] = "admin/deletemenu/$1/$2";
$route['admin/menu-manager']="admin/listMenu";

// Notice section for Admin
 $route['admin/notice_add'] = "admin/noticeform";
 $route['admin/notice_edit.html/(:any)'] = "admin/noticeform/$1";
 $route['admin/notice_list'] = "admin/noticelist";
 $route['admin/notice_delete.html/(:any)'] = "admin/noticedelete/$1";
 
 // ATTENDENCE section for Manager
  $route['admin/managerattendence_list'] = "admin/managerattendencelist";
  
  // LEAVE  section for Manager
  
  $route['admin/manager_leave_approve'] = "admin/managerleaveappfrom";
  $route['admin/projectmanagerleave']= "admin/projectmanagerlistleave";
  $route['admin/managerleaveapply_edit.html/(:any)'] = "admin/managerleaveappfrom/$1";
  
  // FIELD WORK SCHEDULE  section   BY ADMIN Start
  $route['admin/fieldworks_assing'] = "admin/fieldworks_assing";
  $route['admin/fieldworkschedule'] = "admin/fieldworkschedulelist";
  $route['admin/delete-fieldworkschedule.html/(:any)'] = "admin/fieldworkscheduledelete/$1";
  // FIELD WORK SCHEDULE  section   BY ADMIN END 
  
  
  // JOB WORK SCHEDULE  section   BY ADMIN END
  $route['admin/jobschedulelist'] = "admin/jobschedulelist";
  // Payslip  section   BY ADMIN END 
  
  $route['admin/payslips']= "admin/payslips";
  
  // Salary  section   BY ADMIN END 
  
  // Admin Salary
$route['admin/salarylist'] = "admin/salarylist";
$route['admin/salaryexcelgenarate'] = "admin/salaryexcelgenarate";

//Admin Special Leave APPROVE
$route['admin/empspecialleave_list'] = "admin/empspecialleave";

//Admin Offer Letter
$route['admin/offerletter_list'] = "admin/offerletter_list";
$route['admin/offerletter'] = "admin/offerletter";
$route['admin/offerletter_edit.html/(:any)'] = "admin/offerletter/$1";
$route['admin/offerletter_join.html/(:any)'] = "admin/offerletter_joinemployee/$1";
$route['admin/offerletter_delete.html/(:any)'] = "admin/delete_offerletter/$1";
$route['admin/offerletter_view.html/(:any)'] = "admin/createofferletter/$1";

//Admin Holiday Management

 $route['admin/holiday_add'] = "admin/holimasterform";
 $route['admin/manageholiday_list'] = "admin/holimanagerlist";
 $route['admin/holidaymaster_edit.html/(:any)'] = "admin/holimasterform/$1";
 $route['admin/holidaymaster_delete.html/(:any)'] = "admin/holimasterdelete/$1";
 
 //Admin Product Master

 $route['admin/productmaster_add'] = "admin/productmasterform";
 $route['admin/productlist'] = "admin/productlist";
 $route['admin/productmaster_edit.html/(:any)'] = "admin/productmasterform/$1";
 $route['admin/productmaster_delete.html/(:any)'] = "admin/productmasterdelete/$1";
 
 //Admin Product Master

 $route['admin/modelmaster_add'] = "admin/modelmasterform";
 $route['admin/modellist'] = "admin/modellist";
 $route['admin/modelmaster_edit.html/(:any)'] = "admin/modelmasterform/$1";
 $route['admin/modelmaster_delete.html/(:any)'] = "admin/modelmasterdelete/$1";

//Admin Spares Master

 $route['admin/sparesmaster_add'] = "admin/sparemasterform";
 $route['admin/sparesmaster_list'] = "admin/sparesmaster_list";
 $route['admin/sparesmaster_edit.html/(:any)'] = "admin/sparemasterform/$1";
 $route['admin/sparesmaster_delete.html/(:any)'] = "admin/sparesmasterdelete/$1";
 $route['admin/usedsparesmaster_edit.html/(:any)/(:any)/(:any)'] = "admin/usedsparesmasterdisplay/$1/$2/$3";
 $route['admin/balancesparesmaster_edit.html/(:any)/(:any)/(:any)'] = "admin/balancesparesmasterdisplay/$1/$2/$3";
 $route['admin/assingedengineersmaster_edit.html/(:any)/(:any)/(:any)'] = "admin/engineerassingedmasterdisplay/$1/$2/$3";
 
 //Admin Distribution Tracker Master

 $route['admin/distribution_list'] = "admin/distribution_list";
 $route['admin/engineersparesassingedlist'] = "admin/engineersparesassingedlist";
 $route['admin/engineersparesassing_delete.html/(:any)'] = "admin/engineersparesassingeddelete/$1";
 $route['admin/engineersparesdistribution_list'] = "admin/engineersparesdistribution_list";
 //$route['admin/sparesmaster_delete.html/(:any)'] = "admin/sparesmasterdelete/$1";
 
 //Admin Daily Spares requirementlist
 
  $route['admin/dailysparesrequirement_list'] = "admin/dailysparesrequirement_list";
  $route['admin/dailysparesmaster_edit.html/(:any)'] = "admin/dailysparemasterform/$1";
  $route['admin/dailysparesmaster_delete.html/(:any)'] = "admin/dailysparesmasterdelete/$1";
 
 //Admin Daily Spares Assigned LIST
 
  $route['admin/dailysparesassingedlist'] = "admin/dailysparesassingedlist";
  $route['admin/rtnsspareassigned_edit.html/(:any)'] = "admin/rtnsspareassingedmasterform/$1";
  $route['admin/rtnssparesassing_delete.html/(:any)'] = "admin/rtnssparesassingeddelete/$1";
 //Admin Call problem Master

 $route['admin/problemmaster_add'] = "admin/problemmasterform";
 $route['admin/problemmaster_list'] = "admin/problemmaster_list";
 $route['admin/problemmaster_edit.html/(:any)'] = "admin/problemmasterform/$1";
 $route['admin/problemmaster_delete.html/(:any)'] = "admin/problemmasterdelete/$1";
 //ADMIN  PUSH  MESSAGE
 
 $route['admin/sendpushmessage'] = 'admin/pushnotification';
  
 $route['userlogin'] = 'welcome/userlogin';
 $route['userlogincheck'] = 'welcome/userlogincheck';
 $route['user_logout'] = 'welcome/user_logout';
 $route['employee_attendance'] = 'welcome/employee_attendance';
 $route['empattendence'] = 'welcome/empattendence';
 $route['empchangepassword'] = 'welcome/empchangepassword';
 $route['getuserdetailsapi'] = 'welcome/getuserdetailsapi';
 $route['insertempattendenceapi'] = 'welcome/insertempattendenceapi';
 $route['emplogoutapi'] = 'welcome/emplogoutapi';
 $route['fieldworkschedulelistbyempdate'] = 'welcome/fieldworkschedulelistbyempdate';
 $route['changemobileapi'] = 'welcome/changemobileapi';
 $route['changepasswordapi'] = 'welcome/changepasswordapi';
 $route['sendpushmessage'] = 'welcome/sendpushmessage';
 $route['imageuploadapi']='welcome/imageuploadapi';
 $route['jobassignedstaus'] = 'welcome/jobassignedstaus';
 $route['jobassignedstausend'] = 'welcome/jobassignedstausend';
$route['add_contact'] = "usercontact/Front/fcontactform";
$route['admin/ucontact_list'] = "admin/ucontactlist";
$route['fieldworkschedule'] = 'Workschedulefront/index';
$route['payslipform'] = 'payslip/payslipform';
$route['noticeboard'] = 'notice/noticeboard';
$route['addhowo'] = 'holiday/addhowo';
$route['empholiday'] = 'holiday/empholidaydetails';

