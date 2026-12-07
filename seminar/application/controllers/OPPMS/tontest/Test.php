<?php
 include_once("Oppms_controller.php");
 
 class Test extends OPPMs_Controller {
	 function __construct(){
			parent:: __construct();
			$this->load->model("OPPMS/tontest/M_admin_defect_type"); 
		}
	public function index(){
		$defect = $this->M_admin_defect_type->GetAllDefectType();
		
		$data['defect'] = $defect;
	}
 }
?>