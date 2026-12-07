<?php 
	/*
		Description for Controller : Controller for manage timelog
		Last Update By : Pakkaphon Phongpadit
		Last Update : 1/11/2558 
	*/
?>
<?php
	include_once('Defectlog.php');
	class Timelog extends Defectlog {
		
		//########################################################
		/*--------------------------------------
			Function Name : __construct
			Creator : Anupun Suwankornkij
			Last Edit By : Pakkaphon Phongpadit
			Last Update : 1/11/2558
			Role : Is consturct of Timelog
			References : -
			Variable : -
		---------------------------------------*/ 
		function __construct() {
			parent::__construct();
			$this->load->model('OPPMS/M_ppm_time_log');
			$this->load->model('OPPMS/M_ppm_interrupt');
			$this->load->model('OPPMS/M_ppm_task');
			$this->load->model('OPPMS/M_ppm_schedule');
		}
		//########################################################
	
		//########################################################
		/*--------------------------------------
			Function Name : InsertTimelog
			Creator : Anupun Suwankornkij
			Last Edit By : Anupun Suwankornkij
			Last Update : 17/09/2558
			Role : Start time
			References : 1.v_stopwatch in script ajax
			Variable : 
		---------------------------------------*/ 
		function StartTimelog(){
			$this->M_ppm_time_log->timl_phs_id = $this->input->post("phs_id");
			$this->M_ppm_time_log->timl_pg_id = $this->input->post("pg_id");
			$timelog_id = $this->M_ppm_time_log->InsertTimelog();
			
			$data = array(
				"timl_id" => $timelog_id,
				"now_date" => abbreDate(date("d-m-Y")),
				"now_time" => date("H:i:s"),
				"timl_start" => date("d-m-Y H:i:s")
			);
			echo json_encode($data);
		}
		//########################################################
				
		//########################################################
		/*--------------------------------------
			Function Name : StopTimelog
			Creator : Anupun Suwankornkij
			Last Edit By : Anupun Suwankornkij
			Last Update : 17/09/2558
			Role : Stop time
			References : 1.v_stopwatch in script ajax
			Variable : 
		---------------------------------------*/ 
		function StopTimelog(){
			$this->M_ppm_time_log->timl_id = $this->input->post("timl_id");
			if($this->input->post("task_id") != 0){
				$this->M_ppm_time_log->timl_task_id = $this->input->post("task_id");
			}else{
				$this->M_ppm_time_log->timl_task_id = 0;
			};
			$this->M_ppm_time_log->UpdateTimelog();
			if($this->input->post("task_id") != 0){
				$this->M_ppm_task->task_id = $this->input->post("task_id");
				$this->M_ppm_task->task_pg_id = $this->input->post("pg_id");
				$this->M_ppm_task->UpdateAhTask($this->input->post("timl_id"));
			}
			$this->M_ppm_schedule->sch_pg_id = $this->input->post("pg_id");
			$this->M_ppm_schedule->UpdateAhSch($this->input->post("timl_id"));
			$sec = time()-strtotime($this->input->post("timl_start"))-$this->input->post("timl_interp");
			
			$data = array(
				"now_date" => abbreDate(date("d-m-Y")),
				"now_time" => date("H:i:s"),
				"delta_time" => $this->format_time($sec),
				"AFK" => $this->format_time($this->input->post("timl_interp"))
			);
			echo json_encode($data);
		}
		//########################################################
		
		//########################################################
		/*--------------------------------------
			Function Name : format_time
			Creator : Pakkaphon Phongpadit
			Last Edit By : Pakkaphon Phongpadit
			Last Update : 17/09/2558
			Role : format date time
			References :
			Variable : 
		---------------------------------------*/ 
		function format_time($t,$f=':') // t = seconds, f = separator 
		{
			return sprintf("%02d%s%02d%s%02d", floor($t/3600), $f, ($t/60)%60, $f, $t%60);
		}
		//########################################################
		
		//########################################################
		/*--------------------------------------
			Function Name : UpdateDescTimelog
			Creator : Pakkaphon Phongpadit
			Last Edit By : -
			Last Update : 16/09/2558
			Role : function for write description timelog
			References :  1.v_stopwatch in script ajax
			Variable : 
		---------------------------------------*/ 
		function UpdateDescTimelog(){
			$this->M_ppm_time_log->timl_id = $this->input->post("timl_id");
			$this->M_ppm_time_log->timl_desc = $this->input->post("timl_desc");
			$this->M_ppm_time_log->UpdateDescTimelog();
		}
		//########################################################
		
		//########################################################
		/*--------------------------------------
			Function Name : InsertInterrupt
			Creator : Pakkaphon Phongpadit
			Last Edit By : -
			Last Update : 30/09/2558
			Role : Insert interrupt time
			References :  1.v_stopwatch in script ajax
			Variable : 
		---------------------------------------*/ 
		function InsertInterrupt(){
			$sec = time()-strtotime($this->input->post("timl_start"));
			if($sec >= (($this->input->post("hour")*3600)+($this->input->post("min")*60))){
				$this->M_ppm_interrupt->hour = $this->input->post("hour");
				$this->M_ppm_interrupt->min = $this->input->post("min");
				$this->M_ppm_interrupt->titp_desc = $this->input->post("titp_desc");
				$this->M_ppm_interrupt->titp_timl_id = $this->input->post("titp_timl_id");
				$this->M_ppm_interrupt->InsertInterrupt();
				$this->M_ppm_time_log->timl_id = $this->input->post("titp_timl_id");
				$this->M_ppm_time_log->UpdateInteruptTime();
				$data = array(
					"status" => true
				);
			}else{
				$data = array(
					"status" => false
				);
			}
			echo json_encode($data);
		}
		//########################################################
	}
?>