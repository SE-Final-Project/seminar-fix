<?php
include_once("Oppms_controller.php");
class Camp extends OPPMs_Controller{
	
	function __construct(){
		parent:: __construct();
		$this->load->model('OPPMS/M_camp_user');
	}
	
	function index(){
			$data['us'] = $this->M_camp_user->GetUser();
			$this->output('OPPMS/gobtest/v_user',$data);
		
	}
	
	function Adduser(){
		$fname=$this->input->post('FirstName');
		$lname=$this->input->post('LastName');
		$email = $this->input->post('Email');
		$tel = $this->input->post('Tel');
		
		$this->M_camp_user->us_fname = $fname;
		$this->M_camp_user->us_lname = $lname;
		$this->M_camp_user->us_email = $email;
		$this->M_camp_user->us_tel = $tel;
		$this->M_camp_user->insertUser();
		redirect('/OPPMS/gobtest/camp');
		
	}
	
	function DeleteUser(){
		$us_id = $this->input->post('us_id');
		$this->M_camp_user->us_id = $us_id;
		$this->M_camp_user->DelUser();
		
	}
	
}
?>