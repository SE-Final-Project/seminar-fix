<?php
/* SE seminar and assess management system
 * Create by: patipan jeerararuensuk
 * Da_sms_postpone
 * Date: 18-10-2016
 */

include_once("Sms_model.php");
class Da_sms_postpone extends Sms_model{

    public function __construct(){
      parent::__construct();
    }//__construct
		//บันทึกข้อความลงdata base
	/* insert_postpone
		Insert data session to Seminar table
		input : pp_ss_id_change , pp_comment
		output : -
		author : Patipan Jeerararunsuk
		date : 2560-09-26
	*/
		public function insert($pp_ps_id, $pp_ss_id ,$pp_ss_id_change ,$pp_comment){
			$sql = "INSERT INTO $this->db_sms.sms_postpone(pp_ps_id, pp_ss_id, pp_ss_id_change, pp_status, pp_comment)
	            VALUES(?,?,?,'W',?)";
	    $query = $this->db_SMS->query($sql, array($pp_ps_id, $pp_ss_id, $pp_ss_id_change ,$pp_comment));
	    return $query;
		}

}//end class

?>
