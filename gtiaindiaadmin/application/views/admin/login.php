<!DOCTYPE html>
<html>
  <head>
    <meta charset="UTF-8">
    <title><?php echo getsitename();?> | <?php echo $pagetype;?></title>
    <meta content='width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no' name='viewport'>
    <!-- Bootstrap 3.3.2 -->
    <link href="<?php echo $this->config->item('base_url');?>assets/admin/bootstrap/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
    <!-- Font Awesome Icons -->
    <link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.3.0/css/font-awesome.min.css" rel="stylesheet" type="text/css" />
    <!-- Theme style -->
    <link href="<?php echo $this->config->item('base_url');?>assets/admin/dist/css/AdminLTE.min.css" rel="stylesheet" type="text/css" />
    <!-- iCheck -->
    <link href="<?php echo $this->config->item('base_url');?>assets/admin/plugins/iCheck/square/blue.css" rel="stylesheet" type="text/css" />
    <!-- FONT AWESOME -->
    <link href="<?php echo $this->config->item('base_url');?>assets/font-awesome/font-awesome.css" rel="stylesheet" type="text/css" />
    <link href="<?php echo $this->config->item('base_url');?>assets/font-awesome/font-awesome.min.css" rel="stylesheet" type="text/css" />
    <!-- Developer CSS -->
    <link href="<?php echo $this->config->item('base_url');?>assets/developer.css" rel="stylesheet" type="text/css" />

    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
        <script src="https://oss.maxcdn.com/libs/respond.js/1.3.0/respond.min.js"></script>
    <![endif]-->
  </head>
  <body class="login-page">
    <div class="login-box">
      <div class="login-logo">
        <a href="<?php echo $this->config->item('base_url');?>admin"><b style="color:#FFFFFF"><?php echo getsitename();?></b></a>
      </div><!-- /.login-logo -->
      <div class="login-box-body">
        <p class="login-box-msg">Sign in to start your session</p>
        <form action="<?php echo $this->config->item('base_url');?>admin/checklogin" method="post">
          <div class="form-group has-feedback">
            <input type="text" name="email" class="form-control" placeholder="Email"/>
            <span class="glyphicon glyphicon-envelope form-control-feedback"></span>
          </div>
          <div class="form-group has-feedback">
            <input type="password" name="password" class="form-control" placeholder="Password"/>
            <span class="glyphicon glyphicon-lock form-control-feedback"></span>
          </div>
          <div class="row">
            <div class="col-xs-8">    
              <div class="checkbox icheck">
                <label>
                  <input type="checkbox" name="checkon" value="1"> Remember Me
                </label>
              </div>                        
            </div><!-- /.col -->
            <div class="col-xs-4">
              <button type="submit" class="btn btn-primary btn-block btn-flat">Sign In</button>
            </div><!-- /.col -->
          </div>
        </form>

        <a href="<?php echo $this->config->item('base_url');?>admin/forget-password.html">I forgot my password</a><br>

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

    <!-- jQuery 2.1.3 -->
    <script src="<?php echo $this->config->item('base_url');?>assets/admin/plugins/jQuery/jQuery-2.1.3.min.js"></script>
    <!-- Bootstrap 3.3.2 JS -->
    <script src="<?php echo $this->config->item('base_url');?>assets/admin/bootstrap/js/bootstrap.min.js" type="text/javascript"></script>
    <!-- iCheck -->
    <script src="<?php echo $this->config->item('base_url');?>assets/admin/plugins/iCheck/icheck.min.js" type="text/javascript"></script>
    <script>
      $(function () {
        $('input').iCheck({
          checkboxClass: 'icheckbox_square-blue',
          radioClass: 'iradio_square-blue',
          increaseArea: '20%' // optional
        });
      });
      
      $(document).ready(function(){
        $('.closebutn').click(function(){
          $('.overlay').fadeOut();
          $('.successmessage').fadeOut();
          $('.errormessage').fadeOut();
        });
      });
      
      $(document).ready(function(){
        $('.overlay').delay(1000).fadeOut();
        $('.successmessage').delay(1000).fadeOut();
        $('.errormessage').delay(1000).fadeOut();
      });
    </script>
  </body>
</html>