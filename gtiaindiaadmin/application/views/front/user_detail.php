<?php
$result = $this->session->userdata('user_logged_in');
/*
echo "<pre>";
print_r($result);
echo "</pre>";*/
?>
<style>
.asteriskField{
	
	color : #dd0000;
	
}
</style>
<div class="row">
		<div class="col-sm-2">&nbsp;</div>
			<div class="col-sm-2"> &nbsp;</div>
			<div class="col-sm-2">&nbsp;</div>
			<div class="col-sm-2">&nbsp;</div>
		    <div class="col-sm-2">&nbsp;</div>
			<div class="col-sm-2"> <p class="login button"> 
           <!-- <button type="button" class="btn btn-primary" id="invigiadd" style="font-size:24px;">Back</button>     -->                  
								</p></div>
		</div>
 <div class="container" style="background-color:#FFFFFF">
			<div class="row">
			<div class="col-sm-4">&nbsp;</div>
			<div class="col-sm-4" style="color:#000000; font-size:24px; font-family:Calibri">  Welcome <?php if(!empty($result)) echo $result['username']; ?> </div>
			<div class="col-sm-4" style="color:#000000; font-size:24px; font-family:Calibri">Your RTNS Id(<?php if(!empty($result)) echo $result['unique_id']; ?>)</div>
			<!--<div class="col-sm-3">&nbsp;</div>-->
			</div>
	     <div class="row">
			<div class="col-sm-3">&nbsp;</div>
			<div class="col-sm-3"> &nbsp;</div>
			<div class="col-sm-3">&nbsp;</div>
			<div class="col-sm-3">&nbsp;</div>
			</div>
			
			 <div class="row">
			<div class="col-sm-3">&nbsp;</div>
			<div class="col-sm-3"> &nbsp;</div>
			<div class="col-sm-3">&nbsp;</div>
			<form name="matching_Form" id="matching_Form" action="<?php echo $this->config->item('base_url'); ?>front/pdf_download1" method="post" target="_blank">
             <input type="hidden" name="tcsid" id="tcsid" value="<?php if(!empty($result)) echo $result['id']; ?>" />
            
			<div class="col-sm-3"><button type="submit" class="btn btn-success">Download Contract Document</button></div>
			</form>
			</div>
			<!--<div class="row">
			
			<div class="col-sm-4">&nbsp;</div>
			<div class="col-sm-4">
			
															  
															<div class="alert alert-success">
																<button type="button" class="close" data-dismiss="alert">
																	<i class="ace-icon fa fa-times"></i>
																</button>

																<strong>
																	<i class="ace-icon fa fa-check"></i>
																	Well done!
																</strong>

																	You have successfully uploaded your document.
																<br />
															</div>
															
															 
														
															

															<div class="alert alert-danger ">
															
															<button type="button" class="close" data-dismiss="alert">
																	<i class="ace-icon fa fa-times"></i>
																</button>

																<strong>
																	
																	
																</strong>

																
																
																
															</div>
															
															

															
															
															 
															  </div>
															  
															  <div class="col-sm-4">&nbsp;</div>
															  
															  <div class="col-sm-4">&nbsp;</div>
			</div>-->
			
			
			
			<form class="form-horizontal" data-toggle="validator" role="form" id="productAddform" method="post" 
			enctype="multipart/form-data" action="<?php $this->config->item('base_url');?>Insertuser">
			<input type="hidden" name="backup_mumbaiid" id="backup_mumbaiid" value="<?php echo $result['id'] ?>">
						
			        <?php
						if(empty($scanimage->unique_id)){
						
						?>	
						<input type="hidden" name="backup_upload_document" id="backup_upload_document" value="">
						<input type="hidden" name="backup_cheque_cancel" id="backup_cheque_cancel" value="">
						<input type="hidden" name="backup_cheque_pan" id="backup_cheque_pan" value="">
						<input type="hidden" name="backup_address_proof" id="backup_address_proof" value="">
						<input type="hidden" name="backup_signature" id="backup_signature" value="">
						<input type="hidden" name="backup_uniqueid" id="backup_uniqueid" value="<?php if(!empty($result)) echo $result['unique_id']; ?>">
						<input type="hidden" name="backup_account_num" id="backup_account_num" value="<?php if(!empty($mumbai)) echo $mumbai->account_num; ?>">
						
						
						<?php
						
						}
						?>	
						
						<?php
						if(!empty($scanimage->unique_id)){
						
						?>	
						<input type="hidden" name="backup_upload_document" id="backup_upload_document" value="<?php echo $scanimage->upload_document ?>">
						<input type="hidden" name="backup_cheque_cancel" id="backup_cheque_cancel" value="<?php echo $scanimage->cheque_cancel ?>">
						<input type="hidden" name="backup_cheque_pan" id="backup_cheque_pan" value="<?php echo $scanimage->cheque_pan ?>">
						<input type="hidden" name="backup_address_proof" id="backup_address_proof" value="<?php echo $scanimage->address_proof ?>">
						<input type="hidden" name="backup_signature" id="backup_signature" value="<?php echo  $scanimage->signature ?>">
						<input type="hidden" name="mode" id="mode" value="editdocument">
						<input type="hidden" name="userdetailsID" id="userdetailsID" value="<?php  echo  $scanimage->id ?>">
						<input type="hidden" name="backup_uniqueid" id="backup_uniqueid" value="<?php  echo $scanimage->unique_id ?>">
						<input type="hidden" name="backup_account_num" id="backup_account_num" value="<?php  echo $mumbai->account_num ?>">
						
						
						<?php
						
						}
						?>		
						
						
						
						
						<div class="space-4"></div>
									
									
									<div class="form-group">
										<label class="col-sm-4 control-label no-padding-right" for="form-field-1"> Unique Id
