<?php
/*
 * Student_topic
 * get Details of paper
 * @author Khemjira Sirikeasaechon
 * @Create Date 2560-09-11
 * @Update Date 2562-01-11
*/
 if ( ! defined('BASEPATH')) exit('No direct script access allowed');
require_once('Sms_controller.php');

class Student_topic extends Sms_controller
{
	var $check = 0;
	public function __construct(){
        parent::__construct();
		$this->load->model($this->config->item("sms_folder")."M_student_status","mss");
		$this->load->model($this->config->item('sms_folder').'m_sms_pre_doc','mspd');
		$this->load->model($this->config->item("sms_folder").'m_sms_theme','mst');
		$this->load->model($this->config->item("sms_folder")."m_sms_journal","msj");
		$this->load->model($this->config->item("sms_folder")."m_sms_proceed","msp");
		$this->load->model($this->config->item("sms_folder")."m_sms_person","msps");
		$this->load->model($this->config->item("sms_folder")."m_sms_country","msc");
		$this->load->model($this->config->item("sms_folder")."m_sms_pre_paper","mspp");
    }
/*
	* index
	* get data return view
	* @input -
	* @output v_info_grade,v_info_topic,v_info_doc_post_document
	* @author Khemjira Sirikeasaechon
	* @Create Date -
	* @Update Date 2562-01-11
*/
	public function index(){
		$data["check"] = $this->check;
		$data["rs_prep"] = $this->msj->get_all();
		$data["rs_prep1"] = $this->msj->get_check();
		$data["rs_prep2"] = $this->msp->get_check();
		$data["rs_thm"] = $this->mst->get_all();
		$data["rs_doc"] = $this->mspd->get_all();
		$data["rs_country"] = $this->msc->get_country();
		$ps_person_id = $this->resolveStudentId($this->input->post('student_id'));
		$qu_person = $this->msps->get_student_by_id($ps_person_id)->row_array();
		
		$data['user_cur'] = $qu_person["ps_id"];
		$check_j = 0;
		$check_p = 0;
		foreach($data["rs_prep1"]->result() as $key => $value){
			// echo "4";
			if(($qu_person["ps_id"] == $value->jou_ps_id) && ($qu_person["ps_id"] == $value->ps_id))
			{
				if($value->jou_status == 'Y'){
					$check_j = 1;
				}
				else{
					$check_j = 2;
				}
			}
		}
		foreach($data["rs_prep2"]->result() as $key => $value){
			if(($qu_person["ps_id"] == $value->pro_ps_id) && ($qu_person["ps_id"] == $value->ps_id))
			{
				if($value->pro_status == 'Y'){
					$check_p = 1;
				}
				else{
					$check_p = 2;
				}
			}
		}
		$session_usId = $this->resolveStudentId($this->input->post('student_id'));
		$qu_ps_detail = $this->mss->get_person_details($session_usId);
		$qu_ps_detail = $qu_ps_detail->result();
		$qu_ps_detail = $qu_ps_detail[0];
		$data['qu_ps_detail'] = $qu_ps_detail;
		if ($qu_ps_detail->is_evaluated == '1') {
		// if ($qu_ps_detail->is_evaluated == '') {
			if($qu_ps_detail->ppt_active_status == "Y"){
				$this->output($this->config->item("sms_folder")."info_evaluation/v_info_grade",$data);
			}else{
				$this->output($this->config->item("sms_folder")."info_doc/v_info_doc_post_document");
			}
		} else {
			if($check_p == 1 ||$check_j == 1){
				$this->output($this->config->item("sms_folder")."info_doc/v_info_doc_post_document");
			}
			else if($check_j == 2 || $check_p == 2){
				$this->output($this->config->item("sms_folder")."info_topic/v_info_topic",$data);
			} else {
				$this->output($this->config->item("sms_folder")."info_topic/v_info_topic",$data);
			}
		}

	}
/*
 * get_current_pptx_name_ajax
 * get data pptx name of person_id
 * @input UsID,get_pptx_name
 * @output insert pptx
 * @author Khemjira Sirikeasaechon
 * @Create Date -
 * @Update Date 2562-01-11
 */
	public function get_current_pptx_name_ajax(){
		$ps_person_id = $this->session->userdata("UsID");
		$qu_pptx_name = $this->mspd->get_pptx_name($ps_person_id);
		echo json_encode($qu_pptx_name->result());
	}
/*
 * index2
 * get data return view
 * @input -
 * @output v_info_topic2
 * @author Khemjira Sirikeasaechon
 * @Create Date -
 * @Update Date 2562-01-11
*/
	public function index2(){
		$ps_person_id = $this->session->userdata("UsID");
		$qu_person = $this->msps->get_student_by_id($ps_person_id)->row_array();
		$tmp = $this->mspp->get_article_id($qu_person['ps_id'])->row_array();
		$data["rs_bp2"] = $this->mspp->get_comment($tmp['pre_id'], $qu_person['ps_id']);
		$data["pre_paper_id"] = $tmp['pre_id'];
		$this->output($this->config->item("sms_folder")."info_topic/v_info_topic2",$data);
	}
/*
 * insert
 * insert paper
 * @input pre_title,pre_index,pre_intro,pre_year,pre_month,
          pre_vol,pre_source,pre_author
 * @output -
 * @author Khemjira Sirikeasaechon
 * @Create Date 2560-09-11
 * @Update Date 2562-01-11
 */
	public function insert(){
		$this->check = 1;
		$data["check"] = $this->check;
		$pre_title = $this->input->post('pre_title'); // ชื่อเรื่อง
		$pre_index = $this->input->post('pre_index'); //index
		$pre_intro = $this->input->post('pre_intro'); // บทนำ
		$pre_year = $this->input->post('pre_year'); // ปีที่แต่ง
		$pre_month = $this->input->post('pre_month'); // เดือน
		$pre_vol = $this->input->post('pre_vol'); // ฉบับที
		$pre_source = $this->input->post('pre_source'); // ทีมา
		$pre_author = $this->input->post('pre_author'); //ผู้แต่ง
		$doc = $this->input->post('doc');
		$ps_person_id = $this->session->userdata("UsID");
		$qu_person = $this->msps->get_student_by_id($ps_person_id)->row_array();
		$seq = 1;
		if($qu_person["ps_id"]>1){
			$seq++;
		}
		if(!empty($qu_person["ps_id"])){
			$doc = $this->input->post('doc');
			$this->mspp->pre_id = "";
			$this->mspp->pre_index = $pre_index; //isbn
			$this->mspp->pre_title = $pre_title; // ชื่อเรื่อง
			$this->mspp->pre_intro = $pre_intro; // บทนำ
			$this->mspp->pre_month = $pre_month; //เดือนที่แต่ง
			$this->mspp->pre_year = $pre_year; //  ปีที่แต่ง
			$this->mspp->pre_vol = $pre_vol; //ฉบับที
			$this->mspp->pre_status = "Y"; //  สถานะ
			$this->mspp->pre_comment = ""; //  คอมเม้น
			$this->mspp->pre_seq = $seq; //  จำนวนครั้งส่ง
			$this->mspp->pre_fw_id = '1';
			$this->mspp->pre_datetime = date("Y-m-d H:i:s"); //  วันเวลา
			$this->mspp->pre_ps_id = $qu_person["ps_id"]; // คน
			$this->mspp->pre_source = $pre_source; //  ทีมา
			$this->mspp->pre_author = $pre_author; //ผู้แต่ง
			/* Start mspddate flow and  status */
			$this->msps->ps_id = $qu_person["ps_id"]; //Person ID
			$this->msps->ps_fw_id = '1'; //Flow
			$this->msps->ps_st_id = '1'; //#Status
			$this->msps->mspddateflow(); /*Function mspddate(flow and status)*/
			/*-----End mspddate flow-----*/
			$this->mspp->insert(); /*Function Insert(Prepaper)*/
			$pre_id = $this->mspp->last_insert_id;
			redirect($this->config->item("sms_folder").'student_topic');
		}//end check ps_id
		$valid_file=true;
		if($_FILES['pos_paper']['name'])
		{
			if(!$_FILES['pos_paper']['error'])
			{
				$new_paper = strtolower($_FILES['pos_paper']['tmp_name']); //rename file
				// กำหนดขนาดของไปที่อัปโหลดเข้ามา
				if(
					$_FILES['pos_paper']['size']
					> (15728640)
				   ) //can't be larger than 2 MB
				//แจ้งเตือน
				{
					$valid_file = false;
					$message = 'ขออภัย!  ไฟล์ของคุณมีขนาดใหญ่เกินไป';
					echo $message;
					//redirect($this->config->item("sms_folder").'doc_post_document');
				}
				$paper_ext = $this->uploadExt($_FILES['pos_paper'], array('pdf', 'docx', 'doc'));
				if ($valid_file && !$paper_ext) {
					$valid_file = false;
					echo 'ขออภัย! รองรับเฉพาะไฟล์ PDF, DOC หรือ DOCX ที่เป็นเอกสารจริงเท่านั้น';
				}
				// if the file has passed the test
				if($valid_file)
				{
					$numdc = 0;
					$data = $this->mspd->get_numdc($qu_person["ps_id"]);
					foreach($data->result() as $row){
						$numdc = $row->mos;
					}
					//ตัดชื่อไฟล์
					$_FILES['pos_paper']['name'];
					$cut_paper=explode(".",$_FILES['pos_paper']['name']); //เก็บใส่อาเรย์ [0][1]
					$date=date("Y").date("m").date("d"); //สร้างวันที่เก็บไว้ใน $date 1
					//ตัดนามสกุลไฟล์
					// extension comes from the validated filename+magic bytes above, not the client Content-Type
					$type2_paper = array(1 => $paper_ext);
					$paper = $cut_paper[0]."-".$qu_person["ps_id"]."(".$numdc.")".".".$type2_paper[1];
					$file_mspdload_paper = $this->config->item('mspdload_paper').$paper;
					 copy($_FILES['pos_paper']['tmp_name'],$file_mspdload_paper);
					 $message = 'อัปโหลดไฟล์เสร็จสิ้น';
					  echo $message;
					//insert into mspdload table
					$this->mspd->doc_id	= "";
					$this->mspd->doc_pre_id	= $pre_id;
					$this->mspd->doc_name 	= $cut_paper[0]."-".$qu_person["ps_id"]."(".$numdc.")";
					$this->mspd->doc_type 	= $type2_paper[1];
					$this->mspd->doc_date 	= date("Y-m-d");
					$ls = $this->mspd->insert();
					redirect($this->config->item("sms_folder").'student_topic/index');
				} //valid_file
			}else{
				//set that to be the returned message
				$message = 'ขออภัย!  ไฟล์ที่คุณเลือกไม่สามารถอัปโหลดได้ : '.$_FILES['pos_paper']['error'];
				echo $message;
				redirect($this->config->item("sms_folder").'doc_post_document');
			}
		}
		else{
			$valid_file=true;
		}
/*
 * readFiles
 * readFiles
 * @input pathFolder,fileTmp
 * @output -
 * @author Khemjira Sirikeasaechon
 * @Create Date 2560-09-11
 * @Update Date 2562-01-11
*/
	//this function must be in function helper
		function readFiles($pathFolder, $fileTmp) {
			$path = '/var/www/mspdloads/scisite/graduate/'.$pathFolder.'/'.$fileTmp;
			$settype1 = pathinfo($path);
			$set = $settype1['extension'];
			if ($set == "pdf") {
				$typeset = "application/pdf";
			}
			if ($set == "js") {
				$typeset = "application/x-javascript";
			}
			if ($set == "json") {
				$typeset = "application/json";
			}
			if (($set == "doc") || ($set == "docx")) {
				$typeset = "application/msword";
			}
			if ((($set == "jpg") || ($set == "jpeg")) || ($set == "jpe")) {
				$typeset = "image/jpg";
			}
			if ((($set == "xls") || ($set == "xlm")) || ($set == "xld")) {
				$typeset = "application/vnd.ms-excel";
			}
			if (($set == "ppt") || ($set == "pps")) {
				$typeset = "application/vnd.ms-powerpoint";
			}
			if ($set == "rtf") {
				$typeset = "application/rtf";
			}
			if ($set == "txt") {
				$typeset = "text/plain";
			}
			if ($set == "zip") {
				$typeset = "application/zip";
			}
			$hr = 'Content-type:'.' /'.$typeset;
			header($hr);
			ob_clean();
			flush();
			readfile($path);
		}
    }//insert
/*
 * delete_paper
 * delete paper
 * @input pre_status,pre_status2,pre_paper_id
 * @output -
 * @author Khemjira Sirikeasaechon
 * @Create Date 2560-09-11
 * @Update Date 2562-01-11
*/
	public function delete_paper(){
		$this->load->model($this->config->item('sms_folder').'m_sms_info_paper', 'msip');
		$pre_status = $this->input->post('pre_status');
		$pre_status2 = $this->input->post('pre_status2');
		if($pre_status=="Y"){
			redirect($this->config->item("sms_folder").'student_topic/index2');
		}
		else{
			$pre_paper_id = $this->input->post("pre_paper_id");
			$this->mssp->delete_infopaper($pre_paper_id);
			$this->mspp->delete_pre_paper($pre_paper_id);
			redirect($this->config->item("sms_folder").'student_topic');
		}
		//redirect($this->config->item("sms_folder").'student_topic');
	}
/*
 * check_pre_status
 * check  status paper
 * @input pre_status
 * @output -
 * @author Khemjira Sirikeasaechon
 * @Create Date 2560-09-11
 * @Update Date 2562-01-11
*/
	public function check_pre_status(){
		$pre_status = $this->input->post('pre_status');
		if($pre_status=='Y'){
			redirect($this->config->item("sms_folder").'doc_post_document');
		}
		if($pre_status=='N'){
			redirect($this->config->item("sms_folder").'student_topic/index2');
		}
	}
/*
 * insert_active
 * insert active
 * @input ps_id
 * @output active,V_old_active
 * @author Khemjira Sirikeasaechon
 * @Create Date 2560-09-11
 * @Update Date 2562-01-11
*/
	function insert_active(){
		$data["rs_prep1"] = $this->msj->get_check();
		$data["rs_prep2"] = $this->msp->get_check();
		$ps_person_id = $this->session->userdata("UsID");
		$qu_person = $this->msps->get_student_by_id($ps_person_id)->row_array();
		$data['user_cur'] = $qu_person["ps_id"];
		$this->input->post('V_old_active');
		
		$active =  $this->input->post('active');
		if (!empty($this->input->post('V_old_active'))) {
		$old_active = $this->input->post('V_old_active');
		}
		// pre($data["rs_prep1"]->result());
		foreach($data["rs_prep1"]->result() as $key => $value){
			// echo $value->jou_ps_id;
			// echo $value->ps_id;
			if(($qu_person["ps_id"] == $value->jou_ps_id) && ($qu_person["ps_id"] == $value->ps_id))
			{
				// echo "if";
				if($value->jou_index == $active){
					//echo "jounew : ".$value->jou_index;
					$this->msj->jou_active_status = $value->jou_index;
					$this->msj->insert_active($active);

					if (!empty($this->input->post('V_old_active'))) {
					$old_active = $this->input->post('V_old_active');

					$this->msp->insert_old_active($old_active);
					$this->msj->insert_old_active($old_active);
					}

				}
			}
		}
		// echo "not if";die;
		foreach($data["rs_prep2"]->result() as $key => $value){
			//echo "4";
			if(($qu_person["ps_id"] == $value->pro_ps_id) && ($qu_person["ps_id"] == $value->ps_id))
			{
				if($value->pro_index == $active){
					if (!empty($this->input->post('V_old_active'))) {
						echo $this->input->post('V_old_active');

					}
					$this->msp->pro_active_status = $value->pro_index;
					$this->msp->insert_active($active);

					if (!empty($this->input->post('V_old_active'))) {
					$old_active = $this->input->post('V_old_active');

					$this->msj->insert_old_active($old_active);
					$this->msp->insert_old_active($old_active);
					}
				}
			}
		}
		// foreach($data["rs_prep1"]->result() as $key => $value){
			// echo "4";
			// if(($qu_person["ps_id"] == $value->jou_ps_id) && ($qu_person["ps_id"] == $value->ps_id))
			// {
				// if($value->jou_index == $active){
					// echo "jounew : ".$value->jou_index;
					// $this->mspp->jou_active_status = $value->jou_index;
					// $this->mspp->insert_active($active);

					// if (!empty($this->input->post('V_old_active'))) {
					// $old_active = $this->input->post('V_old_active');

					// $this->msp->insert_old_active($old_active);
					// $this->mspp->insert_old_active($old_active);
					// }

				// }
			// }
		// }
		redirect($this->config->item("sms_folder").'student_topic');
	}
/*
 * delete_topic
 * delete topic
 * @input $topic_type,delete_id
 * @output -
 * @author Khemjira Sirikeasaechon
 * @Create Date 2560-09-11
 * @Update Date 2562-01-11
*/
	public function delete_topic($topic_type,$delete_id){
		$data["rs_prep1"] = $this->msj->get_check();
		$data["rs_prep2"] = $this->msp->get_check();
		$ps_person_id = $this->session->userdata("UsID");
		$qu_person = $this->msps->get_student_by_id($ps_person_id)->row_array();
		$data['user_cur'] = $qu_person["ps_id"];
		if ($topic_type == 'J') {
			$this->msj->delete_journal_topic($delete_id);
		}else if ($topic_type == 'P') {
			$this->msp->delete_proceedings_topic($delete_id);
		}
		echo "<script>alert(\"ลบสำเร็จ\")</script>";
		redirect($this->config->item("sms_folder").'student_topic/index');
	}

	public function del_topic(){
		$delete_id = $this->input->post("id");
		$topic_type = $this->input->post("type");
		if ($topic_type == 'J') {
			$this->msj->delete_journal_topic($delete_id);
		}else if ($topic_type == 'P') {
			$this->msp->delete_proceedings_topic($delete_id);
			}
		redirect($this->config->item("sms_folder").'student_topic/index');
	}
  
  
	function select_student(){
		HR_gendate_yeartype_date(date('Y-m-d'),3,$start_date,$end_date);
		list($start_year, $start_month, $start_day) = explode("-", $start_date);
		$data['rs_person_year'] = $this->msps->get_person_curent_year($start_year);
		$this->output($this->config->item("sms_folder")."info_topic/v_select_student",$data);
	}
}//end class Student_topic
?>
