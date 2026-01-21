 <section class="content-header">
          <h1>
            Contact Pages List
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
                  <input type="button" class="btn btn-primary" value="Add Contact Pages" onclick="window.location.href='<?php echo site_url('admin/add-contact');?>'" />
                </div><!-- /.box-header -->
                <div class="box-body">
                  <table id="example1" class="table table-bordered table-striped">
                    <thead>
                      <tr>
                        <th>Name</th>
                        <th>Email</th>
                       <th>Address</th>
                        <th>Action</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php
                      if(!empty($contactdet))
                      {
                       foreach($contactdet as $contactlist)
                       {

                       ?>
                        <tr>
                          <td><?php echo $contactlist->name;?></td>
                          <td><?php echo $contactlist->email;?></td>
						  <td><?php echo $contactlist->address;?></td>
                        
                          <td><a href="<?php echo site_url('admin/edit-contact');?>/<?php echo urlencode(base64_encode($contactlist->id));?>"><span><i class="fa fa-pencil"></i></span></a>&nbsp;


<a href="<?php echo site_url('admin/delete-contact');?>/<?php echo urlencode(base64_encode($contactlist->id));?>"><span><i class="fa fa-times"></i></span></a>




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