<?php
    include_once("Oppms_controller.php");
    class Admin_vali extends OPPMs_Controller{
    	public function index(){
    		$this->output('OPPMS/admin/v_validation');
    	}
    	public function data_lang_type(){
    		$this->load->model('OPPMS/M_ppm_language');
    		$data = $this->M_ppm_language->GetLanguageByOrderName()->result();
            echo json_encode($data);
        }
    }

    ?>