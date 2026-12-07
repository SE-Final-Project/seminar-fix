<?php
include_once("Da_sms_person.php");

class M_person extends Da_sms_person{


  public function __construct(){
    parent::__construct();
  }//__construct
  
      public function up_pass_status($ps_id){
         $sql = "UPDATE ".$this->db_sms.".sms_person SET `ps_status`= 'Y'
	            WHERE ps_id = '".$ps_id."'";
         $query = $this->db_SMS->query($sql,array($this->ps_id, $this->ps_status));
         return $query;

      }//End function_up_pass_status By Jeff
	  
	  public function up_unpass_status($ps_id){
         $sql = "UPDATE ".$this->db_sms.".sms_person SET `ps_status`= 'N'
	            WHERE ps_id = '".$ps_id."'";
         $query = $this->db_SMS->query($sql,array($this->ps_id, $this->ps_status));
         return $query;

      }//End function_up_nopass_status By Jeff
	  
	  public function up_ps_ref($ps_person_id){
		$sql = "UPDATE " .$this->db_sms.".sms_person SET ps_ref= 'Y' 
				WHERE ps_person_id = ?";
		$query = $this->db_SMS->query($sql,array($ps_person_id));		
		return $query;

      }//End function_up_ps_ref BY nam	
	  
	  
}//class M_person
?>