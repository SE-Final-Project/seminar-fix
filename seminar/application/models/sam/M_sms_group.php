<?php
include_once("Da_sms_group.php");

/*
* M_sms_group
* Base Data of M_sms_group to Manage Group Management
* @author	Pitchsirin, Wanichaya
* @Create Date 2562-01-17
*/
class M_sms_group extends Da_sms_group {


	/*
	* get_all
	* Show all data group
	* @input	-
	* @output	Show all data group
	* @author	Pitchsirin, Wanichaya
	* @Create Date 2562-01-17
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
				FROM ".$this->db_sms.".".$this->config->item("prefix_db")."group
				$orderBy";
		$query = $this->db_SMS->query($sql);
		return $query;
	}


	/*
	* get_options
	* Show optional for select in data group
	* @input	-
	* @output	Show optional for select master group
	* @author	Pitchsirin, Wanichaya
	* @Create Date 2562-01-17
	*/
	
	function get_options($optional='y') {
		$qry = $this->get_all();
		if ($optional=='y') $opt[''] = '-----เลือก-----';
		foreach ($qry->result() as $row) {
			$opt[$row->PK_FIELD] = $row->FIELD_NAME;
		}
		return $opt;
	}

	/*
	* search_master
	* Search master group name
	* @input	gp_master_id
	* @output	Show Master data
	* @author	Pitchsirin, Wanichaya
	* @Create Date 2562-01-17
	*/
	function search_master($id){
		$sql = "SELECT * FROM ".$this->db_sms.".".$this->config->item("prefix_db")."group
				WHERE gp_master = '".$id."'
				";
		$query = $this->db_SMS->query($sql, array( $this->gp_master));
		return $query;
	}

	/*
	* get_master
	* Show master group name
	* @input	-
	* @output	Show Master group name data (in SQL name:UsWgID No.16)
	* @author	Pitchsirin, Wanichaya
	* @Create Date 2562-01-17
	*/
	public function get_master(){
		
		$sql = "SELECT * 
					FROM ".$this->db_sms.".".$this->config->item("prefix_db")."group
					LEFT JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."person
						ON ".$this->db_sms.".".$this->config->item("prefix_db")."group.gp_id = ".$this->db_sms.".".$this->config->item("prefix_db")."person.ps_gp_id
					WHERE ".$this->db_sms.".".$this->config->item("prefix_db")."group.gp_active = 'Y' AND gp_id != 0
					GROUP BY ".$this->db_sms.".".$this->config->item("prefix_db")."group.gp_master
					ORDER BY convert(gp_master_name using tis620)";
		$query = $this->db_SMS->query($sql);
		return $query;
	}

	/*
	* get_student
	* Show Data Students and Groups
	* @input	-
	* @output	Show Info Students
	* @author	Pitchsirin, Wanichaya
	* @Create Date 2562-01-17
	*/
	public function get_student($value,$year){
		$sql = "SELECT * FROM ".$this->db_sms.".".$this->config->item("prefix_db")."person
				LEFT JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."group
				ON ".$this->db_sms.".".$this->config->item("prefix_db")."group.gp_id = ".$this->db_sms.".".$this->config->item("prefix_db")."person.ps_gp_id
				WHERE ".$this->db_sms.".".$this->config->item("prefix_db")."group.gp_master = '".$value."' AND ".$this->db_sms.".".$this->config->item("prefix_db")."person.ps_year = '".$year."'
				";
		$query = $this->db_SMS->query($sql);
		return $query;
	}

	/*
	* get_group
	* Show out group name
	* @input	-
	* @output	Show out group name
	* @author	Pitchsirin, Wanichaya
	* @Create Date 2562-01-17
	*/
	public function get_group(){
		$sql = "SELECT * FROM ".$this->db_sms.".".$this->config->item("prefix_db")."group
				LEFT JOIN ".$this->db_sms.".".$this->config->item("prefix_db")."person
				ON ".$this->db_sms.".".$this->config->item("prefix_db")."group.gp_id = ".$this->db_sms.".".$this->config->item("prefix_db")."person.ps_gp_id
				WHERE ".$this->db_sms.".".$this->config->item("prefix_db")."group.gp_active = 'Y'
				GROUP BY ".$this->db_sms.".".$this->config->item("prefix_db")."group.gp_master";
		$query = $this->db_SMS->query($sql);
		return $query;
	}

	/*
	* get_session
	* Show data session
	* @input	-
	* @output	Show data session
	* @author	Pitchsirin, Wanichaya
	* @Create Date 2562-01-17
	*/
	public function get_session(){
		$sql = "SELECT * FROM ".$this->db_sms.".".$this->config->item("prefix_db")."session
				";
		$query = $this->db_SMS->query($sql);
		return $query;
	}

	/*
	* get_student_table
	* Show out all data related to student
	* @input	-
	* @output	Show out all data related to student
	* @author	Pitchsirin, Wanichaya
	* @Create Date 2562-01-17
	*/
	public function get_student_table(){
		$sql = "SELECT * FROM ".$this->db_sms.".".$this->config->item("prefix_db")."person
				WHERE ps_gp_id = 0
				ORDER BY ps_id";
		$query = $this->db_SMS->query($sql);
		return $query;
	}

	/*
	* get_std_table
	* Show out all data related to subject table
	* @input	gp
	* @output	Show out all data related to subject table
	* @author	Pitchsirin, Wanichaya
	* @Create Date 2562-01-17
	*/
	public function get_std_table($gp){
		HR_gendate_yeartype_date(date('Y-m-d'),3,$start_date,$end_date);
		list($start_year, $start_month, $start_day) = explode("-", $start_date);
		$sql = "SELECT * FROM ".$this->db_sms.".".$this->config->item("prefix_db")."person
				WHERE ps_year = ".$start_year." AND ps_gp_id = 0
				";
				
		$query = $this->db_SMS->query($sql);
		return $query;
	}

