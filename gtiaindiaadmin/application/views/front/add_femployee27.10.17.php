<link href="<?php echo $this->config->item('base_url');?>assets/front/css/bootstrap.min.css" rel="stylesheet">
<link href="<?php echo $this->config->item('base_url');?>assets/front/css/bootstrap-datepicker.css" rel="stylesheet">

<script src="<?php echo $this->config->item('base_url');?>assets/front/js/jquery.js"></script>
<script src="<?php echo $this->config->item('base_url');?>assets/front/js/bootstrap.min.js"></script>
<script src="<?php echo $this->config->item('base_url');?>assets/front/js/jquery.min.js"></script>
<script src="<?php echo $this->config->item('base_url');?>assets/front/js/bootstrap-datepicker.js"></script> 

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
                  <form role="form" action="<?php echo base_url('front/femployeeCreate');?>" method="post" name="char" enctype="multipart/form-data" >
                    <!-- text input -->
                   <div class="col-md-12">&nbsp</div>
	               <div class="col-md-12"><p class="two">Employee  Details Section</p></div>
				   
                    <div class="col-md-6">
                      <label> Name</label>
                     
                      <input type="text" class="form-control" name="name" id="name" value="<?php if (!empty($sinemployee)) echo $sinemployee->name; ?>" placeholder="Name" required>
                    </div>
					
					<div class="col-md-6">
                      <label> Father Name</label>
                     
                      <input type="text" class="form-control" name="fname" id="fname" value="<?php if (!empty($sinemployee)) echo $sinemployee->fname; ?>" placeholder="Father Name" required>
                    </div>
					
					<div class="col-md-6">
                      <label> Gender </label> <br/>
                     
                     <input type="radio"  name="gender" id="gender" placeholder=" Gender"  value="Male" <?php if(!empty($sinemployee)){ if(($sinemployee->gender)=='Male'){ echo 'checked' ; }} ?>  required />  Male
	                 <input type="radio"  name="gender" id="gender" placeholder=" Gender"  value="Female" <?php if(!empty($sinemployee)) { if(($sinemployee->gender)=='Female'){ echo  'checked'; }} ?> required />  Female
                    </div>
					
					<div class="col-md-6">
                      <label class="control-label">Marital Status</label>
					   <select class="form-control" name="marital_status" id="marital_status">
						   <option value="Married" <?php if(!empty($sinemployee)){ if(($sinemployee->marital_status)=='Married'){ echo 'selected' ; }} ?>>Married</option>
						   <option value="UnMarried" <?php if(!empty($sinemployee)){ if(($sinemployee->marital_status)=='UnMarried'){ echo 'selected' ; }} ?>>UnMarried</option>
					   </select>
                    </div>
					
					
					<div class="col-md-6">
                      <label> Present Address</label><span style="float:right"> <input type="checkbox" name="samedata" id="samedata" value="same">Same  </span>
                     
                      <textarea name="address1" id="address1" class="form-control" placeholder=" Present Address" ><?php if (!empty($sinemployee)) echo $sinemployee->address1; ?></textarea>
                    </div>
					
					<div class="col-md-6">
                      <label> Permanent Address</label>
                     
                      <textarea name="address2" id="address2" class="form-control" placeholder=" Permanent Address"><?php if (!empty($sinemployee)) echo $sinemployee->address2; ?></textarea>
                    </div>
					
					
					
					 <div class="col-md-6">
                      <label> Date of Birth</label>
                     
                      <input type="text" class="form-control date-picker" name="dob" id="dob" placeholder="Date of Birth" data-date-format="dd-mm-yyyy" value="<?php if (!empty($sinemployee)) echo edgetdob($sinemployee->dob); ?>"   />
                    </div>
					
					<div class="col-md-6">
                      <label> Mobile No.</label>
                     
                      <input type="text"  name="mobile" id="mobile" placeholder=" Mobile No." class="form-control" value="<?php if (!empty($sinemployee)) echo $sinemployee->mobile; ?>"  required />
                    </div>
					
					<div class="col-md-6">
                      <label> Email Id </label>
                     
                      <input type="text"  name="email" id="email" placeholder=" Email" class="form-control" value="<?php if (!empty($sinemployee)) echo $sinemployee->email; ?>"  />
                    </div>
					
					<div class="col-md-6">
                      <label> PAN </label>
                     
                      <input type="text"  name="pan" id="pan" placeholder=" PAN" class="form-control" value="<?php if (!empty($sinemployee)) echo $sinemployee->pan; ?>"  />
                    </div>
					
					<div class="col-md-6">
                      <label> Aadhar No. </label>
                     
                      <input type="text"  name="adhaar" id="adhaar" placeholder=" Adhaar No" class="form-control" value="<?php if (!empty($sinemployee)) echo $sinemployee->adhaar; ?>"  />
                    </div>
					
					

					<div class="col-md-12">&nbsp</div>
	               <div class="col-md-12"><p class="two">Project Details Section</p></div>
	
				<div class="col-md-6">
				  <label class="control-label"><span class="asteriskField">
				   
				   </span>Project Name</label>
				 
				  <input type="text"  name="project" id="project" placeholder=" Project Name" class="form-control" value="<?php if (!empty($sinemployee)) echo $sinemployee->project; ?>"   />
				</div>
    
				<div class="col-md-6">
				  <label class="control-label">Designation</label>
				 
				   <input type="text"  name="designation" id="designation" placeholder="Designation" class="form-control" value="<?php if (!empty($sinemployee)) echo $sinemployee->designation; ?>"  />
				</div>
				<div class="col-md-6">
				  <label class="control-label"><span class="asteriskField">
				   
				   </span> Location</label>
				 
				  <input type="text"  name="location" id="location" placeholder=" Location" class="form-control" value="<?php if (!empty($sinemployee)) echo $sinemployee->location; ?>"   />
				</div>
    
				<div class="col-md-6">
				  <label class="control-label">Project Head</label>
				 
				   <input type="text"  name="project_head" id="project_head" placeholder="Project Head" class="form-control" value="<?php if (!empty($sinemployee)) echo $sinemployee->project_head; ?>"  />
				</div>
				<div class="col-md-6">
				  <label class="control-label"><span class="asteriskField">
				   
				   </span> 	Joining Date</label>
				 
				  <input type="text" class=" form-control date-picker" name="join_date" id="join_date" placeholder=" Joining Date" data-date-format="dd-mm-yyyy" value="<?php if (!empty($sinemployee)) echo edgetjoindate($sinemployee->join_date); ?>"   />
				</div>
				
				<div class="col-md-6">
				  <label class="control-label"><span class="asteriskField">
				   
				   </span> 	Resignation Date</label>
				 
				  <input type="text" class=" form-control date-picker" name="resignation_date" id="resignation_date" placeholder=" Resignation Date" data-date-format="dd-mm-yyyy" value="<?php if (!empty($sinemployee)) echo edgetreginedate($sinemployee->resignation_date); ?>"   />
				</div>
	
			<div class="col-md-12">&nbsp</div>
			<div class="col-md-12"><p class="two">Bank  Details Section</p></div>
			<div class="col-md-6">
			  <label class="control-label">Bank Name</label>
				 
		   <input type="text"  name="bankname" id="bankname" placeholder="Bank Name" class="form-control" value="<?php if (!empty($sinemployee)) echo $sinemployee->bankname; ?>"  />
		</div>
	
	
		<div class="col-md-6">
		  <label class="control-label"><span class="asteriskField">
		   
		   </span> 	Account Number</label>
		 
		  <input type="text" class=" form-control" name="account_number" id="account_number" placeholder=" Account Number"  value="<?php if (!empty($sinemployee)) echo $sinemployee->account_number; ?>"   />
		</div>
		<div class="col-md-6">
		  <label class="control-label">	IFSC Code</label>
		 
		   <input type="text"  name="ifsc" id="ifsc" placeholder="IFSC Code" class="form-control" value="<?php if (!empty($sinemployee)) echo $sinemployee->ifsc; ?>"  />
		</div>
	
	
		<div class="col-md-6">
		  <label class="control-label"><span class="asteriskField">
		   
		   </span> Branch</label>
		 
		  <input type="text" class="form-control" name="branch" id="branch" placeholder=" Branch"  value="<?php if (!empty($sinemployee)) echo $sinemployee->branch; ?>"   />
		</div>
		<div class="col-md-6">
		  <label class="control-label">	Esic Number</label>
		 
		   <input type="text"  name="esinumber" id="esinumber" placeholder="Esic Number" class="form-control" value="<?php if (!empty($sinemployee)) echo $sinemployee->esinumber; ?>"  />
		</div>
	
		<div class="col-md-6">
		  <label class="control-label"><span class="asteriskField">
		   
		   </span> UAN</label>
		 
		  <input type="text" class="form-control" name="uan" id="uan" placeholder=" UAN"  value="<?php if (!empty($sinemployee)) echo $sinemployee->uan; ?>"   />
		</div>
		<div class="col-md-6">
		  <label class="control-label">	PF Account Number</label>
		 
		   <input type="text"  name="pfacc_number" id="pfacc_number" placeholder="Pfacc Number" class="form-control" value="<?php if (!empty($sinemployee)) echo $sinemployee->pfacc_number; ?>"  />
		</div>
	
		<div class="col-md-6">
		  <label class="control-label"><span class="asteriskField">
		   
		   </span> Insurance Policy</label>
		 
		  <input type="text" class="form-control" name="insurance_policy" id="insurance_policy" placeholder=" Insurance Policy"  value="<?php if (!empty($sinemployee)) echo $sinemployee->insurance_policy; ?>"   />
		</div>
		<div class="col-md-6">
		  <label class="control-label">	Nominee Name</label>
		 
		   <input type="text"  name="nominee" id="nominee" placeholder="Nominee Name" class="form-control" value="<?php if (!empty($sinemployee)) echo $sinemployee->nominee; ?>"  />
		</div>
	
	
		<div class="col-md-6">
		  <label class="control-label">Account Holder Name </label>
		 <input type="text"  name="account_holder_name" id="account_holder_name" placeholder="Account Holder Name" class="form-control" value="<?php if (!empty($sinemployee)) echo $sinemployee->account_holder_name; ?>"  />
		 
		</div>
		<div class="col-md-12">&nbsp</div>
		<div class="col-md-12"><p class="two">Salary Details Section</p></div>
		<div class="col-md-6">
		  <label class="control-label">	Basic</label>
		 
		   <input type="text"  name="basic" id="basic" placeholder="Basic" class="form-control" value="<?php if (!empty($sinemployee)) echo $sinemployee->basic; ?>"  />
		</div>
	
	
		<div class="col-md-6">
		  <label class="control-label"><span class="asteriskField">
		   
		   </span> HRA</label>
		 
		  <input type="text" class="form-control" name="hra" id="hra" placeholder=" HRA"  value="<?php if (!empty($sinemployee)) echo $sinemployee->hra; ?>"   />
		</div>
		<div class="col-md-6">
		  <label class="control-label">	Medical Allowance</label>
		 
		   <input type="text"  name="medical" id="medical" placeholder="Medical" class="form-control" value="<?php if (!empty($sinemployee)) echo $sinemployee->medical; ?>"  />
		</div>
	
	
		<div class="col-md-6">
		  <label class="control-label"><span class="asteriskField">
		   
		   </span> Conveyance</label>
		 
		  <input type="text" class="form-control" name="conveyance" id="conveyance" placeholder=" Conveyance"  value="<?php if (!empty($sinemployee)) echo $sinemployee->conveyance; ?>"   />
		</div>
		<div class="col-md-6">
		  <label class="control-label">	Special Allowance</label>
		 
		   <input type="text"  name="special_allowance" id="special_allowance" placeholder="Special Allowance" class="form-control" value="<?php if (!empty($sinemployee)) echo $sinemployee->special_allowance; ?>"  />
		</div>
	
	
		<div class="col-md-6">
		  <label class="control-label"><span class="asteriskField">
		   
		   </span> Gross Pm</label>
		 
		  <input type="text" class="form-control" name="gross_pm" id="gross_pm" placeholder=" Gross Pm"  value="<?php if (!empty($sinemployee)) echo $sinemployee->gross_pm; ?>"   />
		</div>
		
		
		<div class="col-md-6">
		  <label class="control-label">Employment Status</label>
		   <select class="form-control" name="employment_status" id="employment_status">
			   <option value="1" <?php if(!empty($sinemployee)){ if(($sinemployee->employment_status)=='1'){ echo 'selected' ; }} ?>>Active</option>
			   <option value="0" <?php if(!empty($sinemployee)){ if(($sinemployee->employment_status)=='0'){ echo 'selected' ; }} ?>>Inactive</option>
		   </select>
		</div>
	
	
	<div class="col-md-6">
      <label class="control-label"><span class="asteriskField">
       
       </span> &nbsp;</label>
     
	  
    </div>
                    
                   <div class="col-md-12">&nbsp</div>
	
	
	<div class="col-md-6">

							<input type="hidden" name="action" value="Empadd"	/>	
                <input type="hidden" name="id" value="<?php if (!empty($sinemployee)) echo $sinemployee->employee_ID; ?>" />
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
	<script type="text/javascript">
	 $(document).on('click','.removeBtndb',function(){
		  var id=parseInt($(this).data('img'));
		   var current=$(this).parent();
		   var urlpath='<?php echo base_url("admin/removeemployee");?>'
		  $.ajax({"url":urlpath,"data":{"id":id},"method":"post",success:function(response){

			 current.remove();
		  }});
	}); 
	</script>
	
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