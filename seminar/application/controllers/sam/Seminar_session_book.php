<?php

use PgSql\Result;

if (!defined('BASEPATH')) exit('No direct script access allowed');
require_once('Sms_controller.php');

/*
* Seminar_session_book
* Base Data of Seminar_session_book to view seminar session
* @author Chanyapat Arponhirun
* @Create Date 2566-06-1
*/
class Seminar_session_book extends Sms_controller
{
	public function __construct()
	{
		parent::__construct();
		$this->load->model($this->config->item("sms_folder") . "m_sms_session_book", "ssb");
		$this->load->model($this->config->item("sms_folder") . "da_sms_session_book", "da_ssb");
		$this->load->model($this->config->item("sms_folder") . "m_sms_session", "ss");
		$this->load->model($this->config->item("sms_folder") . "da_sms_session", "da_ss");
		$this->load->model($this->config->item("sms_folder") . "m_sms_session_book_range", "ssr");
		$this->load->model($this->config->item("sms_folder") . "m_sms_theme", "thm");
	}
	/* 
	* index
	* Load data to view
	* @input 	-
	* @output 	Show data to view 
	* @author 	Chanyapat Arponhirun
	* @Create Date 	2566-06-1
	*/
	public function index()
	{
		$data["bk_ssr"] = $this->ssr->get_all_session_book_range(); // data from database session_book
		$data["rs_ss"] = $this->ss->get_session();
		$data["rs_thm"] = $this->ss->get_all_theme();
		$data['qu_ss'] = $this->da_ss->get_by_key();
		$data["bk_ss"] = $this->ssb->get_all_session_book_temp();
		$data['sst_ss'] = NULL;
		$data['sst_ss_mcd'] = NULL;
		$data['date_year'] = $this->ss->get_check_year();
		$data['ps'] = $this->ssb->getUser();
		$ss_all = $this->ss->get_all_s();
		$ps = $this->ssb->getUser();

		// $data['semianr_count'] = $this->ssb->count_all_session(2022);
		// print_r($data['semianr_count']->result());
		// print_r($data['mc_duration_count']->row());
		// $sst_ss_id = '88';
		// $data['booking_amount'] = $this->get_all_booking_in_seminar_temp_by_id_ajax($sst_ss_id, $ps);

		$year = $data['ss_year_return'] =  $this->ss->get_by_year();
		foreach ($year->result() as $key => $id_year) {
			$date[$key] = $data['ss_date_return'][$key] =  $this->ss->get_by_date($id_year->ss_year);
			$seminar_count_all[$key] = $data['semianr_count'][$key] = $this->ssb->count_all_session($id_year->ss_year);

			foreach ($date[$key]->result() as $key2 => $id_date) {
				$group[$key][$key2] = $data['ss_group_return'][$key][$key2] =  $this->ss->get_by_group($id_date->ss_date);

				foreach ($group[$key][$key2]->result() as $key3 => $id_group) {
					$thm[$key][$key2][$key3] = $data['ss_them_return'][$key][$key2][$key3] =  $this->ss->get_by_theme($id_group->gp_id);
				}
			}
		}
		$this->output($this->config->item("sms_folder") . "info_seminar/v_info_book_session", $data);
	}

	/* 
	* insert
	* Insert and Update data session to Seminar table
	* @input 	
	* @output 	-
	* @author 	Chanyapat Arponhirun
	* @Create Date 	2566-06-1
	*/
	public function insert()
	{
		$data['ps'] = $this->ssb->getUser();
		$sst_ss_id = $this->input->post('book_seminar');
		$sst_mc_id = $this->input->post('book_mc');
		$sst_mc_duration = $this->input->post('book_mc');
		$ss_id = $this->input->post('ss_id');
		$t_ss_id = $this->input->post('seminar_session');
		$mc_ss_id = $this->input->post('mc_session');
		$sst_ss_seq = NULL;
		$this->ssb->sst_ss_seq = $sst_ss_seq;

		$data["bk_ss"] = $this->ssb->get_all_session_book_temp();
		$qu_book_amount_in_seminar = $this->ssb->get_all_booking_in_seminar_temp_by_id($sst_ss_id, $ps_id);
		$data["ss"] = $this->ss->get_session();


		redirect($this->config->item("sms_folder") . 'Seminar_session_book');
	}

