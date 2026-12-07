<?php

include_once("Da_sms_ranking.php");

class M_sms_ranking extends Da_sms_ranking {

	/*
	 * aOrderBy = array('fieldname' => 'ASC|DESC', ... )
	 */
	public $ss_theme;

	function get_all_theme(){
		$sql = "SELECT gp_id,gp_master,gp_master_name FROM ".$this->db_sms.".".$this->config->item("prefix_db")."group
				";

		$query = $this->db_SMS->query($sql);
		return $query;
	} //new getgroup version

	function get_all_s(){

	$sql = "SELECT *
				FROM ".$this->db_sms.".".$this->config->item("prefix_db")."session
				LEFT JOIN sms_session_group
				ON sms_session.ss_id = sms_session_group.sg_ss_id
				LEFT JOIN sms_group
				ON sms_group.gp_id = sms_session_group.sg_gp_id
				ORDER BY sms_session.ss_date ASC
				";
		$query = $this->db_SMS->query($sql);
		return $query;
	}

	function get_tech($aOrderBy=""){
		$orderBy = "";
		if ( is_array($aOrderBy) ) {
			$orderBy.= "ORDER BY ";
			foreach ($aOrderBy as $key => $value) {
				$orderBy.= "$key $value, ";
			}
			$orderBy = substr($orderBy, 0, strlen($orderBy)-2);
		}

	$sql = "SELECT *FROM ".$this->db_sms.".".$this->config->item("prefix_db")."session_group
			LEFT JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."session
			ON sg_ss_id = ss_id
			LEFT JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."group
			ON sg_gp_id = gp_id
			GROUP BY ss_date ORDER BY ss_date , ss_id ASC";
		$query = $this->db_SMS->query($sql);
		return $query;

	}

	function search_session(){
		$sql = "SELECT * FROM ".$this->db_sms.".".$this->config->item("prefix_db")."session
				WHERE ss_date = ?";
		$query = $this->db_SMS->query($sql, array($this->ss_date));
		return $query;
	}

	public function get_student_table(){
		$sql = "SELECT * FROM ".$this->db_sms.".`sms_person`
				WHERE ps_gp_id = ?
				";
		$query = $this->db_SMS->query($sql,array($this->ps_gp_id));
		return $query;
	}//End get student

	function count_session(){
		$sql = "SELECT COUNT(`rank_ss_id`) as cnt FROM sms_rank WHERE rank_ss_id = ? AND rank_status = 'W'
				";
		$query = $this->db_SMS->query($sql,array($this->ps_ss_id));
		return $query;
	}

	function get_group()
	{
		$sql = "SELECT * FROM ".$this->db_sms.".".$this->config->item("prefix_db")."session_group
				LEFT JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."group
				ON sg_gp_id = gp_id
				LEFT JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."session
				ON sg_ss_id = ss_id
				WHERE ss_date = ?
				group by gp_id
				";

		//$sql .=	"LEFT JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."sms_person ON ps_ss_id = ss_id";
		$query = $this->db_SMS->query($sql, array($this->ss_date));
		return $query;
	}

	function get_person_group($gp){
		$temp = explode(",",$gp);
		$sql = "SELECT * FROM ".$this->db_sms.".".$this->config->item("prefix_db")."person
				LEFT JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."group
				ON ps_gp_id = gp_id
				LEFT JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."session
				ON ps_ss_id = ss_id
				LEFT JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."session_group
				ON sg_ss_id = ss_id
				LEFT JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."status
				ON ps_st_id = st_id
				LEFT JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."theme
				ON ps_thm_id = thm_id
				WHERE ps_seq = 0";

				foreach($temp as $key => $value){
					if($key == 0){
					$sql .=" AND gp_master_name = '".$temp[0]."' ";
					}else{
					$sql .= "OR gp_master_name = '".$temp[$key]."' ";
					}
				}
			$sql .= "ORDER BY ps_code ASC";
			$query = $this->db_SMS->query($sql);

			return $query;
	}
	function check_group(){
		$sql = "SELECT * FROM ".$this->db_sms.".".$this->config->item("prefix_db")."session_group
				LEFT JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."session
				ON sg_ss_id = ss_id
				LEFT JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."group
				ON sg_gp_id = gp_id
				LEFT JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."person
				ON gp_id = ps_gp_id
				LEFT JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."rank
				ON ps_id = rank_ps_id
				WHERE ss_date = ? AND rank_status = 'W' ORDER BY ps_seq ASC" ;
		$query = $this->db_SMS->query($sql, array($this->ss_date));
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

} // end class M_sms_session
?>
