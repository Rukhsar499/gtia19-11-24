<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, minimum-scale=1, maximum-scale=1">
    <title>GTIA India</title>
    <link href="<?php echo $this->config->item('base_url');?>assets/front/css/style.css" rel="stylesheet">
    <link href="<?php echo $this->config->item('base_url');?>assets/front/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    
    <header>
        <div class="container">
            <div class="logo">
                <a href="#">
                    <img src="<?php echo $this->config->item('base_url');?>assets/front/images/logo.webp" alt="">
                </a>
            </div>
        </div>
    </header>
    
     <?php echo $content  ?> 
    
    <div class="footer_end">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12 col-md-12 col-sm-12">
                        <p class="ft_end_txt">COPYRIGHT  ©  <?php echo date('Y'); ?> GEORGE TELEGRAPH INSTITUTE OF ACCOUNTS</p>
                    </div>
                </div>
            </div>
        </div>
    
    <script src="<?php echo $this->config->item('base_url');?>assets/front/js/jQuery.min.js"></script>
    <script src="<?php echo $this->config->item('base_url');?>assets/front/js/bootstrap.min.js"></script>
    
</body>
</html>