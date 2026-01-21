 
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

<div class="right pading5">
<button type="button" class="btn btn-info btn-lg" onclick="pageleave();">Back</button>
</div>
<br/><br/>
<div class="contain">
	<section >
      <div class="row">
            <!-- left column -->
            <!-- right column -->
            <div class="col-md-12">
              <!-- general form elements disabled -->
              <div class="box box-warning">
			  
                <div class="box-body">
                    
              <div class="error_wrapper"></div>      
                  <form role="form" action="<?php echo base_url('Payslip/payslipcreate');?>" method="post" name="char" enctype="multipart/form-data" >
				  <input type="hidden" name="payslipempID" value="<?php if(!empty($result['employee_ID'])) echo htmlspecialchars($result['employee_ID']) ?>">
				  <input type="hidden" name="portal_id" id="portal_id" value="<?php if(!empty($result['employee_ID'])) echo htmlspecialchars($result['employee_ID']) ?>">
				  <input type="hidden" name="projectid" id="projectid" value="<?php if(!empty($result['project_id'])) echo htmlspecialchars($result['project_id']) ?>">
				  <input type="hidden" name="manager_id" id="manager_id" value="<?php if(!empty($result['manager_id'])) echo htmlspecialchars($result['manager_id']) ?>">
				  <input type="hidden" name="payslipmonthname" id="payslipmonthname" value="">
					<input type="hidden" name="project_head" id="project_head" value="<?php if (!empty($result['project_head'])) echo htmlspecialchars($result['project_head']); ?>">
					<input type="hidden" name="name" id="name" value="<?php if (!empty($result['name'])) echo htmlspecialchars($result['name']); ?>">
				  
                    <!-- text input -->
                   <div class="col-md-12">&nbsp;</div>
	               
				   <div class="col-md-12">
                     <br/><br/>
                    </div>
					<div class="col-md-12"><h2><p class="two"> Payslip Section</p></h2></div>
				
				   <div class="col-md-12">
                     <br/><br/>
                    </div>
                    
					
					
					
					<div class="col-md-6">
                      <label>Year<span class="asteriskField">
				        *
				   </span></label>
                     
                      <select name="payslipyear" id="payslipyear" class=" form-control" required >
						<option value="">Please Select Year</option>
						<option value="2017">2017</option>
						<option value="2018">2018</option>
						<option value="2019">2019</option>
						<option value="2020">2020</option>
						<option value="2021">2021</option>
		
		                 </select>
                    </div>
					
					<div class="col-md-6">
                      <label> Month<span class="asteriskField">
				     *
				   </span></label>
                     
        <select name="payslipmonth" id="payslipmonth" class=" form-control" required >
		<option value="">Please Select Month</option>
		<option value="01">January</option>
		<option value="02">February</option>
		<option value="03">March</option>
		<option value="04">April</option>
		<option value="05">May</option>
		<option value="06">June</option>
		<option value="07">July</option>
		<option value="08">August</option>
		<option value="09">September</option>
		<option value="10">October</option>
		<option value="11">November</option>
		<option value="12">December</option>
		
		</select>
                    </div>
					
					
					
	
	
	
                    
                   <div class="col-md-12">&nbsp;</div>
	
	
	<div class="col-md-6">

							<input type="hidden" name="action" value="Empadd"	/>	
                            <input type="hidden" name="id" value="" />
									<div class="clearfix form-actions">
										<div class="col-md-offset-3 col-md-9">
											<button class="btn btn-info productsubmit" type="submit" name="submit">
												<i class="ace-icon fa fa-check bigger-110 "></i>
												Submit
											</button>

											&nbsp; &nbsp; &nbsp;
											<button class="btn" type="reset" name="reset" onclick="pageleave()";>
												<i class="ace-icon fa fa-undo bigger-110"></i>
												<a href="<?php echo $this->config->item('base_url')?>employee_attendance">Back</a>
											</button>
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
	  }				 
  }
</script>
  
  <script>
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
		$(function(){
		$("select#payslipmonth").change(function(){
	
		var payslipmonthname=$('#payslipmonth').find('option:selected').html();
		$("#payslipmonthname").val(payslipmonthname);
		
		})
        })		
		</script>
		<script>
			  function pageleave(){
				  window.location.href='<?php echo $this->config->item('base_url')?>employee_attendance';
			  }
			  </script>