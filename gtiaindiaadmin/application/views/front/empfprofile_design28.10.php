<link href="<?php echo $this->config->item('base_url');?>assets/front/css/bootstrap.min.css" rel="stylesheet">
<link href="<?php echo $this->config->item('base_url');?>assets/front/css/bootstrap-datepicker.css" rel="stylesheet">
<style>
.asteriskField{
	
	color : #dd0000;
	
}
</style>
<script src="<?php echo $this->config->item('base_url');?>assets/front/js/jquery.js"></script>
<script src="<?php echo $this->config->item('base_url');?>assets/front/js/bootstrap.min.js"></script>
<script src="<?php echo $this->config->item('base_url');?>assets/front/js/jquery.min.js"></script>
<script src="<?php echo $this->config->item('base_url');?>assets/front/js/bootstrap-datepicker.js"></script> 
<?php

$result = $this->session->userdata('user_logged_in');
//$empinfo=sinempinfo($result['employee_ID']); // This function comes from empinfo helper
 $empinfo=sinempinfo($result['employee_ID']);
 $scanimage=scanimageDetailsEmp($result['employee_ID']);
?>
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
                 
                    <!-- text input -->
                 <br>
	               <div class="col-md-12 row row-grid"><p class="two">Employee  Details Section</p></div>
				   <?php if(!empty($scanimage->upload_document)) : ?>
				   <div class="row row-grid">
			  <div class="col-sm-3"><img src="<?php echo $this->config->item('base_url');?>assets/upload_document/<?php echo $scanimage->upload_document;  ?>" width="150" height="150"></div>
			  <div class="col-sm-3">&nbsp</div>
			  <div class="col-sm-3">&nbsp</div>
			  <div class="col-sm-3">&nbsp</div>
			 </div>
				 <?php
				   endif;
				    ?>   
             <div class="row row-grid">
			  <div class="col-sm-3">Name</div>
			  <div class="col-sm-3"><?php echo $empinfo->name; ?></div>
			  <div class="col-sm-3">Father Name</div>
			  <div class="col-sm-3"><?php echo $empinfo->fname; ?></div>
			 </div>
			 
			<div class="row row-grid">
			  <div class="col-sm-3">Dob</div>
			  <div class="col-sm-3"><?php echo $empinfo->dob; ?></div>
			  <div class="col-sm-3">Gender</div>
			  <div class="col-sm-3"><?php echo $empinfo->gender; ?></div>
			</div>
			
			<div class="row row-grid">
			  <div class="col-sm-3">Marital Status</div>
			  <div class="col-sm-3"><?php echo $empinfo->marital_status; ?></div>
			  <div class="col-sm-3">Address1</div>
			  <div class="col-sm-3"><?php echo $empinfo->address1; ?></div>
			</div>
			
			<div class="row row-grid">
			  <div class="col-sm-3">Address2</div>
			  <div class="col-sm-3"><?php echo $empinfo->address2; ?></div>
			  <div class="col-sm-3">Mobile</div>
			  <div class="col-sm-3"><?php echo $empinfo->mobile; ?></div>
			</div>
			
			<div class="row row-grid">
			  <div class="col-sm-3">Email</div>
			  <div class="col-sm-3"><?php echo $empinfo->email; ?></div>
			  <div class="col-sm-3">Pan</div>
			  <div class="col-sm-3"><?php echo $empinfo->pan; ?></div>
			</div>
			
			<div class="row row-grid">
			  <div class="col-sm-3">Adhaar</div>
			  <div class="col-sm-3"><?php echo $empinfo->adhaar; ?></div>
			  <div class="col-sm-3">Project</div>
			  <div class="col-sm-3"><?php echo $empinfo->project; ?></div>
			</div>
			
			<div class="row row-grid">
			  <div class="col-sm-3">Designation</div>
			  <div class="col-sm-3"><?php echo $empinfo->designation; ?></div>
			  <div class="col-sm-3">Location</div>
			  <div class="col-sm-3"><?php echo $empinfo->location; ?></div>
			</div>


			<div class="row row-grid">
			  <div class="col-sm-3">Project Head</div>
			  <div class="col-sm-3"><?php echo $empinfo->project_head; ?></div>
			  <div class="col-sm-3">join Date</div>
			  <div class="col-sm-3"><?php echo $empinfo->join_date; ?></div>
			</div>
			
			<div class="row row-grid">
			  <div class="col-sm-3">Bankname</div>
			  <div class="col-sm-3"><?php echo $empinfo->bankname; ?></div>
			  <div class="col-sm-3">Account Number</div>
			  <div class="col-sm-3"><?php echo $empinfo->account_number; ?></div>
			</div>
			
			<div class="row row-grid">
			  <div class="col-sm-3">Ifsc</div>
			  <div class="col-sm-3"><?php echo $empinfo->ifsc; ?></div>
			  <div class="col-sm-3">Branch</div>
			  <div class="col-sm-3"><?php echo $empinfo->branch; ?></div>
			</div>


			<div class="row row-grid">
			  <div class="col-sm-3">Esinumber</div>
			  <div class="col-sm-3"><?php echo $empinfo->esinumber; ?></div>
			  <div class="col-sm-3">Uan</div>
			  <div class="col-sm-3"><?php echo $empinfo->uan; ?></div>
			</div>
			
			
			<div class="row row-grid">
			  <div class="col-sm-3">Pfacc Number</div>
			  <div class="col-sm-3"><?php echo $empinfo->pfacc_number; ?></div>
			  <div class="col-sm-3">Insurance Policy</div>
			  <div class="col-sm-3"><?php echo $empinfo->insurance_policy; ?></div>
			</div>
			
			<div class="row row-grid">
			  <div class="col-sm-3">Nominee</div>
			  <div class="col-sm-3"><?php echo $empinfo->nominee; ?></div>
			  <div class="col-sm-3">Password</div>
			  <div class="col-sm-3"><?php echo $empinfo->password; ?></div>
			</div>

			<div class="row row-grid">
			  <div class="col-sm-3">Resignation Date</div>
			  <div class="col-sm-3"><?php echo $empinfo->resignation_date; ?></div>
			  <div class="col-sm-3">Account Holder Name	</div>
			  <div class="col-sm-3"><?php echo $empinfo->account_holder_name; ?></div>
			</div>
			
			<div class="row row-grid">
			  <div class="col-sm-3">Basic</div>
			  <div class="col-sm-3"><?php echo $empinfo->basic; ?></div>
			  <div class="col-sm-3">Incentive</div>
			  <div class="col-sm-3"><?php echo $empinfo->incentive; ?></div>
			</div>
			
			<div class="row row-grid">
			  <div class="col-sm-3">Hra</div>
			  <div class="col-sm-3"><?php echo $empinfo->hra; ?></div>
			  <div class="col-sm-3">Medical</div>
			  <div class="col-sm-3"><?php echo $empinfo->medical; ?></div>
			</div>


			<div class="row row-grid">
			  <div class="col-sm-3">Conveyance</div>
			  <div class="col-sm-3"><?php echo $empinfo->conveyance; ?></div>
			  <div class="col-sm-3">Special Allowance</div>
			  <div class="col-sm-3"><?php echo $empinfo->special_allowance; ?></div>
			</div>
			
			<div class="row row-grid">
			  <div class="col-sm-3">Gross Pm</div>
			  <div class="col-sm-3"><?php echo $empinfo->gross_pm; ?></div>
			  <div class="col-sm-3">Created On</div>
			  <div class="col-sm-3"><?php echo $empinfo->created_on; ?></div>
			</div>
			
			<div class="row row-grid">
			  <div class="col-sm-3">Employment Status</div>
			  <div class="col-sm-3"><?php echo $empinfo->employment_status; ?></div>
			  
			</div>
			
			
			 <br/><br/><br/>
		  
		  <!--------------------Design For File section Start ---------------------------->
		<form class="form-horizontal" data-toggle="validator" role="form" id="productAddform" method="post" action="Front/imagesinsert" enctype="multipart/form-data" > 
         
          <input type="hidden" name="backup_upload_document" id="backup_upload_document" value="<?php if(!empty($scanimage->upload_document)) echo htmlspecialchars( $scanimage->upload_document) ?>">
						<input type="hidden" name="backup_cheque_cancel" id="backup_cheque_cancel" value="<?php if(!empty($scanimage->cheque_cancel))echo htmlspecialchars( $scanimage->cheque_cancel) ?>">
						<input type="hidden" name="backup_cheque_pan" id="backup_cheque_pan" value="<?php if(!empty($scanimage->cheque_pan)) echo htmlspecialchars( $scanimage->cheque_pan) ?>">
						<input type="hidden" name="backup_address_proof" id="backup_address_proof" value="<?php if(!empty($scanimage->address_proof)) echo htmlspecialchars($scanimage->address_proof) ?>">
						<input type="hidden" name="backup_signature" id="backup_signature" value="<?php if(!empty($scanimage->signature)) echo htmlspecialchars($scanimage->signature) ?>">
						<input type="hidden" name="portal_id" id="portal_id" value="<?php if(!empty($empinfo->portal_id)) echo htmlspecialchars($empinfo->portal_id) ?>">
						<input type="hidden" name="userdetailsID" id="userdetailsID" value="<?php if(!empty($scanimage->id)) echo htmlspecialchars($scanimage->id ) ?>">
						<input type="hidden" name="employee_ID" id="employee_ID" value="<?php if(!empty($result['employee_ID'])) echo htmlspecialchars($result['employee_ID']) ?>">
							 
		 <div class="col-md-12">
		  
            <div class="col-sm-4">
				<label class="control-label no-padding-right" for="form-field-1"> Upload Profile Image
				<?php if(!empty($scanimage->upload_document)) : ?>
				
				   <img src="<?php echo $this->config->item('base_url');?>assets/images/tick.png">
				   <?php
				   endif;
				    ?>
		       <span class="asteriskField">
			    *
			   </span></label>
			</div>
			
			<div class="col-sm-6">
			 <input type="file"  name="upload_document" id="upload_document" class="col-xs-10 col-sm-5" value="" />
			
			</div>
			
         </div>
		 
        
		 <div class="col-md-12">
            <div class="col-sm-4">
				<label class="control-label no-padding-right" for="form-field-1"> Upload Scanned Cancelled Cheque
				<?php if(!empty($scanimage->cheque_cancel)) : ?>
				
				   <img src="<?php echo $this->config->item('base_url');?>assets/images/tick.png">
				   <?php
				   endif;
				    ?>
		       <span class="asteriskField">
			    *
			   </span></label>
			</div>
			
			<div class="col-sm-6">
			 <input type="file"  name="cheque_cancel" id="cheque_cancel" class="col-xs-10 col-sm-5" value="" />
			</div>
		</div>
		
		  <div class="col-md-12">
            <div class="col-sm-4">
				<label class="control-label no-padding-right" for="form-field-1"> Upload Scanned PAN Card
		       <span class="asteriskField">
			    *
			   </span></label>
			</div>
			
			<div class="col-sm-6">
			  <input type="file"  name="cheque_pan" id="cheque_pan" class="col-xs-10 col-sm-5" value="" />
			</div>
		  </div>	
        
		 
		 

		 <div class="col-md-12">
            <div class="col-sm-4">
				<label class="control-label no-padding-right" for="form-field-1"> Upload Scanned Addhar Id Proof
		       <span class="asteriskField">
			    *
			   </span></label>
			</div>
			
			<div class="col-sm-6">
			 <input type="file"  name="address_proof" id="address_proof" class="col-xs-10 col-sm-5" value="" />
			</div>
		 <div>
     
		 <div class="col-md-12">
            <div class="col-sm-4">
				<label class="control-label no-padding-right" for="form-field-1"> Upload Scanned Signature( Must be jpg or png and maximum file size maximum 30 kb or file dimension (width=150px and height=50px))
		       <span class="asteriskField">
			    *
			   </span></label>
			</div>
			
			<div class="col-sm-6">
			 <input type="file"  name="signature" id="signature" class="col-xs-10 col-sm-5" value="" />
			</div>
		 <div>
		 
		 <div class="clearfix form-actions">
										<div class="col-md-offset-4 col-md-8">
											<button class="btn btn-info productsubmit" type="submit">
												<i class="ace-icon fa fa-check bigger-110 "></i>
												Submit
											</button>

											&nbsp; &nbsp; &nbsp;
											<button class="btn" type="reset">
												<i class="ace-icon fa fa-undo bigger-110"></i>
												Reset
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