	/* 
	* update
	* Update data session to Seminar table
	* @input 	
	* @output 	-
	* @author 	Chanyapat Arponhirun
	* @Create Date 	2566-06-1
	*/
	public function edit_form($sst_id)
	{


		$this->output($this->config->item("sms_folder") . "info_seminar/v_info_book_session_edit");
	}

	/* 
	* update
	* Update data session to Seminar table
	* @input 	
	* @output 	-
	* @author 	Chanyapat Arponhirun
	* @Create Date 	2566-06-1
	*/
	public function update()
	{
		$sst_id = $this->input->post('ss_id');

		redirect($this->config->item("sms_folder") . 'Seminar_session_book');
	}

	/* 
	* delete
	* Delete data session to Seminar table
	* @input 	
	* @output 	-
	* @author 	Chanyapat Arponhirun
	* @Create Date 	2566-06-1
	*/
	public function delete($sst_id, $ss_id, $status)
	{
		$booking = $this->ssb->get_all_session_book_temp();
		$datetime = date("Y-m-d h:i:sa"); // วันเวลาที่ทำการบันทึกข้อมูล

		foreach ($booking->result() as $row_book) {
			if ($row_book->sst_id == $sst_id) {
				if ($row_book->sst_ss_id == 0 && $row_book->sst_mc_ss_id == 0) {
					$this->ssb->sst_id = $sst_id;
					$this->ssb->delete();
				} else if ($row_book->sst_ss_id == 0 || $row_book->sst_mc_ss_id == 0) {
					if ($status == "seminar") {
						$this->ssb->sst_id = $sst_id;
						$this->ssb->sst_ss_id = 0;
						$this->ssb->sst_updated_at = $datetime;
						$this->ssb->update_seminar();
					} else if ($status == "mc") {
						$this->ssb->sst_id = $sst_id;
						$this->ssb->sst_mc_ss_id = 0;
						$this->ssb->sst_mc_duration = 0;
						$this->ssb->sst_updated_at = $datetime;
						$this->ssb->update_seminar();
					}
				}
			}
		}
		redirect($this->config->item("sms_folder") . 'Seminar_session_book');
	}

	/* 
	* get_seminar
	* get data session from v_info_book_session_edit in table form
	* @input 	
	* @output 	-
	* @author 	Chanyapat Arponhirun
	* @Create Date 	2566-07-14
	*/
	public function get_seminar($ps_id, $ss_id)
	{
		// $booking = $this->ssb->get_all_session_book_temp();
		// // $ps = $this->ssb->getUser()->result();
		// foreach ($booking->result() as $row_book) {
		// 	if ($row_book->sst_ps_ss_id != $ps_id) {
		// 		if ($row_book->sst_ss_id == 0 && $row_book->sst_mc_ss_id == 0) {
		// 			$this->ssb->sst_id = $sst_id;
		// 			$this->ssb->delete();
		// 		} else if ($row_book->sst_ss_id == 0 || $row_book->sst_mc_ss_id == 0) {
		// 			if ($status == "seminar") {
		// 				$this->ssb->sst_id = $sst_id;
		// 				$this->ssb->sst_ss_id = 0;
		// 				$this->ssb->sst_updated_at = $datetime;
		// 				$this->ssb->update_seminar();
		// 			} else if ($status == "mc") {
		// 				$this->ssb->sst_id = $sst_id;
		// 				$this->ssb->sst_mc_ss_id = 0;
		// 				$this->ssb->sst_mc_duration = 0;
		// 				$this->ssb->sst_updated_at = $datetime;
		// 				$this->ssb->update_seminar();
		// 			}
		// 		}
		// 	}
		// }
		$this->ssb->sst_ps_id = $ps_id;
		$this->ssb->sst_ss_id = $ss_id;
		$this->ssb->sst_ss_seq = 0;
		$this->ssb->sst_mc_ss_id = 0;
		$this->ssb->sst_mc_duration = 0;
		$datetime = date("Y-m-d h:i:sa"); // วันเวลาที่ทำการบันทึกข้อมูล
		$this->ssb->sst_created_at = $datetime;
		$this->ssb->sst_updated_at = $datetime;
		$session = $this->ssb->count_session_by_id($ss_id)->row();


		if ($session->ss_pre_num > $session->count_normal) {
			if ($session->sst_ss_id != $ss_id) {
				$this->ssb->insert();
				$sst_id = $this->ssb->last_insert_id;
			}
		}


		redirect($this->config->item("sms_folder") . 'Seminar_session_book');
	}

