<?php
/*
* M_sms_evaluation
* Base evaluation data of samninar person
* @author Poobes
* @Create Date 2561-02-09
*/
?>
<?php
include_once("Da_sms_evaluation.php");

class M_sms_evaluation extends Da_sms_evaluation {

	function __construct() {
		parent::__construct();
	}

	public function insert_form_main($fm_description, $fm_detail, $fm_type){
		$sql = "INSERT INTO $this->db_sms.sms_form_main(fm_description, fm_detail, fm_type)
						VALUES(?,?,?)";
		$query = $this->db_SMS->query($sql, array($fm_description, $fm_detail, $fm_type));
		return $this->db_SMS->insert_id();
	}

	public function insert_form_question_primary($fqp_description, $fqp_val_type, $fqp_fm_id){
		$sql = "INSERT INTO $this->db_sms.sms_form_question_primary(fqp_description, fqp_val_type, fqp_fm_id)
						VALUES(?,?,?)";
		$query = $this->db_SMS->query($sql, array($fqp_description, $fqp_val_type, $fqp_fm_id));
		return $this->db_SMS->insert_id();
	}

	public function insert_form_question_secondary($fqs_description, $fqs_fqp_id,  $fqs_fm_id){
		$sql = "INSERT INTO $this->db_sms.sms_form_question_secondary(fqs_description, fqs_fqp_id, fqs_fm_id)
						VALUES(?,?,?)";
		$query = $this->db_SMS->query($sql, array($fqs_description, $fqs_fqp_id, $fqs_fm_id));
	}

	public function get_all_actived_from_main(){
		$sql = "SELECT *
						FROM $this->db_sms.sms_form_main
						WHERE fm_active_status = 'Y'";
		$query = $this->db_SMS->query($sql);
		return $query;
	}

	public function delete_form_main($fm_id){
		$sql = "UPDATE $this->db_sms.sms_form_main
						SET fm_active_status = 'N'
						WHERE fm_id = ?";
		$query = $this->db_SMS->query($sql, array($fm_id));
		$sql = "UPDATE $this->db_sms.sms_form_question_primary
						SET fqp_active_staus = 'N'
						WHERE fqp_fm_id = ?";
		$query = $this->db_SMS->query($sql, array($fm_id));
		$sql = "UPDATE $this->db_sms.sms_form_question_secondary
						SET fqs_active_status = 'N'
						WHERE fqs_fm_id = ?";
		$query = $this->db_SMS->query($sql, array($fm_id));
	}

	public function get_ss_id_by_current_date($current_date){
		$sql = "SELECT *
						FROM $this->db_sms.sms_session
						WHERE ss_date = ?";
		$query = $this->db_SMS->query($sql, array($current_date));
		return $query;
	}

	public function get_pre_in_group($ss_id, $gp_id){
		$sfe_fm_id = $this->config->item('evaluate_pre_in_group_fm_id');
		$sql = "SELECT *,
							(SELECT CASE WHEN EXISTS (
								SELECT *
								FROM $this->db_sms.sms_form_evaluate
								WHERE sfe_ps_id = ps_id AND sfe_gp_id = ? AND sfe_active_status = 'Y' AND sfe_fm_id = ?
							)THEN 1 ELSE 0 END) AS is_evaluated
						FROM $this->db_sms.sms_rank
						LEFT JOIN $this->db_sms.sms_person ON ps_id = rank_ps_id
						LEFT JOIN $this->db_sms.sms_group ON gp_id = ps_gp_id
						WHERE rank_status != 'C' AND rank_ss_id = ? AND gp_id = ?
						ORDER BY rank_seq ASC";
		$query = $this->db_SMS->query($sql, array($gp_id, $sfe_fm_id, $ss_id, $gp_id));
		return $query;
	}

