<html>
 <head>

 <head>
<!--<style>


.big {font-family: Roboto Condensed, sans-serif;
  text-align: center;
    color: maroon;
  
}
</style>-->
</head> 
</head> 
<body>


<div style="padding:10px; font-family:Verdana, Arial, Helvetica, sans-serif; font-size:11px; width:710px; margin:auto;" align="center" >




 
    <table width="700px" style=" margin:12px 0 0 0;">
      <tr>
        <td width="250px;">
          <?php $root=$_SERVER['DOCUMENT_ROOT'];//echo $root;die;?>
          <img src="<?php echo $root;?>/rtns/assets/images/lmn.png" alt="<?php echo $root;?>/rtns/assets/images/lmn.png" height="110" width="170"/>        </td>
   <td align="center" width="480px;">
     <p style="color: #000000;font:normal 12px Verdana, Arial, Helvetica, sans-serif;">
       <h1 style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:26px; 
  text-align: center; 
  color:#333;"> RT Network Solutions Pvt Ltd</h1>
   <h4 style="font-size:17px; color:#666; font-weight:300;"> Eco CENTRE, EM-4, EM BLOCK, 6TH Floor,  
     <br/>Suite No- 0614, Salt Lake city, Sector V, 
     <br/>Kolkata-700091.</h4>
  </p>     </td>
    <td width="250px">&nbsp;      </td>
   </tr>
      <tr>
        <td colspan="3" align="center" style="color: #000000; font:normal 15px Verdana, Arial, Helvetica, sans-serif;" >
          Payslip for the month of <?php if(!empty($payslipmonthname)){echo $payslipmonthname ;}  ?> <?php if(!empty($payslipyear)){echo $payslipyear ;}  ?>        </td>
     </tr>
    </table>
    <br />
   <!--header part end
