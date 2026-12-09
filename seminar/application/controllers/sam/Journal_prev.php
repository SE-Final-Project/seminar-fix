<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
require_once('Sms_controller.php');

class Journal_prev extends Sms_controller
{
	public function __construct(){
        parent::__construct();
		$this->load->model($this->config->item('sms_folder').'m_sms_pre_doc', 'up');
		$this->load->model($this->config->item("sms_folder")."m_sms_theme", "ss");
		$this->load->model($this->config->item("sms_folder")."m_sms_journal","prep");
		$this->load->model($this->config->item("sms_folder")."m_sms_person","person");
		$this->load->model($this->config->item("sms_folder")."m_sms_pre_doc","doc");
		$this->load->model($this->config->item("sms_folder")."m_sms_author","aut");
		$this->load->model($this->config->item("sms_folder")."m_sms_journal_theme","jt");
		$this->load->model($this->config->item("sms_folder")."m_sms_journal_key","jk");
    }

	public function index(){
		$data["rs_prep"] = $this->prep->get_all();
		$data["rs_prep1"] = $this->prep->get_check();
		$data["rs_thm"] = $this->ss->get_all();
		$data["rs_doc"] = $this->doc->get_all();
		$ps_person_id = $this->session->userdata("UsID");
		$qu_person = $this->person->get_student_by_id($ps_person_id)->row_array();
		$check_p = 0;
		foreach($data["rs_prep1"]->result() as $key => $value){
			//echo "4";
			if(($qu_person["ps_id"] == $value->jou_ps_id) && ($qu_person["ps_id"] == $value->ps_id))
			{
				if($value->jou_status == 'Y'){
					$check_p = 1;
					//echo "1";
					//$this->output($this->config->item("sms_folder")."info_doc/v_info_doc_post_document");
				}
				else{
					$check_p = 2;
					//echo "2";
					//$this->output($this->config->item("sms_folder")."info_topic/v_info_topic",$data);
				}
			}
		}
		if($check_p == 1){
			$this->output($this->config->item("sms_folder")."info_doc/v_info_doc_post_document");
		}
		else{
			$this->output($this->config->item("sms_folder")."info_topic/v_info_topic",$data);
		}
	}

