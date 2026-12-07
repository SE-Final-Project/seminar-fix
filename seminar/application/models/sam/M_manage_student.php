<?php
include_once("Da_manage_student.php"); // model หลัก

class M_manage_student extends Da_manage_student{
  public function __construct(){
    parent::__construct();
  }//End __construct()

  public function get_all(){
    $sql = "SELECT * FROM ".$this->db_sms.".sms_person";
    $query = $this->db_SMS->query($sql);
    return $query;
  }//End get_all()

  public function get_group(){
    $sql = "SELECT `gp_id` FROM ".$this->db_sms.".sms_group";
    $query = $this->db_SMS->query($sql);
    return $query;
  }//End get_group()
}//class
?>
