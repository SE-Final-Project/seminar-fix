<?php
/*
* M_sms_confirm
* Base Data of confirm
* @author Palapol Hinsui
* @Create Date 2560-12-10
*/

include_once("Da_sms_confirm.php");
class M_sms_confirm extends Da_sms_confirm{

	public function __construct(){
		parent::__construct();
	}

	/* get_confirm
		Show All data confirm
		input : -
		output : Show data confirm
		author : Palapol Hinsui
		date : 10/12/2560
	*/
	function get_confirm($UsID,$GpID) {
		$sql = "SELECT * FROM  ".$this->db_sms.".".$this->config->item("prefix_db")."postpone

				LEFT JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."person
				ON ps_id = pp_ps_id

                LEFT JOIN sms_theme ON thm_id = ps_thm_id


				LEFT JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."group
				ON gp_id = ps_gp_id
				WHERE sms_postpone.pp_status = 'W' AND gp_master = '".$UsID."' AND gp_id = '".$GpID."' AND pp_id IS NOT NULL ORDER BY ps_seq ASC
				";
		$query = $this->db_SMS->query($sql);

		return $query;
	}

	/* get_confirm2
		Show All data confirm
		input : -
		output : Show data confirm
		author : Palapol Hinsui
		date : 10/12/2560
	*/
	function get_confirm2($UsID) {
		$sql = "SELECT pp_id,ps_name,ps_code,pp_date,pp_comment,pp_status,thm_title
		FROM `sms_group`
		LEFT JOIN sms_person on sms_group.gp_id = sms_person.ps_gp_id
		LEFT JOIN sms_postpone ON sms_person.ps_postpone_id = sms_postpone.pp_id
        LEFT JOIN sms_theme ON sms_person.ps_thm_id = sms_theme.thm_id
				LEFT JOIN sms_session ON sms_postpone.pp_ss_id = sms_session.ss_id
		where  gp_master = '".$UsID."' AND ps_name IS NOT NULL AND ss_id = pp_ss_id
		";
		$query = $this->db_SMS->query($sql);

		return $query;
	}
	/* get_date_postpone
		Show All data date confirm
		input : -
		output : Show data date confirm
		author : Palapol Hinsui
		date : 10/12/2560
	*/
	function get_date_postpone($id){
	    $sql = "SELECT pp_id,ps_name,ps_code,pp_date,pp_comment,pp_status,thm_title,pp_ss_id_change,
			(SELECT ss_date from sms_session where ss_id = pp_ss_id) AS result_current_date,
			(SELECT ss_date from sms_session where ss_id = pp_ss_id_change) AS result_next_date
			FROM `sms_group`
			LEFT JOIN sms_person on sms_group.gp_id = sms_person.ps_gp_id
			LEFT JOIN sms_postpone ON sms_person.ps_id = sms_postpone.pp_ps_id
	    LEFT JOIN sms_theme ON sms_person.ps_thm_id = sms_theme.thm_id
			where  ps_code = '".$id."' AND ps_name IS NOT NULL AND pp_status = 'W'
			";
			$query = $this->db_SMS->query($sql);
		// 		echo "<pre>";
		// print_r($query->result());
		// echo "</pre>";
			return $query;
	  }
	  /* getpsId
		Show All data date confirm
		input : -
		output : Show data date confirm
		author : Palapol Hinsui
		date : 10/12/2560
	*/
	function getpsId($id){
	    $sql = "SELECT ps_id FROM sms_person WHERE '".$id."' = ps_code
			";
			$query = $this->db_SMS->query($sql);
		// 		echo "<pre>";
		// print_r($query->result());
		// echo "</pre>";
			return $query;
	  }
  	/* get_gp_person
		Show All data person confirm
		input : -
		output : Show data person confirm
		author : Palapol Hinsui
		date : 10/12/2560
	*/
	function get_gp_person($GpID){
		$sql = "SELECT
				ps_code , ps_name , pp_comment , pp_status , ps_thm_id ,
				(SELECT ss_date from sms_session where ss_id = pp_ss_id) AS result_current_date,
				(SELECT ss_date from sms_session where ss_id = pp_ss_id_change) AS result_next_date
				FROM sms_person
				LEFT JOIN sms_postpone ON ps_id = pp_ps_id
				LEFT JOIN sms_session ON pp_ss_id = ss_id
				WHERE '".$GpID."' = ps_thm_id && pp_status = 'W'
				ORDER BY `sms_session`.`ss_date`  ASC";
		$query = $this->db_SMS->query($sql);
		// 	echo "<pre>";
		// print_r($query->result());
		// echo "</pre>";
		return $query;
	}
}//end class M_sms_confirm

?>