	public function get_pre_not_in_group($ss_id, $gp_id){
		$sfe_fm_id = $this->config->item('evaluate_pre_fm_id');
		$sql = "SELECT *,
							(SELECT CASE WHEN EXISTS (
								SELECT *
								FROM $this->db_sms.sms_form_evaluate
								WHERE sfe_ps_id = ps_id AND sfe_gp_id = ? AND sfe_active_status = 'Y' AND sfe_fm_id = ?
							)THEN 1 ELSE 0 END) AS is_evaluated
						FROM $this->db_sms.sms_rank
						LEFT JOIN $this->db_sms.sms_person ON ps_id = rank_ps_id
						LEFT JOIN $this->db_sms.sms_group ON gp_id = ps_gp_id
						WHERE rank_status != 'C' AND rank_ss_id = ? AND gp_id != ?
						ORDER BY rank_seq ASC";
		$query = $this->db_SMS->query($sql, array($gp_id, $sfe_fm_id, $ss_id, $gp_id));
		return $query;
	}

	public function get_mc($ss_id, $gp_id){
		$sfe_fm_id = $this->config->item('evaluate_mc_fm_id');
		$sql = "SELECT *,
							(SELECT CASE WHEN EXISTS (
								SELECT *
								FROM $this->db_sms.sms_form_evaluate
								WHERE sfe_ps_id = ps_id AND sfe_gp_id = ? AND sfe_active_status = 'Y' AND sfe_fm_id = ?
							)THEN 1 ELSE 0 END) AS is_evaluated
						FROM $this->db_sms.sms_mc
						LEFT JOIN $this->db_sms.sms_person ON ps_id = mc_ps_id
						WHERE mc_status = 'Y' AND mc_ss_id = ?
						ORDER BY ps_code ASC";
		$query = $this->db_SMS->query($sql, array($gp_id, $sfe_fm_id, $ss_id));
		return $query;
	}

	public function	get_current_fm($fm_id){
		$sql = "SELECT *
						FROM $this->db_sms.sms_form_main
						WHERE fm_id = ?";
		$query = $this->db_SMS->query($sql, array($fm_id));
		return $query;
	}

	public function	get_fqp_by_fm_id($fm_id){
		$sql = "SELECT *
						FROM $this->db_sms.sms_form_question_primary
						WHERE fqp_fm_id = ?";
		$query = $this->db_SMS->query($sql, array($fm_id));
		return $query;
	}

	public function	get_fqs_by_fm_id($fm_id){
		$sql = "SELECT *
						FROM $this->db_sms.sms_form_question_secondary
						WHERE fqs_fm_id = ?";
		$query = $this->db_SMS->query($sql, array($fm_id));
		return $query;
	}

	public function get_fqs_ans($ps_id, $gp_id, $fm_id, $fqs_id){
		$sql = "SELECT sfa_val_int, sfa_val_text
						FROM $this->db_sms.sms_form_ans
						LEFT JOIN $this->db_sms.sms_form_evaluate ON sfe_id = sfa_sfe_id
						WHERE sfe_ps_id = ? AND sfe_gp_id = ?	AND sfe_fm_id = ? AND sfa_fqs_id = ? AND sfe_active_status = 'Y'";
		$query = $this->db_SMS->query($sql, array($ps_id, $gp_id, $fm_id, $fqs_id));
		return $query;
	}

	public function get_ps_id_by_year($year){
		$sql = "SELECT ps_id, ps_code, ps_name, ps_gp_id
						FROM $this->db_sms.sms_person
						WHERE ps_year = ?";
		$query = $this->db_SMS->query($sql, array($year));
		return $query;
	}

	public function get_avg_evaluateion($ps_id, $fm_id){
		$sql = "SELECT sfa_id, AVG(sfa_val_int) AS sfa_val_int_avg, sfa_sfe_id, sfa_fqs_id, fqs_weight, fqs_is_calculator,
							(SELECT fqs_description
								FROM $this->db_sms.sms_form_question_secondary
								WHERE fqs_id = sfa_fqs_id
							) AS fqs_description
						FROM $this->db_sms.sms_form_ans
						LEFT JOIN $this->db_sms.sms_form_evaluate ON sfe_id = sfa_sfe_id
						LEFT JOIN $this->db_sms.sms_form_question_secondary ON fqs_id = sfa_fqs_id
						WHERE sfe_ps_id = ? AND sfe_fm_id = ? AND sfe_active_status = 'Y'
						GROUP BY sfa_fqs_id";
		$query = $this->db_SMS->query($sql, array($ps_id, $fm_id));
		return $query;
	}

