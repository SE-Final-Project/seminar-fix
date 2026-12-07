<?php 
	/*
		Description for Controller : Controller for operator manage program
		Last Update By : Anupun Suwankornkij
		Last Update : 07/11/2558 
	*/
?>
<?php
	include_once('Oppms_controller.php');
	class Planning extends OPPMs_Controller {
		
		//########################################################
		/*--------------------------------------
			Function Name : __construct
			Creator : Anupun Suwankornkij
			Last Edit By : Anupun Suwankornkij
			Last Update : 29/09/2558
			Role : It is contruct for Program
			References : -
			Variable : -
		---------------------------------------*/ 
		function __construct() {
			parent::__construct();
			$this->load->model('OPPMS/M_ppm_schedule');	
			$this->load->model('OPPMS/M_ppm_task');	
		}
		//########################################################
	
		//########################################################
		/*--------------------------------------
			Function Name : GetScheduleById
			Creator : Piyabut Normphachit
			Last Edit By : Piyabut Normphachit
			Last Update : 28/11/2558
			Role : Get schedule by program id
			References : stopwatch.php
			Variable : -
		---------------------------------------*/ 
		function GetScheduleById(){
			$this->M_ppm_schedule->sch_pg_id = $this->input->post('pg_id');
			$json_data = $this->M_ppm_schedule->GetScheduleByProgramId()->result();
			echo json_encode($json_data);
		}
		//########################################################
		
		//########################################################
		/*--------------------------------------
			Function Name : InsertSchedule
			Creator : Piyabut Normphachit
			Last Edit By : Piyabut Normphachit
			Last Update : 28/11/2558
			Role : Insert schedule
			References : stopwatch.php
			Variable : -
		---------------------------------------*/ 
		function InsertSchedule(){
			$this->M_ppm_schedule->sch_pg_id = $this->input->post('pg_id');
			$this->M_ppm_schedule->sch_pj_id = $this->input->post('pj_id');
			$sch_week = $this->input->post('week');
			$sch_ph = $this->input->post('ph');
			$sch_date_start = $this->input->post('date_start');
			$sch_date_stop = $this->input->post('date_stop');
			$i = 0;
			foreach($sch_week as $week){
				$this->M_ppm_schedule->sch_week = $week;
				$this->M_ppm_schedule->sch_ph = $sch_ph[$i];
				$this->M_ppm_schedule->sch_date_start = $sch_date_start[$i];
				$this->M_ppm_schedule->sch_date_stop = $sch_date_stop[$i];
				$this->M_ppm_schedule->InsertSchedule();
				$i++;
			}
			
		}    
		//########################################################

		//########################################################
		/*--------------------------------------
			Function Name : GetTaskById
			Creator : Pakkaphon Phongpadit
			Last Edit By : -
			Last Update : 1/12/2558
			Role : get task by program id
			References : v_stopwatch.php in ajax
			Variable : -
		---------------------------------------*/ 
		function GetTaskById(){
			$this->M_ppm_task->task_pg_id = $this->input->post("pg_id");
			echo json_encode($this->M_ppm_task->GetTaskByProgramId()->result());
		}    
		//########################################################

		//########################################################
		/*--------------------------------------
			Function Name : GetTaskByIdAndPhs
			Creator : Pakkaphon Phongpadit
			Last Edit By : -
			Last Update : 1/12/2558
			Role : get task by program id
			References : v_stopwatch.php in ajax
			Variable : -
		---------------------------------------*/ 
		function GetTaskByIdAndPhs(){
			$this->M_ppm_task->task_pg_id = $this->input->post("pg_id");
			$this->M_ppm_task->task_phs_id = $this->input->post("phs_id");
			echo json_encode($this->M_ppm_task->GetTaskByProgramIdAndPhs()->result());
		}    
		//########################################################

		//########################################################
		/*--------------------------------------
			Function Name : InsertTask
			Creator : Pakkaphon Phongpadit
			Last Edit By : -
			Last Update : 1/12/2558
			Role : get task by program id
			References : v_stopwatch.php in ajax
			Variable : -
		---------------------------------------*/ 
		function InsertTask(){
			$this->M_ppm_task->task_pg_id = $this->input->post('pg_id');
			$seq = $this->M_ppm_task->GetSeqTaskByPg()->row()->seq + 1;
			$this->M_ppm_task->task_pj_id = $this->input->post('pj_id');
			$i=0;
			foreach( $this->input->post('task_week') as $week){
				$this->M_ppm_task->task_week = $week;
				$this->M_ppm_task->task_phs_id = $this->input->post('task_phase')[$i];
				$this->M_ppm_task->task_name = $this->input->post('task_name')[$i];
				$this->M_ppm_task->task_sch_id = $this->input->post('task_sch_id')[$i];
				$this->M_ppm_task->task_ph = $this->input->post('task_ph')[$i];
				$this->M_ppm_task->task_seq = $seq;
				$this->M_ppm_task->InsertTask();
				$i++;
				$seq++;
			}
		}    
		//########################################################
		
	}
?>