<span class="asteriskField">
      *
       </span></label>

										<div class="col-sm-4">
										<div class="clearfix">
<input type="text"  name="unique_id" id="unique_id" placeholder="Unique Id" class="col-xs-10 col-sm-5" value="<?php if(!empty($mumbai)) echo $mumbai->unique_id; ?>" disabled="disabled" />
										</div>
										</div>
										<div class="col-sm-4">&nbsp;</div>
									</div>
									
									
														
									
									
									
									<div class="space-4"></div>
									
									<div class="form-group">
										<label class="col-sm-4 control-label no-padding-right" for="form-field-1">  Name
<span class="asteriskField">
      *
       </span></label>

										<div class="col-sm-4">
										<div class="clearfix">
						<input type="text"  name="name" id="name" placeholder="Name" class="col-xs-10 col-sm-5" value="<?php if(!empty($mumbai)) echo $mumbai->name; ?>"  />
										</div>
										</div>
										<div class="col-sm-4">&nbsp;</div>
									</div>
									
									<div class="space-4"></div>
									
									<div class="form-group">
										<label class="col-sm-4 control-label no-padding-right" for="form-field-1"> Desgnation
<span class="asteriskField">
     *
       </span></label>

										<div class="col-sm-4">
										<div class="clearfix">
		<input type="text"  name="desgnation" id="desgnation" placeholder="Desgnation" class="col-xs-10 col-sm-5" value="<?php if(!empty($mumbai)) echo $mumbai->desgnation; ?>"  />
										</div>
										</div>
										<div class="col-sm-4">&nbsp;</div>
									</div>
									
									<div class="space-4"></div>
									
									<div class="space-4"></div>
									<div class="form-group" id="fromdate">
										<label class="col-sm-4 control-label no-padding-right" for="form-field-1"> Father Name
										<span class="asteriskField">
     *
       </span>
  </label>

										<div class="col-sm-4">
										<div class="clearfix">
	<input class="col-xs-10 col-sm-5" id="f_name" type="text" name="f_name"  value="<?php if(!empty($mumbai)){ echo $mumbai->f_name;}?>" 
	 placeholder="Father Name" />
																	
																</div>

										</div>
										<div class="col-sm-5">&nbsp;</div>
										
									</div>
									
									<div class="space-4"></div>
									
									
									<div class="form-group">
										<label class="col-sm-4 control-label no-padding-right" for="form-field-1">  Address