-->
    <?php if(!empty($paysliplistpdf)){?>
    <!-- Emp Code : 2nd part-->
    <!-- Emp Code : 3rd part-->
<table width="700px" border="0" cellspacing="2" cellpadding="2">
 
 
 <tr>
   <td colspan="2"><table width="710" cellspacing="2" cellpadding="2" style="border:1px solid #000; margin-bottom:12px;">
     <tr>
       <td width="109" align="left" style="color: #000000;font:normal 12px Verdana, Arial, Helvetica, sans-serif;">Emp Code :</td>
       <td width="158" align="left" style="color: #000000;font:normal 12px Verdana, Arial, Helvetica, sans-serif;"><?php echo $paysliplistpdf->portal_id ;?></td>
       <td width="77" align="left" style="color: #000000;font:normal 12px Verdana, Arial, Helvetica, sans-serif;">Name :</td>
       <td width="134" align="left" style="color: #000000;font:normal 12px Verdana, Arial, Helvetica, sans-serif;"><?php echo $paysliplistpdf->name ;?></td>
       <td width="102" align="left" style="color: #000000;font:normal 12px Verdana, Arial, Helvetica, sans-serif;">Designation :</td>
       <td width="90" align="left" style="color: #000000;font:normal 12px Verdana, Arial, Helvetica, sans-serif;"><?php echo $paysliplistpdf->designation;?></td>
     </tr>
     <tr>
       <td style="color: #000000;font:normal 12px Verdana, Arial, Helvetica, sans-serif;">Project :</td>
       <td style="color: #000000;font:normal 12px Verdana, Arial, Helvetica, sans-serif;"><?php echo $paysliplistpdf->project;?></td>
       <td style="color: #000000;font:normal 12px Verdana, Arial, Helvetica, sans-serif;">DOJ :</td>
       <td style="color: #000000;font:normal 12px Verdana, Arial, Helvetica, sans-serif;"><?php echo getreginedatef($paysliplistpdf->join_date);?></td>
       <td style="color: #000000;font:normal 12px Verdana, Arial, Helvetica, sans-serif;">Aadhar :</td>
       <td style="color: #000000;font:normal 12px Verdana, Arial, Helvetica, sans-serif;"><?php echo $paysliplistpdf->adhaar;?></td>
     </tr>
     <tr>
       <td style="color: #000000;font:normal 12px Verdana, Arial, Helvetica, sans-serif;">UAN :</td>
       <td style="color: #000000;font:normal 12px Verdana, Arial, Helvetica, sans-serif;"><?php echo $paysliplistpdf->uan;?></td>
       <td style="color: #000000;font:normal 12px Verdana, Arial, Helvetica, sans-serif;">ESIC No :</td>
       <td style="color: #000000;font:normal 12px Verdana, Arial, Helvetica, sans-serif;"><?php echo $paysliplistpdf->esinumber;?></td>
       <td style="color: #000000;font:normal 12px Verdana, Arial, Helvetica, sans-serif;">PAN :</td>
       <td style="color: #000000;font:normal 12px Verdana, Arial, Helvetica, sans-serif;"><?php echo $paysliplistpdf->pan;?></td>
     </tr>
     <tr>
       <td style="color: #000000;font:normal 12px Verdana, Arial, Helvetica, sans-serif;">Bank Name :</td>
       <td style="color: #000000;font:normal 12px Verdana, Arial, Helvetica, sans-serif;"><?php echo $paysliplistpdf->bankname;?></td>
       <td style="color: #000000;font:normal 12px Verdana, Arial, Helvetica, sans-serif;">A/C No :</td>
       <td style="color: #000000;font:normal 12px Verdana, Arial, Helvetica, sans-serif;"><?php echo $paysliplistpdf->account_number;?></td>
       <td style="color: #000000;font:normal 12px Verdana, Arial, Helvetica, sans-serif;">Branch :</td>
       <td style="color: #000000;font:normal 12px Verdana, Arial, Helvetica, sans-serif;"><?php echo $paysliplistpdf->branch;?></td>
     </tr>
   </table></td>
 </tr>
 <tr>
 <td colspan="2"><table width="709" cellspacing="2" cellpadding="2" style="border:1px solid #000;  margin-bottom:12px; color: #000000;font:normal 12px Verdana, Arial, Helvetica, sans-serif;" >
   <tr>
     <td width="115" >Total Days:</td>
     <td width="30"><?php echo $paysliplistpdf->total_working_day;?></td>
     <td width="149" >Days Present :</td>
     <td width="30" ><?php echo $paysliplistpdf->days_payable;?></td>
     <td width="101" >PH/WEO :</td>
     <td width="47" >0.00</td>
     <td width="138" >LWP/Absent :</td>
     <td width="47" ><?php echo ($paysliplistpdf->total_working_day)-( $paysliplistpdf->days_payable)?></td>
   </tr>
 </table></td>
 </tr>
  <tr>
    <td style="border:1px solid #000; vertical-align:top">
	
	
	  <table width="350px" border="1px" cellspacing="0" cellpadding="0" >
  <tr>
    <td  style=" color: #000000;font:normal 12px Verdana, Arial, Helvetica; background:#EFEFEF; padding:3px ; border-bottom:1px solid #D2D2D2;" > Earnings</td>
    <td  style=" color: #000000;font:normal 12px Verdana, Arial, Helvetica;  background:#EFEFEF; padding:3px ;border-bottom:1px solid #D2D2D2; text-align:right;">Amount</td>
  </tr>
  <tr>
    <td style="color: #000000;font:normal 12px Verdana, Arial, Helvetica;">Basic Salary:</td>
    <td style="text-align:right;color: #000000;font:normal 12px Verdana, Arial, Helvetica;text-align:right;"><?php echo $paysliplistpdf->earned_basic ;?></td>
  </tr>
  <tr>
    <td style=" color: #000000;font:normal 12px Verdana, Arial, Helvetica;">HRA:</td>
    <td style="color: #000000;font:normal 12px Verdana, Arial, Helvetica;text-align:right;"><?php echo $paysliplistpdf->earned_hra  ;?></td>
  </tr>
  <tr>
    <td style=" color: #000000;font:normal 12px Verdana, Arial, Helvetica;">Medical Allowance:</td>
    <td style="text-align:right; color: #000000;font:normal 12px Verdana, Arial, Helvetica;text-align:right;"><?php echo $paysliplistpdf->earned_medical  ;?></td>
  </tr>
  <tr>
    <td style=" color: #000000;font:normal 12px Verdana, Arial, Helvetica;">Conveyance Allowance:</td>
    <td style="text-align:right;color: #000000;font:normal 12px Verdana, Arial, Helvetica;text-align:right;"><?php echo $paysliplistpdf->earned_conveyance   ;?></td>
  </tr>
  <tr>
    <td style=" color: #000000;font:normal 12px Verdana, Arial, Helvetica;">Special Allowance:</td>
    <td style="text-align:right;color: #000000;font:normal 12px Verdana, Arial, Helvetica;text-align:right;"><?php echo $paysliplistpdf->earned_special_allowance   ;?></td>
  </tr>
  <tr>
 <td align="left" style="color: #000000;font:normal 12px Verdana, Arial, Helvetica;">Other Allowance:</td>
 <td align="right" style="color: #000000;font:normal 12px Verdana, Arial, Helvetica, sans-serif;"><?php echo $paysliplistpdf->other_allow    ;?></td>
 </tr>
</table>  </td>
 
      <td style="border:1px solid #000;"><!-- &nbsp; RIGHT SIDE BLOCK-->
      <table width="350px;">
        <tr>
           <td  style=" color: #000000;font:normal 12px Verdana, Arial, Helvetica; background:#EFEFEF; padding:3px ; border-bottom:1px solid #D2D2D2; text-align:left" >Deductions</td>
           <td  style=" color: #000000;font:normal 12px Verdana, Arial, Helvetica; background:#EFEFEF; padding:3px ; border-bottom:1px solid #D2D2D2; text-align:right" >Amount</td>
        </tr>
        <tr>
          <td align="left" style="color: #000000;font:normal 12px Verdana, Arial, Helvetica, sans-serif;">Provident Fund:</td>
          <td align="right" style="color: #000000;font:normal 12px Verdana, Arial, Helvetica, sans-serif;"><?php echo $paysliplistpdf->pf  ;?></td>
        </tr>
        <tr>
          <td align="left" style="color: #000000;font:normal 12px Verdana, Arial, Helvetica, sans-serif;">ESIC:</td>
          <td align="right" style="color: #000000;font:normal 12px Verdana, Arial, Helvetica, sans-serif;"><?php echo $paysliplistpdf->esic ;?></td>
        </tr>
        <tr>
          <td align="left" style="color: #000000;font:normal 12px Verdana, Arial, Helvetica, sans-serif;">Professional Tax:</td>
          <td align="right" style="color: #000000;font:normal 12px Verdana, Arial, Helvetica, sans-serif;"><?php echo $paysliplistpdf->ptax ;?></td>
        </tr>
        <tr>
          <td align="left" style="color: #000000;font:normal 12px Verdana, Arial, Helvetica, sans-serif;">TDS:</td>
          <td align="right" style="color: #000000;font:normal 12px Verdana, Arial, Helvetica, sans-serif;"><?php echo $paysliplistpdf->tds  ;?></td>
        </tr>
        <tr>
          <td align="left" style="color: #000000;font:normal 12px Verdana, Arial, Helvetica, sans-serif;">&nbsp;</td>
          <td align="right" style="color: #000000;font:normal 12px Verdana, Arial, Helvetica, sans-serif;">&nbsp;</td>
        </tr>
        <tr>
          <td align="left" style="color: #000000;font:normal 12px Verdana, Arial, Helvetica, sans-serif;">&nbsp;</td>
          <td align="right" style="color: #000000;font:normal 12px Verdana, Arial, Helvetica, sans-serif;">&nbsp;</td>
        </tr>
        <tr>
           <td  style=" color: #000000;font:normal 12px Verdana, Arial, Helvetica; background:#EFEFEF; padding:3px ; border-bottom:1px solid #D2D2D2;" >Total Deduction</td>
           <td  style=" color: #000000;font:normal 12px Verdana, Arial, Helvetica; background:#EFEFEF; padding:3px ; border-bottom:1px solid #D2D2D2; text-align:right" ><?php echo $paysliplistpdf->total_deduction  ;?></td>
        </tr>
      </table></td>
  </tr>
 
  <tr>
    <td style="border:1px solid #000;" align="left" ><table width="350px" style="background:#EFEFEF"  >
 <tr>
 <td style="font:normal 12px Verdana, Arial, Helvetica; " >Total Earnings</td>
 <td  style= "text-align:right; font:normal 12px Verdana, Arial, Helvetica;" ><?php echo $paysliplistpdf->total_earns ;?></td>
 </tr>
 </table></td>
    <td style="border:1px solid #000;" align="left"><table width="350px" style="background:#EFEFEF" >
 
 <tr>
 <td style="font:normal 12px Verdana, Arial, Helvetica;">Net Salary:</td>
 <td style="border:0 solid #000; font:normal 12px Verdana, Arial, Helvetica;" text align="right" > <?php echo $paysliplistpdf->net_salary   ;?></td>
 </tr>
 </table></td>
  </tr>
  
  <tr>
     <td style="border:1px solid #000; vertical-align:top"><table width="350px;">
 <tr>
 <td align="left" style="color: #000000;font:normal 12px Verdana, Arial, Helvetica, sans-serif;">Employer EPF</td>
 <td align="right" style="color: #000000;font:normal 12px Verdana, Arial, Helvetica, sans-serif;"><?php echo $paysliplistpdf->epf_company   ;?></td>
 </tr>
 <tr>
 <td align="left" style="color: #000000;font:normal 12px Verdana, Arial, Helvetica, sans-serif;">Employer ESIC</td>
 <td align="right" style="color: #000000;font:normal 12px Verdana, Arial, Helvetica, sans-serif;"><?php echo $paysliplistpdf->esicco_company   ;?></td>
 </tr>
 <tr>
 <td align="left" style="color: #000000;font:normal 12px Verdana, Arial, Helvetica, sans-serif;">Statutory Bonus</td>
 <td align="right" style="color: #000000;font:normal 12px Verdana, Arial, Helvetica, sans-serif;"><?php echo $paysliplistpdf->statutory_bonus   ;?></td>
 </tr>
 
 </table></td>
     <td style="border:1px solid #000; vertical-align:top"><table width="350px">
 <tr>
 <td align="left" style="color: #000000;font:normal 12px Verdana, Arial, Helvetica, sans-serif;">Arrear:</td>
 <td align="right" style="color: #000000;font:normal 12px Verdana, Arial, Helvetica, sans-serif;"> <?php echo $paysliplistpdf->arrear   ;?></td>
 </tr>
 <tr>
 <td align="left" style="color: #000000;font:normal 12px Verdana, Arial, Helvetica, sans-serif;">Incentive:</td>
 <td align="right" style="color: #000000;font:normal 12px Verdana, Arial, Helvetica, sans-serif;"> <?php echo $paysliplistpdf->incentive    ;?></td>
 </tr>
 <tr>
 <td align="left" style="color: #000000; font:normal 12px Verdana, Arial, Helvetica;">Project Allowance:</td>
 <td align="right" style="color: #000000;font:normal 12px Verdana, Arial, Helvetica, sans-serif;"> <?php echo $paysliplistpdf->project_allow   ;?></td>
 </tr>
 
 <tr>
 <td align="left" style="color: #000000;font:normal 12px Verdana, Arial, Helvetica, sans-serif;">Advance Paid :</td>
 <td align="right" style="color: #000000;font:normal 12px Verdana, Arial, Helvetica, sans-serif;"><?php echo $paysliplistpdf->advanced_paid     ;?></td>
 </tr>
 <tr>
 <td align="left" style="color: #000000;font:normal 12px Verdana, Arial, Helvetica, sans-serif;">Advance Recovery/ Other Deductions :</td>
 <td align="right" style="color: #000000;font:normal 12px Verdana, Arial, Helvetica, sans-serif;"><?php echo $paysliplistpdf->deduction_recover     ;?></td>
 </tr>
 
 </table></td>
  </tr>
  <tr>
    <td style="border:1px solid #000;" align="left"><table width="350px;" style="background:#EFEFEF">
  <tr>
  <td align="left"  style="color: #000000;font:normal 12px Verdana, Arial, Helvetica, sans-serif;">CTC</td>
  <td align="right"  style="color: #000000;font:normal 12px Verdana, Arial, Helvetica, sans-serif;"><?php echo $paysliplistpdf->ctc_pm  ;?></td>
  </tr>
 </table></td>
    <td style="border:1px solid #000;" align="right"><table width="350px" style="background:#EFEFEF">
 
 <tr>
 <td align="left"  style="color: #000000;font:normal 12px Verdana, Arial, Helvetica, sans-serif;">Net Salary Payable:</td>
 <td align="right"  style="color: #000000;font:normal 12px Verdana, Arial, Helvetica, sans-serif;"> <?php echo $paysliplistpdf->net_payable_salary   ;?></td>
 </tr>
 </table></td>
  </tr>
  <tr>
    <td style="border:1px solid #000; font-family: Verdana, Arial, Helvetica, sans-serif; font-size:12px;" colspan="2" align="left">
	<table width="700" border="0" cellspacing="0" cellpadding="0" style="background:#EFEFEF">
  <tr>
    <td style="font-family:Verdana, Arial, Helvetica, sans-serif; font-size:12px;">&nbsp;Rupees In Words : &nbsp; <?php echo convert_number_to_words($paysliplistpdf->net_payable_salary); ?></td>
  </tr>
</table>	</td>
  </tr>
  <tr>
    <td colspan="2" align="center">&nbsp;</td>
  </tr>
  <tr><p></p>
    <td colspan="2" align="center" style="color:#000000; font:normal 12px Verdana, Arial, Helvetica, sans-serif;" ><div> This is a computer generated salary slip, so it does not require signature.</div></td>
    </tr>
</table>



 <p>
   <!----------------------------------------------------------------------------------------->
 </p>
 <p>
   
   
   
 
  </td>
  <td style="border:1px solid #000000">
 
 </td>
 </tr>
 </table>
 
</div>
</body></html>
 <?php
 }
 ?>
 