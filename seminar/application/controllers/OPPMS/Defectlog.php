<?php  
	/*
		Description for Controller/Model/View : Controller Defect
		Last Update By : Piyabut Normphachit
		Last Update : 15/09/2558 
	*/
?>
<?php 
	include_once('Oppms_controller.php');
	class Defectlog extends OPPMs_Controller {
		//###########################################################################
		/*
			Function Name :__construct
			Creator : Piyabut Normphachit
			Last Edit By : Pakkaphon Phongpadit
			Last Update : 15/09/2558 
			Role : Is construct 
			References : -
			Variable : -
						
		*/
		function __construct(){
			parent:: __construct();
			$this->load->model('OPPMS/M_ppm_defect_log');
			$this->load->model('OPPMS/M_ppm_defect_history');
		}
		//###########################################################################
		#------------------------------------------------------------------------------------------------	
		//###########################################################################
		/*
			Function Name : CreateDefect
			Creator : Piyabut Normphachit
			Last Edit By : Pakkaphon Phongpadit
			Last Update : 15/09/2558 
			Role : set model
			References : -
			Variable : -
						
		*/
		function CreateDefect(){
			$this->M_ppm_defect_log->dfl_pg_id = $this->input->post("pg_id");
			$this->M_ppm_defect_log->dfl_timl_id = $this->input->post("timl_id");
			$this->M_ppm_defect_log->dfl_dfl_id = $this->input->post("dfl_dfl_id");
			$this->M_ppm_defect_log->dfl_seq = 0;
			
			$dfl_id = $this->M_ppm_defect_log->InsertDefectlog();
			$jsondata = array(
				"dfl_id"  => $dfl_id
			);
			echo json_encode($jsondata);
		}
		//###########################################################################
		#------------------------------------------------------------------------------------------------	
		//###########################################################################
		/*
			Function Name : StartDefect
			Creator : Piyabut Normphachit
			Last Edit By : Pakkaphon Phongpadit
			Last Update : 15/09/2558 
			Role : Start defect
			References : -
			Variable : -
						
		*/
		function StartDefect(){
			$this->M_ppm_defect_history->dfh_seq = 0;
			$this->M_ppm_defect_history->dfh_dfl_id = $this->input->post("dfl_id");
			$dfh_id = $this->M_ppm_defect_history->InsertDefectHistory();
			$data = array(
				"dfh_id" => $dfh_id
			);
			echo json_encode($data);
		}
		//###########################################################################
		#------------------------------------------------------------------------------------------------	
		//###########################################################################
		/*
			Function Name : StopDefect
			Creator : Piyabut Normphachit
			Last Edit By : Pakkaphon Phongpadit
			Last Update : 15/09/2558 
			Role : Stop defect
			References : -
			Variable : -
						
		*/
		function StopDefect(){
			echo $this->M_ppm_defect_history->dfh_id = $this->input->post("dfh_id");
			$this->M_ppm_defect_history->dfh_seq = 0;
			$this->M_ppm_defect_history->UpdateDefectHistory();
		}
		//###########################################################################
		#------------------------------------------------------------------------------------------------	
		//###########################################################################
		/*
			Function Name : UpdateDefectDesc
			Creator : Piyabut Normphachit
			Last Edit By : Pakkaphon Phongpadit
			Last Update : 15/09/2558 
			Role : Updatedefect description
			References : -
			Variable : -
						
		*/
		function UpdateDefectDesc(){
			$this->M_ppm_defect_log->dfl_id = $this->input->post("dfl_id");
			$this->M_ppm_defect_log->dfl_desc = $this->input->post("dfl_desc");
			$this->M_ppm_defect_log->UpdateDescByDflId();
		}
		//###########################################################################
		#------------------------------------------------------------------------------------------------	
		//###########################################################################
		/*
			Function Name : SuccessDefect
			Creator : Piyabut Normphachit
			Last Edit By : Pakkaphon Phongpadit
			Last Update : 15/09/2558 
			Role : Success defect
			References : -
			Variable : -
						
		*/
		function SuccessDefect(){
			$this->M_ppm_defect_history->dfh_dfl_id = $this->input->post("dfl_id");
			$this->M_ppm_defect_log->dfl_time = $this->M_ppm_defect_history->GetAllTimeByDflId()->sum_time ;
			$this->M_ppm_defect_log->dfl_id = $this->input->post("dfl_id");
			$this->M_ppm_defect_log->dfl_num_def = $this->input->post("dfl_num_def");
			$this->M_ppm_defect_log->dfl_inject_phs_id = $this->input->post("dfl_inject_phs_id");
			$this->M_ppm_defect_log->dfl_remove_phs_id = $this->input->post("dfl_remove_phs_id");
			$this->M_ppm_defect_log->dfl_dft_id = $this->input->post("dfl_dft_id");
			$this->M_ppm_defect_log->UpdateDefectlog();
			
		}
		//###########################################################################
		#------------------------------------------------------------------------------------------------	
	
	}