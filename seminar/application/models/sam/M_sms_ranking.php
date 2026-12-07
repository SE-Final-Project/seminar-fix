<?php
/*
* Seminar_ranking
* Base Data of samninar person
* @author Poobes
* @Create Date 2560-09-16
*/
?>
<?php

include_once("Da_sms_ranking.php");

class M_sms_ranking extends Da_sms_ranking {

	/*
	* get_student_amount_not_in_seminar_by_year
	* get preson amount that is not in semainar session by post_year form controller
	* @input 	year
	* @output 	preson amount that is not in semainar session
	* @author 	Poobes, Kanthamanee
	* @Create Date 	2560-09-16
	* @Update 	2562-01-31
	*/
	public function get_student_amount_not_in_seminar_by_year($year){
		$sql = "SELECT COUNT(*) AS std_amount_not_in_seminar
						FROM $this->db_sms.sms_person
						WHERE ps_year = ? AND ps_seq = '0' AND ps_gp_id != '0'";
		$query = $this->db_SMS->query($sql, array($year));
		return $query;
	}// END get_student_amount_not_in_seminar_by_year()



	/*
	* get_all_student_in_seminar_by_year
	* get preson amount that is not in semainar session by post_year form controller
	* @input 	year
	* @output 	preson amount that is not in semainar session
	* @author 	Poobes, Kanthamanee
	* @Create Date 	2560-09-16
	* @Update 	2562-01-31
	*/
	public function get_all_student_in_seminar_by_year($year){
		$sql = "SELECT COUNT(*) AS all_std
						FROM $this->db_sms.sms_person
						WHERE ps_year = ? AND ps_gp_id != '0'";
		$query = $this->db_SMS->query($sql, array($year));
		return $query;
	}// END get_all_student_in_seminar_by_year



	/*
	* get_student_not_in_seminar_by_year
	* get preson list that is not in semainar of selected session by post_year form controller
	* @input 	year
	* @output 	preson list that is not in semainar session
	* @author 	Poobes, Kanthamanee
	* @Create 	Date 2560-09-16
	* @Update 	2562-01-31
	*/
	public function get_student_not_in_seminar_by_year($year){
		$sql = "SELECT *
						FROM $this->db_sms.sms_person
						WHERE ps_year = ? AND ps_seq = '0' AND ps_gp_id != '0'";
		$query = $this->db_SMS->query($sql, array($year));
		return $query;
	}// END get_student_not_in_seminar_by_year()



	/*
	* get_mc_not_in_seminar_by_year
	* get mc list that is not in semainar of selected session by post_year form controller
	* @input 	year
	* @output 	mc list that is not in semainar session
	* @author 	Poobes, Kanthamanee
	* @Create Date 	2560-09-16
	* @Update 	2562-01-31
	*/
	public function get_mc_not_in_seminar_by_year($year){
		$sql = "SELECT *
						FROM $this->db_sms.sms_person
						WHERE ps_year = ? AND ps_gp_id != '0'
						AND ps_id NOT IN
							(SELECT mc_ps_id
								FROM $this->db_sms.sms_mc
								WHERE mc_status = 'Y')";
		$query = $this->db_SMS->query($sql, array($year));
		return $query;
	}// END get_mc_not_in_seminar_by_year()



	/*
	* get_session_years
	* get all year in sms_session
	* @input 	-
	* @output 	all year in sms_session
	* @author 	Poobes, Kanthamanee
	* @Create Date 	2560-09-16
	* @Update 	2562-02-31
	*/
	public function get_session_years(){
		$sql = "SELECT DISTINCT(ss_year)
						FROM $this->db_sms.sms_session
						GROUP BY ss_year
						ORDER BY ss_year DESC";
		$query = $this->db_SMS->query($sql);
		return $query;
	}// END get_session_years()



