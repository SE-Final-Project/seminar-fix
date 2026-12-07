<?php
/* SE seminar and assess management system
 * Create by: Tidarak Srimek
 * Date: 8-9-2016
 */

include_once("Da_sms_mc.php");

class M_sms_mc extends Da_sms_mc {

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
				FROM ".$this->db_sms.".".$this->config->item("prefix_db")."mc $orderBy";
		$query = $this->db_SMS->query($sql);
		echo "<pre>";
		print_r($query->result());
		echo "</pre>";

		//echo $this->db_SMS->last_query();die;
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

	function get_date()
	{
		$sql = "SELECT * FROM sms_session
				GROUP BY ss_date;";
		$query = $this->db_SMS->query($sql);
		return $query ;
	}//mc date

	function get_table($datToday)
	{
		// $today = date("Y-m-d");
		// $dd = date('d');
		// $yy = date('Y');
		// $mm = date('m');
		// $today = $yy."-".$mm."-".$dd;
		$sql = "SELECT *
						FROM $this->db_sms.sms_mc
						LEFT JOIN $this->db_sms.sms_person ON mc_ps_id = ps_id
						INNER JOIN $this->db_sms.sms_session ON ss_id = mc_ss_id
						WHERE ss_date = '".$datToday."' AND mc_status = 'Y'";
		$query = $this->db_SMS->query($sql);
		return $query;
	}//show mc name

	function get_person()
	{

		$sql = "SELECT *
				FROM sms_person
				LEFT JOIN sms_session ON ps_ss_id = ss_id
				WHERE ps_ss_id != ?
				" ;
		$query = $this->db_SMS->query($sql,array($this->ss_id));
		//echo "<pre>";
		//print_r($query->result());
		//echo "</pre>";
		return $query ;


	}//list student name

	function get_date_mc()
	{
		$sql="SELECT * ,
						(SELECT mc_date
							FROM sms_session
							WHERE ss_id = mc_ss_id
						)AS mc_date
					FROM sms_mc
			  	WHERE mc_date = ? ; " ;
		$query = $this->db_SMS->query($sql,array($this->mc_date));
		echo "<pre>";
		print_r($query->result());
		echo "</pre>";

		return $query ;

	}

	function get_person_mc()
	{
		$sql="SELECT * FROM sms_mc
			  WHERE mc_ps_id = ? ; " ;
		$query = $this->db_SMS->query($sql,array($this->mc_ps_id));
		//echo "<pre>";
		//print_r($query->result());
		//echo "</pre>";

		return $query ;

	}

	function get_duration()
	{
		$sql="SELECT * FROM sms_mc
			  WHERE mc_dur = ? ; " ;
		$query = $this->db_SMS->query($sql,array($this->mc_dur));
		//echo "<pre>";
		//print_r($query->result());
		//echo "</pre>";

		return $query ;

	}

	function duration_mc()
	{
		$sql = "SELECT * FROM sms_duration";
		$query = $this->db_SMS->query($sql);
		//echo "<pre>";
		//print_r($query->result());
		//echo "</pre>";

		return $query;
	}//status mc


	// add your functions here

} // end class M_sms_mc
?>