<span class="asteriskField">
        *
       </span></label>

										<div class="col-sm-4">
										<div class="clearfix">
											<textarea name="address" id="address" ><?php if(!empty($mumbai)) echo $mumbai->address; ?></textarea>
										</div>
										</div>
										
										<div class="col-sm-4">&nbsp;</div>
									</div>
									<div class="space-4"></div>
									
									<div class="form-group">
										<label class="col-sm-4 control-label no-padding-right" for="form-field-1"> City Name

<span class="asteriskField">
         *
       </span></label>

										<div class="col-sm-4">
										<div class="clearfix">
<input type="text"  name="city_name" id="city_name" placeholder=" City Name" class="col-xs-10 col-sm-5" value="<?php if(!empty($mumbai)) echo $mumbai->city_name; ?>"   />



										</div>
										</div>
										<div class="col-sm-4">&nbsp;</div>
									</div>
									
									<div class="space-4"></div>
									
									<div class="form-group">
										<label class="col-sm-4 control-label no-padding-right" for="form-field-1"> Center Name

<span class="asteriskField">
        *
       </span></label>

										<div class="col-sm-4">
										<div class="clearfix">
											<input type="text"  name="center_name" id="center_name" placeholder="Center Name" 
											class="col-xs-10 col-sm-5" value="<?php if(!empty($mumbai)) echo $mumbai->center_name; ?>"  />


										</div>
										</div>
										<div class="col-sm-4">&nbsp;</div>
									</div>
									
									<div class="space-4"></div>
									
									<div class="form-group">
										<label class="col-sm-4 control-label no-padding-right" for="form-field-1"> Mobile Number
<span class="asteriskField">
        *
       </span></label>

										<div class="col-sm-4">
										<div class="clearfix">
											<input type="text"  name="mobile_num" id="mobile_num" placeholder="Mobile number


" class="col-xs-10 col-sm-5" value="<?php if(!empty($mumbai)) echo $mumbai->mobile_num; ?>"  />
										</div>
										</div>
										<div class="col-sm-4">&nbsp;</div>
									</div>
									
									
									
									<div class="space-4"></div>
									
									
									
									<div class="space-4"></div>
									
									<div class="form-group">
										<label class="col-sm-4 control-label no-padding-right" for="form-field-1"> Pan Number



<span class="asteriskField">
     <!--    *-->
       </span></label>

										<div class="col-sm-4">
										<div class="clearfix">
											<input type="text"  name="pan" id="pan" placeholder="Pan Number





" class="col-xs-10 col-sm-5" value="<?php if(!empty($mumbai)) echo $mumbai->pan; ?>"  />
										</div>
										</div>
										<div class="col-sm-4">&nbsp;</div>
									</div>
									<div class="space-4"></div>
									
									<div class="form-group">
										<label class="col-sm-4 control-label no-padding-right" for="form-field-1"> Bank Name



<span class="asteriskField">
        *
       </span></label>

										<div class="col-sm-4">
										<div class="clearfix">
											<input type="text"  name="bank_name" id="bank_name" placeholder="Bank Name





" class="col-xs-10 col-sm-5" value="<?php if(!empty($mumbai)) echo $mumbai->bank_name; ?>"    />
										</div>
										</div>
										<div class="col-sm-4">&nbsp;</div>
									</div>
									
									<div class="space-4"></div>
									
									
									<?php
									if(!empty($mumbai->account_num)&& !empty($scanimage->unique_id)){
									?>
									<div class="form-group">
										<label class="col-sm-4 control-label no-padding-right" for="form-field-1"> Account Number




<span class="asteriskField">
     
       </span></label>

										<div class="col-sm-4">
										<div class="clearfix">

	<input type="text"  name="account_num" id="account_num" placeholder="Account Number" class="col-xs-10 col-sm-5" value="<?php if(!empty($mumbai)) echo $mumbai->account_num; ?>"  disabled="disabled" />






										</div>
										</div>
										<div class="col-sm-4">&nbsp;</div>
									</div>
									<?php
									}
									?>
									
									<?php
									if(empty($mumbai->account_num)|| empty($scanimage->unique_id)){
									?>
									<div class="form-group">
										<label class="col-sm-4 control-label no-padding-right" for="form-field-1"> Account Number




<span class="asteriskField">
     
       </span></label>

										<div class="col-sm-4">
										<div class="clearfix">

	<input type="text"  name="account_num" id="account_num" placeholder="Account Number" class="col-xs-10 col-sm-5" value="<?php if(!empty($mumbai)) echo $mumbai->account_num; ?>"   />






										</div>
										</div>
										<div class="col-sm-4">&nbsp;</div>
									</div>
									<?php
									}
									?>
									<div class="space-4"></div>
									
									<div class="form-group">
										<label class="col-sm-4 control-label no-padding-right" for="form-field-1"> IFCS Code



