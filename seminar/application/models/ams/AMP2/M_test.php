<?php
include_once("da_test.php");

class M_test extends Da_test{


  public function __construct(){
    parent::__construct();
  }//__construct

  public function get_all(){
    $sql = "SELECT * FROM ".$this->amp_Newdb."test"; // กำหนด sql 
    $query = $this->amp_Newdb->query($sql); // load database  ,db_sms 
	
    return $query;
  }//get_all

  public function get(){
    $sql = "SELECT * FROM ".$this->amp_Newdb.".test WHERE id = ?"; // กำหนด sql ว่าจะดึงจากตารางไหน
    $query = $this->amp_Newdb->query($sql,array($this->id)); // load database  ,db_sms คือ database ถูกตั้งค่าอยู่ในไฟล์ sms_model.php
    return $query;
  }//get
}//class M_test
?>
