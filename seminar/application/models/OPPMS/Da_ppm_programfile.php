<?php
	/*
		Description for Model : Command for ppm_program
		Last Update By : Pakkaphon phongpadit
		Last Update : 28/02/2560
	*/
?>
<?php
	include_once("Oppms_model.php");
	class Da_ppm_programfile extends OPPMS_Model {
    public $pf_id;
    public $pf_file_name;
    public $pf_file_type;
    public $pf_file_path;
    public $pf_full_path;
    public $pf_orig_name;
    public $pf_file_ext;
    public $pf_file_size;
    public $pf_pg_id;

    //########################################################
		/*--------------------------------------
			Function Name : InsertProgramfile
			Creator : Pakkaphon phongpadit
			Last Edit By : -
			Last Update : 28/02/2560
			Role : add file data for tracking
			Referent : 1.
			Variable : -
		---------------------------------------*/
	  function InsertProgramfile(){
      $sql = "INSERT INTO ".$this->oppms->database.".ppm_programfile
              (pf_file_name, pf_file_type, pf_file_path, pf_full_path, pf_orig_name, pf_file_ext, pf_file_size, pf_pg_id)
              VALUES (?,?,?,?,?,?,?,?)";
			$this->oppms->query($sql,array(
        $this->pf_file_name,
        $this->pf_file_type,
        $this->pf_file_path,
        $this->pf_full_path,
        $this->pf_orig_name,
        $this->pf_file_ext,
        $this->pf_file_size,
        $this->pf_pg_id)
      );
      return $this->oppms->insert_id();
    }
    //########################################################

    //########################################################
    /*--------------------------------------
      Function Name : RemoveProgramfile
      Creator : Pakkaphon phongpadit
      Last Edit By : -
      Last Update : 28/02/2560
      Role : add file data for tracking
      Referent : 1.
      Variable : -
    ---------------------------------------*/
    function RemoveProgramfile(){
      $sql = "DELETE FROM ".$this->oppms_db.".ppm_programfile WHERE pf_id = ?";
			$this->oppms->query($sql,array($this->pf_id));
    }
    //########################################################


	}
?>
