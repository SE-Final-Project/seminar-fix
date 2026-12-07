<?php 
	/*
		Description for Controller/Model/View : Controller สำหรับมอดูลจัดการการบ้าน
		Last Update By : Ruksina Prommee
		Last Update : 10/09/2560 
	*/
?>
<?php
	include_once('Oppms_controller.php');
	class Teacher extends OPPMs_Controller {
		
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
			$this->load->model('OPPMS/M_ppm_summary_report');
			$this->load->model('OPPMS/M_ppm_defect_type');
			
		}
		
		//########################################################
	
		//########################################################
		/*--------------------------------------
			Funtion Name : index
			Creater : OoSubaru
			Last Edit By : Nutchapon Lohitrut
			Last Update : 16/09/2558
			Role : แสดงหน้าการบ้านมี
			Referent : -
			Variable : $data คือตัวแปรที่ส่งไปหน้าวิว
		---------------------------------------*/ 
		
		/* function Get_time_actual_summary(){
			$this->M_ppm_summary_report->pg_chw_id = $this->input->post('chw_id');
			$data['rs_time'] = $this->M_ppm_summary_report->Get_Time_Actual_By_Chwid()->result();
			echo json_encode($data);
		} */
	
		
		/* function Get_time_summary(){
			$this->load->model('OPPMS/M_ppm_summary_report');
			$this->load->model('OPPMS/M_ppm_phase');
			$std_id = $this->input->post('std_id');
			$pj_id = $this->input->post('pj_id');	
			$this->M_ppm_summary_report->pj_std_id = $std_id;
			$this->M_ppm_summary_report->pj_id = $pj_id;
			$data['Summary_program'] = $this->M_ppm_summary_report->Get_Time()->result();
			$data['phase'] = $this->M_ppm_phase->GetAllPhase_name()->result();
			echo json_encode($data);
		} */
		 
		
		function c_homework(){
			$this->output('OPPMS/teacher/v_create_homework');
		}
		
		/*
		* position_insert
		* Insert homework in database after form add
		* @input chw_name, chw_detail, chw_date, res_id
		* @output The last insert id (chw_name, chw_date)
		* @author Ruksina Prommee
		* @Create Date 2560-09-10
		*/
		
		function insert_create_homework(){
			
			$chw_name = $this->input->post('subject_hw');
			$chw_detail = $this->input->post('description_homework');
			
			$chw_date = date("Y-m-d");

			$this->Da_ppm_create_homework->chw_name = $chw_name;
			$this->Da_ppm_create_homework->chw_detail = $chw_detail;
			$this->Da_ppm_create_homework->chw_date = $chw_date;
			$this->Da_ppm_create_homework->InsertHomework();
			
			$res_id = $this->M_ppm_homework->GetIdHomework();
			foreach ($res_id->result() as  $value) {
				$id = $value->chw_id;
				
			}
			  $chw_date = fullDateP($chw_date);
			$jsondata = array(
				"hw_id" => $id,
				"hw_date" => $chw_date
			);
			echo json_encode($jsondata);

		}
		
		function index(){
					
			$data['hw'] = $this->M_ppm_create_homework->GetHomework()->result();
			//echo json_encode($data);
			$this->output('OPPMS/teacher/v_homework',$data);
			
		}
		
		function show_student($id){
			$this->load->model('OPPMS/m_ppm_program');
			$this->m_ppm_program->pg_chw_id = $id;
			$data['rs_chw'] = $this->m_ppm_program->Get_chw_program()->result();
			
			$this->output('OPPMS/teacher/v_show_student_send',$data);
		}
		
		
		
		
		
		
	}	
?>
