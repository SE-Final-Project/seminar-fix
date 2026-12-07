<?php
$config['path_application']= "/var/www/html/iserl/pakdeepan";
$config['seps_folder']="seps/";
$config['seps_folder_pic'] = "/var/www/uploads/pakdeepansite/seps/pictures/";
$config['seps_photos_dir'] = "/var/www/uploads/pakdeepansite/seps/photos/";
$config['seps_photos_default'] = "/var/www/uploads/pakdeepansite/seps/photos/toon.png";
$config['seps_uploads_dir']="/var/www/uploads/pakdeepansite/seps";
$config['amp_path']="AMP/";
$config['ums_folder']="UMS/";

// -- class AVENXO 
$config['seps_panel_head_color']=" panel-primary ";

$config['seps_dbname']="school_sepsdb";
$config['seps_ums_dbname']="school_umsdb";
$config['seps_hr_dbname']="school_hrdb"; 
$config['seps_ppc_dbname']="school_sepsdb"; // school_hrdb
$config['seps_pp_dbname']="school_sepsdb"; // school_hrdb
$config['seps_tqf_dbname']="school_tqfdb"; // school_hrdb

$config['seps_pp_folder']="sr2hr/";
$config['seps_ppc_folder']="sr2hr/";
$config['ppc_folder']="sr2hr/";



$config['seps_mouseover']="#FFFFCC";
$config['seps_mouseout']="#FFFFFF";

$config['seps_max_row'] = 100;
$config['reviseY'] = 2552;

$config['seps_passStatus'] = array(2 => "เลื่อนชั้นได้อย่างมีเงื่อนไข",
	3 => "เลื่อนชั้นได้อย่างมีเงื่อนไข",
	4 => "",
	5 => "พ้นสภาพนักศึกษา"
);

$config['str_fault'] = "กรุณากรอกคำค้นลงในช่องใดช่องหนึ่ง";

// config 1-4 จะตัดออกแล้ว
$config['seps_msg'] = array(
	0 => '<div id="object" class="messageErr">เกิดความผิดพลาดในการติดต่อฐานข้อมูล</div>',
	1 => '<div id="object" class="messageTrue">บันทึกข้อมูลสำเร็จ</div>',
	2 => '<div id="object" class="messageErr">บันทึกข้อมูลไม่สำเร็จ</div>',
	3 => '<div id="object" class="messageTrue">ลบข้อมูลสำเร็จ</div>',
	4 => '<div id="object" class="messageErr">ลบข้อมูลไม่สำเร็จ</div>',
	10 => '<div id="object" class="messageTrue">บันทึกข้อมูลสำเร็จ</div>',
	20 => '<div id="object" class="messageErr">บันทึกข้อมูลไม่สำเร็จ</div>',
	21 => '<div id="object" class="messageErr">ข้อมูลซ้ำไม่สามารถบันทึกข้อมูลได้</div>',
	22 => '<div id="object" class="messageErr">นักศึกษาสถานะสำเร็จการศึกษาไม่สามารถแก้ไขข้อมูลได้</div>',
	30 => '<div id="object" class="messageTrue">ลบข้อมูลสำเร็จ</div>',
	40 => '<div id="object" class="messageErr">ลบข้อมูลไม่สำเร็จ</div>',
	41 => '<div id="object" class="messageErr">ข้อมูลถูกอ้างอิงแล้วไม่สามารถลบได้</div>');

/*
== Dumping data for table umwgroup

|1|ผู้ดูแลระบบ|Administrator
|2|ผู้บริหารระดับสูง|CEO
|3|ผู้จัดการ|Manager
|4|เจ้าหน้าที่|Officer
|5|อาจารย์|tecacher
|7|หัวหน้าหน่วยงาน|Leader
|8|เจ้าหน้าที่ทรัพยากรบุคลากร|personstaff
|9|บุคคลนอกองค์กร|Outside
|10|ผู้ใช้ทั่วไป|Normal User
|11|ผู้ดูแลระบบหน่วยงาน|Department Admin
|12|บุคคลทั่วไป|User AMP
|14|ทีมผู้พัฒนาระบบ ม. บูรพา|Developers BUU
|15|นักศึกษา|Student
*/
$config['seps_wg_student'] = '15';
$config['seps_wg_grade'] = '145';
$config['seps_wg_faq'] = '14';
$config['seps_wg_graduate'] = '14';
$config['seps_wg_stdGraduate'] = '16';

$config['kssFee'] = '6';
$config['domFee'] = '9';
$config['seps_refNoPmBook_length'] = '4';
$config['seps_refNoPmNo_max'] = '10000';

$config['seps_actor_student'] = 'นักเรียน';
$config['seps_text_std_code'] = 'เลขประจำตัวนักเรียน';
?>