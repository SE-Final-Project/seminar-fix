<?php
include_once("da_test.php");

class M_test extends Da_test{


  public function __construct(){
    parent::__construct();
  }//__construct

  public function get_all(){
    $sql = "SELECT * FROM ".$this->amis_db.".test"; // กำหนด sql ว่าจะดึงจากตารางไหน
    $query = $this->db->query($sql); // load database  ,db_sms คือ database ถูกตั้งค่าอยู่ในไฟล์ amis_model.php
    return $query;
  }//get_all

  public function get(){
    $sql = "SELECT * FROM ".$this->amis_db.".test WHERE id = ?"; // กำหนด sql ว่าจะดึงจากตารางไหน
    $query = $this->db->query($sql,array($this->id)); // load database  ,db_sms คือ database ถูกตั้งค่าอยู่ในไฟล์ amis_model.php
    return $query;
  }//get
}//class M_test
?>
