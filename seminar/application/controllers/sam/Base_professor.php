<?php
/*
* Base_professor
* Base data of professor
* @author	Wanichaya
* @Create Date 2562-01-16
*/
?>

<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
require_once('Sms_controller.php');

class Base_professor extends Sms_controller
{
	function __construct(){
        parent::__construct();
			$this->load->model($this->config->item("sms_folder")."M_sms_professor","pf");
			$this->load->model($this->config->item('sms_folder')."m_sms_preview","pv");
			$this->load->model($this->config->item("sms_folder")."m_sms_journal","prep");
			$this->load->model($this->config->item("sms_folder")."m_sms_proceed","prepq");
    }

	public function index(){
		$this->load->model("sam/M_sms_group","group");
		$this->load->model("sam/M_sms_adviser","adviser");
		$session_group = ($this->input->post('gp_id')) ? $this->input->post('gp_id') : $this->session->userdata("GpID");

		if($session_group == $this->config->item("act_advisor")){
			$session_usId = ($this->input->post('gp_master')) ? $this->input->post('gp_master') : $this->session->userdata("UsID");
			$qu_master = $this->group->search_master($session_usId)->row_array();

			if ($session_usId == $qu_master["gp_master"]){
				$this->adviser->get_all($session_usId);

				$data["rs_sa"] = $this->pf->get_tap_them($session_usId);
				$data["topic"] = $this->pf->get_topic($session_usId);

				foreach($data["topic"]->result() as $key => $row_topic){
					$data["topic_jou_pro"][$key] = $this->pf->get_topic_jou_pro($session_usId,$row_topic->thm_id);
				}
				$data["person_id"] = $session_usId;
				foreach ($data["rs_sa"]->result() as $key => $value) {
					$data["rs_sa3"][$key] = $this->pf->get_gp_person($value->gp_id,$value->thm_id);
				}
				$this->output($this->config->item("sms_folder")."info_base/v_show_base_professor",$data);
			}else {
				echo "คุณไม่ใช่ที่ปรึกษา ไม่สามารถเข้าได้";
				}
		}else {
			echo "<script>alert(\"ไม่สามารถเข้าถึงได้\")</script>";
			redirect($this->config->item("sms_folder").'session_index');
		}
		//$this->output($this->config->item("sms_folder")."info_base/v_info_base_professor2",$data);
	}
	// get name accept
	function nameaccept_show(){
			$data['rs_name'] = $this->pf->get_name();
			$data['rs_npaper'] = $this->pf->get_numpaper();
			$this->output($this->config->item("sms_folder")."info_base/v_sum",$data);
	}
	// download to powerpoint
	public function download_ppt($id){
		#download ppt file
		chdir('/var/www/');
		$path = realpath('uploads/sem/seminar/presentation');
		$path = $this->config->item('upload_paper'); #10/11/60 new path
		$data['pre'] = $this->pv->getDownloadPPT($id);
		foreach ($data['pre']->result() as $row) {
			$type = $row->ppt_type;
			$filename = $row->ppt_name.'.'.$type;
			$download_file = $path.'/'.$filename;
			//echo $download_file;  die;
			// Getting file extension.
			$extension = explode('.',$filename);
			$extension = $extension[count($extension)-1];
			// For Gecko browsers
			header('Content-Transfer-Encoding: binary');
			header('Last-Modified: ' . gmdate('D, d M Y H:i:s', filemtime($path)) . ' GMT');
			// Supports for download resume
			header('Accept-Ranges: bytes');
			// Calculate File size
			header('Content-Length: ' . filesize($download_file));
			header('Content-Encoding: none');
			// Change the mime type if the file is not PDF
			header('Content-Type: application/'.$extension);
			// Make the browser display the Save As dialog
			header('Content-Disposition: attachment; filename=' . $filename);
			readfile($download_file);
			exit;
			//echo $row->ps_id.' '.$row->jou_title.' '.$filename;
		}
	}//end fns

	// get approve
	public function approve_show($gp_master,$id){
		$data['gp_master_id'] = $session_usId = ($gp_master) ? $gp_master : $this->session->userdata("UsID");

		$data['ps'] = $this->pf->get_ps($id);
		$pro = $data['ch_pro'] = $this->pf->get_ch_pro($id);
		$data["topic"] = $this->pf->get_topic($session_usId);
		$data["topic_jou"] = $this->pf->get_topic_jou($session_usId);
		$data["topic_pro"] = $this->pf->get_topic_pro($session_usId);
		foreach($pro->result() as $key=>$value_pro){
			$data['ch_pro_aut'][$key] = $this->pf->get_ch_pro_author($value_pro->pro_id);
			$data['ch_pro_key'][$key] = $this->pf->get_ch_pro_key($value_pro->pro_id);
		}
		$data['ch_jou'] = $this->pf->get_ch_jou($id);
		$path = $this->config->item('upload_paper');
		//echo $path;
		$this->output($this->config->item("sms_folder")."info_base/v_approve_base_professor",$data);
	}

	// security fix F2: these two actions wrote to sms_journal/sms_proceeding with no
	// login check at all, and no check that the logged-in advisor actually owns
	// $id_person's group - anyone could approve/reject any student's topic.
	private function isAdvisorOfPerson($id_person){
		$this->load->model("sam/M_sms_group","group");
		$session_usId = $this->session->userdata("UsID");
		$qu_master = $this->group->search_master($session_usId)->row_array();
		if (empty($qu_master['gp_id'])) return false;
		$ps = $this->pf->get_ps($id_person)->row_array();
		return !empty($ps['gp_id']) && $ps['gp_id'] == $qu_master['gp_id'];
	}

	// get approve topic
	public function approvetopic_show($id_person,$id_topic,$type_topic,$gp_master_id){
		if (!$this->checkUser() || !$this->isAdvisorOfPerson($id_person)) {
			show_error('ไม่มีสิทธิ์อนุมัติหัวข้อของนิสิตคนนี้', 403);
		}

		if($type_topic == 'J'){
			$this->prep->approve_jou($id_person,$id_topic);
			// echo "J";
		}
		else if($type_topic == 'P') {
			$this->prepq->approve_pro($id_person,$id_topic);
			// echo "P";
		}
		$data_array = array('gp_master' => $gp_master_id,'gp_id' =>10006);
		$this->redirectPost('base_professor',$data_array);
		// redirect($this->config->item("sms_folder").'/base_professor');
	}

	// ยกเลิกการเรียกบทความขึ้นมาแสดง
	public function deactive_show($id_person,$id_topic,$type_topic,$gp_master_id){
		if (!$this->checkUser() || !$this->isAdvisorOfPerson($id_person)) {
			show_error('ไม่มีสิทธิ์ยกเลิกหัวข้อของนิสิตคนนี้', 403);
		}

		if($type_topic == 'J'){
			$this->prep->not_approve_jou($id_person,$id_topic);
			// echo "J";
		}
		else if($type_topic == 'P') {
			$this->prepq->not_approve_pro($id_person,$id_topic);
			// echo "P";
		}
		$data_array = array('gp_master' => $gp_master_id,'gp_id' =>10006);
		$this->redirectPost('base_professor',$data_array); 
		// redirect($this->config->item("sms_folder").'/base_professor');
	}

}//end class Ses_controller

?>