	/* 
	* get_first_mc
	* get data session from v_info_book_session_edit in table form
	* @input 	
	* @output 	-
	* @author 	Chanyapat Arponhirun
	* @Create Date 	2566-07-14
	*/
	public function get_first_mc($ps_id, $mc_ss_id, $sst_mc_duration)
	{
		$this->ssb->sst_ps_id = $ps_id;
		// $this->ssb->sst_ss_id = $ss_id;
		$this->ssb->sst_ss_seq = 0;
		$this->ssb->sst_mc_ss_id = $mc_ss_id;
		$this->ssb->sst_mc_duration = $sst_mc_duration;
		$datetime = date("Y-m-d h:i:sa"); // วันเวลาที่ทำการบันทึกข้อมูล
		$this->ssb->sst_created_at = $datetime;
		$this->ssb->sst_updated_at = $datetime;
		$session = $this->ssb->count_session_by_id($mc_ss_id)->row();
		if ($session->count_mc_1 == null || $session->ss_mc_num_fh > $session->count_mc_1) {
			//if ($session->ss_id != $mc_ss_id) {
				$this->ssb->insert();
			//}
		}
		
	}
	
	public function insert_or_update($ps_id, $ps_ss_id, $mc_ss_id, $sst_mc_duration){
	
		redirect($this->config->item("sms_folder") . 'Seminar_session_book');
	}

	/* 
	* get_second_mc
	* get data session from v_info_book_session_edit in table form
	* @input 	
	* @output 	-
	* @author 	Chanyapat Arponhirun
	* @Create Date 	2566-07-14
	*/
	public function get_second_mc($ps_id, $mc_ss_id, $sst_mc_duration)
	{
		$this->ssb->sst_ps_id = $ps_id;
		// $this->ssb->sst_ss_id = $ss_id;
		$this->ssb->sst_ss_seq = 0;
		$this->ssb->sst_mc_ss_id = $mc_ss_id;
		$this->ssb->sst_mc_duration = $sst_mc_duration;
		$datetime = date("Y-m-d h:i:sa"); // วันเวลาที่ทำการบันทึกข้อมูล
		$this->ssb->sst_created_at = $datetime;
		$this->ssb->sst_updated_at = $datetime;
		$session = $this->ssb->count_session_by_id($mc_ss_id)->row();
		if ($session->count_mc_2 == null || $session->ss_mc_num_sh > $session->count_mc_2) {
			//if ($session->ss_id != $mc_ss_id) {
				$this->ssb->insert();
			//}
		}
		redirect($this->config->item("sms_folder") . 'Seminar_session_book');
	}

	/* 
	* show_seminar_session_data_list
	* show data session from Session_book_temp table
	* @input 	
	* @output 	-
	* @author 	Chanyapat Arponhirun
	* @Create Date 	2566-07-15
	*/
	public function show_seminar_session_data_list()
	{
		$data["bk_ssr"] = $this->ssr->get_all_session_book_range(); // data from database session_book
		$data["rs_ss"] = $this->ss->get_session();
		$data["rs_thm"] = $this->ss->get_all_theme();
		$data['qu_ss'] = $this->da_ss->get_by_key();
		$data["bk_ss"] = $this->ssb->get_all_session_book_temp();
		$data['sst_ss'] = NULL;
		$data['sst_ss_mcd'] = NULL;
		$data['date_year'] = $this->ss->get_check_year();
		$data['thm'] = $this->thm->get_all();
		$data['ps'] = $this->ssb->getUser();

		// $data['semianr'] = $this->ssb->get_data_session_list(2022); $id_year->ss_year
		// print_r($data['semianr']->result());
		$year = $data['ss_year_return'] =  $this->ss->get_by_year();
		foreach ($year->result() as $key => $id_year) {
			$date[$key] = $data['ss_date_return'][$key] =  $this->ss->get_by_date($id_year->ss_year);
			$seminar_count[$key] = $data['seminar'][$key] = $this->ssb->get_data_session_list_seminar($id_year->ss_year);
			$mc_count[$key] = $data['mc'][$key] = $this->ssb->get_data_session_list_mc($id_year->ss_year);
		}

		$this->output($this->config->item("sms_folder") . "info_seminar/v_info_data_session_list", $data);
	}
}//end class Ses_controller
