<?php
	/*
		Description for Controller : Controller for operator manage program
		Last Update By : Anupun Suwankornkij
		Last Update : 07/11/2558
	*/
?>
<?php
	include_once("Oppms_controller.php");
	class Program extends OPPMs_Controller {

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
			$this->load->model('OPPMS/M_ppm_create_homework');
			$this->load->model('OPPMS/M_ppm_program');
			$this->load->model('OPPMS/M_ppm_summary');
			$this->load->model('OPPMS/M_ppm_task');
			$this->load->model('OPPMS/M_ppm_schedule');
			$this->load->model('OPPMS/M_ppm_loc');
			$this->load->model('OPPMS/M_ppm_loc_diff');
		}
		//########################################################

		//########################################################
		/*--------------------------------------
			Function Name : index
			Creator : Anupun Suwankornkij
			Last Edit By : Anupun Suwankornkij
			Last Update : 10/11/2558
			Role : Show program for project
			References : -
			Variable : -
		---------------------------------------*/
		function index($id_project="",$id_type_program=""){
		//echo $id_project;
		if ($id_project==NULL || $id_type_program==NULL){
				  redirect("OPPMS/project");
			}else {
				$this->CheckProjectUser($id_project);
				$this->M_ppm_program->pg_pj_id=$id_project;
				$data['max_psp'] = $this->M_ppm_program->GetLastPspByProgramId()->row();
				$data['id_project'] = $id_project;
				$data['id_type_program'] = $id_type_program;
				$data['Prog'] = $this->M_ppm_program->GetProgramByid()->result();
				$data['Psp'] = $this->M_ppm_program->GetTypePsp()->result();
				$data['Template'] = $this->M_ppm_program->GetTypeTemplate()->result();
				$data['hw'] = $this->M_ppm_create_homework->GetHomework()->result();
				$data['lpg_cp_id'] ="";
				foreach($data['Prog'] as $value){
					if($value->pg_pgs_id == 3){
						$data['lpg_cp_id'] ="";
						//$data['lpg_cp_id'] = $value->pg_id;
					}
				}
				//echo json_encode($data);die;
				$this->output("OPPMS/program/v_manage_program",$data);
			}
		}
		//########################################################

		//########################################################
		/*--------------------------------------
			Function Name : EditProgram
			Creator : Adisorn Ponjaroenrat
			Last Edit By : Anupun Suwankornkij
			Last Update : 28/08/2558
			Role : Edait name program
			References : -
			Variable : -
		---------------------------------------*/
		function EditProgram(){
			/* $pg_name = $this->input->post('program_name');
			$pg_id = $this->input->post('program_id');
			$this->M_ppm_program->pg_id = $pg_id;
			$this->M_ppm_program->pg_name = $pg_name;
			$this->M_ppm_program->UpdateProgram(); */
			
			$this->M_ppm_program->pg_id=$this->input->post('pg_id');
			$this->M_ppm_program->pg_name=$this->input->post('pg_name');
			$this->M_ppm_program->UpdateProgram();
		}
		//########################################################

		//########################################################
		/*--------------------------------------
			Function Name : InsertProgram
			Creator : Anupun Suwankornkij
			Last Edit By : Anupun Suwankornkij
			Last Update : 29/10/2558
			Role : Add program
			References : -
			Variable : -
		---------------------------------------*/
		function InsertProgram(){
			$date = fullDateP(date('Y-m-d'));
			$id_type_program=$this->input->post('id_type_program');
			if($id_type_program==1){
				$this->M_ppm_program->pg_name=$this->input->post('program_name');
				$this->M_ppm_program->pg_pj_id=$this->input->post('id_project');
				$this->M_ppm_program->pg_pg_id=$this->input->post('program_continue');
				$this->M_ppm_program->pg_pspt_id=$this->input->post('program_psp_type');
				$this->M_ppm_program->pg_chw_id= "0";
				$this->M_ppm_program->pl_pg_id=$this->M_ppm_program->InsertProgram();
				/*$json_data = array (
					"date" => $date,
					"pg_id" => $this->M_ppm_program->pg_id,
				);
				echo json_encode($json_data);*/
				$jsondata = array(
					"date"  => $date,
					"pg_id" => $this->M_ppm_program->pl_pg_id
				);
				echo json_encode($jsondata);
			}else{
				$program_name=$this->input->post('program_name');
				$this->M_ppm_program->pg_pj_id=$this->input->post('id_project');
				$this->M_ppm_program->tmp_id=$this->input->post('program_psp_type');
				$this->M_ppm_program->pg_chw_id= "0";
				$index =1;
				$template=$this->M_ppm_program->GetProgramTemplate()->result();
				$id_program = array();
				$name_program = array();
				$name_psp = array();
				$id_pspt = array();
				foreach ($template as $temp){
					$this->M_ppm_program->pg_name=$program_name.'_'.$index;
					array_push($name_program,$program_name.'_'.$index);
					array_push($name_psp,$temp->pspt_name);
					array_push($id_pspt,$temp->tmps_pspt_id);
					$index++;
					$this->M_ppm_program->pg_pspt_id=$temp->tmps_pspt_id;
					$re_program=$this->M_ppm_program->InsertProgram();
					array_push($id_program,$re_program);
				}
				 $json_data = array (
					"date" => $date,
					"name_pg" => $name_program,
					"name_psp" => $name_psp,
					"pg_id" => $id_program,
					"pspt_id" => $id_pspt
				);
				echo json_encode($json_data);
			}
		}
		//########################################################

		//########################################################
		/*--------------------------------------
			Function Name : calculate_programfile
			Creator : Pakkaphon Phongpadit
			Last Edit By : -
			Last Update : 10/03/2017
			Role : calculate loc by ClOC library
			References : -
			Variable : -
		---------------------------------------*/
		private function calculate_programfile($pg_id){
			$sum = 0;
	    if(isset($pg_id)){
				$path_file = '/var/www/uploads/tsp58/ppms/';
				$path_cloc = '/home/tsp_oppms';
				$userid = $this->session->userdata('UsLogin');
	      $program_id = $pg_id;
	      $path_program = $path_file."/".$userid."/".$program_id;
	      $command = "perl ".$path_cloc."/cloc-1.72.pl --json ".$path_program;
	      $result = shell_exec($command);
	      $data = json_decode($result);
	      $this->M_ppm_loc->ploc_pg_id = $pg_id;
	      foreach($data as $language => $detail) {
	        if($language != "header" && $language != "SUM"){
	          $this->M_ppm_loc->ploc_language = $language;
	          $this->M_ppm_loc->ploc_num_files = $detail->nFiles;
	          $this->M_ppm_loc->ploc_blank = $detail->blank;
	          $this->M_ppm_loc->ploc_comment = $detail->comment;
	          $this->M_ppm_loc->ploc_loc = $detail->code;
	          $this->M_ppm_loc->InsertLOC();
						$sum += $detail->code;
	        }
	      }
				return $sum;
	    }
	  }
		function calculate_programfile_not_save(){
			$pg_id = $this->input->post("pg_id");
	    if(isset($pg_id)){
				$path_file = '/var/www/uploads/tsp58/ppms/';
				$path_cloc = '/home/tsp_oppms';
				$userid = $this->session->userdata('UsLogin');
	      $program_id = $pg_id;
	      $path_program = $path_file."/".$userid."/".$program_id;
	      $command = "perl ".$path_cloc."/cloc-1.72.pl --json ".$path_program;
	      $result = shell_exec($command);
	      echo $result;
	    }
	  }
		//########################################################
		private function calculate_diff_programfile($pg_id1,$pg_id2){
			if(isset($pg_id1) && isset($pg_id2)){
				$program_id1 = $pg_id1;
				$program_id2 = $pg_id2;
				$userid = $this->session->userdata('UsLogin');
				$path_file = '/var/www/upload/ppms';
				$path_program1 = $path_file."/".$userid."/".$program_id1;
				$path_program2 = $path_file."/".$userid."/".$program_id2;
				$path_cloc = '/home/oppmsuser';
				$command = "perl ".$path_cloc."/cloc-1.72.pl --json --diff ".$path_program1." ".$path_program2;
				$result = shell_exec($command);
				$data = json_decode($result);
				$this->M_ppm_loc_diff->dloc_pg_id1 = $program_id1;
				$this->M_ppm_loc_diff->dloc_pg_id2 = $program_id2;
				foreach ($data as $type => $detail) {
					if($type != "header"){
						if($type == "added"){
							$this->M_ppm_loc_diff->dloc_type = 1;
						}else if($type == "same"){
							$this->M_ppm_loc_diff->dloc_type = 2;
						}else if($type == "modified"){
							$this->M_ppm_loc_diff->dloc_type = 3;
						}else if($type == "removed"){
							$this->M_ppm_loc_diff->dloc_type = 4;
						}
						foreach($detail as $language => $data){
							$this->M_ppm_loc_diff->dloc_language = $language;
							$this->M_ppm_loc_diff->dloc_num_files = $data->nFiles;
							$this->M_ppm_loc_diff->dloc_loc = $data->code;
							$this->M_ppm_loc_diff->dloc_comment = $data->comment;
							$this->M_ppm_loc_diff->dloc_blank = $data->blank;
							$this->M_ppm_loc_diff->InsertLOCDiff();
						}
					}
				}
			}
		}

		function calculate_diff_programfile_not_save(){
			$pg_id1 = $this->input->post("pg_id_before");
			$pg_id2 = $this->input->post("pg_id");
			if(isset($pg_id1) && isset($pg_id2)){
				$program_id1 = $pg_id1;
				$program_id2 = $pg_id2;
				$userid = $this->session->userdata('UsLogin');
				$path_file = '/var/www/upload/ppms';
				$path_program1 = $path_file."/".$userid."/".$program_id1;
				$path_program2 = $path_file."/".$userid."/".$program_id2;
				$path_cloc = '/home/oppmsuser';
				$command = "perl ".$path_cloc."/cloc-1.72.pl --json --diff ".$path_program1." ".$path_program2;
				$result = shell_exec($command);
				echo $result;
			}
		}
		//########################################################
		/*--------------------------------------
			Function Name : EditStatusProgram
			Creator : Anupun Suwankornkij
			Last Edit By : Mongkon Niyomrattana
			Last Update : 6/11/2558
			Role : For change status program
			References : -
			Variable : -
		---------------------------------------*/
		function EditStatusProgram($id_program,$status){
			$this->M_ppm_program->pg_id = $id_program;
			$this->M_ppm_program->pg_pgs_id = $status;
			$this->M_ppm_program->UpdateStatusProgram();
			if($status == 2){
				redirect('OPPMS/stopwatch/tools/'.$id_program);
			}else if($status ==3){
				$this->M_ppm_summary->sum_pg_id = $id_program;
				$data1 = $this->M_ppm_summary->SelectSummaryByPg_id()->result();
				$this->M_ppm_summary->sum_pj_id = $data1[0]->pj_id;
				$data2 = $this->M_ppm_summary->SelectCountByPg_id()->result();
				$before_program = $this->M_ppm_summary->GetBeforeProgramByProgramId()->row();
				$sum_data = array();
				if($before_program->pg_id == NULL){
					foreach($data1 as $index => $row){
						$sum_data[$row->phs_id] = array(
								"time_total" => $row->total,
								"num_inject" => 0,
								"num_remove" => 0
						);
					}
					foreach($data2 as $index => $row){
						$sum_data[$row->phs_id]["num_inject"]= $row->num_inject;
						$sum_data[$row->phs_id]["num_remove"]= $row->num_remove;
					}

					foreach($sum_data as $index =>$row){
						$this->M_ppm_summary->sum_phs_id = $index;
						$this->M_ppm_summary->sum_time = $row["time_total"];
						$this->M_ppm_summary->sum_inject = $row["num_inject"];
						$this->M_ppm_summary->sum_remove = $row["num_remove"];
						$this->M_ppm_summary->sum_time_todate = "00:00:00";
						$this->M_ppm_summary->sum_inject_todate = 0;
						$this->M_ppm_summary->sum_remove_todate = 0;
						$this->M_ppm_summary->InsertSummary();
					}
				}else{
					$data4 = $this->M_ppm_summary->GetBeforeSummaryByProgramId($before_program->pg_id)->result();
					foreach($data1 as $index => $row){
						$sum_data[$row->phs_id] = array(
								"time_total" => $row->total,
								"num_inject" => 0,
								"num_remove" => 0,
								"time_total_todate" => "00:00:00",
								"num_inject_todate" => 0,
								"num_remove_todate" => 0
						);
					}
					foreach($data2 as $index => $row){
						$sum_data[$row->phs_id]["num_inject"]= $row->num_inject;
						$sum_data[$row->phs_id]["num_remove"]= $row->num_remove;
					}

					foreach($data4 as $index => $row){
						$sum_data[$row->sum_phs_id]["time_total_todate"]= $row->sum_time_todate;
						$sum_data[$row->sum_phs_id]["num_inject_todate"]= $row->sum_inject_todate;
						$sum_data[$row->sum_phs_id]["num_remove_todate"]= $row->sum_remove_todate;
					}
					foreach($sum_data as $index =>$row){
						$this->M_ppm_summary->sum_phs_id = $index;
						$this->M_ppm_summary->sum_time = $row["time_total"];
						$this->M_ppm_summary->sum_inject = $row["num_inject"];
						$this->M_ppm_summary->sum_remove = $row["num_remove"];
						$this->M_ppm_summary->sum_time_todate = $row["time_total_todate"];
						$this->M_ppm_summary->sum_inject_todate = $row["num_inject_todate"];
						$this->M_ppm_summary->sum_remove_todate = $row["num_remove_todate"];
						$this->M_ppm_summary->InsertSummary();
					}
				}

				$this->M_ppm_summary->UpdateActualTime();
				$this->M_ppm_task->task_pg_id = $id_program;
				$data_task = $this->M_ppm_task->GetTaskForMakeActual()->result();
				$data_sum_task = $this->M_ppm_task->GetTaskSumPhAndAh()->row();
				$this->M_ppm_task->task_cph = 0;
				foreach($data_task as $row){
					$this->M_ppm_task->task_id = $row->task_id;
					$this->M_ppm_task->task_cph += $row->task_ph;
					$this->M_ppm_task->task_pv = number_format((($row->task_ph*100)/$data_sum_task->sum_ph),2,".","");
					$this->M_ppm_task->task_cpv += number_format((($row->task_ph*100)/$data_sum_task->sum_ph),2,".","");
					$this->M_ppm_task->task_ah_decimal =  number_format($row->ah,2,".","");
					$this->M_ppm_task->task_ev =  number_format((($row->ah * 100)/$data_sum_task->sum_ah),2,".","");
					$this->M_ppm_task->task_cev +=  number_format((($row->ah * 100)/$data_sum_task->sum_ah),2,".","");
					$this->M_ppm_task->UpdateActualTask();
				}
				$this->M_ppm_schedule->sch_pg_id = $id_program;
				$data_schedule = $this->M_ppm_schedule->GetScheduleForMakeActual()->result();
				$data_sum_schedule = $this->M_ppm_schedule->GetSumPhAndAh()->row();
				foreach($data_schedule as $row){
					$this->M_ppm_schedule->sch_cph += $row->sch_ph;
					$this->M_ppm_schedule->sch_pv = number_format((($row->sch_ph*100)/$data_sum_schedule->sum_ph),2,".","");
					$this->M_ppm_schedule->sch_cpv += number_format((($row->sch_ph*100)/$data_sum_schedule->sum_ph),2,".","");
					$this->M_ppm_schedule->sch_ah_decimal = number_format($row->ah,2,".","");
					$this->M_ppm_schedule->sch_cah += number_format($row->ah,2,".","");
					$this->M_ppm_schedule->sch_ev = number_format((($row->ah*100)/$data_sum_schedule->sum_ah),2,".","");
					$this->M_ppm_schedule->sch_cev += number_format((($row->ah*100)/$data_sum_schedule->sum_ah),2,".","");
					$this->M_ppm_schedule->sch_id = $row->sch_id;
					$this->M_ppm_schedule->UpdateActualSchedule();
				}
				//cal LOC
				$sum = $this->calculate_programfile($id_program);
				$this->M_ppm_loc->SumLocIntoPsp($sum,$id_program);
				//enc cal LOC
				$program_before = $this->M_ppm_program->GetProgramByProgramId()->row()->pg_pg_id;
				if($program_before != 0){
					$this->calculate_diff_programfile($program_before,$id_program);
					$this->M_ppm_loc->UpdateLocBase($id_program);
				}
				$pg_pspt = $this->M_ppm_program->GetProgramByProgramId()->row()->pspt_id;
				if($pg_pspt == 1 || $pg_pspt == 2){
					redirect('OPPMS/report/myreport/'.$id_program);
				}
				else{
					redirect('OPPMS/Stopwatch/Actual_Parts/'.$id_program);
				}
			}

		}
		//########################################################
		//########################################################
		/*--------------------------------------
			Function Name : set_homework_id
			Creator : Nutchapon Lohitrut
			Last Edit By : Anupun Suwankornkij
			Last Update : 15/09/2558
			Role : For testing program
			References : -
			Variable : -
		---------------------------------------*/
		function Set_Homework_id(){
			$pg_id = $this->input->post('program_id');
			$chw_id = $this->input->post('chw_id');
			$this->M_ppm_program->pg_id = $pg_id;
			$this->M_ppm_program->pg_chw_id = $chw_id;
			$this->M_ppm_program->Update_chw_id();

		}
		//########################################################
		//########################################################
		/*--------------------------------------
			Function Name : Test
			Creator : Anupun Suwankornkij
			Last Edit By : Anupun Suwankornkij
			Last Update : 15/09/2558
			Role : For testing program
			References : -
			Variable : -
		---------------------------------------*/
		function Test(){
				$test = array();
				$index=0;
				for($x=0;$x<5;$x++){
					array_push ($test,$x);
					//$bank = array("name" =>$test);
				}
				$bank = array("name" =>$test);
			print_r($bank);
		}
		//########################################################
	}
?>
