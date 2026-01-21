<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Holiday extends CI_Controller {

    /**
     * Index Page for this controller.
     *
     * Maps to the following URL
     * 		http://example.com/index.php/welcome
     * 	- or -  
     * 		http://example.com/index.php/welcome/index
     * 	- or -
     * Since this controller is set as the default controller in 
     * config/routes.php, it's displayed at http://example.com/
     *
     * So any other public methods not prefixed with an underscore will
     * map to /index.php/welcome/<method_name>
     * @see http://codeigniter.com/user_guide/general/urls.html
     */
    public function __construct() {
        parent::__construct();
        //siteoffon();
       $this->load->helper('url', 'form');
        $this->load->library('form_validation');
    }
	
	public function addhowo($id=NULL)
	{
		employee_authenticate();
		$data=array();      
        $getsitename = getsitename();
        $this->layouts->set_title($getsitename . '');
        $this->layouts->render('front/holidaycal', $data);
	}
	
	function getCalender($year='' ,$month = '')
   {
	$resultm = $this->session->userdata('user_logged_in');   
    $empID="";
	$project_id="";
	$manager_id="";
	//$empID=$this->input->post('employee_ID');
	//$project_id=$this->input->post('project_id');
	//$manager_id=$this->input->post('manager_id');
	$empID=$resultm['employee_ID'];
	$project_id=$resultm['project_id'];
	$manager_id=$resultm['manager_id'];
	$year=$this->input->post('year');
	$month=$this->input->post('month');
	   
	$dateYear = ($year != '')?$year:date("Y");
	$dateMonth = ($month != '')?$month:date("m");
	$date = $dateYear.'-'.$dateMonth.'-01';
	$currentMonthFirstDay = date("N",strtotime($date));
	$totalDaysOfMonth = cal_days_in_month(CAL_GREGORIAN,$dateMonth,$dateYear);
	$totalDaysOfMonthDisplay = ($currentMonthFirstDay == 7)?($totalDaysOfMonth):($totalDaysOfMonth + $currentMonthFirstDay);
	$boxDisplay = ($totalDaysOfMonthDisplay <= 35)?35:42;
	$first_day_of_month="";
	$last_day_of_month="";
?>
	<div id="calender_section">
		<h2>
        	<a href="javascript:void(0);" onclick="getCalendar('calendar_div','<?php echo date("Y",strtotime($date.' - 1 Month')); ?>','<?php echo date("m",strtotime($date.' - 1 Month')); ?>');">&lt;&lt;</a>
            <select name="month_dropdown" class="month_dropdown dropdown"><?php echo getAllMonths($dateMonth); ?></select>
			<select name="year_dropdown" class="year_dropdown dropdown"><?php echo getYearList($dateYear); ?></select>
            <a href="javascript:void(0);" onclick="getCalendar('calendar_div','<?php echo date("Y",strtotime($date.' + 1 Month')); ?>','<?php echo date("m",strtotime($date.' + 1 Month')); ?>');">&gt;&gt;</a>
        </h2>
		<div id="event_list" class="none"></div>
		<div id="calender_section_top">
			<ul>
				<li>Sun</li>
				<li>Mon</li>
				<li>Tue</li>
				<li>Wed</li>
				<li>Thu</li>
				<li>Fri</li>
				<li>Sat</li>
			</ul>
		</div>
		<div id="calender_section_bot">
			<ul>
			<?php 
				$dayCount = 1; 
				for($cb=1;$cb<=$boxDisplay;$cb++){
					if(($cb >= $currentMonthFirstDay+1 || $currentMonthFirstDay == 7) && $cb <= ($totalDaysOfMonthDisplay)){
						//Current date
						$currentDate = $dateYear.'-'.$dateMonth.'-'.$dayCount;
						$result=get_attendenceholi_by_emp($currentDate,$empID,$project_id,$manager_id);
						$eventNum=1; 
						if(!empty($result)){
							if($result->attendence_status==1 && $result->arrival_time!='LEAVE' && $result->arrival_time!='LWP' && $result->arrival_time!='S' && $result->arrival_time!='WO' && $result->arrival_time!='CO' && $result->arrival_time!='HO'){
                            echo '<li date="'.$currentDate.'" class="light_sky date_cell">';
							echo '<span id="dt'.$result->employeeattend_ID.'">P</span><br/>';
							}
							if($result->attendence_status==1 && $result->arrival_time=='LEAVE' || $result->attendence_status==1 && $result->arrival_time=='LWP' ||$result->attendence_status==1 && $result->arrival_time=='S' || $result->attendence_status==1 &&  $result->arrival_time=='WO' ||$result->attendence_status==1 && $result->arrival_time=='CO' || $result->attendence_status==1 && $result->arrival_time=='HO'){
                            echo '<li date="'.$currentDate.'" class="grey date_cell">';
							echo '<span id="dt'.$result->employeeattend_ID.'">' .$result->arrival_time. '</span><br/>';
							}
							if($result->attendence_status==0){
								
							echo '<li date="'.$currentDate.'" class="light_red date_cell">';
							echo '<span id="dt'.$result->employeeattend_ID.'">A</span><br/>';	
							}
							if($result->arrival_time!='LEAVE' && $result->arrival_time!='LWP' && $result->arrival_time!='S' && $result->arrival_time!='WO' && $result->arrival_time!='CO' && $result->arrival_time!='HO' ){
							echo '<span> IN:' .$result->arrival_time. '</span>';
							echo '<span>OUT:'.$result->departure_time .'</span>';
						   }
						   if($result->arrival_time=='LEAVE' || $result->arrival_time=='LWP' || $result->arrival_time=='S' || $result->arrival_time=='WO' || $result->arrival_time=='CO' || $result->arrival_time=='HO' ){
							echo '<span> Staus:' .$result->arrival_time. '</span>';
							echo '<span>&nbsp;</span>';
						   }
							
						}
						else{
							
							######################################## BITHIN ###########
						$MyGivenDateIn = strtotime($currentDate);
                        $ConverDate = date("l", $MyGivenDateIn);
                        $ConverDateTomatch = strtolower($ConverDate);
			            if( ($ConverDateTomatch == "sunday")){
							
							echo '<li date="'.$currentDate.'" class="grey date_cell" id="sh'.$currentDate.'">';
							echo '<span id="dt'.$currentDate.'">Sun</span><br/>';
							echo '<span id="gt'.$currentDate.'"> </span>';
							
						}	
                        else{
                        ######################################## BITHIN ###########	
                            echo '<li date="'.$currentDate.'" class="date_cell" id="sh'.$currentDate.'">';
							echo '<span id="dt'.$currentDate.'"></span><br/>';
							echo '<span id="gt'.$currentDate.'"> </span>';
						}
							
                        }	
						
						//Date cell
						echo '<span>';
						echo $dayCount;
						echo '</span>';
						
						//Hover event popup
						if(empty($result)){
						######################################## BITHIN ###########
						$MyGivenDateIn = strtotime($currentDate);
                        $ConverDate = date("l", $MyGivenDateIn);
                        $ConverDateTomatch = strtolower($ConverDate);
			            if( ($ConverDateTomatch == "sunday")){
						$first_day_of_month = strtotime(date('Y-m-01'));
                        $last_day_of_month = strtotime(date('Y-m-t 23:59:59'));	
						if ((strtotime($currentDate) >= $first_day_of_month) && (strtotime($currentDate) <= $last_day_of_month)){	
						  
                          $SUN='S';
                          $CO='CO';						  
						echo '<div id="date_popup_'.$currentDate.'" class="date_popup_wrap none">';
						echo '<div class="date_window">';
						echo '&nbsp;';
						echo '&nbsp;';
						echo '&nbsp;';
						echo empty($result)?'<span class="popup_event"><a href="javascript:;" onclick="getEvents(\''.$empID .'\',\''.$project_id  .'\',\''.$manager_id   .'\',\''.$currentDate.'\',\''.$SUN.'\');">Sunday(S)</a></span>':'';
						echo empty($result)?'<span class="popup_event" style="line-height: .08;margin-top:10px !important;"><a href="javascript:;" onclick="getremove(\''.$empID .'\',\''.$project_id  .'\',\''.$manager_id   .'\',\''.$currentDate.'\',\''.$CO.'\');">Remove</a></span>':'';
						echo '</div></div>';						  
							
						 }
						}						
                        else{
                        ######################################## BITHIN ###########						
						$first_day_of_month = strtotime(date('Y-m-01'));
                        $last_day_of_month = strtotime(date('Y-m-t 23:59:59'));	
						if ((strtotime($currentDate) >= $first_day_of_month) && (strtotime($currentDate) <= $last_day_of_month)){	
						echo '<div id="date_popup_'.$currentDate.'" class="date_popup_wrap none">';
						echo '<div class="date_window">';
						//echo '<div class="popup_event">Events ('.$eventNum.')</div>';
						$CO='CO';
						$WO='WO';
						$HO='HO';
						echo empty($result)?'<span class="popup_event" style="line-height: .08;margin-top:13px !important;" ><a href="javascript:;" onclick="getEvents(\''.$empID .'\',\''.$project_id  .'\',\''.$manager_id   .'\',\''.$currentDate.'\',\''.$HO.'\');">HoliDay(HO)</span></p>':'';
						echo empty($result)?'<span class="popup_event" style="line-height: .08;margin-top:7px !important;"><a href="javascript:;" onclick="getEvents(\''.$empID .'\',\''.$project_id  .'\',\''.$manager_id   .'\',\''.$currentDate.'\',\''.$WO.'\');">Week Off(WO)</a></span>':'';
						echo empty($result)?'<span class="popup_event" style="line-height: .08;margin-top:10px !important;"><a href="javascript:;" onclick="getEvents(\''.$empID .'\',\''.$project_id  .'\',\''.$manager_id   .'\',\''.$currentDate.'\',\''.$CO.'\');">Comp Off(CO)</a></span>':'';
						//echo empty($result)?'<span class="popup_event" style="line-height: .08;margin-top:10px!important;"><a href="javascript:;" onclick="getAttendenc(\''.$empID .'\',\''.$project_id  .'\',\''.$manager_id   .'\',\''.$currentDate.'\',\''.$CO.'\');">Attendance</a></span>':'';
						echo empty($result)?'<span class="popup_event" style="line-height: .08;margin-top:10px !important;"><a href="javascript:;" onclick="getremove(\''.$empID .'\',\''.$project_id  .'\',\''.$manager_id   .'\',\''.$currentDate.'\',\''.$CO.'\');">Remove</a></span>':'';
						//echo ($eventNum > 0)?'<span class="popup_event"><a href="javascript:;" onclick="getEvents(\''.$currentDate.'\');">Sunday(S)</a></span>':'';
						echo '</div></div>';
						}
						}
						}
						if(!empty($result) && $result->attendence_status==0 ){
						$first_day_of_month = strtotime(date('Y-m-01'));
                        $last_day_of_month = strtotime(date('Y-m-t 23:59:59'));	
						if ((strtotime($currentDate) >= $first_day_of_month) && (strtotime($currentDate) <= $last_day_of_month)){		
						echo '<div id="date_popup_'.$currentDate.'" class="date_popup_wrap none">';
						echo '<div class="date_window">';
						echo '&nbsp;';
						echo '&nbsp;';
						echo '&nbsp;';
						echo '<span class="popup_event"><a href="javascript:;" onclick="addEvent(\''.$empID .'\',\''.$result->employeeattend_ID.'\',\''.$result->arrival_time.'\');">Change Status</a></span>';
						echo '</div></div>';
						}
						}
						if(!empty($result)&& $result->attendence_status==1){
						$first_day_of_month = strtotime(date('Y-m-01'));
                        $last_day_of_month = strtotime(date('Y-m-t 23:59:59'));	
						if($result->arrival_time=='LWP' ||$result->attendence_status==1 && $result->arrival_time=='S' || $result->attendence_status==1 &&  $result->arrival_time=='WO' ||$result->attendence_status==1 && $result->arrival_time=='CO' || $result->attendence_status==1 && $result->arrival_time=='HO'){
						if ((strtotime($currentDate) >= $first_day_of_month) && (strtotime($currentDate) <= $last_day_of_month)){	
						$CO='CO';
						
						echo '<div id="date_popup_'.$currentDate.'" class="date_popup_wrap none">';
						echo '<div class="date_window">';
						echo '&nbsp;';
						echo '&nbsp;';
						echo '&nbsp;';
					echo '<span class="popup_event" style="line-height: .08;margin-top:10px !important;"><a href="javascript:;" onclick="getremove(\''.$empID .'\',\''.$project_id  .'\',\''.$manager_id   .'\',\''.$currentDate.'\',\''.$CO.'\');">Remove</a></span>';
                     echo '</div></div>';					
						
						  }
						}
					}
						echo '</li>';
						$dayCount++;
			?>
			<?php }else{ ?>
				<li><span>&nbsp;</span></li>
			<?php } } ?>
			</ul>
		</div>
	</div>
	
	<script type="text/javascript">
		function getCalendar(target_div,year,month){
			//alert(year);
			
			
			$.post('<?php echo base_url().'holiday/getCalender' ?>',
			{
	      year : year,
		  month:month,
		  employee_ID:<?php echo $empID  ?>,
		  project_id:<?php echo $project_id  ?>,
		  manager_id:<?php echo $manager_id  ?>
		
			},function(data,status)
			{
               //alert(data);
                if(data){
					
					$('#'+target_div).html(data);
	
                 }
					else
					{
					alert('Project is not assing for this project');	
					}
				});
		}
		
		function getEvents(employee_ID,projectID,managerID,arrivaldate,arrival_time){
			      //alert(arrivaldate);
			$.post('<?php echo base_url().'holiday/getEvents' ?>',
			{
			  employee_ID : employee_ID,
			  projectID:projectID,
			  managerID:managerID,
			  arrivaldate:arrivaldate,
			  arrival_time:arrival_time
		
			},function(data,status)
			{
               //alert(data);
                if(data){
					
					/*$("#dt"+arrivaldate).parent('li').addClass('light_sky');
					$("#dt"+arrivaldate).html('P');
					$("#gt"+arrivaldate).html(arrival_time);*/

                   /* if(arrival_time!='WO'){
					$("#dt"+arrivaldate).parent('li').addClass('light_sky');
					$("#dt"+arrivaldate).html('P');
					$("#gt"+arrivaldate).html(arrival_time);
                    }
                    if(arrival_time=='WO'){*/
					$("#dt"+arrivaldate).parent('li').removeClass('light_sky');	
					$("#dt"+arrivaldate).parent('li').addClass('grey');
					$("#dt"+arrivaldate).html(arrival_time);
					$("#gt"+arrivaldate).html('staus :'+arrival_time);
                    /*}*/					
	
                 }
					else
					{
					alert('Project is not assing for this project');	
					}
				});
		}
		
		function addEvent(employee_ID,employeeattend_ID,arrival_time){
			//alert(employee_ID);
			$.post('<?php echo base_url().'holiday/addEvents' ?>',
			{
			  employee_ID : employee_ID,
			  employeeattend_ID:employeeattend_ID
			},function(data,status)
			{
               //alert(data);
                if(data){
					
					//$("#dt"+employeeattend_ID).parent('li').removeClass('light_red');	
					//$("#dt"+employeeattend_ID).parent('li').addClass('light_sky');
					//$("#dt"+employeeattend_ID).html('P');
					//$("#gt"+arrivaldate).html(arrival_time);
                   if(arrival_time=='CO' || arrival_time=='HO'|| arrival_time=='WO'||arrival_time=='S'){	
					
					$("#dt"+employeeattend_ID).parent('li').removeClass('light_red');	
					$("#dt"+employeeattend_ID).parent('li').addClass('grey');
					$("#dt"+employeeattend_ID).html(arrival_time);
					//$("#gt"+arrivaldate).html(arrival_time); 
				}
				else{
					
					$("#dt"+employeeattend_ID).parent('li').removeClass('light_red');	
					$("#dt"+employeeattend_ID).parent('li').addClass('light_sky');
					$("#dt"+employeeattend_ID).html('P');
					
				}					
	
                 }
					else
					{
					alert('Project is not assing for this project');	
					}
				});
		}
		
		$(document).ready(function(){
			$('.date_cell').mouseenter(function(){
				date = $(this).attr('date');
				$(".date_popup_wrap").fadeOut();
				$("#date_popup_"+date).fadeIn();	
			});
			$('.date_cell').mouseleave(function(){
				$(".date_popup_wrap").fadeOut();		
			});
			$('.month_dropdown').on('change',function(){
				getCalendar('calendar_div',$('.year_dropdown').val(),$('.month_dropdown').val());
			});
			$('.year_dropdown').on('change',function(){
				getCalendar('calendar_div',$('.year_dropdown').val(),$('.month_dropdown').val());
			});
			$(document).click(function(){
				$('#event_list').slideUp('slow');
			});
		});
	</script>
	<script>
	
	function getAttendenc(employee_ID,projectID,managerID,arrivaldate,arrival_time){
		
		   var from = arrivaldate;
           var to = new Date();

			if(Date.parse(from) > Date.parse(to)){
			   alert("You give attendence Only previous date from <?php echo date('d-m-Y')?>");
			}
			else{
			   
			
			      
			$.post('<?php echo base_url().'holiday/getAttendencs' ?>',
			{
			  employee_ID : employee_ID,
			  projectID:projectID,
			  managerID:managerID,
			  arrivaldate:arrivaldate,
			  arrival_time:arrival_time
		
			},function(data,status)
			{
             // alert(data);
                if(data!=2){
					
					$("#dt"+arrivaldate).parent('li').addClass('light_sky');
					$("#dt"+arrivaldate).html('P');
					$("#gt"+arrivaldate).html('IN 10:0:0'+'<br/>'+'OUT 18:0:0'); 
	
                 }
					else
					{
					alert("You give attendence Only previous date before <?php echo date('d-m-Y')?>");	
					}
				});
				
			}
		}
	
	</script>
	<script>
	function getremove(employee_ID,projectID,managerID,arrivaldate,arrival_time){
	
	        $.post('<?php echo base_url().'holiday/getRemoves' ?>',
			{
			  employee_ID : employee_ID,
			  projectID:projectID,
			  managerID:managerID,
			  arrivaldate:arrivaldate,
			  arrival_time:arrival_time
		
			},function(data,status)
			{
               //alert(data);
                if(data==2){
					alert('Please add data then remove');
                 }
					else
					{
					
         $("#showToast").trigger('click'); 
					}
				});
	
	
	}
	</script>
<?php
}

 public function getEvents()
	{
		$this->load->model('front/Holidaymodel','Holidaymodel');
        $data=array();
        $employee_ID="";
		$projectID="";
		$managerID="";
		$arrivaldate="";
		$arrival_time="";
		$id="";
		
		$employee_ID=$this->input->post('employee_ID');
        $projectID=$this->input->post('projectID');
        $managerID=$this->input->post('managerID');
        $arrivaldate=$this->input->post('arrivaldate');
		$arrival_time=$this->input->post('arrival_time');
		$resultm=$this->Holidaymodel->getholiempattendencebyID($employee_ID);
		if(!empty($resultm))
		{
		//echo pr($resultm);
		$data['employee_ID']=$resultm->employee_ID;
		$data['portal_id']=$resultm->portal_id;
		$data['name']=$resultm->name;
		$data['arrival_date']=$arrivaldate;
		$data['arrival_time']=$arrival_time;
		$data['departure_date']=$arrivaldate;
		$data['departure_time']='';
		$data['client_ip_address']=$_SERVER['REMOTE_ADDR'];
		$data['attendence_status']='1';
		$data['project_id']=$resultm->project_id;
		$data['manager_id']=$resultm->manager_id;
		$data['project']=$resultm->project;
		$data['project_head']=$resultm->project_head;
		$data['created_on']=date('Y-m-d');
		$data['attendence_created_by']=$resultm->manager_id;
		$empcheckID=$this->Holidaymodel->check_attendenceholi_by_empDetail($arrivaldate,$employee_ID,$projectID,$managerID);
		if(!empty($empcheckID))
		{	
		$flg=$this->Holidaymodel->insertData($data,$empcheckID);
		}
		if(empty($empcheckID))
		{	
		$flg=$this->Holidaymodel->insertData($data,$id);
		}
		echo $flg;
		}
		
		
	}
	
	public function addEvents()
	{
		$this->load->model('front/Holidaymodel','Holidaymodel');
        $data=array();
        $employee_ID="";
		$employeeattend_ID="";
		
		
		$employee_ID=$this->input->post('employee_ID');
        $employeeattend_ID=$this->input->post('employeeattend_ID');
        $resultm=$this->Holidaymodel->getholiempattendencebyID($employee_ID);
		if(!empty($resultm))
		{
		//echo pr($resultm);
		$data['employee_ID']=$resultm->employee_ID;
		$data['portal_id']=$resultm->portal_id;
		$data['name']=$resultm->name;
		//$data['arrival_date']=$resultm->arrival_date;
		//$data['arrival_time']=$resultm->arrival_time;;
		$data['departure_date']='';
		$data['departure_time']='';
		$data['client_ip_address']=$_SERVER['REMOTE_ADDR'];
		$data['attendence_status']='1';
		$data['project_id']=$resultm->project_id;
		$data['manager_id']=$resultm->manager_id;
		$data['project']=$resultm->project;
		$data['project_head']=$resultm->project_head;
		$data['created_on']=date('Y-m-d');
		$data['attendence_created_by']=$resultm->manager_id;
			
		$flg=$this->Holidaymodel->insertData($data,$employeeattend_ID);
		
		echo $flg;
		}
		
		
	}
	
	public function empholidaydetails()
	{
		employee_authenticate();
		$data=array();
	   $this->load->model('front/Holidaymodel','Holidaymodel');
       $result=$this->Holidaymodel->getallempHolidaydetails();
        $data['holidaydetails']=$result;     
        $getsitename = getsitename();
        $this->layouts->set_title($getsitename . '');
        $this->layouts->render('front/empholiday_details', $data);	  
		
		
	}
	
	public function getAttendencs()
	{
		$arrivaldate1="";
		$arrivaldate2=date('Y-m-d');
		$arrivaldate1=$this->input->post('arrivaldate');
		
		 $today = strtotime($arrivaldate2);
		 $expiration_date = strtotime($arrivaldate1);
		 if ($expiration_date < $today) { 
		
		
		$this->load->model('front/Holidaymodel','Holidaymodel');
        $data=array();
        $employee_ID="";
		$projectID="";
		$managerID="";
		$arrivaldate="";
		$arrival_time="";
		$id="";
		
		$employee_ID=$this->input->post('employee_ID');
        $projectID=$this->input->post('projectID');
        $managerID=$this->input->post('managerID');
        $arrivaldate=$this->input->post('arrivaldate');
		$arrival_time=$this->input->post('arrival_time');
		$resultm=$this->Holidaymodel->getholiempattendencebyID($employee_ID);
		if(!empty($resultm))
		{
		//echo pr($resultm);
		$data['employee_ID']=$resultm->employee_ID;
		$data['portal_id']=$resultm->portal_id;
		$data['name']=$resultm->name;
		$data['arrival_date']=$arrivaldate;
		$data['arrival_time']='10:0:0';
		$data['departure_date']=$arrivaldate;
		$data['departure_time']='18:0:0';
		$data['client_ip_address']=$_SERVER['REMOTE_ADDR'];
		$data['attendence_status']='1';
		$data['project_id']=$resultm->project_id;
		$data['manager_id']=$resultm->manager_id;
		$data['project']=$resultm->project;
		$data['project_head']=$resultm->project_head;
		$data['created_on']=date('Y-m-d');
		$data['attendence_created_by']=$resultm->manager_id;
		$empcheckID=$this->Holidaymodel->check_attendenceholi_by_empDetail($arrivaldate,$employee_ID,$projectID,$managerID);
		if(!empty($empcheckID))
		{	
		$flg=$this->Holidaymodel->insertData($data,$empcheckID);
		}
		if(empty($empcheckID))
		{	
		$flg=$this->Holidaymodel->insertData($data,$id);
		}
		echo $flg;
		}
		
		
	   }
	   else{
		   $flg1=2;
		   echo $flg1;
	   }

	}
	
	public function getRemoves()
	{
	
	 	$this->load->model('front/Holidaymodel','Holidaymodel');
	    $employee_ID="";
		$projectID="";
		$managerID="";
		$arrivaldate="";
		$arrival_time="";
		$id="";
		
		$employee_ID=$this->input->post('employee_ID');
        $projectID=$this->input->post('projectID');
        $managerID=$this->input->post('managerID');
        $arrivaldate=$this->input->post('arrivaldate');
		$arrival_time=$this->input->post('arrival_time');
		$empcheckID=$this->Holidaymodel->check_attendenceholi_by_empDetail($arrivaldate,$employee_ID,$projectID,$managerID);
		if(empty($empcheckID)){
		$flg1=2;
		echo $flg1;
		}
	    if(!empty($empcheckID)){
		
		
		$flg=$this->Holidaymodel->did_delete_row($empcheckID);
		echo $flg;
		
		}
	
	}
	
	}
	