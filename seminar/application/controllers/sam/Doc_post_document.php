<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
require_once('Sms_controller.php');

class Doc_post_document extends Sms_controller
{
	public function __construct()
	{
		parent::__construct();
		$this->load->model($this->config->item("sms_folder") . "m_sms_person", "person");
		$this->load->model($this->config->item('sms_folder') . 'm_doc_post', 'post');
	}

	public function index()
	{
		//echo "Welcom SE-Seminar system";

		//$data['post'] = $this->post->get_paper();
		$this->output($this->config->item("sms_folder") . "info_doc/v_info_doc_post_document");
	}

	public function add()
	{
		$URL = "https://10.10.10.10/segroup/index.php/sms/doc_post_document";

		$pos_presentation = $this->input->post('pos_presentation');

		$this->input->post('');
		$this->input->post('');
		$this->input->post('');


		$this->load->model($this->config->item('sms_folder') . 'da_doc_post', 'insert_data');
		//$this->output($this->config->item("sms_folder")."da_status",'insert_data');
		$this->insert_data->ppt_name = $pos_presentation; // file Name
		$this->insert_data->ppt_ps_id = $ // student id
		$this->insert_data->ppt_type = // file Type

			$this->insert_data->Insert();
		header('Location: ' . $URL);
		//$this->output($this->config->item("sms_folder")."info_base/v_info_base_status",$data);
	}

	public function upload_save()
	{

		$this->load->model($this->config->item('sms_folder') . 'm_sms_pre_doc', 'up');
		$ps_person_id = $this->session->userdata("UsID");
		$qu_pptx_name = $this->up->get_pptx_name($ps_person_id);
		$qu_pptx_name = $qu_pptx_name->result();
		foreach ($qu_pptx_name as $key => $value) {
			if (isset($value->ppt_name)) {
				$qu_pptx_name = $this->up->change_current_pptx_status_to_N($ps_person_id);
				break;
			}
		}

		//add();
		// file upload input name
		//echo $pos_presentation = $this->input->post('pos_presentation');



		//======================= insert upload  =====================//
		$valid_file = true;

		// echo $_FILES['pos_presentation']['name'];
		// echo $_FILES['pos_summary']['name'];
		// echo $_FILES['pos_paper']['name'];
		// die;


		if ($_FILES['pos_presentation']['name']) {
			//if no errors...
			if (!$_FILES['pos_presentation']['error']) {

				//now is the time to modify the future file name and validate the file
				$new_presentation = strtolower($_FILES['pos_presentation']['tmp_name']); //rename file


				//กำหนดขนาดของไปที่อัปโหลดเข้ามา
				if (
					$_FILES['pos_presentation']['size']
					> ($this->config->item('max_file_size_pptx'))
				) //can't be larger than 1 MB
				//แจ้งเตือน
				{
					$valid_file = false;
					$message = 'ขออภัย!  ไฟล์ของคุณมีขนาดใหญ่เกินไป';
					echo $message;
					//redirect($this->config->item("sms_folder").'doc_post_document');
				}

				// security fix F5: the saved extension used to come straight from the
				// client-supplied Content-Type header (spoofable, no allow-list at all -
				// verified live that this let the server write an arbitrary .php file).
				// Instead, require a .pptx/.ppt filename AND check the real file's magic
				// bytes so a renamed/mislabeled file can't pass as a slide deck.
				$ext_presentation = strtolower(pathinfo($_FILES['pos_presentation']['name'], PATHINFO_EXTENSION));
				$sig = @file_get_contents($_FILES['pos_presentation']['tmp_name'], false, null, 0, 8);
				$is_pptx_sig = substr($sig, 0, 4) === "PK\x03\x04"; // .pptx is a zip/OOXML container
				$is_ppt_sig  = substr($sig, 0, 8) === "\xD0\xCF\x11\xE0\xA1\xB1\x1A\xE1"; // legacy .ppt (OLE2)
				$valid_ext   = ($ext_presentation === 'pptx' && $is_pptx_sig) || ($ext_presentation === 'ppt' && $is_ppt_sig);
				if ($valid_file && !$valid_ext) {
					$valid_file = false;
					$message = 'ขออภัย! รองรับเฉพาะไฟล์ .pptx หรือ .ppt ที่เป็นเอกสารจริงเท่านั้น';
					echo $message;
				}

				//if the file has passed the test
				if ($valid_file) {

					//ตัดชื่อไฟล์
					$_FILES['pos_presentation']['name'];
					$cut_presentation = explode(".", $_FILES['pos_presentation']['name']); //เก็บใส่อาเรย์ [0][1]

					$date = date("Y") . date("m") . date("d"); //สร้างวันที่เก็บไว้ใน $date 1

					// นามสกุลไฟล์ (ตรวจสอบแล้วด้านบนว่าเป็น pptx/ppt จริง - ไม่ใช้ client Content-Type อีกต่อไป)
					$type2_presentation = array(1 => $ext_presentation);
					//echo $type2_presentation[1]; die;

					$numpp = 0;

					$ps_id = $this->session->userdata("UsID");


					$this->load->model($this->config->item('sms_folder') . 'da_doc_post', 'insert_data');
					$ppt_ps_id = $this->person->get_student_by_id($ps_id)->row_array();
					$this->insert_data->ppt_ps_id = $ppt_ps_id["ps_id"]; // student id
					$data = $this->post->get_numpp($ppt_ps_id["ps_id"]); // file number
					//echo $this->post->db_SMS->last_query();

					foreach ($data->result() as $row) {
						$numpp = $row->mos;
					}

					if ($type2_presentation[1] == "vnd") {
						$type2_presentation[1] = "pptx";
					}
					$presentation = $cut_presentation[0] . "-" . $ppt_ps_id["ps_id"] . "(" . $numpp . ")" . "." . $type2_presentation[1];
					//echo $type2_presentation[1]; die;
					$file_upload_presentation = $this->config->item('upload_presentation') . $presentation;


					//$file_upload_summary = $this->config->item('upload_summary').$summary;
					//$file_upload_paper = $this->config->item('upload_paper').$paper;
					copy($_FILES['pos_presentation']['tmp_name'], $file_upload_presentation);
					//copy($_FILES['pos_summary']['tmp_name'],$file_upload_summary);
					//copy($_FILES['pos_paper']['tmp_name'],$file_upload_paper);


					$message = 'อัปโหลดไฟล์เสร็จสิ้น  ';
					echo $message;

					//insert into upload table

					//$sun = $_FILES['pos_presentation']['name'];
					//$sun2 = substr($sun,5);
					//echo $sun2;

					$this->insert_data->ppt_name = $cut_presentation[0] . "-" . $ppt_ps_id["ps_id"] . "(" . $numpp . ")";
					if ($type2_presentation[1] == "vnd") {
						$type2_presentation[1] = "pptx";
					}
					$this->insert_data->ppt_type = $type2_presentation[1];
					$this->insert_data->Insert();


					redirect($this->config->item("sms_folder") . 'student_index3');
				} //valid_file
			} else {
				//set that to be the returned message
				$message = 'ขออภัย!  ไฟล์ที่คุณเลือกไม่สามารถอัปโหลดได้ :     ' . $_FILES['pos_presentation']['error'];
				echo $message;
				redirect($this->config->item("sms_folder") . 'doc_post_document');
			}
		} else {
			$valid_file = true;
			pre('This error will appear if(your upload file is > 15 MB). please wait until root of this server fix it.');
			pre('ไฟล์ของท่านมีขนาดมากกว่า 15 MB กรุณารอจนกว่า root ของ server นี้แก้ไขข้อผิดหลาดนี้');
			pre('If you want to upload your pptx file now, please contact us.');
			pre('หากท่านต้องการอัพโหลดไฟล์ pptx ของท่าน ณ ตอนนี้ กรุณาติดต่อสมาชิกทีมพัฒนาระบบนี้ที่ท่านรู้จัก');
			//$message = 'กรุณาเลือกเอกสารให้ครบ';
			//echo $message;
			// redirect($this->config->item("sms_folder").'doc_post_document');
		}
	}

