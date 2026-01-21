 
<link href="<?php echo $this->config->item('base_url');?>assets/front/css/jquery-ui.css" rel="stylesheet">


<script src="<?php echo $this->config->item('base_url');?>assets/front/js/jquery-ui.js"></script>
<style>
.asteriskField{
   
    color : #dd0000;
   
}
</style>

<?php
$result = $this->session->userdata('user_logged_in');
?>

<div class="right">
<button type="button" class="btn btn-info btn-lg" onclick="pageleave();">Back</button>
</div>
<div class="container">
 
  <button type="button" class="btn btn-info btn-lg" data-toggle="modal" data-target="#myModal">View Leave Policy</button>

  <!-- Modal -->
  <div class="modal fade" id="myModal" role="dialog">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h4 class="modal-title">Leave Policy</h4>
        </div>
        <div class="modal-body">
          <?php
		  $leavepolicy=userleavepolicy();
		  echo $leavepolicy; 
		  ?>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
        </div>
      </div>
    </div>
  </div>
</div>
<div class="contain">
	<section >
	<h3><?php  echo leaveEmployeename( $result['employee_ID']); ?> Your Balance Leave is  <?php  echo leaveBlance( $result['employee_ID']); ?></h3>
      <div class="row">
            <!-- left column -->
            <!-- right column -->
            <div class="col-md-12">
              <!-- general form elements disabled -->
              <div class="box box-warning">
			  
                <div class="box-body">
                    
              <div class="error_wrapper"></div>      
                  <form role="form" action="<?php echo base_url('Leave/fleaveCreate');?>" method="post" name="leaveformchar" id="leaveformchar" enctype="multipart/form-data" onsubmit=" return checkleavebal();" >
				  <input type="hidden" name="portal_id" value="<?php if(!empty($result['portal_id'])) echo htmlspecialchars($result['portal_id']) ?>">
				  <input type="hidden" name="employee_ID" id="employee_ID" value="<?php if(!empty($result['employee_ID'])) echo htmlspecialchars($result['employee_ID']) ?>">
				  <input type="hidden" name="project_id" id="project_id" value="<?php if(!empty($result['project_id'])) echo htmlspecialchars($result['project_id']) ?>">
				  <input type="hidden" name="manager_id" id="manager_id" value="<?php if(!empty($result['manager_id'])) echo htmlspecialchars($result['manager_id']) ?>">
				  <input type="hidden" name="project" id="project" value="<?php if (!empty($result['project'])) echo htmlspecialchars($result['project']); ?>">
				  <input type="hidden" name="project_head" id="project_head" value="<?php if (!empty($result['project_head'])) echo htmlspecialchars($result['project_head']); ?>">
				  <input type="hidden" name="name" id="name" value="<?php if (!empty($result['name'])) echo htmlspecialchars($result['name']); ?>">
				  <input type="hidden" name="balance_leave" id="balance_leave" value="<?php echo leaveBlance( $result['employee_ID']); ?>">
				  <input type="hidden" name="special_leave" id="special_leave" value="<?php echo getspecialleaveapprovestatus($result['employee_ID']); ?>">
                    <!-- text input -->
                   
	               
				
					<div class="col-md-12 "> <h2>
					<p class="two">Apply For Leave
					<div class="clearfix">&nbsp;</div></p>
					</h2>
					</div>
				
				   
                    <div class="col-md-6">
                      <label> Leave Type</label>
                     
                      <textarea name="" class="form-control" readonly>Paid Leave</textarea>
                    </div>
					
					<div class="col-md-6">
                      <label> Description<span class="asteriskField">
				     *
				   </span></label>
                     <textarea name="leave_des" class="form-control" required></textarea>
                     
                    </div>
					
					<div class="col-md-6">
                      <label>From Date<span class="asteriskField">
				        *
				   </span></label>
                     
                      <input type="text" class="form-control datepicker" name="From_Date" id="From_Date" placeholder="From Date"  value=""   required/>
                    </div>
					
					<div class="col-md-6">
                      <label> To Date<span class="asteriskField">
				     *
				   </span></label>
                     
                      <input type="text" class="form-control datepicker" name="To_Date" id="To_Date" placeholder="To Date" data-date-format="mm-dd-yyyy" value=""  required  />
                    </div>
					
					<div class="col-md-6">
                      <label> No of Days<span class="asteriskField">
				        *
				   </span></label>
                     
                      <input type="text" class="form-control" name="num_working_day" id="num_working_day" value=""  required>
                    </div>
					
	
	
	<div class="col-md-6">
      <label class="control-label"><span class="asteriskField">
       
       </span> &nbsp;</label>
     
	  
    </div>
                    
                   <div class="col-md-12">&nbsp</div>
	
	
	<div class="col-md-6">

							<input type="hidden" name="action" value="Empadd"	/>	
                            <input type="hidden" name="id" value="" />
									<div class="clearfix form-actions">
										<div class="col-md-offset-3 col-md-9">
											<button class="btn btn-info productsubmit" type="submit" name="submit" >
												<i class="ace-icon fa fa-check bigger-110 "></i>
												Submit
											</button>

											&nbsp; &nbsp; &nbsp;
											
												
										</div>
									</div>
									</div>
                  </form>
                </div><!-- /.box-body -->
              </div><!-- /.box -->
			  
            </div><!--/.col (right) -->
          </div>   <!-- /.row -->
	</section><!-- content -->
