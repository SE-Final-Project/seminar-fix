<?php
function get_datetime_db(){
	return date("Y-m-d H:i:s");
}

function getNowDate() {
	$yy = date('Y');
	$mm = date('m');
	$dd = date('d');
	return $yy.'-'.$mm.'-'.$dd;
}

function getNowDateFw($sp="-") {
	$yy = date('Y');
	$mm = date('m');
	$dd = date('d');
	return $dd.$sp.$mm.$sp.$yy;
}

function getNowDateFwFive($sp="-") {
	$yy = date('Y')+5;
	$mm = date('m');
	$dd = date('d');
	return $dd.$sp.$mm.$sp.$yy;
}
function getNowDateBuddish($sp="/") {
	$yy = date('Y')+543;
	$mm = date('m');
	$dd = date('d');
	return $dd.$sp.$mm.$sp.$yy;
} 
function getNowDateBuddish2($sp="/") {
	$yy = date('Y');
	$mm = date('m');
	$dd = date('d');
	return $dd.$sp.$mm.$sp.$yy;
}

function getNowDateBuddishTH($sp="/") {
	$yy = date('Y')+543;
	$mm = date('m');
	$dd = date('d');
	return $dd.$sp.$mm.$sp.$yy;
}

function getNowDateFw2() {
	$yy = date('Y');
	$mm = date('m');
	$dd = date('d');
	return $dd.'/'.$mm.'/'.$yy;
}

function getNowDateFw3() {
	$yy = date('Y');
	$mm = date('m');
	$dd = date('d')-1;
	return $dd.'/'.$mm.'/'.$yy;
}

function getNowDateTh() {
	$yy = date('Y')+543;
	$mm = date('m');
	$dd = date('d');
	return $yy.'-'.$mm.'-'.$dd;
}

function getNowDateFwTh() {
	$yy = date('Y')+543;
	$mm = date('m');
	$dd = date('d');
	return $dd.'-'.$mm.'-'.$yy;
}

function getCVyearEgToTh() {
	$yy = date('Y')+543;
	return $yy;
}

function splitDateFormTH($date,$sp="-") {
	list($dd, $mm, $yy) = preg_split("[/|-]", $date);
	return $yy.$sp.$mm.$sp.$dd;
}

function splitDateForm($date,$sp="-") {
	list($dd, $mm, $yy) = preg_split("[/|-]", $date);
	$yy += 543;
	return $yy.'-'.$mm.'-'.$dd;
}

function splitDateForm1($date,$sp="-") {
	list($dd, $mm, $yy) = preg_split("[/|-]", $date);
	$yy -= 543;
	return $yy.'-'.$mm.'-'.$dd;
}

function splitDateForm2($date, $sp="-") {
	list($dd, $mm, $yy) = preg_split("[/|-]", $date);
	return $yy.$sp.substr('0'.$mm, -2).$sp.substr('0'.$dd, -2);
}

function splitDateForm3($date,$sp="-") {
	list($dd, $mm, $yy) = preg_split("[/|-]", $date);
	$yy -= 543;
	return $yy.'-'.substr('0'.$mm, -2).'-'.substr('0'.$dd, -2);
}

function splitDateForm4($date,$sp="/") {
	list($yy, $mm, $dd) = preg_split("[/|-]", $date);
	return $dd."$sp".$mm."$sp".$yy;
}

function splitDateForm5($date,$sp="/") {
	list($dd, $mm, $yy) = preg_split("[/|-]", $date);
	$yy -= 543;
	return $dd."$sp".$mm."$sp".$yy;
}

function splitDateForm4Buddish($date,$sp="/") {
	list($dd, $mm, $yy) = preg_split("[/|-]", $date);
	$yy +=543;
	return $dd."$sp".$mm."$sp".$yy;
}

function splitDateDb($date, $sp="-") {
	list($yy, $mm, $dd) = preg_split("[/|-]", $date);
	$yy -= 543;
	return $dd."$sp".$mm."$sp".$yy;
}

function splitDateDb2($date, $sp="-") {
	list($yy, $mm, $dd) = preg_split("[/|-]", $date);
	return $dd."$sp".$mm."$sp".$yy;
}

function splitDateDb3($date, $sp="-") {
	list($yy, $mm, $dd) = preg_split("[/|-]", $date);
	$yy += 543;
	return $dd."$sp".$mm."$sp".$yy;
}

function splitDateDb4($date, $sp="-") {
	list($yy, $mm, $dd) = preg_split("[/|-]", $date);
	$yy += 543;
	return $yy."$sp".$mm."$sp".$dd;
}

