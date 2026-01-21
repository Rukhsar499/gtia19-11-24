<?php
/************************************************
 * This helper is used for Date Management Authentication *
 ************************************************/
 
 function getdob($dobfirst)
{
    $CI = & get_instance();
    $expdob=explode("/",$dobfirst);
			$expdob1=$expdob[0];
			$expdob2=$expdob[1];
			$expdob3=$expdob[2];
			$dob=$expdob3.'-'.$expdob2.'-'.$expdob1;
            return $dob;
}

function getdobleave($dobfirst)
{
    $CI = & get_instance();
    $expdob=explode("/",$dobfirst);
			$expdob1=$expdob[0];
			$expdob2=$expdob[1];
			$expdob3=$expdob[2];
			$dob=$expdob3.'-'.$expdob1.'-'.$expdob2;
            return $dob;
}

 function getjoindate($joindate)
{
    $CI = & get_instance();
    $expjoin_date=explode("/",$joindate);
			$expjoin_date1=$expjoin_date[0];
			$expjoin_date2=$expjoin_date[1];
			$expjoin_date3=$expjoin_date[2];
			$join_date=$expjoin_date3.'-'.$expjoin_date1.'-'.$expjoin_date2;
    return $join_date;
}

function getreginedate($regdate)
{
    $CI = & get_instance();
    $expresig=explode("/",$regdate);
			$expresig1=$expresig[0];
			$expresig2=$expresig[1];
			$expresig3=$expresig[2];
			$resignation_date=$expresig3.'-'.$expresig1.'-'.$expresig2;
    return $resignation_date;
}

	function edgetdob($eddobfirst)
	{
			$CI = & get_instance();
			$expdobe=explode("-",$eddobfirst);
			$expdobe1=$expdobe[0];
			$expdobe2=$expdobe[1];
			$expdobe3=$expdobe[2];
			$dobe=$expdobe2.'/'.$expdobe3.'/'.$expdobe1;
			return $dobe;
		
	}
	
	function edgetdob1($eddobfirst)
	{
			$CI = & get_instance();
			$expdobe=explode("-",$eddobfirst);
			$expdobe1=$expdobe[0];
			$expdobe2=$expdobe[1];
			$expdobe3=$expdobe[2];
			$dobe=$expdobe3.'/'.$expdobe2.'/'.$expdobe1;
			return $dobe;
		
	}
	
	function edgetjoindate($edjoindate)
	{
		$CI = & get_instance();
		$expjoin_dated=explode("-",$edjoindate);
				$expjoin_dated1=$expjoin_dated[0];
				$expjoin_dated2=$expjoin_dated[1];
				$expjoin_dated3=$expjoin_dated[2];
				$join_dated=$expjoin_dated2.'/'.$expjoin_dated3.'/'.$expjoin_dated1;
		        return $join_dated;
	}
	function edgetreginedate($edregdate)
	{
		$CI = & get_instance();
		$expresigd=explode("-",$edregdate);
				$expresigd1=$expresigd[0];
				$expresigd2=$expresigd[1];
				$expresigd3=$expresigd[2];
				$resignation_dated=$expresigd2.'/'.$expresigd3.'/'.$expresigd1;
		        return $resignation_dated;
	}
	
	// below these code for frontend part
	
	function getdobf($dobfirstf)
	{
		$CI = & get_instance();
		$expdobf=explode("-",$dobfirstf);
				$expdobf1=$expdobf[0];
				$expdobf2=$expdobf[1];
				$expdobf3=$expdobf[2];
				$dobf=$expdobf3.'-'.$expdobf2.'-'.$expdobf1;
				return $dobf;
	}

	 function getjoindatef($joindatef)
		{
			$CI = & get_instance();
			$expjoin_datef=explode("-",$joindatef);
					$expjoin_datef1=$expjoin_datef[0];
					$expjoin_datef2=$expjoin_datef[1];
					$expjoin_datef3=$expjoin_datef[2];
					$join_datef=$expjoin_datef3.'-'.$expjoin_datef2.'-'.$expjoin_datef1;
			return $join_datef;
		}

   function getreginedatef($regdatef)
	{
		$CI = & get_instance();
		$expresigf=explode("-",$regdatef);
				$expresigf1=$expresigf[0];
				$expresigf2=$expresigf[1];
				$expresigf3=$expresigf[2];
				$resignation_datef=$expresigf3.'-'.$expresigf2.'-'.$expresigf1;
		return $resignation_datef;
	}
	
	
	function getAllMonths($selected = ''){
    $options = '';
    for($i=1;$i<=12;$i++)
    {
        $value = ($i < 10)?'0'.$i:$i;
        $selectedOpt = ($value == $selected)?'selected':'';
        $options .= '<option value="'.$value.'" '.$selectedOpt.' >'.date("F", mktime(0, 0, 0, $i+1, 0, 0)).'</option>';
    }
    return $options;
}

/*
 * Get years options list.
 */
function getYearList($selected = ''){
    $options = '';
    for($i=2015;$i<=2025;$i++)
    {
        $selectedOpt = ($i == $selected)?'selected':'';
        $options .= '<option value="'.$i.'" '.$selectedOpt.' >'.$i.'</option>';
    }
    return $options;
}	