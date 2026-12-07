<?php
$config['path_application']= "/var/www/html/iserl/pakdeepan";
$config['rg_folder']="srp/";
$config['rg_folder_pic'] = "/var/www/uploads/pakdeepansite/srp/pictures/";
$config['srp_photos_dir'] = "/var/www/uploads/pakdeepansite/srp/photos/";
$config['srp_photos_default'] = "/var/www/uploads/pakdeepansite/srp/photos/toon.png";
$config['amp_path']="AMP/";
$config['ums_folder']="UMS/";
$config['srp_uploads_dir']="/var/www/uploads/pakdeepansite/srp";


// -- class AVENXO 
$config['srp_panel_head_color']=" panel-primary ";


$config['rg_dbname']="school_srpdb";
$config['rg_ums_dbname']="school_umsdb";
$config['rg_hr_dbname']="school_hrdb"; 
$config['rg_ppc_dbname']="school_srpdb"; // school_hrdb
$config['rg_pp_dbname']="school_srpdb"; // school_hrdb
$config['rg_tqf_dbname']="school_tqfdb"; // school_hrdb

$config['rg_pp_folder']="sr2hr/";
$config['rg_ppc_folder']="sr2hr/";
$config['ppc_folder']="sr2hr/";



$config['rg_mouseover']="#FFFFCC";
$config['rg_mouseout']="#FFFFFF";

$config['rg_max_row'] = 100;
$config['reviseY'] = 2552;

$config['rg_passStatus'] = array(2 => "เลื่อนชั้นได้อย่างมีเงื่อนไข",
	3 => "เลื่อนชั้นได้อย่างมีเงื่อนไข",
	4 => "",
	5 => "พ้นสภาพนักศึกษา"
);


//ภาษิวุทธ อ่อนจร นิสิตช่วยงาน Lab แก้ไข
$config['rg_curriculum'] = "images/".$config['rg_folder'].$config['rg_folder']."picture/curriculum.jpg";
$config['rg_hospital'] = "images/".$config['rg_folder'].$config['rg_folder']."picture/hospital.jpg";
$config['rg_room'] = "images/".$config['rg_folder'].$config['rg_folder']."picture/room.jpg";
$config['rg_subject'] = "images/".$config['rg_folder'].$config['rg_folder']."picture/subject.jpg";
$config['rg_teacher'] = "images/".$config['rg_folder'].$config['rg_folder']."picture/teacher.jpg";
//ภาษิวุทธ อ่อนจร นิสิตช่วยงาน Lab แก้ไข


$config['str_fault'] = "กรุณากรอกคำค้นลงในช่องใดช่องหนึ่ง";

// config 1-4 จะตัดออกแล้ว
$config['rg_msg'] = array(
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
$config['rg_wg_student'] = '15';
$config['rg_wg_grade'] = '145';
$config['rg_wg_faq'] = '14';
$config['rg_wg_graduate'] = '14';
$config['rg_wg_stdGraduate'] = '16';

$config['kssFee'] = '6';
$config['domFee'] = '9';
$config['rg_refNoPmBook_length'] = '4';
$config['rg_refNoPmNo_max'] = '10000';

$config['rg_actor_student'] = 'นักเรียน';
 
 
$config['rg_ico3'] = "images/icons/black/16/play_small.png";
?>