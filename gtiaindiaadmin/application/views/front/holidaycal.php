 
<link href="<?php //echo $this->config->item('base_url');?>assets/front/css/jquery-ui.css" rel="stylesheet">
<link href="<?php echo $this->config->item('base_url');?>css/daterohim.css" rel="stylesheet">


<script src="<?php echo $this->config->item('base_url');?>assets/front/js/jquery-ui.js"></script>
<style>
.asteriskField{
   
    color : #dd0000;
   
}
#snackbar {
    visibility: hidden;
    min-width: 250px;
	margin-left: -125px;
    background-color: #333;
    color: #fff;
    text-align: center;
    border-radius: 2px;
    padding: 16px;
    position: fixed;
    z-index: 1;
    left: 50%;
    bottom: 430px;
    font-size: 17px;
}

#snackbar.show {
    visibility: visible;
    -webkit-animation: fadein 0.5s, fadeout 0.5s 2.5s;
    animation: fadein 0.5s, fadeout 0.5s 2.5s;
}

@-webkit-keyframes fadein {
    from {bottom: 0; opacity: 0;} 
    to {bottom: 30px; opacity: 1;}
}

@keyframes fadein {
    from {bottom: 0; opacity: 0;}
    to {bottom: 30px; opacity: 1;}
}

@-webkit-keyframes fadeout {
    from {bottom: 30px; opacity: 1;} 
    to {bottom: 0; opacity: 0;}
</style>
<script>
	
  function myFunction() {
	  
        var x = document.getElementById("snackbar")
        x.className = "show";
        //setTimeout(function(){ x.className = x.className.replace("show", ""); }, 3000);
		 $("#snackbar").delay(1000).fadeOut(300);
            window.location='<?php echo base_url().'addhowo' ?>';	
  }

  


	</script>

<?php
$resultm = $this->session->userdata('user_logged_in');
?>
<br/><br/>
<button id="showToast" style="display:none;" onclick="myFunction();">Show Toast</button>

<div id="snackbar">Data Deleted Successfully..</div>
<div class="right pading5">
<button type="button" class="btn btn-info btn-lg" onclick="pageleave();">Back</button>
</div>
<div class="container">
 
  

  <div id="calendar_div">
	<?php
	$year="";
	$month="";
	
	$dateYear = ($year != '')?$year:date("Y");
	$dateMonth = ($month != '')?$month:date("m");
	$date = $dateYear.'-'.$dateMonth.'-01';
	$currentMonthFirstDay = date("N",strtotime($date));
	$totalDaysOfMonth = cal_days_in_month(CAL_GREGORIAN,$dateMonth,$dateYear);
	$totalDaysOfMonthDisplay = ($currentMonthFirstDay == 7)?($totalDaysOfMonth):($totalDaysOfMonth + $currentMonthFirstDay);
	$boxDisplay = ($totalDaysOfMonthDisplay <= 35)?35:42;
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
						$eventNum = 0;
						$empID="";
						$project_id="";
						$manager_id="";
						$empID=$resultm['employee_ID'];
						$project_id=$resultm['project_id'];
						$manager_id=$resultm['manager_id'];
						
						
						$result=get_attendenceholi_by_emp($currentDate,$empID,$project_id,$manager_id);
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
                        else{
                        ######################################## BITHIN ###########		
							
							
						echo '<div id="date_popup_'.$currentDate.'" class="date_popup_wrap none">';
						echo '<div class="date_window">';
						$CO='CO';
						$WO='WO';
						$HO='HO';
						//echo '<div class="popup_event">Events ('.$eventNum.')</div>';
						echo empty($result)?'<span class="popup_event"  style="line-height: .08;margin-top:13px !important;"><a href="javascript:;" onclick="getEvents(\''.$empID .'\',\''.$project_id  .'\',\''.$manager_id   .'\',\''.$currentDate.'\',\''.$HO.'\');">HoliDay(HO)</span></p>':'';
						echo empty($result)?'<span  style="line-height: .08;margin-top:7px !important;"><a href="javascript:;" onclick="getEvents(\''.$empID .'\',\''.$project_id  .'\',\''.$manager_id   .'\',\''.$currentDate.'\',\''.$WO.'\');">Week Off(WO)</a></span>':'';
						echo empty($result)?'<span class="popup_event" style="line-height: .08;margin-top:10px !important;"><a href="javascript:;" onclick="getEvents(\''.$empID .'\',\''.$project_id  .'\',\''.$manager_id   .'\',\''.$currentDate.'\',\''.$CO.'\');">Comp Off(CO)</a></span>':'';
						//echo empty($result)?'<span class="popup_event" style="line-height: .08;margin-top:10px!important;"><a href="javascript:;" onclick="getAttendenc(\''.$empID .'\',\''.$project_id  .'\',\''.$manager_id   .'\',\''.$currentDate.'\',\''.$CO.'\');">Attendance</a></span>':'';
						echo empty($result)?'<span class="popup_event" style="line-height: .08;margin-top:10px !important;"><a href="javascript:;" onclick="getremove(\''.$empID .'\',\''.$project_id  .'\',\''.$manager_id   .'\',\''.$currentDate.'\',\''.$CO.'\');">Remove</a></span>':'';
						//echo ($eventNum > 0)?'<span class="popup_event"><a href="javascript:;" onclick="getEvents(\''.$currentDate.'\');">Sunday(S)</a></span>':'';
						echo '</div></div>';
						}
						}
						if(!empty($result) && $result->attendence_status==0 ){
						$first_day_of_month = strtotime(date('Y-m-01'));
                        $last_day_of_month = strtotime(date('Y-m-t 23:59:59'));	
						echo '<div id="date_popup_'.$currentDate.'" class="date_popup_wrap none">';
						echo '<div class="date_window">';
						echo '&nbsp;';
						echo '&nbsp;';
						echo '&nbsp;';
						echo '<span class="popup_event"><a href="javascript:;" onclick="addEvent(\''.$empID .'\',\''.$result->employeeattend_ID.'\',\''.$result->arrival_time.'\');">Change Status</a></span>';
						echo '</div></div>';
						}
						if(!empty($result)&& $result->attendence_status==1){
						$first_day_of_month = strtotime(date('Y-m-01'));
                        $last_day_of_month = strtotime(date('Y-m-t 23:59:59'));	
						if($result->arrival_time=='LWP' ||$result->attendence_status==1 && $result->arrival_time=='S' || $result->attendence_status==1 &&  $result->arrival_time=='WO' ||$result->attendence_status==1 && $result->arrival_time=='CO' || $result->attendence_status==1 && $result->arrival_time=='HO'){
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
						echo '</li>';
						$dayCount++;
			?>
			<?php }else{ ?>
				<li><span>&nbsp;</span></li>
			<?php } } ?>
			</ul>
		</div>
	</div>



