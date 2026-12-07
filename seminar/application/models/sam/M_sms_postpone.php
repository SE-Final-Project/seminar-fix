<?php
/* SE seminar and assess management system
 * Create by: patipan jeerararuensuk
 * M_sms_postpone
 * Date: 2560-09-26
 */

include_once("Da_sms_postpone.php");
class M_sms_postpone extends Da_sms_postpone{

	public function __construct(){
		parent::__construct();
	}
	/* get_std_session
		Show data student session
		input : -
		output : Show data student
		author : Patipan Jeerararuensuk
		date : 2560-09-26
	*/
  public function get_std_session($session_usId){
    $sql = "SELECT ss_date, ps_id, ss_id
            FROM $this->db_sms.sms_session
            LEFT JOIN $this->db_sms.sms_person ON ps_ss_id = ss_id
            WHERE ps_person_id = ?";
    $query = $this->db_SMS->query($sql, array($session_usId));
    return $query;
  }
 /* get_all_ps_year
		Show All data ps_year
		input : -
		output : Show data ps_year
		author : Patipan Jeerararuensuk
		date : 2560-09-26
	*/
  public function get_all_session_by_ps_year($session_usId){
    $sql = "SELECT *,
              (SELECT COUNT(*) FROM $this->db_sms.sms_rank WHERE rank_ss_id = ss_id AND rank_status = 'W') AS std_in_session
            FROM $this->db_sms.sms_session
            WHERE ss_year = (SELECT ps_year FROM $this->db_sms.sms_person WHERE ps_person_id = ?)
							AND ss_id != (SELECT ps_ss_id FROM $this->db_sms.sms_person WHERE ps_person_id = ?)
						ORDER BY ss_date ASC";
    $query = $this->db_SMS->query($sql, array($session_usId, $session_usId));
    return $query;
  }
   /* get_postpone_result
		Show result change_date
		input : -
		output : Show data change_date
		date : 2560-09-26
		author : Patipan Jeerararuensuk
	*/
  public function get_postpone_result($session_usId){
    $sql = "SELECT
              pp_status AS result_pp_status,
              pp_comment_teacher AS result_pp_comment_teacher,
              (SELECT ss_date FROM $this->db_sms.sms_session WHERE ss_id = pp_ss_id) AS result_pp_ss_date,
              (SELECT ss_date FROM $this->db_sms.sms_session WHERE ss_id = pp_ss_id_change) AS result_pp_ss_change_date
            FROM $this->db_sms.sms_postpone
            LEFT JOIN $this->db_sms.sms_person ON ps_id = pp_ps_id
            WHERE ps_person_id = ?
            ORDER BY pp_id DESC";
    $query = $this->db_SMS->query($sql, array($session_usId));
    return $query;
  }
  


}//end class

?>
