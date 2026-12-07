<?php

include_once("Da_sms_evaluation.php");

class M_sms_evaluation extends Da_sms_evaluation {
	public $col_ps_id = '';
	/*
	 * aOrderBy = array('fieldname' => 'ASC|DESC', ... )
	 */
	function get_all($aOrderBy=""){
		$orderBy = "";
		if ( is_array($aOrderBy) ) {
			$orderBy.= "ORDER BY ";
			foreach ($aOrderBy as $key => $value) {
				$orderBy.= "$key $value, ";
			}
			$orderBy = substr($orderBy, 0, strlen($orderBy)-2);
		}
		$sql = "SELECT *
				FROM ".$this->db_sms.".".$this->config->item("prefix_db")."person
				$orderBy";
		$query = $this->db_SMS->query($sql);
		return $query;
	}

	/*
	 * create array of pk field and value for generate select list in view, must edit PK_FIELD and FIELD_NAME manually
	 * the first line of select list is '-----เลือก-----' by default.
	 * if you do not need the first list of select list is '-----เลือก-----', please pass $optional parameter to other values.
	 * you can delete this function if it not necessary.
	 */
	function get_options($optional='y') {
		$qry = $this->get_all();
		if ($optional=='y') $opt[''] = '-----เลือก-----';
		foreach ($qry->result() as $row) {
			$opt[$row->PK_FIELD] = $row->FIELD_NAME;
		}
		return $opt;
	}

	function get_ps(){
		$sql =// "SELECT sms_person.ps_name,sms_pre_paper.pre_title,sms_status.st_title
			//FROM sms_person
				//LEFT JOIN sms_pre_paper
				//on sms_pre_paper.pre_ps_id = sms_person.ps_id
				//LEFT JOIN sms_status
				//on sms_person.ps_st_id = sms_status.st_id ;" ;

		$sql = "SELECT *
				FROM ".$this->db_sms.".".$this->config->item("prefix_db")."person ";
		$sql .= "LEFT JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."pre_paper
				ON pre_ps_id = ps_id LEFT JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."status
				ON st_id  = ps_st_id "	;
		$query = $this->db_SMS->query($sql);
		return $query;
	}

	function show(){
		$sql = "SELECT sms_person.ps_code, sms_person.ps_name, sms_pre_paper.pre_title
				FROM sms_person
				LEFT JOIN sms_pre_paper
				ON sms_person.ps_id = sms_pre_paper.pre_ps_id
				WHERE ps_status = 'W';
		";
		$query = $this->db_SMS->query($sql);
		return $query;
	}
	function search_studen_by_id($psId){
		//$sql = "SELECT * FROM `sms_person` WHERE `ps_id` = '".$psId."' ";
		$sql = "SELECT *
						FROM $this->db_sms.sms_person
						LEFT JOIN $this->db_sms.sms_group ON ps_gp_id = gp_id
						LEFT JOIN $this->db_sms.sms_session  ON ps_ss_id = ss_id
						LEFT JOIN $this->db_sms.sms_session_group ON sg_ss_id = ss_id
						LEFT JOIN $this->db_sms.sms_theme ON ps_thm_id = thm_id
						LEFT JOIN $this->db_sms.sms_proceeding ON ps_id = pro_ps_id
						LEFT JOIN $this->db_sms.sms_journal ON ps_id = jou_ps_id
						LEFT JOIN $this->db_sms.sms_proceed_author ON pro_id = pau_pro_id
						WHERE ps_id = ?
						ORDER BY pro_id DESC ,jou_id DESC";

		$query = $this->db_SMS->query($sql, array($psId));
		return $query;

	}
	function get_student_ad(){
		$sql = "SELECT * FROM `amis_collegian`
					LEFT JOIN amis_adviser
					ON adv_id = col_adv_id
					LEFT JOIN amis_adv_p1
					ON adv_1 = adp1_id
					LEFT JOIN amis_adv_p2
					ON adv_2 = adp2_id
					LEFT JOIN amis_adv_p3
					ON adv_3 = adp3_id
					WHERE col_ps_id = ? AND col_adv_id != ' '" ;
		$query = $this->db->query($sql, array($this->col_ps_id));
		return $query;
		}

	// add your functions here

} // end class M_sms_evaluation
?>
