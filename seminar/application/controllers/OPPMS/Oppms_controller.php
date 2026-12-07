<?php
	/*
		Description for Controller : main_controller
		Last Update By : Anupun Suwankornkij
		Last Update : 28/10/2558
	*/
?>
<?php
	include_once(dirname(__FILE__)."/../UMS/UMS_Controller.php");
	class OPPMs_Controller extends UMS_Controller {
		//########################################################
		/*--------------------------------------
			Function Name : __contruct
			Creator : Pakkaphon Phongpadit
			Last Edit By : Pakkaphon Phongpadit
			Last Update : 28/08/2558
			Role : Is contruct of OPPMs_Controller
			References : -
			Variable : -
		---------------------------------------*/
		function __construct() {
			parent::__construct();

		}
		//########################################################

		function index(){
			echo "AppDOSI<br>";
			
		}
		//########################################################
		/*--------------------------------------
			Function Name : connect_oppms
			Creator : Pakkaphon Phongpadit
			Last Edit By : Pakkaphon Phongpadit
			Last Update : 28/08/2558
			Role : Save log connecting
			References : -
			Variable : path_file ตัวแปรชั่วคราว
		---------------------------------------*/
		function connect_oppms(){
			$this->load->model("OPPMS/m_ppm_log_connect");
			$this->m_ppm_log_connect->InsertLogConnect();
			print_r($this->session->all_userdata());
			print_r ($this->session->userdata("GpID"));
			 //redirect("OPPMS/project");
			switch ($this->session->userdata("GpID")) {
				case '550085':
					redirect("OPPMS/project");
					break;
				case '200017':
					redirect("OPPMS/dashborad");
					break;
				case '550086':
					redirect("OPPMS/admin");
					break;
					case '550087':
					redirect("OPPMS/dashborad");
					break;
				default:

					break;
			}

		}
		//########################################################



		//########################################################
		/*--------------------------------------
			Function Name : CheckProgramUser
			Creator : Anupun Suwankornkij
			Last Edit By : Anupun Suwankornkij
			Last Update : 28/10/2558
			Role : Check security
			References : 1.Program
						 2.Estimate
			Variable : path_file ตัวแปรชั่วคราว
		---------------------------------------*/
		function CheckProgramUser($id_program){
			$this->load->model("OPPMS/m_ppm_program");
			$this->m_ppm_program->pg_id=$id_program;
			$user = $this->m_ppm_program->GetUserByProgram()->result();
			if($user[0]->pj_std_id !=$this->session->userdata('UsLogin')){
				redirect("OPPMS/project");
			}
		}
		//########################################################

		//########################################################
		/*--------------------------------------
			Function Name : CheckProjectUser
			Creator : Anupun Suwankornkij
			Last Edit By : Anupun Suwankornkij
			Last Update : 28/10/2558
			Role : Check security
			References : -
			Variable : -
		---------------------------------------*/
		function CheckProjectUser($id_project){
			$this->load->model("OPPMS/m_ppm_project");
			$this->m_ppm_project->pj_id=$id_project;
			$user = $this->m_ppm_project->GetUserByProject()->result();
			if($user[0]->pj_std_id !=$this->session->userdata('UsLogin')){
				redirect("OPPMS/project");
			}
		}
		//########################################################
	}
?>
