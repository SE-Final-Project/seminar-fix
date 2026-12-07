<?php 
	/*
		Description for Model : Model for command database ppm_time_log
		Last Update By : Anupun Suwankornkij
		Last Update : 16/09/2558 
	*/
?>
<?php
	include_once('Oppms_model.php');
	class Da_ppm_time_log extends OPPMS_Model {
		public $timl_id;
		public $timl_start;
		public $timl_stop;
		public $timl_interp;
		public $timl_delta;
		public $timl_desc;
		public $timl_phs_id;
		public $timl_pg_id;
		public $timl_task_id;

		//########################################################
		/*--------------------------------------
			Function Name : UpdateTimelog
			Creator : Anupun Suwankornkij
			Last Edit By : Anupun Suwankornkij
			Last Update : 16/09/2558
			Role : Update timelog from ppm_time_log
			References : 1.Timelog
			Variable : 
		---------------------------------------*/ 
		function UpdateTimelog(){
			$sql = "UPDATE ".$this->oppms->database.".ppm_time_log 
					SET timl_stop = now(),timl_delta = TIMEDIFF(TIMEDIFF(now(),timl_start),timl_interp),timl_status=1,timl_task_id=?
					WHERE timl_id = ? ";
		return $this->oppms->query($sql,array($this->timl_task_id,$this->timl_id));	
		}
		//########################################################

		
		//########################################################
		/*--------------------------------------
			Function Name : InsertTimelog
			Creator : Anupun Suwankornkij
			Last Edit By : Anupun Suwankornkij
			Last Update : 16/09/2558
			Role : Insert timelog from ppm_time_log
			References : 1.Timelog
			Variable : 
		---------------------------------------*/ 
		function InsertTimelog(){
			$sql = "INSERT INTO ".$this->oppms->database.".ppm_time_log(timl_start,timl_desc,timl_phs_id,timl_pg_id) 
					VALUES (now(),'-',?,?)";
			$this->oppms->query($sql,array($this->timl_phs_id,$this->timl_pg_id));
			return $this->oppms->insert_id();//insert_id is function of ci return pk this function after insert
		}
		//########################################################
		
		//########################################################
		/*--------------------------------------
			Function Name : UpdateDescTimelog
			Creator : Anupun Suwankornkij
			Last Edit By : Anupun Suwankornkij
			Last Update : 16/09/2558
			Role : Update description time log 
			References : 1.Timelog
			Variable : 
		---------------------------------------*/ 
		function UpdateDescTimelog(){
			$sql = "UPDATE ".$this->oppms->database.".ppm_time_log 
					SET timl_desc=?
					WHERE timl_id=?";
			$this->oppms->query($sql,array($this->timl_desc,$this->timl_id));
		}
		//########################################################
		
		//########################################################
		/*--------------------------------------
			Function Name : UpdateInteruptTime
			Creator : Pakkaphon Phongpadit
			Last Edit By : -
			Last Update : 16/09/2558
			Role : Update interrupt time when timelog compleate
			References : 1.Timelog
			Variable : 
		---------------------------------------*/ 
		function UpdateInteruptTime(){
			$sql = "UPDATE ".$this->oppms->database.".ppm_time_log 
					SET timl_interp = (SELECT SEC_TO_TIME(sum(TIME_TO_SEC(titp_time))) 
					FROM ppm_timelog_interrupt WHERE titp_timl_id = ?) 
					WHERE timl_id = ?";
			$this->oppms->query($sql,array($this->timl_id,$this->timl_id));
		}
		//########################################################
		
	}
?>