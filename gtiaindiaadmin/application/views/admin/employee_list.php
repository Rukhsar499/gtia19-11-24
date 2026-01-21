<section class="content-header">
          <h1>
          Employee List
            <small>Control Panel</small>
          </h1>
        </section>
		
		<!--###################################################################SEARCH####################################################--->
<link rel = "stylesheet" type = "text/css" href = "https://rtnswebsolutions.in/rtnsion/css/jquery-ui.css">
<link rel = "stylesheet" type = "text/css" href = "http://rtnsemployeesolutions.in/rtnsaccount/css/jquery-ui.css">
<link rel="stylesheet" href="//code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
<div class="row">
<div class="col-md-12">
			
              <!-- general form elements disabled -->
              <div class="box box-warning">
			  <p>&nbsp;</p>
			 
                </div>
                    
              <div class="error_wrapper"></div>      
                  <form role="form" action="<?php echo base_url('admin/brochureslistsearch');?>" method="post" name="char" enctype="multipart/form-data" >
                    <!-- text input -->
					
                    <div class="col-md-12">&nbsp;</div>
                    		 
					 
					 <div class="col-md-12">&nbsp;</div>
					<div class="col-md-3"><input type="text" class="form-control datepicker" name="from_date" id="from_date" placeholder=" From Date" data-date-format="dd-mm-yyyy" required ></div>
					<div class="col-md-3"><input type="text" class="form-control datepicker" name="to_date" id="to_date" placeholder=" To Date" data-date-format="dd-mm-yyyy" required ></div>
					<div class="col-md-12">&nbsp;</div>
					
                     
						<div class="col-md-12">&nbsp;</div>
						<div class="col-md-3">
					 
						</div>
						<div class="col-md-12">&nbsp;</div>
					<div class="col-md-6">

							<input type="hidden" name="action" value="Empadd"	/>	
                <input type="hidden" name="id" value="" />
				<input type="hidden" name="portal_id" id="portal_id" value="">
				<input type="hidden" name="name" id="name" value="">
									<div class="clearfix form-actions">
										<div class="col-md-offset-3 col-md-9">
											<button class="btn btn-info productsubmit" type="submit" name="submit" >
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
				</div>
<!---###################################################################SEARCH RESULT####################################################---->

        <!-- Main content -->
        <section class="content">
          <div class="row">
            <div class="col-xs-12">
              <div class="box">
			  
				<!-- /.box-header -->
                <div class="box-body">
                  <table id="example1" class="table table-bordered table-striped table2excel">
                    <thead>
                      <tr>
					  <th style="display:block;"> ID</th>
					    <th>User Name</th>
						<th>Email</th>
                       
						<th>Mobile</th>
						
						<th>Apply Date</th>
						<th>Created at</th>
                        <th>Action</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php
                      if(!empty($allemployeelist))
                      {
						 $i=1; 
                       foreach($allemployeelist as $row)
                       {
                          
                       ?> 	
                        <tr>
						<td style="display:block;"><?php echo $i ;?></td>
						  <td><?php echo $row->user_name;?></td>
						  <td><?php echo $row->email;?></td>
                          <td><?php echo $row->phone;?></td>
						 <td><?php echo $row->apply_date ;?></td>
						
                         <td><?php echo $row->created_at ;?></td>
                         
                          <td><a href="<?php echo $this->config->item('base_url');?>admin/edit-employee.html/<?php echo urlencode(base64_encode($row->employee_ID));?>"><span><i class="fa fa-pencil"></i></span></a>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<a id="memdel<?php echo $row->id;?>"  href="<?php echo $this->config->item('base_url');?>admin/delete-employee.html/<?php echo urlencode(base64_encode($row->id));?>" ></a><span <span onClick='balam(<?php echo $row->id;?>);'><i class="fa fa-times"></i></span></td>
                        </tr>
                        <?php
						$i++;
                       }
                      }
                      ?>
                    </tbody>
                    <tfoot>
                       
                    </tfoot>
                  </table>
				  <div class="clearfix form-actions">
										<div class="col-md-offset-3 col-md-9">
											<button class="btn btn-info productsubmit" type="button" name="submit" onclick="exportme();">
												<i class="ace-icon fa fa-check bigger-110 "></i>
												export
											</button>

											&nbsp; &nbsp; &nbsp;
											<button class="btn" type="reset" name="reset">
												<i class="ace-icon fa fa-undo bigger-110"></i>
												Reset
											</button>
										</div>
									</div>
                </div><!-- /.box-body -->
              </div><!-- /.box -->
            </div><!-- /.col -->
          </div><!-- /.row -->
        </section><!-- /.content -->
		
		<script>
		function balam(ID){
			
			if (confirm('Are you sure?')) {
      var url = $('#memdel'+ID).attr('href');
      //$('#content').load(url);
	   window.location.href=url;
    }
		}
		
		</script>
		
		<script>
				$(function(){
				$(".datepicker").datepicker({ dateFormat: 'dd/mm/yy' });
				});
			</script>
     