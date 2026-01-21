 <table width="800px" style="border:1px solid #000000;">
 <tr>
 <td width="250px;">
 <?php $root=$_SERVER['DOCUMENT_ROOT'];//echo $root;die;?>
 <img src="<?php echo $root;?>/rtnsaccount/assets/images/lmn.png" alt="" height="" width=""/>
 </td>
 <td align="center" width="300px;">
 <p>RT Network Solutions Pvt Ltd
 <br/>40B Princep Street,3rd floor 
 <br/>Kolkata  700 072 India
</p>
  </td>
  <td width="250px">
  &nbsp;
  </td>
 </tr>
   <tr>
   <td colspan="3" align="center" >
   Payslip for the month of <?php if(!empty($payslipmonthname)){echo $payslipmonthname ;}  ?> <?php if(!empty($payslipyear)){echo $payslipyear ;}  ?>
   </td>
   </tr>
 </table>
 <?php if(!empty($paysliplistpdf)){?>
 <table width="800px" style="border:1px solid #000000;">
 <tr>
 <td align="left" style="color: #000000;font:normal 12px arial;">Emp Code :</td>
 <td align="left" style="color: #000000;font:normal 12px arial;"><?php echo $paysliplistpdf->portal_id ;?></td>
 <td align="left" style="color: #000000;font:normal 12px arial;">Name :</td>
 <td align="left" style="color: #000000;font:normal 12px arial;"><?php echo $paysliplistpdf->name ;?></td>
 <td align="left" style="color: #000000;font:normal 12px arial;">Designation :</td>
 <td align="left" style="color: #000000;font:normal 12px arial;"><?php echo $paysliplistpdf->designation;?></td>
 </tr>
  <tr>
 <td style="color: #000000;font:normal 12px arial;">Branch :</td>
 <td style="color: #000000;font:normal 12px arial;"><?php echo $paysliplistpdf->branch;?></td>
 <td style="color: #000000;font:normal 12px arial;">Project :</td>
 <td style="color: #000000;font:normal 12px arial;"><?php echo $paysliplistpdf->project;?></td>
 <td style="color: #000000;font:normal 12px arial;">DOJ :</td>
 <td style="color: #000000;font:normal 12px arial;"><?php echo getreginedatef($paysliplistpdf->join_date);?></td>
 </tr>
 <tr>
 <td style="color: #000000;font:normal 12px arial;">UAN :</td>
 <td style="color: #000000;font:normal 12px arial;"><?php echo $paysliplistpdf->uan;?></td>
 <td style="color: #000000;font:normal 12px arial;">ESIC No :</td>
 <td style="color: #000000;font:normal 12px arial;"><?php echo $paysliplistpdf->esinumber;?></td>
 <td style="color: #000000;font:normal 12px arial;">PAN :</td>
 <td style="color: #000000;font:normal 12px arial;"><?php echo $paysliplistpdf->pan;?></td>
 </tr>
 <tr>
 <td style="color: #000000;font:normal 12px arial;">Bank Name :</td>
 <td style="color: #000000;font:normal 12px arial;"><?php echo $paysliplistpdf->bankname;?></td>
 <td style="color: #000000;font:normal 12px arial;">A/C No :</td>
 <td style="color: #000000;font:normal 12px arial;"><?php echo $paysliplistpdf->account_number;?></td>
 <td style="color: #000000;font:normal 12px arial;">Aadhar :</td>
 <td style="color: #000000;font:normal 12px arial;"><?php echo $paysliplistpdf->adhaar;?></td>
 </tr>
 </table>
 <table width="800px" style="border:1px solid #000000;" >
 <tr>
 <td style="color: #000000;font:normal 12px arial;">Total Days:</td>
 <td style="color: #000000;font:normal 12px arial;"><?php echo $paysliplistpdf->total_working_day;?></td>
 <td style="color: #000000;font:normal 12px arial;">Days Present :</td>
 <td style="color: #000000;font:normal 12px arial;"><?php echo $paysliplistpdf->days_payable;?></td>
 <td style="color: #000000;font:normal 12px arial;">PH/WEO :</td>
 <td style="color: #000000;font:normal 12px arial;">0.00</td>
 
 <td style="color: #000000;font:normal 12px arial;">LWP/Absent :</td>
 <td style="color: #000000;font:normal 12px arial;"><?php echo ($paysliplistpdf->total_working_day)-( $paysliplistpdf->days_payable)?></td>
 </tr>
 </table>
 <table width="800px" style="border:0px solid #FF0000;" >
 <tr>
 <td style="border:1px solid #000000" valign="top">
 <table width="400px;">
 <tr>
 <td align="left" style="font-size:bold" style="border:1px solid #000000">Earnings</td>
 <td align="right" style="border:1px solid #000000">Amount</td>
 </tr>
 <tr>
 <td align="left" style="color: #000000;font:normal 12px arial;">Basic Salary:</td>
 <td align="right" style="color: #000000;font:normal 12px arial;"><?php echo $paysliplistpdf->earned_basic ;?></td>
 </tr>
 <tr>
 <td align="left" style="color: #000000;font:normal 12px arial;">HRA:</td>
 <td align="right" style="color: #000000;font:normal 12px arial;"><?php echo $paysliplistpdf->earned_hra  ;?></td>
 </tr>
 <tr>
 <td align="left" style="color: #000000;font:normal 12px arial;">Medical Allowance:</td>
 <td align="right" style="color: #000000;font:normal 12px arial;"><?php echo $paysliplistpdf->earned_medical  ;?></td>
 </tr>
 <tr>
 <td align="left" style="color: #000000;font:normal 12px arial;">Conveyance Allowance:</td>
 <td align="right" style="color: #000000;font:normal 12px arial;"><?php echo $paysliplistpdf->earned_conveyance   ;?></td>
 </tr>
 <tr>
 <td align="left" style="color: #000000;font:normal 12px arial;">Special Allowance:</td>
 <td align="right" style="color: #000000;font:normal 12px arial;"><?php echo $paysliplistpdf->earned_special_allowance   ;?></td>
 </tr>
 

  </table>
 </td>
 <td style="border:1px solid #000000" valign="top" >
 
 <table width="400px;">
 <tr>
 <td align="left" style="border:1px solid #000000">Deductions</td>
 <td align="right" style="border:1px solid #000000">Amount</td>
 </tr>
 <tr>
 <td align="left" style="color: #000000;font:normal 12px arial;">Provident Fund:</td>
 <td align="right" style="color: #000000;font:normal 12px arial;"><?php echo $paysliplistpdf->pf  ;?></td>
 </tr>
 <tr>
 <td align="left" style="color: #000000;font:normal 12px arial;">ESIC:</td>
 <td align="right" style="color: #000000;font:normal 12px arial;"><?php echo $paysliplistpdf->esic ;?></td>
 </tr>
 <tr>
 <td align="left" style="color: #000000;font:normal 12px arial;">Professional Tax:</td>
 <td align="right" style="color: #000000;font:normal 12px arial;"><?php echo $paysliplistpdf->ptax ;?></td>
 </tr>
 <tr>
 <td align="left" style="color: #000000;font:normal 12px arial;">TDS:</td>
 <td align="right" style="color: #000000;font:normal 12px arial;"><?php echo $paysliplistpdf->tds  ;?></td>
 </tr>
 <tr>
 <td align="left" style="color: #000000;font:normal 12px arial;">&nbsp;</td>
 <td align="right" style="color: #000000;font:normal 12px arial;">&nbsp;</td>
 </tr>
 <tr>
 <td align="left" style="color: #000000;font:normal 12px arial;">&nbsp;</td>
 <td align="right" style="color: #000000;font:normal 12px arial;">&nbsp;</td>
 </tr>
 <tr>
 <td align="left" style="border:1px solid #000000">Total Deduction</td>
 <td align="right" style="border:1px solid #000000"><?php echo $paysliplistpdf->total_deduction  ;?></td>
 </tr>
 </table>
 </td>
 
 </tr>
 </table>
 <table width="800px" style="border:0px solid #FF0000;" >
 <tr>
 <td style="border:1px solid #000000" width="400px;">
 <table width="400px;">
 <tr>
 <td align="left">Total Earnings</td>
 <td align="right" ><?php echo $paysliplistpdf->total_earns ;?></td>
 </tr>
 
 </table>
 </td>
 <td style="border:1px solid #000000" width="400px;">
 <table width="400px">
 
 <tr>
 <td align="left">Net Salary:</td>
 <td align="right"> <?php echo $paysliplistpdf->net_salary   ;?></td>
 </tr>
 
 
 </table>
 </td>
 </tr>
 </table>
 <table width="800px" style="border:0px solid #000000;" >
 <tr>
 <td style="border:1px solid #000000">
 <table width="400px;">
 <tr>
 <td align="left" style="color: #000000;font:normal 12px arial;">Employer EPF</td>
 <td align="right" style="color: #000000;font:normal 12px arial;"><?php echo $paysliplistpdf->epf_company   ;?></td>
 </tr>
 <tr>
 <td align="left" style="color: #000000;font:normal 12px arial;">Employer ESIC</td>
 <td align="right" style="color: #000000;font:normal 12px arial;"><?php echo $paysliplistpdf->esicco_company   ;?></td>
 </tr>
 <tr>
 <td align="left" style="color: #000000;font:normal 12px arial;">Statutory Bonus</td>
 <td align="right" style="color: #000000;font:normal 12px arial;"><?php echo $paysliplistpdf->statutory_bonus   ;?></td>
 </tr>
 
 </table>
 </td>
 <td style="border:1px solid #000000">
 <table width="400px">
 <tr>
 <td align="left" style="color: #000000;font:normal 12px arial;">Arrear:</td>
 <td align="right" style="color: #000000;font:normal 12px arial;"> <?php echo $paysliplistpdf->arrear   ;?></td>
 </tr>
 <tr>
 <td align="left" style="color: #000000;font:normal 12px arial;">Incentive:</td>
 <td align="right" style="color: #000000;font:normal 12px arial;"> <?php echo $paysliplistpdf->incentive    ;?></td>
 </tr>
 <tr>
 <td align="left" style="color: #000000;font:normal 12px arial;">Project Allowance:</td>
 <td align="right" style="color: #000000;font:normal 12px arial;"> <?php echo $paysliplistpdf->project_allow   ;?></td>
 </tr>
 <tr>
 <td align="left" style="color: #000000;font:normal 12px arial;">Other Allowance:</td>
 <td align="right" style="color: #000000;font:normal 12px arial;"><?php echo $paysliplistpdf->other_allow    ;?></td>
 </tr>
 <tr>
 <td align="left" style="color: #000000;font:normal 12px arial;">Advance Paid :</td>
 <td align="right" style="color: #000000;font:normal 12px arial;"><?php echo $paysliplistpdf->advanced_paid     ;?></td>
 </tr>
 <tr>
 <td align="left" style="color: #000000;font:normal 12px arial;">Advance Recovery/ Other Deductions :</td>
 <td align="right" style="color: #000000;font:normal 12px arial;"><?php echo $paysliplistpdf->deduction_recover     ;?></td>
 </tr>
 
 </table>
 </td>
 </tr>
  </table>
  <table width="802px" style="border:0px solid #FF0000;" >
 <tr>
  <td style="border:1px solid #000000">
 <table width="400px;">
  <tr>
  <td align="left">CTC</td>
  <td align="right"><?php echo $paysliplistpdf->ctc_pm  ;?></td>
  </tr>
 </table>
  </td>
  <td style="border:1px solid #000000">
 <table width="400px">
 
 <tr>
 <td align="left">Net Salary Payable:</td>
 <td align="right"> <?php echo $paysliplistpdf->net_payable_salary   ;?></td>
 </tr>
 </table>
 </td>
 </tr>
 </table>
 <table width="800px" style="border:1px solid #000000;" >
 <tr>
 <td align="left">Rupees In Words :</td>
 <td align="left"><?php echo convert_number_to_words($paysliplistpdf->net_payable_salary); ?></td>
 </tr>
 </table>
 <table width="800px" style="border:1px solid #000000;" >
 <tr>
 <td align="left" colspan="2" align="center">This is a computer generated salary slip, so it does not require signature.</td>
 
 </tr>
 </table>
 <?php
 }
 ?>