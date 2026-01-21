<link rel = "stylesheet" type = "text/css" href = "<?php echo base_url(); ?>css/jquery-ui.css">
<link rel = "stylesheet" type = "text/css" href = "<?php echo base_url(); ?>css/datebithin.css">
<link rel="stylesheet" href="//code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
 
<section class="content-header">
          <h1>
            Employee Profile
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
                  <form role="form" action="<?php echo base_url('admin/employeeCreate');?>" method="post" name="char" enctype="multipart/form-data" >
                    <!-- text input -->
                   <div class="col-md-12">&nbsp;</div>
	               <div class="col-md-12"><p class="two">Personal  Details </p></div>
				   
                    <div class="col-md-6">
                      <label> Name</label>
                     
                      <input type="text" class="form-control" name="name" id="name" value="<?php if (!empty($sinemployee)) echo $sinemployee->name; ?>" placeholder="Name" required>
                    </div>
					
					<div class="col-md-6">
                      <label> Father Name</label>
                     
                      <input type="text" class="form-control" name="fname" id="fname" value="<?php if (!empty($sinemployee)) echo $sinemployee->fname; ?>" placeholder="Father Name" >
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
                     
                      <input type="text" class=" form-control date-picker" name="dob" id="dob" placeholder="Date of Birth" data-date-format="dd-mm-yyyy" value="<?php if (!empty($sinemployee)) echo edgetdob1($sinemployee->dob); ?>"   />
                    </div>
					
					<div class="col-md-6">
                      <label> Mobile No.</label>
                     
                      <input type="text"  name="mobile" id="mobile" placeholder=" Mobile No." class="form-control" value="<?php if (!empty($sinemployee)) echo $sinemployee->mobile; ?>"  required />
                    </div>
					
					<div class="col-md-6">
                      <label> Email Id </label>
                     
                      <input type="text"  name="email" id="email" placeholder=" Email" class="form-control" value="<?php if (!empty($sinemployee)) echo $sinemployee->email; ?>"   />
                    </div>
					
					<div class="col-md-6">
                      <label> PAN </label>
                     
                      <input type="text"  name="pan" id="pan" placeholder=" PAN" class="form-control" value="<?php if (!empty($sinemployee)) echo $sinemployee->pan; ?>"  />
                    </div>
					
					<div class="col-md-6">
                      <label> Aadhar No. </label>
                     
                      <input type="text"  name="adhaar" id="adhaar" placeholder=" Adhaar No" class="form-control" value="<?php if (!empty($sinemployee)) echo $sinemployee->adhaar; ?>"  />
                    </div>
					<div class="col-md-6">
				  <label class="control-label"><span class="asteriskField">
				   
				   </span>Ecode</label>
				 
				  <input type="text"  name="ecode" id="ecode" placeholder=" Ecode" class="form-control" value="<?php if (!empty($sinemployee)) echo $sinemployee->portal_id; ?>" disabled />
				</div>
					

					<div class="col-md-12">&nbsp;</div>
	               <div class="col-md-12"><p class="two">Project Details </p></div>
	
				<div class="col-md-6">
				  <label class="control-label">Project</label>
				   <select class="form-control" name="project_id" id="project_id"  onchange="checkprojectdetails(this.value);" required>
					 <option value="">Please Select Project Name</option>
					  <?php
                      if(!empty($eprelation))
                      {
					   foreach($eprelation as $plist)
					   { 
					  ?>
					  <option value="<?php echo $plist->project_id; ?>" <?php if(!empty($sinemployee)){ if($plist->project_id==$sinemployee->project_id) echo "selected";}?>><?php echo $plist->project_name; ?></option>
					   <?php 
					    }
					  }
					   ?>
					  </select>
				   
				</div>
				
				<div class="col-md-6">
                       <label class="control-label">Manager Name</label>
                     
                  <select class="form-control" name="manager_id" id="manager_id"   onchange="checkmanagerdetails();" required>
					   <option value="">Please Select Manager Name</option>
					   <?php
						 if(!empty($eprelationmng))
						  {
						   foreach($eprelationmng as $pmlist)
						   { 
					    ?>
						<option value="<?php echo $pmlist->managerid; ?>"<?php if(!empty($sinemployee)){if($pmlist->managerid==$sinemployee->manager_id) echo " selected='selected'";} ?>><?php echo $pmlist->managername; ?></option>
						<?php
						   }
						  }
						 ?>
						
					  </select>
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
				  <label class="control-label"><span class="asteriskField">
				   
				   </span> 	Joining Date</label>
				 
				  <input type="text" class=" form-control date-picker3" name="join_date" id="join_date" placeholder=" Joining Date" data-date-format="dd-mm-yyyy" value="<?php if (!empty($sinemployee)) echo edgetdob1($sinemployee->join_date); ?>"  required />
				  <!--<p id="dtg">--->
				  <?php
				  /*if (!empty($sinemployee->join_date)){
					  
					 $datex=explode('-',$sinemployee->join_date);
                     if($datex['2']<='15'){?>
					add Leave<input type="checkbox" id="add_leave" name="add_leave" value="leaveadd" class="checkbox">	 
					<?php	 
					 }					 
					  
				  }*/
				  ?>
				  <!---</p>----->
				</div>
				
				<div class="col-md-6">
				  <label class="control-label"><span class="asteriskField">
				   
				   </span> 	Resignation Date</label>
				 
				  <input type="text" class=" form-control date-picker" name="resignation_date" id="resignation_date" placeholder=" Resignation Date" data-date-format="dd-mm-yyyy" value="<?php if (!empty($sinemployee)) echo edgetdob1($sinemployee->resignation_date); ?>"   />
				</div>
				
				<div class="col-md-6">
				  <label class="control-label"><span class="asteriskField">
				   
				   </span> 	Leaving Date</label>
				 
				  <input type="text" class=" form-control date-picker" name="leave_date" id="leave_date" placeholder="Leaving Date" data-date-format="dd-mm-yyyy" value="<?php if (!empty($sinemployee)) echo edgetdob1($sinemployee->leave_date); ?>"   />
				</div>
				<!---- New Added start----------------------->
				
				<div class="col-md-6">
				  <label class="control-label"><span class="asteriskField">
				   
				   </span> 	State</label>
				   <select name="state_code" id="state_code" class="form-control" required>
					 <option value="">Please select </option>
					 <?php
						  if(!empty($statelocation))
						  {
						   foreach($statelocation as $stloc)
						   { 
						  ?>
					        <option value="<?php echo $stloc->state_code ; ?>" <?php if(!empty($sinemployee->state_code)){if($sinemployee->state_code==$stloc->state_code) echo "selected" ;} ?>><?php echo $stloc->state_name; ?></option>
					  <?php
						   }
						  }
						  ?>
				   </select>
				</div>
				
				<div class="col-md-6">
				  <label class="control-label"><span class="asteriskField">
				   
				   </span> 	City</label>
				   <select name="city_code" id="city_code" class=" form-control" required>
					 <option value="">Please select </option>
					<?php
						  if(!empty($citylocation))
						  {
						   foreach($citylocation as $stloc)
						   { 
						  ?>
					        <option value="<?php echo $stloc->branch_code ; ?>" <?php if(!empty($sinemployee->city_code)){if($sinemployee->city_code==$stloc->branch_code) echo "selected" ;} ?>><?php echo $stloc->city_name; ?></option>
					  <?php
						   }
						  }
						  ?>
					 
				   </select>
				</div>
				
				<div class="col-md-6">
				  <label class="control-label"><span class="asteriskField">
				   
				   </span> 	Department</label>
				   <select name="department_code" class="form-control" required>
					 <option value="">Please select </option>
					
					<?php
						  if(!empty($deptlocation))
						  {
						   foreach($deptlocation as $stloc)
						   { 
						  ?>
					        <option value="<?php echo $stloc->department_code ; ?>" <?php if(!empty($sinemployee->department_code)){if($sinemployee->department_code==$stloc->department_code) echo "selected" ;} ?>><?php echo $stloc->department_name; ?></option>
					  <?php
						   }
						  }
						  ?>
					 
				   </select>
				</div>
				
				<!--------- New Added End --------------------------->
	            <?php if($this->session->userdata('admin_type') != 'manager'){?>
			<div class="col-md-12">&nbsp;</div>
			<div class="col-md-12"><p class="two">Bank  Details </p></div>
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
		  <label class="control-label">Account Holder Name </label>
		 <input type="text"  name="account_holder_name" id="account_holder_name" placeholder="Account Holder Name" class="form-control" value="<?php if (!empty($sinemployee)) echo $sinemployee->account_holder_name; ?>"  />
		 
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
	
	
		
		<div class="col-md-12">&nbsp;</div>
		<div class="col-md-12"><p class="two">Salary Details </p></div>
		<div class="col-md-6">
		  <label class="control-label">	Basic</label>
		 
		   <input type="text"  name="basic" id="basic" placeholder="Basic" class="form-control" value="<?php if (!empty($sinemployee)) { echo $sinemployee->basic; } else{echo '0';} ?>"  />
		</div>
	
	
		<div class="col-md-6">
		  <label class="control-label"><span class="asteriskField">
		   
		   </span> HRA</label>
		 
		  <input type="text" class="form-control" name="hra" id="hra" placeholder=" HRA"  value="<?php if (!empty($sinemployee)) { echo $sinemployee->hra; } else{echo '0';} ?>"   />
		</div>
		<div class="col-md-6">
		  <label class="control-label">	Medical Allowance</label>
		 
		   <input type="text"  name="medical" id="medical" placeholder="Medical" class="form-control" value="<?php if (!empty($sinemployee)) { echo $sinemployee->medical;} else{echo '0';} ?>"  />
		</div>
	
	
		<div class="col-md-6">
		  <label class="control-label"><span class="asteriskField">
		   
		   </span> Conveyance</label>
		 
		  <input type="text" class="form-control" name="conveyance" id="conveyance" placeholder=" Conveyance"  value="<?php if (!empty($sinemployee)) { echo $sinemployee->conveyance; } else{echo '0';} ?>"   />
		</div>
		<div class="col-md-6">
		  <label class="control-label">	Special Allowance</label>
		 
		   <input type="text"  name="special_allowance" id="special_allowance" placeholder="Special Allowance" class="form-control" value="<?php if (!empty($sinemployee)) { echo $sinemployee->special_allowance; } else{ echo '0';} ?>"  />
		</div>
	
	
		<div class="col-md-6">
		  <label class="control-label"><span class="asteriskField">
		   
		   </span> Gross Pm</label>
		 
		  <input type="text" class="form-control" name="gross_pm" id="gross_pm" placeholder=" Gross Pm"  value="<?php if (!empty($sinemployee)) {echo $sinemployee->gross_pm;} else{echo '0';} ?>"   />
		</div>
		
		<div class="col-md-12">&nbsp;</div>
				   
				   <div class="col-md-12" >&nbsp;</div>
		<div class="col-md-12" ><p class="two"> Total Deductions </p></div>
		<?php if (empty($sinemployee)){?>
		<div class="col-md-6" >
		  <label class="control-label">	PF Employee</label>
		 
		   <input type="text"  name="pf_employee" id="pf_employee" placeholder="PF Employee" class="form-control" value="<?php if (!empty($sinemployee)){ echo $sinemployee->pf_employee ;}else{echo '0';} ?>"  />
		   <p><input type="radio" name="pfemployeestatus" id="pfemployeestatusyes" value="1" checked>Yes&nbsp;<input type="radio" name="pfemployeestatus" id="pfemployeestatusno" value="0" >No</p>
		</div>
		<?php } ?>
		<?php if (!empty($sinemployee)){?>
		<div class="col-md-6" >
		  <label class="control-label">	PF Employee</label>
		 
		   <input type="text"  name="pf_employee" id="pf_employee" placeholder="PF Employee" class="form-control" value="<?php if (!empty($sinemployee)){ echo $sinemployee->pf_employee ;}else{echo '0';} ?>"  />
		   <p><input type="radio" name="pfemployeestatus" id="pfemployeestatusyes" value="1" <?php if(!empty($sinemployee)){ if($sinemployee->pfemployeestatus==1){ echo 'checked' ; }} ?>>Yes&nbsp;<input type="radio" name="pfemployeestatus" id="pfemployeestatusno" value="0" <?php if(!empty($sinemployee)){ if(($sinemployee->pfemployeestatus)==0){ echo 'checked' ; }} ?>>No</p>
		</div>
		<?php } ?>
		<?php if (empty($sinemployee)){?>
		<div class="col-md-6" >
		  <label class="control-label">	ESIC Employee</label>
		 
		   <input type="text"  name="esic_employee" id="esic_employee" placeholder="ESIC Employee" class="form-control" value="<?php if (!empty($sinemployee)){ echo $sinemployee->esic_employee ;}else{echo '0';} ?>"  />
		   <p><input type="radio" name="esicemployeestatus" id="esicemployeestatusyes" value="1" checked>Yes&nbsp;<input type="radio" name="esicemployeestatus" id="esicemployeestatusno" value="0" >No</p>
		</div>
		<?php } ?>
		<?php if (!empty($sinemployee)){?>
		<div class="col-md-6" >
		  <label class="control-label">	ESIC Employee</label>
		 
		   <input type="text"  name="esic_employee" id="esic_employee" placeholder="ESIC Employee" class="form-control" value="<?php if (!empty($sinemployee)){ echo $sinemployee->esic_employee ;}else{echo '0';} ?>"  />
		   <p><input type="radio" name="esicemployeestatus" id="esicemployeestatusyes" value="1"<?php if(!empty($sinemployee)){ if($sinemployee->esicemployeestatus==1){ echo 'checked' ; }} ?>>Yes&nbsp;<input type="radio" name="esicemployeestatus" id="esicemployeestatusno" value="0" <?php if(!empty($sinemployee)){ if($sinemployee->esicemployeestatus==0){ echo 'checked' ; }} ?> >No</p>
		</div>
		<?php } ?>
		<?php if (!empty($sinemployee)){?>
		<div class="col-md-6" >
		  <label class="control-label">	P.Tax</label>
		 
		   <input type="text"  name="p_tax" id="p_tax" placeholder="P.Tax" class="form-control" value="<?php if (!empty($sinemployee)){ echo $sinemployee->p_tax ;}else{echo '0';} ?>"  />
		   <p><input type="radio" name="wbptsx" id="wbptsx" value="1" <?php if(!empty($sinemployee)){ if(($sinemployee->ptaxstatus)==1){ echo 'checked' ; }} ?>>WB &nbsp;<input type="radio" name="wbptsx" id="otherptsx" value="0" <?php if(!empty($sinemployee)){ if(($sinemployee->ptaxstatus)==0){ echo 'checked' ; }} ?>>Others</p>
		</div>
		<?php } ?>
		
		<?php if (empty($sinemployee)){?>
		<div class="col-md-6" >
		  <label class="control-label">	P.Tax</label>
		 
		   <input type="text"  name="p_tax" id="p_tax" placeholder="P.Tax" class="form-control" value="0"  />
		   <p><input type="radio" name="wbptsx" id="wbptsx" value="1" >WB &nbsp;<input type="radio" name="wbptsx" id="otherptsx" value="0" checked>Others</p>
		</div>
		<?php } ?>
		<div class="col-md-6" >
		  <label class="control-label">	Tds</label>
		 
		   <input type="text"  name="tds" id="tds" placeholder="Tds" class="form-control" value="<?php if (!empty($sinemployee)){ echo $sinemployee->tds ;}else{echo '0';} ?>"  />
		</div>
		<div class="col-md-12" >&nbsp;</div>
		<div class="col-md-6" >
		  <label class="control-label">	Total deduction</label>
		 
		   <input type="text"  name="total_deduction" id="total_deduction" placeholder="Total deduction" class="form-control" value="<?php if (!empty($sinemployee)){ echo $sinemployee->total_deduction ;}else{echo '0';} ?>"  />
		</div>
		<div class="col-md-12" >&nbsp;</div>
		<div class="col-md-12" ><p class="two">Employer’s contribution </p></div>
		<div class="col-md-6" >
		  <label class="control-label">	PF Employer</label>
		 
		   <input type="text"  name="pf_employer" id="pf_employer" placeholder="PF Employee" class="form-control" value="<?php if (!empty($sinemployee)){ echo $sinemployee->pf_employer ;}else{echo '0';} ?>"  />
		</div>
		<div class="col-md-6" >
		  <label class="control-label">	ESIC Employer</label>
		 
		   <input type="text"  name="esic_employer" id="esic_employer" placeholder="ESIC Employee" class="form-control" value="<?php if (!empty($sinemployee)){ echo $sinemployee->esic_employer ;}else{echo '0';} ?>"  />
		</div>
		<?php if (!empty($sinemployee)){?>
		<div class="col-md-6" >
		  <label class="control-label">	Statutory Bonus </label>
		 
		   <input type="text"  name="statutory_bonus" id="statutory_bonus" placeholder="Statutory Bonus" class="form-control" value="<?php if (!empty($sinemployee)){ echo $sinemployee->statutory_bonus ;}else{echo '0';} ?>"  />
		   <p><input type="radio" name="stbonusyes" id="stbonusyes" value="1" <?php if(!empty($sinemployee)){ if(($sinemployee->statubonusstatus)==1){ echo 'checked' ; }} ?>>Yes&nbsp;<input type="radio" name="stbonusyes" id="stbonusno" value="0" <?php if(!empty($sinemployee)){ if(($sinemployee->statubonusstatus)==0){ echo 'checked' ; }} ?>>No</p>
		</div>
		<?php } ?>
		
		<?php if (empty($sinemployee)){?>
		<div class="col-md-6" >
		  <label class="control-label">	Statutory Bonus </label>
		 
		   <input type="text"  name="statutory_bonus" id="statutory_bonus" placeholder="Statutory Bonus" class="form-control" value="0"  />
		   <p><input type="radio" name="stbonusyes" id="stbonusyes" value="1" >Yes&nbsp;<input type="radio" name="stbonusyes" id="stbonusno" value="0" checked>No</p>
		</div>
		<?php }  ?>
		
		<div class="col-md-6" >
		  <label class="control-label">	Total Emp Contribution</label>
		 
		   <input type="text"  name="total_empcontribution" id="total_empcontribution" placeholder="ESIC Employee" class="form-control" value="<?php if (!empty($sinemployee)){ echo $sinemployee->total_empcontribution ;}else{echo '0';} ?>"  />
		</div>
		
		<div class="col-md-12" >&nbsp;</div>
		
		<div class="col-md-6" >
		  <label class="control-label">	Net In Hand </label>
		 
		   <input type="text"  name="net_hand" id="net_hand" placeholder="Net In Hand " class="form-control" value="<?php if (!empty($sinemployee)){ echo $sinemployee->net_hand ;}else{echo '0';} ?>"  />
		</div>
		<div class="col-md-6" >
		  <label class="control-label">	Ctc Per Month </label>
		 
		   <input type="text"  name="ctc_pm" id="ctc_pm" placeholder="Ctc Per Month" class="form-control" value="<?php if (!empty($sinemployee)){ echo $sinemployee->ctc_pm ;}else{echo '0';} ?>"  />
		</div>
		 <div class="col-md-12" >&nbsp;</div>
		
		
		<div class="col-md-6">
		  <label class="control-label">Employment Status</label>
		   <select class="form-control" name="employment_status" id="employment_status">
			   <option value="1" <?php if(!empty($sinemployee)){ if(($sinemployee->employment_status)=='1'){ echo 'selected' ; }} ?>>Active</option>
			   <option value="0" <?php if(!empty($sinemployee)){ if(($sinemployee->employment_status)=='0'){ echo 'selected' ; }} ?>>Inactive</option>
		   </select>
		</div>
<?php if(!empty($sinemployee)){?>
		<div class="col-md-6" style="display:none;">
		  <label class="control-label">Employ password Notification mail</label>
		   <select class="form-control" name="employment_notimail" id="employment_notimail">
		       <option value="">Please select mail Status<option>
			   <option value="sendmailpass">Send mail</option>
			   
		   </select>
		</div>
<?php } ?>
	
	
	
	<?php if(!empty($sinemployee)){?>
	<div class="col-md-6">
      <label class="control-label"><span class="asteriskField">
       
       </span> Final Review For employee</label>
     
	  
      <input type="checkbox" id="checked_by_user" name="checked_by_user"  value="1" class="checkbox" <?php if(!empty($sinemployee->checked_by_user)){if($sinemployee->checked_by_user==1) echo "checked" ;} ?>>
    
    </div>
	<?php } ?>
                    
                   <div class="col-md-12">&nbsp;</div>
	
	
	<div class="col-md-6">

							<input type="hidden" name="action" value="Empadd"	/>	
                <input type="hidden" name="id" value="<?php if (!empty($sinemployee)) echo $sinemployee->employee_ID; ?>" />
				<input type="hidden" name="project" id="project" value="<?php if (!empty($sinemployee)) echo $sinemployee->project; ?>"/>
				<input type="hidden" name="project_head" id="project_head" value="<?php if (!empty($sinemployee)) echo $sinemployee->project_head; ?>"/>
				<input type="hidden" name="change_manager_id" id="change_manager_id" value="<?php if (!empty($sinemployee)) echo $sinemployee->manager_id; ?>"/>
				<input type="hidden" name="change_project_id" id="change_project_id" value="<?php if (!empty($sinemployee)) echo $sinemployee->project_id; ?>"/>
				<input type="hidden" name="emp_status" id="emp_status" value="0"/>
				<input type="hidden" name="portal_id" id="portal_id" value="<?php if (!empty($sinemployee)) echo $sinemployee->portal_id; ?>"/>
				<input type="hidden" name="password" id="password" value="<?php if (!empty($sinemployee)) echo $sinemployee->password ; ?>"/>
				<input type="hidden" name="ecode" id="ecode" value="<?php if (!empty($sinemployee)) echo $sinemployee->ecode  ; ?>"/>
									<div class="clearfix form-actions">
										<div class="col-md-offset-3 col-md-9">
										<?php //if($this->session->userdata('admin_type') != 'manager'){?>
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
									<?php  } ?>
                  </form>
                </div><!-- /.box-body -->
              </div><!-- /.box -->
			  
            </div><!--/.col (right) -->
          </div>   <!-- /.row -->
		  <br/>
		  <?php
		  if(!empty(!empty($sinemployee))){
		   $downloadprofile=getdownloadimage($sinemployee->employee_ID);	  
		  ?>
		  <div class="row">
		  <?php if(!empty($downloadprofile->upload_document)){?>
		  <div class="col-sm-2"><a href="<?php echo base_url(); ?>/assets/upload_document/<?php echo $downloadprofile->upload_document ?>" target="_blank"><button type="button" class="btn btn-success">Image</button></a></div>
		  <?php } ?>
		  <?php if(!empty($downloadprofile->cheque_cancel)){?>
          <div class="col-sm-2"><a href="<?php echo base_url(); ?>/assets/upload_document/<?php echo $downloadprofile->cheque_cancel ?>" target="_blank"><button type="button" class="btn btn-success">Cheque</button></a></div>
		  <?php } ?>
		  <?php if(!empty($downloadprofile->cheque_pan)){?>
          <div class="col-sm-2"><a href="<?php echo base_url(); ?>/assets/upload_document/<?php echo $downloadprofile->cheque_pan ?>" target="_blank"><button type="button" class="btn btn-success">Pan</button></a></div>
		  <?php } ?>
		  <?php if(!empty($downloadprofile->address_proof)){?>
		  <div class="col-sm-2"><a href="<?php echo base_url(); ?>/assets/upload_document/<?php echo $downloadprofile->address_proof ?>" target="_blank"><button type="button" class="btn btn-success">Aadhar</button></a></div>
		  <?php } ?>
		  <?php if(!empty($downloadprofile->signature)){?>
          <div class="col-sm-2"><a href="<?php echo base_url(); ?>/assets/upload_document/<?php echo $downloadprofile->signature ?>" target="_blank"><button type="button" class="btn btn-success">Cv</button></a></div>
          <?php } ?>
		  </div>
		  <?php
		  }
		  ?>
        </section><!-- /.content -->
        
        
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
		jQuery(function($) {
		$("#state_code").change(function(){
			
			var vald=$("#state_code").val();
			$.post('<?php echo base_url().'admin/getcitybystate' ?>',
			{
	      vald : vald
		
			},function(data,status)
			{
               //alert(data);
                if(data){
					
					$("#city_code").html(data);
	
                 }
					else
					{
					alert('Project is not assing for this project');	
					}
				});
			
		});	
			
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
	var pf_employee=0;
	var esic_employer=0;
	var gross_pm=0;
	var p_tax='0.00';
	var tds=0;
	var pf_employer=0;
	var esic_employer=0;
	var statutory_bonus=0;
	
	var total_price=parseFloat(basic)+parseFloat(hra)+parseFloat(medical)+parseFloat(conveyance)+parseFloat(special_allowance);
	
	if(total_price!=""){
		
		$("#gross_pm").val(Math.round(total_price)+'.00');
		
	}
	var gross_pm=$("#gross_pm").val();
	
	 $("#pfemployeestatusyes, #pfemployeestatusno").change(function () {
	 if ($("#pfemployeestatusyes").is(":checked")) {
		 
	   if(basic<=15000){
				 	
					 pf_employee= Math.round(((12/100)*parseFloat(basic)).toFixed(2))+'.00';
				}
				else{
					
				  pf_employee=0;	
				}
				$("#pf_employee").val(pf_employee);
                if(parseFloat(basic)<=15000){
				 	
					var pf_employer= Math.round(((13/100)*parseFloat(basic)).toFixed(2))+'.00';
					
					
				}
				else{
					
				 var pf_employer=0;	
				}
				$("#pf_employer").val(pf_employer);				

	 }

      if ($("#pfemployeestatusno").is(":checked")) {
		
         $("#pf_employee").val(0);
         $("#pf_employer").val(0);		 

      }	  
		
	})

     if ($("#pfemployeestatusyes").is(":checked")) {
		 
	   if(basic<=15000){
				 	
					 pf_employee= Math.round(((12/100)*parseFloat(basic)).toFixed(2))+'.00';
				}
				else{
					
				  pf_employee=0;	
				}
				$("#pf_employee").val(pf_employee);
                if(parseFloat(basic)<=15000){
				 	
					var pf_employer= Math.round(((13/100)*parseFloat(basic)).toFixed(2))+'.00';
					
					
				}
				else{
					
				 var pf_employer=0;	
				}
				$("#pf_employer").val(pf_employer);				

	 }	
	 
	 if ($("#pfemployeestatusno").is(":checked")) {
		
         $("#pf_employee").val(0);
         $("#pf_employer").val(0);		 

      }
	  
	  $("#esicemployeestatusyes, #esicemployeestatusno").change(function () {
		  
		if ($("#esicemployeestatusyes").is(":checked")) {
			
		 if(parseFloat(gross_pm)<=21000){
					
				 esic_employee=Math.round(((1.75/100)*parseFloat(gross_pm)).toFixed(2))+'.00';	
					
				}
				else{
					
					 esic_employee=0;
				}
				
				$("#esic_employee").val(esic_employee);

                if(parseFloat(gross_pm)<='21000.00'){
					
				var esic_employer=Math.round(((4.75/100)* parseFloat(gross_pm)).toFixed(2))+'.00';
                				
					
				}
				else{
					$("#total_empcontribution").val(0);
					var esic_employer=0;
				}
				$("#esic_employer").val(esic_employer);				

		}

         if ($("#esicemployeestatusno").is(":checked")) {
            $("#esic_employee").val(0);
			$("#esic_employer").val(0);

         }		 
	  })  
	
		if ($("#esicemployeestatusyes").is(":checked")) {
			
		 if(parseFloat(gross_pm)<=21000){
					
				 esic_employee=Math.round(((1.75/100)*parseFloat(gross_pm)).toFixed(2))+'.00';	
					
				}
				else{
					
					 esic_employee=0;
				}
				
				$("#esic_employee").val(esic_employee);

                if(parseFloat(gross_pm)<='21000.00'){
					
				var esic_employer=Math.round(((4.75/100)* parseFloat(gross_pm)).toFixed(2))+'.00';
                				
					
				}
				else{
					$("#total_empcontribution").val(0);
					var esic_employer=0;
				}
				$("#esic_employer").val(esic_employer);				

		}

         if ($("#esicemployeestatusno").is(":checked")) {
            $("#esic_employee").val(0);
			$("#esic_employer").val(0);

         }
				
				$("#wbptsx, #otherptsx").change(function () {
			  
			if ($("#wbptsx").is(":checked")) {
				var gross_pm=$("#gross_pm").val();
				var p_tax=0;
				//alert(gross_pm);
           	if(parseFloat(gross_pm)>='40001.00'){
			p_tax='200.00';
            $("#p_tax").val(p_tax);			
			}
            else if(parseFloat(gross_pm)>='25001.00' && parseFloat(gross_pm)<='40000.00'){
				//alert(total_earns);
			  p_tax='150.00';
              $("#p_tax").val(p_tax);			  
				
			}
			else if(parseFloat(gross_pm)>='15001.00' && parseFloat(gross_pm)<='25000.00'){
			  p_tax='130.00';		
			  $("#p_tax").val(p_tax);		
			}
			
			else if(parseFloat(gross_pm)>='10001.00' && parseFloat(gross_pm)<='15000.00'){
				//alert(total_earns);
			  p_tax='110.00';		
			  $("#p_tax").val(p_tax);		
			}
			
			else{
			
			p_tax='0.00';
            $("#p_tax").val(p_tax);				
			}
			
           
		}		
           
           
         if($("#otherptsx").is(":checked")) {
        var p_tax='0.00';
         p_tax=$("#p_tax").val(p_tax);
		 }
       
		  }) 
		  
		  if ($("#wbptsx").is(":checked")) {
				var gross_pm=$("#gross_pm").val();
				var p_tax=0;
				//alert(gross_pm);
           	if(parseFloat(gross_pm)>='40001.00'){
			p_tax='200.00';
            $("#p_tax").val(p_tax);			
			}
            else if(parseFloat(gross_pm)>='25001.00' && parseFloat(gross_pm)<='40000.00'){
				//alert(total_earns);
			  p_tax='150.00';
              $("#p_tax").val(p_tax);			  
				
			}
			else if(parseFloat(gross_pm)>='15001.00' && parseFloat(gross_pm)<='25000.00'){
			  p_tax='130.00';		
			  $("#p_tax").val(p_tax);		
			}
			
			else if(parseFloat(gross_pm)>='10001.00' && parseFloat(gross_pm)<='15000.00'){
				//alert(total_earns);
			  p_tax='110.00';		
			  $("#p_tax").val(p_tax);		
			}
			
			else{
			
			p_tax='0.00';
            $("#p_tax").val(p_tax);				
			}
			
           
		}
		
		if($("#otherptsx").is(":checked")) {
        //var p_tax='0.00';
		var p_tax=$("#p_tax").val();
         p_tax=$("#p_tax").val(p_tax);
		 }
		 var p_tax=$("#p_tax").val(); 
		  
	var pf_employee=$("#pf_employee").val();
	var esic_employee=$("#esic_employee").val();
	var p_tax=$("#p_tax").val();
	var tds=$("#tds").val();
	var total_deduction=(parseFloat(pf_employee)+parseFloat(esic_employee)+parseFloat(p_tax)+parseFloat(tds)).toFixed(2);
	if(total_deduction!=""){
		
		$("#total_deduction").val(Math.round(total_deduction)+'.00');
		
	}
	
	var total_empcontribution=0;			
	var pf_employer=$("#pf_employer").val();
	var esic_employer=$("#esic_employer").val();
	var statutory_bonus=$("#statutory_bonus").val();
	 total_empcontribution=parseFloat(pf_employer)+parseFloat(esic_employer)+parseFloat(statutory_bonus);
	if(total_empcontribution!=""){
		
		$("#total_empcontribution").val(Math.round(total_empcontribution)+'.00');
		
	}
	var net_hand=parseFloat($("#gross_pm").val())-parseFloat($("#total_deduction").val());
	$("#net_hand").val(Math.round(net_hand)+'.00');
	var ctc_pm=parseFloat($("#gross_pm").val())+parseFloat($("#total_empcontribution").val());
	$("#ctc_pm").val(Math.round(ctc_pm)+'.00');
	}
	</script>
	
	<script>
	/*setInterval(alertFunc, 1000);
	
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
	
	}*/
	</script>
	
	
  <script language="javascript">
			/*jQuery(function($) {
    $( ".date-picker3" ).datepicker({
    onSelect: function()
    {
        
        
		var datex=$("#join_date").val();
		var dater=datex.split('/');
		//var currentYear = (new Date).getFullYear();
        //var currentMonth = (new Date).getMonth() + 1;
		//if(dater[0]==currentMonth && dater[2]==currentYear){
			if(dater[1]<=15){
				
				$("#dtg").html('add Leave<input type="checkbox" id="add_leave" name="add_leave" value="leaveadd" class="checkbox">');
			}
			
			else{
				
				$("#dtg").html(" ");
			}
			
		
		
    },
});
 } );*/
</script>

<script>

				$(function(){

				$(".date-picker").datepicker({ dateFormat: 'dd/mm/yy' });

				});

			</script>
			
			<script>

				$(function(){

				$(".date-picker1").datepicker({ dateFormat: 'dd/mm/yy' });

				});

			</script>
			
			<script>

				$(function(){

				$(".date-picker3").datepicker({ dateFormat: 'dd/mm/yy' });

				});

			</script>
	
			
	<script type="text/javascript">
    jQuery(function ($) {
        $("#manager_id").change(function () {
            var selectedTextproject = $("#project_id").find("option:selected").text();
            var selectedTextmanager = $("#manager_id").find("option:selected").text();
            $("#project").val(selectedTextproject);
			$("#project_head").val(selectedTextmanager);
        });
    });
</script>

<script type="text/javascript">
function checkprojectdetails(val){
	
	
	
			
			$.post('<?php echo base_url().'admin/gethrManagersByprojectid' ?>',
			{
	      val : val
		
			},function(data,status)
			{
               //alert(data);
                if(data){
					
					$("#manager_id").html(data);
	
                 }
					else
					{
					alert('Project is not assing for this project');	
					}
				});
		
	
	var selectedTextproject = $("#project_id").find("option:selected").text();
            var selectedTextmanager = $("#manager_id").find("option:selected").text();
            $("#project").val(selectedTextproject);
			$("#project_head").val(selectedTextmanager);
}

function checkmanagerdetails(){
	
	       var selectedTextproject = $("#project_id").find("option:selected").text();
            var selectedTextmanager = $("#manager_id").find("option:selected").text();
            $("#project").val(selectedTextproject);
			$("#project_head").val(selectedTextmanager);
	
}
    
</script>

<script type="text/javascript">
		
		</script>
    