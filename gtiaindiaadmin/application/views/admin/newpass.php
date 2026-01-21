    <div class="login-box">
      <div class="login-logo">
        <a href="<?php echo $this->config->item('base_url');?>admin"><b><?php echo getsitename();?></b></a>
      </div><!-- /.login-logo -->
      <div class="login-box-body">
        <p class="login-box-msg">Put your new Password</p>
        <form action="<?php echo $this->config->item('base_url');?>admin/updatepass" method="post">
          <div class="form-group has-feedback">
            <input type="password" name="password" class="form-control" placeholder="New Password"/>
            <span class="glyphicon glyphicon-envelope form-control-feedback"></span>
          </div>
          <div class="form-group has-feedback">
            <input type="password" name="confirm_password" class="form-control" placeholder="Confirm Password"/>
            <input type="hidden" readonly="true" name="activationcode" value="<?php echo $activationcode;?>" />
            <span class="glyphicon glyphicon-lock form-control-feedback"></span>
          </div>
          <div class="row">
            <div class="col-xs-12">
              <button type="submit" class="btn btn-primary btn-block btn-flat">Submit</button>
            </div><!-- /.col -->
          </div>
        </form>

      </div><!-- /.login-box-body -->
    </div><!-- /.login-box -->

    <?php
    $errormessage=$this->session->flashdata('errormessage');
    $successmessage=$this->session->flashdata('successmessage');
    if(!empty($errormessage) or !empty($successmessage))
    {
    ?>
    <div class="overlay"></div>
    <?php
    }
    ?>
    
    <?php
    if($errormessage)
    {
    ?>
    <div class="errormessage">
      <span><i class="fa fa-warning"></i></span>
      <div><?php echo $errormessage;?></div>
      <span class="closebutn"><i class="fa fa-close"></i></span>
    </div>
    <?php
    }
    if($successmessage)
    {
    ?>
    <div class="successmessage">
      <span><i class="fa fa-check-circle"></i></span>
      <div><?php echo $successmessage;?></div>
      <span class="closebutn"><i class="fa fa-close"></i></span>
    </div>
    <?php
    }
    ?>

    