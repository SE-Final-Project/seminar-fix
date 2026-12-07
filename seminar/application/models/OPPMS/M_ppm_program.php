<?php
	/*
		Description for Model : Command for ppm_program
		Last Update By : Anupun Suwankornkij
		Last Update : 10/11/2558
	*/
?>
<?php
	include_once("Da_ppm_program.php");
	class M_ppm_program extends Da_ppm_program {
		//########################################################
		/*--------------------------------------
			Function Name : GetProgramByProgramId
			Creator : Pakkaphon Phongpadit
			Last Edit By : -
			Last Update : 22/09/2558
			Role : Get data program ,using id program check
			References : 1.Stopwatch
						 2.Report
			Variable :
		---------------------------------------*/
		public function GetProgramByProgramId(){
			$sql = 	"SELECT pg_id,pg_name,pspt_id,pspt_name,pj_id,pj_name,date_format(pg_date,'%d-%m-%Y') as date_start,pg_pg_id
					 FROM ".$this->oppms->database.".ppm_program
					 INNER JOIN ".$this->oppms->database.".ppm_psp_type ON pg_pspt_id = pspt_id
					 INNER JOIN ".$this->oppms->database.".ppm_project ON pg_pj_id = pj_id
					 WHERE pg_id = ?";
				return $this->oppms->query($sql,array($this->pg_id));
		}
		//########################################################

		//########################################################
		/*--------------------------------------
			Function Name : GetProgramById
			Creator : Anupun Suwankornkij
			Last Edit By : Anupun Suwankornkij
			Last Update : 06/09/2558
			Role : Get data program follow id project and id user
			References : 1.Program
			Variable : -
		---------------------------------------*/
		public function GetProgramById(){
			$sql = "SELECT * FROM ".$this->oppms->database.".ppm_program
					INNER JOIN ".$this->oppms->database.".ppm_project ON pj_id = pg_pj_id
					INNER JOIN ".$this->oppms->database.".ppm_psp_type ON pg_pspt_id = pspt_id
					INNER JOIN ".$this->oppms->database.".ppm_program_status ON pg_pgs_id = pgs_id
					WHERE pg_pj_id = ? and pj_std_id = ?";
			return $this->oppms->query($sql,array($this->pg_pj_id,$this->session->userdata('UsLogin')));
		}
		//########################################################






		//########################################################
		/*--------------------------------------
			Function Name : GetTypePsp
			Creator : Adisorn Ponjaroenrat
			Last Edit By : Anupun Suwankornkij
			Last Update : 09/09/2558
			Role : Get data type of psp
			References : 1.Program
			Variable : -
		---------------------------------------*/
		public function GetTypePsp(){
			$sql = "SELECT * FROM ".$this->oppms->database.".ppm_psp_type
					ORDER BY pspt_seq ASC";
			return $this->oppms->query($sql,array());
		}
		//########################################################

		//########################################################
		/*--------------------------------------
			Function Name : GetTypeTemplate
			Creator : Anupun Suwankornkij
			Last Edit By : Anupun Suwankornkij
			Last Update : 08/09/2558
			Role : Get data All Template
			References : 1.Program
			Variable : -
		---------------------------------------*/
		public function GetTypeTemplate() {
			$sql = "SELECT * FROM ".$this->oppms->database.".ppm_templates
					ORDER BY tmp_seq";
			return $this->oppms->query($sql,array());
		}
		//########################################################

		//########################################################
		/*--------------------------------------
			Function Name : GetProgramTemplate
			Creator : Anupun Suwankornkij
			Last Edit By : Anupun Suwankornkij
			Last Update : 10/09/2558
			Role : Get data program by type id template
			References : 1.Program
			Variable : -
		---------------------------------------*/
		public function GetProgramTemplate() {
			$sql = "SELECT * FROM ".$this->oppms->database.".ppm_template_psp
					INNER JOIN ppm_psp_type ON pspt_id = tmps_pspt_id
					WHERE tmps_tmp_id = ?
					ORDER BY tmps_seq";
			return $this->oppms->query($sql,array($this->tmp_id));
		}
		//########################################################

		//########################################################
		/*--------------------------------------
			Function Name : CheckStatusProgram
			Creator : Adisorn Ponjaroenrat
			Last Edit By : Anupun Suwankornkij
			Last Update : 29/10/2558
			Role : Get data for check status of program
			References : 1.Estimate
			Variable : -
		---------------------------------------*/
		public function CheckStatusProgram() {
			$sql = "SELECT pg_pgs_id FROM ".$this->oppms->database.".ppm_program
					WHERE pg_id = ?";
			return $this->oppms->query($sql,array($this->pg_id));
		}
		//########################################################

		//########################################################
		/*--------------------------------------
			Function Name : CheckPspProgram
			Creator : Adisorn Ponjaroenrat
			Last Edit By : Adisorn Ponjaroenrat
			Last Update : 20/09/2558
			Role : Get type psp by id program
			References : controller c_sendhw/ShowSentHomework
			Variable : -
		---------------------------------------*/
		public function CheckPspProgram() {
			$sql = "SELECT pg_pspt_id FROM ".$this->oppms->database.".ppm_program
			WHERE pg_id = ?";
			return $this->oppms->query($sql,array($this->pg_pspt_id));
		}
		//########################################################


		//########################################################
		/*--------------------------------------
			Function Name : GetUserByProgram
			Creator : Anupun Suwankornkij
			Last Edit By : Anupun Suwankornkij
			Last Update : 29/10/2558
			Role : checkuser for program
			References : oppms_controller
			Variable : -
		---------------------------------------*/
		public function GetUserByProgram() {
			$sql = "SELECT pj_std_id FROM ".$this->oppms->database.".ppm_project
			INNER JOIN ".$this->oppms->database.".ppm_program
			ON pj_id = pg_pj_id
			WHERE pg_id = ?";
			return $this->oppms->query($sql,array($this->pg_id));
		}
		//########################################################

		//########################################################
		/*--------------------------------------
			Function Name : GetBeforeProgramByProgramId
			Creator : Pakkaphon Phongpadit
			Last Edit By : Anupun Suwankornkij
			Last Update : 06/11/2558
			Role : Get before Program 1 row by id program
			References : 1.Estimate
			Variable : -
		---------------------------------------*/
		function GetBeforeProgramByProgramId(){
			$sql = "SELECT pg_id FROM ".$this->oppms->database.". ppm_program
					WHERE pg_pj_id = ? AND pg_id < ?
					ORDER BY pg_id DESC
					LIMIT 1";
			return $this->oppms->query($sql,array($this->pg_pj_id,$this->pg_id));
		}
		//########################################################

		########################################################
		/*--------------------------------------
			Function Name : GetProjectByProgramId
			Creator : Anupun Suwankornkij
			Last Edit By : Anupun Suwankornkij
			Last Update : 06/11/2558
			Role :  Get data project by id program
			References : 1.Estimate
			Variable : -
		---------------------------------------*/
		function GetProjectByProgramId(){
			$sql = "SELECT pg_pj_id FROM ".$this->oppms->database.".ppm_program
					WHERE pg_id = ?";
			return $this->oppms->query($sql,array($this->pg_id));
		}
		//########################################################

		//########################################################
		/*--------------------------------------
			Function Name : GetDetailProgramByProgramId
			Creator : Anupun Suwankornkij
			Last Edit By : -
			Last Update : 06/11/2558
			Role : Get data program by id program
			References : 1.Estimate
			Variable : -
		---------------------------------------*/
		public function GetDetailProgramByProgramId(){
			$sql = 	"SELECT *
					 FROM ".$this->oppms->database.".ppm_program
					 WHERE pg_id = ?";
			return $this->oppms->query($sql,array($this->pg_id));
		}
		//########################################################

		//########################################################
		/*--------------------------------------
			Function Name : GetLastPspByProgramId
			Creator : Pakkaphon Phongpadit
			Last Edit By : -
			Last Update : 07/11/2558
			Role : Get data last psp
			References : 1.Program
			Variable : -
		---------------------------------------*/
		public function GetLastPspByProgramId(){
			$sql = 	"SELECT max(pspt_seq) as max_seq FROM ".$this->oppms->database.".ppm_program
					 INNER JOIN ".$this->oppms->database.".ppm_psp_type ON pg_pspt_id = pspt_id
					 WHERE pg_pj_id = ?";
			return $this->oppms->query($sql,array($this->pg_pj_id));
		}
		//########################################################
		
		function Get_program_By_pj_id(){
			$sql = "SELECT * FROM ".$this->oppms->database.".ppm_program
					WHERE pg_pj_id = ?
					ORDER BY pg_id";
			return $this->oppms->query($sql,array($this->pg_pj_id));
		}
		
		function update_sequene_program(){
			$sql = "UPDATE ".$this->oppms->database.".ppm_program
					SET pg_seq_id = ?
					WHERE pg_id = ? ";
			return $this->oppms->query($sql,array($this->pg_seq_id,$this->pg_id));
		}
		
		function update_chw_program(){
			$sql = "UPDATE ".$this->oppms->database.".ppm_program
					SET pg_chw_id = ?
					WHERE pg_id = ? ";
			return $this->oppms->query($sql,array($this->pg_chw_id,$this->pg_id));
		}
		
		function Get_chw_program(){
			$sql = "SELECT * FROM ".$this->oppms->database.".ppm_program 
						INNER JOIN ppm_project ON pj_id = pg_pj_id
						INNER JOIN ums_oppmsdb.umuser ON pj_std_id = UsLogin
						INNER JOIN ppm_psp_type ON pg_pspt_id = pspt_id
						WHERE pg_chw_id = ?
					ORDER BY pj_std_id";
			return $this->oppms->query($sql,array($this->pg_chw_id));
		}
		
	}
?>
