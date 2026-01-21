 
<link href="<?php echo $this->config->item('base_url');?>assets/front/css/jquery-ui.css" rel="stylesheet">
<link href="<?php echo $this->config->item('base_url');?>assets/front/css/one-page-wonder.css" rel="stylesheet">

<script src="<?php echo $this->config->item('base_url');?>assets/front/js/jquery-ui.js"></script>
<style>
.asteriskField{
   
    color : #dd0000;
   
}
</style>

<?php
$result = $this->session->userdata('user_logged_in');
?>
<div class="right pading5">
<button type="button" class="btn btn-info btn-lg" onclick="pageleave();">Back</button>
</div>
<p>&nbsp;</p>

<div class="contain">
	<section>
	<div class="col-md-12"><h2><p class="two"> Holi Day Details</p></h2></div>
	<table class="table table-bordered">
    <thead>
        <tr>
        <th>Holi Day Date</th>
        <th>Holi Day Name</th>
        
		
        </tr>
    </thead>
    <tbody>
	<?php
	  
	  
	  if(!empty($holidaydetails))
	  {	  
	  foreach($holidaydetails as $holiday)
	  {
	  ?>
       <tr>
        <td><?php echo getreginedatef($holiday->holiday_date) ;?></td>
        
		<td><?php echo $holiday->holiday_name ;?></td>
        
		
      </tr>
      <?php
	  }
	  }
	  ?>
      
    </tbody>
  </table>
	</section>
	</div>
	  <div class="clearfix">&nbsp;</div> 
	
	  <div class="clearfix">&nbsp;</div> 
<style> #error_div{position: relative; color: #dd0000; padding: 10px 0px;}
        .imgwrapper ul{

        }
        .imgwrapper li{
          list-style: none;float: left;margin: 10px;position: relative;
        }
        .imgwrapper li a{
              position: absolute;
            top: -12px;
            right: 0px;
        }
        </style>
		
		<style>
			p.two {
					outline-style: double;
					outline-color: green;
					outline-width: 3px;
					font-weight:bold;
                   }
          </style>	
	
	
	

	<script>
	function viewnoticedetails(noticeID){
		//alert(noticeID);
		
		$.post('<?php echo base_url().'notice/getnoticedetails' ?>',
			{
	      noticeID : noticeID
		
			},function(data,status)
			{
               //alert(data);
                if(data){
					
					$("#noticed").html(data);
	
                 }
					else
					{
					alert('Project is not assing for this project');	
					}
				});
	}
	</script>
  
  
  
			  <script>
			  function pageleave(){
				  window.location.href='<?php $this->config->item('base_url')?>employee_attendance';
			  }
			  </script>