 
				<div class="main-content">
				<div class="page-content">
				<div class="page-header">
					
	<!------- These js and css for Calender Start ------------------>
	<link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>assets/admin/css/bootstrap-datepicker.css">
	<link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>assets/admin/css/datepicker.css">
	 <script type = 'text/javascript' src = "<?php echo base_url();  ?>assets/admin/js/bootstrap.min.js"></script> 
        
	<script type = 'text/javascript' src = "<?php echo base_url(); ?>assets/admin/js/jquery.js"></script> 
         
	<script type = 'text/javascript' src = "<?php echo base_url(); ?>assets/admin/js/bootstrap-datepicker.js"></script> 
      
     <!------- These js and css for Calender End ------------------>	  
							<h1>
								Manage Employee Section
								<small>
									<i class="ace-icon fa fa-angle-double-right"></i>
									Add Employee
								</small>
							</h1>
						</div>
						<div class="step-pane" data-step="2">
														<div>
														     
															<div class="alert alert-success">
																<button type="button" class="close" data-dismiss="alert">
																	<i class="ace-icon fa fa-times"></i>
																</button>

																<strong>
																	<i class="ace-icon fa fa-check"></i>
																	Well done!
																</strong>

																	You have successfully added a  Employee.
																<br />
															</div>
															 
															

															<div class="alert alert-danger editerror">
																
																
															</div>
															

															
														</div>
													</div>
														
														     
															
													
