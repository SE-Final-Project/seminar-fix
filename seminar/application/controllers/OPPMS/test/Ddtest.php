<?php 
	include_once("../Oppms_controller.php");
	class Ddtest extends OPPMS_Controller {
		function index(){
			$this->output("OPPMS/test/dd");
		}
		function json(){
			$arr = array('a' => 1, 'b' => 2, 'c' => 3, 'd' => 4, 'e' => 5);
			echo json_encode($arr);
		}		

		function getjson(){
			
		}
	}
?>