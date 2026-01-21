<link rel = "stylesheet" type = "text/css" href = "<?php echo base_url(); ?>css/jquery-ui.css">
<link rel = "stylesheet" type = "text/css" href = "<?php echo base_url(); ?>css/datebithin.css">
<section class="content-header">
<!-------- Search section Start--------------------->

  <div class="container-fluid">
  <h2>Advanced Search</h2>
  
  <form name="advancedsearch" method="post" action="<?php echo base_url('admin/empsalaryapprovesearchResult');?>">
    <div class="row">
    <div class="col-sm-4" >
	 <label>Project </label>
	    <select class="form-control" id="projhrmngr" name="projhrmngr" onchange="mymngrID(this.value);" required>
		  <option value="">Please Select Project</option>
		  <?php
		  foreach($advancedproj as $proj){?>
			  
			<option value="<?php echo $proj->project_id?>"><?php echo $proj->project_name?></option>
         <?php			
		  }
		  ?>
		</select>
	</div>
    <div class="col-sm-4" >
	 <label>Manager </label>
		<select class="form-control" name="mngrID" id="mngrID" onchange="empprojmode(this.value)" >
		  <option value="">Please Select Manager</option>
		  <?php
		  foreach($advancedmng as $mngr){?>
			  
			<option value="<?php echo $mngr->manager_id?>"><?php echo $mngr->name?></option>
         <?php			
		  }
		  ?>
		</select>
	</div>
	<div class="row">
    <div class="col-sm-4" >
	 &nbsp;
	</div>
    <div class="col-sm-4" >
	 &nbsp;
	</div>
	
  </div>
   </br/>
 
   <div class="row">
		<div class="col-sm-4" ><label>Form Date </label><input type="text" class="form-control datepicker" name="join_date" id="join_date" placeholder=" Joining Date" data-date-format="dd-mm-yyyy" ></div>
		<div class="col-sm-4" ><label>To Date </label><input type="text" class=" form-control datepicker" name="join_date2" id="join_date2" placeholder=" Joining Date" data-date-format="dd-mm-yyyy" ></div>
   </div>
   <br/>
                       <div class="clearfix form-actions">
										<div class="col-md-offset-3 col-md-9">
											<button class="btn btn-info productsubmit" type="submit" name="submit">
												<i class="ace-icon fa fa-check bigger-110 "></i>
												Submit
											</button>

											&nbsp; &nbsp; &nbsp;
											<button class="btn" type="reset" name="reset">
												<i class="ace-icon fa fa-undo bigger-110"></i>
												Reset
											</button>
										</div>
                        </div>
						</form>
  
