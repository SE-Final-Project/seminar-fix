<?php
/* SE seminar and assess management system
 * Create by: Tidarak Srimek
 * Date: 18-10-2016
 */
 
include_once("Da_sms_postpone.php");
class M_sms_postpone extends Da_sms_postpone{

	public $fmst_id;
	public $fmst_name;
	public $fmst_abbr;
	public $fmst_year;

	public $last_insert_id;
	public function __construct(){
		parent::__construct();
	} 
	
	public function get_session($person_id){ // เกี่ยวกับการ query ข้อมูลของตาราง ในส่วนของ ps_ss_id 
		$sql = "SELECT * FROM ".$this->db_sms.".`sms_person` 
				LEFT JOIN sms_session
				ON ss_id = ps_ss_id
				WHERE ps_person_id = ?";
		$query = $this->db_SMS->query($sql, array($person_id));
		return $query;
	}//end postpone fns
	
	public function get_postpone($person_id){ 
		$sql = "SELECT * FROM ".$this->db_sms.".`sms_postpone`
				WHERE pp_ps_id = '".$person_id."'";
		$query = $this->db_SMS->query($sql);
		return $query;
	}
	public function insert() {
		// if there is no auto_increment field, please remove it
		$sql = "INSERT INTO ".$this->db_sms.".`sms_folder`(fmst_id, fmst_name, fmst_abbr, fmst_year)
				VALUES(?, ?, ?, ?)";
		$this->eqs->query($sql, array($this->fmst_id, $this->fmst_name, $this->fmst_abbr, $this->fmst_year));
		$this->last_insert_id = $this->eqs->insert_id();
	}
	
	public function getdatess($date_gp_id,$year_gp_id) // เกี่ยวกับการนำข้อมูลของวันที่ในตารางออกมาแสดง
	{
		$sql = "SELECT ss_date , ss_id ,gp_id,ss_year
				FROM sms_session 
				JOIN sms_session_group
				ON ss_id = sg_ss_id
				LEFT JOIN sms_group
				ON  sg_gp_id = gp_id
				WHERE '".$date_gp_id."' = gp_id && '".$year_gp_id."' = ss_year
				GROUP BY ss_date";
		$query = $this->db_SMS->query($sql);
		return $query;
		
	}
	
	
}//end class
 
?>