<span class="asteriskField">
        *
       </span></label>

										<div class="col-sm-4">
										<div class="clearfix">
											<input type="text"  name="ifcs_code" id="ifcs_code" placeholder="IFCS Code





" class="col-xs-10 col-sm-5" value="<?php if(!empty($mumbai)) echo $mumbai->ifcs_code; ?>"  />
										</div>
										</div>
										<div class="col-sm-4">&nbsp;</div>
									</div>
					
									
									
									
									
									
									
												
									
									<div class="space-4"></div>
									
									
									
						
						<div class="form-group">
										<label class="col-sm-4 control-label no-padding-right" for="form-field-1"> Upload Signed Contract



<span class="asteriskField">
      *
       </span></label>

										<div class="col-sm-8">
										<div class="clearfix">
											<input type="file"  name="upload_document" id="upload_document" class="col-xs-10 col-sm-5" value="" />
										</div>
										</div>
									</div>
									
									
									
									<div class="space-4"></div>
							
									<div class="form-group">
										<label class="col-sm-4 control-label no-padding-right" for="form-field-1"> Upload Scanned Cancelled Cheque / Bank Pass Book



<span class="asteriskField">
      *
       </span></label>

										<div class="col-sm-8">
										<div class="clearfix">
											<input type="file"  name="cheque_cancel" id="cheque_cancel" class="col-xs-10 col-sm-5" value="" />
										</div>
										</div>
									</div>
									
									
									
									<div class="space-4"></div>
									
									
									
									<div class="form-group">
										<label class="col-sm-4 control-label no-padding-right" for="form-field-1"> Upload Scanned PAN Card



<span class="asteriskField">
     <!--* -->
       </span></label>

										<div class="col-sm-8">
										<div class="clearfix">
											<input type="file"  name="cheque_pan" id="cheque_pan" class="col-xs-10 col-sm-5" value="" />
										</div>
										</div>
									</div>
									
									
									
									
									<div class="form-group">
										<label class="col-sm-4 control-label no-padding-right" for="form-field-1"> Upload Scanned ID Proof



<span class="asteriskField">
      *
       </span></label>

										<div class="col-sm-4">
										<div class="clearfix">
											<input type="file"  name="address_proof" id="address_proof" class="col-xs-10 col-sm-5" value="" />
										</div>
										</div>
									</div>
									
									<div class="form-group">
										<label class="col-sm-4 control-label no-padding-right" for="form-field-1">Upload Scanned Signature<br />
										( Must be jpg or png and maximum file size maximum 30 kb or file dimension (width=150px and height=50px))



<span class="asteriskField">
      * 
       </span></label>

										<div class="col-sm-8">
										<div class="clearfix">
											<input type="file"  name="signature" id="signature" class="col-xs-10 col-sm-5" value="" />
										</div>
										</div>
									</div>

									<!--<div class="form-group">
										<label class="col-sm-4 control-label no-padding-right" for="form-field-1"> NAME OF INVIGILATOR




<span class="asteriskField">
        *
       </span></label>

										<div class="col-sm-4">
										<div class="clearfix">
											<input type="text"  name="name_invigilator" id="name_invigilator" placeholder="NAME OF INVIGILATOR

" class="col-xs-10 col-sm-5" value="" required />
										</div>
										</div>
									</div>-->
									
								

									

									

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
									<br />
								</form>	
			 		
            </div>
<div class="container">
		<div class="row">
		<div class="col-md-6 col-sm-12 field" >&nbsp;</div>
		<div class="col-md-6 col-sm-12 field" id="loading1" style="display: none;"> 
      	  	<img src="tasm/upload/image/loader2.gif" alt="image/loader2.gif" title="loader" id="loading" style="display:block;" /> Searching Result. Please wait...  
	</div>
	</div> 
		
</div>					