	function upload_savefile()
	{
		$config['upload_path'] = '/var/www/uploads/sem/seminar/paper';
		$config['allowed_types'] = 'pdf';
		$config['max_size']     = '10000';
		phpinfo();
		$this->load->library('upload', $config);

		if (!$this->upload->do_upload('pos_presentation')) {
			$error = array('error' => $this->upload->display_errors());
			print_r($error);
			//$this->load->view('upload_form', $error);
		} else {
			$data = array('upload_data' => $this->upload->data());
			print_r($data);
			//$this->load->view('upload_success', $data);
		}
	}

	//this function must be in function helper
	function readFiles($pathFolder, $fileTmp)
	{
		$path = '/var/www/uploads/scisite/graduate/' . $pathFolder . '/' . $fileTmp;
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
		/* 		if ((($set == "xls") || ($set == "xlm")) || ($set == "xld")) {
			$typeset = "application/vnd.ms-excel";
		}
		if (($set == "ppt") || ($set == "pps")) {
			$typeset = "application/vnd.ms-powerpoint";
		}
		if ($set == "pptx") {
			$typeset = "application/vnd.openxmlformats-officedocument.presentationml.presentation";
		} */
		if ($set == "rtf") {
			$typeset = "application/rtf";
		}
		if ($set == "txt") {
			$typeset = "text/plain";
		}
		if ($set == "zip") {
			$typeset = "application/zip";
		}
		$hr = 'Content-type:' . ' /' . $typeset;
		header($hr);
		ob_clean();
		flush();
		readfile($path);
	} //CREATE BY TONPOR 11052014 for get files from under application


	//} //End public function upload_save()
}//end class Ses_controller
