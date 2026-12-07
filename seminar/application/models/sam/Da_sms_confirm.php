<?php
/*
* Da_sms_confirm
* Base Data of confirm
* @author Palapol Hinsui
* @Create Date 2560-12-10
*/
include_once("Sms_model.php");
class Da_sms_confirm extends Sms_model{
	public $ps_id;
	public $ps_ref;
	public $ps_ss_id;
	public $pp_id;
	public $pp_status;
	public $pp_ss_id_change;
	public $pp_comment_teacher;

    public function __construct(){
      parent::__construct();
    }//__construct
    /* update_postpone1
		update data postpone
		input : data postpone form view  
		output : -
		author : Palapol Hinsui
		date : 10/12/2560
	*/
	function update_postpone1() {
		// if there is no primary key, please remove WHERE clause.
		$sql = "UPDATE ".$this->db_sms.".".$this->config->item("prefix_db")."postpone
				LEFT JOIN sms_person ON sms_postpone.pp_id = sms_person.ps_postpone_id
				SET pp_status = ? , pp_comment_teacher = ? , ps_ref = 'Y' , ps_ss_id = ?
				WHERE sms_person.ps_code = ps_ss_id";
		$this->db_SMS->query($sql,array($this->pp_status,$this->pp_comment_teacher,$this->ps_ss_id));
	}
	/* update_postpone
		update data postpone
		input : data postpone form view  
		output : -
		author : Palapol Hinsui
		date : 10/12/2560
	*/
	function update_postpone($pst,$pct,$pid) {
		// if there is no primary key, please remove WHERE clause.
		$sql = "UPDATE ".$this->db_sms.".".$this->config->item("prefix_db")."postpone
				SET	pp_status = '".$pst."' , pp_comment_teacher = '".$pct."'
				WHERE pp_id='".$pid."'";
		$this->db_SMS->query($sql);
	}
	/* update_date_person
		update data person
		input : data person form view  
		output : -
		author : Palapol Hinsui
		date : 10/12/2560
	*/
	function update_date_person($psid,$psch) {
		// if there is no primary key, please remove WHERE clause.
		$sql = "UPDATE ".$this->db_sms.".".$this->config->item("prefix_db")."person
				SET	ps_ss_id = '".$psch."' 
				WHERE ps_code='".$psid."'";
		$this->db_SMS->query($sql);
	}

}//end class Da_sms_confirm

?>
