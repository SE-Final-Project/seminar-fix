<?php
 include_once("Oppms_controller.php");
 
 class C_test extends OPPMs_Controller {
	 function __construct(){
			parent:: __construct();
			//$this->load->model("OPPMS/tontest/M_admin_defect_type"); 
		}
	public function test(){
		$this->output("/OPPMS/test/v_test_b");
	}
 }
?>