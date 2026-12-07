<?php
/*
* Seminar_ranking
* Base Data of samninar person
* @author Poobes
* @Create Date 2560-09-16
*/
?>
<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
require_once('Sms_controller.php');
class Seminar_ranking extends Sms_controller{

	public function __construct(){
    parent::__construct();
		$this->load->model($this->config->item("sms_folder")."m_sms_ranking", "ss");
  }



	/*
	* index
	* index for Seminar_ranking
	* @input 	-
	* @output 	-
	* @author 	Poobes, Kanthamanee
	* @Create Date 	2560-09-16
	* @Update 	2562-01-25
	*/
	public function index(){
		$this->output($this->config->item("sms_folder")."info_seminar/v_info_data_session");
	}// END index()



	/*
	* get_session_years_ajax
	* get all year in sms_session by ajax
	* @input 	-
	* @output 	all year in sms_session
	* @author 	Poobes, Kanthamanee
	* @Create Date 	2560-09-16
	* @Update 	2562-01-25
	*/
	public function get_session_years_ajax(){
		$rs_ss_year = $this->ss->get_session_years();
		$rs_ss_year = $rs_ss_year->result();
		foreach ($rs_ss_year as $key => $value) {
			$value->ss_year = $value->ss_year+543;
		}
		echo json_encode($rs_ss_year);
	}// END get_session_years_ajax()



	/*
	* get_student_amount_not_in_seminar_by_year_ajax
	* get preson amount that is not in semainar session by selected year form view
	* @input 	post_year
	* @output 	preson amount that is not in semainar session
	* @author 	Poobes, Kanthamanee
	* @Create Date 	2560-09-16
	* @Update 	2562-01-25
	*/
	public function get_student_amount_not_in_seminar_by_year_ajax(){
		$post_year = $this->input->post('post_year');
		$qu_std_amount_not_in_seminar = $this->ss->get_student_amount_not_in_seminar_by_year((int)$post_year-543);
		echo json_encode($qu_std_amount_not_in_seminar->result());
	}// END get_student_amount_not_in_seminar_by_year_ajax()



	/*
	* get_all_student_in_seminar_by_year_ajax
	* get all preson in semainar by selected year form view
	* @input 	post_year
	* @output 	preson amount that is not in semainar session
	* @author 	Poobes, Kanthamanee
	* @Create Date 	2560-09-16
	* @Update 	2562-01-25
	*/
	public function get_all_student_in_seminar_by_year_ajax(){
		$post_year = $this->input->post('post_year');
		$qu_std_amount_not_in_seminar = $this->ss->get_all_student_in_seminar_by_year((int)$post_year-543);
		echo json_encode($qu_std_amount_not_in_seminar->result());
	}// END get_all_student_in_seminar_by_year_ajax()



	/*
	* get_student_not_in_seminar_by_year_ajax
	* get preson list that is not in semainar session by selected year form view
	* @input 	post_year
	* @output 	preson list that is not in semainar session
	* @author 	Poobes, Kanthamanee
	* @Create Date 	2560-09-16
	* @Update 	2562-01-25
	*/
	public function get_student_not_in_seminar_by_year_ajax(){
		$post_year = $this->input->post('post_year');
		$rs_std_not_in_seminar = $this->ss->get_student_not_in_seminar_by_year((int)$post_year-543);
		echo json_encode($rs_std_not_in_seminar->result());
	}// END get_student_not_in_seminar_by_year_ajax()



	/*
	* get_mc_not_in_seminar_by_year_ajax
	* get mc list that is not in semainar session by selected year form view
	* @input 	post_year
	* @output 	mc list that is not in semainar session
	* @author 	Poobes, Kanthamanee
	* @Create Date 	2560-09-16
	* @Update 	2562-01-25
	*/
	public function get_mc_not_in_seminar_by_year_ajax(){
		$post_year = $this->input->post('post_year');
		$rs_std_not_in_seminar = $this->ss->get_mc_not_in_seminar_by_year((int)$post_year-543);
		echo json_encode($rs_std_not_in_seminar->result());
	}// END get_mc_not_in_seminar_by_year_ajax()



	/*
	* get_all_session_by_year_ajax
	* get all session by selected year from view
	* @input 	post_year
	* @output 	all session
	* @author 	Poobes, Kanthamanee
	* @Create Date 	2560-09-16
	* @Update 	2562-01-25
	*/
	public function get_all_session_by_year_ajax(){
		$post_year = $this->input->post('post_year');
		$rs_session = $this->ss->get_all_session_by_year((int)$post_year-543);
		$rs_session = $rs_session->result();
		foreach ($rs_session as $key => $value) {
			$value->ss_date = fullDateTH3($value->ss_date);
		}
		// pre($rs_session);
		echo json_encode($rs_session);
	}// END get_all_session_by_year_ajax()



	/*
	* add_seminar_list_ajax
	* add selected preson to session
	* @input 	post_ps_id_add, post_ss_id
	* @output 	-
	* @author 	Poobes, Kanthamanee
	* @Create Date 	2560-09-16
	* @Update 	2562-01-25
	*/
	public function add_seminar_list_ajax(){
		$post_ps_id_add = $this->input->post('post_ps_id_add');
		$post_ss_id = $this->input->post('post_ss_id');
		$qu_last_rank = $this->ss->get_last_seminar_rank_by_session_id($post_ss_id);
		foreach ($qu_last_rank->result() as $key => $value) {
			$last_rank = $value->last_rank;
		};
		$last_rank++;
		foreach ($post_ps_id_add as $key => $ps_id_add_json_value) {
			$this->ss->add_seminar_list($ps_id_add_json_value, $last_rank , $post_ss_id);
			$last_rank++;
		}
	}// END add_seminar_list_ajax()