function getlastday($date){
	$mm = substr("$date",5,2);
	if($mm=='01') { $dd='31'; }
	else if($mm=='02') { $dd='28'; }
	else if($mm=='03') { $dd='31'; }
	else if($mm=='04') { $dd='30'; }
	else if($mm=='05') { $dd='31';}
	else if($mm=='06') { $dd='30'; }
	else if($mm=='07') { $dd='31'; }
	else if($mm=='08') { $dd='31'; }
	else if($mm=='09') { $dd='30'; }
	else if($mm=='10') { $dd='31';}
	else if($mm=='11') { $dd='30';}
	else if($mm=='12') { $dd='31'; }
	return $dd;
}

function getMonthTh($mm) {
	if($mm=='01') { $mm='มกราคม'; }
	else if($mm=='02') { $mm='กุมภาพันธ์'; }
	else if($mm=='03') { $mm='มีนาคม'; }
	else if($mm=='04') { $mm='เมษายน'; }
	else if($mm=='05') { $mm='พฤษภาคม';}
	else if($mm=='06') { $mm='มิถุนายน'; }
	else if($mm=='07') { $mm='กรกฎาคม'; }
	else if($mm=='08') { $mm='สิงหาคม'; }
	else if($mm=='09') { $mm='กันยายน'; }
	else if($mm=='10') { $mm='ตุลาคม';}
	else if($mm=='11') { $mm='พฤศจิกายน';}
	else if($mm=='12') { $mm='ธันวาคม'; }

	return "$mm";
}

function fullDateTH($date) {
	list($dd, $mm, $yy) = preg_split("[/|-]", $date);
	
	if($dd=='01') { $dd='1'; }
	else if($dd=='02') { $dd='2'; }
	else if($dd=='03') { $dd='3'; }
	else if($dd=='04') { $dd='4'; }
	else if($dd=='05') { $dd='5'; }
	else if($dd=='06') { $dd='6'; }
	else if($dd=='07') { $dd='7'; }
	else if($dd=='08') { $dd='8'; }
	else if($dd=='09') { $dd='9'; }
	
	if($mm=='01') { $mm='มกราคม'; }
	else if($mm=='02') { $mm='กุมภาพันธ์'; }
	else if($mm=='03') { $mm='มีนาคม'; }
	else if($mm=='04') { $mm='เมษายน'; }
	else if($mm=='05') { $mm='พฤษภาคม'; }
	else if($mm=='06') { $mm='มิถุนายน'; }
	else if($mm=='07') { $mm='กรกฎาคม'; }
	else if($mm=='08') { $mm='สิงหาคม'; }
	else if($mm=='09') { $mm='กันยายน'; }
	else if($mm=='10') { $mm='ตุลาคม'; }
	else if($mm=='11') { $mm='พฤศจิกายน'; }
	else if($mm=='12') { $mm='ธันวาคม'; }
	
	return "$dd $mm $yy";
}
function fullDateTH2($date) {
	list($yy, $mm, $dd) = preg_split("[/|-]",$date);
	
	if($dd=='01') { $dd='1'; }
	else if($dd=='02') { $dd='2'; }
	else if($dd=='03') { $dd='3'; }
	else if($dd=='04') { $dd='4'; }
	else if($dd=='05') { $dd='5'; }
	else if($dd=='06') { $dd='6'; }
	else if($dd=='07') { $dd='7'; }
	else if($dd=='08') { $dd='8'; }
	else if($dd=='09') { $dd='9'; }
	
	if($mm=='01') { $mm='มกราคม'; }
	else if($mm=='02') { $mm='กุมภาพันธ์'; }
	else if($mm=='03') { $mm='มีนาคม'; }
	else if($mm=='04') { $mm='เมษายน'; }
	else if($mm=='05') { $mm='พฤษภาคม'; }
	else if($mm=='06') { $mm='มิถุนายน'; }
	else if($mm=='07') { $mm='กรกฎาคม'; }
	else if($mm=='08') { $mm='สิงหาคม'; }
	else if($mm=='09') { $mm='กันยายน'; }
	else if($mm=='10') { $mm='ตุลาคม'; }
	else if($mm=='11') { $mm='พฤศจิกายน'; }
	else if($mm=='12') { $mm='ธันวาคม'; }
	
	return "$dd $mm พ.ศ. $yy";
}
function fullDateTH3($date) {
	list($yy, $mm, $dd) = preg_split("[/|-]",$date);
	
	if($dd=='01') { $dd='1'; }
	else if($dd=='02') { $dd='2'; }
	else if($dd=='03') { $dd='3'; }
	else if($dd=='04') { $dd='4'; }
	else if($dd=='05') { $dd='5'; }
	else if($dd=='06') { $dd='6'; }
	else if($dd=='07') { $dd='7'; }
	else if($dd=='08') { $dd='8'; }
	else if($dd=='09') { $dd='9'; }
	
	if($mm=='01') { $mm='มกราคม'; }
	else if($mm=='02') { $mm='กุมภาพันธ์'; }
	else if($mm=='03') { $mm='มีนาคม'; }
	else if($mm=='04') { $mm='เมษายน'; }
	else if($mm=='05') { $mm='พฤษภาคม'; }
	else if($mm=='06') { $mm='มิถุนายน'; }
	else if($mm=='07') { $mm='กรกฎาคม'; }
	else if($mm=='08') { $mm='สิงหาคม'; }
	else if($mm=='09') { $mm='กันยายน'; }
	else if($mm=='10') { $mm='ตุลาคม'; }
	else if($mm=='11') { $mm='พฤศจิกายน'; }
	else if($mm=='12') { $mm='ธันวาคม'; }
	$yy += 543;
	return "$dd $mm พ.ศ. $yy";
}

