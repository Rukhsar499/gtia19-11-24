 
<link href="<?php echo $this->config->item('base_url');?>assets/front/css/jquery-ui.css" rel="stylesheet">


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
<div class="container">
 
  

  <!-- Modal -->
  <div class="modal fade" id="myModal" role="dialog">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h4 class="modal-title">Notice Details</h4>
        </div>
        <div class="modal-body" id="noticed">
          
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
        </div>
      </div>
    </div>
  </div>
</div>
<div class="contain">
	<section>
	<div class="col-md-12"><h2><p class="two"> View Archive Notice </p></h2>
	</div>
	<table class="table table-bordered">
    <thead>
        <tr>
        <th>Notice Date</th>
        <th>Notice Title</th>
        <th>Notice Details</th>
		<th>View</th>
        </tr>
    </thead>
    <tbody>
	<?php
	  
	  
	  if(!empty($noticedetails))
	  {	  
	  foreach($noticedetails as $notice)
	  {
	  ?>
       <tr>
        <td><?php echo getreginedatef($notice->notice_date) ;?></td>
        
		<td><?php echo $notice->notice_name ;?></td>
        <td>
		<?php	

           echo substr($notice->notice_des,0,10)."......";		
		
		?>
		</td>
		<td><button type="button" class="btn btn-info btn-lg" data-toggle="modal" data-target="#myModal" onclick="viewnoticedetails(<?php echo $notice->notice_id ;?>)">View Notice</button></td>
      </tr>
      <?php
	  }
	  }
	  ?>
      
    </tbody>
  </table>
	</section>
	</div>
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