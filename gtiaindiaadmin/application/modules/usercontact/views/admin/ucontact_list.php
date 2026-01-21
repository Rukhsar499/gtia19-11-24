<section class="content-header">
          <h1>
          User info List
            <small>Control Panel</small>
          </h1>
        </section>

        <!-- Main content -->
        <section class="content">
          <div class="row">
            <div class="col-xs-12">
              <div class="box">
                <div class="box-header">
                 
                </div><!-- /.box-header -->
                <div class="box-body">
                  <table id="example1" class="table table-bordered table-striped">
                    <thead>
                      <tr>
                        <th>To</th>
                        <th>Sub</th>
                        <th>Des</th>
                       
						 
                       
                      </tr>
                    </thead>
                    <tbody>
                      <?php
                      if(!empty($alluserinfolist))
                      {
                       foreach($alluserinfolist as $row)
                       {
                          
                       ?>
                        <tr>
                          <td><?php echo $row->u_to;?></td>
						  <td><?php echo $row->sub;?></td> 
						  <td><?php echo $row->des;?></td>
						 
						  
                         
                         
                         
                          <td></a>&nbsp;<a href="<?php echo $this->config->item('base_url');?>admin/delete-ucontact.html/<?php echo urlencode(base64_encode($row->id));?>" onClick=confirm('Are you sure want to delete ?');><span><i class="fa fa-times"></i></span></a></td>
                        </tr>
                        <?php
                       }
                      }
                      ?>
                    </tbody>
                    <tfoot>
                       <tr>
                        <th>To</th>
                        <th>Sub</th>
                        <th>Des</th>
                        
                       
                      </tr>
                    </tfoot>
                  </table>
                </div><!-- /.box-body -->
              </div><!-- /.box -->
            </div><!-- /.col -->
          </div><!-- /.row -->
        </section><!-- /.content -->
     