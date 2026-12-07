<?php
/*
* Seminar_ranking_new
* Base Data of samninar person
* @author Poobes
* @Create Date 2566-06-14
*/
?>
<?php if (!defined('BASEPATH')) exit('No direct script access allowed');
require_once('Sms_controller.php');
class Seminar_ranking_new extends Sms_controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model($this->config->item("sms_folder") . "m_sms_ranking_new", "ss_rank");
        $this->load->model($this->config->item("sms_folder") . "m_sms_session", "ss");
        $this->load->model($this->config->item("sms_folder") . "m_sms_session_book", "ssb");
        $this->load->model($this->config->item("sms_folder") . "m_sms_session_book_range", "ssr");
        $this->load->model($this->config->item("sms_folder") . "m_sms_theme", "thm");
    }



    public function index()
    {
        $data["bk_ss"] = $this->ssb->get_all_session_book_temp();
        $data["rs_ss"] = $this->ss->get_session();
        $data["bk_ssr"] = $this->ssr->get_all_session_book_range(); // data from database session_book
        // $data['ps'] = $this->ssb->getUser();
        $data['date_year'] = $this->ss->get_check_year();
        $data['thm'] = $this->thm->get_all();



        // $data['semianr'] = $this->ssb->get_data_session_list(2022); $id_year->ss_year
        // print_r($data['semianr']->result());
        $year = $data['ss_year_return'] =  $this->ss->get_by_year();
        foreach ($year->result() as $key => $id_year) {
            $date[$key] = $data['ss_date_return'][$key] =  $this->ss->get_by_date($id_year->ss_year);
            $seminar_count_all[$key] = $data['seminar_all'][$key] = $this->ssb->get_data_session_list_seminar_all($id_year->ss_year);
            $seminar_count[$key] = $data['seminar'][$key] = $this->ssb->get_data_session_list_seminar($id_year->ss_year);
            $seminar_count_not_in[$key] = $data['seminar_not_in'][$key] = $this->ssb->get_data_session_list_not_book_seminar($id_year->ss_year);
            $mc_count[$key] = $data['mc'][$key] = $this->ssb->get_data_session_list_mc($id_year->ss_year);
            $all_session_rank[$key] = $data['all_session_rank'][$key] = $this->ss_rank->get_all_session_by_year($id_year->ss_year);
        }
        $this->output($this->config->item("sms_folder") . "info_seminar/v_info_seminar_session_rank", $data);
    }

    public function update()
    {
        $post_ss_ps_id = $this->input->post('ss_ps_id');
        $post_mc_ss_ps_id = $this->input->post('mc_ss_ps_id');
        $post_ss_id = $this->input->post('ss_id');
        $post_mc_ss_id = $this->input->post('mc_ss_id');
        $post_mc_duration = $this->input->post('mc_duration');
        $post_seq = 0;
        for ($i = 0; $i < sizeof($post_mc_ss_ps_id); $i++) {
            $this->ss_rank->add_mc_list($post_mc_ss_ps_id[$i], $post_mc_ss_id[$i], $post_mc_duration[$i]);
        }

        for ($i = 0; $i < sizeof($post_ss_ps_id); $i++) {

            $qu_last_rank = $this->ss_rank->get_last_seminar_rank_by_session_id($post_ss_id[$i]);
            foreach ($qu_last_rank->result() as $key => $value) {
                $last_rank = $value->last_rank;
            }
            $last_rank++;
            $this->ss_rank->add_seminar_list($post_ss_ps_id[$i], $last_rank, $post_ss_id[$i]);
        }
        die;
    }
}
?>