	/*
	* get_detail
	* Show out extra detail
	* @input	gp_id
	* @output	Show out extra detailn
	* @author	Pitchsirin, Wanichaya
	* @Create Date 2562-01-17
	*/
	public function get_detail($gp_id){
		$sql = "SELECT * FROM ".$this->db_sms.".".$this->config->item("prefix_db")."group
				WHERE gp_id = '".$gp_id."'
				";
		$query = $this->db_SMS->query($sql);
		return $query;
	}

	/*
	* get_count
	* Show data out total of subject
	* @input	-
	* @output	Show data out total of subject
	* @author	Pitchsirin, Wanichaya
	* @Create Date 2562-01-17
	*/
	public function get_count(){
		$sql = "SELECT COUNT(ps_gp_id) as cnt FROM ".$this->db_sms.".".$this->config->item("prefix_db")."person
				WHERE ps_gp_id = 0
				";
		$query = $this->db_SMS->query($sql);
		return $query;
	}
	/*
	* get_count_gp
	* Show out total of student in that subject
	* @input	id
	* @output	Show out total of student in that subject
	* @author	Pitchsirin, Wanichaya
	* @Create Date 2562-01-17
	*/
	public function get_count_gp($id){
		$sql = "SELECT COUNT(ps_gp_id) as cnt_gp FROM ".$this->db_sms.".".$this->config->item("prefix_db")."person
				WHERE ps_gp_id = '".$id."'
				";
		$query = $this->db_SMS->query($sql);
		return $query;
	}

	/*
	* get_master_by_group
	* Show out teacher name by subject
	* @input	group
	* @output	Show out teacher name by subject
	* @author	Pitchsirin, Wanichaya
	* @Create Date 2562-01-17
	*/
	public function get_master_by_group($group)
	{
		$sql = "SELECT *
			FROM ".$this->db_sms.".".$this->config->item("prefix_db")."group
			WHERE gp_id = '".$group."' ";
		$query = $this->db_SMS->query($sql);
		return $query;
	}

	/*
	* get_master_by_group
	* Show out teacher name by subject
	* @input	group
	* @output	Show out teacher name by subject
	* @author	Pitchsirin, Wanichaya
	* @Create Date 2562-01-17
	*/
	public function get_master_by_gp_master($gp_master)
	{
		$sql = "SELECT *
						FROM $this->db_sms.sms_group
						WHERE gp_master = ?";
		$query = $this->db_SMS->query($sql, array($gp_master));
		return $query;
	}

	/*
	* get_master_by_group
	* Show out teacher name by subject
	* @input	group
	* @output	Show out teacher name by subject
	* @author	Pitchsirin, Wanichaya
	* @Create Date 2562-01-17
	*/
	public function get_ch_group($group)
	{
		$sql = "SELECT gp_id
			FROM ".$this->db_sms.".".$this->config->item("prefix_db")."group
			WHERE gp_id = '".$group."' ";
		$query = $this->db_SMS->query($sql);
		return $query;
	}

	/*
	* insert_group
	* Create Subject group into database
	* @input	-
	* @output	Data table
	* @author	Pitchsirin, Wanichaya
	* @Create Date 2562-01-17
	*/
	function insert_group() {
		$sql = "INSERT INTO ".$this->db_sms.".".$this->config->item("prefix_db")."group (`gp_master`,`gp_master_name`, `gp_datetime`)
				VALUES(?, ?, NOW())";
		$this->db_SMS->query($sql, array( $this->gp_master,$this->gp_master_name));
		$this->last_insert_id = $this->db_SMS->insert_id();
	}

	/*
	* insert_session_group
	* Create session group into database
	* @input	-
	* @output	Data table
	* @author	Pitchsirin, Wanichaya
	* @Create Date 2562-01-17
	*/
	function insert_session_group(){
		$sql = "INSERT INTO ".$this->db_sms.".".$this->config->item("prefix_db")."person (`ps_gp_id`)
				VALUES(?)";
		$this->db_SMS->query($sql, array( $this->ps_gp_id));
	}

	/*
	* insert_person
	* Create student data into database (update)
	* @input	-
	* @output	Data table
	* @author	Pitchsirin, Wanichaya
	* @Create Date 2562-01-17
	*/
	function insert_person($val,$value) {
		$sql = "UPDATE ".$this->db_sms.".".$this->config->item("prefix_db")."person
				SET	ps_gp_id = '".$val."'
				WHERE ps_id = '".$value."' ";
		$this->db_SMS->query($sql, array($this->ps_gp_id));
	}

	/*
	* delete_person
	* Delete student data from database (update)
	* @input	-
	* @output	Data table
	* @author	Pitchsirin, Wanichaya
	* @Create Date 2562-01-17
	*/
	function delete_person($ps_gp) {
		$sql = "UPDATE ".$this->db_sms.".".$this->config->item("prefix_db")."person
				SET	ps_gp_id = 0
				WHERE ps_id = '".$ps_gp."' ";
		$this->db_SMS->query($sql, array($this->ps_gp_id));
	}

	/*
	* delete_group
	* Delete subject group from database
	* @input	-
	* @output	Data table
	* @author	Pitchsirin, Wanichaya
	* @Create Date 2562-01-17
	*/
	function delete_group() {
		$sql = "DELETE FROM ".$this->db_sms.".".$this->config->item("prefix_db")."group
				WHERE gp_id=?";
		$this->db_SMS->query($sql, array($this->gp_id));
	}

} // end class M_sms_group
?>
