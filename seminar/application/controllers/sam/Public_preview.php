<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
/*
* Public_preview
* Public Search for seminar Documents (No login required)
* Show only Year and Title for Journal and Proceedings
*/
class Public_preview extends CI_Controller {

	public function __construct(){
		parent::__construct();
		$this->load->helper('url');
		$this->load->model('sam/m_sms_preview', 'msp');
	}

	/* index
	*	Load public search data
	*/
	public function index(){
		$data['rs_year'] = $this->msp->getYearPerson();
		$year_res = $data['rs_year']->result();

		$selected_year = $this->input->get_post('ps_year');
		if(empty($selected_year)){
			// Default to latest year if available, or 'all'
			$selected_year = (!empty($year_res)) ? $year_res[0]->ps_year : 'all';
		}

		$data['rs_jn'] = $this->msp->getJournal($selected_year);
		$data['rs_pc'] = $this->msp->getProceeding($selected_year);
		$data['search_year'] = $selected_year;

		$this->load->view('sam/info_preview/v_public_preview', $data);
	}

	public function search(){
		$this->index();
	}
}
