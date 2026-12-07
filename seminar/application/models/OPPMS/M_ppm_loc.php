<?php
	/*
		Description for Model : Model for command database ppm_loc
		Last Update By : Pakkaphon phongpadit
		Last Update : 10/03/2017
	*/
?>
<?php
include_once('Da_ppm_loc.php');
class M_ppm_loc extends Da_ppm_loc {
  function GetLanguageByProjectId($pj_id){
		$sql = "SELECT ploc_language FROM ".$this->oppms->database.".ppm_project
						INNER JOIN ".$this->oppms->database.".ppm_program ON pj_id = pg_pj_id
						INNER JOIN ".$this->oppms->database.".ppm_loc ON pg_id = ploc_pg_id
						WHERE pj_id = ?
						GROUP BY ploc_language";
		return $this->oppms->query($sql,array($pj_id));
	}

	function GetLocPerHr($pg_id){
		$sql = "SELECT psp_loc_a/(TIME_TO_SEC(psp_time_a)/3600) as avg_loc_per_hr FROM ppm_psp WHERE psp_pg_id = ?";
		return $this->oppms->query($sql,array($pg_id));
	}

}
