<?php
	/*
		Description for Model : Model for command database ppm_time_log
		Last Update By : Anupun Suwankornkij
		Last Update : 16/09/2558
	*/
?>
<?php
include_once('Oppms_model.php');
class Da_ppm_loc extends OPPMS_Model {
  public $ploc_pg_id;
  public $ploc_num_files;
  public $ploc_blank;
  public $ploc_loc;
  public $ploc_comment;
  public $ploc_language;

  function InsertLOC(){
    $sql = "INSERT INTO ppm_loc(ploc_pg_id, ploc_num_files, ploc_blank, ploc_loc, ploc_comment, ploc_language)
            VALUES (?,?,?,?,?,?);";
    $this->oppms->query($sql,array(
      $this->ploc_pg_id,
      $this->ploc_num_files,
      $this->ploc_blank,
      $this->ploc_loc,
      $this->ploc_comment,
      $this->ploc_language
    ));
  }

	function SumLocIntoPsp($sum,$pg_id){
		$sql = "UPDATE ppm_psp SET psp_loc_a = ? WHERE psp_pg_id = ?";
		$this->oppms->query($sql,array($sum,$pg_id));
	}

	function UpdateLocBase($pg_id){
		$sql = "UPDATE ppm_psp as c INNER JOIN ppm_program as a ON c.psp_pg_id = a.pg_id INNER JOIN ppm_psp as b ON b.psp_pg_id = a.pg_pg_id SET c.psp_loc_base = b.psp_loc_a WHERE c.psp_pg_id = ?";
		$this->oppms->query($sql,array($pg_id));
	}

}
