<!--
 * Jounal
 * select journal insert journal
 * @input type doc and data doc
 * @output insert journal topic
 * @author Thud
 * @Edit Date 2560-10-18
-->
<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
require_once('Sms_controller.php');



class Journal extends Sms_controller
{
	public function __construct(){
        parent::__construct();
		$this->load->model($this->config->item('sms_folder').'m_sms_pre_doc','up');
		$this->load->model($this->config->item("sms_folder")."m_sms_theme", "ss");
		$this->load->model($this->config->item("sms_folder")."m_sms_journal","prep");
		$this->load->model($this->config->item("sms_folder")."m_sms_person","person");
		$this->load->model($this->config->item("sms_folder")."m_sms_pre_doc","doc");
		$this->load->model($this->config->item("sms_folder")."m_sms_author","aut");
		$this->load->model($this->config->item("sms_folder")."m_sms_journal_theme","jt");
		$this->load->model($this->config->item("sms_folder")."m_sms_journal_key","jk");

		$this->load->model($this->config->item("sms_folder")."m_sms_proceed","prepPro");
    }
		/*
		 * index
		 * @input -
		 * @output get all source from journal topic
		 * @author Thud
		 * @Edit Date 2560-10-18
		*/
	public function index(){
		$data["rs_prep"] = $this->prep->get_all();
		$data["rs_prep1"] = $this->prep->get_check();
		$data["rs_thm"] = $this->ss->get_all();
		$data["rs_doc"] = $this->doc->get_all();
		$ps_person_id = $this->session->userdata("UsID");
		$qu_person = $this->person->get_student_by_id($ps_person_id)->row_array();
		$check_p = 0;
		foreach($data["rs_prep1"]->result() as $key => $value){

			if(($qu_person["ps_id"] == $value->jou_ps_id) && ($qu_person["ps_id"] == $value->ps_id))
			{
				if($value->jou_status == 'Y'){
					$check_p = 1;

				}#check journal topic
				else{
					$check_p = 2;

				}#end check journal topic
			}
		}

		if($check_p == 1){
			$this->output($this->config->item("sms_folder")."info_doc/v_info_doc_post_document");
		}#check output after check jounal
		else{
			$this->output($this->config->item("sms_folder")."info_topic/v_info_topic",$data);
		}#END check output after check jounal

	}
	/*
	 * insert
	 * @input form journal topic
	 * @output insert journal source
	 * @author Thud
	 * @Edit Date 2560-10-18
	*/
	public function insert(){
		echo "<html>";
		echo "<script src=\"https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert-dev.js\" integrity=\"sha256-Y6AEuvugryve80FgzPE3e2EONgfiYPcaSaqF+vIFGIA=\" crossorigin=\"anonymous\"></script>";
		echo "<script src=\"https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert-dev.min.js\" integrity=\"sha256-bj7obzYRPgRXpDgb+/NGwPo+72nMRkSkcQRdR3ZjGCM=\" crossorigin=\"anonymous\"></script>";
		echo "<link rel=\"stylesheet\" href=\"https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.css\" integrity=\"sha256-k66BSDvi6XBdtM2RH6QQvCz2wk81XcWsiZ3kn6uFTmM=\" crossorigin=\"anonymous\" />";
		echo "<link rel=\"stylesheet\" href=\"https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.min.css\" integrity=\"sha256-iXUYfkbVl5itd4bAkFH5mjMEN5ld9t3OHvXX3IU8UxU=\" crossorigin=\"anonymous\" />";
		echo "<script src=\"https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.min.js\" integrity=\"sha256-egVvxkq6UBCQyKzRBrDHu8miZ5FOaVrjSqQqauKglKc=\" crossorigin=\"anonymous\"></script>";
		echo "</html>";



		$data["rs_prep1"] = $this->prep->get_check();
		$data["rs_prep2"] = $this->prepPro->get_check();
		$jou_check = "";
		$this->check = 1;
		$data["check"] = $this->check;

		$jou_title = $this->input->post('jou_title'); // ชื่อเรื่อง
		$jou_index = $this->input->post('jou_index'); //index
		$jou_intro = $this->input->post('jou_intro'); // บทนำ
		$jou_year = $this->input->post('jou_year'); // ปีที่แต่ง
		$jou_month = $this->input->post('jou_month'); // เดือน
		$jou_fauthor = $this->input->post('jou_fauthor'); //ชื่อ
		$jou_mauthor = $this->input->post('jou_mauthor'); //กลาง
		$jou_lauthor = $this->input->post('jou_lauthor'); //ท้าย
		$jou_vol = $this->input->post('jou_vol'); // ฉบับที
		$jou_source = $this->input->post('jou_source'); // ทีมา
		$jou_theme = $this->input->post('jou_theme'); // ธีม
		$jou_key = $this->input->post('jou_key'); // ธีม
		$doc = $this->input->post('doc');


		//เอกสารสรุปสัมมนา
		#echo $this->config->item("uploads_dir")."sam/paper/";

		$check_index = 0;
		$location = "";

		foreach ($data["rs_prep2"]->result() as $key => $value) {
			if ($value->pro_index == $jou_index) {
				$check_index = 2;
				$location = "proceeding";
			}#check inserted proceeding
		}

		foreach ($data["rs_prep1"]->result() as $key => $value) {
			if($value->jou_index == $jou_index)
			{
				$check_index = 1;
				$location = "journal";
			}#check inserted journal


		}
		if($check_index == 1 || $check_index == 2)
		{
			$site = $this->config->item("sms_folder").'student_topic';
			$site = base_url()."index.php/".$this->config->item('sms_folder')."student_topic";
			echo "<script>swal({title: ".json_encode("INDEX : ".$jou_index." ถูกใช้งานเเล้วใน ".$location, JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_UNESCAPED_UNICODE)." ,
													type : \"error\" ,
													confirmButtonText: \"ย้อนกลับ\",
													closeOnConfirm: false
													},
														function(){window.location = \"".$site."\";});</script>";
														die; //cancel insert

		}#condition output after check inserted


		$ps_person_id = $this->session->userdata("UsID");

		$qu_person = $this->person->get_student_by_id($ps_person_id)->row_array();
		$seq = 1;

		if($qu_person["ps_id"]>1){
			$seq++;
		}#check insert
		if(!empty($qu_person["ps_id"])){

			// double-submit fix: the save button triggers a plain (non-AJAX) form
			// post with no disable-on-click guard, so clicking twice (or a slow
			// network retry) sends two near-identical POSTs and used to insert two
			// rows. If the same person just submitted the same title, treat this
			// as a repeat of that same click and skip the insert instead of
			// creating a duplicate.
			if ($this->prep->has_recent_duplicate($qu_person["ps_id"], $jou_title)) {
				$jou_id = $this->prep->get_article_id($qu_person["ps_id"])->row()->jou_id;
			} else {

			$this->prep->jou_id = "";
			$this->prep->jou_index = $jou_index; //index
			$this->prep->jou_title = $jou_title; // ชื่อเรื่อง
			$this->prep->jou_intro = $jou_intro; // บทนำ
			$this->prep->jou_month = $jou_month; //เดือนที่แต่ง
			$this->prep->jou_year = $jou_year; //  ปีที่แต่ง
			$this->prep->jou_vol = $jou_vol; //ฉบับที
			$this->prep->jou_status = "W"; //สถานะอนุมัติ
			$this->prep->jou_active_status = 'N';//สถานะถูกเลือกเพื่อพิจารณา //12/11/60
			$this->prep->jou_fw_id = '1';
			$this->prep->jou_datetime = date("Y-m-d H:i:s"); //  วันเวลา
			$this->prep->jou_ps_id = $qu_person["ps_id"]; // คน
			$this->prep->jou_source = $jou_source; //  ทีมา

			/* Start update flow and  status */
			$this->person->ps_id = $qu_person["ps_id"]; #Person ID
			$this->person->ps_fw_id = '1'; #Flow
			$this->person->ps_st_id = '1'; #Status
			$this->person->updateflow(); /*Function Update(flow and status)*/
			/*-----End update flow-----*/

			$this->prep->insert(); /*Function Insert(Prepaper)*/
			$jou_id = $this->prep->last_insert_id;




			 //ข้อมูลผู้แต่ง pap_id = 1
			foreach($jou_fauthor as $author => $key){

				$this->aut->aut_fname = $key;
				$this->aut->aut_jou_id = $jou_id;
				$this->aut->aut_mname = $jou_mauthor[$author];
				$this->aut->aut_lname = $jou_lauthor[$author];

				$this->aut->add_author();
			}


				$this->person->ps_thm_id = $jou_theme;
				$this->person->ps_id = $qu_person["ps_id"];
				$this->person->update();


			foreach($jou_key as $keyword => $key){


				$this->jk->jk_name = $key;
				$this->jk->jk_jou_id = $jou_id;

				$this->jk->insert();

			}

			}//end has_recent_duplicate guard

		}//end check ps_id

		$valid_file=true;


		echo $_FILES['pos_paper']['size'];


		if($_FILES['pos_paper']['name'])
		{
			//if no errors...


			if(!$_FILES['pos_paper']['error'])
			{

				$new_paper = strtolower($_FILES['pos_paper']['tmp_name']); //rename file

				//กำหนดขนาดของไปที่อัปโหลดเข้ามา
				if(

					$_FILES['pos_paper']['size']
					> ($this->config->item('max_file_size_pdf'))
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
				//if the file has passed the test
				if($valid_file)
				{


					$numdc = 0;

					$data = $this->up->get_numdc($qu_person["ps_id"]);

					foreach($data->result() as $row){
						$numdc = $row->mos;

					}
					echo "<br>";
					//ตัดชื่อไฟล์
					//$_FILES['pos_paper']['name'];     // edit asec
					$cut_paper=explode(".",$_FILES['pos_paper']['name']); //เก็บใส่อาเรย์ [0][1]

					$date=date("Y").date("m").date("d"); //สร้างวันที่เก็บไว้ใน $date 1

					//ตัดนามสกุลไฟล์

					// extension comes from the validated filename+magic bytes above, not the client Content-Type

					$type2_paper = array(1 => $paper_ext);

					$paper = $cut_paper[0]."-".$qu_person["ps_id"]."(".$numdc.")".".".$type2_paper[1];

					 $file_upload_paper = $this->config->item('upload_paper').$paper; #point at where to savefile



					 copy($_FILES['pos_paper']['tmp_name'],$file_upload_paper);	#


					$message = 'อัปโหลดไฟล์เสร็จสิ้น';
					echo $message;

					//insert into upload table


					$this->up->doc_id	= "";
					$this->up->doc_jou_id	= $jou_id;
					$this->up->doc_name 	= $cut_paper[0]."-".$qu_person["ps_id"]."(".$numdc.")";
					$this->up->doc_type 	= $type2_paper[1];
					$this->up->doc_date 	= date("Y-m-d");



					//echo $typefile[1];
					//$this->up->up_path 		= $this->config->item('upload_presentation');
					//$this->up->up_editor 	= $this->session->userdata('UsID');

					$ls = $this->up->insert();



					redirect($this->config->item("sms_folder").'student_topic/index');

				} //valid_file
			}else{
				//set that to be the returned message
				$message = 'ขออภัย!  ไฟล์ที่คุณเลือกไม่สามารถอัปโหลดได้ :     '.$_FILES['pos_paper']['error'];
				echo $message;
				//redirect($this->config->item("sms_folder").'doc_post_document');
			}
		}
		else{
			$valid_file=true;
			//$message = 'กรุณาเลือกเอกสารให้ครบ';
			//echo $message;
			//redirect($this->config->item("sms_folder").'doc_post_document');
		}

		/*
		 * readFile
		 * @input file
		 * @output -
		 * @author Thud
		 * @Edit Date 2560-10-18
		*/
	function readFiles($pathFolder, $fileTmp) {
		$path = '/var/www/uploads/scisite/graduate/'.$pathFolder.'/'.$fileTmp;
		$settype1 = pathinfo($path);
		$set = $settype1['extension'];
		if ($set == "pdf") {
			$typeset = "application/pdf";
		}#check file type
		if ($set == "js") {
			$typeset = "application/x-javascript";
		}#check file type
		if ($set == "json") {
			$typeset = "application/json";
		}#check file type
		if (($set == "doc") || ($set == "docx")) {
			$typeset = "application/msword";
		}#check file type
		if ((($set == "jpg") || ($set == "jpeg")) || ($set == "jpe")) {
			$typeset = "image/jpg";
		}#check file type
		if ((($set == "xls") || ($set == "xlm")) || ($set == "xld")) {
			$typeset = "application/vnd.ms-excel";
		}#check file type
		if (($set == "ppt") || ($set == "pps")) {
			$typeset = "application/vnd.ms-powerpoint";
		}#check file type
		if ($set == "rtf") {
			$typeset = "application/rtf";
		}#check file type
		if ($set == "txt") {
			$typeset = "text/plain";
		}#check file type
		if ($set == "zip") {
			$typeset = "application/zip";
		}#check file type
		$hr = 'Content-type:'.' /'.$typeset;
		header($hr);
		ob_clean();
		flush();
		readfile($path);
	} //CREATE BY TONPOR 11052014 for get files from under application

$site = $this->config->item("sms_folder").'student_topic';
				$site = base_url()."index.php/".$this->config->item('sms_folder')."student_topic";
echo $site;

	echo "<script>swal({title: \"บันทึกสำเร็จ\"  ,
											type : \"success\" ,
											confirmButtonText: \"ตกลง\",
											closeOnConfirm: false
											},
											setTimeout(function(){window.location = \"".$site."\";},2000));</script>";
	}//insert

}//end class Ses_controller

?>
