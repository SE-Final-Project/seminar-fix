<?php        /*
			Description for Controller/Model/View : da_ppms_language for insert update delete
			Last Update By : Pakkaphon Phongpadit
			Last Update : 23/08/2558
		*/
?>
<?php
	include_once('Oppms_model.php');
	class M_ppm_service_android extends OPPMS_Model {

    public $pg_id;

    function __construct() {
  		parent::__construct();
  	}

    function getDetail(){
      $sql = "SELECT	pg_name as programName,
                      pj_name as projectName,
                      pg_date as dateStart,
                      pspt_name as pspType,
                      UsName as creator
              FROM ppm_program
              INNER JOIN ppm_project ON pg_pj_id = pj_id
              INNER JOIN ppm_psp_type ON pg_pspt_id = pspt_id
              INNER JOIN ums_oppmsdb.umuser on pj_std_id = UsLogin
              WHERE pg_id = ?";
      return $this->oppms->query($sql,array($this->pg_id));
    }

    function getLanguage(){
      $sql = "SELECT lang_name FROM ppm_program
              INNER JOIN ppm_project ON pg_pj_id = pj_id
              INNER JOIN ppm_project_language ON pj_id = pl_pj_id
              INNER JOIN ppm_language ON pl_lang_id = lang_id
              WHERE pg_id = ?";
      return $this->oppms->query($sql,array($this->pg_id));
    }

    function getData(){
        $sql = "SELECT phs_name as phaseName,TIME_TO_SEC(sum_time) as second FROM ppm_summary
                INNER JOIN ppm_phase ON sum_phs_id = phs_id
                WHERE sum_pg_id = ?";
        return $this->oppms->query($sql,array($this->pg_id));
    }



  }
