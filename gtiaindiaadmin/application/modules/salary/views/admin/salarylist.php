 <section class="content-header">
          <h1>
            Salary Pages List
            <small>Control Panel</small>
          </h1>
        </section>

        <!-- Main content -->
        <section class="content">
          <div class="row">
            <div class="col-md-12 col-xs-12">
              <div class="box">
                <div class="box-header">
                  <!--<h3 class="box-title">CMS Pages List</h3>-->
                  <input type="button" class="btn btn-primary" value="Add Salary Pages" onclick="window.location.href='<?php echo site_url('admin/add-salary');?>'" />
                </div><!-- /.box-header -->
                <div class="box-body">
                  <table id="example1" class="table table-bordered table-striped">
                    <thead>
                      <tr>
                        <th>Name</th>
                        <th>Code</th>
                       <th>Rs</th>
                        <th>Action</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php
                      if(!empty($salarydet))
                      {
                       foreach($salarydet as $salarylist)
                       {

                       ?>
                        <tr>
                          <td><?php echo $salarylist->name;?></td>
                          <td><?php echo $salarylist->code;?></td>
						  <td><?php echo $salarylist->rs;?></td>
                        
                          <td><a href="<?php echo site_url('admin/edit-salary');?>/<?php echo urlencode(base64_encode($salarylist->id));?>"><span><i class="fa fa-pencil"></i></span></a>&nbsp;


<a href="<?php echo site_url('admin/delete-salary');?>/<?php echo urlencode(base64_encode($salarylist->id));?>"><span><i class="fa fa-times"></i></span></a>




</td>
                        </tr>
                        <?php
                       }
                      }
                      ?>
                    </tbody>
                    <tfoot>
                      <tr>
                       <th>Name</th>
                        <th>Code</th>
                        <th>Rs</th>
                        <th>Action</th>
                      </tr>
                    </tfoot>
                  </table>
                </div><!-- /.box-body -->
              </div><!-- /.box -->
            </div><!-- /.col -->
          </div><!-- /.row -->
        </section><!-- /.content -->