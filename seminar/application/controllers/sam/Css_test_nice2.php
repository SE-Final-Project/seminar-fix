<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
require_once('Sms_controller.php');

class Css_test_nice2 extends Sms_controller{

	public function __construct(){
    parent::__construct();
		$this->load->model($this->config->item("sms_folder")."Test/test_room/M_test_php_nice", "rn");
  }

  function index(){
	$data['person'] = $this->rn->get_all_person();
	$data['p'] = $this->rn->get_all_person();
    $this->output($this->config->item("sms_folder")."test_php/test_room/v_test_nice_css2",$data);
	
  }

}
?>