	/*
	* add_mc_list_ajax
	* add selected mc to session
	* @input 	post_ps_id_add, post_ss_id
	* @output 	-
	* @author 	Poobes, Kanthamanee
	* @Create Date 	2560-09-16
	* @Update 	2562-01-25
	*/
	public function add_mc_list_ajax(){
		$post_ps_id_add = $this->input->post('post_ps_id_add');
		$post_ss_id = $this->input->post('post_ss_id');
		$post_mc_duration = $this->input->post('post_mc_duration');
		foreach ($post_ps_id_add as $key => $post_ps_id_add_value) {
			$this->ss->add_mc_list($post_ps_id_add_value, $post_ss_id, $post_mc_duration);
		}
	}// END add_mc_list_ajax()



	/*
	* get_mc_list_ajax
	* get mc in selected session
	* @input 	post_ps_id_add, post_ss_id
	* @output 	-
	* @author 	Poobes, Kanthamanee
	* @Create Date 	2560-09-16
	* @Update 	2562-01-25
	*/
	public function get_mc_list_ajax(){
		$post_ss_id = $this->input->post('post_ss_id');
		$rs_mc_list = $this->ss->get_mc_list($post_ss_id);
		echo json_encode($rs_mc_list->result());
	}// END get_mc_list_ajax()



	/*
	* get_seminar_rank_ajax
	* get preson in selected session order by seminar ranking
	* @input 	post_ss_id
	* @output 	preson list in selected session
	* @author 	Poobes, Kanthamanee
	* @Create Date 	2560-09-16
	* @Update 	2562-01-25
	*/
	public function get_seminar_rank_ajax(){
		$post_ss_id = $this->input->post('post_ss_id');
		$rs_seminar_rank = $this->ss->get_seminar_rank($post_ss_id);
		echo json_encode($rs_seminar_rank->result());
	}//END get_seminar_rank_ajax()



	/*
	* change_seminar_rank_ajax
	* change preson ranking of seminar session
	* @input 	post_seminar_ranking_ps_id
	* @output 	-
	* @author 	Poobes, Kanthamanee
	* @Create Date 	2560-09-16
	* @Update 	2562-01-25
	*/
	public function change_seminar_rank_ajax(){
		$post_seminar_ranking_ps_id = $this->input->post('post_seminar_ranking_ps_id');
		$rank = 1;
		foreach ($post_seminar_ranking_ps_id as $key => $ps_id) {
			$qu_sms_rank = $this->ss->get_by_key((int)$ps_id['value']);
			foreach ($qu_sms_rank->result() as $key => $value) {
				if ($value->rank_status = 'W') {
					$this->ss->update_seminar_rank((int)$ps_id['value'], $rank);
					$rank++;
				}
			}
		}
	}// END change_seminar_rank_ajax()



	/*
	* delete_seminar_rank_ajax
	* delete preson list in seminar ranking
	* @input 	post_seminar_delete_ps_id
	* @output 	-
	* @author 	Poobes, Kanthamanee
	* @Create Date 	2560-09-16
	* @Update 	2562-01-25
	*/
	public function delete_seminar_rank_ajax(){
		$post_seminar_delete_ps_id = $this->input->post('post_seminar_delete_ps_id');
		$this->ss->delete_seminar_rank($post_seminar_delete_ps_id);
	}// END delete_seminar_rank_ajax()



	/*
	* delete_mc_list_ajax
	* delete a mc in selected saminer session
	* @input 	post_mc_delete_ps_id
	* @output 	-
	* @author 	Poobes, Kanthamanee
	* @Create Date 	2560-09-16
	* @Update 	2562-01-25
	*/
	public function delete_mc_list_ajax(){
		$post_mc_delete_ps_id = $this->input->post('post_mc_delete_ps_id');
		$this->ss->delete_mc_list($post_mc_delete_ps_id);
	}// END delete_mc_list_ajax()



	/*
	* change_seminar_preson_session_ajax
	* change preson to another session
	* @input 	post_ss_id, post_ps_id
	* @output 	-
	* @author 	Poobes, Kanthamanee
	* @Create Date 	2560-09-16
	* @Update 	2562-01-25
	*/
	public function change_seminar_preson_session_ajax(){
		$post_ss_id = $this->input->post('post_ss_id');
		$post_ps_id = $this->input->post('post_ps_id');
		$qu_last_rank = $this->ss->get_last_seminar_rank_by_session_id($post_ss_id);
		foreach ($qu_last_rank->result() as $key => $value) {
			$last_rank = $value->last_rank;
		}
		if ($last_rank == '') {
			$last_rank = 1;
		}
		$this->ss->update_seminar_session($post_ps_id, $post_ss_id, $last_rank);
	}// END change_seminar_preson_session_ajax()

	/*
	* reject_pre_ajax
	* change status presentation of preson to rejected
	* @input 	post_ps_id
	* @output 	-
	* @author 	Poobes, Kanthamanee
	* @Create Date 	2561-02-20
	* @Update 	2562-01-25
	*/
	public function reject_pre_ajax(){
		$post_reject_pre_ps_id = $this->input->post('post_reject_pre_ps_id');
		$this->ss->reject_pre($post_reject_pre_ps_id);
	}// END reject_pre_ajax()

}
?>
