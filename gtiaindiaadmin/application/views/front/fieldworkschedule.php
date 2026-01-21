 
<link href="<?php echo $this->config->item('base_url');?>assets/front/css/jquery-ui.css" rel="stylesheet">


<script src="<?php echo $this->config->item('base_url');?>assets/front/js/jquery-ui.js"></script>
<style>
.asteriskField{
   
    color : #dd0000;
   
}
</style>

<?php
$result = $this->session->userdata('user_logged_in');
pr($result);
?>

<div class="container">
 
 <div class="right pading5">
<button type="button" class="btn btn-info btn-lg" onclick="balam()";>Back</button>
</div> 

  <!-- Modal -->
  <div class="modal fade" id="myModal" role="dialog">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h4 class="modal-title">Field Work</h4>
        </div>
        <div class="modal-body">
		<!---  ###################### ADD FIELD WORK ###############---->
		
		<form role="form" action="<?php echo base_url('Workschedulefront/empworkschedulecreate');?>" method="post" name="char" enctype="multipart/form-data" >
				  <input type="hidden" name="portal_id" value="<?php if(!empty($result['portal_id'])) echo htmlspecialchars($result['portal_id']) ?>">
				  <input type="hidden" name="employee_ID" id="employee_ID" value="<?php if(!empty($result['employee_ID'])) echo htmlspecialchars($result['employee_ID']) ?>">
				  <input type="hidden" name="project_id" id="project_id" value="<?php if(!empty($result['project_id'])) echo htmlspecialchars($result['project_id']) ?>">
				  <input type="hidden" name="manager_id" id="manager_id" value="<?php if(!empty($result['manager_id'])) echo htmlspecialchars($result['manager_id']) ?>">
				  <input type="hidden" name="project" id="project" value="<?php if (!empty($result['project'])) echo htmlspecialchars($result['project']); ?>">
					<input type="hidden" name="project_head" id="project_head" value="<?php if (!empty($result['project_head'])) echo htmlspecialchars($result['project_head']); ?>">
					<input type="hidden" name="name" id="name" value="<?php if (!empty($result['name'])) echo htmlspecialchars($result['name']); ?>">
					<input type="hidden" name="workschedule_ID" id="workschedule_ID" value="">
				  
                    <!-- text input -->
                   <div class="col-md-12">&nbsp;</div>
	               <div class="row">
					<div class="col-md-6">
                     <label> Engineer Name<span class="asteriskField">
				        *
				   </span></label>
                     
                      <input type="text" class="form-control" name="employee_name" id="employee_name" value="<?php if (!empty($result['name'])) echo htmlspecialchars($result['name']); ?>"  required>
                    </div>
															
					<div class="col-md-6">
                     <label>Schedule Date<span class="asteriskField">
				        *
				   </span></label>
                     
                      <input type="text" class="form-control datepicker" name="From_Date" id="From_Date" placeholder="From Date"  value=""   required/>
                    </div>
	               </div>
				   <div class="col-md-12">&nbsp;</div>
				   <div class="row">
					<div class="col-md-6">
                     <label> Customer Name<span class="asteriskField">
				        *
				   </span></label>
                     
                      <input type="text" class="form-control" name="customer_name" id="customer_name" value="<?php if (!empty($result['name'])) echo htmlspecialchars($result['name']); ?>"  required>
                    </div>
															
					<div class="col-md-6">
                     <label>Location<span class="asteriskField">
				        *
				   </span></label>
                     
                      <p><textarea name="location" id="location" rows="8" cols="12" style="width: 401px; height: 78px;"></textarea></p>
                    </div>
	               </div>
	 
                   <div class="col-md-12">&nbsp;</div>
				   <div class="row">
				   <div class="col-md-6">
                      <label> Status Of Call<span class="asteriskField">
				        *
				   </span></label>
                     
                      <select class="browser-default custom-select" id="callstatus" name="callstatus" onchange="changecallstatus(this.value);">
                      <option value="">Please select call status</option>
                      <option value="Pending">Pending</option>
                      <option value="Started">Started</option>
                      <option value="reached at customer site">reached at customer site</option>
					  <option value="closed">closed</option>
