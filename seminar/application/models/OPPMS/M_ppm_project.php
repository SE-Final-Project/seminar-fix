<?php
	/*
		Description for Controller/Model/View : Model สำหรับตาราง Da_ppm_project
		Last Update By : Anupun Suwankornkij
		Last Update : 29/10/2558
	*/
?>
<?php
	include_once("Da_ppm_project.php");
	class M_ppm_project extends Da_ppm_project {
		//########################################################
		/*--------------------------------------
			Function Name : __construct
			Creator : Pakkaphon Phongpadit
			Last Edit By : Pakkaphon Phongpadit
			Last Update : 27/08/2558
			Role : Get data project by UsLogin
			References : 1.Project
			Variable : -
		---------------------------------------*/
		public function SelectProjectByUsLogin(){
			$sql = "SELECT pj_id,pj_name,pj_date,pjt_id,pj_pgt_id
					FROM ".$this->oppms->database.".ppm_project
					INNER JOIN ".$this->oppms->database.".ppm_project_type ON pj_pjt_id=pjt_id
					WHERE pj_std_id = ?";
			return $this->oppms->query($sql,array($this->session->userdata('UsLogin')));
		}

		//########################################################
		/*--------------------------------------
			Function Name : GetUserByProject
			Creator : Anupun Suwankornkij
			Last Edit By : Anupun Suwankornkij
			Last Update : 29/10/2558
			Role : checkuser for project
			References : oppms_controller
			Variable : $sql มีไว้เก็บคำสั่ง sql
		---------------------------------------*/
		public function GetUserByProject() {
			$sql = "SELECT pj_std_id FROM ".$this->oppms->database.".ppm_project
			WHERE pj_id = ?";
			return $this->oppms->query($sql,array($this->pj_id));
		}
		//########################################################
		
		//########################################################
		/*--------------------------------------
			Function Name : Get_opt_project
			Creator : Nutchapon Lohitrut
			Last Edit By : 
			Last Update : 31/03/2560
			Role : 
			References : oppms_controller
			Variable : $sql มีไว้เก็บคำสั่ง sql
		---------------------------------------*/
		public function Get_opt_project() {
			$sql = "SELECT * FROM ".$this->oppms->database.".ppm_project
			WHERE pj_std_id = ?";
			return $this->oppms->query($sql,array($this->pj_std_id));
		}
		//########################################################
		
		//########################################################
		public function Get_all_project() {
			$sql = "SELECT * FROM ".$this->oppms->database.".ppm_project ORDER BY pj_id";
			
			return $this->oppms->query($sql);
		}
		
		public function Get_id_project() {
			$sql = "SELECT pj_id FROM ".$this->oppms->database.".ppm_project ORDER BY pj_id";
			
			return $this->oppms->query($sql);
		}
		//########################################################
		public function Get_all_project_seq($id) {
			/* $sql = "SELECT * FROM ".$this->oppms->database.".ppm_project INNER JOIN ppm_program ON pj_id = pg_pj_id INNER JOIN ppm_psp ON pg_id = psp_pg_id
					WHERE pj_name LIKE 'คลังสินค้า' AND pg_seq_id = ".$id." AND pj_std_id LIKE '58160%' ORDER BY pj_std_id"; */
					
			$sql = "SELECT * FROM ".$this->oppms->database.".ppm_project INNER JOIN ppm_program ON pj_id = pg_pj_id INNER JOIN ppm_psp ON pg_id = psp_pg_id
					WHERE pj_name LIKE 'คลังสินค้า' AND pg_chw_id = 3 AND pj_std_id LIKE '58160%' ORDER BY pj_std_id";
			
			return $this->oppms->query($sql);
		}
		//########################################################
	}
?>
