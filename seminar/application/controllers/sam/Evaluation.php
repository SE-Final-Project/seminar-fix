<?php
/*
* Evaluation
* Evaluate seminar person
* @author Poobes
* @Create Date 2561-02-09
*/
?>

<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
require_once('Sms_controller.php');

class Evaluation extends Sms_controller {

	public function __construct() {
    parent::__construct();
		$this->load->model($this->config->item("sms_folder")."m_sms_evaluation", "mms");
  }

	public function index() {
		
		$this->output($this->config->item("sms_folder")."info_evaluation/v_info_evaluation");
	}

	public function check_admin_ajax() {
		$session_group = $this->session->userdata("GpID");
		if ($session_group == '10007') {
			echo json_encode(true);
		} else {
			echo json_encode(false);
		}
	}

	public function save_form_ajax() {
		$post_fm_obj = $this->input->post('post_fm_obj');
		foreach ($post_fm_obj as $key => $fm) {
			$current_fm_id = $this->mms->insert_form_main($fm['fm_description'], $fm['fm_detail'], $fm['fm_type']);
			foreach ($fm['fqp'] as $key => $fqp) {
				$current_fqp_id = $this->mms->insert_form_question_primary($fqp['fqp_description'], $fqp['fqp_val_type'], $current_fm_id);
				foreach ($fqp['fqs'] as $key => $fqs) {
					$this->mms->insert_form_question_secondary($fqs['fqs_description'], $current_fqp_id, $current_fm_id);
				}
			}
		}
	}

	public function update_form_table_ajax(){
		$rs_all_actived_from = $this->mms->get_all_actived_from_main();
		echo json_encode($rs_all_actived_from->result());
	}

	public function delete_selected_form_main_ajax(){
		$post_fm_id = $this->input->post('post_fm_id');
		$this->mms->delete_form_main($post_fm_id);
	}

	public function get_current_thai_date_ajax(){
		$date = date('Y/m/d');
		echo json_encode(fullDateTH3($date));
	}

	public function get_current_date_ajax(){
		$date = date('d/m/Y');
		echo json_encode($date);
	}

	public function get_current_gp_id_and_ss_id(){
		$this->load->model("sam/M_sms_group","group");
		$this->load->model($this->config->item("sms_folder")."m_sms_person","msp");
		$session_usId = $this->session->userdata("UsID");
		$qu_master = $this->group->search_master($session_usId)->row_array();
		// $qu_ss_date = $this->mms->get_ss_id_by_current_date('2020-02-11')->row_array();
		// $qu_ss_date = $this->mms->get_ss_id_by_current_date('2018-01-30')->row_array();
		// $qu_ss_date = $this->mms->get_ss_id_by_current_date('2020-02-11')->row_array();
		$qu_ss_date = $this->mms->get_ss_id_by_current_date(date('Y-m-d'))->row_array();
		$current_gp_id_and_ss_id = array('ss_id' => $qu_ss_date['ss_id'], 'gp_id' => $qu_master['gp_id']);
		return $current_gp_id_and_ss_id;
	}

	public function get_current_gp_id(){
		$this->load->model("sam/M_sms_group","group");
		$this->load->model($this->config->item("sms_folder")."m_sms_person","msp");
		$session_usId = $this->session->userdata("UsID");
		$qu_master = $this->group->search_master($session_usId)->row_array();
		$current_gp_id = $qu_master['gp_id'];
		echo json_encode($current_gp_id);
	}

	public function get_pre_in_group_ajax(){
		$current_gp_id_and_ss_id = $this->get_current_gp_id_and_ss_id();
		$rs_ps_in_group = $this->mms->get_pre_in_group($current_gp_id_and_ss_id['ss_id'], $current_gp_id_and_ss_id['gp_id']);
		echo json_encode($rs_ps_in_group->result());
	}

	public function get_pre_ajax(){
		$current_gp_id_and_ss_id = $this->get_current_gp_id_and_ss_id();
		$rs_ps_not_in_group = $this->mms->get_pre_not_in_group($current_gp_id_and_ss_id['ss_id'], $current_gp_id_and_ss_id['gp_id']);
		echo json_encode($rs_ps_not_in_group->result());
	}

	public function get_mc_ajax(){
		$current_gp_id_and_ss_id = $this->get_current_gp_id_and_ss_id();
		$rs_mc = $this->mms->get_mc($current_gp_id_and_ss_id['ss_id'], $current_gp_id_and_ss_id['gp_id']);
		echo json_encode($rs_mc->result());
	}

	// true only when $ps_id is a student in advisor group $gp_id
	private function isStudentInGroup($ps_id, $gp_id){
		$ps = $this->mms->get_current_ps_details($ps_id)->row_array();
		return !empty($ps) && !empty($gp_id) && $ps['gp_id'] == $gp_id;
	}