function fullDateTH4($date) {
	list($dd, $mm, $yy) = preg_split("[/|-]", $date);
	
	if($dd=='01') { $dd='1'; }
	else if($dd=='02') { $dd='2'; }
	else if($dd=='03') { $dd='3'; }
	else if($dd=='04') { $dd='4'; }
	else if($dd=='05') { $dd='5'; }
	else if($dd=='06') { $dd='6'; }
	else if($dd=='07') { $dd='7'; }
	else if($dd=='08') { $dd='8'; }
	else if($dd=='09') { $dd='9'; }
	
	if($mm=='01') { $mm='มกราคม'; }
	else if($mm=='02') { $mm='กุมภาพันธ์'; }
	else if($mm=='03') { $mm='มีนาคม'; }
	else if($mm=='04') { $mm='เมษายน'; }
	else if($mm=='05') { $mm='พฤษภาคม'; }
	else if($mm=='06') { $mm='มิถุนายน'; }
	else if($mm=='07') { $mm='กรกฎาคม'; }
	else if($mm=='08') { $mm='สิงหาคม'; }
	else if($mm=='09') { $mm='กันยายน'; }
	else if($mm=='10') { $mm='ตุลาคม'; }
	else if($mm=='11') { $mm='พฤศจิกายน'; }
	else if($mm=='12') { $mm='ธันวาคม'; }
	
	return "$dd $mm พ.ศ. $yy";
}

function fullDate($date) {
	list($dd, $mm, $yy) = preg_split("[/|-]",$date);
	
	if($dd=='01') { $dd='1'; }
	else if($dd=='02') { $dd='2'; }
	else if($dd=='03') { $dd='3'; }
	else if($dd=='04') { $dd='4'; }
	else if($dd=='05') { $dd='5'; }
	else if($dd=='06') { $dd='6'; }
	else if($dd=='07') { $dd='7'; }
	else if($dd=='08') { $dd='8'; }
	else if($dd=='09') { $dd='9'; }
	
	if($mm=='01') { $mm='มกราคม'; }
	else if($mm=='02') { $mm='กุมภาพันธ์'; }
	else if($mm=='03') { $mm='มีนาคม'; }
	else if($mm=='04') { $mm='เมษายน'; }
	else if($mm=='05') { $mm='พฤษภาคม'; }
	else if($mm=='06') { $mm='มิถุนายน'; }
	else if($mm=='07') { $mm='กรกฎาคม'; }
	else if($mm=='08') { $mm='สิงหาคม'; }
	else if($mm=='09') { $mm='กันยายน'; }
	else if($mm=='10') { $mm='ตุลาคม'; }
	else if($mm=='11') { $mm='พฤศจิกายน'; }
	else if($mm=='12') { $mm='ธันวาคม'; }
	
	$yy += 543;
	return "$dd $mm $yy";
}



function fullDate2($date) {
	list($yy, $mm, $dd) = preg_split("[/|-]",$date);
	
	if($dd=='01') { $dd='1'; }
	else if($dd=='02') { $dd='2'; }
	else if($dd=='03') { $dd='3'; }
	else if($dd=='04') { $dd='4'; }
	else if($dd=='05') { $dd='5'; }
	else if($dd=='06') { $dd='6'; }
	else if($dd=='07') { $dd='7'; }
	else if($dd=='08') { $dd='8'; }
	else if($dd=='09') { $dd='9'; }
	
	if($mm=='01') { $mm='มกราคม'; }
	else if($mm=='02') { $mm='กุมภาพันธ์'; }
	else if($mm=='03') { $mm='มีนาคม'; }
	else if($mm=='04') { $mm='เมษายน'; }
	else if($mm=='05') { $mm='พฤษภาคม'; }
	else if($mm=='06') { $mm='มิถุนายน'; }
	else if($mm=='07') { $mm='กรกฎาคม'; }
	else if($mm=='08') { $mm='สิงหาคม'; }
	else if($mm=='09') { $mm='กันยายน'; }
	else if($mm=='10') { $mm='ตุลาคม'; }
	else if($mm=='11') { $mm='พฤศจิกายน'; }
	else if($mm=='12') { $mm='ธันวาคม'; }
	
	$yy += 543;
	return "$dd $mm พ.ศ. $yy";
}

