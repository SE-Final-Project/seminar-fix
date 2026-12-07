<?php
	include_once("Oppms_controller.php");
    class Project_nut extends OPPMs_Controller{
        function __construct(){
			parent:: __construct();
			//$this->load->model('OPPMS/M_ppm_defect_type');
			//$this->load->model('OPPMS/Da_ppm_language');
		}
        public function index(){
            $this->output('OPPMS/test/v_test_nut');
            
        }
        
        
        
    }
?>