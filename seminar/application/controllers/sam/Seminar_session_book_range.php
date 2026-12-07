<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
require_once('Sms_controller.php');

/*
* Seminar_session_book_range
* Base Data of Seminar_session_book_range to view seminar session
* @author Chanyapat Arponhirun
* @Create Date 2566-05-26
*/
class Seminar_session_book_range extends Sms_controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model($this->config->item("sms_folder") . "m_sms_session_book_range", "ssr");
        $this->load->model($this->config->item("sms_folder") . "da_sms_session_book_range", "da_ssr");
        $this->load->model($this->config->item("sms_folder") . "m_sms_session", "ss");
        $this->load->model($this->config->item("sms_folder") . "da_sms_session", "da_ss");
    }
    /* 
	* index
	* Load data to view
	* @input 	-
	* @output 	Show data to view 
	* @author 	Chanyapat Arponhirun
	* @Create Date 	2566-05-26
	*/
    public function index()
    {
        $data["all_ssr"] = $this->ssr->get_all_session_book_range(); // data from database session_book
        $data["bk_ssr"] = $this->ssr->get_by_key(); // data from database session_book
        $data['ssr_ss'] = NULL;
        $data['date_year'] = $this->ss->get_check_year();

        $this->output($this->config->item("sms_folder") . "info_seminar/v_info_book_range_session", $data);
    }

    /* 
	* insert
	* Insert and Update data session to Seminar table
	* @input 	ssr_id, ssr_year, ssr_date_start, ssr_date_end, ssr_created_at
	* @output 	-
	* @author 	Chanyapat Arponhirun
	* @Create Date 	2566-05-26
	*/
    public function insert()
    {

        $ssr_date_start = $this->input->post('ssr_date_start'); // วันที่เริ่มการจองที่ input 
        $ssr_date_end = $this->input->post('ssr_date_end'); // วันที่สิ้นสุดการจองที่ input
        $ssr_year = $this->input->post('ssr_year'); // ปีการศึกษาที่ input
        $start_parts = explode('/', $ssr_date_start);
        $ssr_date_start = "$start_parts[2]-$start_parts[0]-$start_parts[1]";
        $end_parts = explode('/', $ssr_date_end);
        $ssr_date_end = "$end_parts[2]-$end_parts[0]-$end_parts[1]";

        $ssr_id = $this->input->post('ssr_id'); // id
        $this->ssr->ssr_year = $ssr_year; // ปีการศึกษา
        $this->ssr->ssr_date_start = $ssr_date_start; // วันที่เริ่มการจอง
        $this->ssr->ssr_date_end = $ssr_date_end; // วันที่สิ้นสุดการจอง
        $datetime = date("Y-m-d h:i:sa"); // วันเวลาที่ทำการบันทึกข้อมูล

        if ($ssr_id != 0) {

            $ch_year = NULL;
            $ch_ssr_id = NULL;
            $data["year"] = $this->ssr->get_all_session_book_range(); // data from database session_book
            foreach ($data["year"]->result() as $year) {
                if ($year->ssr_year == $ssr_year) {
                    $this->ssr->ssr_year = $year->ssr_year;
                    $ch_year =  $year->ssr_year;
                    $ch_ssr_id = $year->ssr_id;
                    break;
                }
            }
            if ($ch_year == NULL) {
                $this->ssr->ssr_created_at = $datetime;
                $this->ssr->insert();
                $ssr_id = $this->ssr->last_insert_id;
            } else if ($ch_year != NULL) {
                $this->ssr->ssr_id = $ch_ssr_id;
                $this->ssr->ssr_updated_at = $datetime;
                $this->ssr->update();
            }

            redirect($this->config->item("sms_folder") . 'Seminar_session_book_range');
        } else {
            $ch_year = NULL;
            $ch_ssr_id = NULL;
            $data["year"] = $this->ssr->get_all_session_book_range(); // data from database session_book
            foreach ($data["year"]->result() as $year) {
                if ($year->ssr_year == $ssr_year) {
                    $this->ssr->ssr_year = $year->ssr_year;
                    $ch_year =  $year->ssr_year;
                    $ch_ssr_id = $year->ssr_id;
                    break;
                }
            }
            if ($ch_year == NULL) {
                $this->ssr->ssr_created_at = $datetime;
                $this->ssr->insert();
                $ssr_id = $this->ssr->last_insert_id;
            }
            if ($ch_ssr_id == NULL) {
                $this->ssr->ssr_created_at = $datetime;
                $this->ssr->insert();
                $ssr_id = $this->ssr->last_insert_id;
            }

            redirect($this->config->item("sms_folder") . 'Seminar_session_book_range');
        }
    }

    /* 
	* update
	* Update data session to Seminar table
	* @input 	ssr_id
	* @output 	-
	* @author 	Chanyapat Arponhirun
	* @Create Date 	2566-05-29
	*/
    public function edit_form($ssr_id)
    {
        // $ssr_id = 2;
        $data["edit_ssr"] = $this->ssr->get_session_book_range_by_id($ssr_id); // data from database session_book
        $data["all_ssr"] = $this->ssr->get_all_session_book_range(); // data from database session_book
        $data["bk_ssr"] = $this->ssr->get_by_key(); // data from database session_book
        $data['ssr_ss'] = $ssr_id;
        $data['date_year'] = $this->ss->get_check_year();

        $this->output($this->config->item("sms_folder") . "info_seminar/v_info_book_range_session_edit", $data);
    }

    /* 
	* update
	* Update data session to Seminar table
	* @input 	ssr_id
	* @output 	-
	* @author 	Chanyapat Arponhirun
	* @Create Date 	2566-05-29
	*/
    public function update()
    {
        $ssr_date_start = $this->input->post('ssr_date_start'); // วันที่เริ่มการจองที่ input 
        $ssr_date_end = $this->input->post('ssr_date_end'); // วันที่สิ้นสุดการจองที่ input
        $ssr_year = $this->input->post('ssr_year'); // ปีการศึกษาที่ input
        $start_parts = explode('/', $ssr_date_start);
        $ssr_date_start = "$start_parts[2]-$start_parts[0]-$start_parts[1]";
        $end_parts = explode('/', $ssr_date_end);
        $ssr_date_end = "$end_parts[2]-$end_parts[0]-$end_parts[1]";

        $ssr_id = $this->input->post('ssr_id'); // id
        $this->ssr->ssr_id = $ssr_id; // ปีการศึกษา
        $this->ssr->ssr_year = $ssr_year; // ปีการศึกษา
        $this->ssr->ssr_date_start = $ssr_date_start; // วันที่เริ่มการจอง
        $this->ssr->ssr_date_end = $ssr_date_end; // วันที่สิ้นสุดการจอง
        $datetime = date("Y-m-d h:i:sa"); // วันเวลาที่ทำการบันทึกข้อมูล

        $this->ssr->ssr_id = $ssr_id;
        $this->ssr->ssr_updated_at = $datetime;
        $this->ssr->update();
		
        redirect($this->config->item("sms_folder") . 'Seminar_session_book_range');
    }

    /* 
	* delete
	* Delete data session to Seminar table
	* @input 	ssr_id
	* @output 	-
	* @author 	Chanyapat Arponhirun
	* @Create Date 	2566-05-29
	*/
    public function delete($ssr_id)
    {
        $this->ssr->ssr_id = $ssr_id;
        $this->ssr->delete();
        redirect($this->config->item("sms_folder") . 'Seminar_session_book_range');
    }
}//end class Ses_controller