function fullDateP($date) {
	list($yy, $mm, $dd) = preg_split("[/|-]",$date);
	
	if($dd=='01') { $dd='1'; }
	else if($dd=='02') { $dd='2'; }
	else if($dd=='03') { $dd='3'; }
	else if($dd=='04') { $dd='4'; }
	else if($dd=='05') { $dd='5'; }
	else if($dd=='06') { $dd='6'; }
	else if($dd=='07') { $dd='7'; }
	else if($dd=='08') { $dd='8'; }
	else if($dd=='09') { $dd='9'; }
	
	if($mm=='01') { $mm='มกราคม'; }
	else if($mm=='02') { $mm='กุมภาพันธ์'; }
	else if($mm=='03') { $mm='มีนาคม'; }
	else if($mm=='04') { $mm='เมษายน'; }
	else if($mm=='05') { $mm='พฤษภาคม'; }
	else if($mm=='06') { $mm='มิถุนายน'; }
	else if($mm=='07') { $mm='กรกฎาคม'; }
	else if($mm=='08') { $mm='สิงหาคม'; }
	else if($mm=='09') { $mm='กันยายน'; }
	else if($mm=='10') { $mm='ตุลาคม'; }
	else if($mm=='11') { $mm='พฤศจิกายน'; }
	else if($mm=='12') { $mm='ธันวาคม'; }
	
	$yy += 543;
	return "$dd $mm $yy";
}


function fullDateDB($date) {
	list($yy, $mm, $dd) = preg_split("[/|-]",$date);
	
	if($dd=='01') { $dd='1'; }
	else if($dd=='02') { $dd='2'; }
	else if($dd=='03') { $dd='3'; }
	else if($dd=='04') { $dd='4'; }
	else if($dd=='05') { $dd='5'; }
	else if($dd=='06') { $dd='6'; }
	else if($dd=='07') { $dd='7'; }
	else if($dd=='08') { $dd='8'; }
	else if($dd=='09') { $dd='9'; }
	
	if($mm=='01') { $mm='มกราคม'; }
	else if($mm=='02') { $mm='กุมภาพันธ์'; }
	else if($mm=='03') { $mm='มีนาคม'; }
	else if($mm=='04') { $mm='เมษายน'; }
	else if($mm=='05') { $mm='พฤษภาคม'; }
	else if($mm=='06') { $mm='มิถุนายน'; }
	else if($mm=='07') { $mm='กรกฎาคม'; }
	else if($mm=='08') { $mm='สิงหาคม'; }
	else if($mm=='09') { $mm='กันยายน'; }
	else if($mm=='10') { $mm='ตุลาคม'; }
	else if($mm=='11') { $mm='พฤศจิกายน'; }
	else if($mm=='12') { $mm='ธันวาคม'; }
	
	return "$dd $mm $yy";
}

function fullDateEng($date) {
	list($dd, $mm, $yy) = preg_split("[/|-]",$date);
	
	if($dd=='01') { $dd='1'; }
	else if($dd=='02') { $dd='2'; }
	else if($dd=='03') { $dd='3'; }
	else if($dd=='04') { $dd='4'; }
	else if($dd=='05') { $dd='5'; }
	else if($dd=='06') { $dd='6'; }
	else if($dd=='07') { $dd='7'; }
	else if($dd=='08') { $dd='8'; }
	else if($dd=='09') { $dd='9'; }
	
	if($mm=='01') { $mm='January'; }
	else if($mm=='02') { $mm='February'; }
	else if($mm=='03') { $mm='March'; }
	else if($mm=='04') { $mm='April'; }
	else if($mm=='05') { $mm='May'; }
	else if($mm=='06') { $mm='June'; }
	else if($mm=='07') { $mm='July'; }
	else if($mm=='08') { $mm='August'; }
	else if($mm=='09') { $mm='September'; }
	else if($mm=='10') { $mm='October'; }
	else if($mm=='11') { $mm='November'; }
	else if($mm=='12') { $mm='December'; }
	
	return "$mm $dd, $yy";
}

