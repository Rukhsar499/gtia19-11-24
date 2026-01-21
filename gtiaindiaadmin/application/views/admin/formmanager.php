<link rel = "stylesheet" type = "text/css" href = "<?php echo base_url(); ?>css/jquery-ui.css">
   
<section class="content-header">
          <h1>
            Project Manager
            <small>Control panel</small>
          </h1>
        </section>
        <!-- Main content -->
        <section class="content">
          <div class="row">
            <!-- left column -->
            <!-- right column -->
            <div class="col-md-12">
              <!-- general form elements disabled -->
              <div class="box box-warning">
                <div class="box-body">
                    
              <div class="error_wrapper"></div>      
                  <form role="form" action="<?php echo base_url('admin/projectmngupdate'); ?>" method="post" name="char" enctype="multipart/form-data" id="managerform">
				  <input type="hidden" name="manager_id" value="<?php echo !empty($manager->managerid) ? urlencode(base64_encode($manager->managerid)) : ''; ?>"/>
				  <input type="hidden" name="employee_ID" value="<?php echo !empty($manager->employee_ID) ? urlencode(base64_encode($manager->employeeID)) : ''; ?>"/>
				  <input type="hidden" name="propassword" id="propassword" value="<?php if (!empty($manager)) echo $manager->propassword ; ?>">
                    <!-- text input -->
                   <div class="col-md-12">&nbsp</div>
	               <div class="col-md-12"><p class="two">Personal  Details </p></div>
				   
                    <div class="col-md-6">
                      <label> Name</label>
                     
                      <input type="text" class="form-control" name="name" id="name" value="<?php if (!empty($manager)) echo $manager->name; ?>" placeholder="Name" required>
                    </div>
					
					<div class="col-md-6">
                      <label> Father Name</label>
                     
                      <input type="text" class="form-control" name="fname" id="fname" value="<?php if (!empty($manager)) echo $manager->fname; ?>" placeholder="Father Name" >
                    </div>
					
					<div class="col-md-6">
                      <label> Gender </label> <br/>
                     
                     <input type="radio"  name="gender" id="gender" placeholder=" Gender"  value="Male" <?php if(!empty($manager)){ if(($manager->gender)=='Male'){ echo 'checked' ; }} ?>  required />  Male
	                 <input type="radio"  name="gender" id="gender" placeholder=" Gender"  value="Female" <?php if(!empty($manager)) { if(($manager->gender)=='Female'){ echo  'checked'; }} ?> required />  Female
                    </div>
					
					<div class="col-md-6">
                      <label class="control-label">Marital Status</label>
					   <select class="form-control" name="marital_status" id="marital_status">
						   <option value="Married" <?php if(!empty($manager)){ if(($manager->marital_status)=='Married'){ echo 'selected' ; }} ?>>Married</option>
						   <option value="UnMarried" <?php if(!empty($manager)){ if(($manager->marital_status)=='UnMarried'){ echo 'selected' ; }} ?>>UnMarried</option>
					   </select>
                    </div>
					
					
					<div class="col-md-6">
                      <label> Present Address</label><span style="float:right"> <input type="checkbox" name="samedata" id="samedata" value="same">Same  </span>
                     
                      <textarea name="address" id="address" class="form-control" placeholder=" Present Address" ><?php if (!empty($manager)) echo $manager->address1; ?></textarea>
                    </div>
					
					<div class="col-md-6">
                      <label> Permanent Address</label>
                     
                      <textarea name="address2" id="address2" class="form-control" placeholder=" Permanent Address"><?php if (!empty($manager)) echo $manager->address2; ?></textarea>
                    </div>
					
					
					
					 <div class="col-md-6">
                      <label> Date of Birth</label>
                     
                      <input type="text" class=" form-control date-picker" name="dob" id="dob" placeholder="Date of Birth" data-date-format="dd-mm-yyyy" value="<?php if (!empty($manager)) echo edgetdob($manager->dob); ?>"   />
                    </div>
					
					<div class="col-md-6">
                      <label> Mobile No.</label>
                     
                      <input type="text"  name="mobile" id="mobile" placeholder=" Mobile No." class="form-control" value="<?php if (!empty($manager)) echo $manager->mobile; ?>"  required />
                    </div>
					
					<div class="col-md-6">
                      <label> Email Id </label>
                     
                      <input type="text"  name="email" id="emailaddress" placeholder=" Email" class="form-control" value="<?php if (!empty($manager)) echo $manager->email; ?>"  />
                    </div>
					
					<div class="col-md-6">
                      <label> PAN </label>
                     
                      <input type="text"  name="pan" id="pan" placeholder=" PAN" class="form-control" value="<?php if (!empty($manager)) echo $manager->pan; ?>"  />
                    </div>
					
					<div class="col-md-6">
                      <label> Aadhar No. </label>
                     
                      <input type="text"  name="adhaar" id="adhaar" placeholder=" Adhaar No" class="form-control" value="<?php if (!empty($manager)) echo $manager->adhaar; ?>"  />
                    </div>
					
					<div class="col-md-6">
                      <label> Password </label>
                     
                      <input type="text"  name="password" id="password" placeholder=" Password" class="form-control" value="<?php //if (!empty($manager)) echo $manager->password; ?>"  />
                    </div>
                      <div class="col-md-6">
                      <label> view Password </label>
                     
                      <input type="text"  name="passwordmng" id="passwordmng" placeholder=" Password" class="form-control" value="<?php if (!empty($manager)) echo $manager->passwordmng; ?>" disabled />
                    </div>

					<div class="col-md-12">&nbsp;</div>
					<div style="display:none;">
	               <div class="col-md-12"><p class="two">Project Details </p></div>
	
				<div class="col-md-6">
				  <label class="control-label"><span class="asteriskField">
				   
				   </span>Ecode</label>
				 
				  <input type="text"  name="ecode" id="ecode" placeholder=" Ecode" class="form-control" value="" disabled />
				</div>
    
				<div class="col-md-6">
				  <label class="control-label">Designation</label>
				 
				   <input type="text"  name="designation" id="designation" placeholder="Designation" class="form-control" value="<?php if (!empty($manager)) echo $manager->designation; ?>"  />
				</div>
				<div class="col-md-6">
				  <label class="control-label"><span class="asteriskField">
				   
				   </span> Location</label>
				 
				  <input type="text"  name="location" id="location" placeholder=" Location" class="form-control" value="<?php if (!empty($manager)) echo $manager->location; ?>"   />
				</div>
    
				<div class="col-md-6">
				  <label class="control-label">Project Head</label>
				 
				   <input type="text"  name="project_head" id="project_head" placeholder="Project Head" class="form-control" value=""  disabled />
				</div>
				<div class="col-md-6">
				  <label class="control-label"><span class="asteriskField">
				   
				   </span> 	Joining Date</label>
				 
				  <input type="text" class=" form-control date-picker" name="join_date" id="join_date" placeholder=" Joining Date" data-date-format="dd-mm-yyyy" value="<?php if (!empty($manager)) echo edgetjoindate($manager->join_date); ?>"   />
				</div>
				
				<div class="col-md-6">
				  <label class="control-label"><span class="asteriskField">
				   
				   </span> 	Resignation Date</label>
				 
				  <input type="text" class=" form-control date-picker" name="resignation_date" id="resignation_date" placeholder=" Resignation Date" data-date-format="dd-mm-yyyy" value="<?php if (!empty($manager)) echo edgetreginedate($manager->resignation_date); ?>"   />
				</div>
				
				<!---- New Added start----------------------->
				
				<div class="col-md-6">
				  <label class="control-label"><span class="asteriskField">
				   
				   </span> 	State</label>
				   <select name="state_code" class=" form-control">
					 <option value="">Please select </option>
					 <?php
						  if(!empty($statelocation))
						  {
						   foreach($statelocation as $stloc)
						   { 
						  ?>
					        <option value="<?php echo $stloc->state_code ; ?>" <?php if(!empty($manager->state_code)){if($manager->state_code==$stloc->state_code) echo "selected" ;} ?>><?php echo $stloc->state_name; ?></option>
					  <?php
						   }
						  }
						  ?>
				   </select>
				</div>
				
				<div class="col-md-6">
				  <label class="control-label"><span class="asteriskField">
				   
				   </span> 	City</label>
				   <select name="city_code" class=" form-control">
					 <option value="">Please select </option>
					<?php
						  if(!empty($statelocation))
						  {
						   foreach($statelocation as $stloc)
						   { 
						  ?>
					        <option value="<?php echo $stloc->branch_code ; ?>" <?php if(!empty($manager->city_code)){if($manager->city_code==$stloc->branch_code) echo "selected" ;} ?>><?php echo $stloc->city_name; ?></option>
					  <?php
						   }
						  }
						  ?>
					 
				   </select>
				</div>
				
				<div class="col-md-6">
				  <label class="control-label"><span class="asteriskField">
				   
				   </span> 	Department</label>
				   <select name="department_code" class=" form-control">
					 <option value="">Please select </option>
					
					<?php
						  if(!empty($statelocation))
						  {
						   foreach($statelocation as $stloc)
						   { 
						  ?>
					        <option value="<?php echo $stloc->department_code ; ?>" <?php if(!empty($manager->department_code)){if($manager->department_code==$stloc->department_code) echo "selected" ;} ?>><?php echo $stloc->department_name; ?></option>
					  <?php
						   }
						  }
						  ?>
					 
				   </select>
				</div>
				
				<!--------- New Added End --------------------------->
	
			<div class="col-md-12">&nbsp</div>
			<div class="col-md-12"><p class="two">Bank  Details </p></div>
			<div class="col-md-6">
			  <label class="control-label">Bank Name</label>
				 
		   <input type="text"  name="bankname" id="bankname" placeholder="Bank Name" class="form-control" value="<?php if (!empty($manager)) echo $manager->bankname; ?>"  />
		</div>
	
	
		<div class="col-md-6">
		  <label class="control-label"><span class="asteriskField">
		   
		   </span> 	Account Number</label>
		 
		  <input type="text" class="form-control" name="account_number" id="account_number" placeholder=" Account Number"  value="<?php if (!empty($manager)) echo $manager->account_number; ?>"   />
		</div>
		<div class="col-md-6">
		  <label class="control-label">	IFSC Code</label>
		 
		   <input type="text"  name="ifsc" id="ifsc" placeholder="IFSC Code" class="form-control" value="<?php if (!empty($manager)) echo $manager->ifsc; ?>"  />
		</div>
	
	
		<div class="col-md-6">
		  <label class="control-label"><span class="asteriskField">
		   
		   </span> Branch</label>
		 
		  <input type="text" class="form-control" name="branch" id="branch" placeholder=" Branch"  value="<?php if (!empty($manager)) echo $manager->branch; ?>"   />
		</div>
		<div class="col-md-6">
		  <label class="control-label">	Esic Number</label>
		 
		   <input type="text"  name="esinumber" id="esinumber" placeholder="Esic Number" class="form-control" value="<?php if (!empty($manager)) echo $manager->esinumber; ?>"  />
		</div>
	
		<div class="col-md-6">
		  <label class="control-label"><span class="asteriskField">
		   
		   </span> UAN</label>
		 
		  <input type="text" class="form-control" name="uan" id="uan" placeholder=" UAN"  value="<?php if (!empty($manager)) echo $manager->uan; ?>"   />
		</div>
		<div class="col-md-6">
		  <label class="control-label">	PF Account Number</label>
		 
		   <input type="text"  name="pfacc_number" id="pfacc_number" placeholder="Pfacc Number" class="form-control" value="<?php if (!empty($manager)) echo $manager->pfacc_number; ?>"  />
		</div>
	
		<div class="col-md-6">
		  <label class="control-label"><span class="asteriskField">
		   
		   </span> Insurance Policy</label>
		 
		  <input type="text" class="form-control" name="insurance_policy" id="insurance_policy" placeholder=" Insurance Policy"  value="<?php if (!empty($manager)) echo $manager->insurance_policy; ?>"   />
		</div>
		<div class="col-md-6">
		  <label class="control-label">	Nominee Name</label>
		 
		   <input type="text"  name="nominee" id="nominee" placeholder="Nominee Name" class="form-control" value="<?php if (!empty($manager)) echo $manager->nominee; ?>"  />
		</div>
	
	
		<div class="col-md-6">
		  <label class="control-label">Account Holder Name </label>
		 <input type="text"  name="account_holder_name" id="account_holder_name" placeholder="Account Holder Name" class="form-control" value="<?php if (!empty($manager)) echo $manager->account_holder_name; ?>"  />
		 
		</div>
		<div class="col-md-12">&nbsp</div>
		<div class="col-md-12"><p class="two">Salary Details </p></div>
		<div class="col-md-6">
		  <label class="control-label">	Basic</label>
		 
		   <input type="text"  name="basic" id="basic" placeholder="Basic" class="form-control" value="<?php if (!empty($manager)) echo $manager->basic; ?>"  />
		</div>
	
	
		<div class="col-md-6">
		  <label class="control-label"><span class="asteriskField">
		   
		   </span> HRA</label>
		 
		  <input type="text" class="form-control" name="hra" id="hra" placeholder=" HRA"  value="<?php if (!empty($manager)) echo $manager->hra; ?>"   />
		</div>
		<div class="col-md-6">
		  <label class="control-label">	Medical Allowance</label>
		 
		   <input type="text"  name="medical" id="medical" placeholder="Medical" class="form-control" value="<?php if (!empty($manager)) echo $manager->medical; ?>"  />
		</div>
	
	
		<div class="col-md-6">
		  <label class="control-label"><span class="asteriskField">
		   
		   </span> Conveyance</label>
		 
		  <input type="text" class="form-control" name="conveyance" id="conveyance" placeholder=" Conveyance"  value="<?php if (!empty($manager)) echo $manager->conveyance; ?>"   />
		</div>
		<div class="col-md-6">
		  <label class="control-label">	Special Allowance</label>
		 
		   <input type="text"  name="special_allowance" id="special_allowance" placeholder="Special Allowance" class="form-control" value="<?php if (!empty($manager)) echo $manager->special_allowance; ?>"  />
		</div>
	
	
		<div class="col-md-6">
		  <label class="control-label"><span class="asteriskField">
		   
		   </span> Gross Pm</label>
		 
		  <input type="text" class="form-control" name="gross_pm" id="gross_pm" placeholder=" Gross Pm"  value="<?php if (!empty($manager)) echo $manager->gross_pm; ?>"   />
		</div>
		
		
		<div class="col-md-6">
		  <label class="control-label">Employment Status</label>
		   <select class="form-control" name="employment_status" id="employment_status">
			   <option value="1" <?php if(!empty($manager)){ if(($manager->employment_status)=='1'){ echo 'selected' ; }} ?>>Active</option>
			   <option value="0" <?php if(!empty($manager)){ if(($manager->employment_status)=='0'){ echo 'selected' ; }} ?>>Inactive</option>
		   </select>
		</div>
	
	
	<div class="col-md-6">
      <label class="control-label"><span class="asteriskField">
       
       </span> &nbsp;</label>
     
	  
    </div>
	</div>
                    
                   <div class="col-md-12">&nbsp</div>
	
	
	<div class="col-md-6">

								
                <input type="hidden" name="id" value="<?php if (!empty($manager)) echo $manager->manager_id; ?>" />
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
                </div><!-- /.box-body -->
              </div><!-- /.box -->
			  
            </div><!--/.col (right) -->
          </div>   <!-- /.row -->
        </section><!-- /.content -->
        
		<?php if (empty($manager)) { ?>
        <script>
          $("document").ready(function(){
            $("#managerform").validate({
              ignore:[],
              rules:{
                name:"required",
                //address:"required",
                email:{required:true,email:true,
                remote : {
                       url : "<?php echo base_url().'admin/checkUnique' ?>",
                       method: "post",
                       data:{
                              field: "email",
                              value : function(){ return $("#emailaddress").val(); } 
                            }   
                         }},
                password:"required",
                mobile:{required:true, number: true}
                
              },
              messages:{
                name:"Please Enter Manager Name",
                //address:"Please Enter Manager Address",
                email:{required:"Please Enter Email",email:"Please Enter Valid Email",remote :"Email Address is already taken"},
                password:"Please Enter Password",
                mobile:{required:"Please Enter Mobile", number: "Please Enter Valid Mobile"}
                
              }
            });
          });
        </script>

        <?php } else { ?>

 <script>
          $("document").ready(function(){
            $("#managerform").validate({
              ignore:[],
              rules:{
                name:"required",
                //address:"required",
                email:{required:true,email:true},
                mobile:"required"
                
              },
              messages:{
                name:"Please Enter Service Name",
                //address:"Please Enter Manager Address",
                email:{required:"Please Enter Email",email:"Please Enter Valid Email"},
                mobile:"Please Enter Mobile"
                
              }
            });
          });
        </script>

        <?php } ?>
        <style>
          .error{
            color: #dd0000;
          }
        </style>
        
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
		jQuery(function($) {
		var tos = $('#samedata');
		 
	  tos.on('click',function(){
		  
	  if(tos.is(':checked')){
		  var vald=$("#address").val();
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
    