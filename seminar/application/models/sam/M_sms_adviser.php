<?php
/*
* M_sms_adviser
* Load and filter data in table, used by v_seminar_adviser(View) & Seminar_adviser(Controller)
* @author	Siwakorn Yomsatienkul, Wanichaya
* @Create Date 2562-01-17
*/
?>

<?php

include_once("Sms_model.php");

class M_sms_adviser extends Sms_model {

/*
* aOrderBy = array('fieldname' => 'ASC|DESC', ... )
*/

	/*
	* get_gp
	* Linking table data
	* @input	-
	* @output	Extracted data using username as reference
	* @author	Siwakorn Yomsatienkul, Wanichaya
	* @Create Date 2560-9-28
	*/
	function get_gp($UsID){
		$sql = "SELECT * FROM ".$this->db_sms.".".$this->config->item("prefix_db")."group WHERE gp_master = '".$UsID."'";
		$query = $this->db_SMS->query($sql);
		return $query;
	}

 	/*
 	* get_all
 	* Query "group, person, status, theme, session and session_group" data from database and arrange by ps_seq in ascending order
 	* @input	-
 	* @output	Datas in table
 	* @author	Siwakorn Yomsatienkul, Wanichaya
 	* @Create Date 2562-01-17
 	*/
	function get_all($UsID){
		//$session_usId = $this->session->userdata("UsID");
		$sql = "SELECT *
				FROM ".$this->db_sms.".".$this->config->item("prefix_db")."group
				LEFT JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."person
				ON ps_gp_id = gp_id
				LEFT JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."status
				ON ps_st_id = st_id
				LEFT JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."theme
				ON ps_thm_id = thm_id
				LEFT JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."session
				ON ps_ss_id = ss_id
				LEFT JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."session_group
				ON sg_ss_id = ss_id
				WHERE gp_master = '".$UsID."' ORDER BY ps_seq ASC"  ;
		$query = $this->db_SMS->query($sql);
		return $query;
	}

 /*
 * get_all_by_gpId
 * Query "group, person, status, theme, session and session_group" data from database, filter with gp_id and arrange by ps_code in ascending orderLinking table data.
 * @input	-
 * @output	Get datas in table ad arrange with ID
 * @author	Siwakorn Yomsatienkul, Wanichaya
 * @Create Date 2562-01-17
 */

	function get_all_by_gpId($UsID,$GpID){
		//เพิ่มใหม่ 
		$date_now = date('Y-m-d');
		HR_gendate_yeartype_date($date_now,3,$start_date,$end_date);
		list($year_edu,$month_edu,$day_edu) = explode('-',$start_date);
		//$session_usId = $this->session->userdata("UsID");
		$sql = "SELECT  *
					FROM ".$this->db_sms.".".$this->config->item("prefix_db")."group
					LEFT JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."person
						ON ps_gp_id = gp_id AND ps_year = '$year_edu'
					LEFT JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."theme
						ON ps_thm_id = thm_id
					LEFT JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."proceeding
						ON ps_id = pro_ps_id AND pro_active_status = 'Y' AND pro_status = 'Y'
					LEFT JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."proceed_doc
						ON pro_id = pdo_pro_id
					LEFT JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."journal
						ON ps_id = jou_ps_id AND jou_active_status = 'Y' AND jou_status = 'Y'
					LEFT JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."powerpoint
						ON ps_id = ppt_ps_id AND ppt_active_status = 'Y'
					LEFT JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."pre_doc
						ON jou_id = doc_jou_id
					LEFT JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."session
						ON ps_ss_id = ss_id
					LEFT JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."session_group
						ON sg_ss_id = ss_id
					WHERE gp_master = '".$UsID."' AND gp_id = '".$GpID."'  AND ps_id IS NOT NULL
					GROUP BY ps_id
					ORDER BY pro_active_status DESC, jou_active_status DESC, ps_code ASC";
		 $query = $this->db_SMS->query($sql);
		return $query;

	}

/*
	! Not used in final version !
	function get_options($optional='y') {
		$qry = $this->get_all();
		if ($optional=='y') $opt[''] = '-----เลือก-----';
		foreach ($qry->result() as $row) {
			$opt[$row->PK_FIELD] = $row->FIELD_NAME;
		}
		return $opt;
	}
*/

	/*
	* get_tab_year
	* Create tab using data as reference
	* @input	-
	* @output	Tap that seperated by ss_year extracted from database-currently not used right now
	* @author	Mix, Wanichaya
	* @Create Date 2562-01-17
	*/
	public function get_tab_year($group)
	{
		$sql = "SELECT gp_id,ss_year
			FROM ".$this->db_sms.".".$this->config->item("prefix_db")."person
			JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."session
			ON ps_ss_id = ss_id
			JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."group
			ON ps_gp_id = gp_id
			WHERE gp_master = '".$group."' ";
			//echo $sql;
		$query = $this->db_SMS->query($sql);
				echo "<pre>";
		print_r ($query->result());
		echo "</pre>";
	 echo  $this->db_SMS->last_query();
		return $query;
	}

	// add your functions here

} // end class M_sms_status
?>