function abbreDate($date) {
	list($dd, $mm, $yy) = preg_split("[/|-]",$date);
	
	if($dd=='01') { $dd='1'; }
	else if($dd=='02') { $dd='2'; }
	else if($dd=='03') { $dd='3'; }
	else if($dd=='04') { $dd='4'; }
	else if($dd=='05') { $dd='5'; }
	else if($dd=='06') { $dd='6'; }
	else if($dd=='07') { $dd='7'; }
	else if($dd=='08') { $dd='8'; }
	else if($dd=='09') { $dd='9'; }
	
	if($mm=='01') { $mm='ม.ค.'; }
	else if($mm=='02') { $mm='ก.พ.'; }
	else if($mm=='03') { $mm='มี.ค.'; }
	else if($mm=='04') { $mm='เม.ย.'; }
	else if($mm=='05') { $mm='พ.ค.'; }
	else if($mm=='06') { $mm='มิ.ย.'; }
	else if($mm=='07') { $mm='ก.ค.'; }
	else if($mm=='08') { $mm='ส.ค.'; }
	else if($mm=='09') { $mm='ก.ย.'; }
	else if($mm=='10') { $mm='ต.ค.'; }
	else if($mm=='11') { $mm='พ.ย.'; }
	else if($mm=='12') { $mm='ธ.ค.'; }
	$yy += 543;
	return "$dd $mm $yy";
}

function abbreDate2($date) {
	list($yy, $mm, $dd) = preg_split("[/|-]",$date);

	if($dd=='01') { $dd='1'; }
	else if($dd=='02') { $dd='2'; }
	else if($dd=='03') { $dd='3'; }
	else if($dd=='04') { $dd='4'; }
	else if($dd=='05') { $dd='5'; }
	else if($dd=='06') { $dd='6'; }
	else if($dd=='07') { $dd='7'; }
	else if($dd=='08') { $dd='8'; }
	else if($dd=='09') { $dd='9'; }
	
	if($mm=='01') { $mm='ม.ค.'; }
	else if($mm=='02') { $mm='ก.พ.'; }
	else if($mm=='03') { $mm='มี.ค.'; }
	else if($mm=='04') { $mm='เม.ย.'; }
	else if($mm=='05') { $mm='พ.ค.'; }
	else if($mm=='06') { $mm='มิ.ย.'; }
	else if($mm=='07') { $mm='ก.ค.'; }
	else if($mm=='08') { $mm='ส.ค.'; }
	else if($mm=='09') { $mm='ก.ย.'; }
	else if($mm=='10') { $mm='ต.ค.'; }
	else if($mm=='11') { $mm='พ.ย.'; }
	else if($mm=='12') { $mm='ธ.ค.'; }
	
	$yy += 543;
	return "$dd $mm $yy";
}

function abbreDate2th($date) {
	list($yy, $mm, $dd) = preg_split("[/|-]",$date);

	if($dd=='01') { $dd='1'; }
	else if($dd=='02') { $dd='2'; }
	else if($dd=='03') { $dd='3'; }
	else if($dd=='04') { $dd='4'; }
	else if($dd=='05') { $dd='5'; }
	else if($dd=='06') { $dd='6'; }
	else if($dd=='07') { $dd='7'; }
	else if($dd=='08') { $dd='8'; }
	else if($dd=='09') { $dd='9'; }
	
	if($mm=='01') { $mm='ม.ค.'; }
	else if($mm=='02') { $mm='ก.พ.'; }
	else if($mm=='03') { $mm='มี.ค.'; }
	else if($mm=='04') { $mm='เม.ย.'; }
	else if($mm=='05') { $mm='พ.ค.'; }
	else if($mm=='06') { $mm='มิ.ย.'; }
	else if($mm=='07') { $mm='ก.ค.'; }
	else if($mm=='08') { $mm='ส.ค.'; }
	else if($mm=='09') { $mm='ก.ย.'; }
	else if($mm=='10') { $mm='ต.ค.'; }
	else if($mm=='11') { $mm='พ.ย.'; }
	else if($mm=='12') { $mm='ธ.ค.'; }
	
	return "$dd $mm $yy";
}

function abbreDate3($date) {
	list($yy, $mm, $dd) = preg_split("[/|-]",$date);

	if($dd=='01') { $dd='1'; }
	else if($dd=='02') { $dd='2'; }
	else if($dd=='03') { $dd='3'; }
	else if($dd=='04') { $dd='4'; }
	else if($dd=='05') { $dd='5'; }
	else if($dd=='06') { $dd='6'; }
	else if($dd=='07') { $dd='7'; }
	else if($dd=='08') { $dd='8'; }
	else if($dd=='09') { $dd='9'; }
	
	if($mm=='01') { $mm='ม.ค.'; }
	else if($mm=='02') { $mm='ก.พ.'; }
	else if($mm=='03') { $mm='มี.ค.'; }
	else if($mm=='04') { $mm='เม.ย.'; }
	else if($mm=='05') { $mm='พ.ค.'; }
	else if($mm=='06') { $mm='มิ.ย.'; }
	else if($mm=='07') { $mm='ก.ค.'; }
	else if($mm=='08') { $mm='ส.ค.'; }
	else if($mm=='09') { $mm='ก.ย.'; }
	else if($mm=='10') { $mm='ต.ค.'; }
	else if($mm=='11') { $mm='พ.ย.'; }
	else if($mm=='12') { $mm='ธ.ค.'; }
	
	return "$dd $mm $yy";
}

