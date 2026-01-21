<link href="<?php echo $this->config->item('base_url');?>assets/front/css/jquery-ui.css" rel="stylesheet">
<link href="<?php echo $this->config->item('base_url');?>assets/admin/dist/css/balloon.css" rel="stylesheet" />

<script src="https://ajax.googleapis.com/ajax/libs/webfont/1.6.26/webfont.js"></script>
<script src="<?php echo $this->config->item('base_url');?>assets/front/js/jquery-ui.js"></script>
<script src="<?php echo $this->config->item('base_url');?>assets/admin/dist/js/balloon.js"></script>
<style>
.asteriskField{
   
    color : #dd0000;
   
}
</style>
<style type="text/css">
  .gridly {
    position: relative;
    width: 960px;
  }
  .brick.small {



  }
  .brick.large {
    width: 300px;
    height: 300px;
  }
  .text-center{
      text-align: center;
      width: 100%;
      height: 100%;
      padding-top: 24%;
  }

  .info-box{
      border: 1px solid #f0f0f0;
  }


</style>
<section class="content-header">

        <div class="col-md-12">
          <h1>
            Dashboard
            <small>Control panel</small>
          </h1>
        </div>  
        </section>

        <!-- Main content -->
        <section class="content">
        <?php
    
	    $loggedinip=get_from_session('ip_address');
	    $lastlogin=get_from_session('last_login');
      $menu = get_menu_from_setting('admin_sidebar');
      /*$a = array();
      foreach ($menu as $m) {
        $m = (array)$m;
        $m['status'] = 1;
        $a[] = $m;
      }

      echo json_encode($a);*/
	  
      ?>

            <div class="col-md-12 col-sm-12 col-xs-12 login-section">
                
                <div class="panel panel-default">
                    <div class="panel-heading"><h3>Login Details</h3></div>
                        <div class="panel-body">
                            <p>
                                <label>Present logged in IP Address</label>
                                <span><?php echo $loggedinip;?></span>
                            </p>
                            <p>
                                <label>Last logged in time</label>
                                <span><?php echo date('jS F, Y  h:i A',strtotime($lastlogin));?></span>
                            </p>
                        </div>
                    </div>
            </div>
			

            <div class="col-md-12 col-sm-12 col-xs-12 dashboard-section">
                
                <div class="panel panel-default" >
                        <div class="panel-body" >
                           <div class="gridly">
                                   <?php 
                                       if(!empty($menu))
                                       {
                                        $admintype = $this->session->userdata('admin_type');
                                         foreach ($menu as $item) {
                                             if($item->label =='Dashboard')
                                             continue;
                                           if($admintype == 'manager')
                                            {
                                              if(!in_array($item->url,$this->config->item('manager_menu')))
                                              {
                                                continue;
                                              }
                                            }
                                            else
                                            {

                                              if(in_array($item->url,$this->config->item('only_manager_menu')))
                                              {
                                                continue;
                                              }
                                            }
                                          $active = explode(',',$item->active);
                                          if($item->status == 1)
                                          {
                                          ?>
                                          <div class="brick small col-md-3 col-sm-6 col-xs-12">
                                            <a href="<?php echo $this->config->item('base_url').$item->url;?>">
                                                <div class="info-box">
                                                  <span class="info-box-icon bg-aqua"><i class="fa <?= $item->icon ?>"></i></span>
                                                  <div class="info-box-content">
                                                    <span class="info-box-text"></span>
                                                    <span class="info-box-number"><?= $item->label; ?></span>
                                                  </div><!-- /.info-box-content -->
                                                </div><!-- /.info-box -->
                                            </a>
                                          </div>
                                          <?php
                                          }
                                         }
                                       }
                                       ?>
                        </div>
                    </div>
                
            </div>
            
            
            
        </section><!-- /.content -->
      
        
        <style>
            .bdr{margin: 5px; border: solid 1px #999; border-radius: 5px; padding-top:15px; padding-bottom: 15px; }
            .login-section label{ width: 200px;}
            .login-section h3{margin: 0;}
            .dashboard-section a{color: #2a2a2a;}
            .dashboard-section a:hover{opacity: .8;}
            
            @media all (max-width:767px){
                .login-section label{ width: 100%;}
                .login-section span{display: block;}
            }
            
        </style>
		
		

<script>
  jQuery( function($) {
   // $( ".datepicker" ).datepicker();
	
	$("#From_Date").datepicker({

	        numberOfMonths: 1,

	        onSelect: function(selected) {

	          $("#To_Date").datepicker("option","minDate", selected)

	        }

	    });

	    $("#To_Date").datepicker({
          
	        numberOfMonths: 1,

	        onSelect: function(selected) {

	           $("#From_Date").datepicker("option","maxDate", selected)

	        }
           
	    }); 
		 
  } );
  
  function calcDiff() {
            var d1 = $('#From_Date').datepicker('getDate');
            var d2 = $('#To_Date').datepicker('getDate');
            var diff = 0;
            if (d1 && d2) {
                  diff = Math.floor((d2.getTime() - d1.getTime()) / 86400000); // ms per day
            }
            //$('#calculated').val(diff);
			alert(diff);
      }
  </script>
  <script>
  $(document).ready(function() {
	$("#applyleave").click(function(){
		
		var leave_des=$("#leave_des").val();
		var From_Date=$("#From_Date").val();
		var To_Date=$("#To_Date").val();
		var num_working_day=$("#num_working_day").val();
		var employee_ID =$("#employee_IDx").val();
		var manager_id =$("#manager_idx").val();
		var manager_name=$("#manager_name").val();
		
		$.post('<?php echo base_url().'admin/createmanagerleave' ?>',
			{
	      manager_id : manager_id,
		  manager_name:manager_name,
		  employee_ID:employee_ID,
		  From_Date:From_Date,
		  To_Date:To_Date,
		  num_working_day:num_working_day,
		  leave_des:leave_des
		
			},function(data,status)
			{
               //alert(data);
                if(data){
					if(data==1){
						
						
						alert("your leave apply is successfully inserted")
						
						window.location.href="<?php echo base_url().'admin/dashboard' ?>";
					}
					
	
                 }
					else
					{
					alert('Project is not assing for this project');	
					}
				});
		
	} ); 
	  
	  
  });
  </script>
  
  <script>
  setInterval(alertFunc, 1000);
  function alertFunc(){
	  
	  var firstDate=$("#From_Date").val();
      var secondDate=$("#To_Date").val();
	  if(firstDate!="" && secondDate!=""){
      var startDay = new Date(firstDate);
                  var endDay = new Date(secondDate);
                  var millisecondsPerDay = 1000 * 60 * 60 * 24;

                  var millisBetween = endDay.getTime()- startDay.getTime();
                  var days = millisBetween / millisecondsPerDay;
                  var totaldays=Math.floor(days)+1;
                  // Round down.
                 $("#num_working_day").val(totaldays);
	  }				 
  }
</script>
