<?php
/*
* Evaluation_score
* Evaluate seminar person
* @author	Poobes, Wanichaya
* @Create Date 2562-01-10
*/
?>

<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
require_once('Sms_controller.php');

class Evaluation_score extends Sms_controller {

	public function __construct() {
    parent::__construct();
  }
	// เรียกหน้า v_info_evaluation_score ขึ้นมาแสดง
	public function index() {
		$this->output($this->config->item("sms_folder")."info_evaluation/v_info_evaluation_score");
	}

}

?>
