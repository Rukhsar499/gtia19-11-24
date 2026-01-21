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
    <header class="header-image">
        <div class="headline">
            <div class="container">
			<div class="row">
			<div class="col-sm-3">&nbsp;</div>
			<div class="col-sm-3"> &nbsp;</div>
			<div class="col-sm-3">&nbsp;</div>
			<div class="col-sm-3">&nbsp;</div>
			</div>
			<div class="row">
			
			<div class="col-sm-4">&nbsp;</div>
			<div class="col-sm-4">
			
															   
															 
															
															
															
															 
															  </div>
															  
															  <div class="col-sm-4">&nbsp;</div>
															  
															  <div class="col-sm-4">&nbsp;</div>
			</div>
			<div class="col-sm-4">&nbsp;</div>
			<div class="col-sm-4" style="color:#000000; font-size:24px; font-family:Calibri">  Welcome (<?php echo $result['name'] ?>) </div>
			<div class="col-sm-4" style="color:#000000; font-size:24px; font-family:Calibri">Your Portal Id(<?php echo $result['portal_id'] ?>)</div>
			<!--<div class="col-sm-3">&nbsp;</div>-->
			</div>
			<div class="row">
			<div class="col-sm-3">&nbsp;</div>
			<div class="col-sm-3"> &nbsp;</div>
			<div class="col-sm-3">&nbsp;</div>
			<div class="col-sm-3">&nbsp;</div>
			</div>
			<div class="row">
			<div class="col-md-4">&nbsp</div>
				<div class="col-md-4">
				<div class="login button"> 
                                   <button type="button" class="btn btn-success">Profile Page</button>
								</div>
				</div>
				
				<div class="col-md-4">
				<div class="login button"> 
                                    <button type="button" class="btn btn-success">Leave Page</button>
								</div>
				</div>
			</div>
		
			 <div class="contain">
	<section id="content">
      <div class="bg-pds"><img src="<?php echo $this->config->item('base_url');?>assets/front/images/pds.png"></div>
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
		
			<h1> Employee Attendance</h1>
			<h1 id="logerror"></h1>
			
			
			 <div class="login button"> 
                                    <input type="button" value="<?php echo $buttonvalue; ?>" id="arrival"/> 
								</div>
		</form><!-- form -->
		
	</section><!-- content -->
</div>		
            </div>
        </div>
    </header>
	<div class="clearfix"></div>
	 
	
	
	 
	  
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
	  
	   

    