	public function delete_old_evaluate($fm_id, $ps_id, $gp_id) {
		$sql = "SELECT *
						FROM $this->db_sms.sms_form_evaluate
						WHERE sfe_fm_id = ? AND sfe_ps_id = ? AND sfe_gp_id = ? AND sfe_active_status = 'Y'";
		$query = $this->db_SMS->query($sql, array($fm_id, $ps_id, $gp_id));
		$query = $query->row_array();
		$sfe_id_delete = $query['sfe_id'];
		$sql = "UPDATE sms_form_evaluate
						SET sfe_active_status = 'E'
						WHERE sfe_id = ?";
		$query = $this->db_SMS->query($sql, array($sfe_id_delete));
		$sql = "UPDATE sms_form_ans
						SET sfa_active_status = 'E'
						WHERE sfa_sfe_id = ?";
		$query = $this->db_SMS->query($sql, array($sfe_id_delete));
		return $query;
	}

	public function insert_form_evaluate($sfe_ps_id, $sfe_fm_id, $sfe_gp_id){
		$sql = "INSERT INTO $this->db_sms.sms_form_evaluate(sfe_ps_id, sfe_fm_id, sfe_gp_id)
						VALUES(?,?,?)";
		$query = $this->db_SMS->query($sql, array($sfe_ps_id, $sfe_fm_id, $sfe_gp_id));
		return $this->db_SMS->insert_id();
	}

	public function insert_form_ans($sfa_val_int, $sfa_val_text, $sfa_sfe_id, $sfa_fqs_id){
		$sql = "INSERT INTO $this->db_sms.sms_form_ans(sfa_val_int, sfa_val_text, sfa_sfe_id, sfa_fqs_id)
						VALUES(?,?,?,?)";
		$query = $this->db_SMS->query($sql, array($sfa_val_int, $sfa_val_text, $sfa_sfe_id, $sfa_fqs_id));
		return $this->db_SMS->insert_id();
	}

	public function get_current_ps_details($ps_id){
		$sql = "SELECT *
						FROM $this->db_sms.sms_person
						LEFT JOIN $this->db_sms.sms_group ON gp_id = ps_gp_id
						LEFT JOIN $this->db_sms.sms_proceeding ON ps_id = pro_ps_id AND pro_active_status = 'Y'
						LEFT JOIN $this->db_sms.sms_proceed_doc ON pdo_pro_id = pro_id
						LEFT JOIN $this->db_sms.sms_journal ON ps_id = jou_ps_id AND jou_active_status = 'Y'
						LEFT JOIN $this->db_sms.sms_pre_doc ON doc_jou_id = jou_id
						
						WHERE ps_id = ?";
		$query = $this->db_SMS->query($sql, array($ps_id));
		return $query;
	}

	public function get_current_ps_details_by_ps_person_id($ps_person_id){
		$sql = "SELECT *
						FROM $this->db_sms.sms_person
						LEFT JOIN $this->db_sms.sms_group ON gp_id = ps_gp_id
						LEFT JOIN $this->db_sms.sms_proceeding ON ps_id = pro_ps_id AND pro_active_status = 'Y'
						LEFT JOIN $this->db_sms.sms_proceed_doc ON pdo_pro_id = pro_id
						LEFT JOIN $this->db_sms.sms_journal ON ps_id = jou_ps_id AND jou_active_status = 'Y'
						LEFT JOIN $this->db_sms.sms_pre_doc ON doc_jou_id = jou_id
						WHERE ps_person_id = ?";
		$query = $this->db_SMS->query($sql, array($ps_person_id));
		return $query;
	}

	public function get_form_evaluate_by_ps_id($ps_id){
		$sql = "SELECT *
						FROM $this->db_sms.sms_form_evaluate
						WHERE sfe_ps_id = ? AND sfe_active_status = 'Y'";
		$query = $this->db_SMS->query($sql, array($ps_id));
		return $query;
	}

}
?>