	// Both save and edit must be advisor-only and only touch students of the caller's own group (F3).
	public function save_ans_ajax(){
		$this->load->model("sam/M_sms_group","group");
		$session_usId = $this->session->userdata("UsID");
		$qu_master = $this->group->search_master($session_usId)->row_array();
		if (!$this->checkUser() || empty($qu_master['gp_id'])) {
			show_error('ต้องเป็นอาจารย์ที่ปรึกษาเท่านั้นจึงประเมินได้', 403);
		}
		$post_sfe_obj = $this->input->post('post_sfe_obj');
		foreach ((array)$post_sfe_obj as $key => $sfe) {
			if (!$this->isStudentInGroup($sfe['sfe_ps_id'], $qu_master['gp_id'])) {
				continue; // นิสิตคนนี้ไม่ได้อยู่ในกลุ่มของอาจารย์ที่ login อยู่
			}
			$sfe['sfe_gp_id'] = $qu_master['gp_id'];
			$current_sfe_id = $this->mms->insert_form_evaluate($sfe['sfe_ps_id'], $sfe['sfe_fm_id'], $sfe['sfe_gp_id']);
			foreach ($sfe['sfa'] as $key => $sfa) {
				$this->mms->insert_form_ans($sfa['sfa_val_int'], $sfa['sfa_val_text'], $current_sfe_id, $sfa['sfa_fqs_id']);
			}
		}
	}

	public function edit_ans_ajax(){
		$this->load->model("sam/M_sms_group","group");
		$session_usId = $this->session->userdata("UsID");
		$qu_master = $this->group->search_master($session_usId)->row_array();
		if (!$this->checkUser() || empty($qu_master['gp_id'])) {
			show_error('ต้องเป็นอาจารย์ที่ปรึกษาเท่านั้นจึงประเมินได้', 403);
		}
		$own = array();
		foreach ((array)$this->input->post('post_sfe_obj') as $sfe) {
			if ($this->isStudentInGroup($sfe['sfe_ps_id'], $qu_master['gp_id'])) {
				$own[] = $sfe;
			}
		}
		if (empty($own)) {
			return;
		}
		$this->mms->delete_old_evaluate($own[0]['sfe_fm_id'], $own[0]['sfe_ps_id'], $qu_master['gp_id']);
		foreach ($own as $sfe) {
			$sfe['sfe_gp_id'] = $qu_master['gp_id'];
			$current_sfe_id = $this->mms->insert_form_evaluate($sfe['sfe_ps_id'], $sfe['sfe_fm_id'], $sfe['sfe_gp_id']);
			foreach ($sfe['sfa'] as $key => $sfa) {
				$this->mms->insert_form_ans($sfa['sfa_val_int'], $sfa['sfa_val_text'], $current_sfe_id, $sfa['sfa_fqs_id']);
			}
		}
	}

	public function get_ps_details_ajax(){
		$post_current_ps_id = $this->input->post('post_current_ps_id');
		$qu_ps_detail = $this->mms->get_current_ps_details($post_current_ps_id);
		$qu_ps_detail = $qu_ps_detail->result();
		echo json_encode($qu_ps_detail);
	}

	public function get_ans_by_ps_id_ajax(){
		$post_ps_id = $this->input->post('post_ps_id');
	}

	public function get_current_form_ajax(){
		$post_ps_id = $this->input->post('post_ps_id');
		$post_fm_id = $this->input->post('post_fm_id');
		$qu_fm = $this->mms->get_current_fm((int)$post_fm_id);
		$qu_fm = $qu_fm->result();
		$rs_fqp = $this->mms->get_fqp_by_fm_id($qu_fm[0]->fm_id);
		$rs_fqp = $rs_fqp->result();
		$rs_fqs = $this->mms->get_fqs_by_fm_id($qu_fm[0]->fm_id);
		$rs_fqs = $rs_fqs->result();
		foreach ($qu_fm as $key => $fm_loop_val) {
			$fm = array(
				'fm_id' => $fm_loop_val->fm_id ,
				'fm_type' => $fm_loop_val->fm_type ,
				'fm_description' => $fm_loop_val->fm_description ,
				'fm_detail' => $fm_loop_val->fm_detail ,
				'fm_active_status' => $fm_loop_val->fm_active_status
			);
			foreach ($rs_fqp as $fqp_key => $fqp_loop_val) {
				$fqp = array(
					'fqp_id' => $fqp_loop_val->fqp_id ,
					'fqp_description' => $fqp_loop_val->fqp_description ,
					'fqp_val_type' => $fqp_loop_val->fqp_val_type ,
					'fqp_fm_id' => $fqp_loop_val->fqp_fm_id ,
					'fqp_active_staus' => $fqp_loop_val->fqp_active_staus
				);
				foreach ($rs_fqs as $fqs_key => $fqs_loop_val) {
					if ($fqp_loop_val->fqp_id == $fqs_loop_val->fqs_fqp_id) {
						$fqs = array(
							'fqs_id' => $fqs_loop_val->fqs_id ,
							'fqs_description' => $fqs_loop_val->fqs_description ,
							'fqs_fqp_id' => $fqs_loop_val->fqs_fqp_id ,
							'fqs_fm_id' => $fqs_loop_val->fqs_fm_id ,
							'fqs_active_status' => $fqs_loop_val->fqs_active_status
						);
						$fqp['fqs'][] = $fqs;
					}
				}
				$fm['fqp'][] = $fqp;
			}
		}
		echo json_encode($fm);
	}

