<?php
	/*
		Description for Controller/Model/View : Controller ศำหรับรวมเครื่องมือ psp
		Last Update By : Phakhanan Thongmee
		Last Update : 28/09/2560
	*/
?>
<?php
	include_once('Timelog.php');
	class Stopwatch extends Timelog {
		//########################################################
		/*--------------------------------------
			Funtion Name : __construct
			Creater : Krittachai Seedaeng
			Last Edit By : Krittachai Seedaeng
			Last Update : 16/09/2558
			Role : Is construct of Stopwatch
			Referent : -
			Variable : -
		---------------------------------------*/
		function __construct() {
			parent::__construct();
			$this->load->model('OPPMS/M_ppm_program');
			$this->load->model('OPPMS/M_ppm_project_language');
			$this->load->model('OPPMS/M_ppm_time_log');
			$this->load->model('OPPMS/M_ppm_psp_phase');
			$this->load->model('OPPMS/M_ppm_defect_log');
			$this->load->model('OPPMS/M_ppm_defect_type');
			$this->load->model('OPPMS/M_ppm_estimate');
			$this->load->model('OPPMS/M_ppm_programfile');
			$this->load->model('OPPMS/M_ppm_parts_type');
			$this->load->model('OPPMS/M_ppm_parts_size');
			$this->load->model('OPPMS/M_ppm_real_size');
			$this->load->model('OPPMS/M_ppm_reused_parts');
			$this->load->model('OPPMS/M_ppm_parts_additions');
		}
		//########################################################
		/*--------------------------------------
			Funtion Name : tools
			Creater : Krittachai Seedaeng
			Last Edit By : Piyabut Normphachit
			Last Update : 10/11/2558
			Role : Get data and show data to v_stopwatch
			Referent : -
			Variable : -
		---------------------------------------*/
		function Tools($id_program){
			$this->M_ppm_program->pg_id = $id_program;
			$this->M_ppm_programfile->pf_pg_id = $id_program;

			$data["filedata"] = $this->M_ppm_programfile->GetAllFileByProgramId();

			$checkstatus = $this->M_ppm_program->CheckStatusProgram()->row();
			/* print_r($checkstatus);
			die; */
			if (!isset($id_program) || $checkstatus->pg_pgs_id !=2){
				redirect("OPPMS/project");
			}else{
				$this->CheckProgramUser($id_program);
				//detail
				$data['pg_id'] = $id_program;
				$this->M_ppm_program->pg_id = $id_program;
				$data["detail"] = $this->M_ppm_program->GetProgramByProgramId()->row();
				$this->M_ppm_project_language->pl_pj_id = $data["detail"]->pj_id;
				
				$data["language"] = $this->M_ppm_project_language->GetAllLanguageByProjectId()->result();
				$this->M_ppm_estimate->psp_pg_id = $id_program;
				$data['psp'] = $this->M_ppm_estimate->GetEstimateByProgram()->row();
				//phase
				$this->M_ppm_psp_phase->pphs_pspt_id = $data["detail"]->pspt_id;
				
				$data['phase'] = $this->M_ppm_psp_phase->GetPspPhase()->result();
				//timelog
				$this->M_ppm_time_log->timl_pg_id = $id_program;
				$timelog = $this->M_ppm_time_log->GetTimelogByProgramId();
				
				$num_rows_timelog = $timelog->num_rows - 1;
				$data["timelog"] = $timelog->result();
				$data["sum"] = 0;
				//defectlog
				$this->M_ppm_defect_log->dfl_pg_id = $id_program;
				$data["defectlog"] = $this->M_ppm_defect_log->GetAllDefectLog()->result();
				$data['currentdefect'] = $this->M_ppm_defect_log->GetDefectLogCurrent()->row();
				//defect type
				$data['defecttype'] = $this->M_ppm_defect_type->GetAllDefectTypeNonResult()->result();
				//end defect
				//file program_before
				$this->M_ppm_programfile->pf_pg_id = $data["detail"]->pg_pg_id;
				$this->M_ppm_program->pg_id = $data["detail"]->pg_pg_id;
				$data["program_before"] = $this->M_ppm_program->GetProgramByProgramId()->row();
				$data["file_programbefore"] = $this->M_ppm_programfile->GetAllFileByProgramId()->result();
				//end file program_before
		
				$this->output("OPPMS/stopwatch/v_stopwatch",$data);
			}
		}

		function Actual_Parts($id_program){
			$data['pg_id'] = $id_program;
			$this->M_ppm_program->pg_id = $id_program;
			$checkstatus = $this->M_ppm_program->CheckStatusProgram()->row();
			if (!isset($id_program) || $checkstatus->pg_pgs_id !=3){
				redirect("OPPMS/project");
			}else{
			$data['name_type'] = $this->M_ppm_parts_type->GetAllPartType()->result(); // parttype
			$data['rel_size'] = $this->M_ppm_real_size->GetAllRealSize()->result();
			$data['part_size'] = $this->M_ppm_parts_size->GetAllPartsSize()->result();
			$data['pg_language'] = $this->M_ppm_project_language->GetAllLanguage()->result();
			$data['pg_pspt'] = $this->M_ppm_program->GetProgramByProgramId()->row()->pspt_id;
			$this->output("OPPMS/stopwatch/v_part_actual",$data);
			}
		}
		
	}
?>
