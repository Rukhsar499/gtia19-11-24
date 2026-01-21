
        <section class="content-header">
          <h1>
            Edit Admin Menu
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
                  <form role="form" action="<?php echo $this->config->item('base_url');?>admin/editmenu" method="post">
                    <!-- text input -->                    
                    <!--                     <div class="form-group">
                      <label>Menu Group</label>
                      <select class="form-control" name="m_group" id="m_group">
                        <?php if(!empty($menues)){
						
						  
                           foreach ($menues as $menu) {
                            ?>
                            <option value="<?= $menu->name ?>"><?= $menu->name; ?></option>
                            <?php     
                           }
                        } ?>
                        
                      </select>
                    </div> -->

                    <div class="form-group">
                      <label>Menu Label</label>
                      <input type="text" class="form-control" name="m_name" value="<?= $menu->label ?>" placeholder=""/>
                    </div>
                    
                    <div class="form-group">
                      <label>Menu Url</label>
                      <input type="text" class="form-control" name="m_url" placeholder="" value="<?= $menu->url ?>"/>
                    </div>
                    
                    <div class="form-group">
                      <label>Menu Icon</label>
                      <input type="text" name="m_icon" value="<?= $menu->icon ?>" class="form-control" placeholder=""/>
                    </div>
                    
                    <div class="form-group">
                      <label>Active</label>
                      <input type="text" class="form-control" name="m_active" placeholder="" value="<?= $menu->active ?>" />
                    </div>
                   <?php 
                   if(!empty($menu->submenu))
                   { 
                    ?>
                    <div class="form-group">
                      <div class="checkbox">
                        <label>
                          <input type="checkbox" id="is_submenu" name="is_submenu"  value="1" checked>
                          Submenu
                        </label>
                      </div>
                    </div>
                    <div class="form-group ">
                      <label>Parent Menu</label>
                      <select class="form-control" name="m_submenu" id="m_submenu">
                        <option value="0">--Menu--</option>
                        <?php
                        $menuesmenu = $menues;
                         if(!empty($menuesmenu)){
                           foreach ($menuesmenu as $key=>$menu) {
                            $s = "";
                            if($id == $key)
                              $s = "selected";
                            ?>
                            <option <?= $s ?> value="<?= $key ?>"><?= $menu->label; ?></option>
                            <?php     
                           }
                        } ?>
                        
                      </select>
                    </div>
                   <?php }
				   /*echo "<pre>";
				   print_r($m_sub_bal);
				   echo "</pre>";*/
				   ?>
                      <input type="hidden" name="id" value="<?= $id ?>" />
                      <input type="hidden" name="m_status" value="<?= $menu->status ?>" />
                      <input type="hidden" name="m_sub" value="<?= $sub ?>" />
					  
                      
                     <!-- <div class="form-group">-->
                      <input class="btn btn-primary" type="submit" value="Update"/>
                    <!--</div>-->
                    </div>
                  </form>
                </div><!-- /.box-body -->
              </div><!-- /.box -->
            </div><!--/.col (right) -->
          </div>   <!-- /.row -->
        </section><!-- /.content -->
<script type="text/javascript">
  $(function(){
    $("#is_submenu").change(function(){
       if($(this).is(":checked"))
       {
         $("#m_submenu").parent().removeClass('hide');
       }
       else
       {
        $("#m_submenu").parent().addClass('hide');
       }

    });
  })
</script>