	/*
	* get_all_session_by_year
	* get all session by post_year from controller
	* @input 	post_year
	* @output 	all session
	* @author 	Poobes, Kanthamanee
	* @Create Date 	2560-09-16
	* @Update 	2562-02-31
	*/
	public function get_all_session_by_year($year){
		$sql = "SELECT *, ss_id AS ss_id_tmp,
							(SELECT COUNT(*)
								FROM $this->db_sms.sms_rank
								WHERE rank_ss_id = ss_id AND rank_status != 'C'
							) AS std_in_session,
							(SELECT COUNT(*)
								FROM $this->db_sms.sms_mc
								WHERE mc_ss_id = ss_id AND mc_status != 'C'
							) AS mc_in_session,
							(SELECT GROUP_CONCAT(gp_master_name ORDER BY gp_id ASC SEPARATOR '<br>')
								FROM $this->db_sms.sms_session
								LEFT JOIN $this->db_sms.sms_session_group ON sg_ss_id = ss_id
								LEFT JOIN $this->db_sms.sms_group ON gp_id = sg_gp_id
								WHERE ss_year = ? AND ss_id = ss_id_tmp
							) AS master_name_in_session
						FROM $this->db_sms.sms_session
						LEFT JOIN $this->db_sms.sms_session_group ON sg_ss_id = ss_id
						RIGHT JOIN $this->db_sms.sms_group ON gp_id = sg_gp_id
						WHERE ss_year = ?
						GROUP BY ss_id
						ORDER BY ss_date ASC";
		$query = $this->db_SMS->query($sql, array($year, $year));
		return $query;
	}// END get_all_session_by_year()



	/*
	* get_last_seminar_rank_by_session_id
	* get last seminar rank in selected session
	* @input 	ss_id
	* @output 	last seminar rank in selected session
	* @author 	Poobes, Kanthamanee
	* @Create Date 	2560-09-16
	* @Update 	2562-02-31
	*/
	public function get_last_seminar_rank_by_session_id($ss_id){
		$sql = "SELECT MAX(rank_seq) AS last_rank
						FROM $this->db_sms.sms_rank
						LEFT JOIN $this->db_sms.sms_person ON ps_id = rank_ps_id
						WHERE rank_status != 'C' AND rank_ss_id = ?";
		$query = $this->db_SMS->query($sql, array($ss_id));
		return $query;
	}// END get_last_seminar_rank_by_session_id()



	/*
	* add_seminar_list
	* add selected preson to sms_ranking
	* @input 	ps_id, ss_id, last_rank
	* @output 	-
	* @author 	Poobes, Kanthamanee
	* @Create Date 	2560-09-16
	* @Update 	2562-02-31
	*/
	public function add_seminar_list($ps_id, $last_rank, $ss_id){
		$this->insert($ps_id, $last_rank, $ss_id);
		$sql = "UPDATE $this->db_sms.sms_person
						SET ps_seq = ?, ps_ss_id = ?
						WHERE ps_id = ?";
		$query = $this->db_SMS->query($sql, array($last_rank, $ss_id, $ps_id));
	}// END add_seminar_list()



	/*
	* add_mc_list
	* add selected mc to sms_mc
	* @input 	ps_id, ss_id
	* @output 	-
	* @author 	Poobes, Kanthamanee
	* @Create Date 	2560-09-16
	* @Update 	2562-02-31
	*/
	public function add_mc_list($ps_id, $ss_id, $mc_duration){
		$sql = "INSERT INTO $this->db_sms.sms_mc(mc_ps_id , mc_duration , mc_status , mc_ss_id )
						VALUES(?,?,'Y',?)";
		$query = $this->db_SMS->query($sql, array($ps_id, $mc_duration, $ss_id));
		$sql = "UPDATE $this->db_sms.sms_person
						SET ps_mc_id = (SELECT MAX(mc_id) FROM $this->db_sms.sms_mc WHERE mc_ps_id = ?)
						WHERE ps_id = ?";
		$query = $this->db_SMS->query($sql, array($ps_id, $ps_id));
	}// END add_mc_list()



