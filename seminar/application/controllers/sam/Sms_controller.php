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

	// Allow-listed extension for an uploaded file: the filename extension AND the file's magic bytes must agree.
	// Never derive the saved extension from the client-sent Content-Type (spoofable). Returns the extension or false.
	protected function uploadExt($file, $allowed){
		$ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
		$magic = array('pdf' => '%PDF', 'docx' => "PK\x03\x04", 'doc' => "\xD0\xCF\x11\xE0");
		if (!in_array($ext, $allowed, true) || !isset($magic[$ext])) {
			return false;
		}
		$sig = (string)@file_get_contents($file['tmp_name'], false, null, 0, 4);
		return strncmp($sig, $magic[$ext], strlen($magic[$ext])) === 0 ? $ext : false;
	}

	// security fix F4: several controllers let a client override whose record to
	// view by posting student_id (meant for staff looking up a student), but never
	// checked that the caller actually had a staff role - any logged-in student
	// could view any other student's topic/status by passing student_id=<anyone>.
	// security fix B1/C3: some controllers only checked login inside output() (when rendering a view), so
	// action endpoints that just modify data and redirect ran for anyone, even without a session.
	// Call from a constructor: not logged in -> back to login; wrong role -> 403. UsAdmin always passes.
	protected function requireRole($roles){
		if (!$this->checkUser()) {
			redirect('gear');
		}
		if (!$this->session->userdata('UsAdmin') && !in_array($this->session->userdata('GpID'), $roles)) {
			show_error('ไม่มีสิทธิ์ใช้งานส่วนนี้', 403);
		}
	}

	protected function resolveStudentId($posted_student_id){
		$own_id = $this->session->userdata('UsID');
		if (empty($posted_student_id) || $posted_student_id == $own_id) {
			return $own_id;
		}
		$allowed_roles = array($this->config->item('act_course'), $this->config->item('act_advisor'));
		if (!in_array($this->session->userdata('GpID'), $allowed_roles) && !$this->session->userdata('UsAdmin')) {
			show_error('ไม่มีสิทธิ์ดูข้อมูลของนิสิตคนอื่น', 403);
		}
		return $posted_student_id;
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
