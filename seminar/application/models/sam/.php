<?php
/* SE seminar and assess management system
 * Create by: 
 * Date: 
 */
 
include_once("Da_sms_summary.php");
class M_sms_summary extends Da_sms_summary{

	public function __construct(){
		parent::__construct();
	}

	function get_name(){
		$sql = "SELECT * FROM ".$this->amis_db.".amis_text_section ";
		$query = $this->db->query($sql);
		return $query;
	}
}//end class
 
?>