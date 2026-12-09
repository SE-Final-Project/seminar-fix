<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
require_once('Sms_controller.php');

/*
* Seminar_session
* Base Data of Seminar_session to view seminar session
* @author 	Palapol Hinsui
* @Create Date 2560-09-17
*/
class Seminar_session extends Sms_controller
{
	public function __construct()
	{
		parent::__construct();
		// security fix C3: every action here (insert/update/delete of seminar days) ran without any session or role check
		$this->requireRole(array($this->config->item('act_course'), $this->config->item('act_advisor')));
		$this->load->model($this->config->item("sms_folder") . "m_sms_session", "ss");
		$this->load->model($this->config->item("sms_folder") . "da_sms_session", "da_ss");
	}
	/* 
	* index
	* Load data to view
	* @input 	-
	* @output 	Show data to view 
	* @author 	Palapol Hinsui, Kanthamanee Waenvised
	* @Create Date  2560-09-17
	* @Update 	2562-01-11
	*/
	public function index()
	{
		$data["rs_ss"] = $this->ss->get_all_s();
		$data["rs_thm"] = $this->ss->get_all_theme();
		$data['qu_ss'] = $this->da_ss->get_by_key();
		$data['sg_ss'] = NULL;
		$data['date_year'] = $this->ss->get_check_year();
		$year = $data['ss_year_return'] =  $this->ss->get_by_year();
		foreach ($year->result() as $key => $id_year) {
			$date[$key] = $data['ss_date_return'][$key] =  $this->ss->get_by_date($id_year->ss_year);

			foreach ($date[$key]->result() as $key2 => $id_date) {
				$group[$key][$key2] = $data['ss_group_return'][$key][$key2] =  $this->ss->get_by_group($id_date->ss_date);

				foreach ($group[$key][$key2]->result() as $key3 => $id_group) {
					$thm[$key][$key2][$key3] = $data['ss_them_return'][$key][$key2][$key3] =  $this->ss->get_by_theme($id_group->gp_id);
				}
			}
		}
		$this->output($this->config->item("sms_folder") . "info_seminar/v_info_seminar_session", $data);
	}

	/* 
	* insert
	* Insert and Update data session to Seminar table
	* @input 	date, ss_year, group, ss_id, session_group, gp_master_name
	* @output 	-
	* @author 	Palapol Hinsui, Kanthamanee Waenvised
	* @Create Date 	2560-09-17
	* @Update 	2562-01-11
	*/
	public function insert()
	{

		$ss_date = $this->input->post('date');
		$ss_year = $this->input->post('ss_year');
		$parts = explode('/', (string)$ss_date);
		if (count($parts) != 3 || !checkdate((int)$parts[0], (int)$parts[1], (int)$parts[2])) {
			show_error('รูปแบบวันที่ไม่ถูกต้อง', 400);
		}
		$ss_date = "$parts[2]-$parts[0]-$parts[1]";
		// $ss_gp_id = $this->input->post('group'); //อันเก่า
		// C1: the group picker was dropped from the form (see the commented-out line above), so every seminar day is
		// attached to one placeholder group. Was a bare 142 literal; now a config item so it is visible and changeable.
		$ss_gp_id = (int)$this->config->item('session_default_gp_id');
		$ss_id = $this->input->post('ss_id');
		$sg_id = $this->input->post('session_group');
		$ss_pre_num = $this->input->post('ss_pre_num'); // จำนวนผู้สัมมนา
		$ss_mc_num_fh = $this->input->post('ss_mc_num_fh'); // จำนวนพิธีกรครึ่งแรก
		$ss_mc_num_sh = $this->input->post('ss_mc_num_sh'); // จำนวนพิธีกรครึ่งหลัง
		$this->ss->ss_year = $ss_year;
		$this->ss->ss_date = $ss_date;
		$this->ss->ss_pre_num = $ss_pre_num;
		$this->ss->ss_mc_num_fh = $ss_mc_num_fh;
		$this->ss->ss_mc_num_sh = $ss_mc_num_sh;
		$this->ss->ss_datetime = date("Y-m-d h:i:sa");
		// $this->da_ss->ss_year = $ss_year;
		// $this->da_ss->ss_date = $ss_date;
		// $this->da_ss->ss_datetime = date("Y-m-d h:i:sa");
		$gp_master_name = $this->input->post('gp_master_name');
		$temp = explode(",", $gp_master_name);
		$data["ss"] = $this->ss->get_session();

		if ($ss_id != 0) {

			$ch_date_id = NULL;
			$data["ch_date"] = $this->ss->get_session($ss_date);
			foreach ($data["ch_date"]->result() as $key => $chdate) {
				if ($chdate->ss_date == $ss_date) {
					$this->ss->ss_date = $chdate->ss_date;
					$ch_date_id =  $chdate->ss_id;
					break;
				}
			}
			if ($ch_date_id == NULL) {
				$this->ss->insert();
				$sg_ss_id = $this->ss->last_insert_id;
				$this->ss->sg_ss_id = $sg_ss_id;
			} else if ($ch_date_id != NULL) {
				$this->ss->sg_ss_id = $ch_date_id;
			}

			$this->ss->ss_id = $ss_id;
			$this->ss->sg_id = $sg_id;
			$this->ss->update_session();
			$this->ss->sg_gp_id = $ss_gp_id;
			$this->ss->update_group();
			$this->ss->update();
			// echo '1';

			redirect($this->config->item("sms_folder") . 'Seminar_session');
		} else {

			$ch_date_id = NULL;
			$ch_group_id = NULL;
			$data["ch_date"] = $this->ss->get_session($ss_date);
			foreach ($data["ch_date"]->result() as $key => $chdate) {
				if ($chdate->ss_date == $ss_date) {
					$this->ss->ss_date = $chdate->ss_date;
					$ch_date_id =  $chdate->ss_id;
					break;
				}
			}
			if ($ch_date_id == NULL) {

				$this->ss->insert();
			} else {
				$data["ch_gp_ss"] = $this->ss->get_check_group($ss_gp_id, $ch_date_id);
				$ch_group_id = NULL;
				foreach ($data["ch_gp_ss"]->result() as $key => $chgroup) {
					$ch_group_id = $chgroup->sg_gp_id;
				}
			}
			if ($ch_group_id == NULL) {
				foreach ($temp as $key => $value) {
					$gp_id = $ss_gp_id;
					$this->ss->sg_gp_id = $gp_id;
					if ($ch_date_id != NULL) {
						$this->ss->sg_ss_id = $ch_date_id;
					} else {
						$sg_ss_id = $this->ss->last_insert_id;
						$this->ss->sg_ss_id = $sg_ss_id;
					}
					$this->ss->insert_session();
				}
				$data["rs_stu"] =  $this->ss->get_person($gp_master_name);
			}
			redirect($this->config->item("sms_folder") . 'Seminar_session');
		}
	}