function getNowDay() {
	$dd = date('d');
	if($dd=='01') { $dd='1'; }
	else if($dd=='02') { $dd='2'; }
	else if($dd=='03') { $dd='3'; }
	else if($dd=='04') { $dd='4'; }
	else if($dd=='05') { $dd='5'; }
	else if($dd=='06') { $dd='6'; }
	else if($dd=='07') { $dd='7'; }
	else if($dd=='08') { $dd='8'; }
	else if($dd=='09') { $dd='9'; }
	return $dd;
}

function convertDayNumberToString($dd) {
	if($dd=='01') { $dd='1'; }
	else if($dd=='02') { $dd='2'; }
	else if($dd=='03') { $dd='3'; }
	else if($dd=='04') { $dd='4'; }
	else if($dd=='05') { $dd='5'; }
	else if($dd=='06') { $dd='6'; }
	else if($dd=='07') { $dd='7'; }
	else if($dd=='08') { $dd='8'; }
	else if($dd=='09') { $dd='9'; }
	return $dd;
}

function getNowMonth() {
	return date('m');
}

function getNowMonthTh($mm) {
	//$mm = date('m');
	if($mm=='01') { $mm='มกราคม'; }
	else if($mm=='02') { $mm='กุมภาพันธ์'; }
	else if($mm=='03') { $mm='มีนาคม'; }
	else if($mm=='04') { $mm='เมษายน'; }
	else if($mm=='05') { $mm='พฤษภาคม'; }
	else if($mm=='06') { $mm='มิถุนายน'; }
	else if($mm=='07') { $mm='กรกฎาคม'; }
	else if($mm=='08') { $mm='สิงหาคม'; }
	else if($mm=='09') { $mm='กันยายน'; }
	else if($mm=='10') { $mm='ตุลาคม'; }
	else if($mm=='11') { $mm='พฤศจิกายน'; }
	else if($mm=='12') { $mm='ธันวาคม'; }
	return $mm;
}

function convertMonthNumberToString($mm) {
	if($mm=='01') { $mm='มกราคม'; }
	else if($mm=='02') { $mm='กุมภาพันธ์'; }
	else if($mm=='03') { $mm='มีนาคม'; }
	else if($mm=='04') { $mm='เมษายน'; }
	else if($mm=='05') { $mm='พฤษภาคม'; }
	else if($mm=='06') { $mm='มิถุนายน'; }
	else if($mm=='07') { $mm='กรกฎาคม'; }
	else if($mm=='08') { $mm='สิงหาคม'; }
	else if($mm=='09') { $mm='กันยายน'; }
	else if($mm=='10') { $mm='ตุลาคม'; }
	else if($mm=='11') { $mm='พฤศจิกายน'; }
	else if($mm=='12') { $mm='ธันวาคม'; }
	return $mm;
}

function getNowYear () {
	return date('Y');
}

function getNowYearTh() {
	return date('Y')+543;
}

// returns <0, 0, >0 if date a< date b,date a== date b,date a > date b respectively.
function compareDate($i_sFirstDate, $i_sSecondDate)
{
//Break the Date strings into seperate components
$arrFirstDate = explode ("-", $i_sFirstDate);
$arrSecondDate = explode ("-", $i_sSecondDate);

$intFirstDay = $arrFirstDate[0];
$intFirstMonth = $arrFirstDate[1];
$intFirstYear = $arrFirstDate[2];

$intSecondDay = $arrSecondDate[0];
$intSecondMonth = $arrSecondDate[1];
$intSecondYear = $arrSecondDate[2];


// Calculate the diference of the two dates and return the number of days.


$intDate1Jul = gregoriantojd($intFirstMonth, $intFirstDay, $intFirstYear);
$intDate2Jul = gregoriantojd($intSecondMonth, $intSecondDay, $intSecondYear);

return $intDate1Jul - $intDate2Jul;

}//end Compare Date

