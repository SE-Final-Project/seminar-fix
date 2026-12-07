<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class C_ManagePosition extends CI_Controller {

	function __construct(){
		parent::__construct();
		$this->load->database();

	}
	function index() {

		$this->load->model('m_ManagePosition','mpi');//load m_ManagePosition new in mpi
		$mpi = $this->mpi;//set $mpi =mpi


		$data['teams'] = $mpi->get_option_team();//render function get_option_team

		$data['position'] = $mpi->get_option_position();//render function get_option_position

		$data['members'] = $mpi->show_table();//load table db


		$this->load->view('v_ManagePosition',$data);//render v_ManagePosition and send $data

	} // end index

	function set_insert(){

		$this->load->model('m_ManagePosition','mpins');
		$mpins = $this->mpins;

		$flname = $this->input->post('flname');
		$ptname = $this->input->post('ptname');
		$tmname = $this->input->post('tmname');

		$this->mpins->mb_name = $flname;
		$this->mpins->mb_pt_id = $ptname;
		$this->mpins->mb_tm_id = $tmname;
		$this->mpins->insert();

		redirect('C_ManagePosition');
	}//insert form input from view v_Manageposition.php

	function set_delete($id){

		$this->load->model('m_ManagePosition','mpde');
		$mpde = $this->mpde;

		$this->mpde->delete($id);


		redirect('C_ManagePosition');

	}

	function set_modal($id){
		$this->load->model('m_ManagePosition','mpde');
		$mpde = $this->mpde;


			$date['memmo_id'] = $mpde->show_edit($id);

		$this->load->view('v_ManagePosition',$data,$mb_id);
	}


}//end class C_ManagePosition