</div>
<br/>
 <!---------- Search section End--------------------->
  
          <h1>
          Employee Salary List
            <small>Control Panel</small>
          </h1>
        </section>

        <!-- Main content -->
        <section class="content">
		<div class="container">
  
  

  <!-- Modal -->
  <div class="modal fade" id="myModalsalary" role="dialog">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal" id="remID">&times;</button>
          <h4 class="modal-title" id="nameecode">Modal Header</h4>
		  <input type="hidden" name="employee_name" id="employee_name" value="">
		   <input type="hidden" name="portal_id" id="portal_id" value="">
        </div>
        <div class="modal-body">
		
		<!-----############SALARY CONTENT SATRT############------>
		
		<div class="row">
		
		<div class="col-sm-3">
	<div class="form-group">
      <label for="usr">Total working Days:</label>
      <input type="text" class="form-control" id="total_working_day" name="total_working_day" value="0">
    </div> 
	</div>
	<div class="col-sm-2">
	<div class="form-group">
      <label for="usr">Days Payable:</label>
      <input type="text" class="form-control" id="days_payable" name="days_payable" value="0">
    </div> 
	</div>
	<div class="col-sm-2">
	<div class="form-group">
      
      <input type="text" class="form-control" id="approve_date" name="approve_date" value="0">
    </div>
	</div>
	
	<div class="col-sm-2">
	<div class="form-group">
      
      <input type="text" class="form-control" id="employee_ID" name="employee_ID" value="0">
    </div>
	</div>
	
	<div class="col-sm-2">
	<div class="form-group">
      
      <input type="text" class="form-control" id="salary_ID" name="salary_ID" value="0">
    </div>
	</div>
		
		 </div>
          
	<div class="row">	  
	<div class="col-sm-2">
	<div class="form-group">
      <label for="usr">Basic:</label>
      <input type="text" class="form-control" id="basic" name="basic" value="0">
    </div> 
	</div>
  <div class="col-sm-2">
   <div class="form-group">
      <label for="usr">Hra:</label>
      <input type="text" class="form-control" id="hra" name="hra" value="0">
    </div> 
  </div>
  <div class="col-sm-2">
  
  <div class="form-group">
      <label for="usr">Medical Allowance:</label>
      <input type="text" class="form-control" id="medical" name="medical" value="0">
    </div> 
  </div>
  <div class="col-sm-2">
	<div class="form-group">
      <label for="usr">Conveyance:</label>
      <input type="text" class="form-control" id="conveyance" name="conveyance" value="0">
    </div> 
	</div>
	<div class="col-sm-2">
	<div class="form-group">
      <label for="usr">Spesial Allowance:</label>
      <input type="text" class="form-control" id="special_allowance" name="special_allowance" value="0">
    </div> 
	</div>
  <div class="col-sm-2">
   <div class="form-group">
      <label for="usr">Gross Pm:</label>
      <input type="text" class="form-control" id="gross_pm" name="gross_pm" value="0">
    </div> 
  </div>
	</div>

   
 <!-------------########## EARNED BASIC HRA START #################################-------->
 
  <div class="row">	  
	<div class="col-sm-4">
	<div class="form-group">
      <label for="usr">Earned Basic:</label>
      <input type="text" class="form-control" id="earned_basic" name="earned_basic" value="0">
    </div> 
	</div>
  <div class="col-sm-4">
   <div class="form-group">
      <label for="usr">Earned Hra:</label>
      <input type="text" class="form-control" id="earned_hra" name="earned_hra" value="0">
    </div> 
  </div>
  <div class="col-sm-4">
  <div class="form-group">
      <label for="usr">Earned Medical:</label>
      <input type="text" class="form-control" id="earned_medical" name="earned_medical" value="0">
    </div> 
   </div>
	</div>
	
	  <div class="row">	  
	<div class="col-sm-3">
	<div class="form-group">
      <label for="usr">Earned Conveyance:</label>
      <input type="text" class="form-control" id="earned_conveyance" name="earned_conveyance" value="0">
    </div> 
	</div>
  <div class="col-sm-3">
   <div class="form-group">
      <label for="usr">Earned Special Allowence:</label>
      <input type="text" class="form-control" id="earned_special_allowance" name="earned_special_allowance" value="0">
    </div> 
  </div>
  <div class="col-sm-3">
  <div class="form-group">
      <label for="usr">Total Earns:</label>
      <input type="text" class="form-control" id="total_earns" name="total_earns" value="0">
    </div> 
   </div>
   <div class="col-sm-3">
	<div class="form-group">
      <label for="usr">PF:</label>
      <input type="text" class="form-control" id="pf" name="pf" value="0">
    </div> 
	</div>
	</div>

   <!-------------########## EARNED BASIC HRA END #################################-------->
   <!----------------####### PF ESIC START ########################################-------->
   
    <div class="row">	  
	
  <div class="col-sm-2">
   <div class="form-group">
      <label for="usr">ESIC:</label>
      <input type="text" class="form-control" id="esic" name="esic" value="0">
    </div> 
  </div>
  <div class="col-sm-2">
  <div class="form-group">
      <label for="usr">PTAX:</label>
      <input type="text" class="form-control" id="ptax" name="ptax" value="0">
    </div> 
   </div>
   <div class="col-sm-2">
  <div class="form-group">
      <label for="usr">TDS:</label>
      <input type="text" class="form-control" id="tds" name="tds" value="0">
    </div> 
   </div>
   <div class="col-sm-3">
  <div class="form-group">
      <label for="usr">TOTAL DEDUCTION:</label>
      <input type="text" class="form-control" id="total_deduction" name="total_deduction" value="0">
    </div> 
   </div>
   <div class="col-sm-3">
  <div class="form-group">
      <label for="usr">NET SALARY:</label>
      <input type="text" class="form-control" id="net_salary" name="net_salary" value="0">
    </div> 
   </div>
	</div>
   
   <!----------------####### PF ESIC END ########################################-------->
   <!----------------####### Incentive Project Allow Start ########################################-------->
   
   <div class="row">	  
	<div class="col-sm-2">
	<div class="form-group">
      <label for="usr">INCENTIVE:</label>
      <input type="text" class="form-control" id="incentive" name="incentive" value="0">
    </div> 
	</div>
  <div class="col-sm-2">
   <div class="form-group">
      <label for="usr">PROJECT ALLOW:</label>
      <input type="text" class="form-control" id="project_allow" name="project_allow" value="0">
    </div> 
  </div>
  <div class="col-sm-2">
  <div class="form-group">
      <label for="usr">ARREAR:</label>
      <input type="text" class="form-control" id="arrear" name="arrear" value="0">
    </div> 
   </div>
   <div class="col-sm-3">
  <div class="form-group">
      <label for="usr">ADVANCE PAID:</label>
      <input type="text" class="form-control" id="advanced_paid" name="advanced_paid" value="0">
    </div> 
   </div>
   <div class="col-sm-3">
  <div class="form-group">
      <label for="usr">ADVANCE RECOVER:</label>
      <input type="text" class="form-control" id="deduction_recover" name="deduction_recover" value="0">
    </div> 
   </div>
	</div>
   
   <!----------------####### Incentive Project Allow END ########################################-------->
   
   <!----------------####### Net Payable salary start ########################################-------->
   
               <div class="row">	  
	<div class="col-sm-3">
	<div class="form-group">
      <label for="usr">Net Payable salary:</label>
      <input type="text" class="form-control" id="net_payable_salary" name="net_payable_salary" value="0">
    </div> 
	</div>
  <div class="col-sm-2">
   <div class="form-group">
      <label for="usr">EPF CO:</label>
      <input type="text" class="form-control" id="epf_company" name="epf_company" value="0">
    </div> 
  </div>
  <div class="col-sm-2">
  <div class="form-group">
      <label for="usr">ESIC CO:</label>
      <input type="text" class="form-control" id="esicco_company" name="esicco_company" value="0">
    </div> 
   </div>
   <div class="col-sm-2">
  <div class="form-group">
      <label for="usr">Statutory Bonus :</label>
      <input type="text" class="form-control" id="statutory_bonus" name="statutory_bonus" value="0">
    </div> 
   </div>
   <div class="col-sm-3">
  <div class="form-group">
      <label for="usr">Total Employer contribution :</label>
      <input type="text" class="form-control" id="total_emp_contributn" name="total_emp_contributn" value="0">
    </div> 
   </div>
	</div>
   
   <!----------------####### Net Payable salary End ########################################-------->
   
   <!----------------####### Ctc Per anium start ########################################-------->
   
   <div class="row">	  
	<div class="col-sm-4">
	<div class="form-group">
      <label for="usr">CTC PM:</label>
      <input type="text" class="form-control" id="ctc_pm" name="ctc_pm" value="0">
    </div> 
	</div>
  <div class="col-sm-4">
   <div class="form-group">
      <label for="usr">CtC PA </label>
      <input type="text" class="form-control" id="ctc_pa" name="ctc_pa" value="0">
    </div> 
  </div>
  <div class="col-sm-4">
  <div class="form-group">
  <label for="usr">Please Approved</label>
      <button type="button" class="btn btn-success form-control" id="approvedme">Submit</button>
    </div> 
   </div>
	</div>
   
   <!----------------####### Ctc Per anium END ########################################-------->
		  
		  <!-----############SALARY CONTENT END############------>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
        </div>
      </div>
    </div>
  </div>