</select>
                    </div>
					
					<div class="col-md-6">
                      <label> Nature Of Call<span class="asteriskField">
				        *
				   </span></label>
                     
                      <select class="browser-default custom-select" name="nature_of_call" id="nature_of_call">
                      <option value="">Please select nature of call</option>
                      <option value="Maintenance">Maintenance</option>
                      <option value="Installation">Installation</option>
                      
                     </select>
                    </div>
					</div>
	<div class="col-md-12">&nbsp;</div>
	<div class="row" id="Maintenancebalam">
	<div class="col-md-6">
                      <label> Maintenance Type<span class="asteriskField">
				        *
				   </span></label>
                     
                      <select class="browser-default custom-select" name="maintenancetype" id="maintenancetype" onchange="checkmaintenancetype(this.value);">
                      <option value="">Please select Maintenance Type</option>
                      <option value="Call closed with hw replacement">Call closed with hw replacement</option>
                      <option value="Call closed with out  hw replacement">Call closed with out  hw replacement</option>
                      
                     </select>
                    </div>
					<div class="col-md-6">
                      <label> Call Problem Type<span class="asteriskField">
				        *
				   </span></label>
                     
                      <select class="browser-default custom-select" name="callproblemtype" id="callproblemtype" onchange="checkcallproblemtype(this.value);">
                      <option value="">Please select Call Problem</option>
                      <option value="A">A</option>
                      <option value="B">B</option>
                      
                     </select>
                    </div>
					</div>
					<div id="balammaintenancepart" style="display:none">
					<div class="col-md-12">&nbsp;</div>
					<div class="row">
					<div class="col-md-6">
					<label>Make & Model</label>
                      <!--<input type="text" class="form-control" name="make_model" id="make_model" value="<?php //echo (!empty($sinspare->make_model)) ? $sinspare->make_model : ''?>">---->
					  
					    <select class="form-control" name="modelid" id="modelid" onchange="getproduct(this.value);">
						<option value="">Please Select Model</option>
						<?php
                      if(!empty($allmodel))
                      {
                       foreach($allmodel as $row)
                       {
						?>   
						<option value="<?php echo $row->model_id ?>" <?php  if(!empty($sinspare)) { if ($row->model_id==$sinspare->modelid){ echo "selected"  ; }}  ?>><?php echo $row->model_name  ?></option>
						<?php
					   }
					   
					  }
					   ?>
						
                       </select>
					
					</div>
					
					<div class="col-md-6">
					
					<label>Product Name</label>
                     
					   <div id="balamproductid">
                       <!-----<input type="text" class="form-control" name="project_name" id="project_name" value="<?php //if (!empty($sinproject)) echo $sinproject->project_name; ?>" placeholder="Name" required>--->
					   <select class="form-control" name="productid" id="productid" onchange="getpartno(this.value)">
						<option value="">Please Select Product</option>
						<?php
                      if(!empty($allproduct))
                      {
                       foreach($allproduct as $row)
                       {
						?>   
						<option value="<?php echo $row->product_id ?>" <?php if(!empty($sinspare)) {if ($row->product_id==$sinspare->productid  ) { echo "selected"  ;}}   ?>><?php echo $row->product_name  ?></option>
						<?php
					   }
					   
					  }
					   ?>
						
                       </select>
					   </div>
					
					</div>
					</div>
					<div class="row">
					<div class="col-md-6">
					
					<label>Part No</label>
					<div id="balampartno">
					<select class="form-control" name="partno" id="partno" onchange="getserialno(this.value);">
					
					</select>
					</div>
					</div>
					
					
					<div class="col-md-6">
					
					<label>Serial Number</label>
					<div id="balamserialno">
					<select class="form-control" name="sn_number" id="sn_number">
					<option value="">Please select serial number</option>
					</select>
					</div>
					</div>
					</div>
					
					<div class="col-md-12">&nbsp;</div>
					<div class="row">
					<div class="col-md-3">
					<label>Assinged Quantity</label>
					<input type="text" name="assinged_quantity" id="assinged_quantity" value="">
					</div>
					<div class="col-md-3">
					<label>Used Quantity</label>
					<input type="text" name="used_quantity" id="used_quantity" value="">
					</div>
					<div class="col-md-3">
					<br/>
					<button type="button" class="btn btn-primary" onclick="updateemployeespares();">Add</button>
					</div>
					</div>
					</div>
					<div class="col-md-12">&nbsp;</div>
					<div class="row">
					<div class="col-md-6">
                   <label> Work Assingned<span class="asteriskField">
				        *
				   </span></label>
                     
                      <p><textarea name="work_assing" id="work_assing" rows="8" cols="12" style="width: 401px; height: 78px;"></textarea></p>
	  
                    </div>
	
	<div class="col-md-6">
                      <label> Work Finish<span class="asteriskField">*</span></label>
					  
					  <select class="browser-default custom-select" name="work_finish" id="work_finish" onchange="checkworkfinishstatus(this.value);">
                      <option value="">Please select work finish status</option>
                      <option value="Pending">Pending</option>
                      <option value="Done">Done</option>
                      
                     </select>
				     </div>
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
											
										</div>
									</div>
									</div>
                  </form>
