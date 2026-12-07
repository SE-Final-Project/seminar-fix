<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
require_once(dirname(__FILE__)."/../UMS/UMS_Controller.php");

class Ams_controller extends UMS_controller
{
	public function __construct(){
        parent::__construct();
		
    }

	public function index(){
		$this->load->model('ams/m_textsection','st');
		$data['test'] = $this->st->getAll();
		$this->output('ams/v_welcome',$data);
	
	}
	
	
}//end class Ses_controller

?>