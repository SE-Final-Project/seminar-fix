<?php
/* SE seminar and assess management system
 * Create by: Tidarak Srimek
 * Date: 18-10-2016
 */

include_once("Sms_model.php");
class Da_sms_postpone extends Sms_model{
	
	public $pp_comment;
	public $pp_ps_id;
	public $pp_ss_id;
	
	public $pp_status;
	 
    public function __construct(){
      parent::__construct();
    }//__construct
	
	function insert_postpone() { // เกี่ยวกับการบันทึกข้อมูลลง database
		// if there is no auto_increment field, please remove it
		$sql = "INSERT INTO ".$this->db_sms.".".$this->config->item("prefix_db")."postpone (`pp_ps_id`, `pp_ss_id`, `pp_comment`,`pp_date`)
				VALUES(?, ?, ?,NOW())";
		$this->db_SMS->query($sql, array( $this->pp_ps_id,$this->ss_date, $this->pp_comment));
		$this->last_insert_id = $this->db_SMS->insert_id();
		//insert_person($this->gp_id);
	}
	
}//end class

?>