	public function insert(){

		echo "<html>";
		echo "<script src=\"https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert-dev.js\" integrity=\"sha256-Y6AEuvugryve80FgzPE3e2EONgfiYPcaSaqF+vIFGIA=\" crossorigin=\"anonymous\"></script>";
		echo "<script src=\"https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert-dev.min.js\" integrity=\"sha256-bj7obzYRPgRXpDgb+/NGwPo+72nMRkSkcQRdR3ZjGCM=\" crossorigin=\"anonymous\"></script>";
		echo "<link rel=\"stylesheet\" href=\"https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.css\" integrity=\"sha256-k66BSDvi6XBdtM2RH6QQvCz2wk81XcWsiZ3kn6uFTmM=\" crossorigin=\"anonymous\" />";
		echo "<link rel=\"stylesheet\" href=\"https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.min.css\" integrity=\"sha256-iXUYfkbVl5itd4bAkFH5mjMEN5ld9t3OHvXX3IU8UxU=\" crossorigin=\"anonymous\" />";
		echo "<script src=\"https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.min.js\" integrity=\"sha256-egVvxkq6UBCQyKzRBrDHu8miZ5FOaVrjSqQqauKglKc=\" crossorigin=\"anonymous\"></script>";
		echo "</html>";

		$data["rs_prep1"] = $this->prep->get_check();

		$this->check = 1;
		$data["check"] = $this->check;
		//echo  $this->input->post('id_txt');
		$jou_index = $this->input->post('jou_index');
		$var_ps_is = $this->input->post('id_txt');
		$this->prep->jou_title = $this->input->post('jou_title'); // ชื่อเรื่อง
		$this->prep->jou_index = $this->input->post('jou_index'); //index
		$this->prep->jou_intro = $this->input->post('jou_intro'); // บทนำ
		$this->prep->jou_year = $this->input->post('jou_year'); // ปีที่แต่ง
		$this->prep->jou_month = $this->input->post('jou_month'); // เดือน
		$this->prep->jou_fauthor = $this->input->post('jou_fauthor'); //ชื่อ
		$this->prep->jou_mauthor = $this->input->post('jou_mauthor'); //กลาง
		$this->prep->jou_lauthor = $this->input->post('jou_lauthor'); //ท้าย
		$this->prep->jou_vol = $this->input->post('jou_vol'); // ฉบับที
		$this->prep->jou_source = $this->input->post('jou_source'); // ทีมา
		$this->prep->jou_theme = $this->input->post('jou_theme'); // ธีม
		$this->prep->jou_key = $this->input->post('jou_key'); // ธีม
		$this->prep->jou_datetime = date("Y-m-d H:i:s"); //  วันเวลา
		$this->prep->jou_ps_id = $var_ps_is; //
		$this->prep->jou_status = "P"; //  สถานะ
		$this->prep->jou_fw_id = '3';
/////////////////
		$jou_fauthor = $this->input->post('jou_fauthor'); //ชื่อ
		$jou_mauthor = $this->input->post('jou_mauthor'); //กลาง
		$jou_lauthor = $this->input->post('jou_lauthor');
		$jou_theme = $this->input->post('jou_theme');
		$jou_key = $this->input->post('jou_key'); // ธีม

		$jou_index = $this->input->post('jou_index');
		foreach ($data["rs_prep1"]->result() as $key => $value) {
			if($jou_index == $value->jou_index)
			{
				echo "<script>swal({title: ".json_encode("INDEX : ".$value->jou_index." ถูกใช้งานเเล้ว", JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_UNESCAPED_UNICODE)."  ,
														type : \"error\" ,
														confirmButtonText: \"ย้อนกลับ\",
														closeOnConfirm: false
														},
															function(){window.location = \"https://10.51.4.17/TSP58/se/index.php/sam/Student_backtopic\";});</script>";
															die; //stop insert
			}
		}
		//print_r($arr_country);
		// $ps_person_id = '418';
		// //echo $ps_person_id;die;
		// //print_r($this->session->all_userdata());die;
		// $qu_person = $this->person->get_student_by_id($ps_person_id)->row_array();
		// $seq = 1;
		// //print_r($this->person->get_student_by_id($ps_person_id)->row_array()); die;
		// if($qu_person["ps_id"]>1){
		// 	$seq++;
		// }
			// $this->prep->jou_id = "";
			// $this->prep->jou_index = $jou_index; //index
			// $this->prep->jou_title = $jou_title; // ชื่อเรื่อง
			// $this->prep->jou_intro = $jou_intro; // บทนำ
			// $this->prep->jou_month = $jou_month; //เดือนที่แต่ง
			// $this->prep->jou_year = $jou_year; //  ปีที่แต่ง
			// $this->prep->jou_vol = $jou_vol; //ฉบับที
			// $this->prep->jou_status = "W"; //  สถานะ
			// $this->prep->jou_fw_id = '1';
			// $this->prep->jou_datetime = date("Y-m-d H:i:s"); //  วันเวลา
			// $this->prep->jou_ps_id = '418'; // คน
			// $this->prep->jou_source = $jou_source; //  ทีมา

			/* Start update flow and  status */
			$this->person->ps_id = $var_ps_is; #Person ID
			$this->person->ps_fw_id = '1'; #Flow
			$this->person->ps_st_id = '1'; #Status
			$this->person->updateflow(); /*Function Update(flow and status)*/
			/*-----End update flow-----*/

			$this->prep->insert(); /*Function Insert(Prepaper)*/
			$jou_id = $this->prep->last_insert_id;


			 //ข้อมูลผู้แต่ง pap_id = 1
			foreach($jou_fauthor as $author => $key){

				$this->aut->aut_fname = $key;
				$this->aut->aut_jou_id = $this->prep->last_insert_id;
				$this->aut->aut_mname = $jou_mauthor[$author];
				$this->aut->aut_lname = $jou_lauthor[$author];

				$this->aut->add_author();
			}

			$temp = explode(",",$jou_theme);

			foreach($temp as $key => $value){
				$this->ss->thm_title = $value;
				$thm_id = $this->ss->str_search()->row()->thm_id;
				$this->jt->jth_jou_id = $jou_id;
				$this->jt->jth_thm_id = $thm_id;
				$this->jt->insert();
			}

			foreach($jou_key as $keyword => $key){

				$this->jk->jk_name = $key;
				$this->jk->jk_jou_id = $this->prep->last_insert_id;

				$this->jk->insert();
			}
	redirect($this->config->item("sms_folder").'student_backtopic/index');

	}//function insert


	//this function must be in function helper
	function readFiles($pathFolder, $fileTmp) {
		$path = '/var/www/uploads/scisite/graduate/'.$pathFolder.'/'.$fileTmp;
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
	} //CREATE BY TONPOR 11052014 for get files from under application
		//redirect($this->config->item("sms_folder").'student_topic/index');
}//end class Ses_controller

?>
