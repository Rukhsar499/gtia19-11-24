
<style>
@media(max-width:375px) {
	
	img{ width:70%; margin: 0 auto; overflow:hide;}
}

</style>

<?php
$result = $this->session->userdata('user_logged_in');
$empattendenceResult=checkempattendence($result['employee_ID'],date('Y-m-d'));
 if(empty($empattendenceResult))
  {
	  $buttonvalue='Arrival';
  }
  if(!empty($empattendenceResult))
  {
	  if(!empty($empattendenceResult->arrival_time))
      {
	  $buttonvalue='Departure';
      }
	  $buttonvalue='Departure';
  }
?>
<div class="clearfix"></div>
    <!-- Full Width Image Header -->
    
        <div class="">
            <div class="container">
			<div class="row">
			<div class="col-sm-3">&nbsp;</div>
			<div class="col-sm-3"> &nbsp;</div>
			<div class="col-sm-3">&nbsp;</div>
			<div class="col-sm-3">&nbsp;</div>
			</div>
			<div class="row">
			<div class="col-md-12">
			<marquee behavior="scroll" direction="left">
			<?php
			$contentnotice=getnotice();
			if(!empty($contentnotice)){
			$date = $contentnotice->notice_date ;
            $newDate = date("Y-m-d",strtotime($date."+7 day"));
            $remdate=date('Y-m-d');
			if($remdate<$newDate){
				
				
				echo $contentnotice->notice_des;
			}
			}
			?>
			
			</marquee>
			</div>
			<div class="col-sm-12" > <div class="welcome0">
			Welcome <?php echo $result['name'] ?>(<?php echo $result['portal_id'] ?>) </div></div>
			<div class="row">
			<div class="col-md-6">&nbsp;</div>
			
			<div class="col-md-12" id="divtoBlink">
            <?php			
            $birthdayd=getempbirthday();
			//echo pr($birthday);
			
			if(!empty($birthdayd))
			{
              foreach($birthdayd as $birthday){				
		      if($birthday->employee_ID==$result['employee_ID'])
			  {	  
             ?> 
			<!----<h4 >
			Congratulation Your Birth Day
			</h4>----->
			<p>
			<img  src="<?php echo $this->config->item('base_url');?>assets/images/birthday.gif">
			</p>
			
			<?php
			}
			else{?>
				
				<h4>Today birth Day of <?php echo $birthday->name ?></h4>
				
			<?php	
			}
			}
			}
			?>
			</div>
			
			</div>
			
			
	
			
			
			<div class="row">&nbsp;</div>
			<div class="row">
			
			
			<div class="col-sm-6" style="color:#2dc909; font-size:20px; font-family:">
			<?php if(!empty($empattendenceResult->arrival_time)){?>
			
			 Your Arrival Time(<?php echo  $empattendenceResult->arrival_time ;  ?>) 
				
			<?php	
			}
			?>
			</div>
			<div class="col-sm-6" style="color:#c90909; font-size:20px; font-family:">
			<?php if(!empty($empattendenceResult->departure_time)){?>
			
			 Your Departure Time (<?php echo  $empattendenceResult->departure_time;  ?>) 
				
			<?php	
			}
			?>
			</div>
			<!--<div class="col-sm-3">&nbsp;</div>-->
			</div>
			<div class="row">
			<div class="col-sm-3">&nbsp;</div>
			<div class="col-sm-3"> &nbsp;</div>
			<div class="col-sm-3">&nbsp;</div>
			<div class="col-sm-3">&nbsp;</div>
			</div>
			<div class="row">
			
				<div class="col-md-3">
				<div class="login button"> 
                         <a href="<?php echo $this->config->item('base_url')?>empfprofile"><button type="button" class="btn btn-success">Profile </button></a>
								</div>
				</div>
				
				<div class="col-md-3">
				<div class="login button"> 
                                    <a href="<?php echo $this->config->item('base_url')?>leave"><button type="button" class="btn btn-success">Leave </button></a>
								</div>
				</div>
				
				<div class="col-md-3">
				<div class="login button"> 
                                    <a href="<?php echo $this->config->item('base_url')?>fieldworkschedule"><button type="button" class="btn btn-success">Field Work Schedule</button></a>
								</div>
				</div>
				<div class="col-md-3">
				<div class="login button"> 
                                    <a href="<?php echo $this->config->item('base_url')?>payslipform"><button type="button" class="btn btn-success">Payslip</button></a>
								</div>
				</div>
				
			</div>
			<div class="row">&nbsp;</div>
			<div class="row">
			
				
				
					
				<div class="col-md-3"><a href="<?php echo $this->config->item('base_url')?>empchangepassword"><button type="button" class="btn btn-success">Change Password</button></a></div>
				<div class="col-md-3">
				<div class="login button"> 
                                    <a href="<?php echo $this->config->item('base_url')?>noticeboard"><button type="button" class="btn btn-success">Notice Board</button></a>
								</div>
				</div>
				
				<div class="col-md-3"><a href="<?php echo $this->config->item('base_url')?>empholiday"><button type="button" class="btn btn-success">Holiday List</button></a></div>
				
				<div class="col-md-3">
				<div class="login button"> 
                                    <a href="<?php echo $this->config->item('base_url')?>addhowo"><button type="button" class="btn btn-success">Attendance</button></a>
								</div>
				</div>
			</div>
		
			<div class="row">&nbsp;</div>
			<?php
			if($result['project_id']==1)
			{	
			?>
			<div class="row">
			
			
			
			
			
			</div>
			<?php
			}
			?>
		
			 <div class="contain">
	<section id="content">
      <div class="bg-pds"><!----<img src="<?php //echo $this->config->item('base_url');?>assets/front/images/pds.png">----></div>
		<form action="<?php echo $this->config->item('base_url');?>empattendence"  method="POST" id="attendenceform" >
		<input type="hidden" id="portal_id" name="portal_id" value="<?php echo $result['portal_id'] ?>">
		<input type="hidden" id="employee_ID" name="employee_ID" value="<?php echo $result['employee_ID'] ?>">
		<input type="hidden" id="name" name="name" value="<?php echo $result['name'] ?>">
		<input type="hidden" id="arrival_time" name="arrival_time" value="">
		<input type="hidden" id="departure_time" name="departure_time" value="">
		<input type="hidden" id="mode" name="mode" value="">
		<input type="hidden" name="client_ip_address" id="client_ip_address" value="<?php echo get_client_ip_server(); ?>" >
		<?php
		if(!empty($empattendenceResult->arrival_time))
        {
		  ?>
		<input type="hidden" id="action" name="action" value="departure">
		
		<?php
		}
		?>
		
		<?php
		if(empty($empattendenceResult->arrival_time))
        {
		  ?>
		<input type="hidden" id="action" name="action" value="">
		<?php
		}
		?>
		<?php
		if(!empty($empattendenceResult->employeeattend_ID))
        {
		  ?>
		
		<input type="hidden" id="employeeattend_ID" name="employeeattend_ID" value="<?php echo $empattendenceResult->employeeattend_ID; ?>">
		<?php
		}
		?>
		<?php
		if(empty($empattendenceResult->employeeattend_ID))
        {
		  ?>
		<input type="hidden" id="employeeattend_ID" name="employeeattend_ID" value="">
		
		<?php
		}
		?>
		
			<h3> Employee Attendance</h3>
			<h1 id="logerror"></h1>
			
			
			 <div class="login button"> 
                                    <input type="button" class="btn btn-info btn-lg" value="<?php echo $buttonvalue; ?>" id="arrival"/> 
								</div>
		</form><!-- form -->
		
	</section><!-- content -->
