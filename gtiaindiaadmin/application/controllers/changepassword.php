<style>
  .input_box
  {
	height:40px;
	width:240px;
	padding:20px;
	border-radius:3px;
	background-color:#FEFFED;
	margin-left:30px;
  }
  


img#ref_symbol {
margin-left: 295px;
margin-top: -75px;
}
</style>
<?php
$result = $this->session->userdata('user_logged_in');
?>
<script type="text/javascript">

// Ajax post for refresh captcha image.
$(document).ready(function() {
$("a.refresh").click(function() {
	
jQuery.ajax({
type: "POST",
url: "<?php echo base_url(); ?>" + "welcome/captcha_refresh",
success: function(res) {
if (res)
{
jQuery("div.image").html(res);
}
}
});
});
});
</script>
<script>


function checkpass(){
var error=0;	
 var vald=$("#password").val();
 var employee_ID =<?php echo $result['employee_ID'] ?>;
 //alert(employee_ID);
			$.post('<?php echo base_url().'welcome/checkpassword' ?>',
			{
	      vald : vald,
		  employee_ID:employee_ID
		
			},function(data,status)
			{
              // alert(data);
                if(data==0){
					
					alert("Please check your password");
					return false;
	
                 }
				 
					
				});
				
				
		var conpass=$("#confirm_password").val();
        var newpass=$("#new_password").val();	

        if(conpass!=newpass){
			
			
			alert(" please check your confirm password and new password");
			return false;
		}

       
			
			
				
}
</script>

<div class="contain">
	<section id="content">
      <div class="bg-pds"><!------<img src="<?php //echo $this->config->item('base_url');?>assets/front/images/pds.png">----></div>
		<form name="frm_login" id="frm_login" action="<?php echo $this->config->item('base_url');?>welcome/changeconfirmpassword" method="post" onsubmit="return checkpass();">
		<input type="hidden" name="employee_ID" id="employee_ID" value="<?php echo $result['employee_ID']; ?>">
			<h1> Change Password </h1>
			<h1 id="logerror"></h1>
			<div>
				<input type="text" placeholder="Enter Your Password" required="" id="password" name="password" />
			</div>
			<div>
				<input type="text" placeholder="Enter Your New Password" required="" id="new_password" name="new_password" />
			</div>
			
		       <div>
			   <input type="text" id="confirm_password" name="confirm_password" class="input_box" placeholder="Enter Your Confirm Password" />
			</div>
			
			           <div> 
                     <button type="submit" class="btn btn-success" id="changepass" >Change Password</button>
					</div>
		</form><!-- form -->
		
	</section><!-- content -->
</div>