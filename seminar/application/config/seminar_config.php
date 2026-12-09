<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
/* ************ Main ******************* */
 
$config['title_seminar']= "ระบบจัดการรายวิชาสัมมนา";
$config['sms_folder'] 	= "sam/";		//folderของระบบ
$config['sms_dbname'] 	= "tsp_samdb"; 	//se_sms my dbname
$config['ums_dbname'] 	= "ums_tsp";		//db ums
$config['prefix_db']	= "sms_";

//************** JS&CSS ******************//
/* ใช้เรียก JS and CSS calendar ที่นำมาใช้ *** ไม่ใช่ปฏิทินของเทมเพลต */
$config['calendar'] = 'js/'.$config['sms_folder'].'calendar/'; 


//************** Image ******************//
$config["img_set"] 			= "images/icons/black/32/cog_4.png";			//setting
$config["img_add"] 			= "images/icons/black/32/plus.png";				//add
$config["img_edit"]			= "images/icons/black/32/fountain_pen.png";		//pencil for editor
$config["img_delete"]		= "images/icons/black/32/cross.png";			//delete
$config["img_print"] 		= "images/icons/black/32/printer.png";			//printer
$config["img_calendar"] 	= "images/icons/black/32/month_calendar.png";	//calendar
$config["img_icondialog"]	= "images/icons/color/user_business.png";		//open dialog
$config["img_magnifier"] 	= "images/icons/black/32/magnifying_glass.png";	//magnifier
$config["img_preview"] 		= "images/icons/black/32/preview.png";			//preview
$config["img_excel"] 		= "images/icons/color/page_excel.png";			//file excel
$config["img_pdf"] 			= "images/icons/color/doc_pdf.png";				//file PDF

//************** Title button ******************//
$config["tt_save"] 		= "บันทึก";  	// type=submit
$config["tt_clr"] 		= "เคลียร์"; 	// type=reset
$config["tt_confirm"] 	= "ตกลง";
$config["tt_cancle"] 	= "ยกเลิก";
$config["tt_edit"] 		= "แก้ไข";
$config["tt_del"] 		= "ลบ";
$config["tt_search"] 	= "ค้นหา";
$config["tt_prev"] 		= "ย้อนกลับ";
$config["tt_next"] 		= "ถัดไป";
$config["tt_check"] 	= "ตรวจสอบข้อมูล";
$config["tt_preview"] 	= "ดูตัวอย่าง";
$config["tt_import"] 	= "นำเข้าเอกสาร";
$config["tt_export"] 	= "ส่งออกเอกสาร";
$config["tt_prefer"] 	= "ส่งพิจารณา";
/* ใช้ในการอนุมัติ */
$config["tt_accept"] 	= "ยอมรับ";
$config["tt_decline"] 	= "ไม่ยอมรับ";


//************** GpId ของ Actors ที่ใช้ในระบบ  ******************//
$config["act_course"] 	= "10005"; //ผู้จัดการรายวิชาสัมมนา
$config["act_advisor"] 	= "10006";	//อาจารย์ที่ปรึกษา
$config["session_default_gp_id"] = 142; // placeholder group every seminar day is attached to (Seminar_session::insert); was hardcoded
$config["act_seminar"] 	= "10004";	//ผู้สัมมนา

//************** Color  ******************//
$config["background"] = "#9e9e9e";
$config["border"] 	= "#dcedc8";	
?>