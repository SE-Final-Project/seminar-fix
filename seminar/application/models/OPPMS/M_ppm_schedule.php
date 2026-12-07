<?php
	/*
		Description for Model : Command for ppm_schedule
		Last Update By : Anupun Suwankornkij
		Last Update : 28/11/2558 
	*/
?>
<?php 
	include_once("Da_ppm_schedule.php");
	class M_ppm_schedule extends Da_ppm_schedule {
		//########################################################
		/*--------------------------------------
			Function Name : GetScheduleByProgramId
			Creator : Anupun Suwankornkij
			Last Edit By : -
			Last Update : 28/11/2558
			Role : Get data schedule ,using id program check
			References : 1.Planning.
						 	
			Variable : 
		---------------------------------------*/ 
		public function GetScheduleByProgramId(){ 
			$sql = 	"SELECT DATE_FORMAT(sch_date_start,'%Y') as year_start,
					 DATE_FORMAT(sch_date_start,'%c') as month_start ,
					 DATE_FORMAT(sch_date_start,'%d') as day_start , 
					 DATE_FORMAT(sch_date_stop,'%Y') as year_stop,
					 DATE_FORMAT(sch_date_stop,'%c') as month_stop ,
					 DATE_FORMAT(sch_date_stop,'%d') as day_stop ,sch_week,sch_ph,sch_id,sch_week
					 FROM ".$this->oppms->database.".ppm_schedule 
					 WHERE sch_pg_id = ?";
			return $this->oppms->query($sql,array($this->sch_pg_id));
		}
		//########################################################

		//########################################################
		/*--------------------------------------
			Function Name : GetScheduleForMakeActual
			Creator : Pakkaphon Phongpadit
			Last Edit By : -
			Last Update : 1/12/2558
			Role : Get data schedule ,using id program check
			References : 1.Program.
						 	
			Variable : 
		---------------------------------------*/ 
		function GetScheduleForMakeActual(){
			$sql = "SELECT sch_id,sch_ph,DATE_FORMAT(sch_ah,'%k')+(DATE_FORMAT(sch_ah,'%i')/60) as ah 
					FROM ".$this->oppms->database.".ppm_schedule
					WHERE sch_pg_id = ?
					ORDER BY sch_id";
			return $this->oppms->query($sql,array($this->sch_pg_id));
		}
		//########################################################
		
			//########################################################
		/*--------------------------------------
			Function Name : GetScheduleForMakeActual
			Creator : Pakkaphon Phongpadit
			Last Edit By : -
			Last Update : 1/12/2558
			Role : Get data schedule ,using id program check
			References : 1.Program.
						 	
			Variable : 
		---------------------------------------*/ 
		function GetSumPhAndAh(){
			$sql = "SELECT sum(sch_ph) as sum_ph,sum(DATE_FORMAT(sch_ah,'%k')+(DATE_FORMAT(sch_ah,'%i')/60)) as sum_ah 
					FROM ".$this->oppms->database.".ppm_schedule
					WHERE sch_pg_id = ?";
			return $this->oppms->query($sql,array($this->sch_pg_id));
		}
		//########################################################
		
	}
?>