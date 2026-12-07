<?php
/*
 * M_student_status
 * Show data from database
 * @author Khemjira Sirikeasaechon
 * @Create Date 2560-09-11
 * @Update Date 2562-01-10
*/
include_once("Sms_model.php");
class M_student_status extends Sms_model{
    public function __construct(){
      parent::__construct();
    }
/*
* get_person_details
* get all data about student
* @input -
* @output All data of student
* @author Khemjira Sirikeasaechon
* @Create Date 2560-09-11
* @Update Date 2562-01-10
*/
    public function get_person_details($session_usId){
      $sql = "SELECT * ,
                (SELECT ss_date
                  FROM ".$this->db_sms.".sms_session
                  WHERE mc_ss_id = ss_id
                )AS mc_date ,
                (SELECT CASE WHEN EXISTS (
  								SELECT *
  								FROM ".$this->db_sms.".sms_form_evaluate
  								WHERE sfe_ps_id = ps_id AND sfe_active_status = 'Y' AND sfe_fm_id = 6
  							)THEN 1 ELSE 0 END) AS is_evaluated
  						FROM $this->db_sms.sms_person
              LEFT JOIN ".$this->db_sms.".sms_group ON ps_gp_id = gp_id
              LEFT JOIN ".$this->db_sms.".sms_session ON ps_ss_id = ss_id
              LEFT JOIN ".$this->db_sms.".sms_theme ON ps_thm_id = thm_id
              LEFT JOIN ".$this->db_sms.".sms_proceeding ON ps_id = pro_ps_id AND pro_active_status = 'Y'
              LEFT JOIN ".$this->db_sms.".sms_journal ON ps_id = jou_ps_id AND jou_active_status = 'Y'
              LEFT JOIN ".$this->db_sms.".sms_rank ON ps_id = rank_ps_id AND rank_status = 'W'
              LEFT JOIN ".$this->db_sms.".sms_mc ON ps_id = mc_ps_id AND mc_status = 'Y'
			  LEFT JOIN ".$this->db_sms.".sms_powerpoint ON ps_id = ppt_ps_id AND ppt_active_status = 'Y'
              WHERE ps_person_id = ?";
      $query = $this->db_SMS->query($sql, array($session_usId));
	  //echo $this->db_SMS->last_query();die;
      return $query;
    }
/*
 * edit_theme
 * update theme seminar
 * @input -
 * @output update ps_thm_id
 * @author Khemjira Sirikeasaechon
 * @Create Date 2560-09-11
 * @Update Date 2562-02-11
*/
    public function edit_theme()
    {
      $sql = "UPDATE ".$this->db_sms.".sms_person
              SET	ps_thm_id = ?
              WHERE ps_id = ?";
      $this->db_SMS->query($sql, array($this->ps_thm_id, $this->ps_id));
      // echo $this->db_SMS->last_query();
    }

}//end class

?>
