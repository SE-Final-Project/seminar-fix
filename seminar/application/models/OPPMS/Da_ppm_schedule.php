<?php
	/*
		Description for Model : Command for ppm_schedule
		Last Update By : Anupun Suwankornkij
		Last Update : 28/11/2558 
	*/
?>
<?php 
	include_once("Oppms_model.php");
	class Da_ppm_schedule extends OPPMS_Model {
		public $sch_id;
		public $sch_date;
		public $sch_week;
		public $sch_ph;
		public $sch_cph;
		public $sch_pv;
		public $sch_cpv;
		public $sch_ah;
		public $sch_ah_decimal;
		public $sch_cah;
		public $sch_ev;
		public $sch_cev;
		public $sch_pg_id;
		public $sch_pj_id;
		
		//########################################################
		/*--------------------------------------
			Function Name : InsertSchedule
			Creator : Anupun Suwankornkij
			Last Edit By : -
			Last Update : 28/11/2558
			Role : Edit data of schedule
			Referent : 1.Planning
			Variable : -
		---------------------------------------*/ 
		function InsertSchedule(){ 
			$sql = "INSERT INTO ".$this->oppms->database.".`ppm_schedule`
					(`sch_date_start`,`sch_date_stop`,`sch_week`,`sch_ph`,`sch_pg_id`,`sch_pj_id`) 
					VALUES (?,?,?,?,?,?)";
			$this->oppms->query($sql,array($this->sch_date_start,$this->sch_date_stop,$this->sch_week,$this->sch_ph,$this->sch_pg_id,$this->sch_pj_id));
		}
		//########################################################
		
		//########################################################
		/*--------------------------------------
			Function Name : UpdateAhSch
			Creator : Pakkaphon Phongpadit
			Last Edit By : -
			Last Update : 1/12/2558
			Role : Update actual hour task
			Referent : 1.controller timelog.php 
			Variable : -
		---------------------------------------*/ 
		function UpdateAhSch($timl_id){ 
			$sql = "UPDATE ".$this->oppms_db.".ppm_schedule SET
					sch_ah = SEC_TO_TIME(TIME_TO_SEC(sch_ah) + (SELECT TIME_TO_SEC(timl_delta) FROM ".$this->oppms_db.".ppm_time_log WHERE timl_id = ".$timl_id."))
					WHERE (DATE_FORMAT(NOW(),'%Y-%m-%d') BETWEEN sch_date_start AND sch_date_stop ) AND sch_pg_id = ?";
			$this->oppms->query($sql,array($this->sch_pg_id));
		}
		//########################################################
		
		function UpdateActualSchedule(){
			$sql = "UPDATE ".$this->oppms_db.".ppm_schedule SET 
						sch_cph = ?,
						sch_pv  = ?,
						sch_cpv  = ?,
						sch_ah_decimal = ?,
						sch_cah  = ?,
						sch_ev  = ?,
						sch_cev  = ?
					WHERE sch_id = ?
					";
			$this->oppms->query($sql,array($this->sch_cph,$this->sch_pv,$this->sch_cpv,$this->sch_ah_decimal,$this->sch_cah,$this->sch_ev,$this->sch_cev,$this->sch_id));
		}
		
	}
?>