<!------------################## END FIELD WORK #######################----->
          
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
        </div>
      </div>
    </div>
  </div>
</div>


<div class="contain">
	<section>
	<div class="col-md-12"><h2><p class="two"> View Work schedule List </p></h2></div>
	<table class="table table-bordered">
    <thead>
        <tr>
        <th>Schedule Date</th>
        <th>Work Assing</th>
        <th>Work Status</th>
		<th>View</th>
        </tr>
    </thead>
    <tbody>
	<?php
	  
	  $workscheduledetails=monthlyworkschedule($result['employee_ID'],$result['project_id'],$result['manager_id']);
	  
	  if(!empty($workscheduledetails))
	  {	  
	  foreach($workscheduledetails as $workschedule)
	  {
	  ?>
       <tr>
        <td><?php echo getreginedatef($workschedule->schedule_date) ;?></td>
        
		<td><?php echo $workschedule->work_assing ;?></td>
        <td>
		<?php
		
		         echo $workschedule->workschedule_status;
				
          ?>				
		</td>
		<td>
		                  
		<button type="button" class="btn btn-info btn-lg" data-toggle="modal" data-target="#myModal" onclick="viewworkdetails('<?php echo $workschedule->workschedule_ID ;?>','<?php echo $workschedule->schedule_date ?>')">Work Details</button>
		                
		</td>
      </tr>
      <?php
	  }
	  }
	  ?>
      
    </tbody>
  </table>
	</section>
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
			
			function checkmaintenancetype(val){
				
				  var maintenancetype=val;
				  var workschedule_ID=$("#workschedule_ID").val();
				
				if(val=="Call closed with hw replacement"){
					
					
					$("#balammaintenancepart").css('display','block');
				}
				else{
					
				  $("#balammaintenancepart").css('display','none');	
				}
				
				$.ajax({
				  url: '<?php echo base_url().'Workschedulefront/addmaintenancetype' ?>',
				  type: 'POST',
				  data: { action: 'visa_arrival',workschedule_ID:workschedule_ID,maintenancetype:maintenancetype},
				  dataType: "html",
				  success: function(data) {
					  
					//alert(data);
				  },
				  error: function(e) {
					//called when there is an error
					alert(e.message);
				  }
				});
				
				
			}
			
			</script>
	

	         <script>
	           function balam(){
				  
				window.location.href='<?php echo $this->config->item('base_url')?>employee_attendance';
			  }
			  </script>
			  
  
  
  
			  <script>
			  function viewworkdetails(ID,schedule_date){
				
				  
				  //alert(schedule_date);
				  
				  
    $.post('<?php echo base_url().'Workschedulefront/getempworkschedule' ?>',
            {
          ID : ID,
		  schedule_date:schedule_date
        
            },function(data,status)
            {
               //alert(data);
                if(data){
					
				var arr=data.split('|');

                  var dam=arr[3].split('-');
                  var datr=dam[1]+'/'+dam[2]+'/'+dam[0];

                  alert(arr[5]);				  
                    
                $("#workschedule_ID").val(arr[0]); 
                $("#work_assing").val(arr[4]);
                $("#From_Date").val(datr);
                $("#customer_name").val(arr[1]);
                $("#location").val(arr[2]);
                $("#nature_of_call").val(arr[5]);
				if(arr[5]=='Maintenance'){
                $("#Maintenancebalam").css('display','block');
                }
                else{
				$("#Maintenancebalam").css('display','none');	
					
				}
                $("#callstatus").val(arr[6]);   				
    
                 }
                    else
                    {
                    alert('No project found for this Manager');    
                    }
                });

			  }
			  </script>
			  
			  <script>
			  function getproduct(val){
				  
				  var assigned_modelid =val;
				  var employee_ID=$("#employee_ID").val();
				  
				  
				
                 $.ajax({
				  url: '<?php echo base_url().'Workschedulefront/getproduct' ?>',
				  type: 'POST',
				  data: { action: 'visa_arrival',assigned_modelid:assigned_modelid,employee_ID:employee_ID},
				  dataType: "html",
				  success: function(data) {
					  //alert(data);
					  $("#balamproductid").html(data);
					//called when successful
					//$('#ajaxphp-results').html(data);
					//$("#stock").val(data);
					//alert(data);
				  },
				  error: function(e) {
					//called when there is an error
					alert(e.message);
				  }
				});				
				  
			  }
			  </script>
			  <script>
			  function getpartno(val){
				  
				  var assigned_modelid =$("#modelid").val();
				  var employee_ID=$("#employee_ID").val();
                  var assinged_productid=val;

                  $.ajax({
				  url: '<?php echo base_url().'Workschedulefront/getpartno' ?>',
				  type: 'POST',
				  data: { action: 'visa_arrival',assigned_modelid:assigned_modelid,employee_ID:employee_ID,assinged_productid:assinged_productid},
				  dataType: "html",
				  success: function(data) {
					  
					$("#balampartno").html(data);
				  },
				  error: function(e) {
					//called when there is an error
					alert(e.message);
				  }
				});				  
			  }
			  </script>
			  <script>
			  function getserialno(val){
				  
				  var assigned_modelid =$("#modelid").val();
				  var employee_ID=$("#employee_ID").val();
                  var assinged_productid=$("#productid").val();
				  var assinged_partno=val;
				  
				  $.ajax({
				  url: '<?php echo base_url().'Workschedulefront/getserialno' ?>',
				  type: 'POST',
				  data: { action: 'visa_arrival',assigned_modelid:assigned_modelid,employee_ID:employee_ID,assinged_productid:assinged_productid,assinged_partno:assinged_partno},
				  dataType: "html",
				  success: function(data) {
					  
					  if(data!=""){
					   $.ajax({
				  url: '<?php echo base_url().'Workschedulefront/getdistributequantity' ?>',
				  type: 'POST',
				  data: { action: 'visa_arrival',assigned_modelid:assigned_modelid,employee_ID:employee_ID,assinged_productid:assinged_productid,assinged_partno:assinged_partno},
				  dataType: "html",
				  success: function(data) {
					  
					  //alert(data);
					  
					  if(data!=""){
							  
							  var vald=data.split("_");
						  
						 $("#assinged_quantity").val(vald[0]);
						 $("#used_quantity").val(vald[1]);
						  }
					  
					
				  },
				  error: function(e) {
					//called when there is an error
					alert(e.message);
				  }
				});	
				
					  }
					$("#balamserialno").html(data);
				  },
				  error: function(e) {
					//called when there is an error
					alert(e.message);
				  }
				});
				  
				  
			  }
			  </script>
			  
			  <script>
			  function updateemployeespares(){
				  
				  var assigned_modelid =$("#modelid").val();
				  var employee_ID=$("#employee_ID").val();
                  var assinged_productid=$("#productid").val();
				  var assinged_partno=$("#partno").val(); 
                  var assinged_quantity=$("#assinged_quantity").val();
				  var assigned_sn_number=$("#sn_number").val();
				  
				  if(assigned_modelid!="" && employee_ID!="" && assinged_productid!="" && assinged_partno!="" && assinged_quantity!="" && assigned_sn_number!="")
				  {
					  
					  $.ajax({
					  url: '<?php echo base_url().'Workschedulefront/getusedquantity' ?>',
					  type: 'POST',
					  data: { action: 'visa_arrival',assigned_modelid:assigned_modelid,employee_ID:employee_ID,assinged_productid:assinged_productid,assinged_partno:assinged_partno,assinged_quantity:assinged_quantity,assigned_sn_number:assigned_sn_number},
					  dataType: "html",
					  success: function(data) {
						  
						  //alert(data);
						  
						  if(data!=""){
							  
							  var vald=data.split("_");
						  
						 $("#assinged_quantity").val(vald[0]);
						 $("#used_quantity").val(vald[1]);
						  getserialno(assinged_partno);
						  }
					  },
					  error: function(e) {
						//called when there is an error
						alert(e.message);
					  }
					  });	
                
				  }
                   else{
					   
					   alert("Please select make&model,product,partno,serial no,check quantity");
				   }				  
				  
			  }
			  </script>
			  
			  <script>
			  function changecallstatus(val){
				  var callstatus=val;
				  var workschedule_ID=$("#workschedule_ID").val();
				$.ajax({
				  url: '<?php echo base_url().'Workschedulefront/addcallstatus' ?>',
				  type: 'POST',
				  data: { action: 'visa_arrival',workschedule_ID:workschedule_ID,callstatus:callstatus},
				  dataType: "html",
				  success: function(data) {
					  
					//alert(data);
				  },
				  error: function(e) {
					//called when there is an error
					alert(e.message);
				  }
				}); 
				  
			  }
			  </script>
			  <script>
			  function checkworkfinishstatus(val){
				  
				  var work_finish=val;
				  var workschedule_ID=$("#workschedule_ID").val();
				$.ajax({
				  url: '<?php echo base_url().'Workschedulefront/addworkfinish' ?>',
				  type: 'POST',
				  data: { action: 'visa_arrival',workschedule_ID:workschedule_ID,work_finish:work_finish},
				  dataType: "html",
				  success: function(data) {
					  
					//alert(data);
				  },
				  error: function(e) {
					//called when there is an error
					alert(e.message);
				  }
				}); 
				  
				  
			  }
			  </script>
			  <script>
			  function checkcallproblemtype(val){
				  
				  var callproblemtype=val;
				  var workschedule_ID=$("#workschedule_ID").val();
				$.ajax({
				  url: '<?php echo base_url().'Workschedulefront/addcallproblemtype' ?>',
				  type: 'POST',
				  data: { action: 'visa_arrival',workschedule_ID:workschedule_ID,callproblemtype:callproblemtype},
				  dataType: "html",
				  success: function(data) {
					  
					//alert(data);
				  },
				  error: function(e) {
					//called when there is an error
					alert(e.message);
				  }
				}); 
			  }
			  
			  </script>
			 