</div>
          <div class="row">
            <div class="col-xs-12">
              <div class="box">
                <div class="box-header">
                
                </div><!-- /.box-header -->
                <div class="box-body">
				<form name="frm" method="post" action="" >
                  <table id="example1" class="table table-bordered table-striped table2excel">
                    <thead>
                      <tr>
                        <th>Employee Name</th>
                        
                        <th>Employee Code</th>
						<th>Approve Date</th>
                        <th>Total working days</th>
						<th>Payable days</th>
                        <th>Appby Manager</th>
						
						
						
                      </tr>
                    </thead>
                    <tbody>
                      
                        <?php
                      if(!empty($empsalarydetails))
                      {
                       foreach($empsalarydetails as $row)
                       {
						   $datet=explode("-",$row->approve_date);
                         $arrival_date=getdobf($row->approve_date); 
						 if(!empty($datet)){
						 $d=cal_days_in_month(CAL_GREGORIAN,$datet[1],$datet[2]);
						 }
                       ?>
                        <tr id="abc<?php echo $row->employee_ID; ?>">
                          
						  <td><?php echo $row->name; ?></td>
						  <td><?php echo $row->ecode; ?></td>
						  <td><?php echo $arrival_date; ?></td>
						  <td><?php echo $d;?></td>
						   <td><?php echo $row->total_attendence;?></td>
						  <td>
						    <?php
							 $statloc=salaryactivecheck($row->employee_ID,$row->approve_date);
                              if(!empty($statloc)){							
							  ?>
							  <button type="button" class="btn btn-success" onclick="checkapprovesalary('<?php echo $row->employee_ID ?>','<?php echo $row->approve_date ?>','<?php echo $statloc ?>')" data-toggle="modal" data-target="#myModalsalary">Approved</button>
						  
						  <?php
							  }
							  else{
							  ?>
							  <button type="button" class="btn btn-warning" onclick="checkapprovesalary('<?php echo $row->employee_ID ?>','<?php echo $row->approve_date ?>','<?php echo $statloc ?>')" data-toggle="modal" data-target="#myModalsalary">Pending</button>							  <?php
							  }
							  ?>
						  </td>
						   </tr>
						   <?php
                       }
                      }
                      ?>
                       
                    </tbody>
                    <tfoot>
                     
                         <tr class="noExl">
                        <th>Employee Name</th>
                        
                        <th>Employee Code</th>
						<th>Approve Date</th>
                        <th>Total working days</th>
						<th>Payable days</th>
                        <th>Appby Manager</th>
						
						
						
                      </tr>
						
                     
                    </tfoot>
                  </table>
				  <div class="clearfix form-actions">
										<div class="col-md-offset-3 col-md-9">
											<button class="btn btn-info productsubmit" type="button" name="submit" onclick="exportme();">
												<i class="ace-icon fa fa-check bigger-110 "></i>
												export
											</button>

											&nbsp; &nbsp; &nbsp;
											<button class="btn" type="reset" name="reset">
												<i class="ace-icon fa fa-undo bigger-110"></i>
												Reset
											</button>
										</div>
									</div>
									</div>
				  </form>
                </div><!-- /.box-body -->
              </div><!-- /.box -->
            </div><!-- /.col -->
          </div><!-- /.row -->
        </section><!-- /.content -->
		
		
		
		
		
		<script type="text/javascript">
		function empprojmode(projid){
			
			var mngrID=$("#mngrID").val();
			$.post('<?php echo base_url().'admin/gethrmngremployee' ?>',
			{
	      projid : projid,
		  mngrID : mngrID
			},function(data,status)
			{
               
                if(data){
					
					$("#empprojmod").html(data);
	
                 }
					else
					{
					alert('employee not assing for this project and manager');	
					}
				});
			
		}
		</script>
		<script type="text/javascript">
		function mymngrID(val){
			
			$.post('<?php echo base_url().'admin/gethrManagersByprojectid' ?>',
			{
	      val : val
		
			},function(data,status)
			{
               //alert(data);
                if(data){
					
					$("#mngrID").html(data);
	
                 }
					else
					{
					alert('Project is not assing for this project');	
					}
				});
		}
		</script>
		<script>
				$(function(){
				$(".datepicker").datepicker({ dateFormat: 'dd/mm/yy' });
				});
			</script>
		
		<script>
		function checkapprovesalary(empID,approvedate,salaryID){
			alert(salaryID);
			var totalwday=$("#abc"+empID).find('td:eq(3)').html();
			var payableday=$("#abc"+empID).find('td:eq(4)').html();
			var name=$("#abc"+empID).find('td:eq(0)').html();
			var ecode=$("#abc"+empID).find('td:eq(1)').html();
			$("#nameecode").html(name+"("+ecode+")");
			$("#total_working_day").val(totalwday);
			$("#days_payable").val(payableday);
			$("#employee_ID").val(empID);
			$("#approve_date").val(approvedate);
			$("#salary_ID").val(salaryID);
			$("#employee_name").val(name);
			$("#portal_id").val(ecode);
			
			$.post('<?php echo base_url().'admin/getsalarydetails' ?>',
			{
	      empID : empID,
	      totalwday : totalwday,
		  payableday:payableday,
		  salaryID:salaryID
			},function(data,status)
			{
               //alert(data);
                if(data){
					
					var result=data.split("_");
					
					$("#basic").val(result[0]);
					$("#hra").val(result[1]);
					$("#medical").val(result[2]);
					$("#conveyance").val(result[3]);
					$("#special_allowance").val(result[4]);
					$("#earned_basic").val(result[5]);
					$("#earned_hra").val(result[6]);
					$("#earned_medical").val(result[7]);
					$("#earned_conveyance").val(result[8]);
					$("#earned_special_allowance").val(result[9]);
					$("#total_earns").val(result[10]);
					$("#pf").val(result[11]);
					$("#esic").val(result[12]);
					$("#ptax").val(result[13]);
					$("#tds").val(result[14]);
					$("#total_deduction").val(result[15]);
					$("#net_salary").val(result[16]);
					$("#incentive").val(result[17]);
					$("#project_allow").val(result[18]);
					$("#arrear").val(result[19]);
					$("#advanced_paid").val(result[20]);
					$("#deduction_recover").val(result[21]);
					$("#net_payable_salary").val(result[22]);
					$("#epf_company").val(result[23]);
					$("#esicco_company").val(result[24]);
					$("#ctc_pm").val(result[25]);
					$("#ctc_pa").val(result[26]);
					$("#gross_pm").val(result[27]);
					$("#employee_name").val(result[28]);
					$("#salary_ID").val(result[29]);
			        $("#portal_id").val(result[30]);
					$("#statutory_bonus").val(result[31]);
					$("#total_emp_contributn").val(result[32]);
					
	
                 }
					else
					{
					alert('Property Not Inserted Into The System');	
					}
				});
			 
		}
		</script>
		
		<script>
		
		setInterval(alertFuncsalary, 1000);
		function alertFuncsalary() {
         var basic=$("#basic").val();
		 var hra=$("#hra").val();
		 var medical=$("#medical").val();
		 var conveyance=$("#conveyance").val();
		 var special_allowance=$("#special_allowance").val();
		 var total_working_day=$("#total_working_day").val();
		 var days_payable=$("#days_payable").val();
		 var esic="";
		 var pf="";
		 var ptax="";
		 var tds="";
		 
		 var earned_basic= (parseFloat(basic)/parseFloat(total_working_day))* parseFloat(days_payable);
		 
		    $("#earned_basic").val(earned_basic.toFixed(2));
			
		 var earned_hra=(parseFloat(hra)/parseFloat(total_working_day))* parseFloat(days_payable);

            $("#earned_hra").val(earned_hra.toFixed(2));
			
         var earned_medical=(parseFloat(medical)/parseFloat(total_working_day))* parseFloat(days_payable);
         $("#earned_medical").val(earned_medical.toFixed(2));

         var earned_conveyance=(parseFloat(conveyance)/parseFloat(total_working_day))* parseFloat(days_payable);
         $("#earned_conveyance").val(earned_conveyance.toFixed(2));
		 
		 var earned_special_allowance=(parseFloat(special_allowance)/parseFloat(total_working_day))* parseFloat(days_payable);
         $("#earned_special_allowance").val(earned_special_allowance.toFixed(2));
		 
		 var total_earns=parseFloat(earned_basic.toFixed(2))+parseFloat(earned_hra.toFixed(2))+parseFloat(earned_medical.toFixed(2))+parseFloat(earned_conveyance.toFixed(2))+parseFloat(earned_special_allowance.toFixed(2));
  		   $("#total_earns").val(total_earns);
		   
		   if(earned_basic<=15000){
				 	
					 pf= ((12/100)*parseFloat(earned_basic)).toFixed(2);
				}
				else{
					
				  pf=0;	
				}
				$("#pf").val(pf);
			
     
	   
	   if(total_earns<=21000){
					
				 esic=((1.75/100)*parseFloat(total_earns)).toFixed(2);	
					
				}
				else{
					
					 esic=0;
				}
		  $("#esic").val(esic);
		  
		   ptax= $("#ptax").val();
		   tds=$("#tds").val();
		  var esic=$("#esic").val();
		  var pf=$("#pf").val();
		  //alert(ptax);
		  var total_deduction=parseFloat(pf)+parseFloat(esic)+parseFloat(ptax)+parseFloat(tds);
		  //alert(total_deduction);
		  $("#total_deduction").val(total_deduction);
		  var net_salary=parseFloat(total_earns)-parseFloat(total_deduction);
		  $("#net_salary").val(net_salary);
		  var incentive=$("#incentive").val();
		  var project_allow=$("#project_allow").val();
		  var arrear=$("#arrear").val();
		  var advanced_paid=$("#advanced_paid").val();
		  var deduction_recover=$("#deduction_recover").val();
		  var net_payable_salary=parseFloat(net_salary)+parseFloat(incentive)+parseFloat(project_allow)+parseFloat(arrear)+parseFloat(advanced_paid)-parseFloat(deduction_recover);
		  $("#net_payable_salary").val(net_payable_salary);
		  
		  if(earned_basic<=15000){
				 	
					var epf_company= ((13.36/100)*parseFloat(earned_basic)).toFixed(2);
					
				}
				else{
					
				 var epf_company=0;	
				}
				$("#epf_company").val(epf_company);
				
				if(total_earns<=21000){
					
				var esicco_company=((4.75/100)* parseFloat(total_earns)).toFixed(2);	
					
				}
				else{
					
					var esicco_company=0;
				}
				$("#esicco_company").val(esicco_company);
				var statutory_bonus=$("#statutory_bonus").val();
				var total_emp_contributn =parseFloat(epf_company)+parseFloat(esicco_company)+parseFloat(statutory_bonus);
				$("#total_emp_contributn").val(total_emp_contributn);
				var ctc_pm=parseFloat(total_earns)+parseFloat(incentive)+parseFloat(project_allow)+parseFloat(arrear)+parseFloat(epf_company)+parseFloat(esicco_company);
				$("#ctc_pm").val(ctc_pm);
				
				var ctc_pa=12*parseFloat(ctc_pm);
				$("#ctc_pa").val(ctc_pa.toFixed(2));
				
	 }
		</script>
	<script>
	$(document).ready(function(){
		
	$("#approvedme").click(function(){
		
		alert('hi');
	var name=$("#employee_name").val();
	var portal_id=$("#portal_id").val();	
	 var salary_ID=$("#salary_ID").val();	
	  var employee_ID=$("#employee_ID").val();
      var approve_date=$("#approve_date").val();	  
	  var total_working_day=$("#total_working_day").val();
	  var days_payable=$("#days_payable").val();	
	  var basic=$("#basic").val();
	  var hra=$("#hra").val();
	  var medical=$("#medical").val();
	  var conveyance=$("#conveyance").val();
	  var special_allowance=$("#special_allowance").val();	
	  var earned_basic=$("#earned_basic").val();
      var earned_hra=$("#earned_hra").val();
      var earned_medical=$("#earned_medical").val();
      var earned_conveyance=$("#earned_conveyance").val();
      var earned_special_allowance=$("#earned_special_allowance").val();
      var total_earns=$("#total_earns").val();
      var pf= $("#pf").val();
      var esic=$("#esic").val();
      var ptax= $("#ptax").val();
	  var tds=$("#tds").val();
      var total_deduction=$("#total_deduction").val();
      var net_salary= $("#net_salary").val();
	  var incentive=$("#incentive").val();
	  var project_allow=$("#project_allow").val();
	  var arrear=$("#arrear").val();
	  var advanced_paid=$("#advanced_paid").val();
	  var deduction_recover=$("#deduction_recover").val(); 
	  var net_payable_salary=$("#net_payable_salary").val();
	  var epf_company=$("#epf_company").val();
	  var esicco_company=$("#esicco_company").val();
	  var statutory_bonus=$("#statutory_bonus").val();
	  var total_emp_contributn=$("#total_emp_contributn").val();
	  var ctc_pm=$("#ctc_pm").val(); 
	  var ctc_pa=$("#ctc_pa").val();
	  var gross_pm=$("#gross_pm").val();
	  alert(statutory_bonus);

       $.post('<?php echo base_url().'admin/updatesalarydetails' ?>',
			{
		  name:name,
          portal_id:portal_id,		  
	      employee_ID : employee_ID,
		  salary_ID:salary_ID,
		  approve_date :approve_date,
		  total_working_day:total_working_day,
		  days_payable:days_payable,
		  basic:basic,
		  hra:hra,
		  medical:medical,
		  conveyance:conveyance,
		  special_allowance:special_allowance,
		  earned_basic:earned_basic,
		  earned_hra:earned_hra,
		  earned_medical:earned_medical,
		  earned_conveyance:earned_conveyance,
		  earned_special_allowance:earned_special_allowance,
		  total_earns:total_earns,
		  pf:pf,
		  esic:esic,
		  ptax:ptax,
		  tds:tds,
		  total_deduction:total_deduction,
		  net_salary:net_salary,
		  incentive:incentive,
		  project_allow:project_allow,
		  arrear:arrear,
		  advanced_paid:advanced_paid,
		  deduction_recover:deduction_recover,
		  net_payable_salary:net_payable_salary,
		  epf_company:epf_company,
		  esicco_company:esicco_company,
		  statutory_bonus:statutory_bonus,
		  total_emp_contributn:total_emp_contributn,
		  ctc_pm:ctc_pm,
		  ctc_pa:ctc_pa,
		  gross_pm:gross_pm
		  
		  
		  
		  
		
			},function(data,status)
			{
               alert(data);
                if(data){
					alert(employee_ID);
					$("#salary_ID").val(data);
					
					$("#abc"+employee_ID).find('td:eq(5)').html(data);
					 $("#remID").trigger('click');
	
                 }
					else
					{
					alert('Project is not assing for this project');	
					}
				});	  


    });	
		
	});	
    </script>	