	public function get_current_form_with_ans_ajax(){
		$post_ps_id = $this->input->post('post_ps_id');
		$post_fm_id = $this->input->post('post_fm_id');
		$this->load->model("sam/M_sms_group","group");
		$this->load->model($this->config->item("sms_folder")."m_sms_person","msp");
		$session_usId = $this->session->userdata("UsID");
		$qu_master = $this->group->search_master($session_usId)->row_array();
		$qu_fm = $this->mms->get_current_fm((int)$post_fm_id);
		$qu_fm = $qu_fm->result();
		$rs_fqp = $this->mms->get_fqp_by_fm_id($qu_fm[0]->fm_id);
		$rs_fqp = $rs_fqp->result();
		$rs_fqs = $this->mms->get_fqs_by_fm_id($qu_fm[0]->fm_id);
		$rs_fqs = $rs_fqs->result();
		foreach ($qu_fm as $key => $fm_loop_val) {
			$fm = array(
				'fm_id' => $fm_loop_val->fm_id ,
				'fm_type' => $fm_loop_val->fm_type ,
				'fm_description' => $fm_loop_val->fm_description ,
				'fm_detail' => $fm_loop_val->fm_detail ,
				'fm_active_status' => $fm_loop_val->fm_active_status
			);
			foreach ($rs_fqp as $fqp_key => $fqp_loop_val) {
				$fqp = array(
					'fqp_id' => $fqp_loop_val->fqp_id ,
					'fqp_description' => $fqp_loop_val->fqp_description ,
					'fqp_val_type' => $fqp_loop_val->fqp_val_type ,
					'fqp_fm_id' => $fqp_loop_val->fqp_fm_id ,
					'fqp_active_staus' => $fqp_loop_val->fqp_active_staus
				);
				foreach ($rs_fqs as $fqs_key => $fqs_loop_val) {
					if ($fqp_loop_val->fqp_id == $fqs_loop_val->fqs_fqp_id) {
						$tmp_ans = $this->mms->get_fqs_ans($post_ps_id, $qu_master['gp_id'], $fm_loop_val->fm_id, $fqs_loop_val->fqs_id);
						$tmp_ans = $tmp_ans->result();
						if ( isset($tmp_ans[0]->sfa_val_int) ) {
							$fqs = array(
								'fqs_id' => $fqs_loop_val->fqs_id ,
								'fqs_description' => $fqs_loop_val->fqs_description ,
								'fqs_fqp_id' => $fqs_loop_val->fqs_fqp_id ,
								'fqs_fm_id' => $fqs_loop_val->fqs_fm_id ,
								'fqs_active_status' => $fqs_loop_val->fqs_active_status ,
								'sfa_val_int' => $tmp_ans[0]->sfa_val_int ,
								'sfa_val_text' => $tmp_ans[0]->sfa_val_text ,
								'fqs_weight' => $fqs_loop_val->fqs_weight ,
								'fqs_is_calculator' => $fqs_loop_val->fqs_is_calculator
							);
						} else {
							$fqs = array(
								'fqs_id' => $fqs_loop_val->fqs_id ,
								'fqs_description' => $fqs_loop_val->fqs_description ,
								'fqs_fqp_id' => $fqs_loop_val->fqs_fqp_id ,
								'fqs_fm_id' => $fqs_loop_val->fqs_fm_id ,
								'fqs_active_status' => $fqs_loop_val->fqs_active_status ,
								'sfa_val_int' => '' ,
								'sfa_val_text' => '' ,
								'fqs_weight' => $fqs_loop_val->fqs_weight ,
								'fqs_is_calculator' => $fqs_loop_val->fqs_is_calculator
							);
						}
						$fqp['fqs'][] = $fqs;
					}
				}
				$fm['fqp'][] = $fqp;
			}
		}
		echo json_encode($fm);
	}

