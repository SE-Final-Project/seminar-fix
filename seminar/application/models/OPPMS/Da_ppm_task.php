<?php
	/*
		Description for Model : Command for ppm_task
		Last Update By : Anupun Suwankornkij
		Last Update : 28/11/2558 
	*/
?>
<?php 
	include_once("Oppms_model.php");
	class Da_ppm_task extends OPPMS_Model {
		public $task_id;
		public $task_name;
		public $task_ph;
		public $task_cph;
		public $task_pv;
		public $task_cpv;
		public $task_week;
		public $task_ah;
		public $task_ah_decimal;
		public $task_aw;
		public $task_ev;
		public $task_cev;
		public $task_pj_id;
		public $task_pg_id;
		public $task_phs_id;
		public $task_seq;
		public $task_sch_id;
		
		//########################################################
		/*--------------------------------------
			Function Name : InsertTask
			Creator : Anupun Suwankornkij
			Last Edit By : -
			Last Update : 28/11/2558
			Role : Edit data of Task
			Referent : 1.Planning
			Variable : -
		---------------------------------------*/ 
		function InsertTask(){ 
			$sql = "INSERT INTO ".$this->oppms->database.".ppm_task(task_name, task_ph, task_week, task_pj_id, task_pg_id, task_phs_id, task_sch_id,task_seq) 
					VALUES (?,?,?,?,?,?,?,?);
					";
			$this->oppms->query($sql,array($this->task_name,$this->task_ph,$this->task_week,$this->task_pj_id,$this->task_pg_id,$this->task_phs_id,$this->task_sch_id,$this->task_seq));
		}
		//########################################################
		
		//########################################################
		/*--------------------------------------
			Function Name : UpdateAhTask
			Creator : Pakkaphon Phongpadit
			Last Edit By : -
			Last Update : 1/12/2558
			Role : Update actual hour task
			Referent : 1.controller timelog.php 
			Variable : -
		---------------------------------------*/ 
		function UpdateAhTask($timl_id){ 
			$sql = "UPDATE ".$this->oppms_db.".ppm_task SET
					task_ah =SEC_TO_TIME(TIME_TO_SEC(task_ah) + (SELECT TIME_TO_SEC(timl_delta) FROM ".$this->oppms_db.".ppm_time_log WHERE timl_id = ".$timl_id."))
					,task_aw = (SELECT sch_week FROM ppm_schedule WHERE (DATE_FORMAT(NOW(),'%Y-%m-%d') BETWEEN sch_date_start AND sch_date_stop )  AND (sch_pg_id = ?) LIMIT 1)
					WHERE task_id = ?";
			$this->oppms->query($sql,array($this->task_pg_id,$this->task_id));
		}
		//########################################################
		
		//########################################################
		/*--------------------------------------
			Function Name : UpdateActualTask
			Creator : Pakkaphon Phongpadit
			Last Edit By : -
			Last Update : 1/12/2558
			Role : Update actual hour task
			Referent : 1.controller program.php 
			Variable : -
		---------------------------------------*/ 
		function UpdateActualTask(){
			$sql = "UPDATE ".$this->oppms_db.".ppm_task 
					SET task_cph = ?,task_pv = ?,task_cpv = ?,task_ah_decimal = ?,task_ev = ?,task_cev = ?
					WHERE task_id = ?";
			$this->oppms->query($sql,array($this->task_cph,$this->task_pv,$this->task_cpv,$this->task_ah_decimal,$this->task_ev,$this->task_cev,$this->task_id));	
		}
		//########################################################
		
	}
?>