	/* 
	* update
	* Update data session to Seminar table
	* @input 	sg_ss_id, sg_gp_id, sg_id
	* @output 	-
	* @author 	Palapol Hinsui, Kanthamanee Waenvised
	* @Create Date 	2560-09-17
	* @Update 	2562-01-11
	*/
	public function update($sg_ss_id, $sg_gp_id, $sg_id)
	{
		$data['rs_ss'] = $this->ss->get_all_s();
		$data["rs_thm"] = $this->ss->get_all_theme();
		$data['qu_ss'] = $this->ss->get_by_key();
		$data['date_year'] = $this->ss->get_check_year();
		// $ss_gp_id = 142; // id group อ.ยอด
		// $ss_pre_num = $this->input->post('ss_pre_num'); // จำนวนผู้สัมมนา
		// $ss_mc_num_fh = $this->input->post('ss_mc_num_fh'); // จำนวนพิธีกรครึ่งแรก
		// $ss_mc_num_sh = $this->input->post('ss_mc_num_sh'); // จำนวนพิธีกรครึ่งหลัง

		$year = $data['ss_year_return'] =  $this->ss->get_by_year();
		foreach ($year->result() as $key => $id_year) {
			$date[$key] = $data['ss_date_return'][$key] =  $this->ss->get_by_date($id_year->ss_year);

			foreach ($date[$key]->result() as $key2 => $id_date) {
				$group[$key][$key2] = $data['ss_group_return'][$key][$key2] =  $this->ss->get_by_group($id_date->ss_date);

				foreach ($group[$key][$key2]->result() as $key3 => $id_group) {
					$thm[$key][$key2][$key3] = $data['ss_them_return'][$key][$key2][$key3] =  $this->ss->get_by_theme($id_group->gp_id);
				}
			}
		}

		if ($sg_ss_id) {
			$this->ss->ss_id = $sg_ss_id;
			$this->ss->sg_gp_id = $sg_gp_id;
			// $this->ss->ss_pre_num = $ss_pre_num;
			// $this->ss->ss_mc_num_fh = $ss_mc_num_fh;
			// $this->ss->ss_mc_num_sh = $ss_mc_num_sh;
			$data['qu_ss'] = $this->ss->get_by_key();
			$data['gp_ss'] = $sg_gp_id;
			$data['sg_ss'] = $sg_id;
		}
		$this->output($this->config->item("sms_folder") . "info_seminar/v_info_seminar_session", $data);
	}

	/* 
	* delete
	* Delete data session to Seminar table
	* @input 	sg_id, ss_id
	* @output 	-
	* @author 	Palapol Hinsui, Kanthamanee Waenvised
	* @Create Date 	2560-09-17
	* @Update 	2562-01-16
	*/
	public function delete($sg_id, $ss_id)
	{
		// C3: the (sg_id, ss_id) pair must be a real booking, otherwise the cascade below would release/delete the wrong rows
		$sg = $this->ss->get_session_group_by_id($sg_id)->row();
		if (!$sg || (string)$sg->sg_ss_id !== (string)$ss_id) {
			show_error('ไม่พบรายการที่ต้องการลบ', 404);
		}
		$this->ss->ss_id = $ss_id;
		$this->ss->sg_id = $sg_id;
		$this->ss->ps_ss_id = $ss_id;
		$this->ss->ps_gp_id = $sg->sg_gp_id;
		$this->ss->delete_session();
		$data['ss_delete'] = $this->ss->get_check_delgroup($ss_id);
		$day_is_empty = $data['ss_delete']->num_rows() == 0;
		$this->ss->delete_person($day_is_empty);
		if ($day_is_empty) {
			$this->ss->delete_mc($ss_id);
			$this->ss->delete_postpone($ss_id);
			$this->da_ss->delete();
		}
		redirect($this->config->item("sms_folder") . 'Seminar_session');
	}
}//end class Ses_controller
