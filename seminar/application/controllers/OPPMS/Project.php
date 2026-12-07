<?php
	/*
		Description for Controller: for manage project
		Last Update By : Pakkaphon Phongpadit
		Last Update : 10/11/2558
	*/
?>
<?php
	include_once('Oppms_controller.php');
	class Project extends OPPMs_Controller {

		//########################################################
		/*--------------------------------------
			Function Name : __construct
			Creator : Pakkaphon Phongpadit
			Last Edit By : Chotiros Buncharoen
			Last Update : 03/09/2558
			Role : It is construct for Class Project
			References : -
			Variable : -
		---------------------------------------*/
		function __construct() {
			parent::__construct();
			$this->load->model("OPPMS/M_ppm_project");
			$this->load->model("OPPMS/M_ppm_language");
			$this->load->model("OPPMS/M_ppm_project_type");
			$this->load->model("OPPMS/M_ppm_project_language");
			$this->load->model("OPPMS/M_ppm_log_connect");
			$this->load->model("OPPMS/M_ppm_project_program_type");
			$this->load->model("OPPMS/M_ppm_loc");
			$this->load->model("OPPMS/M_ppm_group"); 
		}

		//########################################################
		/*--------------------------------------
			Function Name : index
			Creator : Pakkaphon Phongpadit
			Last Edit By : Chotiros Buncharoen
			Last Update : 03/09/2558
			Role : Function get data project of user, to show in v_manage_project
			References : -
			Variable : 	$temp - temporary data
						$data - data to view
						$temp_arr_language - temporary data for array language
		---------------------------------------*/
		function index(){
			
			$data["language"] = $this->M_ppm_language->GetLanguageByOrderName()->result();
			$data["project_type"] = $this->M_ppm_project_type->GetProjectType()->result();
			$data["project_program_type"] = $this->M_ppm_project_program_type->GetProjectProgramType()->result();
			$temp = $this->M_ppm_project->SelectProjectByUsLogin()->result();
			$temp_arr_this_language = array();
			foreach($temp as $index => $row){
				if($index == 0){
					$temp_pj_id = $row->pj_id;
				}
				if($row->pj_id != $temp_pj_id){
					$temp_pj_id = $row->pj_id;
					$temp_arr_this_language = array();
				}
				//array_push($temp_arr_this_language,$row->lang_name); // array_push() is function in php for add array
				$temp_arr_language = array($row->pj_id => $temp_arr_this_language);
				if($row->pjt_id == 1){
					$data['project'][$row->pj_id] = array(
						"pj_id" => $row->pj_id,
						"name" => $row->pj_name,
						"date" => fullDateP( substr($row->pj_date,0,11)), // fullDateP() method from UMS helper tran date to thai
						"program_type" => $row->pj_pgt_id,
						"language" => $this->M_ppm_loc->GetLanguageByProjectId($row->pj_id)->result()
					);
				}else{
					$data['non_project'][$row->pj_id] = array(
						"name" => $row->pj_name,
						"date" => fullDateP( substr($row->pj_date,0,11)), // fullDateP() method from UMS helper tran date to thai
						"program_type" => $row->pj_pgt_id,
						"language" => $this->M_ppm_loc->GetLanguageByProjectId($row->pj_id)->result()
					);
				}
			}
			$data['logc'] = $this->M_ppm_log_connect->GetLogConnect()->result();
			$data['rs_grp'] = $this->M_ppm_group->Get_all()->result();
			/* echo "<pre>";
			 var_dump($this->M_ppm_project->SelectProjectByUsLogin()->result());
			 var_dump($this->M_ppm_language->GetLanguageByOrderName()->result());
			 var_dump($this->M_ppm_project_type->GetProjectType()->result());
			 var_dump($this->M_ppm_project_program_type->GetProjectProgramType()->result());
			  var_dump($this->M_ppm_log_connect->GetLogConnect()->result());
			   var_dump($this->M_ppm_group->Get_all()->result());
			 echo "</pre>";
			 die;*/
			//echo json_encode($data);
			//die;
			$this->output("OPPMS/project/v_manage_project",$data);
		}
		//########################################################

		//########################################################
		/*--------------------------------------
			Function Name : InsertProject
			Creator : Pakkaphon Phongpadit
			Last Edit By : Chotiros Buncharoen
			Last Update : 03/09/2558
			Role : Get data from ajax v_manage_project and input data to database
			References : v_manage_project in script ajax
			Variable : $date - date format by UMS
		---------------------------------------*/
		function InsertProject(){
			 
			 $this->M_ppm_project->pj_name = $this->input->post("pj_name");  
			 $this->M_ppm_project->pj_pjt_id = $this->input->post("pj_pjt_id"); 
			 $this->M_ppm_project->pj_pgt_id = $this->input->post("pj_pgt_id"); 
			 $this->M_ppm_project->pj_grp_id = $this->input->post("pj_grp_id"); 
			// echo $this->input->post("pj_name")." ".$this->input->post("pj_pjt_id")." ".$this->input->post("pj_pgt_id")." ".$this->input->post("pj_grp_id");
			 $this->M_ppm_project_language->pl_pj_id = $this->M_ppm_project->InsertProject();
		
		//	echo $this->M_ppm_project->oppms->last_query();die;
			// foreach($this->input->post("lang_id") as $row){
			// 	$this->M_ppm_project_language->pl_lang_id = $row;
			// 	$this->M_ppm_project_language->InsertProjectLanguage();
			// }
			$date = fullDateP(date("Y-m-d"));
			$jsondata = array(
				"date"  => $date,
				"pj_id" => $this->M_ppm_project_language->pl_pj_id
			);
			echo json_encode($jsondata); // encode variable to json
			//redirect(base_url('/index.php/OPPMS/Project/index')); 
		}
		//########################################################

		//########################################################
		/*--------------------------------------
			Function Name : EditProject
			Creator : Chotiros Buncharoen
			Last Edit By : Pakkaphon Phongpadit
			Last Update : 28/08/2558
			Role : Edit name project only
			References : v_manage_project in script ajax
			Variable : -
		---------------------------------------*/
		function EditProject(){
			$this->M_ppm_project->pj_id = $this->input->post("pj_id");
			$this->M_ppm_project->pj_name = $this->input->post("pj_name");
			$this->M_ppm_project->UpdateProject();
		}
		//########################################################

		//########################################################
		/*--------------------------------------
			Function Name : DeleteProject
			Creator : Chotiros Buncharoen
			Last Edit By : Pakkaphon Phongpadit
			Last Update : 28/08/2558
			Role : Delete project
			References : v_manage_project in script ajax
			Variable : -
		---------------------------------------*/
		function DeleteProject(){
			$this->M_ppm_project->pj_id = $this->input->post("pj_id");
			$this->M_ppm_project->DeleteProject();
		}
		//########################################################
}

?>
