<?php 
	/*
		Description for Controller/Model/View : View สำหรับ test insert part_lang_type
		Last Update By :  Rakchon Noipathom
		Last Update : 18/11/2558 
	*/
?>
<?php
	include_once("Oppms_controller.php");
	class Admin_test extends OPPMs_Controller{
		
		
		function __construct(){
			parent:: __construct();
			$this->load->model('OPPMS/M_ppm_part_lang_type');
		}
		
		function InsertPartLang(){
			$this->M_ppm_part_lang_type->plt_ptt_id = $this->input->post('part_id');
			$lang_id = $this->input->post('lang_id');
			foreach($lang_id as $lang){
				$this->M_ppm_part_lang_type->plt_lang_id = $lang;
				$this->M_ppm_part_lang_type->InsertPartLang();
			}
		}
	};
?>