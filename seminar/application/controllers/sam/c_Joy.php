<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
require_once('Sms_controller.php');

class c_joytomza extends Sms_controller
{
		public function index(){
			$this->output($this->config->item("sms_folder")."example/HTML1");
		}
};