	/*
	* get_seminar_rank
	* get preson in selected session order by seminar ranking
	* @input 	ss_id
	* @output 	preson list in selected session
	* @author 	Poobes, kANTHAMANEE
	* @Create Date 	2560-09-16
	* @Update 	2562-02-31
	*/
	public function get_seminar_rank($session_id){
		$pre_in_group_fm_id = $this->config->item('evaluate_pre_in_group_fm_id');
		$pre_fm_id = $this->config->item('evaluate_pre_fm_id');
		$sql = "SELECT *,
							(SELECT CASE WHEN EXISTS (
								SELECT *
								FROM $this->db_sms.sms_form_evaluate
								WHERE sfe_ps_id = ps_id AND sfe_active_status = 'Y' AND (sfe_fm_id = ? OR sfe_fm_id = ?)
							)THEN 1 ELSE 0 END) AS is_evaluated
						FROM $this->db_sms.sms_rank
						LEFT JOIN $this->db_sms.sms_person ON ps_id = rank_ps_id
						WHERE rank_status != 'C' AND rank_ss_id = ?
						ORDER BY rank_seq ASC";
		$query = $this->db_SMS->query($sql, array($pre_in_group_fm_id, $pre_fm_id, $session_id));
		return $query;
	}// END get_seminar_rank()



	/*
	* get_mc_list
	* get mc in selected session
	* @input ss_id
	* @output mc list in selected session
	* @author Poobes, Kanthamanee
	* @Create Date 2560-09-16
	* @Update 	2562-02-31
	*/
	public function get_mc_list($session_id){
		$sql = "SELECT *
						FROM $this->db_sms.sms_mc
						LEFT JOIN $this->db_sms.sms_person ON ps_id = mc_ps_id
						WHERE mc_status = 'Y' AND mc_ss_id = ?
						ORDER BY ps_code ASC";
		$query = $this->db_SMS->query($sql, array($session_id));
		return $query;
	}// END get_mc_list()



	/*
	* update_seminar_rank
	* update preson ranking in seminar ranking
	* @input 	ps_id, rank
	* @output 	-
	* @author 	Poobes, Kanthamanee
	* @Create Date 	2560-09-16
	* @Update 	2562-02-31
	*/
	public function update_seminar_rank($ps_id, $rank){
		$sql = "UPDATE $this->db_sms.sms_person
						SET ps_seq = ? 
						WHERE ps_id = ?";
		$query = $this->db_SMS->query($sql, array($rank, $ps_id));
		//echo $this->db_SMS->last_query();
		
		$sql = "UPDATE $this->db_sms.sms_rank
						SET rank_seq = ?
						WHERE  rank_ps_id = ?";
		$query = $this->db_SMS->query($sql, array( $rank, $ps_id));
		//echo $this->db_SMS->last_query();
		//$this->sms_rank_update($rank, $ps_id);
	}// END update_seminar_rank()



	/*
	* delete_seminar_rank
	* delete preson list in seminar ranking
	* @input 	post_seminar_delete_ps_id
	* @output 	-
	* @author 	Poobes, Kanthamanee
	* @Create Date 	2560-09-16
	* @Update 	2562-02-31
	*/
	public function delete_seminar_rank($ps_id){
		$sql = "UPDATE $this->db_sms.sms_person
						SET ps_seq = '0', ps_ss_id = '0'
						WHERE ps_id = ?";
		$query = $this->db_SMS->query($sql, array($ps_id));
		$sql = "UPDATE $this->db_sms.sms_rank
						SET rank_status = 'C'
						WHERE rank_ps_id = ?";
		$query = $this->db_SMS->query($sql, array($ps_id));
	}// END delete_seminar_rank()