</div>

<div class="contain">
	<section>
	<div class="col-md-12"><h2><p class="two"> View Leave Status </p></h2></div>
	<table class="table table-bordered">
    <thead>
        <tr>
          <td>Apply Leave</td>
          <td>From Date</td>
          <td>To Date</td>
		  <td>Status</td>
          <td>No of days Approved</td>
        </tr>
    </thead>
    <tbody>
	<?php
	  $leavesal=emptotalleavesal($result['employee_ID']);
	  
	  if(!empty($leavesal))
	  {	  
	  foreach($leavesal as $leave)
	  {
	  ?>
       <tr>
        <td><?php echo $leave->apply_date  ;?></td>
        <td><?php echo getreginedatef($leave->From_Date) ;?></td>
		<td><?php echo getreginedatef($leave->To_Date) ;?></td>
        <td> 
		<?php
         if($leave->approved_status==3){
			 
			 echo "Rejected";
		 }	

         if($leave->approved_status==1){
			 
			 echo "Approved";
		 }

         if($leave->approved_status==0){
			 
			 echo "Pending";
		 }				 
		
		?>
		</td>
		<td><?php echo $leave->num_approved_day  ;?></td>
      </tr>
      <?php
	  }
	  }
	  ?>
      
    </tbody>
  </table>
	</section>
	</div>
	<div class="clearfix"></div>
	 <p>&nbsp;</p> test
		<div class="clearfix"></div>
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
  jQuery( function($) {
   // $( ".datepicker" ).datepicker();
	
	$("#From_Date").datepicker({

	        numberOfMonths: 1,

	        onSelect: function(selected) {

	          $("#To_Date").datepicker("option","minDate", selected)

	        }

	    });

	    $("#To_Date").datepicker({
          
	        numberOfMonths: 1,

	        onSelect: function(selected) {

	           $("#From_Date").datepicker("option","maxDate", selected)

	        }
           
	    }); 
		 
  } );
  
  function calcDiff() {
            var d1 = $('#From_Date').datepicker('getDate');
            var d2 = $('#To_Date').datepicker('getDate');
            var diff = 0;
            if (d1 && d2) {
                  diff = Math.floor((d2.getTime() - d1.getTime()) / 86400000); // ms per day
            }
            //$('#calculated').val(diff);
			alert(diff);
      }
  </script>
  <script>
  setInterval(alertFunc, 1000);
  function alertFunc(){
	  
	  var firstDate=$("#From_Date").val();
      var secondDate=$("#To_Date").val();
	  if(firstDate!="" && secondDate!=""){
      var startDay = new Date(firstDate);
                  var endDay = new Date(secondDate);
                  var millisecondsPerDay = 1000 * 60 * 60 * 24;

                  var millisBetween = endDay.getTime()- startDay.getTime();
                  var days = millisBetween / millisecondsPerDay;
                  var totaldays=Math.floor(days)+1;
                  // Round down.
                 $("#num_working_day").val(totaldays);
				 
				 //var balance_leave=$("#balance_leave").val();

               // var resd=parseInt(balance_leave)-parseInt(totaldays);
                  //alert(resd);				
	  }				 
  }
</script>
  
  <script>
  function checkleavebal(){
	  
	            var totalworkingdays=$("#num_working_day").val();
				 
				 var balance_leave=$("#balance_leave").val();

                var resd=parseInt(balance_leave)-parseInt(totalworkingdays);
				var special_leave=$("#special_leave").val();
	           if(resd<0 && special_leave==0){
				   
				   alert("Please your leave balance is not sufficient Please contact your project manager");
				   return false;
			   }
			   else if(resd<0 && special_leave==1){
				   
				   $("#leaveformchar").submit();
			   }
			   else{
				   
				 $("#leaveformchar").submit();  
			   }
	  
	  
  }
/*function showDays(firstDate,secondDate){
                
            var firstDate=$("#From_Date").val();
            var secondDate=$("#To_Date").val();	

             if(firstDate==""){
				 
				alert("PLease Enter your From Date ") 
			 }			

                  var startDay = new Date(firstDate);
                  var endDay = new Date(secondDate);
                  var millisecondsPerDay = 1000 * 60 * 60 * 24;

                  var millisBetween = endDay.getTime()- startDay.getTime();
                  var days = millisBetween / millisecondsPerDay;
                  var totaldays=Math.floor(days);
                  // Round down.
                 $("#num_working_day").val(totaldays);
				  

              }*/
			  </script>
			  <script>
			  function pageleave(){
				  window.location.href='<?php $this->config->item('base_url')?>employee_attendance';
			  }
			  </script>