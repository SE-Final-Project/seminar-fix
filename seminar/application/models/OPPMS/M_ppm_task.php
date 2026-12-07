<?php
	/*
		Description for Model : Command for ppm_task
		Last Update By : Anupun Suwankornkij
		Last Update : 28/11/2558 
	*/
?>
<?php 
	include_once("Da_ppm_task.php");
	class M_ppm_task extends Da_ppm_task {
		//########################################################
		/*--------------------------------------
			Function Name : GetTaskByProgramId
			Creator : Anupun Suwankornkij
			Last Edit By : -
			Last Update : 28/11/2558
			Role : Get data Task ,using id program check
			References : 1.Planning.
						 	
			Variable : 
		---------------------------------------*/ 
		public function GetTaskByProgramId(){ 
			$sql = 	"SELECT task_name,task_week,task_ph,phs_name
					 FROM ".$this->oppms->database.".ppm_task
					 INNER JOIN ppm_phase ON phs_id = task_phs_id
					 WHERE task_pg_id = ?";
			return $this->oppms->query($sql,array($this->task_pg_id));
		}
		//########################################################
		//########################################################
		/*--------------------------------------
			Function Name : GetTaskByProgramIdAndPhs
			Creator : Pakkaphon Phongpadit
			Last Edit By : -
			Last Update : 28/11/2558
			Role : Get data Task ,using id program check and phase id
			References : 1.Planning.
						 	
			Variable : 
		---------------------------------------*/ 
		public function GetTaskByProgramIdAndPhs(){ 
			$sql = 	"SELECT task_name,task_id
					 FROM ".$this->oppms->database.".ppm_task
					 WHERE task_pg_id = ? AND task_phs_id = ?";
			return $this->oppms->query($sql,array($this->task_pg_id,$this->task_phs_id));
		}
		//########################################################
		
		//########################################################
		/*--------------------------------------
			Function Name : GetTaskByProgramIdAndPhs
			Creator : Pakkaphon Phongpadit
			Last Edit By : -
			Last Update : 1/12/2558
			Role : Get data Task ,using id program check and phase id
			References : 1.Program.
						 	
			Variable : 
		---------------------------------------*/ 
		function GetSeqTaskByPg(){
			$sql = 	"SELECT COALESCE(max(task_seq),0) as seq
					 FROM ".$this->oppms->database.".ppm_task
					 WHERE task_pg_id = ?";
			return $this->oppms->query($sql,array($this->task_pg_id));
		}
		//########################################################
		
		//########################################################
		/*--------------------------------------
			Function Name : GetTaskByProgramIdAndPhs
			Creator : Pakkaphon Phongpadit
			Last Edit By : -
			Last Update : 1/12/2558
			Role : Get data Task ,using id program check and phase id
			References : 1.Program.
						 	
			Variable : 
		---------------------------------------*/ 
		function GetTaskForMakeActual(){
			$sql = "SELECT task_id,task_ph,DATE_FORMAT(task_ah,'%k')+(DATE_FORMAT(task_ah,'%i')/60) as ah 
					FROM ".$this->oppms_db.".ppm_task 
					WHERE task_pg_id = ?
					ORDER BY task_seq";
			return $this->oppms->query($sql,array($this->task_pg_id));
		}
		//########################################################
		
		//########################################################
		/*--------------------------------------
			Function Name : GetTaskSumPhAndAh
			Creator : Pakkaphon Phongpadit
			Last Edit By : -
			Last Update : 1/12/2558
			Role : Get data Task ,using id program check and phase id
			References : 1.Program.
						 	
			Variable : 
		---------------------------------------*/ 
		function GetTaskSumPhAndAh(){
			$sql = "SELECT sum(task_ph) as sum_ph,sum(DATE_FORMAT(task_ah,'%k')+(DATE_FORMAT(task_ah,'%i')/60)) as sum_ah 
					FROM ".$this->oppms_db.".ppm_task 
					WHERE task_pg_id = ?";
			return $this->oppms->query($sql,array($this->task_pg_id));
		}
		//########################################################
	}
?>