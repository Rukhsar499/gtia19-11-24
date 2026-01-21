	
<section class="content-header">
    <h1>
        Salary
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


                    <form role="form" action="<?php echo base_url('admin/salaryentry');?>/<?php echo!empty($salarylist->id) ? urlencode(base64_encode($salarylist->id)) : ''; ?>" method="post" id="salary_form" enctype="multipart/form-data">
                        <!-- text input -->
                        <div class="form-group">
                            <label>Name</label>
                            <input type="text" class="form-control" name="name" placeholder="Enter Name"
							value="<?php echo (!empty($salarylist->name)) ? $salarylist->name : ''?>" />
                             
                        </div>
						
						<div class="form-group">
                            <label>Code</label>
                            <input type="text" class="form-control" name="code" placeholder="Enter Code"
							value="<?php echo (!empty($salarylist->code)) ? $salarylist->code : ''?>" />
                             
                        </div>
						
						
						<div class="form-group">
                            <label>Rs</label>
                            <input type="text" class="form-control" name="rs" placeholder="Enter Rs"
							value="<?php echo (!empty($salarylist->rs)) ? $salarylist->rs : ''?>" />
                             
                        </div>
						<?php
                        if(!empty($salarylist->image)):
                         ?>
						<div class="form-group">
                            <label>Preview</label>
                            <img  id="blah" src="<?php echo base_url('assets/upload/profile_images')?>/<?php echo $salarylist->image ; ?>" width="150px;" height="150px;"/>
                             
                        </div>
						<?php endif; ?>
						
						<div class="form-group">
                            <label>Image</label>
                            <input type="file"  name="image" id="imgInp"  onchange="loadFile(event);"/>
							 <input type="hidden" name="old_image"   
							 value="<?php echo (!empty($salarylist->image)) ? $salarylist->image : ''?>"  />
                             
                        </div>
						
						
                        <input type="hidden" name="id" value="<?php echo (!empty($salarylist->id)); ?>" />
                       
                        <div class="form-group">
                            <input class="btn btn-primary" type="submit" value="Update"/>
                        </div>
                    </form>
                </div><!-- /.box-body -->
            </div><!-- /.box -->
        </div><!--/.col (right) -->
    </div>   <!-- /.row -->
</section><!-- /.content -->


        <script>
          $("document").ready(function(){
            $("#salary_form").validate({
              ignore: [],
              rules:{
                name:"required",
                rs:"required"
                
              },
              messages:{
                name:"Please Enter Name..!!",
                rs:"Please Enter Rs..!!"
               
              }
            });
          });
        </script>
		
		<script>
		  var loadFile = function(event) {
			 
			var reader = new FileReader();
			reader.onload = function(){
			  var output = document.getElementById('blah');
			  output.src = reader.result;
			};
			reader.readAsDataURL(event.target.files[0]);
		  };
		</script>
		
		
        <style>
          .error{
            color: #dd0000;
          }
        </style>

