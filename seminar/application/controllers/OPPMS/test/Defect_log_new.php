<?php  
	/*
		Description for Controller/Model/View : Controller Defect
		Last Update By : Piyabut Normphachit
		Last Update : 15/09/2558 
	*/
?>
<?php 
	include_once('Oppms_controller.php');
	class Defect_log_new extends OPPMs_Controller {
		//###########################################################################
		/*
			Funtion Name :__construct
			Creater : Piyabut Normphachit
			Last Edit By : 
			Last Update : 15/09/2558 
			Role : set model
			Referent : -
			Variable : -
						
		*/
		function __construct(){
			parent:: __construct();
			$this->load->model('OPPMS/M_ppm_defect_log');
			$this->load->model('OPPMS/M_ppm_defect_history');
		}
		//###########################################################################
	#------------------------------------------------------------------------------------------------	
		function AllDefectLog(){
			$this->M_ppm_defect_log->dfl_pg_id = $this->input->post("pg_id");
			
			$all_defect = $this->M_ppm_defect_log->GetAllDefectLog();
		}
	#------------------------------------------------------------------------------------------------	
		function CreateDefect(){
			$this->M_ppm_defect_log->dfl_pg_id = $this->input->post("pg_id");
			$this->M_ppm_defect_log->dfl_pspl_id = $this->input->post("pspl_id");
			$this->M_ppm_defect_log->dfl_dfl_id = $this->input->post("dfl_id");
			$this->M_ppm_defect_log->dfl_seq = 0;
			
			$$dfl_id = $this->M_ppm_defect_log->InsertDefectlog();
			
		}	
	#------------------------------------------------------------------------------------------------	
		function StartDefect(){
			$this->M_ppm_defect_history->dfh_dfl_id = $this->input->post("dfl_id");
			$this->M_ppm_defect_history->dfh_seq = dfh_seq;
			
			$dfh_id = $this->M_ppm_defect_history->InsertDefectHistory();
		}
	#------------------------------------------------------------------------------------------------	
		function StopDefect(){
			$this->M_ppm_defect_history->dfh_id = $this->input->post("dfh_id");
			$this->M_ppm_defect_history->dfl_seq = $this->input->post("seq");
			
			$this->M_ppm_defect_log->UpdateDefectHistory();
		}
	#------------------------------------------------------------------------------------------------	
		function StopDefect(){
			$this->M_ppm_defect_history->dfh_id = $this->input->post("dfh_id");
			$this->M_ppm_defect_history->dfl_seq = $this->input->post("seq");
			
			$this->M_ppm_defect_log->UpdateDefectHistory();
		}
	#------------------------------------------------------------------------------------------------	
	
	}