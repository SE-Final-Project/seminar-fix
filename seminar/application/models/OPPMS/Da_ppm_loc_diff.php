<?php
	/*
		Description for Model : Model for command database ppm_time_log
		Last Update By : Anupun Suwankornkij
		Last Update : 16/09/2558
	*/
?>
<?php
include_once('Oppms_model.php');
class Da_ppm_loc_diff extends OPPMS_Model {
	public $dloc_language;
	public $dloc_type;
	public $dloc_num_files;
	public $dloc_loc;
	public $dloc_comment;
	public $dloc_blank;
	public $dloc_pg_id1;
	public $dloc_pg_id2;

  function InsertLOCDiff(){
    $sql = "INSERT INTO ppm_loc_diff(dloc_language,dloc_type,dloc_num_files,dloc_loc,dloc_comment,dloc_blank,dloc_pg_id1,dloc_pg_id2)
            VALUES (?,?,?,?,?,?,?,?);";
    $this->oppms->query($sql,array(
			$this->dloc_language,
			$this->dloc_type,
			$this->dloc_num_files,
			$this->dloc_loc,
			$this->dloc_comment,
			$this->dloc_blank,
			$this->dloc_pg_id1,
			$this->dloc_pg_id2
    ));
  }

}
