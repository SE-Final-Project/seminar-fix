<?php
	/*
		Description for Model : Model for command database ppm_time_log
		Last Update By : Anupun Suwankornkij
		Last Update : 16/09/2558
	*/
?>
<?php
include_once('Da_ppm_loc_diff.php');
class M_ppm_loc_diff extends Da_ppm_loc_diff {
	public $dloc_pg_id1;
	public $dloc_pg_id2;
	public $dloc_language;

	function GetLocDiff(){
		$sql = "SELECT sum(dloc_loc) as loc,sum(dloc_comment) as comment,sum(dloc_blank) as blank,loct_name
						FROM ppm_loc_diff
						INNER JOIN ppm_loc_type ON dloc_type = loct_id
						WHERE dloc_pg_id1=? AND dloc_pg_id2=? AND dloc_language = ?
						GROUP BY dloc_language,loct_id";
		return $this->oppms->query($sql,array($this->dloc_pg_id1,$this->dloc_pg_id2,$this->dloc_language));
	}

	function GetLanguage(){
		$sql = "SELECT dloc_language FROM ppm_loc_diff
						WHERE dloc_pg_id1=? AND dloc_pg_id2=?
						GROUP BY dloc_language";
		return $this->oppms->query($sql,array($this->dloc_pg_id1,$this->dloc_pg_id2));
	}

}
