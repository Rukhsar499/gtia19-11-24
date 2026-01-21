<div class="main-content">
				<div class="page-content">
				<!--###############################MODAL SHOW ##################################-->
				<a href="#modal-progressform" id="on_holiday" role="button" class="green" data-toggle="modal" style="display:none"><button class="btn btn-xs btn-danger">
																<i class="ace-icon fa fa-trash-o bigger-120"></i>
															</button></a>
				
				<div id="modal-progressform" class="modal" tabindex="-1">
									<div class="modal-dialog">
										<div class="modal-content">
											<div class="modal-header">
												<button type="button" class="close" data-dismiss="modal">&times;</button>
												<h4 class="blue bigger">Progress Bar</h4>
											</div>
											
											<div class="alert  editprogressrow" style="display:none;">
																<button type="button" class="close" data-dismiss="alert">
																	<i class="ace-icon fa fa-times"></i>
																</button>

																<strong>
																	<i class="ace-icon fa fa-check"></i>
																	
																</strong>

																	You have successfully edited a  Employee .
																<br />
															</div>
															<div class="alert alert-danger progressediterror" style="display:none">
															

																<strong style="margin-left:154px;">
																Are you sure you want to delete this Employee?	
																	
																</strong>	
																
															</div>

											<div class="modal-body">
												<div class="row ">
												<div class = "col-xs-6 col-sm-6 col-md-4">&nbsp;</div>
												<div class = "col-xs-6 col-sm-6 col-md-6">
												
											 
											
													</div>
													<div class = "col-xs-6 col-sm-6 col-md-2">&nbsp;</div>
													</div>
												</div>
											
											<div class="modal-footer">
												

												
											</div>
										</div>
									</div>
								</div>
								
				
				<!--#######################################Modal SHOW END##########################################-->
					<div class="row">
						<div class="col-xs-12">
							<!-- PAGE CONTENT BEGINS -->
							<div class="page-header">
							<h1>
								Employee Table Section
								<small>
									<i class="ace-icon fa fa-angle-double-right"></i>
									Manage Employee Table
								</small>
							</h1>
						</div><!-- /.page-header -->
						
						<?php
						if(!empty($_GET['pagesuc'])):
						?>
						
						<div class="alert alert-success ">
																<button type="button" class="close" data-dismiss="alert">
																	<i class="ace-icon fa fa-times"></i>
																</button>

																<strong>
																	<i class="ace-icon fa fa-check"></i>
																	Well done!
																</strong>

																	You have successfully edited a  Master table.
																<br />
															</div>
															<?php
															endif;
															?>
															
															
															<?php
						if(!empty($_GET['pagedel'])):
						?>
						
						<div class="alert alert-success ">
																<button type="button" class="close" data-dismiss="alert">
																	<i class="ace-icon fa fa-times"></i>
																</button>

																<strong>
																	<i class="ace-icon fa fa-check"></i>
																	Well done!
																</strong>

																	You have successfully deleted a  Employe.
																<br />
															</div>
															<?php
															endif;
															?>
							<div class="row">
							<div class="box-header">
                  <input type="button" class="btn btn-primary" value="Add Employee" onclick="window.location.href='<?php echo $this->config->item('base_url');?>admin/add-employee.html'" />
                </div><!-- /.box-header -->
									<div class="col-xs-12">
										<table id="dynamic-table3" class="table table-striped table-bordered table-hover">
											<thead>
												<tr>
													<th class="center">
														<label class="pos-rel">
															<!--<input type="checkbox" class="ace" />-->
															#
															<span class="lbl"></span>
														</label>
													</th>
													<th>Portal Id</th>
													<th>Name</th>

													<th>Password</th>
													<th> Gross PM</th>
													<th>Basic</th>
													<th>HRA</th>
													<th>Medical</th>
													<th>Conveyance</th>
													<th>Special Allowance</th>
													
													<th> Status </th>
													
													<th></th>

													
												</tr>
											</thead>

											<tbody>
											<?php
											  if(!empty($employeedet))
											  {
											   foreach($employeedet as $employeelist)
											   {

                                               ?>
												<tr>
													<td class="center">
														<label class="pos-rel">
															<!--<input type="checkbox" class="ace" />-->
															
															<span class="lbl"></span>
														</label>
													</td>
                                                <td><?php echo htmlspecialchars($employeelist->portal_id); ?></td>
													<td>
														<?php echo htmlspecialchars($employeelist->name); ?>
													</td>
													<td><?php echo htmlspecialchars($employeelist->password); ?></td>
													<td><?php echo htmlspecialchars($employeelist->gross_pm); ?></td>
													
													<td><?php echo htmlspecialchars($employeelist->basic); ?></td>
													<td><?php echo htmlspecialchars($employeelist->hra); ?></td>
													<td><?php echo htmlspecialchars($employeelist->medical); ?></td>
													<td><?php echo htmlspecialchars($employeelist->conveyance); ?></td>
													<td><?php echo htmlspecialchars($employeelist->special_allowance); ?></td>

													 <?php
													  if(($employeelist->special_allowance)==1):
													?>
													
													<td class="hidden-480">
														<span class="label label-sm label-success">Active</span>
													</td>
													<?php
													else:
													?>
                                                       <td class="hidden-480">
														<span class="label label-sm label-warning">Inactive</span>
													</td>
													<?php
													endif;
													?> 

													<td>
														<div class="hidden-sm hidden-xs btn-group">
															<!--<a href="master_view.php?master_ID=<?php //echo htmlspecialchars($row['employeID']); ?>" role="button" class="green" data-toggle="modal"><button class="btn btn-xs btn-success " >
																<i class="ace-icon fa fa-search-plus bigger-120"></i>
															</button></a>-->
															
															<a href="<?php echo site_url('admin/edit-employee');?>/<?php echo urlencode(base64_encode($employeelist->employee_ID));?>" role="button" class="green" data-toggle="modal"><button class="btn btn-xs btn-info"  >
																<i class="ace-icon fa fa-pencil bigger-120"></i>
															</button></a>

															<a href="<?php echo site_url('admin/delete-employee');?>/<?php echo urlencode(base64_encode($employeelist->employee_ID));?>" role="button" class="green" data-toggle="modal"><button class="btn btn-xs btn-danger" >
																<i class="ace-icon fa fa-trash-o bigger-120"></i>
															</button></a>


															
															
														</div>

														
													</td>
												</tr>
                                                <?php
												
											     }
												}
												?>
												
											</tbody>
										</table>
									</div><!-- /.span -->
								</div>
                             <!-- <table>
							  <tr>
							  <td><input id = "oexceldownload" type="button" value="Download Excel"  class="btngeneral" style="float:left;margin-top:20px; width:300px;margin-left:25px;"/></td>
							  </tr>
							  </table> -->  
							
						</div><!-- /.col -->
					</div><!-- /.row -->
				</div><!-- /.page-content -->
			</div><!-- /.main-content -->
				
	<script>
