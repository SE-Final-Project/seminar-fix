<?php
	/*
		Description for Model : Command for ppm_program
		Last Update By : Pakkaphon phongpadit
		Last Update : 28/02/2560
	*/
?>
<?php
include_once("Da_ppm_programfile.php");
class M_ppm_programfile extends Da_ppm_programfile {
  function GetFileById(){
    $sql = "SELECT * FROM ".$this->oppms_db.".ppm_programfile WHERE pf_id = ?";
    return $this->oppms->query($sql,array($this->pf_id));
  }

	function GetAllFileByProgramId(){
		$sql = "SELECT pf_file_name as name,pf_id as id FROM ".$this->oppms_db.".ppm_programfile WHERE pf_pg_id = ?";
    return $this->oppms->query($sql,array($this->pf_pg_id));
	}

	function GetAllWords(){
		// $sql = "SELECT ds_sentence as text,
		// 							SUM(
		// 										(
		// 											SELECT count(*) FROM ".$this->oppms_db.".ppm_defect_log WHERE dfl_desc LIKE CONCAT('%',dsk_keyword,'%')
		// 										)
		// 									) as weight
		// 							FROM ppm_defect_sentence
		// 							INNER JOIN ".$this->oppms_db.".ppm_defect_sentence_keyword ON ds_id = dsk_ds_id
		// 							GROUP BY ds_id";
		$sql = "SELECT dfl_desc as text,count(*) as weight FROM ".$this->oppms_db.".ppm_defect_log WHERE dfl_desc IS NOT NULL
						GROUP BY dfl_desc
						ORDER BY count(*)  DESC";
    return $this->oppms->query($sql);
	}

}
