<div class="contain">
	<section id="content">
      <div class="bg-pds"><img src="<?php echo $this->config->item('base_url');?>assets/front/images/pds.png"></div>
		<form name="frm_user_detail" id="frm_user_detail" action="front/userdetail" method="post">
			<h1> User Detail </h1>
			<h1 id="logerror"></h1>
			
			<div>
			  <label> Unique Id</label>
				<input type="text" class="form-control" name="unique_id" id="unique_id" 
				 placeholder="Enter Your Unique Number" >
			</div>
			
			<div>
			<label> Name</label>
				<input type="text" class="form-control" name="name" 
				placeholder="Enter Your Name" >
			</div>
			
			<div>
			  <label> Desgnation</label>
				 <input type="text" class="form-control" name="desgnation" id="desgnation"  
				 placeholder="Enter Your Desgnation" >
			</div>
			
			<div>
			<label> First Name</label>
				<input type="text" class="form-control" name="f_name"  id="f_name"
				placeholder="Enter Your First Name" >
			</div>
			
			
			<div>
			  <label> Address</label>
				<textarea  name="address" id="address" rows="10"  class="form-control" 
					  placeholder="Enter Address"></textarea>
			</div>
			
			<div>
			<label> City Name</label>
				<input type="text" class="form-control" name="city_name" 
				placeholder="Enter City Name" >
			</div>
			
			<div>
			  <label> Center Name</label>
				 <input type="text" class="form-control" name="center_name" id="center_name"  
				 placeholder="Enter Your Center Name" >
			</div>
			
			<div>
			<label> Mobile Number</label>
				<input type="text" class="form-control" name="mobile_num" id="mobile_num"
				placeholder="Enter Mobile Number" >
			</div>
			
			<div>
			  <label> Pan Number</label>
				 <input type="text" class="form-control" name="pan" id="pan"  
				 placeholder="Enter Your Pan Number" >
			</div>
			
			
			
			<div>
			<label> Bank Name</label>
				<input type="text" class="form-control" name="bank_name" id="bank_name"
				placeholder="Enter Bank Name" >
			</div>
			
			<div>
			  <label> Account Number</label>
				 <input type="text" class="form-control" name="account_num" id="account_num" 
				 placeholder="Enter Your Account Number" >
			</div>
			
			<div>
			  <label> IFCS Code</label>
				 <input type="text" class="form-control" name="ifcs_code" id="ifcs_code"  
				 placeholder="Enter Your IFCS Code" >
			</div>
			
			<div>
			  <label>Upload Signed Contract Document</label>
				 <input type="file"  name="upload_document" id="upload_document"> 
				  
			</div>
			
			
			<div>
			  <label>Upload Scanned Cancelled Cheque / Bank Pass Book </label>
				 <input type="file"  name="cheque_cancel" id="cheque_cancel"> 
				  
			</div>
			
			<div>
			  <label>Upload Scanned PAN Card </label>
				 <input type="file"  name="cheque_pan" id="cheque_pan"> 
				  
			</div>
			
			<div>
			  <label>Upload Scanned ID Proof  </label>
				 <input type="file"  name="cheque_cancel" id="cheque_cancel"> 
				  
			</div>
			
			<div>
			  <label>Upload Scanned Signature </label>
				 <input type="file"  name="signature" id="signature"> 
				  
			</div>
			
			 <div class="login button"> 
                                    <input type="submit" value="Login" id="emplogin"/> 
								</div>
		</form><!-- form -->
		
	</section><!-- content -->
</div>