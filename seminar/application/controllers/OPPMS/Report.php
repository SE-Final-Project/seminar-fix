<?php
	/*
		Description for Controller/Model/View :
		Last Update By : Pharnuwat Phetampai
		Last Update : 16/09/2558
	*/
?>

<?php
	include_once('Oppms_controller.php');
	class Report extends OPPMs_Controller {

		//########################################################
		/*--------------------------------------
			Function Name : __construct
			Creator : Pharnuwat Phetampai
			Last Edit By : Pharnuwat Phetampai
			Last Update : 16/09/2558
			Role : Is construct of Report
			References : -
			Variable : -
		---------------------------------------*/
		function __construct() {
			parent::__construct();
			$this->load->model('OPPMS/M_ppm_export_time_log');
			$this->load->model('OPPMS/M_ppm_defect_log');
			$this->load->model('OPPMS/M_ppm_program');
			$this->load->model('OPPMS/M_ppm_project_language');
			$this->load->model('OPPMS/M_ppm_mainreport');
			$this->load->model('OPPMS/M_ppm_summary');
			$this->load->model('OPPMS/M_ppm_loc');
			$this->load->model('OPPMS/M_ppm_loc_diff');
		}
		//########################################################

		//########################################################
		/*--------------------------------------
			Function Name : __construct
			Creator : Pharnuwat Phetampai
			Last Edit By : Pharnuwat Phetampai
			Last Update : 16/09/2558
			Role : Export defect log
			References : -
			Variable : -
		---------------------------------------*/
		function ExportDefectLog($id_program){
			$this->M_ppm_program->pg_id = $id_program;
			$checkstatus = $this->M_ppm_program->CheckStatusProgram()->row();

			if ($id_program == NULL ||$checkstatus->pg_pgs_id != 3){
				redirect("OPPMS/project");
			}else{
				$this->CheckProgramUser($id_program);
				//$mpdf = new mPDF("utf-8");
				//$mpdf->SetAutoFont(AUTOFONT_ALL);
				$pg_id = $id_program;
				//----detail
				
				$this->M_ppm_program->pg_id = $id_program;
				$detail = $this->M_ppm_program->GetProgramByProgramId()->row();
				
				//$this->M_ppm_mainreport->pg_id = $pg_id;
				//$detail = $this->M_ppm_mainreport->GetDeteilByProgramId()->row();
				$this->M_ppm_project_language->pl_pj_id = $detail->pj_id;
				$language = $this->M_ppm_project_language->GetAllLanguageByProjectId()->result();
				$data["detail"] = $detail;
				$data["language"] = $language;
				//end detail

				$this->M_ppm_defect_log->dfl_pg_id = $id_program;
				$data["defect"] = $this->M_ppm_defect_log->GetAllDefectLog();
				echo $html = $this->load->view('OPPMS/report/v_report_pdf_defect',$data,true);
				// $mpdf->WriteHTML($html);
				// $mpdf->Output();
			}
		}
		//########################################################

		//########################################################
		/*--------------------------------------
			Function Name : ExportTimeLog
			Creator : Pharnuwat Phetampai
			Last Edit By : Ruksina Prommee
			Last Update : 10/11/2560
			Role : Export time log
			References : -
			Variable : -
		---------------------------------------*/
		function ExportTimeLog($id_program){
		/* 	$html = $this->load->view('OPPMS/gobtest/v_mpdftest',true);
			$mpdf = new mPDF("utf-8");
			$mpdf->SetAutoFont();
			$mpdf->WriteHTML($html);
			$mpdf->Output(); */
			$this->M_ppm_program->pg_id = $id_program;
			$checkstatus = $this->M_ppm_program->CheckStatusProgram()->row();

			if ($id_program == NULL ||$checkstatus->pg_pgs_id != 3){
				redirect("OPPMS/project");
			}else{
				$this->CheckProgramUser($id_program);
				// $mpdf = new mPDF("utf-8");

				$timl_id = $id_program;
				$pg_id = $id_program;

				//----detail
				// $this->M_ppm_mainreport->pg_id = $pg_id; 
				// $detail = $this->M_ppm_mainreport->GetDeteilByProgramId($pg_id)->row();
				// echo $detail;
	
				// $data['pg_id'] = $id_program; start 10112017
	// die;
				$this->M_ppm_program->pg_id = $id_program;
				$detail = $this->M_ppm_program->GetProgramByProgramId()->row();
				
				
				$this->M_ppm_project_language->pl_pj_id = $detail->pj_id;
				$language = $this->M_ppm_project_language->GetAllLanguageByProjectId()->result();
				$data["detail"] = $detail;
				$data["language"] = $language;
				//end detail

				$data["TL"] = $this->M_ppm_export_time_log->GetPdfTimeLog($timl_id);
				$html = $this->load->view('OPPMS/report/v_report_pdf_timelog',$data,true);
				echo $html;
				// $mpdf->WriteHTML($html);
				// $mpdf->Output();
			}
		}
		//########################################################

		//########################################################
		/*--------------------------------------
			Function Name : ExportPdfPlanSum
			Creator : Adisorn Ponjaroenrat
			Last Edit By : Ruksina Prommee
			Last Update : 10/11/2560
			Role : Export Plan Summary
			References : -
			Variable : -
		---------------------------------------*/
		function ExportPdfPlanSum($id_program){
			$this->M_ppm_program->pg_id = $id_program;
			$checkstatus = $this->M_ppm_program->CheckStatusProgram()->row();
			if ($id_program == NULL ||$checkstatus->pg_pgs_id != 3){
				redirect("OPPMS/project");
			}else{
				$this->CheckProgramUser($id_program);
				//$plan_sum_pdf = new mPDF("utf-8");
				//$plan_sum_pdf->SetAutoFont(AUTOFONT_ALL);
				//----detail
				$pg_id = $id_program;
				$this->M_ppm_mainreport->pg_id = $pg_id;
				$this->M_ppm_program->pg_id = $id_program;
				$detail = $this->M_ppm_program->GetProgramByProgramId()->row();
				//$detail = $this->M_ppm_mainreport->GetDeteilByProgramId()->row();
				//$this->M_ppm_project_language->pl_pj_id = $detail->pj_id;
				$language = $this->M_ppm_project_language->GetAllLanguageByProjectId()->result();
				$data["detail"] = $detail;
				$data["language"] = $language;
				//end detail
				$data["time_log"] = $this->M_ppm_summary->GetSummaryByProgramId($pg_id)->result();
				$data["timeplan"] = $this->M_ppm_summary->GettimeestimateByProgramId($pg_id)->row();
				$data["total"] = $this->M_ppm_summary->GetTotalTodateByProgramId($pg_id)->row();
				echo $html = $this->load->view('OPPMS/report/v_report_pdf_plan',$data,true);
				// $plan_sum_pdf->WriteHTML($html);
				// $plan_sum_pdf->Output();
			}

		}
		//########################################################

		//########################################################
		/*--------------------------------------
			Function Name : myreport
			Creator : Chotiros Buncharoen
			Last Edit By : Anupun Suwankornkij
			Last Update : 18/11/2558
			Role : controller all report
			References : -
			Variable : -
		---------------------------------------*/
		function myreport($pg_id){
			$this->M_ppm_program->pg_id=$pg_id;
			$checkstatus = $this->M_ppm_program->CheckStatusProgram()->row();
			/* echo "<pre>";
			echo var_dump($checkstatus);
			echo var_dump($pg_id);
			echo "</pre>";
			die; */
			if (empty($pg_id) ||$checkstatus->pg_pgs_id != 3){
				redirect("OPPMS/project");
			}else{
				$this->CheckProgramUser($pg_id);
				//detail
				$data['pg_id'] = $pg_id;
				$this->M_ppm_program->pg_id = $pg_id;
				$data["detail"] = $this->M_ppm_program->GetProgramByProgramId()->row();
				$this->M_ppm_project_language->pl_pj_id = $data["detail"]->pj_id;
				$data["language"] = $this->M_ppm_project_language->GetAllLanguageByProjectId()->result();
				//
				$estimate = $this->M_ppm_mainreport->GetEstimateByProgramId($pg_id)->row();
				$data['total_actual_time'] = $this->M_ppm_mainreport->GetTotalTimeByProgramId($pg_id)->row();
				$data['total_estimate_time'] = $this->M_ppm_mainreport->GetTotalTimeEstimateByProgramId($pg_id)->row();
				$data["timesec"] = $this->M_ppm_mainreport->Selecttimeperphase($pg_id)->result();

				$data2["Estimate"] = $this->M_ppm_mainreport->GetEstimateSize($pg_id);
				$data2["Loc"] = $this->M_ppm_mainreport->GetLocByProgramId($pg_id);
				$data2["pg_before"] = $data["detail"]->pg_pg_id;
				$data2["detail"] = $data["detail"];
				$data2["avg"] = $this->M_ppm_loc->GetLocPerHr($pg_id)->row();

				if($data2["Estimate"]->row()->psp_loc_e != 0){
					$data2["sizepersent"] = number_format($data2["Estimate"]->row()->psp_loc_a/$data2["Estimate"]->row()->psp_loc_e*100,0, '.', '');
					if($data2["sizepersent"] > 200){
						$data2["sizepersent"] = 0;
					}else if($data2["sizepersent"] > 100){
						$data2["sizepersent"] = 100 - ($data2["sizepersent"]-100);
					}
				}else{
					$data2["sizepersent"] = 0;
				}



				if($data["detail"]->pg_pg_id != 0){
					$this->M_ppm_loc_diff->dloc_pg_id1 =  $data["detail"]->pg_pg_id;
					$this->M_ppm_loc_diff->dloc_pg_id2 =  $data["detail"]->pg_id;
					foreach ($this->M_ppm_loc_diff->GetLanguage()->result() as $key => $value) {
						$this->M_ppm_loc_diff->dloc_language = $value->dloc_language;
						$data2["data_diff_lan"][$value->dloc_language] = $this->M_ppm_loc_diff->GetLocDiff()->result();
					}
				}

				$data["v_size"] = $this->load->view('OPPMS/report/v_report_size',$data2,true);

				$sum =0;
				foreach($data["timesec"] as $row){
					$sum+=$row->timesec;
				}
				$data["timepersent"] = number_format($sum/$estimate->timeest*100,0, '.', '');
				if($data["timepersent"] > 200){
					$data["timepersent"] = 0;
				}else if($data["timepersent"] > 100){
					$data["timepersent"] = 100 - ($data["timepersent"]-100);
				}

				if($data['detail']->pspt_id == 3){
					$data3["part"] =  $this->M_ppm_mainreport->GetPartByProgramId($pg_id);
					$data3["part_reuse"] =  $this->M_ppm_mainreport->GetPartReuseByProgramId($pg_id);
					$data["v_part"] = $this->load->view('OPPMS/report/v_report_part',$data3,true);
					// echo "<pre>";
					// print_r($data3["part_reuse"]->result());
					// echo "</pre>";
					// die;
					// $data4["Schedule"] = $this->M_ppm_mainreport->GetSchedule($pg_id);
					// $data["v_sche"] = $this->load->view('OPPMS/report/v_report_schedule',$data4,true);
					// $data5["Task"] = $this->M_ppm_mainreport->GetTask($pg_id);
					// $data["v_task"] = $this->load->view('OPPMS/report/v_report_task',$data5,true);
				}
				if($data['detail']->pspt_id == 4){
					$data3["part"] =  $this->M_ppm_mainreport->GetPartByProgramId($pg_id);
					$data3["part_reuse"] =  $this->M_ppm_mainreport->GetPartReuseByProgramId($pg_id);
					$data["v_part"] = $this->load->view('OPPMS/report/v_report_part',$data3,true);
					$data4["Schedule"] = $this->M_ppm_mainreport->GetSchedule($pg_id);
					$data["v_sche"] = $this->load->view('OPPMS/report/v_report_schedule',$data4,true);
					$data5["Task"] = $this->M_ppm_mainreport->GetTask($pg_id);
					$data["v_task"] = $this->load->view('OPPMS/report/v_report_task',$data5,true);
				}
				$this->output('OPPMS/report/v_myreport',$data);
			}
		}
		//########################################################
	}
?>