<div class="row">
<form class="form-horizontal" data-toggle="validator" role="form" id="productAddform" method="post" action="<?php echo base_url('employee/admin/employeeentry');?>/<?php echo!empty($employeelist->employee_ID) ? urlencode(base64_encode($employeelist->employee_ID)) : ''; ?>" enctype="multipart/form-data" >
   <div class="col-md-12">&nbsp</div>
	<div class="col-md-12"><p class="two">Employee  Details Section</p></div>
    <div class="col-md-6">
      <label class="control-label"><span class="asteriskField">
        *
       </span>Name</label>
     
	  <input type="text"  name="name" id="name" placeholder=" Name" class="form-control" 
	  value="<?php echo (!empty($employeelist->name)) ? $employeelist->name : ''?>"  required/>
    </div>
    
    <div class="col-md-6">
      <label class="control-label">Father Name</label>
     
       <input type="text"  name="fname" id="fname" placeholder=" Father Name" class="form-control" 
	  value="<?php echo (!empty($employeelist->fname)) ? $employeelist->fname : ''?>"  required />
    </div>
	
	
	<div class="col-md-6">
      <label class="control-label"><span class="asteriskField">
        *
       </span>Gender</label>
     
	  <input type="radio"  name="gender" id="gender" placeholder=" Gender" 
	  value="Male" <?php if(!empty($employeelist->gender)=='Male'){ echo "checked";} ?> required />  Male
	  <input type="radio"  name="gender" id="gender" placeholder=" Gender"  
	  value="Female" <?php if(!empty($employeelist->gender)=='Female'){ echo "checked";} ?>  required />  Female
	  
    </div>
    
    <div class="col-md-6">
      <label class="control-label">Marital Status</label>
       <select class="form-control" name="marital_status" id="marital_status">
	       <option value="Married" <?php if(!empty($employeelist->marital_status)=='Married'){ echo "selected";} ?>>Married</option>
		   <option value="UnMarried" <?php if(!empty($employeelist->marital_status)=='UnMarried'){ echo "selected";} ?>>UnMarried</option>
       </select>
    </div>
	
	
	
	
	<div class="col-md-6">
      <label class="control-label"><span class="asteriskField">
        *
       </span>	Present Address</label>  <span style="float:right"> <input type="checkbox" name="samedata" id="samedata" value="same">Same           </span>
     
	  <textarea name="address1" id="address1" class="form-control" placeholder=" Present Address" required><?php echo (!empty($employeelist->address1)) ? $employeelist->address1 : ''?></textarea>
    </div>
    
    <div class="col-md-6">
      <label class="control-label"><span class="asteriskField">
       
       </span>	Permanent Address</label>
     
	  <textarea name="address2" id="address2" class="form-control" placeholder=" Permanent Address"><?php echo (!empty($employeelist->address1)) ? $employeelist->address2 : ''?></textarea>
    </div>
	
	
	
	<div class="col-md-6">
      <label class="control-label"><span class="asteriskField">
       
       </span> Date of Birth</label>
     
	  <input type="text" class=" form-control" name="dob" id="dob" placeholder="Date of Birth" data-date-format="dd-mm-yyyy" 
	  value="<?php echo (!empty($employeelist->dob)) ? $employeelist->dob : ''?>"   />
    </div>
	
	<div class="col-md-6">
      <label class="control-label"><span class="asteriskField">
        *
       </span>Mobile No.</label>
     
	  <input type="text"  name="mobile" id="mobile" placeholder=" Mobile No." class="form-control" 
	  value="<?php echo (!empty($employeelist->mobile)) ? $employeelist->mobile : ''?>"  required />
    </div>
	
	
	<div class="col-md-6">
      <label class="control-label">Email Id</label>
     
       <input type="text"  name="email" id="email" placeholder="Email Id" class="form-control"
	   value="<?php echo (!empty($employeelist->email)) ? $employeelist->email : ''?>" required />
    </div>
	
	<div class="col-md-6">
      <label class="control-label"><span class="asteriskField">
       
       </span>PAN</label>
     
	  <input type="text"  name="pan" id="pan" placeholder=" PAN" class="form-control"
	  value="<?php echo (!empty($employeelist->pan)) ? $employeelist->pan : ''?>"   />
    </div>
	
	
	<div class="col-md-6">
      <label class="control-label">Aadhar No</label>
     
       <input type="text"  name="adhaar" id="adhaar" placeholder="Adhaar No" class="form-control" 
	   value="<?php echo (!empty($employeelist->adhaar)) ? $employeelist->adhaar : ''?>" />
    </div>
	<div class="col-md-6">
      <label class="control-label">&nbsp;</label>
     
       &nbsp;
    </div>
	<div class="col-md-12">&nbsp</div>
	<div class="col-md-12"><p class="two">Project Details Section</p></div>
	
	<div class="col-md-6">
      <label class="control-label"><span class="asteriskField">
       
       </span>Project Name</label>
     
	  <input type="text"  name="project" id="project" placeholder=" Project Name" class="form-control" 
	 value="<?php echo (!empty($employeelist->project)) ? $employeelist->project : ''?>"  />
    </div>
    
    <div class="col-md-6">
      <label class="control-label">Designation</label>
     
       <input type="text"  name="designation" id="designation" placeholder="Designation" class="form-control" 
	   value="<?php echo (!empty($employeelist->designation)) ? $employeelist->designation : ''?>"  />
    </div>
	<div class="col-md-6">
      <label class="control-label"><span class="asteriskField">
       
       </span> Location</label>
     
	  <input type="text"  name="location" id="location" placeholder=" Location" class="form-control" 
	 value="<?php echo (!empty($employeelist->location)) ? $employeelist->location : ''?>"  />
    </div>
    
    <div class="col-md-6">
      <label class="control-label">Project Head</label>
     
       <input type="text"  name="project_head" id="project_head" placeholder="Project Head" class="form-control" 
	   value="<?php echo (!empty($employeelist->project_head)) ? $employeelist->project_head : ''?>"  />
    </div>
	<div class="col-md-6">
      <label class="control-label"><span class="asteriskField">
       
       </span> 	Joining Date</label>
     
	  <input type="text" class=" form-control" name="join_date" id="join_date" placeholder=" Joining Date" data-date-format="dd-mm-yyyy" value=""   />
    </div>
	
	<div class="col-md-6">
      <label class="control-label"><span class="asteriskField">
       
       </span> 	Resignation Date</label>
     
	  <input type="text" class=" form-control" name="resignation_date" id="resignation_date" placeholder=" Resignation Date" data-date-format="dd-mm-yyyy" value=""   />
    </div>
	
	<div class="col-md-12">&nbsp</div>
	<div class="col-md-12"><p class="two">Bank  Details Section</p></div>
	<div class="col-md-6">
      <label class="control-label">Bank Name</label>
     
       <input type="text"  name="bankname" id="bankname" placeholder="Bank Name" class="form-control" 
	   value="<?php echo (!empty($employeelist->bankname)) ? $employeelist->bankname : ''?>" />
    </div>
	
	
	<div class="col-md-6">
      <label class="control-label"><span class="asteriskField">
       
       </span> 	Account Number</label>
     
	  <input type="text" class=" form-control" name="account_number" id="account_number" placeholder=" Account Number" 
	  value="<?php echo (!empty($employeelist->account_number)) ? $employeelist->account_number : ''?>" />
    </div>
	<div class="col-md-6">
      <label class="control-label">	IFSC Code</label>
     
       <input type="text"  name="ifsc" id="ifsc" placeholder="IFSC Code" class="form-control" 
	  value="<?php echo (!empty($employeelist->ifsc)) ? $employeelist->ifsc : ''?>" />
    </div>
	
	
	<div class="col-md-6">
      <label class="control-label"><span class="asteriskField">
       
       </span> Branch</label>
     
	  <input type="text" class="form-control" name="branch" id="branch" placeholder=" Branch" 
	  value="<?php echo (!empty($employeelist->branch)) ? $employeelist->branch : ''?>" />
    </div>
	<div class="col-md-6">
      <label class="control-label">	Esic Number</label>
     
       <input type="text"  name="esinumber" id="esinumber" placeholder="Esic Number" class="form-control" 
	   value="<?php echo (!empty($employeelist->esinumber)) ? $employeelist->esinumber : ''?>" />
    </div>
	
	<div class="col-md-6">
      <label class="control-label"><span class="asteriskField">
       
       </span> UAN</label>
     
	  <input type="text" class="form-control" name="uan" id="uan" placeholder=" UAN"  
	  value="<?php echo (!empty($employeelist->uan)) ? $employeelist->uan : ''?>"/>
    </div>
	<div class="col-md-6">
      <label class="control-label">	PF Account Number</label>
     
       <input type="text"  name="pfacc_number" id="pfacc_number" placeholder="Pfacc Number" class="form-control" 
	   value="<?php echo (!empty($employeelist->pfacc_number)) ? $employeelist->pfacc_number : ''?>" />
    </div>
	
	<div class="col-md-6">
      <label class="control-label"><span class="asteriskField">
       
       </span> Insurance Policy</label>
     
	  <input type="text" class="form-control" name="insurance_policy" id="insurance_policy" placeholder=" Insurance Policy" 
	  value="<?php echo (!empty($employeelist->insurance_policy)) ? $employeelist->insurance_policy : ''?>" />
    </div>
	<div class="col-md-6">
      <label class="control-label">	Nominee Name</label>
     
       <input type="text"  name="nominee" id="nominee" placeholder="Nominee Name" class="form-control" 
	  value="<?php echo (!empty($employeelist->nominee)) ? $employeelist->nominee : ''?>" />
    </div>
	
	
	<div class="col-md-6">
      <label class="control-label">Account Holder Name </label>
     <input type="text"  name="account_holder_name" id="account_holder_name" placeholder="Account Holder Name" class="form-control"
	value="<?php echo (!empty($employeelist->account_holder_name)) ? $employeelist->account_holder_name : ''?>" />
	 
    </div>
	<div class="col-md-12">&nbsp</div>
	<div class="col-md-12"><p class="two">Salary Details Section</p></div>
	<div class="col-md-6">
      <label class="control-label">	Basic</label>
     
       <input type="text"  name="basic" id="basic" placeholder="Basic" class="form-control" 
	  value="<?php echo (!empty($employeelist->basic)) ? $employeelist->basic : '0' ?>" />
    </div>
	
	
	<div class="col-md-6">
      <label class="control-label"><span class="asteriskField">
       
       </span> HRA</label>
     
	  <input type="text" class="form-control" name="hra" id="hra" placeholder=" HRA"  
	  value="<?php echo (!empty($employeelist->hra)) ? $employeelist->hra : '0' ?>"   />
    </div>
	<div class="col-md-6">
      <label class="control-label">	Medical Allowance</label>
     
       <input type="text"  name="medical" id="medical" placeholder="Medical" class="form-control" 
	   value="<?php echo (!empty($employeelist->medical)) ? $employeelist->medical : '0' ?>"  />
    </div>
	
	
	<div class="col-md-6">
      <label class="control-label"><span class="asteriskField">
       
       </span> Conveyance</label>
     
	  <input type="text" class="form-control" name="conveyance" id="conveyance" placeholder=" Conveyance" 
	  value="<?php echo (!empty($employeelist->conveyance)) ? $employeelist->conveyance : '0' ?>"  />
    </div>
	<div class="col-md-6">
      <label class="control-label">	Special Allowance</label>
     
       <input type="text"  name="special_allowance" id="special_allowance" placeholder="Special Allowance" class="form-control" 
	   value="<?php echo (!empty($employeelist->special_allowance)) ? $employeelist->special_allowance : '0' ?>"  />
    </div>
	
	
	<div class="col-md-6">
      <label class="control-label"><span class="asteriskField">
       
       </span> Gross Pm</label>
     
	  <input type="text" class="form-control" name="gross_pm" id="gross_pm" placeholder=" Gross Pm"  
	  value="<?php echo (!empty($employeelist->gross_pm)) ? $employeelist->gross_pm : '0' ?>"   />
    </div>
	
	
	<div class="col-md-6">
      <label class="control-label">Employment Status</label>
       <select class="form-control" name="employment_status" id="employment_status">
	       <option value="1" <?php if(!empty($employeelist->employment_status)=='1'){ echo "selected"; } ?>>Active</option>
		   <option value="0" <?php if(!empty($employeelist->employment_status)=='0'){ echo "selected"; } ?>>Inactive</option>
       </select>
    </div>
	
	
	<div class="col-md-6">
      <label class="control-label"><span class="asteriskField">
       
       </span> &nbsp;</label>
     
	  
    </div>
	
	
	<div class="col-md-12">&nbsp</div>
	
	
	<div class="col-md-6">

							<input type="hidden" name="action" value="Empadd"	/>	
               <input type="hidden" name="employee_ID" value="<?php echo (!empty($salarylist->employee_ID)); ?>" />
									<div class="clearfix form-actions">
										<div class="col-md-offset-3 col-md-9">
											<button class="btn btn-info productsubmit" type="submit" name="submit">
												<i class="ace-icon fa fa-check bigger-110 "></i>
												Submit
											</button>

											&nbsp; &nbsp; &nbsp;
											<button class="btn" type="reset" name="reset">
												<i class="ace-icon fa fa-undo bigger-110"></i>
												Reset
											</button>
										</div>
									</div>
									</div>
									</form>
	</div>
    
  
  
				</div><!-- /.page-content -->
			</div><!-- /.main-content -->
	
  <?php 
	//include("footer.php");
	?>
	<script>
	jQuery(function($) {
	var tos = $('#samedata');
     
  tos.on('click',function(){
	  
  if(tos.is(':checked')){
	  var vald=$("#address1").val();
    $("#address2").val(vald);
  }
  else{
	  
	$("#address2").val(" ");  
  }
 
})
});
</script>
	<script>
	setInterval(alertFunc, 1000);
	
	function alertFunc(){
	var basic=$("#basic").val();
	var hra=$("#hra").val();
	var medical=$("#medical").val();
	var conveyance=$("#conveyance").val();
	var special_allowance=$("#special_allowance").val();
	
	
	var total_price=parseFloat(basic)+parseFloat(hra)+parseFloat(medical)+parseFloat(conveyance)+parseFloat(special_allowance);
	
	if(total_price!=""){
		
		$("#gross_pm").val(total_price);
		
	}
	//alert(total_price);
	
	
	}
	</script>
	<script language="javascript">
		jQuery(function($) {
		$('.date-picker').datepicker({
					autoclose: true,
					todayHighlight: true
					
				})
				//show datepicker when clicking on the icon
				.next().on(ace.click_event, function(){
					$(this).prev().focus();
				});
				
				
				$('.date-picker1').datepicker({
					autoclose: true,
					todayHighlight: true
				})
				//show datepicker when clicking on the icon
				.next().on(ace.click_event, function(){
					$(this).prev().focus();
				});
				});
		</script>
		
			<style>
			p.two {
    outline-style: double;
    outline-color: green;
    outline-width: 3px;
	font-weight:bold;
}
            </style>

<script type="text/javascript">  
        $('#dob').datepicker({  
           format: 'dd-mm-yyyy'  
         });  
    </script> 
	
	<script type="text/javascript">  
        $('#join_date').datepicker({  
           format: 'dd-mm-yyyy'  
         });  
    </script> 
	
	<script type="text/javascript">  
        $('#resignation_date').datepicker({  
           format: 'dd-mm-yyyy'  
         });  
    </script>

	
		 
	
