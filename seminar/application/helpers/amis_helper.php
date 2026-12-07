<?php 
if (!defined('BASEPATH')) exit('No direct script access allowed');
if(!function_exists('transDate')){
	function transDate($date){
		$month = array("", "มกราคม", "กุมภาพันธ์", "มีนาคม", "เมษายน", "พฤษภาคม", "มิถุนายน", "กรกฎาคม", "สิงหาคม", "กันยายน", "ตุลาคม", "พฤศจิกายน", "ธันวาคม");
		$transdate = preg_split("[/|\-]", $date);
		
		if(is_array($transdate)){
			$transdate['2'] = intval($transdate['2']);
			$transdate['1'] = $month[intval($transdate['1'])];
			$transdate['0'] = intval($transdate['0']) + 543;
			$date = $transdate['2']." ".$transdate['1']." ".$transdate['0'];
		}
		return $date;
	}
}
if(!function_exists('sortQuestion')){
	//sort question main and sub
	function sortQuestion($qt){
		$qt2 = array();
		$ptr = array();
		foreach($qt as $r){
			$qt2[$r->sqtmdt_id] = $r;
			$ptr[$r->sqtmdt_id] = $r->sqtmdt_parent;
		}
		$qt = $qt2;
		$qt2 = array();
		
		$n = array();
		$qtNewSort = array();
		foreach($qt as $k=>$r){
			$lv = array();
			if($r->sqtmdt_level == 1){
				//if(!isset($qtNewSort[$r->sqtmdt_id]))
				//	$qtNewSort[$r->sqtmdt_id] = array();
				
				$n[$r->sqtmdt_parent] = (isset($n[$r->sqtmdt_parent]))?$n[$r->sqtmdt_parent]+1:1;
				$qt[$k]->seq = $n[$r->sqtmdt_parent].'.';
				
				//array_push($qtNewSort[$r->sqtmdt_id],$qt[$k]);
				array_push($qtNewSort,$qt[$k]);
				
				$lv[$r->sqtmdt_level] = $r->sqtmdt_id;
				$plv = $r->sqtmdt_level;
				
				$qt2[$k] = $qt[$k];
				unset($qt[$k]);
				unset($ptr[$k]);
				
				//จัดคำถามย่อยลง ตาราง
				//ต้องใช้คู่กับการจัดเรียงคำถามจาก sql โดยเรียงตาม  sa_seq ASC,sqtmdt_id ASC,sqtmdt_level ASC,sqtmdt_seq ASC
				while(count($lv) > 0){
					if($find = array_search($lv[$plv],$ptr)){
						
						$lv[$qt[$find]->sqtmdt_level] = $find;
						$n[$qt[$find]->sqtmdt_parent] = (isset($n[$qt[$find]->sqtmdt_parent]))?$n[$qt[$find]->sqtmdt_parent]+1:1;
						
						$lastLv = count($lv);
						for($i=1;$i<$lastLv;$i++){
							$qt[$find]->seq = $qt2[$lv[$i]]->seq;
						}
						$qt[$find]->seq .= $n[$qt[$find]->sqtmdt_parent].'.';
						
						array_push($qtNewSort,$qt[$find]);
						
						$plv = $qt[$find]->sqtmdt_level;
						$qt2[$find] = $qt[$find];
						unset($qt[$find]);
						unset($ptr[$find]);
					} else {
						unset($lv[$plv]);
						--$plv;
					}
				}
			}
		}
		unset($n);
		unset($ptr);
		unset($qt);
		unset($qt2);
		return $qtNewSort;
	}
}
if(!function_exists('makeOption')){
	function makeOption($qry='',$define='',$optional=false){
		$opt = array();
		if ($optional || strtolower($optional) == 'y') $opt[''] = '';
		if(is_array($define)){
			foreach ($qry->result_array() as $row) {
				$opt[$define['key']] = $row[$define['value']];
			}
		} else {
			foreach ($qry->result_array() as $row) {
				$opt[$row[$define]] = $row[$define];
			}
		}
		return $opt;
	}
}


function rg_openPhoto($path){
    
	$file = '/home/uploads-data/seminar/sam/Person/'; 
  if(file_exists($file.$path)){
    $settype1 = pathinfo($file.$path);
    $set=$settype1['extension'];
    if( $set == "pdf"){$typeset = "application/pdf";}
    if( $set == "js"){$typeset = "application/x-javascript";}
    if( $set == "json"){$typeset = "application/json";}
	if( $set == "png" ){$typeset = "image/png";}
    if( ($set == "doc") || ($set == "docx") ){$typeset = "application/msword";}
    if( (($set == "jpg") || ($set == "jpeg")) ||  ($set == "jpe") || ($set == "JPG")  ){$typeset = "image/jpg";}
    if( (($set == "xls") || ($set == "xlm")) ||  ($set == "xld") ){$typeset = "application/vnd.ms-excel";}


    if( ($set == "ppt") || ($set == "pps") ){$typeset = "application/vnd.ms-powerpoint";}

    if( $set == "rtf"){$typeset = "application/rtf";}

    if( $set == "txt"){$typeset = "text/plain";}

    if( $set == "zip"){$typeset = "application/zip";}

    if($typeset == "image/jpg" || $typeset == "image/png"){
    	$contents = file_get_contents($file.$path);
    	$base64   = base64_encode($contents); 
    	return ('data:' . $set . ';base64,' . $base64);	
    }    
  
  }else{
    $settype1 = pathinfo($file.'person.png');
    $set=$settype1['extension'];
    $contents = file_get_contents($file.'person.png');
    $base64   = base64_encode($contents); 
    $base64   = base64_encode($contents); 
    return ('data:' . $set . ';base64,' . $base64); 
  }	
}	

?>