	/*
	* delete_mc_list
	* delete preson list in seminar ranking
	* @input 	post_seminar_delete_ps_id
	* @output 	-
	* @author 	Poobes, Kanthamanee
	* @Create Date 	2560-09-16
	* @Update 	2562-02-31
	*/
	public function delete_mc_list($ps_id){
		$sql = "UPDATE $this->db_sms.sms_person
						SET ps_mc_id = '0'
						WHERE ps_id = ?";
		$query = $this->db_SMS->query($sql, array($ps_id));
		$sql = "UPDATE $this->db_sms.sms_mc
						SET mc_status = 'C'
						WHERE mc_ps_id = ?";
		$query = $this->db_SMS->query($sql, array($ps_id));
	}// END delete_mc_list()



	/*
	* update_seminar_session
	* update preson to another session
	* @input 	ps_id, ss_id, last_rank
	* @output 	-
	* @author 	Poobes, Kanthamanee
	* @Create Date 	2560-09-16
	* @Update 	2562-02-31
	*/
	public function update_seminar_session($ps_id, $ss_id, $last_rank){
		$sql = "UPDATE $this->db_sms.sms_person
						SET ps_seq = '0', ps_ss_id = '0'
						WHERE ps_id = ?";
		$query = $this->db_SMS->query($sql, array($ps_id));
		$sql = "UPDATE $this->db_sms.sms_rank
						SET rank_status = 'C'
						WHERE rank_status = 'W' AND rank_ps_id = ?";
		$query = $this->db_SMS->query($sql, array($ps_id));
		$this->add_seminar_list($ps_id, $last_rank, $ss_id);
	}// END update_seminar_session()


	/*
	* get_seminar_mc
	* get mc in selected session
	* @input 	ss_id
	* @output 	mc list in selected session
	* @author 	Poobes, Kanthamanee
	* @Create Date 	2560-09-16
	* @Update 	2562-02-31
	*/
	public function get_seminar_mc($session_id){
		$sql = "SELECT *
						FROM $this->db_sms.sms_mc
						LEFT JOIN $this->db_sms.sms_person ON ps_id = mc_ps_id
						WHERE mc_status = 'Y' AND mc_ss_id = ?
						ORDER BY mc_duration ASC";
		$query = $this->db_SMS->query($sql, array($session_id));
		return $query;
	}// END get_seminar_mc()

	/*
	* get_session_id_by_date
	* get session id by date
	* @input 	ss_id
	* @output 	-
	* @author 	Poobes, Kanthamanee
	* @Create Date 	2560-09-16
	* @Update 	2562-02-31
	*/
	public function get_session_id_by_date($date){
		$sql = "SELECT ss_id
						FROM $this->db_sms.sms_session
						WHERE ss_date = ?
						LIMIT 1";
		$query = $this->db_SMS->query($sql, array($date));
		return $query;
	}// END get_session_id_by_date()

	/*
	* reject_pre
	* change status presentation of preson to rejected (Evaluate status)
	* @input 	ps_id
	* @output 	-
	* @author 	Poobes, Kanthamanee
	* @Create Date 	2561-02-20
	* @Update 	2562-02-31
	*/
	public function reject_pre($ps_id){
		$sql = "SELECT sfe_id
						FROM $this->db_sms.sms_form_evaluate
						WHERE sfe_ps_id = ? AND sfe_active_status = 'Y'";
		$query = $this->db_SMS->query($sql, array($ps_id));
		$qu_tmp_sfe_id = $query->result();
		$sql = "UPDATE $this->db_sms.sms_form_evaluate
						SET sfe_active_status = 'N'
						WHERE sfe_ps_id = ?";
		$this->db_SMS->query($sql, array($ps_id));
		pre($qu_tmp_sfe_id);
		foreach ($qu_tmp_sfe_id as $key => $value) {
			pre($value->sfe_id);
			$sql = "UPDATE $this->db_sms.sms_form_ans
							SET sfa_active_status = 'N'
							WHERE sfa_sfe_id = ?";
			$this->db_SMS->query($sql, array($value->sfe_id));
		}
		$this->delete_seminar_rank($ps_id);
	}// END reject_pre()

} // end class M_sms_session
?>
