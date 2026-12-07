<?php 
/*
* Da_student_index2
* get data from database
* @author Pimsiri Tiposod
* @Create Date 2560-09-11
*/
include("Sms_model.php");
class Da_student_index2 extends Sms_model{
	
	
    public function __construct(){
      parent::__construct();
    }//__construct
	
 /*
* insert
* insert from database
* @input -
* @output The last insert 
* @author Pimsiri Tiposod
* @Create Date 2560-09-11
*/	 
    function insert() {
	$sql = "INSERT INTO ".$this->db_sms.".".$this->config->item("prefix_db")."comment(cm_ps_id, cm_fw_id, cm_comment)
			VALUES (?,?,?)";
	 return $this->db_SMS->query($sql,array($this->cm_ps_id, $this->cm_fw_id , $this->cm_comment)) ;
	 
    }
		 /*
* update
* update sms_flow
* @input -
* @output update flow
* @Pimsiri Tiposod
* @Create Date 2560-09-11
*/	
	function update() {
	$sql = "UPDATE  ".$this->db_sms.".sms_flow
  				SET	fw_title=?, fw_seq=?, fw_active=?, fw_ref=?, fw_datetime= ?
  				WHERE fw_id=?";
  		$this->db_SMS->query($sql, array($this->fw_id, $this->fw_title, $this->fw_seq, $this->fw_active, $this->fw_ref, $this->fw_datetime));
}
}
?>