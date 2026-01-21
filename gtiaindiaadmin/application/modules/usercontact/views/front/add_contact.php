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
                  <form role="form" action="<?php echo base_url('usercontact/front/fcontactCreate');?>" method="post" name="char" enctype="multipart/form-data" >
                    <!-- text input -->
                   <div class="col-md-8">&nbsp</div>
	               <div class="col-md-8"><p class="two">User Info Section</p></div>
				   
                    <div class="col-md-8">
                      <label> To </label>
                     
                      <input type="text" class="form-control" name="u_to" id="u_to" value="" placeholder="To" required>
                    </div>
					
					<div class="col-md-8">
                      <label> Subject</label>
                     
                      <input type="text" class="form-control" name="sub" id="sub" value="" placeholder="Subject" required>
                    </div>
					
					
					<div class="col-md-8">
                      <label> Description</label>
                     
                      <textarea name="des" id="des" class="form-control" placeholder=" Description" ></textarea>
                    </div>
					
                   <div class="col-md-12">&nbsp</div>
	
	
	<div class="col-md-6">

							<input type="hidden" name="action" value="Empadd"	/>	
               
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