	function get_evaluetion_score_ajax(){
		$post_fm_id = $this->input->post('post_fm_id');
		$qu_fm = $this->mms->get_current_fm((int)$post_fm_id);
		$qu_fm = $qu_fm->result();
		$rs_fqp = $this->mms->get_fqp_by_fm_id($qu_fm[0]->fm_id);
		$rs_fqp = $rs_fqp->result();
		$rs_fqs = $this->mms->get_fqs_by_fm_id($qu_fm[0]->fm_id);
		$rs_fqs = $rs_fqs->result();
		foreach ($qu_fm as $key => $fm_loop_val) {
			$fm = array(
				'fm_id' => $fm_loop_val->fm_id ,
				'fm_type' => $fm_loop_val->fm_type ,
				'fm_description' => $fm_loop_val->fm_description ,
				'fm_detail' => $fm_loop_val->fm_detail ,
				'fm_active_status' => $fm_loop_val->fm_active_status
			);
			foreach ($rs_fqp as $fqp_key => $fqp_loop_val) {
				$fqp = array(
					'fqp_id' => $fqp_loop_val->fqp_id ,
					'fqp_description' => $fqp_loop_val->fqp_description ,
					'fqp_val_type' => $fqp_loop_val->fqp_val_type ,
					'fqp_fm_id' => $fqp_loop_val->fqp_fm_id ,
					'fqp_active_staus' => $fqp_loop_val->fqp_active_staus ,
					'fqp_is_calculator' => $fqp_loop_val->fqp_is_calculator
				);
				foreach ($rs_fqs as $fqs_key => $fqs_loop_val) {
					if ($fqp_loop_val->fqp_id == $fqs_loop_val->fqs_fqp_id) {
						$fqs = array(
							'fqs_id' => $fqs_loop_val->fqs_id ,
							'fqs_description' => $fqs_loop_val->fqs_description ,
							'fqs_fqp_id' => $fqs_loop_val->fqs_fqp_id ,
							'fqs_fm_id' => $fqs_loop_val->fqs_fm_id ,
							'fqs_active_status' => $fqs_loop_val->fqs_active_status ,
							'fqs_is_calculator' => $fqs_loop_val->fqs_is_calculator
						);
						$fqp['fqs'][] = $fqs;
					}
				}
				$fm['fqp'][] = $fqp;
			}
		}
		//เพิ่มใหม่ 
		$date_now = date('Y-m-d');
		HR_gendate_yeartype_date($date_now,3,$start_date,$end_date);
		list($year_edu,$month_edu,$day_edu) = explode('-',$start_date);
		
		$rs_all_ps_by_year = $this->mms->get_ps_id_by_year($year_edu);
		$rs_all_ps_by_year = $rs_all_ps_by_year->result();
		$all_ps_by_year = array();
		foreach ($rs_all_ps_by_year as $key => $all_ps_by_year_loop_val) {
			$ps = array(
				'ps_id' => $all_ps_by_year_loop_val->ps_id ,
				'ps_code' => $all_ps_by_year_loop_val->ps_code ,
				'ps_name' => $all_ps_by_year_loop_val->ps_name ,
				'ps_gp_id' => $all_ps_by_year_loop_val->ps_gp_id
			);
			$rs_avg_score = $this->mms->get_avg_evaluateion($all_ps_by_year_loop_val->ps_id, $qu_fm[0]->fm_id);
			$rs_avg_score = $rs_avg_score->result();
			$is_avg_score_empty = false;
			if (empty($rs_avg_score)) {
				$is_avg_score_empty = true;
			} else {
				foreach ($rs_avg_score as $key => $rs_avg_score_loop_val) {
					$avg_score = array(
						'sfa_id' => $rs_avg_score_loop_val->sfa_id ,
						'sfa_val_int_avg' => $rs_avg_score_loop_val->sfa_val_int_avg ,
						'sfa_sfe_id' => $rs_avg_score_loop_val->sfa_sfe_id ,
						'sfa_fqs_id' => $rs_avg_score_loop_val->sfa_fqs_id ,
						'fqs_weight' => $rs_avg_score_loop_val->fqs_weight ,
						'fqs_is_calculator' => $rs_avg_score_loop_val->fqs_is_calculator ,
						'fqs_description' => $rs_avg_score_loop_val->fqs_description
					);
					$ps['avg_score'][] = $avg_score;
				}
			}
			if (!$is_avg_score_empty) {
				$all_ps_by_year[] = $ps;
			}
		}
		$evaluate_data = array('all_ps' => $all_ps_by_year, 'form' => $fm);
		echo json_encode($evaluate_data);
	}
	
	function get_data_ppt_ajax(){
		$this->load->model($this->config->item("sms_folder")."m_sms_preview", "mpre");
		$post_current_ps_id = $this->input->post('post_current_ps_id');
		$qu_ppt = $this->mpre->getDownloadPPT($post_current_ps_id);
		// if($qu_ppt->num_rows() > 0){
			
		// }else{
			
		// }
		
		pre($qu_ppt);
		// echo json_encode($qu_ppt);
	}

}

?>
