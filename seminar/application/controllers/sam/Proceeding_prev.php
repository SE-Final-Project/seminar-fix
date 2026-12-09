<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
require_once('Sms_controller.php');

class Proceeding_prev extends Sms_controller
{
	public function __construct(){
        parent::__construct();
		$this->load->model($this->config->item('sms_folder').'m_sms_pro_doc', 'up');
		$this->load->model($this->config->item("sms_folder")."m_sms_theme", "ss");
		$this->load->model($this->config->item("sms_folder")."m_sms_proceed","prep");
		$this->load->model($this->config->item("sms_folder")."m_sms_person","person");
		$this->load->model($this->config->item("sms_folder")."m_sms_pro_doc","doc");
		$this->load->model($this->config->item("sms_folder")."m_sms_pro_author","aut");
		$this->load->model($this->config->item("sms_folder")."m_sms_pro_theme","jt");
		$this->load->model($this->config->item("sms_folder")."m_sms_pro_key","jk");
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
			if(($qu_person["ps_id"] == $value->pro_ps_id) && ($qu_person["ps_id"] == $value->ps_id))
			{
				if($value->pro_status == 'Y'){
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



		$pro_title = $this->input->post('pro_title'); // ชื่อเรื่อง
		$pro_name = $this->input->post('pro_name'); // ชื่อเรื่อง
		$pro_index = $this->input->post('pro_index'); //index
		$pro_fre = $this->input->post('pro_fre'); //index
		$pro_end = $this->input->post('pro_end'); //index
		$pro_pag1 = $this->input->post('pro_pag1'); //index
		$pro_pag2 = $this->input->post('pro_pag2'); //index
		$pro_start = $this->input->post('pro_start'); //index
		$pro_intro = $this->input->post('pro_intro'); // บทนำ
		$pro_fauthor = $this->input->post('pro_fauthor'); //ชื่อ
		$pro_mauthor = $this->input->post('pro_mauthor'); //กลาง
		$pro_lauthor = $this->input->post('pro_lauthor'); //ท้าย
		$pro_vol = $this->input->post('pro_vol'); // ฉบับที
		$pro_source = $this->input->post('pro_source'); // ทีมา
		$pro_theme = $this->input->post('pro_theme'); // ธีม
		$pro_key = $this->input->post('pro_key'); // ธีม


		foreach ($data["rs_prep1"]->result() as $key => $value) { //find old index for check
			if($pro_index == $value->pro_index)
			{
				echo "<script>swal({title: ".json_encode("INDEX : ".$value->pro_index." ถูกใช้งานเเล้ว", JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_UNESCAPED_UNICODE)."  ,
														type : \"error\" ,
														confirmButtonText: \"ย้อนกลับ\",
														closeOnConfirm: false
														},
															function(){window.location = \"https://10.51.4.17/TSP58/se/index.php/sam/Student_backtopic\";});</script>";
															die; //stop insert
			}
		}


			$var_ps_id = $this->input->post('id_txt2');
			$this->prep->pro_id = "";
			$this->prep->pro_index = $pro_index; //index
			$this->prep->pro_title = $pro_title; // ชื่อเรื่อง
			$this->prep->pro_intro = $pro_intro; // บทนำ
			$this->prep->pro_vol = $pro_vol; //ฉบับที
			$this->prep->pro_end = $pro_end; //ฉบับที
			$this->prep->pro_start = $pro_start; //ฉบับที
			$this->prep->pro_fre = $pro_fre; //ฉบับที
			$this->prep->pro_name = $pro_name; //ฉบับที
			$this->prep->pro_pag1 = $pro_pag1; //ฉบับที
			$this->prep->pro_pag2 = $pro_pag2; //ฉบับที
			$this->prep->pro_status = "Y"; //  สถานะ
			$this->prep->pro_fw_id = '3';
			$this->prep->pro_datetime = date("Y-m-d H:i:s"); //  วันเวลา
			$this->prep->pro_ps_id = $var_ps_id; // คน
			$this->prep->pro_source = $pro_source; //  ทีมา
			/* Start update flow and  status */
			$this->person->ps_id = $var_ps_id; #Person ID
			$this->person->ps_fw_id = '3'; #Flow
			$this->person->ps_st_id = '3'; #Status
			$this->person->updateflow(); /*Function Update(flow and status)*/
			/*-----End update flow-----*/

			$this->prep->insert(); /*Function Insert(Prepaper)*/
			$pro_id = $this->prep->last_insert_id;


			 //ข้อมูลผู้แต่ง pap_id = 1
			foreach($pro_fauthor as $author => $key){

				$this->aut->pau_fname = $key;
				$this->aut->pau_pro_id = $this->prep->last_insert_id;
				$this->aut->pau_mname = $pro_mauthor[$author];
				$this->aut->pau_lname = $pro_lauthor[$author];

				$this->aut->add_author();
			}

			$temp = explode(",",$pro_theme);

			foreach($temp as $key => $value){
				$this->ss->thm_title = $value;
				$thm_id = $this->ss->str_search()->row()->thm_id;
				$this->jt->pth_pro_id = $pro_id;
				$this->jt->pth_thm_id = $thm_id;
				$this->jt->insert();
			}

			foreach($pro_key as $keyword => $key){

				$this->jk->pk_name = $key;
				$this->jk->pk_pro_id = $this->prep->last_insert_id;

				$this->jk->insert();
			}
			redirect($this->config->item("sms_folder").'student_backtopic/index');

	}//end insert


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

}//end class Ses_controller

?>
