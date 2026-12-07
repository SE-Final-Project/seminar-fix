<?php
	/*
	Description for Model : Command for ppm_summary
	Last Update By : Pakkaphon Phongpadit
	Last Update : 
	*/
	
	include_once('Oppms_model.php');
	class Da_ppm_summary extends OPPMS_Model {
		public $sum_pj_id;
		public $sum_pg_id;
		public $sum_phs_id;
		public $sum_time;
		public $sum_inject;
		public $sum_remove;
		//########################################################
		/*--------------------------------------
		Function Name : InsertSummary
		Creator : Mongkon Niyomrattana
		Last Edit By : -
		Last Update : -
		Role : Add summary into database ppm_summary
		References : 1.Program
		Variable : -
		---------------------------------------*/ 		
		function InsertSummary(){
			$sql = "INSERT INTO ".$this->oppms_db.".ppm_summary(sum_pj_id,sum_pg_id,sum_phs_id,sum_time,sum_inject,sum_remove,sum_time_todate,sum_inject_todate,sum_remove_todate) 
					VALUES (?,?,?,?,?,?,SEC_TO_TIME(TIME_TO_SEC(?)+TIME_TO_SEC(?)),(?+?),(?+?))
			";
			$this->oppms->query($sql,array($this->sum_pj_id,$this->sum_pg_id,$this->sum_phs_id,$this->sum_time,$this->sum_inject,$this->sum_remove,$this->sum_time_todate,$this->sum_time,$this->sum_inject_todate,$this->sum_inject,$this->sum_remove_todate,$this->sum_remove));
		}
		//########################################################
		
		//########################################################
		/*--------------------------------------
		Function Name : UpdateActualTime
		Creator : Pakkaphon Phongpadit
		Last Edit By : -
		Last Update : -
		Role : Edit : Edit actual by id program
		References : 1.Program
		Variable : -
		---------------------------------------*/ 		
		function UpdateActualTime(){
			$sql = "UPDATE ".$this->oppms_db.".ppm_psp SET
					psp_time_a = (SELECT SEC_TO_TIME(sum(TIME_TO_SEC(timl_delta))) as total FROM ppm_time_log WHERE timl_pg_id = ?)
					WHERE psp_pg_id = ?";
			$this->oppms->query($sql,array($this->sum_pg_id,$this->sum_pg_id));
		}
		//########################################################
		
	}
?>