function time_diff($from, $to) {
	list($byear,$bmonth,$bday) = explode("-",$from);
	list($tyear,$tmonth,$tday) = explode("-",$to);
	if($byear<1970){
		$mYear_adjust = 1970-$byear;
		$byear = 1970;
	}else{
		$mYear_adjust=0;
	}
	$a_year = $tyear - $byear;
	$a_month = $tmonth - $bmonth;
	$a_month -= ($bday>$tday)?1:0;
	
	$byear_new = $tyear;
	$bmonth_new = $tmonth;
	$bmonth_new -= ($bday>$tday)?1:0;
	
	if($a_month < 0){
		$a_month += 12;
		$a_year--;
	}
	if($tday >= $bday){
		$a_day = $tday - $bday;
	}else{
		$tmp_timestamp = mktime(0,0,0,$bmonth_new,1,$byear_new);
		$a_day = (date("t",$tmp_timestamp) - $bday)+ $tday;
	}
	$a_year += $mYear_adjust;
	return "$a_year";
	//return "$a_year ,$a_month ,$a_day";
}

function checkWeekDay($date, $weekDay) {
	list($dd, $mm, $yy) = preg_split("[/|-]", $date);
	if(date("w", mktime(0, 0, 0, $mm, $dd, $yy)) == $weekDay)
		return true;
	else
		return false;
}

function getWeekDay($date) {
	list($dd, $mm, $yy) = preg_split("[/|-]", $date);
	return date("w", mktime(0, 0, 0, $mm, $dd, $yy));
}

function futureDay($date, $numDay) {
	list($yy, $mm, $dd) = preg_split("[/|-]", $date);
	$futureDate = date("U", mktime(0, 0, 0, $mm, $dd, $yy)) + ($numDay * 24 * 60 * 60);
	return date("Y-m-d", $futureDate);
}

function pastDay($date, $numDay) {
	list($yy, $mm, $dd) = preg_split("[/|-]", $date);
	$pastDate = date("U", mktime(0, 0, 0, $mm, $dd, $yy)) - ($numDay * 24 * 60 * 60);
	return date("Y-m-d", $pastDate);
}

function numDay($frDate, $toDate) {
	list($yy1, $mm1, $dd1) = preg_split("[/|-]", $frDate);
	list($yy2, $mm2, $dd2) = preg_split("[/|-]", $toDate);
	return (mktime(0, 0, 0, $mm2, $dd2, $yy2) - mktime(0, 0, 0, $mm1, $dd1, $yy1)) / (24 * 60 * 60);
}

function fullDate3($date) {// yy  mm  dd
	list($yy, $mm, $dd) = preg_split("[/|-]",$date);
	
	if($dd=='01') { $dd='1'; }
	else if($dd=='02') { $dd='2'; }
	else if($dd=='03') { $dd='3'; }
	else if($dd=='04') { $dd='4'; }
	else if($dd=='05') { $dd='5'; }
	else if($dd=='06') { $dd='6'; }
	else if($dd=='07') { $dd='7'; }
	else if($dd=='08') { $dd='8'; }
	else if($dd=='09') { $dd='9'; }
	
	if($mm=='01') { $mm='มกราคม'; }
	else if($mm=='02') { $mm='กุมภาพันธ์'; }
	else if($mm=='03') { $mm='มีนาคม'; }
	else if($mm=='04') { $mm='เมษายน'; }
	else if($mm=='05') { $mm='พฤษภาคม'; }
	else if($mm=='06') { $mm='มิถุนายน'; }
	else if($mm=='07') { $mm='กรกฎาคม'; }
	else if($mm=='08') { $mm='สิงหาคม'; }
	else if($mm=='09') { $mm='กันยายน'; }
	else if($mm=='10') { $mm='ตุลาคม'; }
	else if($mm=='11') { $mm='พฤศจิกายน'; }
	else if($mm=='12') { $mm='ธันวาคม'; }
	
	return "$dd $mm $yy";
}

function calAge($year){
	list($yy, $mm, $dd) = preg_split("[/|-]",$year);
	$year_c=date('Y');
	$year_o=$yy;
	$age=($year_c+543)-$year_o;
	return "$age";
}

function calAge2($year){
	list($yy, $mm, $dd) = preg_split("[/|-]",$year);
	$year_c=date('Y');
	$month_c=date('m');
	$day_c=date('d');
	$year_o=$yy;
	$month_o=$mm;
	$day_o=$dd;
	if($year_c<=$year_o){
		if($month_c<$month_o){
			$year = ($year_c+543)-$year_o-1;
			$month = $month_o-$month_c;
		} else if($month_c==$month_o){
			if($day_c<$day_o){
				$year = ($year_c+543)-$year_o-1;
			} else {
				$year = ($year_c+543)-$year_o;
			}
			$month = 0;
		} else {
			$year = ($year_c+543)-$year_o;
			if($day_c<$day_o){
				$month = $month_c-$month_o-1;
			}else{
				$month = $month_c-$month_o;
			}
		}
	}
	$day = 0;
	return array($year,$month,$day);
}

