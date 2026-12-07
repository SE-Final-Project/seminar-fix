<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
require_once(dirname(__FILE__)."/../UMS/UMS_Controller.php");
class Sms_controller extends UMS_Controller
{
	public $data;
	public function __construct(){
        parent::__construct();


		//************** Folder upload paper ******************//
		//เอกสารสัมมนา
		$this->config->set_item("upload_paper", $this->config->item("uploads_dir")."sam/paper/");
		//เอกสารสรุปสัมมนา
		$this->config->set_item("upload_summary", $this->config->item("uploads_dir")."sam/summary/");
		//เอกสารนำเสนอสัมมนา
		$this->config->set_item("upload_presentation", $this->config->item("uploads_dir")."sam/presentation/");
		//ขนาดไฟล์สูงสุด
		$this->config->set_item("max_file_size_pptx", 52428800);
		$this->config->set_item("max_file_size_pdf", 15728640);
		$this->config->set_item("max_file_size_pptx_mb", 50);
		$this->config->set_item("max_file_size_pdf_mb", 15);
		//หลายเลข id ของแบบฟอร์ม
		$this->config->set_item("evaluate_pre_in_group_fm_id", 6);
		$this->config->set_item("evaluate_pre_fm_id", 7);
		$this->config->set_item("evaluate_mc_fm_id", 5);
    }

	public function index(){
		//echo "Welcom SE-Seminar system";
		$this->load->model('sms/m_person_set');
		$data['tmp'] = $this->m_person_set->getUser();
		$tmp = $data['tmp']->row_array();

		$this->session->set_userdata('ps_id', $tmp['ps_id']);

		$this->session->set_userdata('ps_person_id', $tmp['ps_person_id']);
		//var_dump($_SESSION['ps_id']);
		$this->output($this->config->item("sms_folder")."index/v_seminar_index");
		//$this->output($this->config->item("sms_folder")."example/frm_dynamic");
	}

	function redirectPost($uri,$value="") {

		// Create Form
		$attributes = array('id' => 'redirectPost','name' => 'redirectPost');
		echo form_open($this->config->item('sms_folder').$uri, $attributes);

		// Create Input By Value
		if(is_array($value)){
			foreach($value as $key=>$val){
				echo '<input type="hidden" name="'.$key.'" value="'.$val.'"/>';
			}
		}

		// Close Form
		echo form_close();

		// Submit Form
		echo '<script>document.getElementById("redirectPost").submit();</script>';
	}
}//end class Ses_controller

?>