</div>
  
</div>
<div class="clearfix"></div>
	 <p>&nbsp;</p>
		<div class="clearfix"></div>
	
	 	 <p>&nbsp;</p>

<style> #error_div{position: relative; color: #dd0000; padding: 10px 0px;}
        .imgwrapper ul{

        }
        .imgwrapper li{
          list-style: none;float: left;margin: 10px;position: relative;
        }
        .imgwrapper li a{
              position: absolute;
            top: -12px;
            right: 0px;
        }
        </style>
		
		<style>
			p.two {
					outline-style: double;
					outline-color: green;
					outline-width: 3px;
					font-weight:bold;
                   }
          </style>	
	
	
	

	<script>
	function viewnoticedetails(noticeID){
		//alert(noticeID);
		
		$.post('<?php echo base_url().'notice/getnoticedetails' ?>',
			{
	      noticeID : noticeID
		
			},function(data,status)
			{
               //alert(data);
                if(data){
					
					$("#noticed").html(data);
	
                 }
					else
					{
					alert('Project is not assing for this project');	
					}
				});
	}
	</script>
  
  
  
			  <script>
			  function pageleave(){
				  window.location.href='<?php $this->config->item('base_url')?>employee_attendance';
			  }
			  </script>
			  
			  <script type="text/javascript">
		function getCalendar(target_div,year,month){
			//alert(year);
			
			
			$.post('<?php echo base_url().'holiday/getCalender' ?>',
			{
	      year : year,
		  month:month,
		  employee_ID:<?php echo $resultm['employee_ID'] ?>,
		  project_id:<?php echo $resultm['project_id'] ?>,
		  manager_id:<?php echo $resultm['manager_id'] ?>
		  
		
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
					/*if(arrival_time!='WO'){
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
			//alert(arrival_time);
			$.post('<?php echo base_url().'holiday/addEvents' ?>',
			{
			  employee_ID : employee_ID,
			  employeeattend_ID:employeeattend_ID
			},function(data,status)
			{
               //alert(data);
			   
                if(data){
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
           //alert(to);
			if(Date.parse(from) > Date.parse(to)){
				//alert('him');
			   alert("You give attendence Only previous date before <?php echo date('d-m-Y')?>");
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
              //alert(data);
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



/*
 * Get events by date
 */

?>