function getCurBudgetYear(){//หาปีงบประมาณปัจจุบัน
	if(date("n")<10) $y=date("Y")+543;
	else $y=date("Y")+544;
	return $y;
}

//แก้เวลาอายุบัตร

function splitDateFormPlusFiveS($date,$sp="-") {
	list($dd, $mm, $yy) = preg_split("[/|-]", $date);
	$yy += 5;
	return $yy.'-'.$mm.'-'.$dd;
} 

/*
@Author: พี่มิว && พี่แม็ก
ณ วันที่ส่งค่าไป ตรงกับประเภทปีที่เลือก ช่วงวันใด
จะได้:  ช่วงวันที่ตามประเภทปีที่เลือก $start_date,$end_date

$date วันที่จะส่ง
$year = ปีที่ต้องการ (ค.ศ.)
$year_type = ชนิดปี 1 = ปีปฏิทิน, 2 = ปีงบประมาณ , 3=ปีการศึกษา
$start_date และ $end_date ส่ตัวแปรว่างไว้

การใช้งาน HR_gendate_yeartype(2556,1,$start_date,$end_date);
เรียกใช้ $start_date or $end_date
*/
function HR_gendate_yeartype_date($date, $year_type, &$start_date = '0000-00-00', &$end_date = '0000-00-00')
{
    $set_start_date = "2014-08-18";
    $set_end_date = "2013-08-17";

    if ($year_type == 1) {
        //--ปีปฏิทิน 2016-01-01
        $start_date = substr($date, 0, 4) . '-01-01';
        $end_date = substr($date, 0, 4) . '-12-31';
    } else if ($year_type == 2) {
        //--ปีงบประมาณ
        if (substr($date, 5, 2) >= 10) {
            $start_date = substr($date, 0, 4) . '-10-01';
            $end_date = (substr($date, 0, 4) + 1) . '-09-30';
        } else {
            $start_date = (substr($date, 0, 4) - 1) . '-10-01';
            $end_date = substr($date, 0, 4) . '-09-30';
        }
    } else if ($year_type == 3) {
        //--ปีการศึกษา
        /* if($date < $set_start_date){
            //--ใช้รูปแบบเดิม คือ 1 มิ.ย. เป็นวันที่เริ่มต้นปีการศึกษา
            if($date >= substr($date,0,4)."-06-01" and $date <= substr($date,0,4)."-12-31"){
                $start_date =substr($date,0,4).'-06-01';
            }else{
                $start_date =(substr($date,0,4)-1).'-06-01';
            }
        }else{
            //--ตั้งแต่ปีการศึกษา 2557 ใช้รูปแบบใหม่ คือ 18 ส.ค. เป็นวันที่เริ่มต้นปีการศึกษา
            if($date >= substr($date,0,4)."-08-18" and $date <= substr($date,0,4)."-12-31"){
                $start_date =substr($date,0,4).'-08-18';
            }else{
                $start_date =(substr($date,0,4)-1).'-08-18';
            }
        }

        if($date < $set_end_date){
            //--ใช้รูปแบบเดิม คือ 31 พ.ค. เป็นวันที่สิ้นสุดปีการศึกษา
            //$end_date = ($year + 1).'-05-31';
            if($date >= substr($date,0,4)."-05-31" and $date <= substr($date,0,4)."-12-31"){
                $end_date = (substr($date,0,4)+1).'-05-31';
            }else{
                $end_date =(substr($date,0,4)).'-05-31';
            }
        }else{
            //--ตั้งแต่ปีการศึกษา 2556 ใช้รูปแบบใหม่ คือ 17 ส.ค. เป็นวันที่สิ้นสุดปีการศึกษา
            if($date >= substr($date,0,4)."-08-18" and $date <= substr($date,0,4)."-12-31"){
                $end_date = (substr($date,0,4)+1).'-08-17';
            }else{
                $end_date =(substr($date,0,4)).'-08-17';
            }
        } */

        if ($date < '2013-06-01') {
            $year = substr($date, 5, 2) > 5 ? substr($date, 0, 4) : substr($date, 0, 4) - 1;
            $start_date = $year . "-06-01";
            $end_date = substr($date, 0, 4) . "-05-31";
        } elseif ($date > '2014-07-31') {
            $year = substr($date, 5, 2) > 7 ? substr($date, 0, 4) : substr($date, 0, 4) - 1;
            $start_date = $year . "-08-01";
            $end_date = ($year + 1) . "-07-31";
        } else {
            $start_date = "2013-06-01";
            $end_date = "2014-07-31";
        }
    }
}

?>