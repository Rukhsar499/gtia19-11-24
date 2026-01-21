<style>
body{ background:#f4e8db;}

  .input_box
  {
	height:40px;
	width:240px;
	padding:20px;
	border-radius:3px;
	background-color:#FEFFED;
	margin-left:30px;
  }
  h1{ margin-top:0; font-weight:bold; color:#a70101; text-shadow:1px 2px   0 rgba(87,88,89,0.3); font-size:32px;}
  h2{  margin:12px; font-size:26px; text-shadow:0 2px   0 rgba(87,88,89,0.3);}
.glyphicon {
    position: relative;
    top: 1px;
    display: inline-block;
    font-family: 'Glyphicons Halflings';
    -webkit-font-smoothing: antialiased;
    font-style: normal;color:#000;
    font-weight: normal;
    line-height: 1;
    -moz-osx-font-smoothing: grayscale;
}

img#ref_symbol {


}
.checkbox label, .radio label{min-height: 20px;

margin-bottom: 0;
font-weight: 200;
cursor: pointe}
</style>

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

<div class="contain leftbg">
	<section id="content">
      <div class="bg-pds"><!------<img src="<?php //echo $this->config->item('base_url');?>assets/front/images/pds.png">----></div>
		<form name="frm_login" class="Absolute-Center is-Responsive box0"  id="loginForm" action="<?php echo $this->config->item('base_url');?>userlogincheck" method="post">
			
		
			
		<!--/*	gayatri form*/-->
			
	

    <div class="white" >
    <h1>  HR MANAGEMENT SYSTEM</h1>
	<h2>Employee Login </h2>
      <div class="col-sm-12 col-md-10 col-md-offset-1">
       
          
		  <div class="form-group input-group">
            <span class="input-group-addon"><i class="glyphicon glyphicon-user"></i></span>
			<input  class="form-control" type="text" placeholder="Enter Your Employee Id" required="" id="portal_id" name="portal_id" />
            <!--<input  type="text" name='portal_id' placeholder="username"/> ---->         
          </div>
		  
          <div class="form-group input-group">
            <span class="input-group-addon"><i class="glyphicon glyphicon-lock"></i></span>
            <input class="form-control" input type="password" placeholder="Enter Your Password" required="" id="password" name="password"/>     
          </div>
		  
<!--		/* -------------------------------------------------capcha */-->
		 <div class="image" style="float:left; padding:8px 0 20px  20px;">
			 <?php echo $captchaimage; ?>
			 
			</div>
			
			<a href='#' class ='refresh'><img id = 'ref_symbol' src ="<?php echo $this->config->item('base_url');?>img/refresh.png"></a> 
			
			<div>
			 <div > <input type="text" id="captcha" name="captcha" class="form-control" placeholder="Enter Your Captcha Code" /></div> 
			</div>
		<!-- end capcha -----------------------------------------------
		  
		  -->
		  
		  
		  
          <div class="checkbox">
           <!-- <label>
              <input type="checkbox"> I agree to the <a href="#">Terms and Conditions</a>
            </label>-->
          </div>
          <div class="form-group" >
             <input type="submit" value="Login" id="userlogin" class="userlog"/> 
          </div>
          
             
      </div> 
	  <div class="clearfix">&nbsp;</div> 
    </div>    


			
		</form>		
				<!--/* end 	gayatri form*/-->
			
			
         
			
			
		
			 <div class="login button"> 
                                   
								</div>
	<!-- form -->
		
	</section><!-- content -->
</div>