<section class="content-header">
          <h1>
          Employee List
            <small>Control Panel</small>
          </h1>
        </section>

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
						
						<th>Course</th>
						<th>Center</th>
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
						  <td><?php echo $row->fname ." ".$row->lname ;?></td>
						  <td><?php echo $row->email;?></td>
                          <td><?php echo $row->phone;?></td>
						  <td><?php echo $row->course;?></td>
						  <td><?php echo $row->centre;?></td>
						 <td><?php echo $row->apply_date ;?></td>
						
                         <td><?php echo $row->created_date ;?></td>
                         
                          <td><a   href="<?php echo $this->config->item('base_url');?>admin/edit-employee.html/<?php echo urlencode(base64_encode($row->id));?>"><span><i class="fa fa-pencil"></i></span></a>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<a  id="memdel<?php echo $row->id;?>" href="<?php echo $this->config->item('base_url');?>admin/delete-applyform.html/<?php echo urlencode(base64_encode($row->id));?>");></a><span onClick='balam(<?php echo $row->id;?>);'><i class="fa fa-times"></i></span></td>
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
			
			var r = confirm("Are you sure?");
          if (r == true) {
            var url = $('#memdel'+ID).attr('href');
			 window.location.href=url;
         } else {
          txt = "You pressed Cancel!";
		  alert(txt);
        }
			
			/*if (confirm('Are you sure?')) {
     
      //$('#content').load(url);
	  
    }*/
		}
		
		</script>
     