<?php
/*
* M_sms_person
* Loading account permission
* @author Siwakorn Yomsatienkul ,Wachiraporn
* @Create Date 2561-02-06
* @Update Date 2562-02-15
*/
?>
<?php

include_once("Da_sms_person.php");

class M_sms_person extends Da_sms_person {

	/*
	 * aOrderBy = array('fieldname' => 'ASC|DESC', ... )
	 */

	/*
	 * get_all
	 * Loading person data
	 * @input
	 * @output
	 * @author Siwakorn ,Wachiraporn
	 * @Create Date 2560-09-05
	 * @Update Date 2562-02-15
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
	}// end get_all

	/*
 	 * get_options
	 * Show option
 	 * @input -
 	 * @output option
 	 * @author Siwakorn ,Wachiraporn
 	 * @Create Date 2560-09-05
 	 * @Update Date 2562-02-15
 	 */
	function get_options($optional='y') {
		$qry = $this->get_all();
		if ($optional=='y') $opt[''] = '-----เลือก-----';
		foreach ($qry->result() as $row) {
			$opt[$row->PK_FIELD] = $row->FIELD_NAME;
		}
		return $opt;
	}// end get_option


	/*
	 * get_student_by_psid
	 * Using psid in database to find student name
	 * @input -
	 * @output -
	 * @author Siwakorn ,Wachiraporn
	 * @Create Date 2560-09-05
	 * @Update Date 2562-02-15
	 */
	public function get_student_by_psid($ps_person_id,$ps_year){
		$sql = "SELECT * FROM ".$this->db_sms.".".$this->config->item("prefix_db")."person
				WHERE ps_person_id = '".$ps_person_id."' AND ps_year = '".$ps_year."'";

		$query = $this->db_SMS->query($sql);

		return $query;
	}// end get_student_by_usid

	/*
	 * get_year
	 * Get year of document
	 * @input -
	 * @output -
	 * @author Siwakorn ,Wachiraporn
	 * @Create Date 2560-09-05
	 * @Update Date 2562-02-15
	 */
	public function get_year(){
		$sql = "SELECT * FROM ".$this->db_sms.".".$this->config->item("prefix_db")."person GROUP BY ps_year DESC";

		$query = $this->db_SMS->query($sql);
		return $query;
	}// end get_year

	/*
	 * get_student_by_id
	 * Get student using their id
	 * @input -
	 * @output -
	 * @author Siwakorn ,Wachiraporn
	 * @Create Date 2560-9-5
	 * @Update Date 2562-02-15
	 */
	public function get_student_by_id($ps_person_id){
		$sql = "SELECT * FROM ".$this->db_sms.".".$this->config->item("prefix_db")."person WHERE ps_person_id = '".$ps_person_id."' ";
		//$sql1 = "SELECT * FROM ".$this->db_sms.".sms_person WHERE ps_person_id = 3";

		$query = $this->db_SMS->query($sql);

		return $query;
	}// end get_student_by_usid

	/*
	 * show_studentts
	 * Display student data
	 * @input -
	 * @output -
	 * @author Siwakorn ,Wachiraporn
	 * @Create Date 2560-09-05
	 * @Update Date 2562-02-15
	 */
	public function show_studentts($gp,$today){
		$sql = "SELECT * FROM ".$this->config->item("sms_dbname").".sms_person
				LEFT JOIN  ".$this->config->item("sms_dbname").".sms_session
				ON ps_ss_id = ss_id
				LEFT JOIN ".$this->config->item("sms_dbname").".sms_group
				ON ps_gp_id = gp_id
				LEFT JOIN ".$this->config->item("amis_dbname").".amis_collegian
				ON col_ps_id = ps_id
				WHERE ps_gp_id = '".$gp."' AND ss_date = '".$today."'
				GROUP BY ps_id
				ORDER BY ps_seq ASC";
		$query = $this->db_SMS->query($sql);

		return $query;
	}// end show_studentts

	/*
	 * show_studentts2
	 * Unnecessary function
	 * @input -
	 * @output -
	 * @author Siwakorn ,Wachiraporn
	 * @Create Date 2560-09-05
	 * @Update Date 2562-02-15
	 */
	public function show_studentts2($gp,$today){
		$sql = "SELECT * FROM ".$this->config->item("sms_dbname").".sms_person
				LEFT JOIN  ".$this->config->item("sms_dbname").".sms_session
				ON ps_ss_id = ss_id
				LEFT JOIN ".$this->config->item("sms_dbname").".sms_group
				ON ps_gp_id = gp_id
				LEFT JOIN ".$this->config->item("amis_dbname").".amis_collegian
				ON col_ps_id = ps_id
				WHERE ps_gp_id != '".$gp."' AND ss_date = '".$today."'
				GROUP BY ps_id
				ORDER BY ps_seq ASC";
		$query = $this->db_SMS->query($sql);

		return $query;
	}// end show_studentts2

	/*
	 * show_studenttss
	 * Unnecessary function
	 * @input -
	 * @output -
	 * @author Siwakorn ,Wachiraporn
	 * @Create Date 2560-09-05
	 * @Update Date 2562-02-15
	 */
	public function show_studenttss($gp,$today){
		$sql = "SELECT * FROM ".$this->config->item("sms_dbname").".sms_person
				LEFT JOIN  ".$this->config->item("sms_dbname").".sms_session
				ON ps_ss_id = ss_id
				LEFT JOIN ".$this->config->item("sms_dbname").".sms_group
				ON ps_gp_id = gp_id
				LEFT JOIN ".$this->config->item("amis_dbname").".amis_collegian
				ON col_ps_id = ps_id
				LEFT JOIN ".$this->config->item("amis_dbname").".amis_pre
				ON col_pres_id = pres_id
				WHERE ps_gp_id != '".$gp."' AND ss_date = '".$today."'
				GROUP BY ps_id
				ORDER BY ps_seq ASC";
		$query = $this->db_SMS->query($sql);

		return $query;
	}// end show_studenttss

	/*
	 * get_student
	 * Return student name from sms_person
	 * @input -
	 * @output -
	 * @author Siwakorn ,Wachiraporn
	 * @Create Date 2560-09-05
	 * @Update Date 2562-02-15
	 */
	function get_student($ps_id){
		$sql = "SELECT * FROM ".$this->db_sms.".sms_person
				WHERE ps_person_id = '".$ps_id."'";
		$query = $this->db_SMS->query($sql);
		return $query;
	}// end get_student

	/*
	* updateflow
	* update flow
	* @input ps_fw_id ,ps_st_id
	* @output -
	* @author Siwakorn ,Wachiraporn
	* @Create Date 2560-09-05
	* @Update Date 2562-02-15
	*/
	function updateflow(){

		$sql = "UPDATE ".$this->db_sms.".".$this->config->item("prefix_db")."person
				SET ps_fw_id=?,ps_st_id=?
				WHERE ps_id=?";
		$this->db_SMS->query($sql, array($this->ps_fw_id,$this->ps_st_id,$this->ps_id));
	}// end update_flow

	function get_person_curent_year($year){
		$sql = "SELECT * 
					FROM ".$this->db_sms.".sms_person
					LEFT JOIN ".$this->db_sms.".sms_group
						ON ps_gp_id = gp_id
					WHERE ps_year = ".$year."
					ORDER BY ps_code,convert(ps_name using tis620)";
		$query = $this->db_SMS->query($sql);
		return $query;
	}

} // end class M_sms_person
?>
