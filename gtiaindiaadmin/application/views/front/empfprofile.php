<!--<link href="<?php echo $this->config->item('base_url');?>assets/front/css/bootstrap.min.css" rel="stylesheet">-->
<link href="<?php echo $this->config->item('base_url');?>assets/front/css/bootstrap-datepicker.css" rel="stylesheet">

<script src="<?php echo $this->config->item('base_url');?>assets/front/js/jquery.js"></script>
<script src="<?php echo $this->config->item('base_url');?>assets/front/js/bootstrap.min.js"></script>
<script src="<?php echo $this->config->item('base_url');?>assets/front/js/jquery.min.js"></script>
<script src="<?php echo $this->config->item('base_url');?>assets/front/js/bootstrap-datepicker.js"></script> 
<?php
$result = $this->session->userdata('user_logged_in');
//$empinfo=sinempinfo($result['employee_ID']); // This function comes from empinfo helper
 $sinemployee2=sinempinfo($result['employee_ID']);
 
 $scanimage=scanimageDetailsEmp($result['employee_ID']);
 if($sinemployee2->checked_by_user==1){
	
    $checkdisabled="disabled";	
	 
 }
 else{
	$checkdisabled=""; 
 }
?>
<br/><br/>
<?php
if($sinemployee2->checked_by_user!=1){?>

<p><h3 style="background-color: #faf3b3; padding:4px; border:1px solid #e2d6ca;">Kindly update your profile and upload your personal details and bank details within 48 hours</h3></p>

<?php
}
?>
<div class="right">
<button type="button" class="btn btn-info btn-lg" onclick="pageleave();">Back</button>
</div>
<div class="contain">
	<section>
	<div class="row" style="height:25px;">&nbsp;</div>
	 <?php if(!empty($scanimage->upload_document)) : ?>
	<div class="row">
	 <div class="col-md-4">
	 <img src="<?php echo $this->config->item('base_url');?>assets/upload_document/<?php echo $scanimage->upload_document;  ?>" width="150" height="150">
	 </div>
	 <div class="col-md-4">&nbsp;</div>
	 <div class="col-md-4">&nbsp;</div>
	</div>
	 <?php  endif;  ?> 
				  
				     
      <div class="row">
	 
            <!-- left column -->
            <!-- right column -->
            <div class="col-md-12">
              <!-- general form elements disabled -->
              <div class="box box-warning">
                <div class="box-body">
                    
              <div class="error_wrapper"></div>      
              <form class="form-horizontal" data-toggle="validator" role="form" id="productAddform" method="post" action="Front/imagesinsert" enctype="multipart/form-data" onsubmit="return myFunction();" >     
                    <!-- text input -->
                   <div class="col-md-12">&nbsp;</div>
	               <div class="col-md-12"><h2><p class="two">Personal Details</p></h2></div>
				   
                    <div class="col-md-6">
                      <label> Name</label>
                     
                      <input type="text" class="form-control" name="name" id="name" value="<?php if (!empty($sinemployee2)) echo $sinemployee2->name; ?>" placeholder="Name" <?php echo $checkdisabled; ?> >
                    </div>
					
					<div class="col-md-6">
                      <label> Father Name</label>
                     
                      <input type="text" class="form-control" name="fname" id="fname" value="<?php if (!empty($sinemployee2)) echo $sinemployee2->fname; ?>" placeholder="Father Name"  <?php echo $checkdisabled; ?> >
                    </div>
					
					<div class="col-md-6">
                      <label> Gender </label> <br/>
                     
                     <input type="radio"  name="gender" id="gender" placeholder=" Gender"  value="Male" <?php if(!empty($sinemployee2)){ if(($sinemployee2->gender)=='Male'){ echo 'checked' ; }} ?>  <?php echo $checkdisabled; ?> />  Male
	                 <input type="radio"  name="gender" id="gender" placeholder=" Gender"  value="Female" <?php if(!empty($sinemployee2)) { if(($sinemployee2->gender)=='Female'){ echo  'checked'; }} ?>  <?php echo $checkdisabled; ?> />  Female
                    </div>
					
					<div class="col-md-6">
                      <label class="control-label">Marital Status</label>
					   <select class="form-control" name="marital_status" id="marital_status" <?php echo $checkdisabled; ?> >
						   <option value="Married" <?php if(!empty($sinemployee2)){ if(($sinemployee2->marital_status)=='Married'){ echo 'selected' ; }} ?>>Married</option>
						   <option value="UnMarried" <?php if(!empty($sinemployee2)){ if(($sinemployee2->marital_status)=='UnMarried'){ echo 'selected' ; }} ?>>UnMarried</option>
					   </select>
                    </div>
					
					
					<div class="col-md-6">
                      <label> Present Address</label><span style="float:right"> <input type="checkbox" name="samedata" id="samedata" value="same" >Same  </span>
                     
                      <textarea name="address1" id="address1" class="form-control" placeholder=" Present Address" <?php echo $checkdisabled; ?> ><?php if (!empty($sinemployee2)) echo $sinemployee2->address1; ?></textarea>
                    </div>
					
					<div class="col-md-6">
                      <label> Permanent Address</label>
                     
                      <textarea name="address2" id="address2" class="form-control" placeholder=" Permanent Address" <?php echo $checkdisabled; ?> ><?php if (!empty($sinemployee2)) echo $sinemployee2->address2; ?></textarea>
                    </div>
					
					
					
					 <div class="col-md-6">
                      <label> Date of Birth</label>
                     
                      <input type="text" class="form-control date-picker" name="dob" id="dob" placeholder="Date of Birth" data-date-format="dd-mm-yyyy" value="<?php if (!empty($sinemployee2)) echo getjoindatef($sinemployee2->dob); ?>" <?php echo $checkdisabled; ?>  />
                    </div>
					
					<div class="col-md-6">
                      <label> Mobile No.</label>
                     
                      <input type="text"  name="mobile" id="mobile" placeholder=" Mobile No." class="form-control" value="<?php if (!empty($sinemployee2)) echo $sinemployee2->mobile; ?>" <?php echo $checkdisabled; ?>  />
                    </div>
					
					<div class="col-md-6">
                      <label> Email Id </label>
                     
                      <input type="text"  name="email" id="email" placeholder=" Email" class="form-control" value="<?php if (!empty($sinemployee2)) echo $sinemployee2->email; ?>" <?php echo $checkdisabled; ?>  />
                    </div>
					
					<div class="col-md-6">
                      <label> PAN </label>
                     
                      <input type="text"  name="pan" id="pan" placeholder=" PAN" class="form-control" value="<?php if (!empty($sinemployee2)) echo $sinemployee2->pan; ?>" <?php echo $checkdisabled; ?>  />
                    </div>
					
					<div class="col-md-6">
                      <label> Aadhar No. </label>
                     
                      <input type="text"  name="adhaar" id="adhaar" placeholder=" Adhaar No" class="form-control" value="<?php if (!empty($sinemployee2)) echo $sinemployee2->adhaar; ?>" <?php echo $checkdisabled; ?>  />
                    </div>
					
					

					<div class="col-md-12">&nbsp</div>
	               <div class="col-md-12"><h2><p class="two">Project Details </p></h2></div>
				   
				   
				<div class="col-md-6">
				  <label class="control-label">Designation</label>
				 
				   <input type="text"  name="designation" id="designation" placeholder="Designation" class="form-control" value="<?php if (!empty($sinemployee2)) echo $sinemployee2->designation; ?>"  disabled />
				</div>
				
				<div class="col-md-6">
				  <label class="control-label"><span class="asteriskField">
				   
				   </span> Location</label>
				 
				  <input type="text"  name="location" id="location" placeholder=" Location" class="form-control" value="<?php if (!empty($sinemployee2)) echo $sinemployee2->location; ?>" disabled  />
				</div> 
	
				<div class="col-md-6">
				  <label class="control-label"><span class="asteriskField">
				   
				   </span>Project Name</label>
				 
				  <input type="text"  name="project" id="project" placeholder=" Project Name" class="form-control" value="<?php if (!empty($sinemployee2)) echo $sinemployee2->project; ?>"  disabled />
				</div>
    
				
    
				<div class="col-md-6">
				  <label class="control-label">Project Head</label>
				 
				   <input type="text"  name="project_head" id="project_head" placeholder="Project Head" class="form-control" value="<?php if (!empty($sinemployee2)) echo $sinemployee2->project_head; ?>" disabled />
				</div>
				<div class="col-md-6">
				  <label class="control-label"><span class="asteriskField">
				   
				   </span> 	Joining Date</label>
				 
				  <input type="text" class=" form-control date-picker" name="join_date" id="join_date" placeholder=" Joining Date" data-date-format="dd-mm-yyyy" value="<?php if (!empty($sinemployee2)) echo edgetjoindate($sinemployee2->join_date); ?>"  disabled  />
				</div>
				
				<div class="col-md-6">
				  <label class="control-label"><span class="asteriskField">
				   
				   </span> 	Resignation Date</label>
				 
				  <input type="text" class=" form-control date-picker" name="resignation_date" id="resignation_date" placeholder=" Resignation Date" data-date-format="dd-mm-yyyy" value="<?php if (!empty($sinemployee2)) echo edgetreginedate($sinemployee2->resignation_date); ?>" disabled  />
				</div>
	
			<div class="col-md-12">&nbsp</div>
			<div class="col-md-12"><h2><p class="two">Bank  Details </p></h2></div>
			<div class="col-md-6">
			  <label class="control-label">Bank Name</label>
				 
		   <input type="text"  name="bankname" id="bankname" placeholder="Bank Name" class="form-control" value="<?php if (!empty($sinemployee2)) echo $sinemployee2->bankname; ?>" <?php echo $checkdisabled; ?> />
		</div>
	
	
		<div class="col-md-6">
		  <label class="control-label"><span class="asteriskField">
		   
		   </span> 	Account Number</label>
		 
		  <input type="text" class=" form-control" name="account_number" id="account_number" placeholder=" Account Number"  value="<?php if (!empty($sinemployee2)) echo $sinemployee2->account_number; ?>"  <?php echo $checkdisabled; ?> />
		</div>
		<div class="col-md-6">
		  <label class="control-label">Account Holder Name </label>
		 <input type="text"  name="account_holder_name" id="account_holder_name" placeholder="Account Holder Name" class="form-control" value="<?php if (!empty($sinemployee2)) echo $sinemployee2->account_holder_name; ?>" <?php echo $checkdisabled; ?> />
		 
		</div>
		<div class="col-md-6">
		  <label class="control-label">	IFSC Code</label>
		 
		   <input type="text"  name="ifsc" id="ifsc" placeholder="IFSC Code" class="form-control" value="<?php if (!empty($sinemployee2)) echo $sinemployee2->ifsc; ?>" <?php echo $checkdisabled; ?> />
		</div>
	
	
		<div class="col-md-6">
		  <label class="control-label"><span class="asteriskField">
		   
		   </span> Branch</label>
		 
		  <input type="text" class="form-control" name="branch" id="branch" placeholder=" Branch"  value="<?php if (!empty($sinemployee2)) echo $sinemployee2->branch; ?>"  <?php echo $checkdisabled; ?> />
		</div>
		<div class="col-md-6">
		  <label class="control-label">	Esic Number</label>
		 
		   <input type="text"  name="esinumber" id="esinumber" placeholder="Esic Number" class="form-control" value="<?php if (!empty($sinemployee2)) echo $sinemployee2->esinumber; ?>" <?php echo $checkdisabled; ?> />
		</div>
	
		<div class="col-md-6">
		  <label class="control-label"><span class="asteriskField">
		   
		   </span> UAN</label>
		 
		  <input type="text" class="form-control" name="uan" id="uan" placeholder=" UAN"  value="<?php if (!empty($sinemployee2)) echo $sinemployee2->uan; ?>"  <?php echo $checkdisabled; ?> />
		</div>
		<div class="col-md-6">
		  <label class="control-label">	PF Account Number</label>
		 
		   <input type="text"  name="pfacc_number" id="pfacc_number" placeholder="Pfacc Number" class="form-control" value="<?php if (!empty($sinemployee2)) echo $sinemployee2->pfacc_number; ?>"  <?php echo $checkdisabled; ?> />
		</div>
	
		<div class="col-md-6">
		  <label class="control-label"><span class="asteriskField">
		   
		   </span> Insurance Policy</label>
		 
		  <input type="text" class="form-control" name="insurance_policy" id="insurance_policy" placeholder=" Insurance Policy"  value="<?php if (!empty($sinemployee2)) echo $sinemployee2->insurance_policy; ?>" <?php echo $checkdisabled; ?>  />
		</div>
		<div class="col-md-6">
		  <label class="control-label">	Nominee Name</label>
		 
		   <input type="text"  name="nominee" id="nominee" placeholder="Nominee Name" class="form-control" value="<?php if (!empty($sinemployee2)) echo $sinemployee2->nominee; ?>" <?php echo $checkdisabled; ?> />
		</div>
	
	
		
		<div class="col-md-12">&nbsp;</div>
		<div class="col-md-12"><h2><p class="two">Salary Details </p></h2></div>
		<div class="col-md-6">
		  <label class="control-label">	Basic</label>
		 
		   <input type="text"  name="basic" id="basic" placeholder="Basic" class="form-control" value="<?php if (!empty($sinemployee2)) echo $sinemployee2->basic; ?>" disabled />
		</div>
	
	
		<div class="col-md-6">
		  <label class="control-label"><span class="asteriskField">
		   
		   </span> HRA</label>
		 
		  <input type="text" class="form-control" name="hra" id="hra" placeholder=" HRA"  value="<?php if (!empty($sinemployee2)) echo $sinemployee2->hra; ?>"  disabled />
		</div>
		<div class="col-md-6">
		  <label class="control-label">	Medical Allowance</label>
		 
		   <input type="text"  name="medical" id="medical" placeholder="Medical" class="form-control" value="<?php if (!empty($sinemployee2)) echo $sinemployee2->medical; ?>" disabled />
		</div>
	
	
		<div class="col-md-6">
		  <label class="control-label"><span class="asteriskField">
		   
		   </span> Conveyance</label>
		 
		  <input type="text" class="form-control" name="conveyance" id="conveyance" placeholder=" Conveyance"  value="<?php if (!empty($sinemployee2)) echo $sinemployee2->conveyance; ?>" disabled  />
		</div>
		<div class="col-md-6">
		  <label class="control-label">	Special Allowance</label>
		 
		   <input type="text"  name="special_allowance" id="special_allowance" placeholder="Special Allowance" class="form-control" value="<?php if (!empty($sinemployee2)) echo $sinemployee2->special_allowance; ?>" disabled />
		</div>
	
	
		<div class="col-md-6">
		  <label class="control-label"><span class="asteriskField">
		   
		   </span> Gross Pm</label>
		 
		  <input type="text" class="form-control" name="gross_pm" id="gross_pm" placeholder=" Gross Pm"  value="<?php if (!empty($sinemployee2)) echo $sinemployee2->gross_pm; ?>"  disabled />
		</div>
		
		
		<div class="col-md-6">
		  <label class="control-label">Employment Status</label>
		   <select class="form-control" name="employment_status" id="employment_status" disabled>
			   <option value="1" <?php if(!empty($sinemployee2)){ if(($sinemployee2->employment_status)=='1'){ echo 'selected' ; }} ?>>Active</option>
			   <option value="0" <?php if(!empty($sinemployee2)){ if(($sinemployee2->employment_status)=='0'){ echo 'selected' ; }} ?>>Inactive</option>
		   </select>
		</div>
	
	
	<div class="col-md-6">
      <label class="control-label"><span class="asteriskField">
       
       </span> &nbsp;</label>
     
	  
    </div>
                    
                   <div class="col-md-12">&nbsp</div>
	
	
	
                
				  
				  
				   <!--------------------Design For File section Start ---------------------------->
		
         
          <input type="hidden" name="backup_upload_document" id="backup_upload_document" value="<?php if(!empty($scanimage->upload_document)) echo htmlspecialchars( $scanimage->upload_document) ?>">
						<input type="hidden" name="backup_cheque_cancel" id="backup_cheque_cancel" value="<?php if(!empty($scanimage->cheque_cancel))echo htmlspecialchars( $scanimage->cheque_cancel) ?>">
						<input type="hidden" name="backup_cheque_pan" id="backup_cheque_pan" value="<?php if(!empty($scanimage->cheque_pan)) echo htmlspecialchars( $scanimage->cheque_pan) ?>">
						<input type="hidden" name="backup_address_proof" id="backup_address_proof" value="<?php if(!empty($scanimage->address_proof)) echo htmlspecialchars($scanimage->address_proof) ?>">
						<input type="hidden" name="backup_signature" id="backup_signature" value="<?php if(!empty($scanimage->signature)) echo htmlspecialchars($scanimage->signature) ?>">
						<input type="hidden" name="portal_id" id="portal_id" value="<?php if(!empty($empinfo->portal_id)) echo htmlspecialchars($empinfo->portal_id) ?>">
						<input type="hidden" name="userdetailsID" id="userdetailsID" value="<?php if(!empty($scanimage->id)) echo htmlspecialchars($scanimage->id ) ?>">
						<input type="hidden" name="employee_ID" id="employee_ID" value="<?php if(!empty($result['employee_ID'])) echo htmlspecialchars($result['employee_ID']) ?>">
							 
		 <div class="col-md-12">
		  
            <div class="col-md-6">
				<label class="control-label no-padding-right" for="form-field-1"> Upload Profile Image (must be jpg,png)
				<?php if(!empty($scanimage->upload_document)) : ?>
				
				   <img src="<?php echo $this->config->item('base_url');?>assets/images/tickp.png">
				   <?php
				   endif;
				    ?>
		       <span class="asteriskField">
			    *
			   </span></label>
			</div>
			
			<div class="col-md-6">
			 <input type="file"  name="upload_document" id="upload_document" class="col-xs-10 col-sm-5" value="" />
			
			</div>
			
         </div>
		 
        
		 <div class="col-md-12">
            <div class="col-md-6">
				<label class="control-label no-padding-right" for="form-field-1"> Upload Scanned Cancelled Cheque(must be pdf)
				<?php if(!empty($scanimage->cheque_cancel)) : ?>
				
				   <img src="<?php echo $this->config->item('base_url');?>assets/images/tickp.png">
				   <?php
				   endif;
				    ?>
		       <span class="asteriskField">
			    *
			   </span></label>
			</div>
			
			<div class="col-md-6">
			 <input type="file"  name="cheque_cancel" id="cheque_cancel" class="col-xs-10 col-sm-5" value="" />
			</div>
		</div>
		
		  <div class="col-md-12">
            <div class="col-md-6">
				<label class="control-label no-padding-right" for="form-field-1"> Upload Scanned PAN Card(must be pdf)
				<?php if(!empty($scanimage->cheque_pan)) : ?>
				
				   <img src="<?php echo $this->config->item('base_url');?>assets/images/tickp.png">
				   <?php
				   endif;
				    ?>
		       <span class="asteriskField">
			    *
			   </span></label>
			</div>
			
			<div class="col-md-6">
			  <input type="file"  name="cheque_pan" id="cheque_pan" class="col-xs-10 col-sm-5" value="" />
			</div>
		  </div>	
        
		 
		 

		 <div class="col-md-12">
            <div class="col-md-6">
				<label class="control-label no-padding-right" for="form-field-1"> Upload Scanned Addhar Id Proof(must be pdf)
				<?php if(!empty($scanimage->address_proof)) : ?>
				
				   <img src="<?php echo $this->config->item('base_url');?>assets/images/tickp.png">
				   <?php
				   endif;
				    ?>
		       <span class="asteriskField">
			    *
			   </span></label>
			</div>
			
			<div class="col-md-6">
			 <input type="file"  name="address_proof" id="address_proof" class="col-xs-10 col-sm-5" value="" />
			</div>
		 <div>
     
		 <div class="col-md-12">
            <div class="col-md-6">
				<label class="control-label no-padding-right" for="form-field-1"> &nbsp;&nbsp;&nbsp;Upload your CV( must be pdf or docx,doc )
				<?php if(!empty($scanimage->signature)) : ?>
				
				
				
				   <img src="<?php echo $this->config->item('base_url');?>assets/images/tickp.png">
				   <?php
				   endif;
				    ?>
					<?php if(!empty($scanimage->signature)) { ?>
				
				<input type="hidden" name="signature_cv" id="signature_cv" value="<?php echo $scanimage->signature; ?>">
				<?php
					}
					else{
					?>
					<input type="hidden" name="signature_cv" id="signature_cv" value="">
					<?php
					}
					?>
		       <span class="asteriskField">
			    *
			   </span></label>
			</div>
			
			<div class="col-md-6">
			 <input type="file"  name="signature" id="signature" class="col-xs-10 col-sm-5" value="" />
			</div>
			</div>
			<div class="col-md-12">&nbsp;</div>
			<div class="col-md-12">&nbsp;</div>
			<?php
		  if(!empty(!empty($sinemployee2))){
		   $downloadprofile=getdownloadimage($sinemployee2->employee_ID);	  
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
			<div class="col-md-12">&nbsp;</div>
			<div class="col-md-12">&nbsp;</div>
			<div class="col-md-12">Term And Condition &nbsp;<input type="checkbox" id="checked_by_user" name="checked_by_user" value="1" <?php if(!empty($downloadprofile->signature)){ echo 'checked'; }?>><p> I hereby declare that the details furnished above are true and correct to the best of my knowledge and belief and I undertake to inform you of any changes therein, immediately. In case any of the above information is found to be false or untrue or misleading or misrepresenting, I am aware that I may be held liable for it.</p></div>
		 
		 
		 <div class="clearfix form-actions">
										<div class="col-md-offset-4 col-md-8">
											<button class="btn btn-info productsubmit" type="submit">
												<i class="ace-icon fa fa-check bigger-110 "></i>
												Submit
											</button>

											&nbsp; &nbsp; &nbsp;
											<button class="btn" type="reset" onclick="pageleave()">
												<i class="ace-icon fa fa-undo bigger-110"></i>
												<a href="<?php echo $this->config->item('base_url')?>employee_attendance">Back</a>
											</button>
										</div>
									</div>
		                  </form>
		  <!-----------Design For File Section End ----------------->
				  
				  
				  
				  
				  
				  
                </div><!-- /.box-body -->
              </div><!-- /.box -->
			  
            </div><!--/.col (right) -->
          </div>   <!-- /.row -->
	</section><!-- content -->
</div>

 <div class="clearfix">&nbsp;</div>
 <p>&nbsp;</p>
  <div class="clearfix">&nbsp;</div>   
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
		  function myFunction(){
			  
			 if ($("#checked_by_user").prop("checked")){
				 
			  var signature=$("#signature_cv").val();
			  var cvpdf=$("#signature").val();
			  //alert(cvpdf);
             if(signature!="" || cvpdf!=""){
              //alert(signature);				 
             
			 return true;
			 
			 }
			 else{
				 
				 alert("Please at least enter your cv");
				 
				 return false;
			 }
			 
			}else{
				
				alert("Please check your term and condition");
				return false;
			} 
			
			
		  }
		  </script>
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
			<script>
			  function pageleave(){
				  window.location.href='<?php $this->config->item('base_url')?>employee_attendance';
			  }
			  </script>