$(document).ready(function(){
	
	$("#oexceldownload").click(function(){
	alert('hi');
		window.location.href="06largescale.php";
		/*var schoolID=53;
	var myinput = {schoolID:schoolID, itemdownload:true};
      $.ajax({
            type: "GET",
            url: "06largescale.php",
            dataType: "html",
	    data: myinput,
            success: function (data) {
	         alert(data);
           },
	  error: function (xmlHttpRequest, textStatus, errorThrown) {
               alert(errorThrown);
           }
});	
	*/	
	});
});
</script> 
	

		
		 <script type="text/javascript">
			jQuery(function($) {
				//initiate dataTables plugin
				var oTable1 = 
				$('#dynamic-table3')
				//.wrap("<div class='dataTables_borderWrap' />")   //if you are applying horizontal scrolling (sScrollX)
				.dataTable( {
					bAutoWidth: false,
					"aoColumns": [
					  { "bSortable": false },
					  null, null,null, null, null,null,null,null,null,null,
					  { "bSortable": false }
					],
					"aaSorting": [],
			
					//,
					//"sScrollY": "200px",
					//"bPaginate": false,
			
					//"sScrollX": "100%",
					//"sScrollXInner": "120%",
					//"bScrollCollapse": true,
					//Note: if you are applying horizontal scrolling (sScrollX) on a ".table-bordered"
					//you may want to wrap the table inside a "div.dataTables_borderWrap" element
			
					//"iDisplayLength": 50
			    } );
				//oTable1.fnAdjustColumnSizing();
			
			
				
			})
		</script>