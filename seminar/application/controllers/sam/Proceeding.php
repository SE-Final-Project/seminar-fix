<!--
 * Proceeding
 * select proceeding insert proceeding
 * @input type doc and data doc
 * @output insert journal topic
 * @author Thud
 * @Edit Date 2560-10-18
-->
<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert-dev.js" integrity="sha256-Y6AEuvugryve80FgzPE3e2EONgfiYPcaSaqF+vIFGIA=" crossorigin="anonymous"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert-dev.min.js" integrity="sha256-bj7obzYRPgRXpDgb+/NGwPo+72nMRkSkcQRdR3ZjGCM=" crossorigin="anonymous"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.css" integrity="sha256-k66BSDvi6XBdtM2RH6QQvCz2wk81XcWsiZ3kn6uFTmM=" crossorigin="anonymous" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.min.css" integrity="sha256-iXUYfkbVl5itd4bAkFH5mjMEN5ld9t3OHvXX3IU8UxU=" crossorigin="anonymous" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.min.js" integrity="sha256-egVvxkq6UBCQyKzRBrDHu8miZ5FOaVrjSqQqauKglKc=" crossorigin="anonymous"></script>

<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
require_once('Sms_controller.php');

class Proceeding extends Sms_controller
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

		$this->load->model($this->config->item("sms_folder")."m_sms_journal","prepJou");
    }
		/*
		 * index
		 * @input -
		 * @output get all source from proceeding topic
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
			//echo "4";
			if(($qu_person["ps_id"] == $value->pro_ps_id) && ($qu_person["ps_id"] == $value->ps_id))
			{
				if($value->pro_status == 'Y'){
					$check_p = 1;
				}#check proceeding topic
				else{
					$check_p = 2;

				}#check proceeding topic
			}
		}
		if($check_p == 1){
			$this->output($this->config->item("sms_folder")."info_doc/v_info_doc_post_document");
		}#check output after check proceeding
		else{
			$this->output($this->config->item("sms_folder")."info_topic/v_info_topic",$data);
		}#END check output after check proceeding
	}
	/*
	 * insert
	 * @input form proceeding topic
	 * @output insert proceeding source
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

		$this->check = 1;
		$data["check"] = $this->check;
		$data["rs_prep1"] = $this->prep->get_check();
		$data["rs_prep2"] = $this->prepJou->get_check();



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
		$pro_month = $this->input->post('pro_month'); //เดือน

		$pro_year = $this->input->post('pro_year'); //ปี
		$pro_vol = $this->input->post('pro_vol'); // ฉบับที
		$pro_source = $this->input->post('pro_source'); // ทีมา
		$pro_theme = $this->input->post('pro_theme'); // ธีม
		$pro_key = $this->input->post('pro_key'); // ธีม

		$check_index = 0;
		$location = "";
		foreach ($data["rs_prep2"]->result() as $key => $value) {
			if ($value->jou_index == $pro_index) {
				$check_index = 2;
				$location = "jounal";
			}#check inserted journal
		}

		foreach ($data["rs_prep1"]->result() as $key => $value) {
			if($value->pro_index == $pro_index)  {
				$check_index = 1;
				$location = "prooceeding";
			}#check inserted proceeding
		}
		if ($check_index == 1 || $check_index == 2) {
			$site = $this->config->item("sms_folder").'student_topic';
				$site = base_url()."index.php/".$this->config->item('sms_folder')."student_topic";
			echo "<script>swal({title: ".json_encode("INDEX : ".$pro_index." ถูกใช้งานเเล้วใน ".$location, JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_UNESCAPED_UNICODE)."  ,
													type : \"error\" ,
													confirmButtonText: \"ย้อนกลับ\",
													closeOnConfirm: false
													},
														function(){window.location = \"".$site."\";});</script>";
														die; //stop insert
		}#condition output after check inserted


		$ps_person_id = $this->session->userdata("UsID");
		//echo $ps_person_id;die;
		//print_r($this->session->all_userdata());die;
		$qu_person = $this->person->get_student_by_id($ps_person_id)->row_array();
		$seq = 1;
		//print_r($this->person->get_student_by_id($ps_person_id)->row_array()); die;
		if($qu_person["ps_id"]>1){
			$seq++;
		}
		if(!empty($qu_person["ps_id"])){

			// double-submit fix: same guard as Journal::insert() - the save button
			// has no disable-on-click protection, so a double-click (or a slow
			// network retry) used to insert the same topic twice.
			$dup_pro_id = $this->prep->get_recent_duplicate_id($qu_person["ps_id"], $pro_title);
			if ($dup_pro_id) {
				$pro_id = $dup_pro_id;
			} else {

			$this->prep->pro_id = "";
			$this->prep->pro_index = $pro_index; //index
			$this->prep->pro_title = $pro_title; // ชื่อเรื่อง
			$this->prep->pro_intro = $pro_intro; // บทนำ
			$this->prep->pro_vol = 0; //ฉบับที
			$this->prep->pro_end = 0; //ฉบับที
			$this->prep->pro_start = 0; //ฉบับที
			$this->prep->pro_fre = 0; //ฉบับที
			$this->prep->pro_name = $pro_name; //ฉบับที
			$this->prep->pro_pag1 = 0; //ฉบับที
			$this->prep->pro_pag2 = 0; //ฉบับที
			$this->prep->pro_month = $pro_month; //ฉบับที
			$this->prep->pro_year = $pro_year; //ฉบับที
			$this->prep->pro_status = "W"; //  สถานะอนุมัติ
			$this->prep->pro_active_status = 'N';//สถานะถูกเลือกเพื่อพิจารณา //12/11/60
			$this->prep->pro_fw_id = '1';
			$this->prep->pro_datetime = date("Y-m-d H:i:s"); //  วันเวลา
			$this->prep->pro_ps_id = $qu_person["ps_id"]; // คน
			$this->prep->pro_source = $pro_source; //  ทีมา
			/* Start update flow and  status */
			$this->person->ps_id = $qu_person["ps_id"]; #Person ID
			$this->person->ps_fw_id = '1'; #Flow
			$this->person->ps_st_id = '1'; #Status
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

			$this->person->ps_thm_id = $pro_theme;
				$this->person->ps_id = $qu_person["ps_id"];
				$this->person->update();

			foreach($pro_key as $keyword => $key){

				$this->jk->pk_name = $key;
				$this->jk->pk_pro_id = $this->prep->last_insert_id;

				$this->jk->insert();
			}

			}//end get_recent_duplicate_id guard

		}//end check ps_id

		$valid_file=true;

		//echo $_FILES['pos_paper1']['name'];
		//die;

		if($_FILES['pos_paper1']['name'])
		{
			//if no errors...

			if(!$_FILES['pos_paper1']['error'])
			{

				$new_paper = strtolower($_FILES['pos_paper1']['tmp_name']); //rename file

				//กำหนดขนาดของไปที่อัปโหลดเข้ามา
				if(
					$_FILES['pos_paper1']['size']
					> ($this->config->item('max_file_size_pdf'))
				   ) //can't be larger than 2 MB
				//แจ้งเตือน
				{
					$valid_file = false;
					$message = 'ขออภัย!  ไฟล์ของคุณมีขนาดใหญ่เกินไป';
					echo $message;
					//redirect($this->config->item("sms_folder").'doc_post_document');
				}
				$paper_ext = $this->uploadExt($_FILES['pos_paper1'], array('pdf', 'docx', 'doc'));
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
					//ตัดชื่อไฟล์
					$_FILES['pos_paper1']['name'];
					$cut_paper=explode(".",$_FILES['pos_paper1']['name']); //เก็บใส่อาเรย์ [0][1]

					$date=date("Y").date("m").date("d"); //สร้างวันที่เก็บไว้ใน $date 1

					//ตัดนามสกุลไฟล์

					// extension comes from the validated filename+magic bytes above, not the client Content-Type

					$type2_paper = array(1 => $paper_ext);

					$paper = $cut_paper[0]."-".$qu_person["ps_id"]."(".$numdc.")".".".$type2_paper[1];

					 $file_upload_paper = $this->config->item('upload_paper').$paper; #point at where to savefile #10/11/60

					 copy($_FILES['pos_paper1']['tmp_name'],$file_upload_paper);

					$message = 'อัปโหลดไฟล์เสร็จสิ้น';
					echo $message;

					//insert into upload table


					$this->up->pdo_id	= "";
					$this->up->pdo_pro_id	= $pro_id;
					$this->up->pdo_name 	= $cut_paper[0]."-".$qu_person["ps_id"]."(".$numdc.")";
					$this->up->pdo_type 	= $type2_paper[1];
					$this->up->pdo_date 	= date("Y-m-d");



					//echo $typefile[1];
					//$this->up->up_path 		= $this->config->item('upload_presentation');
					//$this->up->up_editor 	= $this->session->userdata('UsID');

					$ls = $this->up->insert();



					redirect($this->config->item("sms_folder").'student_topic/index');

				} //valid_file
			}else{
				//set that to be the returned message
				$message = 'ขออภัย!  ไฟล์ที่คุณเลือกไม่สามารถอัปโหลดได้ :     '.$_FILES['pos_paper1']['error'];
				echo $message;

			}//end_valid_file
		}
		else{
			$valid_file=true;

		}

		/*
		 * readFile
		 * @input file
		 * @output -
		 * @author Thud
		 * @Edit Date 2560-10-18
		*/
	//this function must be in function helper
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
	echo "<script>swal({title: \"บันทึกสำเร็จ\"  ,
											type : \"success\" ,
											confirmButtonText: \"ตกลง\",
											closeOnConfirm: false
											},
											setTimeout(function(){window.location = \"".$site."\";},2000));</script>";
    }//insert

}//end class Ses_controller

?>