</div>		
            </div>
        </div>
   
	<div class="clearfix"></div>
	 <p>&nbsp;</p>
		<div class="clearfix"></div>
	
	 	 <p>&nbsp;</p>
	  
	   <script type="text/javascript">
      $(document).ready(function() {
	  
	  $("#arrival").click(function(){
		  var action= $("#action").val();
		  //alert(action);
		  if(action==""){
		  var now = new Date(Date.now());
          var formatted = now.getHours() + ":" + now.getMinutes() + ":" + now.getSeconds();
		  //alert(formatted);
		  $("#arrival_time").val(formatted);
		   $("#mode").val('arrivalentry');
		   $("#attendenceform").submit();
          }
		  if(action=="departure"){
		  var now = new Date(Date.now());
          var formatted = now.getHours() + ":" + now.getMinutes() + ":" + now.getSeconds();
		  $("#departure_time").val(formatted);
		   $("#mode").val('departureentry');
		   $("#attendenceform").submit();
          }
		  
	  })
      });
</script>	
<?php			
            $birthdayd=getempbirthday();
			//echo pr($birthday);
			
			if(!empty($birthdayd))
			{?>
<script>
$(document).ready(function() {
setInterval(function(){
  $("#divtoBlink").toggleClass("");
  },100)
});
</script>
			<?php } ?>
<style>
.class2{
     background-color:#f3f3d2 !important;
}

</style>  
	  
	   

    