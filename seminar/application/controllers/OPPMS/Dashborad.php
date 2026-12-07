<?php 
	/*
		Description for Controller/Model/View :
		Last Update By : Nutchapon Lohitrut
		Last Update : 10/09/2558 
	*/
?>
<?php
	include_once('Oppms_controller.php');
	class Dashborad extends OPPMs_Controller {
		//########################################################
		/*--------------------------------------
			Funtion Name : __construct
			Creater : Nutchapon Lohitrut
			Last Edit By : Nutchapon Lohitrut
			Last Update : 10/09/2558
			Role : ༧٠contruct ÍǠProgram
			Referent : -
			Variable : -
		---------------------------------------*/ 
		function __construct() {
			parent::__construct();
			$this->load->model('OPPMS/M_ppm_create_homework');			
			$this->load->model('OPPMS/Da_ppm_create_homework');	
			$this->load->model('OPPMS/Da_ppm_student_year');
			$this->load->model('OPPMS/M_ppm_student_year');
			$this->load->model('OPPMS/M_ppm_student_section');
			$this->load->model('OPPMS/Da_ppm_student_section');
			$this->load->model('OPPMS/M_ppm_homework');
			$this->load->model('OPPMS/M_ppm_dashborad');
			$this->load->model('OPPMS/M_ppm_defect_type');
			$this->load->model('OPPMS/M_ppm_summary_report');
			$this->load->model('OPPMS/M_ppm_phase');
			$this->load->model('OPPMS/M_ppm_group');
			$this->load->model('OPPMS/M_ppm_project');
			$this->load->model('OPPMS/M_ppm_psp_type');
			
		}
		
		function index(){
			$this->output('OPPMS/dashborad/v_index');
		}
		
		function index_2(){
			$data['dfl_name'] = $this->M_ppm_defect_type->GetAllDefectTypeNonResult()->result();
			$data['hw'] = $this->M_ppm_group->Get_all()->result();
			$this->output('OPPMS/dashborad/v_dashborad',$data);
		}
		
		function rp_show_week(){
			$this->M_ppm_dashborad->pj_grp_id = $this->input->post('grp_id');
			$this->M_ppm_dashborad->pg_pspt_id = $this->input->post('opt_pspt');
			
			$data['Summary_program'] = $this->M_ppm_dashborad->GetVersus_Time_actual()->result();
			$data['AVG_time_a'] = $this->M_ppm_dashborad->GetAVGVersus_Time_actual()->row();
			// $data['Def_desc'] = $this->m_ppm_dashborad->GetDefect_Versus()->row();
			
			echo $this->load->view('OPPMS/dashborad/v_report_show_week',$data);
		}
		
		// create Nutchapon 12092017
		function rp_week(){
			$data['hw'] = $this->M_ppm_group->Get_all()->result();
			$data['opt_pspt'] = $this->M_ppm_psp_type->GetAllPsp()->result();
			//echo json_encode($data);
			$this->output('OPPMS/dashborad/v_report_week',$data);
		}
		
		function Get_time_summary_report(){
			/* $hw = $this->M_ppm_create_homework->GetHomework()->result();
			$hw_list = array();
			foreach($hw as $row){
				array_push($hw_list,$row->chw_id);
			} */
			//$data['rs_time'] = $this->M_ppm_summary_report->Get_Time_Actual_By_Chwid($hw_list);
			$this->M_ppm_dashborad->pj_grp_id = $this->input->post('grp_id');
			$data['rs_time'] = $this->M_ppm_dashborad->GetSummaryTimeActual()->result();
			echo json_encode($data);
			
		}
		
		function Get_size_summary_report(){
			$this->M_ppm_dashborad->pj_grp_id = $this->input->post('grp_id');
			$data['rs_size'] = $this->M_ppm_dashborad->GetSummarySizeActual()->result(); 
			echo json_encode($data);
		}
		
		function Get_defect_summary_report(){
			/* $hw = $this->M_ppm_create_homework->GetHomework()->result();
			$hw_list = array();
			foreach($hw as $row){
				array_push($hw_list,$row->chw_id);
			} */
			$this->M_ppm_dashborad->pj_grp_id = $this->input->post('grp_id');
			$data['rs_dfl'] = $this->M_ppm_dashborad->GetSummaryDefectActual()->result();
			
			$data['dfl_name'] = $this->M_ppm_defect_type->GetAllDefectTypeNonResult()->result();
			echo json_encode($data);
		}
		function Get_time_compile_avg(){
			$this->M_ppm_dashborad->pj_grp_id = $this->input->post('grp_id');
			//$this->M_ppm_dashborad->pj_grp_id =1;
			$data['rs_time_compile'] = $this->M_ppm_dashborad->GetTimeCompile_avg()->result(); 
			echo json_encode($data);
		}
		function Get_time_test_avg(){
			$this->M_ppm_dashborad->pj_grp_id = $this->input->post('grp_id');
			//$this->M_ppm_dashborad->pj_grp_id =1;
			$data['rs_time_test'] = $this->M_ppm_dashborad->GetTimeTest_avg()->result(); 
			echo json_encode($data);
		}
		
		function Get_AppraisaltoFailureRatio(){
			$this->M_ppm_dashborad->pj_grp_id = $this->input->post('grp_id');
			$data['rs_afr'] = $this->M_ppm_dashborad->GetAppraisaltoFailureRatio()->result(); 
			echo json_encode($data);
		}
		
		
		//**************************************************************************************************************************************************************************
		function dash_person(){
			
			$this->output('OPPMS/dashborad/v_dashborad_person');
			//$this->load->view('OPPMS/teacher/v_dashborad');
		}
	
		
		function get_opt_project(){
			$this->load->model('OPPMS/M_ppm_project');
			$std_id = $this->input->post('std_id');
			$this->M_ppm_project->pj_std_id = $std_id;
			$data = $this->M_ppm_project->Get_opt_project()->result();
			echo json_encode($data);
		}
		
		
		function get_data_info(){
			$std_id = $this->input->post('std_id');
			$pj_id = $this->input->post('pj_id');		
			$this->M_ppm_dashborad->pj_std_id = $std_id;
			$this->M_ppm_dashborad->pj_id = $pj_id;
			$data = $this->M_ppm_dashborad->Get_info()->result();
			echo json_encode($data);
		}
		
		function Get_time_summary(){
			$std_id = $this->input->post('std_id');
			$pj_id = $this->input->post('pj_id');	
			
			$this->M_ppm_dashborad->pj_std_id = $std_id;
			$this->M_ppm_dashborad->pj_id = $pj_id;
			
			$data['Summary_program'] = $this->M_ppm_dashborad->Get_Time()->result();
			$data['phase'] = $this->M_ppm_phase->GetAllPhase_name()->result();
			
			echo json_encode($data);
		}
		
		function Get_time_actual(){
			$std_id = $this->input->post('std_id');
			$pj_id = $this->input->post('pj_id');	
			$this->M_ppm_dashborad->pj_std_id = $std_id;
			$this->M_ppm_dashborad->pj_id = $pj_id;
			$data['phs_name'] = $this->M_ppm_phase->GetAllPhase_name()->result();
			$data['time'] = $this->M_ppm_dashborad->Get_time_summary()->result();
		//	$data['rs_time'] = $this->M_ppm_dashborad->GetSummaryTimeActual()->result();
			echo json_encode($data);
		}
		
		function Get_defect_actual(){
			$std_id = $this->input->post('std_id');
			$pj_id = $this->input->post('pj_id');	
			$this->M_ppm_dashborad->pj_std_id = $std_id;
			$this->M_ppm_dashborad->pj_id = $pj_id;
			$data['dfl_name'] = $this->M_ppm_defect_type->GetAllDefectTypeNonResult()->result();
			$data['dfl'] = $this->M_ppm_dashborad->Get_defect_summary()->result();
			
			echo json_encode($data);
		}
		
		function Get_time_compile(){
			$std_id = $this->input->post('std_id');
			$pj_id = $this->input->post('pj_id');	
			$this->M_ppm_dashborad->pj_std_id = $std_id;
			$this->M_ppm_dashborad->pj_id = $pj_id;
			$data['Time_compile'] = $this->M_ppm_dashborad->GetProgramById_time_compile()->result();
			echo json_encode($data);
		}
		
		function Get_time_test(){
			$std_id = $this->input->post('std_id');
			$pj_id = $this->input->post('pj_id');	
			$this->M_ppm_dashborad->pj_std_id = $std_id;
			$this->M_ppm_dashborad->pj_id = $pj_id;
			$data['Time_test'] = $this->M_ppm_dashborad->GetProgramById_time_test()->result();
			echo json_encode($data);
		}
		
		function Get_LOC_per_HOUR(){
			$std_id = $this->input->post('std_id');
			$pj_id = $this->input->post('pj_id');	
			$this->M_ppm_dashborad->pj_std_id = $std_id;
			$this->M_ppm_dashborad->pj_id = $pj_id;
			$data['rs_locperhr'] = $this->M_ppm_dashborad->GetLocHour()->result();
			echo json_encode($data);
		}
		
		
		
	}
?>