	
<section class="content-header">
    <h1>
        Contact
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


                    <form role="form" action="<?php echo base_url('admin/contactentry');?>/<?php echo!empty($contactlist->id) ? urlencode(base64_encode($contactlist->id)) : ''; ?>" method="post" id="contact_form" enctype="multipart/form-data">
                        <!-- text input -->
                        <div class="form-group">
                            <label>Name</label>
                            <input type="text" class="form-control" name="name" placeholder="Enter Name"
							value="<?php echo (!empty($contactlist->name)) ? $contactlist->name : ''?>" />
                             
                        </div>
						
						<div class="form-group">
                            <label>Email</label>
                            <input type="text" class="form-control" name="email" placeholder="Enter Email"
							value="<?php echo (!empty($contactlist->email)) ? $contactlist->email : ''?>" />
                             
                        </div>
						
						
						
						<div class="form-group">
                            <label>Address</label>
                           <textarea  class="form-control" name="address"><?php echo (!empty($contactlist->address)) ? $contactlist->address : ''?></textarea>
                            
                        </div>
						
						
                        <input type="hidden" name="id" value="<?php echo (!empty($contactlist->id)); ?>" />
                       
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
            $("#contact_form").validate({
              ignore: [],
              rules:{
                name:"required",
                email:"required"
                
              },
              messages:{
                name:"Please Enter Name..!!",
                email:"Please Enter Email..!!"
               
              }
            });
          });
        </script>
		
		
		
		
        <style>
          .error{
            color: #dd0000;
          }
        </style>

