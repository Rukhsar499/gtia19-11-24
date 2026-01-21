<section class="content-header">
          <h1>
            Employee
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

                    <div class="form-group">
                      <label>Employee Name</label>
                     
                      <input type="text" class="form-control" name="emp_name" id="emp_name" value="<?php if (!empty($employee)) echo $employee->emp_name; ?>" placeholder="Enter Name">
                    </div>
					
					
					 <div class="form-group">
                      <label>Employee Email</label>
                     
                      <input type="text" class="form-control" name="emp_email" id="emp_email" value="<?php if (!empty($employee)) echo $employee->emp_email; ?>" placeholder="Enter Email">
                    </div>
					
					<div class="form-group">
                      <label>Employee Pass</label>
                     
                      <input type="password" class="form-control" name="emp_pass" id="emp_pass" value="<?php if (!empty($employee)) echo $employee->emp_pass; ?>" placeholder="Enter Pass">
                    </div>
					
					<div class="form-group">
                      <label>Employee Phone</label>
                     
                      <input type="text" class="form-control" name="emp_phone" id="emp_phone" value="<?php if (!empty($employee)) echo $employee->emp_phone; ?>" placeholder="Enter Phone">
                    </div>

                   <!-- <div class="form-group">
                      <label>Charity Description</label>
                     
                      <textarea  name="description" id="description" rows="10"  class="form-control" placeholder="Enter Charity Description">
                      </textarea>
                    </div>-->

                    

                    <div class="form-group">
                      <label for="exampleInputFile">Employee Image</label>
                      
                      <input type="file" name="image[]"  id="image" multiple/>
                      <?php if(!empty($employee->emp_id))
                           { 
                             $path=$this->config->item('base_url')."assets/employee/thumb/".$employee->emp_image; 
                           ?> <br/>
                          <img src="<?php echo $path;?>" style="width:90%;height:90%;"/>
                         <?php
                          }
                       ?>
                    </div>

                    
                    
                    <input type="hidden" name="emp_id" value="<?php if (!empty($employee)) echo $employee->emp_id; ?>"/>
					
					<input type="hidden" name="emp_image" value="<?php if (!empty($employee)) echo $employee->emp_image; ?>"/>
                    
                    <div class="form-group">
                      <input class="btn btn-primary" type="submit" name="submit" value="Save"/>
                    </div>
                  </form>
                </div><!-- /.box-body -->
              </div><!-- /.box -->
            </div><!--/.col (right) -->
          </div>   <!-- /.row -->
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
    