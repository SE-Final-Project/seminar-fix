<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
require_once('Sms_controller.php');

class RMZ extends Sms_controller
{
		public function index(){
			$this->output($this->config->item("sms_folder")."example/menu");
		}
		public function HTML(){
			$this->output($this->config->item("sms_folder")."example/H");
		}
		public function CSS(){
			$this->output($this->config->item("sms_folder")."example/C");
		}
		public function PHP(){
			$this->output($this->config->item("sms_folder")."example/P");
		}
		public function JS(){
			$this->output($this->config->item("sms_folder")."example/J");
		}
		public function test_html(){
			$this->output($this->config->item("sms_folder")."example/HTML");
		}
};