<?php
	include_once('Oppms_controller.php');
	class Chart extends OPPMs_Controller {
		
		function __construct() {
			parent::__construct();
			$this->load->model('OPPMS/m_ppm_program');		
			$this->load->model('OPPMS/m_ppm_summary_report');	
			$this->load->model('OPPMS/m_ppm_phase');	
		}
		
		function index($id_project){
			$this->m_ppm_summary_report->pg_pj_id=$id_project;
			$data['Summary_program'] = $this->m_ppm_summary_report->GetProgramById_Status()->result();
			$data['Time_compile'] = $this->m_ppm_summary_report->GetProgramById_time_compile()->result();
			$data['Time_test'] = $this->m_ppm_summary_report->GetProgramById_time_test()->result();
			$data['Yiled'] = $this->m_ppm_summary_report->GetYield()->result();
			$data['DCKL'] = $this->m_ppm_summary_report->GetCompileDefectDensity()->result();
			$data['DTKL'] = $this->m_ppm_summary_report->GetTestDefectDensity()->result();
			$data['Ratio'] = $this->m_ppm_summary_report->GetAppraisaltoFailureRatio()->result();
			$data['phase'] = $this->m_ppm_phase->GetAllPhase_name()->result();
			$data['id'] = $id_project;		
			//echo json_encode($data);
			$this->output('OPPMS/summary/v_chart',$data);
		}
		
		function Actual(){
			$data['Summary_program'] = $this->m_ppm_summary_report->GetAllSummary_Actual_time()->result();
			$Summary_program = $this->m_ppm_summary_report->GetAllSummary_Actual_time()->result();
			//echo json_encode($Summary_program);
			$this->output('OPPMS/gobtest/v_chart_sum',$data);
		}
	 
		function service_yeild(){
			$id_project  = $this->input->post('program_id');
			$this->m_ppm_summary_report->Phase_start  = $this->input->post('start_phase');
			$this->m_ppm_summary_report->Phase_stop  = $this->input->post('stop_phase');
			$this->m_ppm_summary_report->pg_pj_id = $id_project;
			$Yiled = $this->m_ppm_summary_report->GetYield_service()->result();
			$set_obj = array();
			
			foreach($Yiled as $index => $row){
				$b=array(
				"name" => $row->name,
				"y" => floatval($row->y)
				);
				array_push($set_obj,$b);
		
			}
		
		echo json_encode($set_obj);
		}
		
		function export_summary_pdf($id_project){
			$this->m_ppm_summary_report->pg_pj_id=$id_project;
			$data['Summary_program'] = $this->m_ppm_summary_report->GetProgramById_Status()->result();
			$data['Time_compile'] = $this->m_ppm_summary_report->GetProgramById_time_compile()->result();
			$data['Time_test'] = $this->m_ppm_summary_report->GetProgramById_time_test()->result();
			$data['Yiled'] = $this->m_ppm_summary_report->GetYield()->result();
			$data['DCKL'] = $this->m_ppm_summary_report->GetCompileDefectDensity()->result();
			$data['DTKL'] = $this->m_ppm_summary_report->GetTestDefectDensity()->result();
			$data['Ratio'] = $this->m_ppm_summary_report->GetAppraisaltoFailureRatio()->result();
			$data['phase'] = $this->m_ppm_phase->GetAllPhase_name()->result();
			$data['id'] = $id_project;		
			//echo json_encode($data);
			echo $html = $this->load->view('OPPMS/dashborad/v_summary_report_pdf',$data);
		}
		
		function index2(){
			$this->output("OPPMS/summary/v_chart");
		}
		
	}
?>